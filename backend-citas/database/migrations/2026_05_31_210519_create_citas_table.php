<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            
            // Llave foránea: conecta esta cita con el paciente (usuario)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Datos de la reserva
            $table->string('especialidad');
            $table->string('doctor_nombre');
            $table->date('fecha');
            $table->time('hora');
            
            // Estados permitidos para poder cancelar o reprogramar
            $table->enum('estado', ['Pendiente', 'Reprogramada', 'Cancelada'])->default('Pendiente');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};