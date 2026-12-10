<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourierPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourierPostController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        return view('admin.courier-posts.index', [
            'posts' => CourierPost::with('photos')->orderBy('sort_order')->orderByDesc('id')->get(),
            'max' => CourierPost::MAX_PHOTOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'photos' => 'required|array|min:1|max:' . CourierPost::MAX_PHOTOS,
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $post = CourierPost::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'sort_order' => CourierPost::max('sort_order') + 1,
        ]);

        foreach ($request->file('photos') as $i => $file) {
            $post->photos()->create([
                'image_path' => $file->store('courier-posts', 'public'),
                'sort_order' => $i,
            ]);
        }

        return back()->with('success', 'Post published with ' . count($request->file('photos')) . ' photo(s).');
    }

    public function update(Request $request, CourierPost $courierPost): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'is_active' => 'nullable|boolean',
        ]);

        $courierPost->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Post updated.');
    }

    public function destroy(CourierPost $courierPost): RedirectResponse
    {
        foreach ($courierPost->photos as $photo) {
            Storage::disk('public')->delete($photo->image_path);
        }
        $courierPost->delete();

        return back()->with('success', 'Post deleted.');
    }

    public function destroyPhoto(CourierPost $courierPost, int $photo): RedirectResponse
    {
        $courierPhoto = $courierPost->photos()->findOrFail($photo);
        Storage::disk('public')->delete($courierPhoto->image_path);
        $courierPhoto->delete();

        return back()->with('success', 'Photo removed from post.');
    }
}
