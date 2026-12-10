@extends('layouts.site')

@section('title', 'News & Announcements - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'News & Announcements',
        'eyebrow' => 'Stay Updated',
        'heading' => 'College News & Announcements',
        'subtitle' => 'All official announcements and updates from '.($collegeConfig['name'] ?? 'Bago City College').'.',
    ])

    <section aria-label="Announcements" class="bg-gray-50 py-8 sm:py-12 lg:py-14">
        <div class="mx-auto max-w-[100rem] px-4 sm:px-6 lg:px-10">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                @forelse($announcements as $announcement)
                    @php
                        $id = $announcement->getKey();
                        $start = $announcement->start_date?->format('d M Y');
                        $end = $announcement->end_date?->format('d M Y');
                        $schedule = match (true) {
                            $start && $end => $start.' – '.$end,
                            $start !== null => 'From '.$start,
                            $end !== null => 'Until '.$end,
                            default => null,
                        };
                    @endphp

                    <article class="relative flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-shadow hover:shadow-lg focus-within:ring-2 focus-within:ring-[#0056B3] focus-within:ring-offset-2">
                        @if($announcement->image_url)
                            <img src="{{ $announcement->image_url }}" alt="" loading="lazy" class="aspect-video w-full bg-slate-100 object-cover">
                        @endif
                        @if($announcement->is_featured)
                            <span class="absolute left-4 top-4 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-3 py-1 text-xs font-bold text-[#002a52]">
                                <i class="fas fa-star" aria-hidden="true"></i> Featured
                            </span>
                        @endif
                        <div class="flex flex-1 flex-col gap-3 p-5 sm:p-6 {{ $announcement->is_featured && ! $announcement->image_url ? 'pt-14 sm:pt-14' : '' }}">
                            @if($announcement->published_date)
                                <time datetime="{{ $announcement->published_date->toDateString() }}" class="text-sm font-medium text-slate-600">{{ $announcement->published_date->format('d M Y') }}</time>
                            @endif
                            <h2 id="announcement-title-{{ $id }}" class="break-words text-xl font-bold leading-snug text-[#002a52]">{{ $announcement->title }}</h2>
                            @if($announcement->publishing_department)
                                <p class="text-sm font-semibold text-[#0056B3]">{{ $announcement->publishing_department }}</p>
                            @endif
                            @if($schedule)
                                <p class="text-sm text-slate-600"><i class="far fa-clock mr-1" aria-hidden="true"></i>{{ $schedule }}</p>
                            @endif
                            @if($announcement->content)
                                <p class="line-clamp-3 break-words text-sm leading-relaxed text-slate-700">{{ $announcement->content }}</p>
                            @endif
                            <button type="button" data-announcement-dialog="announcement-details-{{ $id }}" aria-haspopup="dialog" aria-controls="announcement-details-{{ $id }}"
                                aria-labelledby="announcement-action-{{ $id }} announcement-title-{{ $id }}"
                                class="mt-auto inline-flex items-center gap-2 self-start pt-2 text-sm font-bold text-[#0056B3] hover:underline after:absolute after:inset-0">
                                <span id="announcement-action-{{ $id }}">Read announcement</span>
                                <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </article>

                    <dialog id="announcement-details-{{ $id }}" aria-labelledby="announcement-dialog-title-{{ $id }}"
                        class="m-auto max-h-[90vh] w-11/12 max-w-5xl overflow-y-auto overscroll-contain rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/70">
                        <div>
                            <header class="sticky top-0 flex items-start justify-between gap-4 border-b border-slate-200 bg-white px-5 py-4 sm:px-8 sm:py-5">
                                <h2 id="announcement-dialog-title-{{ $id }}" class="break-words text-xl font-bold leading-snug text-[#002a52] sm:text-2xl">{{ $announcement->title }}</h2>
                                <form method="dialog" class="shrink-0">
                                    <button type="submit" autofocus aria-label="Close announcement" class="grid h-11 w-11 place-items-center rounded-full bg-slate-100 text-[#002a52] hover:bg-slate-200 focus-visible:ring-2 focus-visible:ring-[#0056B3]">
                                        <i class="fas fa-xmark" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </header>

                            <div class="space-y-5 px-5 py-6 sm:px-8 sm:py-8">
                                <div class="flex flex-wrap gap-x-4 gap-y-2 text-sm text-slate-600">
                                    @if($announcement->published_date)
                                        <time datetime="{{ $announcement->published_date->toDateString() }}">Posted {{ $announcement->published_date->format('d F Y') }}</time>
                                    @endif
                                    @if($announcement->publishing_department)
                                        <span class="font-semibold text-[#0056B3]">{{ $announcement->publishing_department }}</span>
                                    @endif
                                    @if($schedule)
                                        <span>{{ $schedule }}</span>
                                    @endif
                                    @if($announcement->is_featured)
                                        <span class="font-semibold text-[#002a52]">Featured</span>
                                    @endif
                                </div>

                                @if($announcement->image_url)
                                    <figure class="space-y-2">
                                        <div class="overflow-hidden rounded-xl bg-slate-100">
                                            <img src="{{ $announcement->image_url }}" alt="Image for {{ $announcement->title }}" loading="lazy" class="mx-auto max-h-[65vh] max-w-full object-contain">
                                        </div>
                                        <figcaption>
                                            <a href="{{ $announcement->image_url }}" target="_blank" rel="noopener" class="text-sm font-semibold text-[#0056B3] underline underline-offset-4">Open full-size image</a>
                                        </figcaption>
                                    </figure>
                                @endif

                                @if($announcement->content)
                                    <p class="whitespace-pre-wrap break-words leading-relaxed text-slate-700">{{ $announcement->content }}</p>
                                @endif
                            </div>
                        </div>
                    </dialog>
                @empty
                    <p class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-600">
                        No announcements yet. Please check back soon.
                    </p>
                @endforelse
            </div>

            @if($announcements->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-announcement-dialog]').forEach((trigger) => {
            const dialog = document.getElementById(trigger.dataset.announcementDialog);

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
