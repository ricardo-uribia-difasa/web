<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raffles', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->unique();
            $table->foreignId('winner_user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->text('prize_description')->nullable();
            $table->datetime('drawn_at')->nullable();
            $table->enum('status', ['pendiente', 'completada'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raffles');
    }
};
