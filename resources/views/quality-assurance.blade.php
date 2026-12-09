@extends('layouts.site')

@section('title', 'Quality Assurance @ BCC - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Quality Assurance @ BCC</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Excellence</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Quality Assurance @ BCC</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">Our commitment to continuous improvement, accountability, and educational excellence across {{ $collegeConfig['name'] ?? 'Bago City College' }}.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- QA Items Grid -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($services as $service)
                    <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="px-5 pt-5 pb-5">
                            <span class="w-14 h-14 rounded-xl bg-[#0056B3] text-white flex items-center justify-center shadow-lg shadow-blue-900/20">
                                <i class="fas {{ $service->icon }} text-xl"></i>
                            </span>
                            <h3 class="mt-4 text-base font-extrabold text-gray-800 leading-snug">{{ $service->name }}</h3>
                            @if($service->description)
                                <p class="mt-2 text-[13px] text-gray-500 leading-relaxed">{{ $service->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        Quality assurance information coming soon.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
