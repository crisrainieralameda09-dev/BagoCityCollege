@extends('layouts.site')

@section('title', 'BCC Research Journal - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Research',
        'eyebrow' => 'Research & Innovation',
        'heading' => 'BCC Research Journal',
        'subtitle' => 'The official research journal of Bago City College — browse and download published research articles, studies, and journal issues.',
    ])

    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($journals->isEmpty())
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                    <i class="fas fa-book-open text-4xl text-[#F5B800] mb-4"></i>
                    <h2 class="text-xl font-extrabold text-[#0056B3]">No journal issues yet</h2>
                    <p class="text-sm text-gray-500 mt-2">Published research journals and articles will appear here once uploaded by the Research Office.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($journals as $journal)
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col hover:shadow-lg transition-shadow">
                            <div class="flex items-start gap-4">
                                <span class="w-12 h-12 rounded-2xl bg-[#F5B800]/15 text-[#F5B800] flex items-center justify-center flex-shrink-0"><i class="fas fa-file-word text-lg"></i></span>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold text-[#002a52] leading-snug">{{ $journal->title }}</h3>
                                    @if($journal->volume || $journal->issue)
                                        <p class="text-xs font-semibold text-[#0056B3] mt-1">Vol. {{ $journal->volume }}@if($journal->issue) · Issue {{ $journal->issue }}@endif</p>
                                    @endif
                                    @if($journal->published_date)
                                        <p class="text-xs text-gray-400 mt-1"><i class="fas fa-calendar-alt mr-1"></i>{{ $journal->published_date->format('F j, Y') }}</p>
                                    @endif
                                </div>
                            </div>
                            @if($journal->description)
                                <p class="text-sm text-gray-600 leading-relaxed mt-4 line-clamp-3">{{ $journal->description }}</p>
                            @endif
                            <a href="{{ route('research-journal.show', $journal) }}"
                               class="mt-5 inline-flex items-center justify-center gap-2 bg-[#0056B3] hover:bg-[#002a52] text-white px-5 py-2.5 rounded-full text-sm font-bold transition w-full">
                                <i class="fas fa-eye"></i> Read Journal
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
