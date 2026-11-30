@extends('layouts.site')

@section('title', 'Emergency Response - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#450a0a] via-[#b91c1c] to-[#7f1d1d] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-red-200 mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Emergency Response</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">24/7 Assistance</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Emergency Response</h1>
            <p class="text-red-100 mt-3 max-w-2xl">Emergency advisories and contact directory for {{ $collegeConfig['name'] ?? 'Bago City College' }}. In case of emergency, call the numbers below immediately.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <section class="bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Advisory -->
            @if($advisory && count($advisory->paragraphs()) > 0)
                <div class="bg-white rounded-2xl shadow-xl shadow-red-900/5 overflow-hidden border border-red-100">
                    <div class="bg-gradient-to-r from-[#b91c1c] to-[#7f1d1d] px-6 md:px-8 py-4 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#F5B800] text-[#7f1d1d] flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                        <h2 class="text-white text-lg md:text-xl font-extrabold">{{ $advisory->title }}</h2>
                    </div>
                    <div class="px-6 md:px-8 py-6">
                        <div class="space-y-4 text-[14px] leading-[1.8] text-gray-700">
                            @foreach($advisory->paragraphs() as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Emergency Units Directory -->
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-10 rounded-xl bg-[#b91c1c] text-white flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-phone-volume"></i>
                    </span>
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-[#7f1d1d]">Emergency Units &amp; Hotlines</h2>
                        <p class="text-xs text-gray-500">Tap a number to call</p>
                    </div>
                    <div class="flex-1 h-px ml-4 bg-gradient-to-r from-[#b91c1c]/40 to-transparent"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($units as $unit)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <div class="h-2 bg-gradient-to-r from-[#7f1d1d] via-[#b91c1c] to-[#F5B800]"></div>
                            <div class="px-5 pt-5 pb-5">
                                <div class="flex items-start gap-4">
                                    <span class="w-12 h-12 rounded-xl bg-[#b91c1c]/10 text-[#b91c1c] flex items-center justify-center flex-shrink-0">
                                        <i class="fas {{ $unit->icon }}"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-extrabold text-gray-800 leading-snug">{{ $unit->name }}</h3>
                                        @if($unit->address)
                                            <p class="text-[12px] text-gray-500 mt-0.5 flex items-center gap-1"><i class="fas fa-map-marker-alt text-[10px]"></i>{{ $unit->address }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2">
                                    @if($unit->landline)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $unit->landline) }}" class="flex items-center justify-between bg-[#b91c1c] hover:bg-[#991b1b] text-white rounded-xl px-4 py-2.5 transition group">
                                            <span class="text-[12px] font-bold uppercase tracking-wide flex items-center gap-2"><i class="fas fa-phone"></i> Landline</span>
                                            <span class="font-extrabold">{{ $unit->landline }}</span>
                                        </a>
                                    @endif
                                    @if($unit->mobile)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $unit->mobile) }}" class="flex items-center justify-between bg-gray-100 hover:bg-[#F5B800] hover:text-[#7f1d1d] text-gray-700 rounded-xl px-4 py-2.5 transition">
                                            <span class="text-[12px] font-bold uppercase tracking-wide flex items-center gap-2"><i class="fas fa-mobile-alt"></i> Mobile</span>
                                            <span class="font-extrabold">{{ $unit->mobile }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                            Emergency contacts directory coming soon.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
