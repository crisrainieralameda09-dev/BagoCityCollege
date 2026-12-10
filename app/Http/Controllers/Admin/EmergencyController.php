<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmergencyContent;
use App\Models\EmergencyUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class EmergencyController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $advisory = EmergencyContent::firstOrCreate(
            ['id' => 1],
            ['title' => 'Emergency Advisory', 'content' => '', 'is_active' => true]
        );

        $units = EmergencyUnit::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.emergency.index', compact('advisory', 'units'));
    }

    public function updateAdvisory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $advisory = EmergencyContent::firstOrCreate(['id' => 1], ['title' => 'Emergency Advisory']);

        $advisory->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.emergency.index')->with('success', 'Emergency advisory updated successfully.');
    }
}
