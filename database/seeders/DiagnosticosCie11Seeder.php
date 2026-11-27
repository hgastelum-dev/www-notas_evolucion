<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiagnosticosCie11Seeder extends Seeder
{
    private array $excluirCapitulos = ['X'];

    public function run()
    {
        $ruta = database_path('seeders/data/SimpleTabulation-ICD-11-MMS-es.txt');

        if (! is_readable($ruta)) {
            $this->command->error("No se encontró el archivo: $ruta");
            return;
        }

        $fh = fopen($ruta, 'r');

        $linea = fgets($fh);
        $linea = preg_replace('/^\xEF\xBB\xBF/', '', $linea);   // BOM
        $encabezado = array_map('trim', str_getcsv(rtrim($linea, "\r\n"), "\t", '"', ''));
        $idx = array_flip($encabezado);

        foreach (['Code', 'Title', 'TitleEN', 'ClassKind', 'ChapterNo'] as $col) {
            if (! isset($idx[$col])) {
                $this->command->error("Al archivo le falta la columna '$col'. Columnas encontradas: " . implode(', ', $encabezado));
                fclose($fh);
                return;
            }
        }

        $ahora = now();
        $lote = [];
        $leidas = 0;
        $cargadas = 0;
        $porTipo = [];
        $excluidas = [];
        $tituloEnIngles = 0;

        $volcar = function () use (&$lote) {
            if (! $lote) return;
            DB::table('diagnosticos_cie11')->upsert($lote, ['codigo'], ['letra', 'diagnostico', 'capitulo', 'updated_at']);
            $lote = [];
        };

        
        $limpiar = fn ($t) => trim(preg_replace('/^(?:-\s*)+/', '', trim($t)));

        while (($linea = fgets($fh)) !== false) {
            $linea = rtrim($linea, "\r\n");
            if ($linea === '') continue;

            
            $f = str_getcsv($linea, "\t", '"', '');
            $leidas++;

            $tipo = strtolower(trim($f[$idx['ClassKind']] ?? ''));
            $porTipo[$tipo] = ($porTipo[$tipo] ?? 0) + 1;

            if ($tipo !== 'category') continue;        

            $codigo = trim($f[$idx['Code']] ?? '');
            if ($codigo === '') continue;

            $capitulo = trim($f[$idx['ChapterNo']] ?? '');
            if (in_array($capitulo, $this->excluirCapitulos, true)) {
                $excluidas[$capitulo] = ($excluidas[$capitulo] ?? 0) + 1;
                continue;
            }

            $titulo = $limpiar($f[$idx['Title']] ?? '');

            
            if ($titulo === '') {
                $titulo = $limpiar($f[$idx['TitleEN']] ?? '');
                $tituloEnIngles++;
            }

            if ($titulo === '') {
                $this->command->warn("Código $codigo sin título, se omite.");
                continue;
            }

            $lote[] = [
                'letra'       => mb_substr($codigo, 0, 1),
                'codigo'      => $codigo,
                'diagnostico' => mb_substr($titulo, 0, 500),
                'capitulo'    => $capitulo !== '' ? $capitulo : null,
                'created_at'  => $ahora,
                'updated_at'  => $ahora,
            ];
            $cargadas++;

            if (count($lote) >= 500) $volcar();
        }

        $volcar();
        fclose($fh);

        $this->command->info("Filas leídas del archivo: $leidas");
        foreach ($porTipo as $tipo => $n) {
            $this->command->line("  $tipo: $n");
        }
        foreach ($excluidas as $cap => $n) {
            $this->command->line("Categorías excluidas del capítulo $cap: $n");
        }
        $this->command->line("Sin traducción al español (se guardó el título en inglés): $tituloEnIngles");
        $this->command->info("Categorías cargadas: $cargadas");
        $this->command->info("Total en tabla: " . DB::table('diagnosticos_cie11')->count());
    }
}