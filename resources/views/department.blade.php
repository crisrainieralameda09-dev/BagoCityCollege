@extends('layouts.site')

@section('title', $department->name . ' - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'bannerParent' => ['label' => 'Academics', 'url' => route('academics')],
        'breadcrumb' => $department->name,
        'eyebrow' => 'Academic Department',
        'heading' => $department->name,
        'subtitle' => $department->tagline,
    ])

    @if($department->image_url || $department->description || $department->curriculum || $department->career_opportunities)
        <section aria-labelledby="department-overview-title" class="bg-white py-9 sm:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="department-overview-title" class="text-2xl font-bold tracking-tight text-[#002a52] sm:text-3xl">Department overview</h2>
                    <a href="#department-updates" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-[#F5B800] px-4 py-2 text-sm font-bold text-[#002a52] hover:bg-amber-300">
                        Department updates <i class="fas fa-arrow-down text-xs" aria-hidden="true"></i>
                    </a>
                </div>

                @if($department->image_url)
                    <img src="{{ $department->image_url }}" alt="{{ $department->name }} department" class="mt-6 max-h-[32rem] w-full rounded-xl border border-slate-200 bg-slate-50 object-contain">
                @endif
                @if($department->description || $department->curriculum || $department->career_opportunities)
                    <div class="mt-6 grid gap-6 border-t border-slate-200 pt-6 {{ $department->description && ($department->curriculum || $department->career_opportunities) ? 'lg:grid-cols-[minmax(0,6fr)_minmax(0,5fr)] lg:gap-12' : '' }}">
                        @if($department->description)
                            <p class="max-w-[75ch] whitespace-pre-line break-words leading-relaxed text-slate-700">{{ $department->description }}</p>
                        @endif
                        @if($department->curriculum || $department->career_opportunities)
                            <div class="flex min-w-0 flex-col gap-6">
                                @if($department->curriculum)
                                    <div>
                                        <h3 class="text-lg font-semibold text-[#002a52]">Curriculum highlights</h3>
                                        <p class="mt-2 max-w-[75ch] whitespace-pre-line break-words leading-relaxed text-slate-700">{{ $department->curriculum }}</p>
                                    </div>
                                @endif
                                @if($department->career_opportunities)
                                    <div>
                                        <h3 class="text-lg font-semibold text-[#002a52]">Career opportunities</h3>
                                        <p class="mt-2 max-w-[75ch] whitespace-pre-line break-words leading-relaxed text-slate-700">{{ $department->career_opportunities }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section id="department-updates" aria-labelledby="department-updates-title" class="scroll-mt-20 border-t border-slate-200 bg-slate-50 py-9 sm:py-12">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2.6fr)] lg:gap-10 lg:px-8">
            <div>
                <h2 id="department-updates-title" class="text-2xl font-bold tracking-tight text-[#002a52] sm:text-3xl">Department updates</h2>
                <p class="mt-2 max-w-sm leading-relaxed text-slate-600">Announcements and achievements from {{ $department->name }}.</p>
            </div>

            <div class="min-w-0 space-y-5">
                @forelse($updates as $post)
                    @php($publishedOn = $post->date ?? $post->created_at)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="p-5 sm:p-6">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-sm">
                                <span class="font-semibold text-[#0056B3]">
                                    {{ $post instanceof \App\Models\DepartmentAchievement ? 'Achievement' : 'Announcement' }}
                                </span>
                                @if($publishedOn)
                                    <time datetime="{{ $publishedOn->toDateString() }}" class="text-slate-600">{{ $publishedOn->format('M j, Y') }}</time>
                                @endif
                            </div>
                            <h3 class="mt-2 break-words text-xl font-bold leading-snug text-[#002a52]">{{ $post->title }}</h3>
                            @if($post->description)
                                <p class="mt-3 max-w-[75ch] whitespace-pre-line break-words leading-relaxed text-slate-700">{{ $post->description }}</p>
                            @endif
                        </div>

                        @if($post->image_url)
                            <a href="{{ $post->image_url }}" target="_blank" rel="noopener" aria-label="Open full image for {{ $post->title }}" class="block border-t border-slate-200 bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-[#0056B3]">
                                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="max-h-[38rem] w-full object-contain">
                            </a>
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">No department updates have been published yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
