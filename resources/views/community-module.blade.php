@extends('layouts.site')

@section('title', $pageTitle . ' - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">{{ $pageTitle }}</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">{{ $module['about_label'] }}</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">{{ $pageTitle }}</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $module['banner_subtitle'] }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- About -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] gap-8">
                <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 md:p-10">
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">{{ $module['about_label'] }}</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1 mb-5">{{ $module['about_title'] }}</h2>
                    <div class="space-y-4 text-[15px] leading-[1.9] text-gray-700 text-justify">
                        @foreach(preg_split('/\n\s*\n/', $module['about_text']) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-[#002a52] to-[#0056B3] rounded-3xl p-6 md:p-8 text-white shadow-xl shadow-blue-900/20">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center mb-4"><i class="fas fa-building text-lg"></i></span>
                        <h3 class="text-lg font-extrabold">Office Information</h3>
                        <div class="mt-4 space-y-3 text-sm text-blue-100">
                            <p class="flex items-start gap-3"><i class="fas fa-map-marker-alt text-[#F5B800] mt-1"></i> {{ $module['office_location'] }}</p>
                            <p class="flex items-start gap-3"><i class="fas fa-clock text-[#F5B800] mt-1"></i> {{ $module['office_hours'] }}</p>
                            <p class="flex items-start gap-3"><i class="fas fa-phone text-[#F5B800] mt-1"></i> {{ $module['office_phone'] }}</p>
                        </div>
                    </div>
                    <div class="bg-[#FFF8E6] border border-[#F5B800]/40 rounded-3xl p-6">
                        <p class="text-sm text-gray-700 leading-relaxed flex gap-3"><i class="fas fa-lightbulb text-[#F5B800] text-lg mt-0.5"></i> {{ $module['tip_text'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Services / Partners -->
            <div class="mt-10">
                <div class="text-center mb-8">
                    <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">{{ $module['services_label'] }}</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">{{ $module['services_title'] }}</h2>
                    <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($module['services'] as $service)
                        @php $hasUrl = !empty($service['url']) && $service['url'] !== '#'; @endphp
                        @if($hasUrl)
                            <a href="{{ $service['url'] }}" class="group bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 block">
                        @else
                            <div class="group bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        @endif
                            <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                            <div class="px-5 pt-5 pb-6 text-center">
                                <span class="w-16 h-16 mx-auto rounded-2xl bg-[#0056B3] text-white flex items-center justify-center shadow-lg shadow-blue-900/20 group-hover:bg-[#F5B800] group-hover:text-[#002a52] transition-colors">
                                    <i class="fas {{ $service['icon'] }} text-2xl"></i>
                                </span>
                                <h3 class="mt-4 text-base font-extrabold text-gray-800 leading-snug">{{ $service['title'] }}</h3>
                                <p class="mt-2 text-[13px] text-gray-500 leading-relaxed">{{ $service['text'] }}</p>
                            </div>
                        @if($hasUrl)
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Process / Benefits -->
            <div class="mt-10">
                <div class="text-center mb-8">
                    <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">{{ $module['programs_label'] }}</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">{{ $module['programs_title'] }}</h2>
                    <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min(count($module['programs']), 4) }} gap-6">
                    @foreach($module['programs'] as $program)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 border border-gray-100 p-6 text-center">
                            <span class="w-14 h-14 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center shadow-lg shadow-blue-900/20">
                                <i class="fas {{ $program['icon'] }} text-xl"></i>
                            </span>
                            <h3 class="mt-4 text-base font-extrabold text-gray-800">{{ $program['title'] }}</h3>
                            <p class="mt-2 text-[13px] text-gray-500 leading-relaxed">{{ $program['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 bg-[#FFF8E6] border border-[#F5B800]/40 rounded-3xl p-6">
                <p class="text-sm text-gray-700 leading-relaxed flex gap-3"><i class="fas fa-info-circle text-[#F5B800] text-lg mt-0.5"></i> {{ $module['note_text'] }}</p>
            </div>
        </div>
    </section>
@endsection
