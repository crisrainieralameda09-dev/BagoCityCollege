@extends('layouts.site')

@section('title', 'Office of the College President - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Office of the College President</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Leadership</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">{{ $presidentContent->title ?? 'Office of the College President' }}</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $collegeConfig['name'] ?? 'Bago City College' }} · {{ $collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental' }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- President Profile -->
    <section class="bg-gray-50 py-12" x-data="{ lightbox: null, activeSection: null }">
        @php
            $presidentParagraphs = $presidentContent ? $presidentContent->paragraphs() : [];
            $presidentSections = [];
            $currentSection = null;

            foreach ($presidentParagraphs as $para) {
                $lower = strtolower(trim($para));
                $isHeading = in_array($lower, ['message', 'biography', 'background', 'profile'], true);

                if ($isHeading) {
                    if ($currentSection) {
                        $presidentSections[] = $currentSection;
                    }
                    $currentSection = ['title' => $para, 'items' => []];
                } else {
                    if (! $currentSection) {
                        $currentSection = ['title' => 'Profile', 'items' => []];
                    }
                    $currentSection['items'][] = $para;
                }
            }

            if ($currentSection) {
                $presidentSections[] = $currentSection;
            }
        @endphp

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[28px] shadow-2xl shadow-blue-900/10 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-[360px_minmax(0,1fr)]">
                    <!-- President photo panel -->
                    <div class="relative bg-gradient-to-br from-[#001f42] via-[#0056B3] to-[#002a52] px-8 py-10 md:px-10 md:py-12 flex flex-col items-center justify-center text-center overflow-hidden">
                        <div class="absolute -top-16 -left-16 w-56 h-56 rounded-full bg-white/10"></div>
                        <div class="absolute -bottom-20 -right-16 w-64 h-64 rounded-full bg-[#F5B800]/10"></div>
                        <div class="absolute top-10 right-10 w-24 h-24 rounded-full bg-white/5"></div>

                        <div class="relative">
                            <div class="w-56 h-56 md:w-64 md:h-64 rounded-full bg-white p-2 shadow-2xl shadow-black/30 ring-4 ring-[#F5B800]/70 {{ $presidentContent && $presidentContent->image_url ? 'cursor-zoom-in' : '' }}" @if($presidentContent && $presidentContent->image_url) @click="lightbox = '{{ $presidentContent->image_url }}'" @endif>
                                <div class="w-full h-full rounded-full overflow-hidden bg-gradient-to-br from-[#0056B3] to-[#002a52] flex items-center justify-center">
                                    @if($presidentContent && $presidentContent->image_url)
                                        <img src="{{ $presidentContent->image_url }}" alt="{{ $presidentContent->name ?? 'College President' }}" class="w-full h-full object-cover object-top">
                                    @else
                                        <i class="fas fa-user-tie text-7xl text-[#F5B800]"></i>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($presidentContent && $presidentContent->name)
                            <div class="relative mt-6">
                                <p class="text-2xl md:text-[1.7rem] font-extrabold text-white leading-tight">{{ $presidentContent->name }}</p>
                                @if($presidentContent->position)
                                    <span class="inline-block mt-3 bg-[#F5B800] text-[#002a52] text-xs font-extrabold uppercase tracking-[0.15em] px-4 py-1.5 rounded-full">{{ $presidentContent->position }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Message / Biography / Background -->
                    <div class="px-6 py-8 md:px-10 md:py-10">
                        <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">Leadership</span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1 mb-6">Meet the College President</h2>

                        @if(count($presidentSections) > 0)
                            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach($presidentSections as $index => $section)
                                    @php
                                        $sectionKey = strtolower(trim($section['title']));
                                        $sectionIcon = match ($sectionKey) {
                                            'message' => 'fa-comment-dots',
                                            'biography' => 'fa-book-open',
                                            'background' => 'fa-graduation-cap',
                                            default => 'fa-user-tie',
                                        };
                                    @endphp
                                    <button type="button" @click="activeSection = {{ $index }}" class="text-left bg-[#f7faff] border border-blue-100 rounded-2xl p-5 hover:shadow-xl hover:-translate-y-1 hover:border-[#F5B800]/60 transition-all duration-300 cursor-pointer w-full">
                                        <div class="flex items-center gap-3 mb-3">
                                            <span class="w-10 h-10 rounded-xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center flex-shrink-0">
                                                <i class="fas {{ $sectionIcon }}"></i>
                                            </span>
                                            <h3 class="text-base font-extrabold text-[#002a52]">{{ $section['title'] }}</h3>
                                        </div>
                                        <div class="h-1 w-10 bg-[#F5B800] rounded-full mb-3"></div>
                                        <p class="text-sm leading-[1.8] text-gray-600 line-clamp-4">{{ \Illuminate\Support\Str::limit($section['items'][0] ?? '', 220) }}</p>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0056B3] mt-3">
                                            View details <i class="fas fa-arrow-right text-[10px]"></i>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-10">President profile coming soon.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="lightbox = null" x-transition.opacity>
            <div class="relative">
                <div class="bg-white p-3 rounded-lg shadow-2xl">
                    <button @click="lightbox = null" class="absolute top-5 right-5 text-gray-600 hover:text-[#F5B800] transition-colors z-10 bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    <img :src="lightbox" alt="President photo" class="max-w-full max-h-[85vh] object-contain rounded" @click.stop>
                </div>
            </div>
        </div>

        <!-- Section Detail Modals -->
        @foreach($presidentSections as $index => $section)
            @php
                $sectionKey = strtolower(trim($section['title']));
                $sectionIcon = match ($sectionKey) {
                    'message' => 'fa-comment-dots',
                    'biography' => 'fa-book-open',
                    'background' => 'fa-graduation-cap',
                    default => 'fa-user-tie',
                };
            @endphp
            <div x-show="activeSection === {{ $index }}" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#002a52]/70 backdrop-blur-sm p-4" @click="activeSection = null" x-transition.opacity>
                <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden" @click.stop x-transition.scale.80>
                    <div class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] px-6 py-5 flex items-center gap-4">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0 shadow-lg">
                            <i class="fas {{ $sectionIcon }} text-lg"></i>
                        </span>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-xl font-extrabold text-white leading-tight">{{ $section['title'] }}</h3>
                            <p class="text-blue-200 text-xs mt-0.5">Office of the College President</p>
                        </div>
                        <button type="button" @click="activeSection = null" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors flex-shrink-0" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
                    <div class="overflow-y-auto px-6 md:px-8 py-6">
                        <div class="space-y-4 text-[15px] leading-[1.9] text-gray-700 text-justify hyphens-auto">
                            @foreach($section['items'] as $item)
                                <p>{{ $item }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endsection
