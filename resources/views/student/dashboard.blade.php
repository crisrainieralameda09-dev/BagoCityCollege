<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard - Bago City College</title>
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
                    <span class="font-bold text-xl">BCC Student Portal</span>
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
        <h1 class="text-3xl font-bold text-[#002a52] mb-8">Student Dashboard</h1>

        <!-- Enrollment Status -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-user-graduate mr-2 text-[#D4AF37]"></i>Enrollment Status</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="text-lg font-bold text-[#007bff]">{{ $enrollmentStatus['status'] }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Semester</p>
                    <p class="text-lg font-bold text-[#002a52]">{{ $enrollmentStatus['semester'] }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Total Units</p>
                    <p class="text-lg font-bold text-[#002a52]">{{ $enrollmentStatus['total_units'] }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Balance</p>
                    <p class="text-lg font-bold text-red-600">{{ $enrollmentStatus['balance'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Grades -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-book mr-2"></i>Grades</h2>
                @if($grades)
                <div class="space-y-3">
                    @foreach($grades as $grade)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $grade['subject'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $grade['units'] }} units</p>
                        </div>
                        <span class="text-lg font-bold {{ $grade['grade'] <= 1.5 ? 'text-[#B8941F]' : 'text-[#002a52]' }}">{{ $grade['grade'] }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500">No grades available.</p>
                @endif
            </div>

            <!-- Document Requests -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-file-alt mr-2"></i>Document Requests</h2>
                @if($documentRequests)
                <div class="space-y-3">
                    @foreach($documentRequests as $request)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $request['type'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $request['date'] }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $request['status'] === 'Approved' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $request['status'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500">No document requests.</p>
                @endif
                <a href="#" class="mt-4 inline-block text-[#B8941F] hover:text-[#D4AF37] font-semibold">
                    <i class="fas fa-plus mr-2"></i>New Request
                </a>
            </div>
        </div>

        <!-- Student Announcements -->
        <div class="mt-8 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-[#002a52] mb-4"><i class="fas fa-bullhorn mr-2"></i>Student Announcements</h2>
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
</body>
</html>
