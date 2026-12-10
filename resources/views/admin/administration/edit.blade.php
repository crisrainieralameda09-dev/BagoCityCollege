<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Office of Admission - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
<style>
    html { overscroll-behavior: none; overscroll-behavior-y: none; }
    html, body { overflow-x: hidden; -webkit-overflow-scrolling: touch; }
</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            <h1 class="mb-5 text-2xl font-bold text-[#0056b3]">Edit Office of Admission</h1>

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
            <form method="POST" action="{{ route('admin.administration.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Page Title</label>
                        <input type="text" name="title" value="{{ old('title', $office->title) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <p class="text-xs text-gray-500 mt-1">Shown as the heading on the Office of Admission page.</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Banner Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $office->subtitle) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Office Photo</label>
                    @if($office->image_url)
                        <div class="h-48 bg-cover bg-center rounded mb-2 border border-gray-200" style="background-image: url('{{ $office->image_url }}')"></div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Shown on the public page. JPG, PNG, WebP — max 10MB. Leave empty to keep the current image.</p>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">About the Office</label>
                    <textarea name="content" rows="10" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] font-mono text-sm">{{ old('content', $office->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Separate paragraphs with a blank line.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
                        <input type="text" name="location" value="{{ old('location', $office->location) }}" placeholder="e.g. Bago City College Main Campus" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Office Hours</label>
                        <input type="text" name="hours" value="{{ old('hours', $office->hours) }}" placeholder="e.g. Monday – Friday, 8:00 AM – 5:00 PM" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $office->phone) }}" placeholder="e.g. (034) 123-4567" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $office->email) }}" placeholder="e.g. admin@bagocitycollege.edu" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                </div>

                <div class="border-t border-gray-200 mt-6 pt-4">
                    <h2 class="text-lg font-bold text-[#0056b3] mb-3">Office Head</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                            <input type="text" name="head_name" value="{{ old('head_name', $office->head_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Position</label>
                            <input type="text" name="head_position" value="{{ old('head_position', $office->head_position) }}" placeholder="e.g. Administrative Officer III" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                            <textarea name="head_message" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('head_message', $office->head_message) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $office->is_active) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>

                <button type="submit" class="w-full mt-4 bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                    <i class="fas fa-save mr-2"></i> Save Office of Admission
                </button>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
