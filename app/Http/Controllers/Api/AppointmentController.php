<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\BlockedSlot;
use App\Models\ScheduleSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = $request->user()
            ->appointments()
            ->with(['service', 'review'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(15);

        return AppointmentResource::collection($appointments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        $date = Carbon::parse($validated['appointment_date']);
        $dayOfWeek = $date->dayOfWeek;

        // Check schedule
        $schedule = ScheduleSetting::where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return response()->json(['message' => 'No hay horario disponible para este día.'], 422);
        }

        $time = Carbon::parse($validated['appointment_time']);
        $scheduleStart = Carbon::parse($schedule->start_time);
        $scheduleEnd = Carbon::parse($schedule->end_time);

        if ($time->lt($scheduleStart) || $time->gte($scheduleEnd)) {
            return response()->json(['message' => 'Horario fuera del rango disponible.'], 422);
        }

        // Check blocked slots
        $timeFormatted = $time->format('H:i:s');
        $blocked = BlockedSlot::where('date', $validated['appointment_date'])
            ->where(function ($q) use ($timeFormatted) {
                $q->where('all_day', true)
                  ->orWhere(function ($q2) use ($timeFormatted) {
                      $q2->where('start_time', '<=', $timeFormatted)
                         ->where('end_time', '>', $timeFormatted);
                  });
            })->exists();

        if ($blocked) {
            return response()->json(['message' => 'Este horario está bloqueado.'], 422);
        }

        // Check double booking
        $exists = Appointment::where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $timeFormatted)
            ->whereNotIn('status', ['cancelada'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Este horario ya está reservado.'], 422);
        }

        $appointment = $request->user()->appointments()->create($validated);
        $appointment->refresh();
        $appointment->load('service');

        return new AppointmentResource($appointment);
    }

    public function show(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $appointment->load(['service', 'review']);
        return new AppointmentResource($appointment);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        if ($appointment->status === 'cancelada') {
            return response()->json(['message' => 'La cita ya está cancelada.'], 422);
        }

        $appointment->update(['status' => 'cancelada']);
        $appointment->load('service');

        return new AppointmentResource($appointment);
    }

    public function availableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $date = Carbon::parse($request->date);
        $dayOfWeek = $date->dayOfWeek;

        $schedule = ScheduleSetting::where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return response()->json(['slots' => [], 'message' => 'Día no disponible.']);
        }

        // Generate all slots
        $slots = [];
        $start = Carbon::parse($schedule->start_time);
        $end = Carbon::parse($schedule->end_time);

        while ($start < $end) {
            $slots[] = $start->format('H:i');
            $start->addMinutes($schedule->slot_duration);
        }

        // Remove booked slots
        $booked = Appointment::where('appointment_date', $request->date)
            ->whereNotIn('status', ['cancelada'])
            ->pluck('appointment_time')
            ->map(fn ($t) => Carbon::parse($t)->format('H:i'))
            ->toArray();

        // Remove blocked slots
        $blockedSlots = BlockedSlot::where('date', $request->date)->get();
        $blockedTimes = [];

        foreach ($blockedSlots as $blocked) {
            if ($blocked->all_day) {
                return response()->json(['slots' => [], 'message' => 'Día bloqueado.']);
            }
            $bStart = Carbon::parse($blocked->start_time);
            $bEnd = Carbon::parse($blocked->end_time);
            while ($bStart < $bEnd) {
                $blockedTimes[] = $bStart->format('H:i');
                $bStart->addMinutes($schedule->slot_duration);
            }
        }

        $available = array_values(array_diff($slots, $booked, $blockedTimes));

        return response()->json(['slots' => $available]);
    }
}
