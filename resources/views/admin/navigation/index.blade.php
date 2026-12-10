<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Navigation - Bago City College</title>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-[#0056b3]">Top Navigation</h2>
                    <a href="{{ route('admin.navigation.create', ['location' => 'top']) }}" class="inline-flex items-center gap-1.5 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-3 py-1.5 rounded-full text-xs font-bold transition"><i class="fas fa-plus"></i> Add</a>
                </div>
                @foreach($topNavigation as $item)
                <div id="navigation-{{ $item->id }}" class="scroll-mt-20 border-b border-gray-200 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-semibold">{{ $item->label }}</span>
                            @if($item->children->count() > 0)
                            <span class="text-xs text-gray-500 ml-2">({{ $item->children->count() }} items)</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.navigation.edit', $item) }}" class="text-[#0056b3] hover:text-[#007bff]">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.navigation.destroy', $item) }}" data-confirm="Delete &quot;{{ $item->label }}&quot; from navigation?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @if($item->children->count() > 0)
                    <div class="ml-4 mt-2 space-y-1">
                        @foreach($item->children as $child)
                        <div class="text-sm text-gray-600 flex items-center justify-between">
                            <span>{{ $child->label }}</span>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.navigation.edit', $child) }}" class="text-[#0056b3] hover:text-[#007bff]">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.navigation.destroy', $child) }}" data-confirm="Delete this item?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-[#0056b3]">Main Navigation</h2>
                    <a href="{{ route('admin.navigation.create', ['location' => 'main']) }}" class="inline-flex items-center gap-1.5 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-3 py-1.5 rounded-full text-xs font-bold transition"><i class="fas fa-plus"></i> Add</a>
                </div>
                @foreach($mainNavigation as $item)
                <div id="navigation-{{ $item->id }}" class="scroll-mt-20 border-b border-gray-200 py-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-semibold">{{ $item->label }}</span>
                            @if($item->children->count() > 0)
                            <span class="text-xs text-gray-500 ml-2">({{ $item->children->count() }} items)</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.navigation.edit', $item) }}" class="text-[#0056b3] hover:text-[#007bff]">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.navigation.destroy', $item) }}" data-confirm="Delete &quot;{{ $item->label }}&quot; from navigation?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @if($item->children->count() > 0)
                    <div class="ml-4 mt-2 space-y-1">
                        @foreach($item->children as $child)
                        <div class="text-sm text-gray-600 flex items-center justify-between">
                            <span>{{ $child->label }}</span>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.navigation.edit', $child) }}" class="text-[#0056b3] hover:text-[#007bff]">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.navigation.destroy', $child) }}" data-confirm="Delete this item?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>
