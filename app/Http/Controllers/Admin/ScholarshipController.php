<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class ScholarshipController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $scholarships = Scholarship::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create(): View
    {
        return view('admin.scholarships.form', ['scholarship' => new Scholarship()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Scholarship::create($this->validated($request));

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship added successfully.');
    }

    public function edit(Scholarship $scholarship): View
    {
        return view('admin.scholarships.form', compact('scholarship'));
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $scholarship->update($this->validated($request));

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship updated successfully.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return redirect()->route('admin.scholarships.index')->with('success', 'Scholarship deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'details' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
            'icon' => $request->input('icon') ?: 'fa-graduation-cap',
        ];
    }
}
