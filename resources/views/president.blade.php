@extends('layouts.site')

@section('title', 'Office of the College President - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Office of the College President',
        'eyebrow' => 'Leadership',
        'heading' => $presidentContent->title ?? 'Office of the College President',
        'subtitle' => ($collegeConfig['name'] ?? 'Bago City College').' · '.($collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental'),
    ])

    <!-- President Profile -->
    <section aria-labelledby="president-profile-title" class="bg-slate-50 py-8 sm:py-12">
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

        <div class="mx-auto max-w-[88rem] px-4 sm:px-6 lg:px-10">
            <div class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-[minmax(15rem,0.85fr)_minmax(0,1.8fr)]">
                <figure class="flex min-w-0 flex-col items-center justify-center gap-5 bg-[#002a52] p-6 text-center text-white sm:p-8 lg:p-10">
                    @if($presidentContent?->image_url)
                        <button type="button" data-president-dialog="president-portrait" aria-haspopup="dialog" aria-controls="president-portrait" aria-label="Enlarge the president’s portrait"
                            class="group relative w-full max-w-[16rem] overflow-hidden rounded-xl border border-white/25 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#F5B800]">
                            <img src="{{ $presidentContent->image_url }}" alt="{{ $presidentContent->name ?? 'College President' }}" class="aspect-[9/10] w-full object-cover object-top">
                            <span class="absolute bottom-3 right-3 grid h-9 w-9 place-items-center rounded-full bg-[#002a52]/90 text-white transition-colors group-hover:bg-[#0056B3]" aria-hidden="true">
                                <i class="fas fa-expand text-sm"></i>
                            </span>
                        </button>
                    @else
                        <div class="grid aspect-square w-28 place-items-center rounded-full border border-white/20 bg-white/10 text-4xl text-[#F5B800]" aria-hidden="true">
                            <i class="fas fa-user-tie"></i>
                        </div>
                    @endif

                    @if($presidentContent?->name || $presidentContent?->position)
                        <figcaption class="w-full max-w-xs break-words">
                            <div class="mx-auto mb-3 h-0.5 w-10 bg-[#F5B800]" aria-hidden="true"></div>
                            @if($presidentContent->name)
                                <p class="text-2xl font-bold leading-snug tracking-tight lg:text-3xl">{{ $presidentContent->name }}</p>
                            @endif
                            @if($presidentContent->position)
                                <p class="mt-1.5 text-sm font-semibold leading-relaxed text-blue-100">{{ $presidentContent->position }}</p>
                            @endif
                        </figcaption>
                    @endif
                </figure>

                <div class="min-w-0 px-5 py-7 sm:p-8 lg:px-12 lg:py-10">
                    <h2 id="president-profile-title" class="text-2xl font-bold leading-tight tracking-tight text-[#002a52] sm:text-3xl">Meet the College President</h2>

                    @if(count($presidentSections) > 0)
                        <ul role="list" class="mt-5 divide-y divide-slate-200 border-y border-slate-200">
                            @foreach($presidentSections as $index => $section)
                                @php
                                    $sectionIcon = match (strtolower(trim($section['title']))) {
                                        'message' => 'fa-comment-dots',
                                        'biography' => 'fa-book-open',
                                        'background' => 'fa-graduation-cap',
                                        default => 'fa-user-tie',
                                    };
                                @endphp
                                <li>
                                    <button type="button" data-president-dialog="president-section-{{ $index }}" aria-haspopup="dialog" aria-controls="president-section-{{ $index }}"
                                        aria-labelledby="president-section-label-{{ $index }}"
                                        class="group grid w-full grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3 px-1 py-4 text-left transition-colors hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056B3] sm:gap-4 sm:px-3 sm:py-5">
                                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-blue-50 text-[#0056B3]" aria-hidden="true">
                                            <i class="fas {{ $sectionIcon }}"></i>
                                        </span>
                                        <span class="min-w-0">
                                            <span id="president-section-label-{{ $index }}" class="block break-words text-base font-bold leading-snug text-[#002a52] sm:text-lg">{{ $section['title'] }}</span>
                                            @if(isset($section['items'][0]))
                                                <span class="mt-1 block line-clamp-2 break-words text-sm leading-relaxed text-slate-600">{{ $section['items'][0] }}</span>
                                            @endif
                                        </span>
                                        <span class="grid h-8 w-8 place-items-center rounded-full text-[#0056B3] transition-colors group-hover:bg-[#0056B3] group-hover:text-white sm:h-9 sm:w-9" aria-hidden="true">
                                            <i class="fas fa-arrow-right text-xs"></i>
                                        </span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-4 text-slate-600">President profile coming soon.</p>
                    @endif
                </div>
            </div>
        </div>

        @if($presidentContent?->image_url)
            <dialog id="president-portrait" aria-labelledby="president-portrait-title"
                class="m-auto max-h-[90vh] w-11/12 max-w-lg overflow-y-auto rounded-2xl bg-white p-0 shadow-2xl backdrop:bg-[#002a52]/75">
                <div>
                    <header class="flex items-center justify-between gap-4 border-b border-slate-200 p-4 sm:px-6">
                        <h2 id="president-portrait-title" class="break-words text-lg font-bold text-[#002a52]">{{ $presidentContent->name ?? 'College President' }}</h2>
                        <form method="dialog" class="shrink-0">
                            <button type="submit" autofocus aria-label="Close portrait" class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-[#002a52] hover:bg-slate-200 focus-visible:ring-2 focus-visible:ring-[#0056B3]">
                                <i class="fas fa-xmark" aria-hidden="true"></i>
                            </button>
                        </form>
                    </header>
                    <img src="{{ $presidentContent->image_url }}" alt="{{ $presidentContent->name ?? 'College President' }}" loading="lazy" class="mx-auto max-h-[74vh] max-w-full object-contain">
                </div>
            </dialog>
        @endif

        @foreach($presidentSections as $index => $section)
            <dialog id="president-section-{{ $index }}" aria-labelledby="president-detail-title-{{ $index }}"
                class="m-auto max-h-[88vh] w-11/12 max-w-2xl overflow-y-auto overscroll-contain rounded-2xl bg-white p-0 shadow-2xl backdrop:bg-[#002a52]/75">
                <div>
                    <header class="sticky top-0 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                        <h2 id="president-detail-title-{{ $index }}" class="break-words text-xl font-bold text-[#002a52] sm:text-2xl">{{ $section['title'] }}</h2>
                        <form method="dialog" class="shrink-0">
                            <button type="submit" autofocus aria-label="Close details" class="grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-[#002a52] hover:bg-slate-200 focus-visible:ring-2 focus-visible:ring-[#0056B3]">
                                <i class="fas fa-xmark" aria-hidden="true"></i>
                            </button>
                        </form>
                    </header>
                    <div class="space-y-4 break-words px-5 py-6 leading-relaxed text-slate-700 sm:px-8">
                        @foreach($section['items'] as $item)
                            <p>{{ $item }}</p>
                        @endforeach
                    </div>
                </div>
            </dialog>
        @endforeach
    </section>

    <script>
        document.querySelectorAll('[data-president-dialog]').forEach((trigger) => {
            const dialog = document.getElementById(trigger.dataset.presidentDialog);

            trigger.addEventListener('click', () => {
                trigger.focus({ preventScroll: true });
                dialog.showModal();
            });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });
    </script>
@endsection
