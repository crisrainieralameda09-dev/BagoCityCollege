<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DirectoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class DirectoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $items = DirectoryItem::orderBy('sort_order')->orderBy('department')->get();

        return view('admin.directory.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.directory.form', ['item' => new DirectoryItem()]);
    }

    public function store(Request $request): RedirectResponse
    {
        DirectoryItem::create($this->validated($request));

        return redirect()->route('admin.directory.index')->with('success', 'Directory item added successfully.');
    }

    public function edit(DirectoryItem $item): View
    {
        return view('admin.directory.form', compact('item'));
    }

    public function update(Request $request, DirectoryItem $item): RedirectResponse
    {
        $item->update($this->validated($request));

        return redirect()->route('admin.directory.index')->with('success', 'Directory item updated successfully.');
    }

    public function destroy(DirectoryItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('admin.directory.index')->with('success', 'Directory item deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'department' => 'required|string|max:255',
            'head_name' => 'nullable|string|max:255',
            'head_position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
            'icon' => $request->input('icon') ?: 'fa-building',
        ];
    }
}
