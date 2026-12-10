<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class CareerServiceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $services = CareerService::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.career-services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.career-services.form', ['service' => new CareerService()]);
    }

    public function store(Request $request): RedirectResponse
    {
        CareerService::create($this->validated($request));

        return redirect()->route('admin.career-services.index')->with('success', 'Career service added successfully.');
    }

    public function edit(CareerService $service): View
    {
        return view('admin.career-services.form', compact('service'));
    }

    public function update(Request $request, CareerService $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.career-services.index')->with('success', 'Career service updated successfully.');
    }

    public function destroy(CareerService $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.career-services.index')->with('success', 'Career service deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
            'icon' => $request->input('icon') ?: 'fa-briefcase',
        ];
    }
}
