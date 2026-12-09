<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website Modules - Bago City College</title>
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
        @if(session('success'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">Website Modules</h1>
                <p class="text-sm text-gray-500 mt-1">Modules shown inside the <strong>Students</strong> and <strong>Extension &amp; Community</strong> dropdowns on the website navbar. Edit labels, links, order, and visibility.</p>
            </div>
            <a href="{{ route('admin.navigation.create', ['location' => 'top']) }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Module
            </a>
        </div>

        @php
            $moduleGroups = collect([
                ['parent' => $students, 'title' => 'Students'],
                ['parent' => $extension, 'title' => 'Extension & Community'],
            ]);
        @endphp

        @foreach($moduleGroups as $group)
        @if($group['parent'] && $group['parent']->children->count() > 0)
            <h2 class="text-lg font-bold text-[#0056b3] mt-8 mb-3">{{ $group['title'] }} <span class="text-sm font-normal text-gray-400">dropdown</span></h2>
            <div class="bg-white rounded-lg shadow divide-y divide-gray-100">
                @foreach($group['parent']->children as $child)
                <div class="px-5 py-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-800">{{ $child->label }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $child->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">
                                {{ $child->is_active ? 'Active' : 'Hidden' }}
                            </span>
                            @if(in_array($child->url, ['#bcc-portal', '#bcc-student-portal'], true))
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">Portal</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-1 truncate">{{ $child->url ?: 'No link' }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="text-xs text-gray-400">Order: {{ $child->sort_order }}</span>
                        @php
                            $contentKey = collect(config('student-modules'))->keys()
                                ->first(fn ($k) => "/{$k}" === $child->url);
                        @endphp
                        @if($contentKey)
                            <a href="{{ route('admin.student-modules.edit', $contentKey) }}" class="inline-flex items-center gap-1.5 bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white px-3 py-1.5 rounded-full text-xs font-bold transition" title="Edit page content">
                                <i class="fas fa-pen"></i> Content
                            </a>
                        @endif
                        <a href="{{ route('admin.navigation.edit', $child) }}" class="w-9 h-9 rounded-full bg-[#0056b3]/10 hover:bg-[#0056b3] text-[#0056b3] hover:text-white flex items-center justify-center transition" title="Edit link">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.navigation.destroy', $child) }}" onsubmit="return confirm('Delete this module?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-full bg-red-50 hover:bg-red-600 text-red-600 hover:text-white flex items-center justify-center transition" title="Delete">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
        @endforeach

        @if($moduleGroups->every(fn ($g) => ! $g['parent'] || $g['parent']->children->isEmpty()))
            <div class="bg-white rounded-lg shadow p-10 text-center text-gray-500">
                <i class="fas fa-bars text-3xl text-gray-300 mb-3"></i>
                <p>No modules found. The dropdown parents may not exist yet.</p>
            </div>
        @endif

        <div class="mt-6 bg-white rounded-lg shadow p-5">
            <h2 class="text-lg font-bold text-[#0056b3] mb-2">How it works</h2>
            <ul class="text-sm text-gray-600 space-y-1.5 list-disc list-inside">
                <li>Each module links to a page URL (e.g. <code>/student-payment</code>) or stays hidden with the <strong>Active</strong> checkbox off.</li>
                <li><strong>Portal</strong> badges open the portal modal instead of a page — do not change their special URLs (<code>#bcc-student-portal</code>).</li>
                <li>Use <strong>Sort Order</strong> to reorder modules inside the dropdown.</li>
            </ul>
        </div>
    </div>
</div>
</div>
</body>
</html>
