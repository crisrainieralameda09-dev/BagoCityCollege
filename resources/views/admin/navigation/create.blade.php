<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Navigation Item - Bago City College</title>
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
            <form method="POST" action="{{ route('admin.navigation.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Label</label>
                    <input type="text" name="label" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">URL</label>
                    <input type="text" name="url" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                    <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <option value="link">Link</option>
                        <option value="dropdown">Dropdown</option>
                        <option value="section">Section</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Location</label>
                    <select name="location" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <option value="top" {{ old('location', $location ?? request('location', 'top')) === 'top' ? 'selected' : '' }}>Top Bar</option>
                        <option value="main" {{ old('location', $location ?? request('location')) === 'main' ? 'selected' : '' }}>Main Navigation</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Parent Item</label>
                    <select name="parent_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <option value="">None (Top Level)</option>
                        @foreach($parentItems as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" checked class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                    Create Navigation Item
                </button>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
