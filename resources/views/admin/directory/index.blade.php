<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Directory - Bago City College</title>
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
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">College Directory</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $items->count() }} department{{ $items->count() === 1 ? '' : 's' }} listed</p>
            </div>
            <a href="{{ route('admin.directory.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Department
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-[#0056b3] text-white">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Department</th>
                        <th class="px-4 py-3 text-left font-semibold hidden md:table-cell">Head</th>
                        <th class="px-4 py-3 text-left font-semibold hidden md:table-cell">Contact</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Order</th>
                        <th class="px-4 py-3 text-left font-semibold w-24">Status</th>
                        <th class="px-4 py-3 text-right font-semibold w-28">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        <tr class="{{ $item->is_active ? '' : 'opacity-60' }}">
                            <td class="px-4 py-3 font-bold text-gray-800">{{ $item->department }}</td>
                            <td class="px-4 py-3 text-gray-500 hidden md:table-cell">
                                @if($item->head_name)
                                    <div>{{ $item->head_name }}</div>
                                    <div class="text-xs text-gray-400">{{ $item->head_position }}</div>
                                @else
                                    <span class="text-gray-400 italic">Not specified</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500 hidden md:table-cell">
                                @if($item->phone || $item->email)
                                    @if($item->phone)<div><i class="fas fa-phone text-xs mr-1"></i>{{ $item->phone }}</div>@endif
                                    @if($item->email)<div><i class="fas fa-envelope text-xs mr-1"></i>{{ $item->email }}</div>@endif
                                @else
                                    <span class="text-gray-400 italic">Not specified</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $item->sort_order }}</td>
                            <td class="px-4 py-3">
                                @if($item->is_active)
                                    <span class="text-[11px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Active</span>
                                @else
                                    <span class="text-[11px] font-bold uppercase text-red-500 bg-red-50 px-2 py-0.5 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <a href="{{ route('admin.directory.edit', $item) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white inline-flex items-center justify-center transition" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.directory.destroy', $item) }}" onsubmit="return confirm('Delete {{ $item->department }}?')" class="inline">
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
                                No departments yet. <a href="{{ route('admin.directory.create') }}" class="text-[#0056b3] font-semibold hover:underline">Add your first department</a>.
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
