@extends('layouts.site')

@section('title', $department->name . ' - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_340px] xl:grid-cols-[minmax(0,1fr)_380px] gap-8 items-center">
                <div>
                    <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                        <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                        <i class="fas fa-chevron-right text-[9px]"></i>
                        <a href="{{ route('academics') }}" class="hover:text-[#F5B800] transition-colors">Academics</a>
                        <i class="fas fa-chevron-right text-[9px]"></i>
                        <span class="text-[#F5B800] font-semibold">{{ $department->name }}</span>
                    </nav>
                    <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Academic Department</span>
                    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">{{ $department->name }}</h1>
                    @if($department->tagline)
                        <p class="text-blue-100 mt-3 text-lg">{{ $department->tagline }}</p>
                    @endif
                </div>

                @if($department->activePosters->count() > 0)
                    <div class="w-full max-w-sm mx-auto lg:mx-0 lg:max-w-none"
                         x-data="{ currentSlide: 0, totalSlides: {{ $department->activePosters->count() }}, init() { if (this.totalSlides > 1) { setInterval(() => { this.currentSlide = (this.currentSlide + 1) % this.totalSlides; }, 4000); } } }">
                        <div class="relative h-44 md:h-52 rounded-2xl overflow-hidden border border-white/20 bg-white/10 shadow-2xl">
                            @foreach($department->activePosters as $index => $poster)
                                <div x-show="currentSlide === {{ $index }}" x-transition:enter="transition-transform duration-500 ease-in-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform duration-500 ease-in-out" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="absolute inset-0">
                                    @if($poster->image_url)
                                        <img src="{{ $poster->image_url }}" alt="{{ $poster->title }}" class="absolute inset-0 h-full w-full object-cover">
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#002a52]/90 via-[#0056B3]/30 to-transparent"></div>
                                    <div class="absolute inset-x-0 bottom-0 p-4">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#F5B800]">Poster &amp; Announcement</p>
                                        <h3 class="text-base md:text-lg font-extrabold leading-snug">{{ $poster->title }}</h3>
                                        @if($poster->date)
                                            <p class="text-xs text-blue-100 mt-1">{{ $poster->date->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if($department->activePosters->count() > 1)
                                <div class="absolute top-3 right-3 z-20 flex gap-1.5">
                                    @foreach($department->activePosters as $index => $poster)
                                        <button type="button" @click="currentSlide = {{ $index }}" class="h-1.5 rounded-full transition-all duration-300" :class="currentSlide === {{ $index }} ? 'w-5 bg-[#F5B800]' : 'w-1.5 bg-white/60 hover:bg-white'" aria-label="Go to slide {{ $index + 1 }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Department Overview -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    @if($department->image_url)
                        <div class="h-64 md:h-80 bg-cover bg-center rounded-2xl shadow-lg mb-6 border border-gray-200" style="background-image: url('{{ $department->image_url }}')"></div>
                    @endif

                    @if($department->description)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-info-circle text-[#F5B800]"></i>
                                About This Department
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $department->description }}</div>
                        </div>
                    @endif

                    @if($department->curriculum)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-book text-[#F5B800]"></i>
                                Curriculum Highlights
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $department->curriculum }}</div>
                        </div>
                    @endif

                    @if($department->career_opportunities)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-briefcase text-[#F5B800]"></i>
                                Career Opportunities
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $department->career_opportunities }}</div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-6 border border-gray-100 sticky top-24">
                        <h3 class="text-lg font-extrabold text-[#0056B3] mb-4">Department Info</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-university text-[#0056B3] w-5"></i>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">Department</p>
                                    <p class="font-semibold text-gray-800">{{ $department->name }}</p>
                                </div>
                            </div>
                            @if($department->tagline)
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-tag text-[#0056B3] w-5"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Tagline</p>
                                        <p class="font-semibold text-gray-800">{{ $department->tagline }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements Carousel -->
    @if($department->activeAchievements->count() > 0)
    <section class="bg-white py-10" x-data="{ currentSlide: 0, totalSlides: {{ $department->activeAchievements->count() }}, init() { setInterval(() => { this.currentSlide = (this.currentSlide + 1) % this.totalSlides; }, 5000); } }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Achievements</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">Department Achievements</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>

            <div class="relative">
                @foreach($department->activeAchievements as $index => $achievement)
                <div x-show="currentSlide === {{ $index }}" x-transition:enter="transition-transform duration-500 ease-in-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform duration-500 ease-in-out" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="absolute inset-0 z-{{ $index + 1 }}">
                    <div class="bg-gray-50 rounded-2xl shadow-lg overflow-hidden">
                        <div class="h-64 md:h-96 bg-cover bg-center" style="background-image: url('{{ $achievement->image_url }}')"></div>
                        <div class="p-5 md:p-6">
                            <h3 class="text-xl font-extrabold text-[#0056B3] mb-2">{{ $achievement->title }}</h3>
                            @if($achievement->date)
                                <p class="text-sm text-gray-500 mb-3">{{ $achievement->date->format('F d, Y') }}</p>
                            @endif
                            @if($achievement->description)
                                <p class="text-gray-700 leading-relaxed">{{ $achievement->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Navigation Arrows -->
                <button @click="currentSlide = (currentSlide - 1 + totalSlides) % totalSlides" class="absolute left-5 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-[#0056B3] w-12 h-12 rounded-full shadow-lg transition-all duration-300 hover:scale-110 z-10">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button @click="currentSlide = (currentSlide + 1) % totalSlides" class="absolute right-5 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-[#0056B3] w-12 h-12 rounded-full shadow-lg transition-all duration-300 hover:scale-110 z-10">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>
    @endif

    <!-- Posters Gallery -->
    @if($department->activePosters->count() > 0)
    <section class="bg-gray-50 py-10" x-data="{ lightbox: null }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Posters & Announcements</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">Department Posters</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($department->activePosters as $poster)
                <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 cursor-pointer" @click="lightbox = '{{ $poster->image_url }}'">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $poster->image_url }}')"></div>
                    <div class="p-5">
                        <h3 class="text-lg font-extrabold text-gray-800 mb-2">{{ $poster->title }}</h3>
                        @if($poster->date)
                            <p class="text-sm text-gray-500 mb-2">{{ $poster->date->format('F d, Y') }}</p>
                        @endif
                        @if($poster->description)
                            <p class="text-sm text-gray-600 line-clamp-3">{{ $poster->description }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="lightbox = null" x-transition.opacity>
            <div class="relative">
                <div class="bg-white p-3 rounded-lg shadow-2xl">
                    <button @click="lightbox = null" class="absolute top-5 right-5 text-gray-600 hover:text-[#F5B800] transition-colors z-10 bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    <img :src="lightbox" alt="Poster" class="max-w-full max-h-[85vh] object-contain rounded" @click.stop>
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection
