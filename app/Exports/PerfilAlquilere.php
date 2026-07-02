<?php

namespace App\Exports;

use App\Models\Alquiler;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AlquileresExport implements FromCollection, WithHeadings, WithMapping
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        return Alquiler::with('producto')
            ->where('user_id', $this->userId)
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return ['#', 'Producto', 'Categoría', 'Fecha inicio', 'Fecha fin', 'Días', 'Total', 'Estado'];
    }

    public function map($alquiler): array
    {
        return [
            $alquiler->id,
            $alquiler->producto->nombre ?? '—',
            $alquiler->producto->categoria ?? '—',
            $alquiler->fecha_inicio,
            $alquiler->fecha_fin,
            $alquiler->dias,
            '$' . number_format($alquiler->total, 0, ',', '.'),
            ucfirst($alquiler->estado),
        ];
    }
}