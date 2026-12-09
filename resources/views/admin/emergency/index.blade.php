<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Emergency Response - Bago City College</title>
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
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-[#0056b3]">Emergency Response</h1>
            <p class="text-sm text-gray-500 mt-1">Manage the emergency advisory and emergency unit directory shown on the website.</p>
        </div>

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

        <!-- Advisory Editor -->
        <div class="bg-white rounded-lg shadow p-5 mb-6">
            <h2 class="text-lg font-bold text-[#b91c1c] mb-4"><i class="fas fa-exclamation-triangle mr-2"></i>Emergency Advisory</h2>
            <form method="POST" action="{{ route('admin.emergency.advisory.update') }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Advisory Title</label>
                    <input type="text" name="title" value="{{ old('title', $advisory->title) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Advisory Content</label>
                    <textarea name="content" rows="8" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('content', $advisory->content) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Separate advisories with a blank line. Shown at the top of the Emergency Response page.</p>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $advisory->is_active) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>
                <button type="submit" class="bg-[#b91c1c] hover:bg-[#991b1b] text-white font-bold py-2.5 px-6 rounded-md transition">
                    <i class="fas fa-save mr-2"></i> Save Advisory
                </button>
            </form>
        </div>

        <!-- Units Directory -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-[#0056b3]"><i class="fas fa-phone-volume mr-2"></i>Emergency Units &amp; Contacts</h2>
            <a href="{{ route('admin.emergency.units.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-4 py-2 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Unit
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-[#0056b3] text-white">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Unit</th>
                        <th class="px-4 py-3 text-left font-semibold">Landline</th>
                        <th class="px-4 py-3 text-left font-semibold hidden md:table-cell">Address</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Order</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Status</th>
                        <th class="px-4 py-3 text-right font-semibold w-28">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($units as $unit)
                        <tr class="{{ $unit->is_active ? '' : 'opacity-60' }}">
                            <td class="px-4 py-3 font-bold text-gray-800">{{ $unit->name }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                @if($unit->landline)<div class="flex items-center gap-1.5"><i class="fas fa-phone text-[#0056b3] text-xs"></i>{{ $unit->landline }}</div>@endif
                                @if($unit->mobile)<div class="flex items-center gap-1.5 text-xs text-gray-400"><i class="fas fa-mobile-alt text-xs"></i>{{ $unit->mobile }}</div>@endif
                            </td>
                            <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $unit->address }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $unit->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($unit->is_active)
                                    <span class="text-[11px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Active</span>
                                @else
                                    <span class="text-[11px] font-bold uppercase text-red-500 bg-red-50 px-2 py-0.5 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <a href="{{ route('admin.emergency.units.edit', $unit) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white inline-flex items-center justify-center transition" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.emergency.units.destroy', $unit) }}" onsubmit="return confirm('Delete {{ $unit->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-full bg-red-50 hover:bg-red-600 text-red-500 hover:text-white inline-flex items-center justify-center transition" title="Delete">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                No units yet. <a href="{{ route('admin.emergency.units.create') }}" class="text-[#b91c1c] font-semibold hover:underline">Add your first emergency unit</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</body>
</html>
