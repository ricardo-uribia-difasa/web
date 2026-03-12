<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Appointments;
use App\Livewire\Admin\AppointmentShow;
use App\Livewire\Admin\AppointmentCalendar;
use App\Livewire\Admin\Services;
use App\Livewire\Admin\Products;
use App\Livewire\Admin\GalleryManager;
use App\Livewire\Admin\Promotions;
use App\Livewire\Admin\Campaigns;
use App\Livewire\Admin\Schedule;
use App\Livewire\Admin\Clients;
use App\Livewire\Admin\ClientShow;
use App\Livewire\Admin\Raffles;
use App\Livewire\Admin\RaffleShow;
use App\Livewire\Admin\Settings;

Route::get('/', function () {
    return view('welcome');
});

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Panel - Livewire
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');

    // Appointments
    Route::get('/appointments', Appointments::class)->name('appointments.index');
    Route::get('/appointments/calendar', AppointmentCalendar::class)->name('appointments.calendar');
    Route::get('/appointments/{appointment}', AppointmentShow::class)->name('appointments.show');

    // Services
    Route::get('/services', Services::class)->name('services.index');

    // Products
    Route::get('/products', Products::class)->name('products.index');

    // Gallery
    Route::get('/gallery', GalleryManager::class)->name('gallery.index');

    // Promotions
    Route::get('/promotions', Promotions::class)->name('promotions.index');

    // Campaigns
    Route::get('/campaigns', Campaigns::class)->name('campaigns.index');

    // Schedule
    Route::get('/schedule', Schedule::class)->name('schedule.index');

    // Clients
    Route::get('/clients', Clients::class)->name('clients.index');
    Route::get('/clients/{user}', ClientShow::class)->name('clients.show');

    // Raffles
    Route::get('/raffles', Raffles::class)->name('raffles.index');
    Route::get('/raffles/{raffle}', RaffleShow::class)->name('raffles.show');

    // Settings
    Route::get('/settings', Settings::class)->name('settings');
});
