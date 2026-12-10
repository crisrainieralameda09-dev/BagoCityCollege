<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\AcademicProgramGallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AcademicProgramController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $programs = AcademicProgram::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.academic-programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.academic-programs.form', ['program' => new AcademicProgram()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('programs', 'public');
        }

        $program = AcademicProgram::create($data);

        // Handle gallery uploads
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $imagePath = $image->store('programs/galleries', 'public');
                AcademicProgramGallery::create([
                    'academic_program_id' => $program->id,
                    'image_path' => $imagePath,
                    'caption' => $request->input("gallery_captions.$index"),
                    'sort_order' => $index,
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('admin.academic-programs.index')->with('success', 'Academic program added successfully.');
    }

    public function edit(AcademicProgram $program): View
    {
        return view('admin.academic-programs.form', compact('program'));
    }

    public function update(Request $request, AcademicProgram $program): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            if ($program->image_path && !str_starts_with($program->image_path, 'http')) {
                Storage::disk('public')->delete($program->image_path);
            }
            $data['image_path'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        // Handle new gallery uploads
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $imagePath = $image->store('programs/galleries', 'public');
                AcademicProgramGallery::create([
                    'academic_program_id' => $program->id,
                    'image_path' => $imagePath,
                    'caption' => $request->input("gallery_captions.$index"),
                    'sort_order' => $program->galleries()->count() + $index,
                    'is_active' => true,
                ]);
            }
        }

        // Handle gallery deletions
        if ($request->has('delete_galleries')) {
            foreach ($request->input('delete_galleries') as $galleryId) {
                $gallery = AcademicProgramGallery::find($galleryId);
                if ($gallery && $gallery->academic_program_id === $program->id) {
                    if ($gallery->image_path && !str_starts_with($gallery->image_path, 'http')) {
                        Storage::disk('public')->delete($gallery->image_path);
                    }
                    $gallery->delete();
                }
            }
        }

        // Handle gallery caption updates
        if ($request->has('gallery_captions_update')) {
            foreach ($request->input('gallery_captions_update') as $galleryId => $caption) {
                $gallery = AcademicProgramGallery::find($galleryId);
                if ($gallery && $gallery->academic_program_id === $program->id) {
                    $gallery->update(['caption' => $caption]);
                }
            }
        }

        return redirect()->route('admin.academic-programs.index')->with('success', 'Academic program updated successfully.');
    }

    public function destroy(AcademicProgram $program): RedirectResponse
    {
        if ($program->image_path && !str_starts_with($program->image_path, 'http')) {
            Storage::disk('public')->delete($program->image_path);
        }

        $program->delete();

        return redirect()->route('admin.academic-programs.index')->with('success', 'Academic program deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'degree_level' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'career_opportunities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'gallery_captions' => 'nullable|array',
            'gallery_captions.*' => 'nullable|string|max:255',
            'delete_galleries' => 'nullable|array',
            'delete_galleries.*' => 'integer',
            'gallery_captions_update' => 'nullable|array',
            'gallery_captions_update.*' => 'nullable|string|max:255',
            'duration_years' => 'nullable|integer|min:1|max:10',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
            'duration_years' => $request->integer('duration_years') ?: null,
        ];
    }
}
