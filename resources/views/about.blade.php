@extends('layouts.site')

@section('title', 'About Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'About Us',
        'eyebrow' => 'Who We Are',
        'heading' => $aboutContent->title ?? ($collegeConfig['name'] ?? 'Bago City College'),
        'subtitle' => ($collegeConfig['abbreviation'] ?? 'BCC').' · Bago City, Negros Occidental',
    ])

    <!-- About Content -->
    <section class="bg-gray-50 py-10">
        <div class="mx-auto max-w-[100rem] px-4 sm:px-6 lg:px-10">
            @php
                $aboutParagraphs = $aboutContent ? $aboutContent->paragraphs() : [];
                $aboutSlides = [];
                $currentSlide = [];

                foreach ($aboutParagraphs as $para) {
                    $lower = strtolower(trim($para));
                    $isHeading = in_array($lower, ['our mission', 'our vision', 'mission', 'vision'], true);

                    if ($isHeading) {
                        if (! empty($currentSlide)) {
                            $aboutSlides[] = $currentSlide;
                        }
                        $currentSlide = [['text' => $para, 'heading' => true]];
                    } elseif (! empty($currentSlide) && ($currentSlide[0]['heading'] ?? false)) {
                        $currentSlide[] = ['text' => $para, 'heading' => false];
                    } else {
                        if (! empty($currentSlide)) {
                            $aboutSlides[] = $currentSlide;
                        }
                        $currentSlide = [['text' => $para, 'heading' => false]];
                    }
                }

                if (! empty($currentSlide)) {
                    $aboutSlides[] = $currentSlide;
                }
            @endphp

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
                @if($aboutContent && $aboutContent->image_url)
                    <div class="relative aspect-video overflow-hidden border-b-4 border-[#F5B800] bg-[#002a52] lg:aspect-[11/5]">
                        <img src="{{ $aboutContent->image_url }}" alt="{{ $aboutContent->title ?? 'Bago City College' }}" class="absolute inset-0 h-full w-full object-cover object-[center_65%]">
                    </div>
                @endif

                <div class="px-5 py-7 sm:px-10 sm:py-10 lg:px-16 lg:py-12">
                    @if(count($aboutSlides) > 0)
                        <div class="mx-auto max-w-[88ch]"
                             x-data="{ currentSlide: 0, totalSlides: {{ count($aboutSlides) }} }">
                            <div class="grid">
                                @foreach($aboutSlides as $index => $slide)
                                    <div class="col-start-1 row-start-1 min-w-0 space-y-4 break-words text-base leading-relaxed text-slate-700 sm:text-lg sm:leading-relaxed"
                                         @if($index > 0) x-cloak @endif
                                         :class="currentSlide === {{ $index }} ? 'visible' : 'invisible pointer-events-none'">
                                        @foreach($slide as $item)
                                            @if($item['heading'])
                                                <h2 class="text-2xl font-bold text-[#002a52]">{{ $item['text'] }}</h2>
                                            @else
                                                <p>{{ $item['text'] }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            @if(count($aboutSlides) > 1)
                                <div class="mt-7 flex items-center justify-between gap-4 border-t border-slate-200 pt-5">
                                    <span class="text-sm font-semibold tabular-nums text-slate-600" x-text="String(currentSlide + 1).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0')"></span>
                                    <button type="button" @click="currentSlide = (currentSlide + 1) % totalSlides" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-[#0056B3] px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#002a52] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056B3]">
                                        Next
                                        <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="py-8 text-center text-slate-600">About content coming soon.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
