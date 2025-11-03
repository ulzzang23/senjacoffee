<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Profile;
use App\Models\Faq;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }


    // Profile Management Methods
    public function profileIndex()
    {
        $profile = Profile::first();
        return view('admin.profile.index', compact('profile'));
    }

    public function profileEdit()
    {
        $profile = Profile::first();
        return view('admin.profile.edit', compact('profile'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'favicon' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'contact' => 'nullable|string'
        ]);

        $profile = Profile::first();
        if ($profile) {
            $profile->update($request->all());
        } else {
            Profile::create($request->all());
        }

        return redirect()->route('admin.profile.index')->with('success', 'Profile updated successfully!');
    }

    // Services Management Methods
    public function servicesIndex()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function servicesCreate()
    {
        return view('admin.services.create');
    }

    public function servicesStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0'
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    }

    public function servicesEdit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function servicesUpdate(Request $request, Service $service)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0'
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    public function servicesDestroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }

    // FAQ Management Methods
    public function faqIndex()
    {
        $faqs = Faq::all();
        return view('admin.faq.index', compact('faqs'));
    }

    public function faqCreate()
    {
        return view('admin.faq.create');
    }

    public function faqStore(Request $request)
    {
        $request->validate([
            'tanya' => 'required|string|max:255',
            'jawab' => 'required|string'
        ]);

        Faq::create($request->all());

        return redirect()->route('admin.faq.index')->with('success', 'FAQ created successfully!');
    }

    public function faqEdit(Faq $faq)
    {
        return view('admin.faq.edit', compact('faq'));
    }

    public function faqUpdate(Request $request, Faq $faq)
    {
        $request->validate([
            'tanya' => 'required|string|max:255',
            'jawab' => 'required|string'
        ]);

        $faq->update($request->all());

        return redirect()->route('admin.faq.index')->with('success', 'FAQ updated successfully!');
    }

    public function faqDestroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faq.index')->with('success', 'FAQ deleted successfully!');
    }
}
