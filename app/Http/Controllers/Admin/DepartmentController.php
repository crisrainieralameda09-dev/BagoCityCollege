<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DepartmentAchievement;
use App\Models\DepartmentPoster;
use App\Models\ModuleAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DepartmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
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

        return view('admin.departments.form', ['department' => new Department]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($this->canManageAllDepartments(), 403);
        $data = $this->validatedDepartment($request);
        $data['slug'] = Str::slug($data['name']);

        if ($data['slug'] === '' || Department::where('slug', $data['slug'])->exists()) {
            throw ValidationException::withMessages(['name' => 'Choose a unique department name that can be used in a web address.']);
        }

        $this->saveWithImage(new Department, $data, $request, 'departments');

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
        $this->saveWithImage($department, $this->validatedDepartment($request), $request, 'departments');

        return redirect()->route('admin.departments.edit', $department)->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $paths = DB::transaction(function () use ($department): array {
            $department = Department::query()->lockForUpdate()->findOrFail($department->getKey());
            $paths = [
                $department->image_path,
                ...$department->posters()->pluck('image_path')->all(),
                ...$department->achievements()->pluck('image_path')->all(),
            ];

            $department->delete();

            return $paths;
        });

        foreach ($paths as $path) {
            $this->deleteLocalImage($path);
        }

        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }

    public function storePoster(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->saveWithImage($department->posters()->make(), $this->validatedPost($request), $request, 'departments/posters');

        return $this->redirectToUpdates($department, 'Announcement added.');
    }

    public function updatePoster(Request $request, Department $department, DepartmentPoster $poster): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->saveWithImage($poster, $this->validatedPost($request), $request, 'departments/posters');

        return $this->redirectToUpdates($department, 'Announcement updated.');
    }

    public function destroyPoster(Department $department, DepartmentPoster $poster): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->deletePost($poster);

        return $this->redirectToUpdates($department, 'Announcement deleted.');
    }

    public function storeAchievement(Request $request, Department $department): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->saveWithImage($department->achievements()->make(), $this->validatedPost($request), $request, 'departments/achievements');

        return $this->redirectToUpdates($department, 'Achievement added.');
    }

    public function updateAchievement(Request $request, Department $department, DepartmentAchievement $achievement): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->saveWithImage($achievement, $this->validatedPost($request), $request, 'departments/achievements');

        return $this->redirectToUpdates($department, 'Achievement updated.');
    }

    public function destroyAchievement(Department $department, DepartmentAchievement $achievement): RedirectResponse
    {
        $this->authorizeDepartment($department);
        $this->deletePost($achievement);

        return $this->redirectToUpdates($department, 'Achievement deleted.');
    }

    private function validatedPost(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'remove_image' => 'boolean',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->integer('sort_order');

        return $data;
    }

    private function saveWithImage(Department|DepartmentPoster|DepartmentAchievement $record, array $data, Request $request, string $directory): void
    {
        unset($data['image'], $data['remove_image']);
        $removeImage = $request->boolean('remove_image');
        $newPath = $request->file('image')?->store($directory, 'public');

        if ($newPath === false) {
            throw ValidationException::withMessages(['image' => 'The image could not be saved. Please try again.']);
        }

        try {
            $previousPath = DB::transaction(function () use ($record, $data, $newPath, $removeImage): ?string {
                $record = $record->exists ? $record->newQuery()->lockForUpdate()->findOrFail($record->getKey()) : $record;
                $previousPath = $record->image_path;
                $record->fill($data);

                if ($newPath !== null || $removeImage) {
                    $record->image_path = $newPath;
                }

                $record->saveOrFail();

                return $previousPath;
            });
        } catch (Throwable $exception) {
            $this->deleteLocalImage($newPath);

            throw $exception;
        }

        if ($newPath !== null || $removeImage) {
            $this->deleteLocalImage($previousPath);
        }
    }

    private function deletePost(DepartmentPoster|DepartmentAchievement $post): void
    {
        $path = DB::transaction(function () use ($post): ?string {
            $post = $post->newQuery()->lockForUpdate()->findOrFail($post->getKey());
            $path = $post->image_path;
            $post->delete();

            return $path;
        });

        $this->deleteLocalImage($path);
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function redirectToUpdates(Department $department, string $message): RedirectResponse
    {
        return redirect()->to(route('admin.departments.edit', $department).'#department-updates')->with('success', $message);
    }

    /**
     * @return list<string>|null
     */
    private function allowedDepartmentSlugs(): ?array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        if ($user->hasRole('Super Admin')) {
            return null;
        }

        $keys = ModuleAccess::keysForUser($user);

        if (in_array('academics', $keys, true) || ($keys === [] && $user->hasRole('Admin'))) {
            return null;
        }

        return array_values(array_filter(array_map(
            fn (string $key): ?string => str_starts_with($key, 'dept.') ? substr($key, 5) : null,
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
        abort_if($allowed !== null && ! in_array($department->slug, $allowed, true), 403);
    }

    private function validatedDepartment(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'curriculum' => 'nullable|string',
            'career_opportunities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'remove_image' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->integer('sort_order');

        return $data;
    }
}
