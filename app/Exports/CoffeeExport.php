<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CoffeeExport implements FromArray, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $coffeeItems;

    public function __construct($coffeeItems)
    {
        $this->coffeeItems = $coffeeItems;
    }

    public function array(): array
    {
        return $this->coffeeItems;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Coffee',
            'Deskripsi',
            'Kategori',
            'Harga (Rp)',
            'Status',
            'Gambar URL'
        ];
    }

    public function map($item): array
    {
        return [
            $item['id'],
            $item['name'],
            $item['description'],
            $item['category'],
            'Rp ' . number_format($item['price'], 0, ',', '.'),
            ucfirst($item['status']),
            $item['image']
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
            'E' => 15,
            'F' => 12,
            'G' => 30,
        ];
    }
}
