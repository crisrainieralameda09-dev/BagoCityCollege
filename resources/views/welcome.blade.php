@extends('layouts.site')

@section('title', 'Bago City College')

@section('content')

    <!-- Hero Carousel -->
    @if($heroSlides->count() > 0)
        <section class="bcc-hero relative mx-auto w-full max-w-[1920px] overflow-hidden bg-[#002a52]" x-data="{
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
            <div
                class="absolute -top-32 -right-32 w-[480px] h-[480px] rounded-full bg-[#F5B800]/10 blur-3xl pointer-events-none">
            </div>
            <div class="absolute -bottom-40 -left-24 w-[520px] h-[520px] rounded-full bg-white/5 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute top-10 right-[15%] w-40 h-40 rounded-full border border-[#F5B800]/20 pointer-events-none hidden lg:block">
            </div>
            <div
                class="absolute bottom-16 left-[42%] w-24 h-24 rounded-full border border-white/10 pointer-events-none hidden lg:block">
            </div>

            <div class="relative overflow-hidden h-auto md:aspect-[1364/529]">
                <div class="flex w-full md:h-full md:absolute md:inset-0 transition-transform duration-700 ease-in-out"
                    :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                    @foreach($heroSlides as $index => $slide)
                        <div class="w-full min-w-full md:h-full flex-shrink-0 relative overflow-hidden">
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}"
                                class="block w-full h-auto max-w-full md:absolute md:inset-0 md:h-full md:object-cover md:object-center">
                            <div
                                class="absolute inset-0 w-full h-full max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-6 md:py-12 flex items-center">

                                <!-- Text content -->
                                <div class="text-white max-w-2xl">
                                    <h1
                                        class="text-base sm:text-2xl md:text-5xl lg:text-[3.4rem] font-extrabold leading-[1.1] mb-1 sm:mb-2 md:mb-4 drop-shadow-lg">
                                        {{ $slide->title }}</h1>
                                    @if($slide->subtitle)
                                        <p
                                            class="text-[11px] sm:text-sm md:text-lg mb-2 sm:mb-4 md:mb-8 text-blue-100 max-w-xl leading-snug md:leading-relaxed line-clamp-2 sm:line-clamp-none">
                                            {{ $slide->subtitle }}</p>
                                    @endif
                                    @if($slide->button_text)
                                        <a href="{{ $slide->button_link }}"
                                            class="group inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#F5B800] text-[#002a52] px-3.5 py-1.5 sm:px-6 sm:py-2.5 md:px-8 md:py-3.5 rounded-full font-bold text-xs md:text-sm tracking-wide shadow-xl shadow-black/30 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl">
                                            {{ $slide->button_text }}
                                            <i
                                                class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($heroSlides->count() > 1)
                    <button type="button" @click="prev()" aria-label="Previous slide"
                        class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 md:w-14 md:h-14 text-white hover:text-[#F5B800] drop-shadow-lg flex items-center justify-center transition-all duration-200 hover:scale-110">
                        <i class="fas fa-chevron-left text-lg md:text-3xl"></i>
                    </button>
                    <button type="button" @click="next()" aria-label="Next slide"
                        class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 md:w-14 md:h-14 text-white hover:text-[#F5B800] drop-shadow-lg flex items-center justify-center transition-all duration-200 hover:scale-110">
                        <i class="fas fa-chevron-right text-lg md:text-3xl"></i>
                    </button>
                @endif
            </div>
        </section>
    @endif

    <!-- Search Results -->
    @if($searchResults)
        <section class="py-12 bg-white border-b border-gray-100">
            <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Search</span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#002a52] mt-1">Results for "{{ $searchQuery }}"
                        </h2>
                    </div>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 text-sm font-bold text-[#002a52] hover:text-[#F5B800] transition-colors">
                        <i class="fas fa-times"></i> Clear search
                    </a>
                </div>

                @php
                    $groupLabels = ['pages' => 'Pages & Modules', 'announcements' => 'Announcements', 'programs' => 'Academic Programs', 'departments' => 'Departments', 'scholarships' => 'Scholarships', 'services' => 'Services & Offices', 'downloads' => 'Downloads', 'directory' => 'Directory', 'officers' => 'Institutional Officers', 'emergency' => 'Emergency Units'];
                    $groupIcons = ['pages' => 'fa-link', 'announcements' => 'fa-newspaper', 'programs' => 'fa-graduation-cap', 'departments' => 'fa-building', 'scholarships' => 'fa-award', 'services' => 'fa-briefcase', 'downloads' => 'fa-download', 'directory' => 'fa-id-card', 'officers' => 'fa-user-tie', 'emergency' => 'fa-ambulance'];
                    $totalResults = collect($searchResults)->sum(fn($g) => $g->count());
                @endphp

                @if($totalResults === 0)
                    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-10 text-center">
                        <span
                            class="w-14 h-14 mx-auto rounded-2xl bg-[#002a52] text-[#F5B800] flex items-center justify-center mb-3"><i
                                class="fas fa-search text-xl"></i></span>
                        <p class="text-gray-600 font-semibold">No results found for "{{ $searchQuery }}"</p>
                        <p class="text-sm text-gray-400 mt-1">Try a different keyword or check the spelling.</p>
                    </div>
                @else
                    <div class="space-y-8">
                        @foreach($groupLabels as $groupKey => $groupLabel)
                            @if($searchResults[$groupKey]->count() > 0)
                                <div>
                                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-gray-400 mb-3"><i
                                            class="fas {{ $groupIcons[$groupKey] }} text-[#F5B800] mr-1.5"></i>{{ $groupLabel }}
                                        ({{ $searchResults[$groupKey]->count() }})</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($searchResults[$groupKey] as $item)
                                            <a href="{{ $item['url'] }}"
                                                class="group bg-gray-50 hover:bg-[#002a52] border border-gray-100 hover:border-[#002a52] rounded-xl p-4 transition-all duration-200">
                                                <h4
                                                    class="text-sm font-extrabold text-[#002a52] group-hover:text-white transition-colors leading-snug">
                                                    {{ $item['title'] }}</h4>
                                                @if($item['snippet'])
                                                    <p class="text-xs text-gray-500 group-hover:text-blue-100 mt-1.5 line-clamp-2 leading-relaxed">
                                                        {{ $item['snippet'] }}</p>
                                                @endif
                                                @if($item['meta'])
                                                    <p class="text-[11px] text-gray-400 group-hover:text-blue-200 mt-2"><i
                                                            class="fas fa-tag mr-1"></i>{{ $item['meta'] }}</p>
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
        <section id="bcc-news" class="pt-2 pb-8 bg-[#f4f8fd] scroll-mt-24" x-data="{
                current: 0,
                total: {{ $announcementPages->count() }},
                init() {
                    if (this.total > 1) {
                        setInterval(() => { this.current = (this.current + 1) % this.total; }, 5000);
                    }
                }
            }">
            <div class="bcc-news-header max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
                    <div class="text-center sm:text-left">
                        <h2 class="text-3xl md:text-4xl font-extrabold text-[#002a52]">College News & Announcements</h2>
                        <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-2 mx-auto sm:mx-0"></div>
                    </div>
                    <a href="{{ route('announcements') }}"
                        class="group hidden sm:inline-flex items-center gap-2 border-2 border-[#002a52] text-[#002a52] hover:bg-[#002a52] hover:text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300">
                        See All <i
                            class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
            <div class="bcc-news-cards max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden">
                    <div class="flex transition-transform duration-500 ease-in-out"
                        :style="'transform: translateX(-' + (current * 100) + '%)'">
                        @foreach($announcementPages as $page)
                            <div class="w-full flex-shrink-0 grid grid-cols-1 max-md:grid-rows-3 md:grid-cols-2 md:max-lg:grid-rows-2 lg:grid-cols-3 gap-8">
                                @foreach($page as $announcement)
                                    <article
                                        class="group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 border border-blue-50">
                                        @if($announcement->image_url)
                                            <div class="relative h-52 overflow-hidden">
                                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                                    style="background-image: url('{{ $announcement->image_url }}')"></div>
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                </div>
                                                @if($announcement->is_featured)
                                                    <span
                                                        class="absolute top-3 left-3 bg-[#F5B800] text-[#002a52] text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1">
                                                        <i class="fas fa-star text-[10px]"></i> Featured
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="p-6">
                                            <div class="flex items-center gap-3 mb-3">
                                                <span
                                                    class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ $announcement->published_date->format('d F Y') }}</span>
                                            </div>
                                            @if($announcement->start_date || $announcement->end_date)
                                                <div
                                                    class="flex items-center gap-2 mb-3 text-[11px] font-semibold text-[#002a52] bg-blue-50 border border-blue-100 rounded-lg px-3 py-1.5 w-fit">
                                                    <i class="far fa-clock"></i>
                                                    @if($announcement->start_date && $announcement->end_date)
                                                        {{ $announcement->start_date->format('d M Y') }} –
                                                        {{ $announcement->end_date->format('d M Y') }}
                                                    @elseif($announcement->start_date)
                                                        From {{ $announcement->start_date->format('d M Y') }}
                                                    @else
                                                        Until {{ $announcement->end_date->format('d M Y') }}
                                                    @endif
                                                </div>
                                            @endif
                                            <h3
                                                class="text-lg font-bold text-[#002a52] mb-2 leading-snug group-hover:text-[#002a52] transition-colors duration-300">
                                                {{ $announcement->title }}</h3>
                                            <span
                                                class="inline-block text-[11px] font-bold text-[#002a52] bg-blue-50 border border-blue-100 px-3 py-1 rounded-full mb-4">{{ $announcement->publishing_department }}</span>
                                            <a href="{{ route('announcements') }}"
                                                class="inline-flex items-center gap-2 text-[#F5B800] hover:text-[#F5B800] text-sm font-bold transition-colors duration-300">
                                                Read More <i
                                                    class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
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
                            <button @click="current = {{ $pageIndex }}" class="w-3 h-3 rounded-full transition-all duration-300"
                                :class="current === {{ $pageIndex }} ? 'bg-[#F5B800] w-8' : 'bg-[#002a52]/30 hover:bg-[#002a52]/60'"></button>
                        @endforeach
                    </div>
                @endif
                <div class="flex sm:hidden justify-center mt-8">
                    <a href="{{ route('announcements') }}"
                        class="group inline-flex items-center gap-2 border-2 border-[#002a52] text-[#002a52] hover:bg-[#002a52] hover:text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300">
                        See All <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

@endsection