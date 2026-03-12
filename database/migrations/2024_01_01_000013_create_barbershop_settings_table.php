<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbershop_settings', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name')->default('Barbería');
            $table->string('logo_path')->nullable();
            $table->string('font_family')->default('Inter');
            $table->string('theme')->default('dark'); // dark or light
            $table->string('primary_color')->default('#f59e0b');
            $table->timestamps();
        });

        // Insert default row
        DB::table('barbershop_settings')->insert([
            'shop_name' => 'Barbería',
            'font_family' => 'Inter',
            'theme' => 'dark',
            'primary_color' => '#f59e0b',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('barbershop_settings');
    }
};
