@extends('layouts.site')

@section('title', 'Downloads - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Downloads</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Resources</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Downloads</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">Access forms, documents, policies, and other downloadable resources.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Downloads Grid -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($downloads as $download)
                <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 mb-6">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-24 bg-gradient-to-br from-[#002a52] to-[#0056B3] flex items-center justify-center">
                            <i class="fas fa-file-arrow-down text-white text-3xl"></i>
                        </div>
                        <div class="flex-1 p-6">
                            @if($download->category)
                                <span class="inline-block text-[11px] font-bold text-[#0056B3] bg-blue-50 border border-blue-100 px-3 py-1 rounded-full mb-2">{{ $download->category }}</span>
                            @endif
                            <h3 class="text-lg font-extrabold text-gray-800 mb-2">{{ $download->title }}</h3>
                            @if($download->description)
                                <p class="text-sm text-gray-500 mb-4">{{ $download->description }}</p>
                            @endif
                            @if($download->file_url)
                                <a href="{{ $download->file_url }}" target="_blank" class="inline-flex items-center gap-2 bg-[#0056B3] hover:bg-[#002a52] text-white px-5 py-2.5 rounded-full text-sm font-bold transition">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                    No downloads available yet.
                </div>
            @endforelse
        </div>
    </section>
@endsection
