@extends('layouts.site')

@section('title', 'Mission & Vision - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Mission &amp; Vision</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Our Purpose</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Mission &amp; Vision</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $collegeConfig['name'] ?? 'Bago City College' }} · {{ $collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental' }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- College-Wide Mission & Vision -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($missionContents->count() > 0)
                @foreach($missionContents as $collegeWide)
                @php
                    $c = $collegeWide->themeColors();
                    $missionContent = $collegeWide->paragraphs();
                    $missionParagraphs = [];
                    $visionParagraphs = [];
                    $inVision = false;
                    foreach ($missionContent as $para) {
                        $lower = strtolower(trim($para));
                        if (in_array($lower, ['vision statement', 'vision', 'our vision'], true)) {
                            $inVision = true;
                            continue;
                        }
                        if (in_array($lower, ['mission statement', 'mission', 'our mission'], true)) {
                            continue;
                        }
                        if ($inVision) {
                            $visionParagraphs[] = $para;
                        } else {
                            $missionParagraphs[] = $para;
                        }
                    }
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Mission Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-blue-900/5 overflow-hidden border border-gray-200">
                    <div class="px-6 md:px-8 py-5 flex items-center justify-center gap-4" style="background: linear-gradient(90deg, {{ $c['dark'] }}, {{ $c['primary'] }});">
                        <span class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: #F5B800; color: #002a52">
                            <i class="fas fa-bullseye text-lg"></i>
                        </span>
                        <h2 class="text-xl md:text-2xl font-extrabold text-white">Mission Statement</h2>
                    </div>
                    <div class="px-6 md:px-8 py-6 text-center">
                        <div class="space-y-4 text-lg md:text-xl leading-[1.9] font-bold text-gray-800 text-center">
                            @foreach($missionParagraphs as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="bg-white rounded-2xl shadow-xl shadow-blue-900/5 overflow-hidden border border-gray-200">
                    <div class="px-6 md:px-8 py-5 flex items-center justify-center gap-4" style="background: linear-gradient(90deg, {{ $c['dark'] }}, {{ $c['primary'] }});">
                        <span class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background: #F5B800; color: #002a52">
                            <i class="fas fa-eye text-lg"></i>
                        </span>
                        <h2 class="text-xl md:text-2xl font-extrabold text-white">Vision Statement</h2>
                    </div>
                    <div class="px-6 md:px-8 py-6 text-center">
                        <div class="space-y-4 text-lg md:text-xl leading-[1.9] font-bold text-gray-800 text-center">
                            @foreach($visionParagraphs as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                </div>
                @endforeach
            @else
                <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                    Mission &amp; Vision content coming soon.
                </div>
            @endif
        </div>
    </section>
@endsection
