<?php

namespace App\Exports;

use App\Models\Service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ServicesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Service::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Service',
            'Deskripsi',
            'Harga (Rp)',
            'Gambar URL',
            'Tanggal Dibuat',
            'Tanggal Diupdate'
        ];
    }

    public function map($service): array
    {
        return [
            $service->id,
            $service->nama,
            $service->deskripsi,
            number_format($service->harga, 0, ',', '.'),
            $service->gambar,
            $service->created_at ? $service->created_at->format('d/m/Y H:i') : '',
            $service->updated_at ? $service->updated_at->format('d/m/Y H:i') : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 25,
            'C' => 40,
            'D' => 15,
            'E' => 30,
            'F' => 18,
            'G' => 18,
        ];
    }
}
