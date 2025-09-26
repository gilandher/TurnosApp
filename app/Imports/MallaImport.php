<?php

namespace App\Imports;

use App\Models\Asignacion;
use App\Models\Turno;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;

class MallaImport implements ToCollection
{
    private int $sedeId;
    private int $anio;
    private int $mes;

    public function __construct(int $sedeId, int $anio, int $mes)
    {
        $this->sedeId = $sedeId;
        $this->anio   = $anio;
        $this->mes    = $mes;
    }

    /**
     * $rows llega como arreglo de filas (cada fila = array indexado 0..N)
     */
    public function collection(Collection $rows)
    {
        @set_time_limit(180);

        // Normalizamos a arreglo simple (no colecciones anidadas)
        $rows = array_map(function ($r) {
            return is_array($r) ? array_values($r) : [];
        }, $rows->toArray());

        if (count($rows) === 0) {
            throw new \RuntimeException('El archivo está vacío.');
        }

        // 1) Ubicar la fila que contiene 1,2,3,... (mínimo 7 consecutivos) en las primeras 50 filas
        [$filaDias, $colInicioDia] = $this-> localizarFilaDias($rows);

        // 2) Recorremos filas de técnicos a partir de la fila siguiente a la de días
        $filaInicioDatos = $filaDias + 1; // en tu plantilla, el día está y la data va inmediatamente debajo

        DB::transaction(function () use ($rows, $filaDias, $colInicioDia, $filaInicioDatos) {

            // cache simple para no consultar Turno y User todo el tiempo
            $turnoCache = [];
            $userCache  = [];

            for ($r = $filaInicioDatos; $r < count($rows); $r++) {

                $fila = $rows[$r];

                // Columnas fijas según tu hoja:
                // A = documento (idx 0), F = técnico (idx 5).
                $documento = isset($fila[0]) ? trim((string) $fila[0]) : '';
                $tecnico   = isset($fila[5]) ? trim((string) $fila[5]) : '';

                // Saltamos filas vacías / separadores
                if ($documento === '' && $tecnico === '') {
                    continue;
                }

                // Documento no numérico => probablemente separador/encabezado
                if ($documento === '' || !preg_match('/^\d+$/', $documento)) {
                    continue;
                }

                // Usuario por documento
                if (!isset($userCache[$documento])) {
                    $userCache[$documento] = User::where('documento', $documento)->first();
                }
                $user = $userCache[$documento];

                if (!$user) {
                    // Si quieres crear "placeholder", aquí podrías crearlo; por ahora lo omitimos.
                    // continue; // si prefieres saltar
                    throw new \RuntimeException("No existe usuario con documento {$documento} ({$tecnico}).");
                }

                // Recorremos columnas de días empezando en $colInicioDia hasta que deje de haber número de día
                for ($c = $colInicioDia; $c < $colInicioDia + 40; $c++) {
                    $diaValor = isset($rows[$filaDias][$c]) ? trim((string) $rows[$filaDias][$c]) : '';
                    if ($diaValor === '' || !ctype_digit($diaValor)) {
                        // si ya pasamos del último día (vacío o no numérico), cortamos
                        if ($c > $colInicioDia) {
                            break;
                        }
                        continue;
                    }

                    $dia = (int) $diaValor;
                    if ($dia < 1 || $dia > 31) {
                        continue;
                    }

                    $codigoTurno = isset($fila[$c]) ? trim((string) $fila[$c]) : '';
                    if ($codigoTurno === '') {
                        continue; // ese día sin turno
                    }

                    // Normaliza (por si hay espacios)
                    $codigoTurno = mb_strtoupper($codigoTurno);

                    if (!isset($turnoCache[$codigoTurno])) {
                        $turnoCache[$codigoTurno] = Turno::where('codigo', $codigoTurno)->first();
                    }
                    $turno = $turnoCache[$codigoTurno];

                    if (!$turno) {
                        throw new \RuntimeException("Código de turno no reconocido: {$codigoTurno} (doc {$documento}, día {$dia}).");
                    }

                    $fecha = Carbon::create($this->anio, $this->mes, $dia)->format('Y-m-d');

                    // upsert por usuario+fecha+sede
                    Asignacion::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'fecha'   => $fecha,
                            'sede_id' => $this->sedeId,
                        ],
                        [
                            'turno_id' => $turno->id,
                        ]
                    );
                }
            }
        });
    }

    /**
     * Devuelve [filaDias, colInicioDia] detectando la secuencia 1,2,3... (mín 7 consecutivos)
     */
    private function localizarFilaDias(array $rows): array
    {
        $maxFilasExaminar = min(50, count($rows));
        for ($r = 0; $r < $maxFilasExaminar; $r++) {

            // construimos un mapa col=>valor numérico
            $numPorCol = [];
            for ($c = 0; $c < 200; $c++) {
                $val = isset($rows[$r][$c]) ? trim((string) $rows[$r][$c]) : '';
                if ($val !== '' && ctype_digit($val)) {
                    $numPorCol[$c] = (int) $val;
                }
            }
            if (empty($numPorCol)) {
                continue;
            }

            // buscamos una subsecuencia 1,2,3,... de al menos 7 celdas contiguas
            foreach ($numPorCol as $c => $v) {
                if ($v !== 1) {
                    continue;
                }
                $len = 1;
                $n   = 2;
                $cc  = $c + 1;
                while (isset($numPorCol[$cc]) && $numPorCol[$cc] === $n) {
                    $len++; $n++; $cc++;
                }

                if ($len >= 7) {
                    return [$r, $c];
                }
            }
        }

        throw new \RuntimeException('No se encontró la fila de encabezado de días (1..31).');
    }
}
