<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class QaServiceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $services = QaService::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.qa.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.qa.form', ['service' => new QaService()]);
    }

    public function store(Request $request): RedirectResponse
    {
        QaService::create($this->validated($request));

        return redirect()->route('admin.qa.index')->with('success', 'QA item added successfully.');
    }

    public function edit(QaService $service): View
    {
        return view('admin.qa.form', compact('service'));
    }

    public function update(Request $request, QaService $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.qa.index')->with('success', 'QA item updated successfully.');
    }

    public function destroy(QaService $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.qa.index')->with('success', 'QA item deleted successfully.');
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
            'icon' => $request->input('icon') ?: 'fa-clipboard-check',
        ];
    }
}
