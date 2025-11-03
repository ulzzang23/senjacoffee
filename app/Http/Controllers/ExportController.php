<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Faq;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ServicesExport;
use App\Exports\FaqExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // Services Export Methods
    public function exportServicesExcel()
    {
        return Excel::download(new ServicesExport, 'services-' . date('Y-m-d') . '.xlsx');
    }

    public function exportServicesPdf()
    {
        $services = Service::all();
        $pdf = Pdf::loadView('admin.exports.services-pdf', compact('services'));
        return $pdf->download('services-' . date('Y-m-d') . '.pdf');
    }

    // FAQ Export Methods
    public function exportFaqExcel()
    {
        return Excel::download(new FaqExport, 'faq-' . date('Y-m-d') . '.xlsx');
    }

    public function exportFaqPdf()
    {
        $faqs = Faq::all();
        $pdf = Pdf::loadView('admin.exports.faq-pdf', compact('faqs'));
        return $pdf->download('faq-' . date('Y-m-d') . '.pdf');
    }

    // Coffee Menu Export Methods (using hardcoded data for now)
    public function exportCoffeeExcel()
    {
        // Get coffee data from CoffeeController
        $coffeeController = new CoffeeController();
        $coffeeItems = $coffeeController->getCoffeeData();
        
        return Excel::download(new \App\Exports\CoffeeExport($coffeeItems), 'coffee-menu-' . date('Y-m-d') . '.xlsx');
    }

    public function exportCoffeePdf()
    {
        // Get coffee data from CoffeeController
        $coffeeController = new CoffeeController();
        $coffeeItems = $coffeeController->getCoffeeData();
        
        $pdf = Pdf::loadView('admin.exports.coffee-pdf', compact('coffeeItems'));
        return $pdf->download('coffee-menu-' . date('Y-m-d') . '.pdf');
    }

    // Combined Export Methods
    public function exportAllExcel()
    {
        $services = Service::all();
        $faqs = Faq::all();
        $coffeeController = new CoffeeController();
        $coffeeItems = $coffeeController->getCoffeeData();
        
        return Excel::download(new \App\Exports\AllDataExport($services, $faqs, $coffeeItems), 'all-data-' . date('Y-m-d') . '.xlsx');
    }

    public function exportAllPdf()
    {
        $services = Service::all();
        $faqs = Faq::all();
        $coffeeController = new CoffeeController();
        $coffeeItems = $coffeeController->getCoffeeData();
        
        $pdf = Pdf::loadView('admin.exports.all-data-pdf', compact('services', 'faqs', 'coffeeItems'));
        return $pdf->download('all-data-' . date('Y-m-d') . '.pdf');
    }
}
