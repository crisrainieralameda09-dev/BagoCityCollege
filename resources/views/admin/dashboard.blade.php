<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Bago City College</title>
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

    @include('partials.dashboard-topbar', ['title' => ($isSuperAdmin ?? false) ? 'Super Admin Dashboard' : 'Admin Dashboard'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <h1 class="text-3xl font-bold text-[#0056b3] mb-6">
            {{ $isSuperAdmin ? 'Super Admin' : 'Admin' }} Dashboard
        </h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Announcements</p>
                        <p class="text-2xl font-bold text-[#0056b3]">{{ $stats['total_announcements'] }}</p>
                    </div>
                    <i class="fas fa-newspaper text-[#D4AF37] text-2xl"></i>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Active Announcements</p>
                        <p class="text-2xl font-bold text-[#0056b3]">{{ $stats['active_announcements'] }}</p>
                    </div>
                    <i class="fas fa-check-circle text-[#D4AF37] text-2xl"></i>
                </div>
            </div>
            @if($isSuperAdmin)
            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Slides</p>
                        <p class="text-2xl font-bold text-[#0056b3]">{{ $stats['total_slides'] }}</p>
                    </div>
                    <i class="fas fa-images text-[#D4AF37] text-2xl"></i>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Active Slides</p>
                        <p class="text-2xl font-bold text-[#0056b3]">{{ $stats['active_slides'] }}</p>
                    </div>
                    <i class="fas fa-check-circle text-[#D4AF37] text-2xl"></i>
                </div>
            </div>
            @endif
        </div>

        <!-- Recent Announcements -->
        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="text-xl font-bold text-[#0056b3] mb-4">Recent Announcements</h2>
            @if($recentAnnouncements->count() > 0)
            <div class="space-y-4">
                @foreach($recentAnnouncements as $announcement)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $announcement->publishing_department }} - {{ $announcement->published_date->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-[#0056b3] hover:text-[#007bff]">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500">No announcements yet.</p>
            @endif
        </div>

        @if($isSuperAdmin)
        <!-- Active Hero Slides -->
        <div class="bg-white rounded-lg shadow p-5 mt-6">
            <h2 class="text-xl font-bold text-[#0056b3] mb-4">Active Hero Slides</h2>
            @if($heroSlides->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($heroSlides as $slide)
                <div class="relative h-32 bg-cover bg-center rounded-lg" style="background-image: url('{{ $slide->image_url }}')">
                    <div class="absolute inset-0 bg-black/50 rounded-lg flex items-center justify-center">
                        <div class="text-white text-center p-4">
                            <h3 class="font-semibold">{{ $slide->title }}</h3>
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-xs mt-2 inline-block">Edit</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500">No hero slides yet.</p>
            @endif
        </div>
        @endif
    </div>
</div>
</div>
</body>
</html>
