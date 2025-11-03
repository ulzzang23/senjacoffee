<?php

namespace App\Exports;

use App\Models\Faq;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FaqExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Faq::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pertanyaan',
            'Jawaban',
            'Tanggal Dibuat',
            'Tanggal Diupdate'
        ];
    }

    public function map($faq): array
    {
        return [
            $faq->id,
            $faq->tanya,
            $faq->jawab,
            $faq->created_at ? $faq->created_at->format('d/m/Y H:i') : '',
            $faq->updated_at ? $faq->updated_at->format('d/m/Y H:i') : ''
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
            'B' => 35,
            'C' => 50,
            'D' => 18,
            'E' => 18,
        ];
    }
}
