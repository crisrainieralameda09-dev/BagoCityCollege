<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrationContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdministrationContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function edit(): View
    {
        $office = AdministrationContent::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Office of Admission',
                'subtitle' => 'The administrative arm of Bago City College — managing institutional operations and day-to-day governance.',
                'content' => '',
                'is_active' => true,
            ]
        );

        return view('admin.administration.edit', compact('office'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'hours' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'head_name' => 'nullable|string|max:255',
            'head_position' => 'nullable|string|max:255',
            'head_message' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'is_active' => 'boolean',
        ]);

        $office = AdministrationContent::firstOrCreate(['id' => 1], ['title' => 'Office of Admission']);

        $data = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? '',
            'location' => $validated['location'] ?? null,
            'hours' => $validated['hours'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'head_name' => $validated['head_name'] ?? null,
            'head_position' => $validated['head_position'] ?? null,
            'head_message' => $validated['head_message'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('image')) {
            if ($office->image_path && ! str_starts_with($office->image_path, 'http')) {
                Storage::disk('public')->delete($office->image_path);
            }
            $data['image_path'] = $request->file('image')->store('administration', 'public');
        }

        $office->update($data);

        return redirect()->route('admin.administration.edit')->with('success', 'Office of Admission page updated successfully.');
    }
}
