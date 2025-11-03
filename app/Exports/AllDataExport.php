<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AllDataExport implements WithMultipleSheets
{
    protected $services;
    protected $faqs;
    protected $coffeeItems;

    public function __construct($services, $faqs, $coffeeItems)
    {
        $this->services = $services;
        $this->faqs = $faqs;
        $this->coffeeItems = $coffeeItems;
    }

    public function sheets(): array
    {
        return [
            'Services' => new ServicesExport(),
            'FAQ' => new FaqExport(),
            'Coffee Menu' => new CoffeeExport($this->coffeeItems),
        ];
    }
}
