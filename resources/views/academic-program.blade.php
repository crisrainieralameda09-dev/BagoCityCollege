@extends('layouts.site')

@section('title', $program->name . ' - Bago City College')

@section('content')
    <!-- Gallery Slider -->
    @if($program->activeGalleries->count() > 0)
    <section class="bcc-hero relative h-[400px] md:h-[500px] lg:h-[550px] overflow-hidden" x-data="{
        currentSlide: 0,
        totalSlides: {{ $program->activeGalleries->count() }},
        init() {
            setInterval(() => {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            }, 5000);
        }
    }">
        @foreach($program->activeGalleries as $index => $gallery)
        <div x-show="currentSlide === {{ $index }}" x-transition:enter="transition-transform duration-500 ease-in-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform duration-500 ease-in-out" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="absolute inset-0 z-{{ $index + 1 }}">
            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?? $program->name }}" class="absolute inset-0 w-full h-full object-cover" style="object-position: center 30%;">
            <div class="absolute inset-0 bg-gradient-to-r from-[#002a52]/30 via-[#0056B3]/20 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
            <div class="relative h-full flex items-center pointer-events-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-2xl text-white">
                        <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold mb-4 leading-tight drop-shadow-lg">{{ $program->name }}</h1>
                        @if($program->degree_level)
                        <p class="text-lg md:text-xl mb-4 text-blue-50">{{ $program->degree_level }}</p>
                        @endif
                        @if($program->duration_years)
                        <p class="text-base md:text-lg text-blue-100">{{ $program->duration_years }}-year program</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Clickable areas for navigation -->
        <div @click="currentSlide = (currentSlide - 1 + totalSlides) % totalSlides" class="absolute inset-y-0 left-0 w-1/3 cursor-pointer z-20"></div>
        <div @click="currentSlide = (currentSlide + 1) % totalSlides" class="absolute inset-y-0 right-0 w-1/3 cursor-pointer z-20"></div>
    </section>
    @endif

    <!-- Page Banner (fallback if no gallery) -->
    @if($program->activeGalleries->count() === 0)
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <a href="{{ route('academics') }}" class="hover:text-[#F5B800] transition-colors">Academics</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">{{ $program->name }}</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">{{ $program->degree_level ?? 'Academic Program' }}</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">{{ $program->name }}</h1>
            @if($program->duration_years)
                <p class="text-blue-100 mt-3">{{ $program->duration_years }}-year program</p>
            @endif
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>
    @endif

    <!-- Program Details -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    @if($program->image_url)
                        <div class="h-64 md:h-80 bg-cover bg-center rounded-2xl shadow-lg mb-6 border border-gray-200" style="background-image: url('{{ $program->image_url }}')"></div>
                    @endif

                    @if($program->description)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-info-circle text-[#F5B800]"></i>
                                About This Program
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->description }}</div>
                        </div>
                    @endif

                    @if($program->benefits)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-star text-[#F5B800]"></i>
                                Program Benefits
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->benefits }}</div>
                        </div>
                    @endif

                    @if($program->career_opportunities)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-briefcase text-[#F5B800]"></i>
                                Career Opportunities
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->career_opportunities }}</div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-6 border border-gray-100 sticky top-24">
                        <h3 class="text-lg font-extrabold text-[#0056B3] mb-4">Program Details</h3>
                        <div class="space-y-4">
                            @if($program->degree_level)
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-graduation-cap text-[#0056B3] w-5"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Degree Level</p>
                                        <p class="font-semibold text-gray-800">{{ $program->degree_level }}</p>
                                    </div>
                                </div>
                            @endif
                            @if($program->duration_years)
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-clock text-[#0056B3] w-5"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Duration</p>
                                        <p class="font-semibold text-gray-800">{{ $program->duration_years }} years</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
