<?php

namespace App\Http\Controllers; // <-- ¡Corregido aquí!

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    // 1. LEER (Listar todas las citas)
    public function index()
    {
        // Trae todas las citas ordenadas por la fecha más cercana
        return response()->json(Cita::orderBy('fecha', 'asc')->get(), 200);
    }

    // 2. CREAR (Guardar una nueva cita)
    public function store(Request $request)
    {
        // Validamos que los datos requeridos por tu diseño vengan completos
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'especialidad' => 'required|string',
            'doctor_nombre' => 'required|string',
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        $cita = Cita::create([
            'user_id' => $request->user_id,
            'especialidad' => $request->especialidad,
            'doctor_nombre' => $request->doctor_nombre,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'Pendiente' // Estado inicial por defecto
        ]);

        return response()->json(['message' => '¡Cita reservada con éxito!', 'data' => $cita], 201);
    }

    // 3. ACTUALIZAR (Reprogramar fecha y hora)
    public function update(Request $request, $id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        // Validamos los nuevos datos de reprogramación
        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        $cita->update([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'Reprogramada' // Cambiamos el estado automáticamente
        ]);

        return response()->json(['message' => 'Cita reprogramada con éxito', 'data' => $cita], 200);
    }

    // 4. CANCELAR (Cambiar estado a Cancelada)
    public function destroy($id)
    {
        $cita = Cita::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        // En lugar de borrar el registro físicamente para no perder el historial médico,
        // actualizamos su estado a 'Cancelada' como se hace en sistemas profesionales.
        $cita->update(['estado' => 'Cancelada']);

        return response()->json(['message' => 'Cita cancelada correctamente'], 200);
    }
}