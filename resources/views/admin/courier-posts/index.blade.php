<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Courier - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <h1 class="text-2xl font-bold text-[#0056b3] mb-1">The Courier</h1>
        <p class="text-sm text-gray-500 mb-6">Create posts with a title, description, and up to {{ $max }} photos each — like a Facebook post.</p>

        <!-- New Post -->
        <div class="bg-white rounded-lg shadow p-5 mb-8">
            <h2 class="font-bold text-[#0056b3] mb-4"><i class="fas fa-plus-circle mr-1"></i> New Post</h2>
            <form method="POST" action="{{ route('admin.courier-posts.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="text" name="title" required placeholder="Post title" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm font-semibold">
                <textarea name="description" rows="3" placeholder="Write something about this post…" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm"></textarea>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Photos — select up to {{ $max }} at once (JPG/PNG/GIF/WebP, 10MB each)</label>
                    <input type="file" name="photos[]" multiple required accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button class="bg-[#0056B3] hover:bg-[#002a52] text-white px-6 py-2.5 rounded-full text-sm font-bold"><i class="fas fa-paper-plane mr-1"></i> Post</button>
            </form>
        </div>

        <!-- Posts -->
        <div class="space-y-6">
            @forelse($posts as $post)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex items-start justify-between gap-4">
                        <form method="POST" action="{{ route('admin.courier-posts.update', $post) }}" class="flex-1 space-y-3">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $post->title }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-bold">
                            <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">{{ $post->description }}</textarea>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2 text-xs font-semibold text-gray-500">
                                    <input type="checkbox" name="is_active" value="1" {{ $post->is_active ? 'checked' : '' }} class="rounded border-gray-300"> Active
                                </label>
                                <button class="bg-[#0056B3] hover:bg-[#002a52] text-white px-4 py-1.5 rounded-full text-xs font-bold">Save</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.courier-posts.destroy', $post) }}" data-confirm="Delete this post and ALL its photos?">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:underline text-xs font-bold whitespace-nowrap"><i class="fas fa-trash"></i> Delete Post</button>
                        </form>
                    </div>

                    @if($post->photos->isNotEmpty())
                        <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 p-4 bg-gray-50">
                            @foreach($post->photos as $photo)
                                <div class="relative group">
                                    <img src="{{ $photo->image_url }}" class="w-full h-24 object-cover rounded-lg">
                                    <form method="POST" action="{{ route('admin.courier-posts.photo.destroy', [$post, $photo]) }}" class="absolute top-1 right-1" data-confirm="Remove this photo?" data-confirm-title="Confirm removal" data-confirm-action="Remove">
                                        @csrf @method('DELETE')
                                        <button class="bg-red-600 text-white rounded-full w-6 h-6 text-xs font-bold shadow"><i class="fas fa-times"></i></button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                        <p class="px-4 py-2 text-[11px] text-gray-400">{{ $post->photos->count() }}/{{ $max }} photos — hover × to remove</p>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-10 text-center text-gray-400 text-sm">No posts yet — create the first one above.</div>
            @endforelse
        </div>
    </div>
</div>
</div>
</body>
</html>
