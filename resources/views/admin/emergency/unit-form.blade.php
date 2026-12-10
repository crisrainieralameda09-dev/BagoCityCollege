<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $unit->exists ? 'Edit' : 'Add' }} Emergency Unit - Bago City College</title>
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
            <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $unit->exists ? 'Edit Emergency Unit' : 'Add Emergency Unit' }}</h1>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $unit->exists ? route('admin.emergency.units.update', $unit) : route('admin.emergency.units.store') }}">
                @csrf
                @if($unit->exists) @method('PUT') @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Unit / Office Name</label>
                    <input type="text" name="name" value="{{ old('name', $unit->name) }}" required placeholder="e.g. Bago City Fire Station" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Landline</label>
                        <input type="text" name="landline" value="{{ old('landline', $unit->landline) }}" placeholder="e.g. (034) 123-4567" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Mobile (optional)</label>
                        <input type="text" name="mobile" value="{{ old('mobile', $unit->mobile) }}" placeholder="e.g. 0917-XXX-XXXX" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Address / Location</label>
                    <input type="text" name="address" value="{{ old('address', $unit->address) }}" placeholder="e.g. Poblacion, Bago City" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" value="{{ old('icon', $unit->icon ?: 'fa-phone-alt') }}" placeholder="e.g. fa-fire-extinguisher, fa-ambulance, fa-shield-alt" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] font-mono text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $unit->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first. Put 911-type numbers first.</p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $unit->exists ? $unit->is_active : true) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-[#b91c1c] hover:bg-[#991b1b] text-white font-bold py-3 px-4 rounded-md transition">
                        <i class="fas fa-save mr-2"></i> {{ $unit->exists ? 'Update Unit' : 'Add Unit' }}
                    </button>
                    <a href="{{ route('admin.emergency.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-md transition">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</body>
</html>
