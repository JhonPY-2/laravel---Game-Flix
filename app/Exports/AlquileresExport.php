<?php

namespace App\Exports;

use App\Models\Alquiler;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AlquileresExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function collection()
    {
        return Alquiler::with('user', 'producto')->get()->map(fn($a) => [
            'Usuario'     => $a->user->name,
            'Email'       => $a->user->email,
            'Producto'    => $a->producto->nombre,
            'Categoría'   => $a->producto->categoria,
            'Inicio'      => $a->fecha_inicio,
            'Fin'         => $a->fecha_fin,
            'Total'       => '$' . number_format($a->total, 0, ',', '.'),
            'Estado'      => ucfirst($a->estado),
        ]);
    }

    public function headings(): array
    {
        return [ 'Usuario', 'Email', 'Producto', 'Categoría', 'Inicio', 'Fin', 'Total', 'Estado'];
    }

    // Título de la hoja
    public function title(): string
    {
        return 'Alquileres GameFlix';
    }

    // Anchos de columna
    public function columnWidths(): array
    {
        return [
            'B' => 20,  // Usuario
            'C' => 28,  // Email
            'D' => 25,  // Producto
            'E' => 15,  // Categoría
            'F' => 14,  // Inicio
            'G' => 14,  // Fin
            'H' => 14,  // Total
            'I' => 12,  // Estado
        ];
    }

    // Estilos
    public function styles(Worksheet $sheet)
    {
        return [
            // Fila de encabezados — fondo dorado, texto negro, negrita, centrado
            1 => [
                'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '000000']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C9A84C']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}