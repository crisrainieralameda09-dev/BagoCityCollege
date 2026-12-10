<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function edit(): View
    {
        $about = AboutContent::firstOrCreate(
            ['id' => 1],
            ['title' => 'About Bago City College', 'content' => '', 'is_active' => true]
        );

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'is_active' => 'boolean',
        ]);

        $about = AboutContent::firstOrCreate(['id' => 1], ['title' => 'About Bago City College']);

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('image')) {
            if ($about->image_path && ! str_starts_with($about->image_path, 'http')) {
                Storage::disk('public')->delete($about->image_path);
            }
            $data['image_path'] = $request->file('image')->store('about', 'public');
        }

        $about->update($data);

        return redirect()->route('admin.about.edit')->with('success', 'About page updated successfully.');
    }
}
