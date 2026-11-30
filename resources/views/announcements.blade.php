@extends('layouts.site')

@section('title', 'News & Announcements - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">News &amp; Announcements</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Stay Updated</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">College News &amp; Announcements</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">All official announcements and updates from {{ $collegeConfig['name'] ?? 'Bago City College' }}.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Announcements List -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($announcements as $announcement)
                    <article class="group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 border border-blue-50">
                        @if($announcement->image_url)
                        <div class="relative h-48 overflow-hidden">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" style="background-image: url('{{ $announcement->image_url }}')"></div>
                            @if($announcement->is_featured)
                            <span class="absolute top-3 left-3 bg-[#F5B800] text-[#002a52] text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-star text-[10px]"></i> Featured
                            </span>
                            @endif
                        </div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3 flex-wrap">
                                <span class="text-[#F5B800]"><i class="far fa-calendar-alt"></i></span>
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $announcement->published_date->format('d M Y') }}</span>
                            </div>
                            @if($announcement->start_date || $announcement->end_date)
                            <div class="flex items-center gap-2 mb-3 text-[11px] font-semibold text-[#0056B3] bg-blue-50 border border-blue-100 rounded-lg px-3 py-1.5 w-fit">
                                <i class="far fa-clock"></i>
                                @if($announcement->start_date && $announcement->end_date)
                                    {{ $announcement->start_date->format('d M Y') }} – {{ $announcement->end_date->format('d M Y') }}
                                @elseif($announcement->start_date)
                                    From {{ $announcement->start_date->format('d M Y') }}
                                @else
                                    Until {{ $announcement->end_date->format('d M Y') }}
                                @endif
                            </div>
                            @endif
                            <h3 class="text-base font-bold text-[#0056B3] mb-2 leading-snug group-hover:text-[#0056B3] transition-colors duration-300">{{ $announcement->title }}</h3>
                            <span class="inline-block text-[11px] font-bold text-[#0056B3] bg-blue-50 border border-blue-100 px-3 py-1 rounded-full mb-4">{{ $announcement->publishing_department }}</span>
                            <p class="text-[13px] text-gray-500 leading-relaxed mb-4 line-clamp-3">{{ $announcement->content }}</p>
                            <span class="inline-flex items-center gap-2 text-[#F5B800] text-sm font-bold">
                                <i class="fas fa-arrow-right text-xs"></i> Posted {{ $announcement->published_date->format('d F Y') }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        No announcements yet. Please check back soon.
                    </div>
                @endforelse
            </div>

            @if($announcements->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
