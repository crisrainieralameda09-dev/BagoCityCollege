<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmergencyUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class EmergencyUnitController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function create(): View
    {
        return view('admin.emergency.unit-form', ['unit' => new EmergencyUnit()]);
    }

    public function store(Request $request): RedirectResponse
    {
        EmergencyUnit::create($this->validated($request));

        return redirect()->route('admin.emergency.index')->with('success', 'Emergency unit added successfully.');
    }

    public function edit(EmergencyUnit $unit): View
    {
        return view('admin.emergency.unit-form', compact('unit'));
    }

    public function update(Request $request, EmergencyUnit $unit): RedirectResponse
    {
        $unit->update($this->validated($request));

        return redirect()->route('admin.emergency.index')->with('success', 'Emergency unit updated successfully.');
    }

    public function destroy(EmergencyUnit $unit): RedirectResponse
    {
        $unit->delete();

        return redirect()->route('admin.emergency.index')->with('success', 'Emergency unit deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'landline' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
            'icon' => $request->input('icon') ?: 'fa-phone-alt',
        ];
    }
}
