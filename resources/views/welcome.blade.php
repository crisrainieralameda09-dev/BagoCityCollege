@extends('layouts.site')

@section('title', 'Bago City College')

@section('content')

    <!-- Hero Carousel -->
    @if($heroSlides->count() > 0)
    <section class="bcc-hero relative w-screen max-w-none overflow-hidden bg-gradient-to-br from-[#001f42] via-[#002a52] to-[#0056B3]" x-data="{
        currentSlide: 0,
        totalSlides: {{ $heroSlides->count() }},
        go(i) { this.currentSlide = (i + this.totalSlides) % this.totalSlides; },
        next() { this.go(this.currentSlide + 1); },
        prev() { this.go(this.currentSlide - 1); },
        init() {
            setInterval(() => { this.next(); }, 6000);
        }
    }">
        <!-- Decorative background -->
        <div class="absolute -top-32 -right-32 w-[480px] h-[480px] rounded-full bg-[#F5B800]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-24 w-[520px] h-[520px] rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
        <div class="absolute top-10 right-[15%] w-40 h-40 rounded-full border border-[#F5B800]/20 pointer-events-none hidden lg:block"></div>
        <div class="absolute bottom-16 left-[42%] w-24 h-24 rounded-full border border-white/10 pointer-events-none hidden lg:block"></div>

        <div class="relative grid">
        @foreach($heroSlides as $index => $slide)
        <div x-show="currentSlide === {{ $index }}" x-transition:enter="transition-opacity duration-700 ease-in-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-500 ease-in-out" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="col-start-1 row-start-1">
            <div class="absolute inset-0 bg-cover bg-center opacity-[0.14]" style="background-image: url('{{ $slide->image_url }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-[#001f42]/90 via-[#002a52]/80 to-[#0056B3]/70"></div>
            <div class="relative max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8 pt-10 md:pt-14 pb-16 md:pb-20 grid grid-cols-1 lg:grid-cols-[0.85fr_1.15fr] gap-8 lg:gap-12 items-center">

                <!-- Text content -->
                <div class="text-white order-2 lg:order-1">
                    <span class="inline-flex items-center gap-2 bg-[#F5B800] text-[#002a52] text-[11px] font-extrabold uppercase tracking-[0.25em] px-4 py-1.5 rounded-full mb-5 shadow-lg shadow-black/20">
                        <i class="fas fa-university"></i> Bago City College
                    </span>
                    <h1 class="text-3xl md:text-5xl lg:text-[3.4rem] font-extrabold leading-[1.1] mb-4 drop-shadow-lg">{{ $slide->title }}</h1>
                    @if($slide->subtitle)
                    <p class="text-base md:text-lg mb-8 text-blue-100 max-w-xl leading-relaxed">{{ $slide->subtitle }}</p>
                    @endif
                    @if($slide->button_text)
                    <a href="{{ $slide->button_link }}" class="group inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#F5B800] text-[#002a52] px-8 py-3.5 rounded-full font-bold text-sm tracking-wide shadow-xl shadow-black/30 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl">
                        {{ $slide->button_text }}
                        <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                    @endif
                </div>

                <!-- Image showcase -->
                <div class="order-1 lg:order-2">
                    <div class="relative rounded-[1.75rem] overflow-hidden border border-white/15 shadow-2xl shadow-black/40 bg-white/5 backdrop-blur-sm">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#F5B800]/10 via-transparent to-[#0056B3]/20 pointer-events-none"></div>
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="relative w-full h-[300px] sm:h-[380px] lg:h-[500px] xl:h-[540px] object-contain">
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between pointer-events-none">
                            <span class="bg-[#002a52]/70 backdrop-blur text-white text-[11px] font-bold uppercase tracking-[0.2em] px-3 py-1.5 rounded-full">{{ $slide->title }}</span>
                            <span class="bg-[#F5B800] text-[#002a52] text-[11px] font-extrabold px-3 py-1.5 rounded-full">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($heroSlides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        </div>

        <!-- Carousel controls -->
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-4">
            <button @click="prev()" class="w-10 h-10 rounded-full bg-white/10 hover:bg-[#F5B800] hover:text-[#002a52] text-white border border-white/20 flex items-center justify-center transition-all duration-200 backdrop-blur" aria-label="Previous slide">
                <i class="fas fa-chevron-left text-sm"></i>
            </button>
            <div class="flex items-center gap-2">
                @foreach($heroSlides as $index => $slide)
                <button @click="go({{ $index }})" class="w-2.5 h-2.5 rounded-full transition-all duration-300" :class="currentSlide === {{ $index }} ? 'bg-[#F5B800] w-7' : 'bg-white/40 hover:bg-white/70'" aria-label="Go to slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <button @click="next()" class="w-10 h-10 rounded-full bg-white/10 hover:bg-[#F5B800] hover:text-[#002a52] text-white border border-white/20 flex items-center justify-center transition-all duration-200 backdrop-blur" aria-label="Next slide">
                <i class="fas fa-chevron-right text-sm"></i>
            </button>
        </div>
    </section>
    @endif

    <!-- Search Results -->
    @if($searchResults)
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Search</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1">Results for "{{ $searchQuery }}"</h2>
                </div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0056B3] hover:text-[#F5B800] transition-colors">
                    <i class="fas fa-times"></i> Clear search
                </a>
            </div>

            @php
                $groupLabels = ['pages' => 'Pages & Modules', 'announcements' => 'Announcements', 'programs' => 'Academic Programs', 'departments' => 'Departments', 'scholarships' => 'Scholarships', 'services' => 'Services & Offices', 'downloads' => 'Downloads', 'directory' => 'Directory', 'officers' => 'Institutional Officers', 'emergency' => 'Emergency Units'];
                $groupIcons = ['pages' => 'fa-link', 'announcements' => 'fa-newspaper', 'programs' => 'fa-graduation-cap', 'departments' => 'fa-building', 'scholarships' => 'fa-award', 'services' => 'fa-briefcase', 'downloads' => 'fa-download', 'directory' => 'fa-id-card', 'officers' => 'fa-user-tie', 'emergency' => 'fa-ambulance'];
                $totalResults = collect($searchResults)->sum(fn ($g) => $g->count());
            @endphp

            @if($totalResults === 0)
                <div class="bg-gray-50 rounded-2xl border border-gray-100 p-10 text-center">
                    <span class="w-14 h-14 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center mb-3"><i class="fas fa-search text-xl"></i></span>
                    <p class="text-gray-600 font-semibold">No results found for "{{ $searchQuery }}"</p>
                    <p class="text-sm text-gray-400 mt-1">Try a different keyword or check the spelling.</p>
                </div>
            @else
                <div class="space-y-8">
                    @foreach($groupLabels as $groupKey => $groupLabel)
                        @if($searchResults[$groupKey]->count() > 0)
                            <div>
                                <h3 class="text-sm font-extrabold uppercase tracking-wider text-gray-400 mb-3"><i class="fas {{ $groupIcons[$groupKey] }} text-[#F5B800] mr-1.5"></i>{{ $groupLabel }} ({{ $searchResults[$groupKey]->count() }})</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($searchResults[$groupKey] as $item)
                                        <a href="{{ $item['url'] }}" class="group bg-gray-50 hover:bg-[#0056B3] border border-gray-100 hover:border-[#0056B3] rounded-xl p-4 transition-all duration-200">
                                            <h4 class="text-sm font-extrabold text-[#002a52] group-hover:text-white transition-colors leading-snug">{{ $item['title'] }}</h4>
                                            @if($item['snippet'])
                                                <p class="text-xs text-gray-500 group-hover:text-blue-100 mt-1.5 line-clamp-2 leading-relaxed">{{ $item['snippet'] }}</p>
                                            @endif
                                            @if($item['meta'])
                                                <p class="text-[11px] text-gray-400 group-hover:text-blue-200 mt-2"><i class="fas fa-tag mr-1"></i>{{ $item['meta'] }}</p>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- News & Announcements Section -->
    @if($announcements->count() > 0)
    @php $announcementPages = $announcements->chunk(3); @endphp
    <section class="py-20 bg-[#f4f8fd]" x-data="{
        current: 0,
        total: {{ $announcementPages->count() }},
        init() {
            if (this.total > 1) {
                setInterval(() => { this.current = (this.current + 1) % this.total; }, 5000);
            }
        }
    }">
        <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10">
                <div>
                    <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Stay Updated</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-[#0056B3] mt-1">College News & Announcements</h2>
                    <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3"></div>
                </div>
                <a href="{{ route('announcements') }}" class="group inline-flex items-center gap-2 border-2 border-[#0056B3] text-[#0056B3] hover:bg-[#0056B3] hover:text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300">
                    See All <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="relative overflow-hidden">
                <div class="flex transition-transform duration-500 ease-in-out" :style="'transform: translateX(-' + (current * 100) + '%)'">
                    @foreach($announcementPages as $page)
                    <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach($page as $announcement)
                        <article class="group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 border border-blue-50">
                            @if($announcement->image_url)
                            <div class="relative h-52 overflow-hidden">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" style="background-image: url('{{ $announcement->image_url }}')"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                @if($announcement->is_featured)
                                <span class="absolute top-3 left-3 bg-[#F5B800] text-[#002a52] text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1">
                                    <i class="fas fa-star text-[10px]"></i> Featured
                                </span>
                                @endif
                            </div>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $announcement->published_date->format('d F Y') }}</span>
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
                                <h3 class="text-lg font-bold text-[#0056B3] mb-2 leading-snug group-hover:text-[#0056B3] transition-colors duration-300">{{ $announcement->title }}</h3>
                                <span class="inline-block text-[11px] font-bold text-[#0056B3] bg-blue-50 border border-blue-100 px-3 py-1 rounded-full mb-4">{{ $announcement->publishing_department }}</span>
                                <a href="{{ route('announcements') }}" class="inline-flex items-center gap-2 text-[#F5B800] hover:text-[#F5B800] text-sm font-bold transition-colors duration-300">
                                    Read More <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
            @if($announcementPages->count() > 1)
            <div class="flex justify-center gap-2 mt-8">
                @foreach($announcementPages as $pageIndex => $page)
                <button @click="current = {{ $pageIndex }}" class="w-3 h-3 rounded-full transition-all duration-300" :class="current === {{ $pageIndex }} ? 'bg-[#F5B800] w-8' : 'bg-[#0056B3]/30 hover:bg-[#0056B3]/60'"></button>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- Floating Chat Widget -->
    <div x-data="{ chatOpen: false }" class="fixed bottom-6 right-6 z-50">
        <div x-show="chatOpen" x-transition class="mb-4 w-80 bg-white rounded-2xl shadow-2xl border border-blue-100 overflow-hidden">
            <div class="bg-gradient-to-r from-[#002a52] to-[#0056B3] text-white p-4 flex items-center gap-3">
                <img src="/storage/bcc_logo.png" alt="BCC" class="h-9 w-9 object-contain rounded-full bg-white p-0.5">
                <div>
                    <h3 class="font-bold text-sm">Got an Inquiry?</h3>
                    <p class="text-xs text-blue-200 flex items-center gap-1.5"><span class="w-2 h-2 bg-green-400 rounded-full inline-block"></span> BCC Support Online</p>
                </div>
            </div>
            <div class="p-4">
                <p class="text-gray-600 text-sm mb-4">How can we help you today?</p>
                <div class="flex gap-2">
                    <input type="text" placeholder="Type your message..." class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-[#0056B3] focus:ring-1 focus:ring-[#0056B3]">
                    <button class="bg-[#F5B800] hover:bg-[#F5B800] text-[#002a52] w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-105 shrink-0">
                        <i class="fas fa-paper-plane text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
        <button @click="chatOpen = !chatOpen" class="bg-[#F5B800] hover:bg-[#F5B800] text-[#002a52] w-14 h-14 rounded-full shadow-xl shadow-[#F5B800]/30 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:rotate-6">
            <i class="fas fa-comments text-xl"></i>
        </button>
    </div>

@endsection
