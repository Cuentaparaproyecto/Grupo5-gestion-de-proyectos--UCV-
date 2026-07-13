<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    // Autorizamos a Laravel a escribir en estas columnas desde los formularios
    protected $fillable = [
        'user_id',
        'especialidad',
        'doctor_nombre',
        'fecha',
        'hora',
        'estado'
    ];

    // Relación: Una cita le pertenece a un Paciente (Usuario)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}