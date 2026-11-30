@extends('layouts.site')

@section('title', 'Student Organizations - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Student Organizations</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Campus Life</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Student Organizations</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $module['banner_subtitle'] }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Organizations -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">{{ $module['section_label'] }}</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">{{ $module['section_title'] }}</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
                <p class="text-gray-500 mt-4 max-w-2xl mx-auto text-sm leading-relaxed">{{ $module['section_intro'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($module['organizations'] as $org)
                    <div class="group bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="px-6 pt-6 pb-7">
                            <span class="w-16 h-16 rounded-2xl bg-[#0056B3] text-white flex items-center justify-center shadow-lg shadow-blue-900/20 group-hover:bg-[#F5B800] group-hover:text-[#002a52] transition-colors">
                                <i class="fas {{ $org['icon'] }} text-2xl"></i>
                            </span>
                            <h3 class="mt-4 text-lg font-extrabold text-gray-800 leading-snug">{{ $org['title'] }}</h3>
                            <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ $org['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 bg-white rounded-3xl border border-gray-100 shadow-xl shadow-blue-900/5 p-6 md:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">{{ $module['recog_label'] }}</span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">{{ $module['recog_title'] }}</h2>
                        <p class="text-gray-600 leading-relaxed mt-3">{{ $module['recog_text'] }}</p>
                        <a href="{{ $module['recog_url'] }}" class="inline-flex items-center gap-2 mt-5 bg-[#0056B3] hover:bg-[#002a52] text-white px-6 py-3 rounded-full text-sm font-bold transition-colors">
                            {{ $module['recog_button'] }} <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                    <div class="bg-gradient-to-br from-[#002a52] to-[#0056B3] rounded-2xl p-6 md:p-8 text-white">
                        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#F5B800] mb-3">{{ $module['requirements_label'] }}</p>
                        <ul class="space-y-3 text-sm text-blue-100">
                            @foreach($module['requirements'] as $requirement)
                                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-[#F5B800] mt-0.5"></i> {{ $requirement }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
