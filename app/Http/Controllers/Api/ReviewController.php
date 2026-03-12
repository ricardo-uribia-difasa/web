<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Appointment;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);

        if ($appointment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        if ($appointment->status !== 'completada') {
            return response()->json(['message' => 'Solo puedes reseñar citas completadas.'], 422);
        }

        if ($appointment->review()->exists()) {
            return response()->json(['message' => 'Ya existe una reseña para esta cita.'], 422);
        }

        $review = $request->user()->reviews()->create($validated);
        $review->load('user');

        return new ReviewResource($review);
    }
}
