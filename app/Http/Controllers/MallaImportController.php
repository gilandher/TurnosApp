<?php

namespace App\Http\Controllers;

use App\Imports\MallaImport;
use App\Models\Sede;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MallaImportController extends Controller
{
    // Las rutas ya están protegidas con Route::middleware(['auth'])

    public function form()
    {
        // Solo ADMIN puede ver el formulario de importación
        if (auth()->user()->role !== 'ADMIN') {
            abort(403, 'Solo ADMIN puede importar');
        }

        return view('import.form', ['sedes' => Sede::all()]);
    }

    public function import(Request $request)
    {
        // Solo ADMIN puede importar
        if (auth()->user()->role !== 'ADMIN') {
            abort(403, 'Solo ADMIN puede importar');
        }

        $request->validate([
            'file'    => 'required|file|max:10240|mimes:xlsx,xls,csv,txt',
            'sede_id' => 'required|exists:sedes,id',
            'periodo' => 'required|date_format:Y-m',
        ], [
            'file.mimes' => 'El archivo debe ser .xlsx, .xls o .csv',
            'file.max'   => 'El archivo no debe superar 10MB',
            'periodo.date_format' => 'El periodo debe tener el formato YYYY-MM',
        ]);

        [$year, $month] = explode('-', $request->periodo);

        try {
            Excel::import(
                new MallaImport((int) $request->sede_id, (int) $year, (int) $month),
                $request->file('file')
            );

            // Redirige directo a /malla
            return redirect()
                ->route('malla.view')
                ->with('ok', 'Malla importada correctamente');
        } catch (\Throwable $e) {
            \Log::error('Error importando malla', [
                'msg'   => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'No se pudo importar el archivo. Revisa encabezados y códigos de turno. Detalle: '.$e->getMessage());
        }
    }
}
