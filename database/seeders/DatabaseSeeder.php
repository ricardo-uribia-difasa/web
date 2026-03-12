<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Product;
use App\Models\ScheduleSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Barbero Admin',
            'email' => 'admin@barberia.com',
            'password' => Hash::make('password'),
            'phone' => '555-0001',
            'role' => 'admin',
        ]);

        // Sample clients
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => Hash::make('password'),
            'phone' => '555-0002',
            'role' => 'cliente',
        ]);

        User::create([
            'name' => 'Carlos García',
            'email' => 'carlos@example.com',
            'password' => Hash::make('password'),
            'phone' => '555-0003',
            'role' => 'cliente',
        ]);

        User::create([
            'name' => 'Miguel López',
            'email' => 'miguel@example.com',
            'password' => Hash::make('password'),
            'phone' => '555-0004',
            'role' => 'cliente',
        ]);

        // Services
        Service::create([
            'name' => 'Corte Clásico',
            'description' => 'Corte de cabello clásico con tijeras y máquina.',
            'price' => 150.00,
            'duration_minutes' => 30,
        ]);

        Service::create([
            'name' => 'Fade',
            'description' => 'Corte degradado profesional con acabado perfecto.',
            'price' => 200.00,
            'duration_minutes' => 45,
        ]);

        Service::create([
            'name' => 'Barba',
            'description' => 'Recorte y perfilado de barba con navaja y toalla caliente.',
            'price' => 100.00,
            'duration_minutes' => 20,
        ]);

        Service::create([
            'name' => 'Corte + Barba',
            'description' => 'Combo de corte de cabello y arreglo de barba.',
            'price' => 250.00,
            'duration_minutes' => 50,
        ]);

        Service::create([
            'name' => 'Diseño',
            'description' => 'Diseño personalizado con líneas y figuras.',
            'price' => 300.00,
            'duration_minutes' => 60,
        ]);

        // Products
        Product::create([
            'name' => 'Pomada para cabello',
            'description' => 'Pomada de fijación fuerte con brillo natural.',
            'price' => 250.00,
        ]);

        Product::create([
            'name' => 'Cera moldeadora',
            'description' => 'Cera para estilizar con acabado mate.',
            'price' => 200.00,
        ]);

        Product::create([
            'name' => 'Aceite para barba',
            'description' => 'Aceite nutritivo para barba con aroma a madera.',
            'price' => 180.00,
            'has_promotion' => true,
            'promotion_price' => 150.00,
        ]);

        // Schedule settings (Mon-Sat 9am-7pm, Sunday closed)
        $days = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        for ($i = 0; $i < 7; $i++) {
            ScheduleSetting::create([
                'day_of_week' => $i,
                'start_time' => '09:00',
                'end_time' => '19:00',
                'is_active' => $i !== 0, // Sunday closed
                'slot_duration' => 30,
            ]);
        }
    }
}
