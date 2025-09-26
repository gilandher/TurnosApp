<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Sede;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    // Vista con filtros y calendario
    public function view()
    {
        // Pasamos sedes solo para que el ADMIN pueda filtrar si quiere
        return view('malla.index', ['sedes' => Sede::all()]);
    }

    // (Opcional) ADMIN: eventos filtrados por sede + mes
    public function events(Request $request)
    {
        $request->validate([
            'sede_id' => 'required|exists:sedes,id',
            'mes'     => 'required|date_format:Y-m',
        ]);

        [$y, $m] = explode('-', $request->mes);

        $items = Asignacion::with(['user','turno'])
            ->where('sede_id', $request->sede_id)
            ->whereYear('fecha', $y)
            ->whereMonth('fecha', $m)
            ->get();

        $events = $items->map(function ($a) {
            return [
                // Ej: "M – Juan Pérez"
                'title' => trim(($a->turno?->codigo ?: '—').' – '.($a->user?->name ?: '')),
                'start' => $a->fecha?->toDateString(),
                'end'   => $a->fecha?->toDateString(),
                'color' => $a->turno?->color,
                'extendedProps' => [
                    'asignacion_id' => $a->id,
                    'detalle'       => $a->turno?->nombre, // tooltip
                ],
            ];
        })->values();

        return response()->json($events);
    }

    // TODOS LOS ROLES: feed general del mes (todas las sedes y técnicos)
    public function monthAll(Request $request)
    {
        $request->validate(['mes' => 'required|date_format:Y-m']);
        [$y, $m] = explode('-', $request->mes);

        $items = Asignacion::with(['user','turno'])
            ->whereYear('fecha', $y)
            ->whereMonth('fecha', $m)
            ->get();

        $events = $items->map(function ($a) {
            return [
                'title' => trim(($a->turno?->codigo ?: '—').' – '.($a->user?->name ?: '')),
                'start' => $a->fecha?->toDateString(),
                'end'   => $a->fecha?->toDateString(),
                'color' => $a->turno?->color,
                'extendedProps' => [
                    'asignacion_id' => $a->id,
                    'detalle'       => $a->turno?->nombre,
                ],
            ];
        })->values();

        return response()->json($events);
    }
}
