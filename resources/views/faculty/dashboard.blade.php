<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faculty Dashboard - Bago City College</title>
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
    <nav class="bg-[#002a52] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-10 w-10 object-contain rounded-full bg-white p-1">
                    <span class="font-bold text-xl">BCC Faculty Portal</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm">{{ $user->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm hover:text-[#007bff]">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-[#002a52] mb-8">Faculty Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- HR & Admin Memos -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-file-alt mr-2"></i>HR & Admin Memos</h2>
                @if($memos)
                <div class="space-y-3">
                    @foreach($memos as $memo)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $memo['title'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $memo['date'] }}</p>
                        </div>
                        <a href="#" class="text-[#002a52] hover:text-[#007bff]">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500">No memos available.</p>
                @endif
            </div>

            <!-- Faculty Announcements -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-bullhorn mr-2"></i>Faculty Announcements</h2>
                @if($announcements->count() > 0)
                <div class="space-y-3">
                    @foreach($announcements as $announcement)
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <h3 class="font-semibold text-gray-800">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $announcement->publishing_department }} - {{ $announcement->published_date->format('d M Y') }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500">No announcements available.</p>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#002a52] rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-[#D4AF37]"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#002a52]">Class List</h3>
                        <p class="text-sm text-gray-500">View your classes</p>
                    </div>
                </div>
            </a>
            <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#002a52] rounded-full flex items-center justify-center">
                        <i class="fas fa-edit text-[#D4AF37]"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#002a52]">Grades</h3>
                        <p class="text-sm text-gray-500">Submit student grades</p>
                    </div>
                </div>
            </a>
            <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#002a52] rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar text-[#D4AF37]"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#002a52]">Schedule</h3>
                        <p class="text-sm text-gray-500">View your schedule</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</body>
</html>
