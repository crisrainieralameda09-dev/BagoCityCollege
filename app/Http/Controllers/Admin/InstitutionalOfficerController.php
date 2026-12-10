<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionalOfficer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InstitutionalOfficerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $officers = InstitutionalOfficer::where('type', 'official')->orderBy('sort_order')->orderBy('name')->get();
        $departmentHeads = InstitutionalOfficer::where('type', 'department_head')->orderBy('sort_order')->orderBy('name')->get();
        $additionalOfficials = InstitutionalOfficer::where('type', 'additional_official')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.officers.index', compact('officers', 'departmentHeads', 'additionalOfficials'));
    }

    public function create(): View
    {
        return view('admin.officers.form', [
            'officer' => new InstitutionalOfficer(),
            'departments' => array_keys(InstitutionalOfficer::DEPARTMENT_THEMES),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $officer = new InstitutionalOfficer($this->validated($request));

        if ($request->hasFile('photo')) {
            $officer->photo_path = $request->file('photo')->store('officers', 'public');
        }

        $officer->save();

        return redirect()->route('admin.officers.index')->with('success', 'Officer added successfully.');
    }

    public function edit(InstitutionalOfficer $officer): View
    {
        return view('admin.officers.form', [
            'officer' => $officer,
            'departments' => array_keys(InstitutionalOfficer::DEPARTMENT_THEMES),
        ]);
    }

    public function update(Request $request, InstitutionalOfficer $officer): RedirectResponse
    {
        $officer->fill($this->validated($request));

        if ($request->hasFile('photo')) {
            if ($officer->photo_path && ! str_starts_with($officer->photo_path, 'http')) {
                Storage::disk('public')->delete($officer->photo_path);
            }
            $officer->photo_path = $request->file('photo')->store('officers', 'public');
        }

        $officer->save();

        return redirect()->route('admin.officers.index')->with('success', 'Officer updated successfully.');
    }

    public function destroy(InstitutionalOfficer $officer): RedirectResponse
    {
        if ($officer->photo_path && ! str_starts_with($officer->photo_path, 'http')) {
            Storage::disk('public')->delete($officer->photo_path);
        }

        $officer->delete();

        return redirect()->route('admin.officers.index')->with('success', 'Officer deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:official,department_head,additional_official',
            'department' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
        ];
    }
}
