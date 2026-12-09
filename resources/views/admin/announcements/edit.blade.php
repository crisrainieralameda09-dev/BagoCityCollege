<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Announcement - Bago City College</title>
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
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                    <input type="text" name="title" value="{{ $announcement->title }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Content</label>
                    <textarea name="content" rows="5" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">{{ $announcement->content }}</textarea>
                </div>
                <div class="mb-4">
                    @if($announcement->image_url)
                    <label class="block text-gray-700 text-sm font-bold mb-2">Current Image</label>
                    <div class="h-32 bg-cover bg-center rounded mb-2" style="background-image: url('{{ $announcement->image_url }}')"></div>
                    @endif
                    <label class="block text-gray-700 text-sm font-bold mb-2">New Image (optional)</label>
                    <input type="file" name="image" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Publishing Department</label>
                    <input type="text" name="publishing_department" value="{{ $announcement->publishing_department }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Published Date</label>
                    <input type="date" name="published_date" value="{{ $announcement->published_date->format('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $announcement->start_date?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $announcement->end_date?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" {{ $announcement->is_featured ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Featured</span>
                    </label>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                    Update Announcement
                </button>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
