<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NavigationItemRequest;
use App\Models\NavigationItem;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationItemController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin'];
    }

    public function index(): View
    {
        $topNavigation = NavigationItem::byLocation('top')->topLevel()->with('children')->orderBy('sort_order')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->with('children')->orderBy('sort_order')->get();

        return view('admin.navigation.index', compact('topNavigation', 'mainNavigation'));
    }

    public function studentModules(): View
    {
        $students = NavigationItem::byLocation('top')
            ->topLevel()
            ->where('label', 'Students')
            ->with('children')
            ->first();

        $extension = NavigationItem::byLocation('main')
            ->topLevel()
            ->where('label', 'EXTENSION & COMMUNITY')
            ->with('children')
            ->first();

        return view('admin.navigation.student-modules', compact('students', 'extension'));
    }

    public function create(): View
    {
        $location = request('location', 'top');
        $parentItems = NavigationItem::topLevel()->active()->where('location', $location)->get();
        return view('admin.navigation.create', compact('parentItems', 'location'));
    }

    public function store(NavigationItemRequest $request)
    {
        NavigationItem::create([
            'label' => $request->label,
            'url' => $request->url,
            'type' => $request->type,
            'location' => $request->location,
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation item created successfully.');
    }

    public function edit(NavigationItem $navigationItem): View
    {
        $parentItems = NavigationItem::topLevel()->active()
            ->where('location', $navigationItem->location)
            ->where('id', '!=', $navigationItem->id)
            ->get();
        return view('admin.navigation.edit', compact('navigationItem', 'parentItems'));
    }

    public function update(NavigationItemRequest $request, NavigationItem $navigationItem)
    {
        $navigationItem->update([
            'label' => $request->label,
            'url' => $request->url,
            'type' => $request->type,
            'location' => $request->location,
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation item updated successfully.');
    }

    public function destroy(NavigationItem $navigationItem)
    {
        $navigationItem->children()->delete();
        $navigationItem->delete();

        return redirect()->route('admin.navigation.index')->with('success', 'Navigation item deleted successfully.');
    }
}
