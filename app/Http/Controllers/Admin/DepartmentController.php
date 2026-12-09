<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DepartmentPoster;
use App\Models\DepartmentAchievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DepartmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin'];
    }

    // Department CRUD
    public function index(): View
    {
        $query = Department::orderBy('sort_order')->orderBy('name');
        $allowedSlugs = $this->allowedDepartmentSlugs();
        if ($allowedSlugs !== null) {
            $query->whereIn('slug', $allowedSlugs);
        }
        $departments = $query->get();
        $canCreate = $this->canManageAllDepartments();
        return view('admin.departments.index', compact('departments', 'canCreate'));
    }

    public function create(): View
    {
        abort_unless($this->canManageAllDepartments(), 403);
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($this->canManageAllDepartments(), 403);
        $data = $this->validatedDepartment($request);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('departments', 'public');
        }

        Department::create($data);

        return redirect()->route('admin.departments.index')->with('success', 'Department added successfully.');
    }

    public function edit(Department $department): View
    {
        $this->authorizeDepartment($department);
        $department->load(['posters', 'achievements']);
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $data = $this->validatedDepartment($request);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            if ($department->image_path && !str_starts_with($department->image_path, 'http')) {
                Storage::disk('public')->delete($department->image_path);
            }
            $data['image_path'] = $request->file('image')->store('departments', 'public');
        }

        $department->update($data);

        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        if ($department->image_path && !str_starts_with($department->image_path, 'http')) {
            Storage::disk('public')->delete($department->image_path);
        }

        // Delete associated posters and achievements
        foreach ($department->posters as $poster) {
            if ($poster->image_path && !str_starts_with($poster->image_path, 'http')) {
                Storage::disk('public')->delete($poster->image_path);
            }
            $poster->delete();
        }

        foreach ($department->achievements as $achievement) {
            if ($achievement->image_path && !str_starts_with($achievement->image_path, 'http')) {
                Storage::disk('public')->delete($achievement->image_path);
            }
            $achievement->delete();
        }

        $department->delete();

        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }

    // Poster Management
    public function storePoster(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['image_path'] = $request->file('image')->store('departments/posters', 'public');
        $validated['department_id'] = $department->id;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->integer('sort_order') ?: 0;

        DepartmentPoster::create($validated);

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Poster added successfully.');
    }

    public function updatePoster(Request $request, Department $department, DepartmentPoster $poster): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($poster->image_path && !str_starts_with($poster->image_path, 'http')) {
                Storage::disk('public')->delete($poster->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('departments/posters', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->integer('sort_order') ?: 0;

        $poster->update($validated);

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Poster updated successfully.');
    }

    public function destroyPoster(Department $department, DepartmentPoster $poster): RedirectResponse
    {
        $this->authorizeDepartment($department);
        if ($poster->image_path && !str_starts_with($poster->image_path, 'http')) {
            Storage::disk('public')->delete($poster->image_path);
        }

        $poster->delete();

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Poster deleted successfully.');
    }

    // Achievement Management
    public function storeAchievement(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['image_path'] = $request->file('image')->store('departments/achievements', 'public');
        $validated['department_id'] = $department->id;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->integer('sort_order') ?: 0;

        DepartmentAchievement::create($validated);

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Achievement added successfully.');
    }

    public function updateAchievement(Request $request, Department $department, DepartmentAchievement $achievement): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($achievement->image_path && !str_starts_with($achievement->image_path, 'http')) {
                Storage::disk('public')->delete($achievement->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('departments/achievements', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->integer('sort_order') ?: 0;

        $achievement->update($validated);

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Achievement updated successfully.');
    }

    public function destroyAchievement(Department $department, DepartmentAchievement $achievement): RedirectResponse
    {
        $this->authorizeDepartment($department);
        if ($achievement->image_path && !str_starts_with($achievement->image_path, 'http')) {
            Storage::disk('public')->delete($achievement->image_path);
        }

        $achievement->delete();

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Achievement deleted successfully.');
    }

    /**
     * Slugs of departments the current user may manage.
     * Returns null when unrestricted (Super Admin, Admin role, or no grants).
     */
    private function allowedDepartmentSlugs(): ?array
    {
        $user = auth()->user();
        if (! $user || $user->hasRole('Super Admin')) {
            return null;
        }

        $keys = \App\Models\ModuleAccess::keysForUser($user);
        if (count($keys) === 0 || in_array('academics', $keys)) {
            return null;
        }

        return array_values(array_filter(array_map(
            fn ($k) => str_starts_with($k, 'dept.') ? substr($k, 5) : null,
            $keys
        )));
    }

    private function canManageAllDepartments(): bool
    {
        return $this->allowedDepartmentSlugs() === null;
    }

    private function authorizeDepartment(Department $department): void
    {
        $allowed = $this->allowedDepartmentSlugs();
        abort_if($allowed !== null && ! in_array($department->slug, $allowed), 403);
    }

    private function validatedDepartment(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'curriculum' => 'nullable|string',
            'career_opportunities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
        ];
    }
}
