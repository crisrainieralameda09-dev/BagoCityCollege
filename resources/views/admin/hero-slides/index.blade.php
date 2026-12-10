<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hero Slides - Bago City College</title>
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

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-[#0056b3]">Hero Slides</h1>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Slide
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($slides as $slide)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $slide->image_url }}')"></div>
                <div class="p-4">
                    <h3 class="font-semibold text-[#0056b3] mb-1">{{ $slide->title }}</h3>
                    @if($slide->subtitle)
                    <p class="text-sm text-gray-600 mb-2">{{ $slide->subtitle }}</p>
                    @endif
                    @if($slide->start_date || $slide->end_date)
                    <div class="text-xs text-gray-500 mb-2">
                        @if($slide->start_date)
                        <span>Start: {{ $slide->start_date->format('M d, Y') }}</span>
                        @endif
                        @if($slide->start_date && $slide->end_date)
                        <span> - </span>
                        @endif
                        @if($slide->end_date)
                        <span>End: {{ $slide->end_date->format('M d, Y') }}</span>
                        @endif
                    </div>
                    @endif
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-xs {{ $slide->is_active ? 'text-blue-600' : 'text-gray-400' }}">
                            {{ $slide->isExpired() ? 'Expired' : ($slide->isScheduled() ? 'Scheduled' : ($slide->is_active ? 'Active' : 'Inactive')) }}
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-[#0056b3] hover:text-[#007bff]">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($slide->is_active && !$slide->isExpired())
                                <form method="POST" action="{{ route('admin.hero-slides.expire', $slide) }}"
                                    data-confirm="Expire &quot;{{ $slide->title }}&quot; and mark it inactive?"
                                    data-confirm-title="Expire hero slide" data-confirm-action="Expire" data-confirm-tone="neutral">
                                    @csrf
                                    <button type="submit" class="text-orange-600 hover:text-orange-800" aria-label="Expire slide" title="Expire slide">
                                        <i class="fas fa-clock" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}"
                                data-confirm="Delete the slide &quot;{{ $slide->title }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" aria-label="Delete slide" title="Delete slide">
                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
</div>
</body>
</html>
