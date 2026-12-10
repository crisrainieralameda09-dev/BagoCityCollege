<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Announcements - Bago City College</title>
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
            <h1 class="text-2xl font-bold text-[#0056b3]">Announcements</h1>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-5 py-2.5 rounded-full text-sm font-bold transition">
                <i class="fas fa-plus"></i> Add Announcement
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#0056b3] text-white">
                    <tr>
                        <th class="px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wider">Title</th>
                        <th class="px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wider">Department</th>
                        <th class="px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                        <th class="px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                        <th class="px-5 py-2.5 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($announcements as $announcement)
                    <tr>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $announcement->title }}</div>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $announcement->publishing_department }}</div>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $announcement->published_date->format('d M Y') }}</div>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $announcement->is_active ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            @if($announcement->is_featured)
                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Featured</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-[#0056b3] hover:text-[#007bff] mr-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" data-confirm="Delete the announcement &quot;{{ $announcement->title }}&quot;?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($announcements->hasPages())
            <div class="bg-gray-50 px-5 py-2.5">
                {{ $announcements->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
</div>
</body>
</html>
