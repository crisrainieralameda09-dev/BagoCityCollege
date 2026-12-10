<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuidanceCounselingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class GuidanceCounselingServiceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $services = GuidanceCounselingService::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.guidance-services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.guidance-services.form', ['service' => new GuidanceCounselingService()]);
    }

    public function store(Request $request): RedirectResponse
    {
        GuidanceCounselingService::create($this->validated($request));

        return redirect()->route('admin.guidance-services.index')->with('success', 'Guidance service added successfully.');
    }

    public function edit(GuidanceCounselingService $service): View
    {
        return view('admin.guidance-services.form', compact('service'));
    }

    public function update(Request $request, GuidanceCounselingService $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.guidance-services.index')->with('success', 'Guidance service updated successfully.');
    }

    public function destroy(GuidanceCounselingService $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.guidance-services.index')->with('success', 'Guidance service deleted successfully.');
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
            'icon' => $request->input('icon') ?: 'fa-heart-pulse',
        ];
    }
}
