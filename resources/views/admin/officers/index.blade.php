<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Institutional Officers - Bago City College</title>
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
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">Institutional Officers</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $officers->count() }} official{{ $officers->count() === 1 ? '' : 's' }} · {{ $departmentHeads->count() }} department head{{ $departmentHeads->count() === 1 ? '' : 's' }} · {{ $additionalOfficials->count() }} additional official{{ $additionalOfficials->count() === 1 ? '' : 's' }}</p>
            </div>
            <a href="{{ route('admin.officers.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Officer
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        <!-- College Officials -->
        <div class="mb-6">
            <h2 class="text-lg font-bold text-[#0056b3] mb-4 flex items-center gap-2">
                <i class="fas fa-user-tie"></i> College Officials
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($officers as $officer)
                    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4 {{ $officer->is_active ? '' : 'opacity-60' }}">
                        <div class="w-16 h-16 rounded-full bg-white border-4 border-[#0056B3] overflow-hidden flex items-center justify-center flex-shrink-0">
                            @if($officer->photo_url)
                                <img src="{{ $officer->photo_url }}" alt="{{ $officer->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <span class="font-extrabold text-lg text-[#0056B3]">{{ $officer->initials() }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-gray-800 truncate">{{ $officer->name }}</p>
                            <p class="text-xs font-semibold text-[#0056B3] truncate">{{ $officer->position }}</p>
                            @unless($officer->is_active)
                                <span class="text-[10px] font-bold uppercase text-red-500">Inactive</span>
                            @endunless
                        </div>
                        <div class="flex gap-1 flex-shrink-0">
                            <a href="{{ route('admin.officers.edit', $officer) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.officers.destroy', $officer) }}" onsubmit="return confirm('Delete {{ $officer->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 hover:bg-red-600 text-red-500 hover:text-white flex items-center justify-center transition" title="Delete">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow p-10 text-center text-gray-500">
                        No officials yet. <a href="{{ route('admin.officers.create') }}" class="text-[#0056b3] font-semibold hover:underline">Add your first official</a>.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Department Heads -->
        <div>
            <h2 class="text-lg font-bold text-[#0056b3] mb-4 flex items-center gap-2">
                <i class="fas fa-chalkboard-teacher"></i> Department Heads
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($departmentHeads as $head)
                    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4 {{ $head->is_active ? '' : 'opacity-60' }}">
                        <div class="w-16 h-16 rounded-full bg-white border-4 border-[#0056B3] overflow-hidden flex items-center justify-center flex-shrink-0">
                            @if($head->photo_url)
                                <img src="{{ $head->photo_url }}" alt="{{ $head->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <span class="font-extrabold text-lg text-[#0056B3]">{{ $head->initials() }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-gray-800 truncate">{{ $head->name }}</p>
                            <p class="text-xs font-semibold text-[#0056B3] truncate">{{ $head->position }}</p>
                            @if($head->department)
                                <p class="text-xs text-gray-500 truncate">{{ $head->department }}</p>
                            @endif
                            @unless($head->is_active)
                                <span class="text-[10px] font-bold uppercase text-red-500">Inactive</span>
                            @endunless
                        </div>
                        <div class="flex gap-1 flex-shrink-0">
                            <a href="{{ route('admin.officers.edit', $head) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.officers.destroy', $head) }}" onsubmit="return confirm('Delete {{ $head->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 hover:bg-red-600 text-red-500 hover:text-white flex items-center justify-center transition" title="Delete">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow p-10 text-center text-gray-500">
                        No department heads yet. <a href="{{ route('admin.officers.create') }}" class="text-[#0056b3] font-semibold hover:underline">Add your first department head</a>.
                    </div>
                @endforelse
            </div>
        </div>
        <!-- Additional College Officials -->
        <div class="mt-6">
            <h2 class="text-lg font-bold text-[#0056b3] mb-4 flex items-center gap-2">
                <i class="fas fa-user-plus"></i> Additional College Officials
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($additionalOfficials as $official)
                    <div class="bg-white rounded-lg shadow p-5 flex items-center gap-4 {{ $official->is_active ? '' : 'opacity-60' }}">
                        <div class="w-16 h-16 rounded-full bg-white border-4 border-[#0056B3] overflow-hidden flex items-center justify-center flex-shrink-0">
                            @if($official->photo_url)
                                <img src="{{ $official->photo_url }}" alt="{{ $official->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <span class="font-extrabold text-lg text-[#0056B3]">{{ $official->initials() }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-gray-800 truncate">{{ $official->name }}</p>
                            <p class="text-xs font-semibold text-[#0056B3] truncate">{{ $official->position }}</p>
                            @unless($official->is_active)
                                <span class="text-[10px] font-bold uppercase text-red-500">Inactive</span>
                            @endunless
                        </div>
                        <div class="flex gap-1 flex-shrink-0">
                            <a href="{{ route('admin.officers.edit', $official) }}" class="w-8 h-8 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.officers.destroy', $official) }}" onsubmit="return confirm('Delete {{ $official->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 hover:bg-red-600 text-red-500 hover:text-white flex items-center justify-center transition" title="Delete">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow p-10 text-center text-gray-500">
                        No additional officials yet. <a href="{{ route('admin.officers.create') }}" class="text-[#0056b3] font-semibold hover:underline">Add your first additional official</a>.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>
