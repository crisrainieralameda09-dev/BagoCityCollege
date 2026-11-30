@extends('layouts.site')

@section('title', 'Student Payment - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Student Payment</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Student Services</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Student Payment</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $module['banner_subtitle'] }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Payment Poster + Process -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

                <!-- Poster -->
                <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#001f42] via-[#0056B3] to-[#002a52] p-8 md:p-10 text-white shadow-2xl shadow-blue-900/20 flex flex-col justify-between min-h-[420px]">
                    <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-[#F5B800]/10"></div>
                    <div class="absolute -bottom-24 -left-16 w-80 h-80 rounded-full bg-white/5"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 bg-[#F5B800] text-[#002a52] text-[11px] font-extrabold uppercase tracking-[0.2em] px-4 py-1.5 rounded-full">
                            <i class="fas fa-graduation-cap"></i> {{ $module['poster_badge'] }}
                        </span>
                        <h2 class="text-3xl md:text-4xl font-extrabold mt-5 leading-tight">{!! nl2br(e($module['poster_title'])) !!}</h2>
                        <p class="text-blue-100 mt-4 max-w-md leading-relaxed">{{ $module['poster_text'] }}</p>
                    </div>

                    <div class="relative mt-8">
                        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#F5B800] mb-3">{{ $module['methods_label'] }}</p>
                        <div class="flex flex-wrap gap-3">
                            @foreach($module['methods'] as $method)
                                <span class="inline-flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur px-4 py-2 rounded-full text-sm font-bold"><i class="fas {{ $method['icon'] }} text-[#F5B800]"></i> {{ $method['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Process -->
                <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 md:p-10 flex flex-col">
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">{{ $module['steps_label'] }}</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1 mb-6">{{ $module['steps_title'] }}</h2>

                    <div class="space-y-5 flex-1">
                        @foreach($module['steps'] as $i => $step)
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span class="w-11 h-11 rounded-xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center flex-shrink-0 shadow-md shadow-blue-900/20">
                                        <i class="fas {{ $step['icon'] }}"></i>
                                    </span>
                                    @if(!$loop->last)
                                        <span class="w-0.5 flex-1 bg-gradient-to-b from-[#0056B3]/40 to-transparent mt-2"></span>
                                    @endif
                                </div>
                                <div class="pb-2">
                                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#F5B800]">Step {{ $i + 1 }}</p>
                                    <h3 class="text-base font-extrabold text-[#002a52]">{{ $step['title'] }}</h3>
                                    <p class="text-sm text-gray-600 leading-relaxed mt-1">{{ $step['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 bg-[#FFF8E6] border border-[#F5B800]/40 rounded-2xl p-4 flex gap-3">
                        <i class="fas fa-info-circle text-[#F5B800] text-lg mt-0.5"></i>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $module['note_text'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
