<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Scholarship Programs - Bago City College</title>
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
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">Scholarship Programs</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $scholarships->count() }} program{{ $scholarships->count() === 1 ? '' : 's' }} shown as cards on the Scholarship Programs page</p>
            </div>
            <a href="{{ route('admin.scholarships.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Scholarship
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-[#0056b3] text-white">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold w-12">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Program</th>
                        <th class="px-4 py-3 text-left font-semibold hidden md:table-cell">Description</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Order</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Status</th>
                        <th class="px-4 py-3 text-right font-semibold w-28">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($scholarships as $scholarship)
                        <tr class="{{ $scholarship->is_active ? '' : 'opacity-60' }}">
                            <td class="px-4 py-3">
                                <span class="w-8 h-8 rounded-lg bg-[#0056b3]/10 text-[#0056b3] flex items-center justify-center font-bold"><i class="fas {{ $scholarship->icon }}"></i></span>
                            </td>
                            <td class="px-4 py-3 font-bold text-gray-800">{{ $scholarship->name }}</td>
                            <td class="px-4 py-3 text-gray-500 hidden md:table-cell max-w-xs truncate">{{ $scholarship->description }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $scholarship->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($scholarship->is_active)
                                    <span class="text-[11px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Active</span>
                                @else
                                    <span class="text-[11px] font-bold uppercase text-red-500 bg-red-50 px-2 py-0.5 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <a href="{{ route('admin.scholarships.grantees', $scholarship) }}" class="h-8 px-3 rounded-full bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white inline-flex items-center justify-center transition text-xs font-bold" title="Manage scholars">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white inline-flex items-center justify-center transition" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}" onsubmit="return confirm('Delete {{ $scholarship->name }}?')" class="inline">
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
                                No scholarships yet. <a href="{{ route('admin.scholarships.create') }}" class="text-[#0056b3] font-semibold hover:underline">Add your first program</a>.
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
