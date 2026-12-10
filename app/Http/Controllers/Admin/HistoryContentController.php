<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HistoryContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function edit(): View
    {
        $history = HistoryContent::firstOrCreate(
            ['id' => 1],
            ['title' => 'History & Mandate', 'content' => '', 'is_active' => true]
        );

        return view('admin.history.edit', compact('history'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'is_active' => 'boolean',
        ]);

        $history = HistoryContent::firstOrCreate(['id' => 1], ['title' => 'History & Mandate']);

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('image')) {
            if ($history->image_path && ! str_starts_with($history->image_path, 'http')) {
                Storage::disk('public')->delete($history->image_path);
            }
            $data['image_path'] = $request->file('image')->store('history', 'public');
        }

        $history->update($data);

        return redirect()->route('admin.history.edit')->with('success', 'History & Mandate page updated successfully.');
    }
}
