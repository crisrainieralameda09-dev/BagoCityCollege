@extends('layouts.site')

@section('title', 'Downloads - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Downloads',
        'eyebrow' => 'Resources',
        'heading' => 'Downloads',
        'subtitle' => 'Access forms, documents, policies, and other downloadable resources.',
    ])

    <div class="bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($downloads->isNotEmpty())
                <div aria-hidden="true" class="hidden md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 border-y border-slate-200 bg-slate-100 px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-600 md:grid">
                    <span>Document</span>
                    <span>Details</span>
                </div>
            @endif
            <ul role="list" class="divide-y divide-slate-200 border-b border-slate-200 bg-white">
                @forelse($downloads as $download)
                    <li class="grid gap-2 px-4 py-4 sm:px-6 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 md:py-5">
                        <h2 class="break-words text-lg font-semibold leading-6 text-[#002a52]">{{ $download->title }}</h2>

                        <div class="flex min-w-0 max-w-[75ch] flex-col gap-2 break-words leading-relaxed text-slate-700">
                            @if($download->category)
                                <p class="text-sm font-semibold text-slate-600">{{ $download->category }}</p>
                            @endif
                            @if($download->description)
                                <p class="whitespace-pre-line">{{ $download->description }}</p>
                            @endif
                            @if($download->file_url)
                                <a href="{{ $download->file_url }}" target="_blank" rel="noopener" class="w-fit font-semibold text-[#0056B3] underline underline-offset-4 hover:text-[#002a52]">
                                    Download <span class="sr-only">{{ $download->title }}</span>
                                </a>
                            @else
                                <p class="text-sm text-slate-600">File unavailable</p>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-6 text-slate-600 sm:px-6">No downloads available yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
