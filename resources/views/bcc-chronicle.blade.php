@extends('layouts.site')

@section('title', 'The BCC Chronicle - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">The BCC Chronicle</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Campus Publication</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">The BCC Chronicle</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $module['banner_subtitle'] }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Chronicle Stories -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">{{ $module['section_label'] }}</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">{{ $module['section_title'] }}</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>

            @if($announcements->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($announcements as $announcement)
                        <article class="group bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            @if($announcement->image_url)
                                <div class="relative h-52 overflow-hidden">
                                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" style="background-image: url('{{ $announcement->image_url }}')"></div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                                    @if($announcement->publishing_department)
                                        <span class="absolute top-3 left-3 bg-[#F5B800] text-[#002a52] text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">{{ $announcement->publishing_department }}</span>
                                    @endif
                                </div>
                            @elseif($announcement->publishing_department)
                                <div class="px-5 pt-4">
                                    <span class="bg-[#F5B800] text-[#002a52] text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">{{ $announcement->publishing_department }}</span>
                                </div>
                            @endif
                            <div class="p-5">
                                <h3 class="text-lg font-extrabold text-gray-800 leading-snug group-hover:text-[#0056B3] transition-colors">{{ $announcement->title }}</h3>
                                <div class="flex items-center gap-3 mt-2 text-xs text-gray-400">
                                    @if($announcement->published_date)
                                        <span class="flex items-center gap-1"><i class="far fa-calendar-alt"></i> {{ $announcement->published_date->format('M d, Y') }}</span>
                                    @endif
                                    <span class="flex items-center gap-1"><i class="fas fa-newspaper"></i> BCC Chronicle</span>
                                </div>
                                <p class="mt-3 text-sm text-gray-600 leading-relaxed line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 160) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="text-center mt-10">
                    <a href="{{ route('announcements') }}" class="inline-flex items-center gap-2 border-2 border-[#0056B3] text-[#0056B3] hover:bg-[#0056B3] hover:text-white px-8 py-3 rounded-full text-sm font-bold transition-all duration-300">
                        View All Announcements <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow p-10 text-center">
                    <span class="w-16 h-16 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center mb-4"><i class="fas fa-newspaper text-2xl"></i></span>
                    <h3 class="text-lg font-extrabold text-gray-800">{{ $module['empty_title'] }}</h3>
                    <p class="text-gray-500 mt-2 text-sm">{{ $module['empty_text'] }}</p>
                </div>
            @endif
        </div>
    </section>
@endsection
