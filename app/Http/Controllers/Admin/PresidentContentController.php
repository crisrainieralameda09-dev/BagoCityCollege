<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PresidentContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PresidentContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function edit(): View
    {
        $president = PresidentContent::firstOrCreate(
            ['id' => 1],
            ['title' => 'Office of the College President', 'content' => '', 'is_active' => true]
        );

        return view('admin.president.edit', compact('president'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'is_active' => 'boolean',
        ]);

        $president = PresidentContent::firstOrCreate(['id' => 1], ['title' => 'Office of the College President']);

        $data = [
            'title' => $validated['title'],
            'name' => $validated['name'] ?? null,
            'position' => $validated['position'] ?? null,
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('image')) {
            if ($president->image_path && ! str_starts_with($president->image_path, 'http')) {
                Storage::disk('public')->delete($president->image_path);
            }
            $data['image_path'] = $request->file('image')->store('president', 'public');
        }

        $president->update($data);

        return redirect()->route('admin.president.edit')->with('success', 'College President page updated successfully.');
    }
}
