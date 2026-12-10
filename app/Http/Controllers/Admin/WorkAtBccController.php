<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkAtBcc;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class WorkAtBccController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $items = WorkAtBcc::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.work-at-bcc.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.work-at-bcc.form', ['item' => new WorkAtBcc()]);
    }

    public function store(Request $request): RedirectResponse
    {
        WorkAtBcc::create($this->validated($request));

        return redirect()->route('admin.work-at-bcc.index')->with('success', 'Work at BCC item added successfully.');
    }

    public function edit(WorkAtBcc $workAtBcc): View
    {
        return view('admin.work-at-bcc.form', ['item' => $workAtBcc]);
    }

    public function update(Request $request, WorkAtBcc $workAtBcc): RedirectResponse
    {
        $workAtBcc->update($this->validated($request));

        return redirect()->route('admin.work-at-bcc.index')->with('success', 'Work at BCC item updated successfully.');
    }

    public function destroy(WorkAtBcc $workAtBcc): RedirectResponse
    {
        $workAtBcc->delete();

        return redirect()->route('admin.work-at-bcc.index')->with('success', 'Work at BCC item deleted successfully.');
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
            'icon' => $request->input('icon') ?: 'fa-building-columns',
        ];
    }
}
