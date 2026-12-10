@extends('layouts.site')

@section('title', 'History & Mandate - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'History & Mandate',
        'eyebrow' => 'Our Story',
        'heading' => $historyContent->title ?? 'History & Mandate',
        'subtitle' => ($collegeConfig['name'] ?? 'Bago City College').' · '.($collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental'),
    ])

    <!-- Content -->
    <section class="bg-gray-50 py-10">
        <div class="mx-auto max-w-[100rem] px-4 sm:px-6 lg:px-10">
            @php
                $historyParagraphs = $historyContent ? $historyContent->paragraphs() : [];
                $historySlides = [];
                $currentSlide = [];

                foreach ($historyParagraphs as $para) {
                    $lower = strtolower(trim($para));
                    $isHeading = in_array($lower, ['our mission', 'our vision', 'mission', 'vision', 'mandate', 'our mandate', 'history', 'our history'], true);

                    if ($isHeading) {
                        if (! empty($currentSlide)) {
                            $historySlides[] = $currentSlide;
                        }
                        $currentSlide = [['text' => $para, 'heading' => true]];
                    } elseif (! empty($currentSlide) && ($currentSlide[0]['heading'] ?? false)) {
                        $currentSlide[] = ['text' => $para, 'heading' => false];
                    } else {
                        if (! empty($currentSlide)) {
                            $historySlides[] = $currentSlide;
                        }
                        $currentSlide = [['text' => $para, 'heading' => false]];
                    }
                }

                if (! empty($currentSlide)) {
                    $historySlides[] = $currentSlide;
                }
            @endphp

            <div class="bg-white rounded-2xl shadow-xl shadow-blue-900/5 overflow-hidden">
                <div class="grid grid-cols-1 {{ $historyContent && $historyContent->image_url ? 'lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]' : '' }}">
                    @if($historyContent && $historyContent->image_url)
                        <div class="relative h-full min-h-[340px] lg:min-h-[620px] overflow-hidden bg-[#002a52]">
                            <img src="{{ $historyContent->image_url }}" alt="{{ $historyContent->title ?? 'History & Mandate' }}" class="absolute inset-0 h-full w-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#002a52]/80 via-[#002a52]/10 to-transparent"></div>
                            <div class="absolute bottom-5 left-5 right-5">
                                <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">Our Story</span>
                                <p class="text-white/90 text-sm mt-1">{{ $collegeConfig['name'] ?? 'Bago City College' }} · {{ $collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental' }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="px-6 md:px-8 py-6 md:py-8 {{ $historyContent && $historyContent->image_url ? '' : 'lg:col-span-2' }}">
                        @if(count($historySlides) > 0)
                            <div class="flex min-h-[340px] flex-col lg:min-h-[560px]"
                                 x-data="{ currentSlide: 0, totalSlides: {{ count($historySlides) }} }">
                                <div class="grid flex-1">
                                    @foreach($historySlides as $index => $slide)
                                        <div class="col-start-1 row-start-1"
                                             :class="currentSlide === {{ $index }} ? 'opacity-100 visible' : 'opacity-0 invisible pointer-events-none'">
                                            <div class="text-[15px] leading-[1.8] text-gray-700 text-justify space-y-4">
                                                @foreach($slide as $item)
                                                    @if($item['heading'])
                                                        <h3 class="text-lg font-extrabold text-[#0056B3]">{{ $item['text'] }}</h3>
                                                    @else
                                                        <p>{{ $item['text'] }}</p>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if(count($historySlides) > 1)
                                    <div class="mt-6 flex items-center justify-between gap-4 border-t border-gray-100 pt-4">
                                        <span class="text-xs font-bold text-gray-400" x-text="String(currentSlide + 1).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0')"></span>
                                        <button type="button" @click="currentSlide = (currentSlide + 1) % totalSlides" class="inline-flex items-center gap-2 bg-[#0056B3] hover:bg-[#002a52] text-white text-sm font-bold px-5 py-2.5 rounded-full transition-colors">
                                            Next
                                            <i class="fas fa-arrow-right text-xs"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">History &amp; Mandate content coming soon.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
