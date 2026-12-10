<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit College President - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
<style>
    html {
        overscroll-behavior: none;
        overscroll-behavior-y: none;
    }
    html, body {
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
    }
</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.president.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Page Title</label>
                    <input type="text" name="title" value="{{ old('title', $president->title) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">President Name</label>
                        <input type="text" name="name" value="{{ old('name', $president->name) }}" placeholder="e.g. Dr. Rowena V. Bañes" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Position</label>
                        <input type="text" name="position" value="{{ old('position', $president->position) }}" placeholder="e.g. President / College President" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">President Photo</label>
                    @if($president->image_url)
                        <div class="w-32 h-32 rounded-full bg-white border-4 border-[#0056b3] overflow-hidden mx-auto mb-2">
                            <img src="{{ $president->image_url }}" alt="President" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Shown inside the white circle beside the biography. JPG, PNG, WebP — max 10MB. Square photos look best. Leave empty to keep the current image.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Biography / Message Content</label>
                    <textarea name="content" rows="14" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] font-mono text-sm">{{ old('content', $president->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Separate paragraphs with a blank line. Tip: a line containing only "Message", "Biography", or "Background" becomes a section heading.</p>
                </div>
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $president->is_active) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                    <i class="fas fa-save mr-2"></i> Save College President
                </button>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
