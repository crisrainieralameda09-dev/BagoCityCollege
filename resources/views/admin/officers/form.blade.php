<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $officer->exists ? 'Edit' : 'Add' }} Officer - Bago City College</title>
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
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $officer->exists ? 'Edit Officer' : 'Add Officer' }}</h1>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $officer->exists ? route('admin.officers.update', $officer) : route('admin.officers.store') }}" enctype="multipart/form-data">
                @csrf
                @if($officer->exists) @method('PUT') @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $officer->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first on the page.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        @foreach(\App\Models\InstitutionalOfficer::TYPES as $value => $label)
                            <option value="{{ $value }}" {{ old('type', $officer->type ?? 'official') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">College Officials appear in the top section. Department Heads appear in the middle. Additional College Officials appear at the bottom.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department (for Department Heads)</label>
                    <input type="text" name="department" value="{{ old('department', $officer->department) }}" placeholder="e.g. College of Information System" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Optional. Used to show which department this head belongs to.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $officer->name) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Position / Title</label>
                    <input type="text" name="position" value="{{ old('position', $officer->position) }}" required placeholder="e.g. Department Chair, Program Head" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Photo</label>
                    @if($officer->photo_url)
                        <div class="w-24 h-24 rounded-full bg-white border-4 border-[#0056b3] overflow-hidden mx-auto mb-2">
                            <img src="{{ $officer->photo_url }}" alt="{{ $officer->name }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Shown inside the circle on the officers page. Square photos look best. JPG, PNG, WebP — max 10MB. Leave empty to keep the current photo.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Details / Bio (optional)</label>
                    <textarea name="bio" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('bio', $officer->bio) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Shown when a visitor clicks the officer's card on the website.</p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $officer->exists ? $officer->is_active : true) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                        <i class="fas fa-save mr-2"></i> {{ $officer->exists ? 'Update Officer' : 'Add Officer' }}
                    </button>
                    <a href="{{ route('admin.officers.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-md transition">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
