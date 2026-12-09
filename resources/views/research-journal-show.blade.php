@extends('layouts.site')

@section('title', $researchJournal->title . ' - BCC Research Journal')

@section('content')
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <a href="{{ route('research-journal') }}" class="hover:text-[#F5B800] transition-colors">Research Journal</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold truncate max-w-xs">{{ $researchJournal->title }}</span>
            </nav>
            <h1 class="text-2xl md:text-4xl font-extrabold leading-tight">{{ $researchJournal->title }}</h1>
            <p class="text-blue-100 mt-2 text-sm">
                @if($researchJournal->volume || $researchJournal->issue) Vol. {{ $researchJournal->volume }}@if($researchJournal->issue) · Issue {{ $researchJournal->issue }}@endif · @endif
                @if($researchJournal->published_date) {{ $researchJournal->published_date->format('F j, Y') }} @endif
            </p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <section class="bg-gray-50 py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 md:px-10 py-5 border-b border-gray-100 flex items-center justify-between">
                    <span class="text-sm font-bold text-[#0056B3]"><i class="fas fa-book-open mr-2"></i>Document Viewer</span>
                    <a href="{{ $researchJournal->file_url }}" download="{{ $researchJournal->download_name }}" class="text-xs font-bold text-[#0056B3] hover:underline"><i class="fas fa-download mr-1"></i>Download original</a>
                </div>

                @php $ext = strtolower(pathinfo($researchJournal->download_name, PATHINFO_EXTENSION)); @endphp

                @if($ext === 'pdf')
                    <iframe src="{{ $researchJournal->file_url }}" class="w-full h-[80vh] bg-gray-100" title="{{ $researchJournal->title }}"></iframe>
                @elseif($ext === 'docx')
                    <div id="doc-container" class="px-6 md:px-10 py-8">
                        <div id="doc-loading" class="text-center text-gray-400 py-16"><i class="fas fa-spinner fa-spin mr-2"></i>Loading document…</div>
                        <div id="doc-content" class="prose prose-blue max-w-none text-[15px] leading-[1.9] text-gray-800"></div>
                    </div>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>
                    <script>
                        (function () {
                            var url = @json($researchJournal->file_url);
                            fetch(url)
                                .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.arrayBuffer(); })
                                .then(function (buf) { return mammoth.convertToHtml({ arrayBuffer: buf }); })
                                .then(function (result) {
                                    document.getElementById('doc-content').innerHTML = result.value;
                                    document.getElementById('doc-loading').remove();
                                })
                                .catch(function (e) {
                                    document.getElementById('doc-loading').innerHTML =
                                        'Could not preview this file inline (' + e.message + '). <a href="' + url + '" class="text-[#0056B3] font-bold underline">Download it instead</a>.';
                                });
                        })();
                    </script>
                @else
                    <div class="px-6 md:px-10 py-16 text-center">
                        <i class="fas fa-file-word text-5xl text-[#0056B3] mb-4"></i>
                        <p class="text-gray-600 mb-4">This file format can't be previewed in the browser.</p>
                        <a href="{{ $researchJournal->file_url }}" download="{{ $researchJournal->download_name }}" class="inline-flex items-center gap-2 bg-[#0056B3] hover:bg-[#002a52] text-white px-6 py-2.5 rounded-full text-sm font-bold transition">
                            <i class="fas fa-download"></i> Download {{ strtoupper($ext) === 'DOC' ? 'Word File' : strtoupper($ext) }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
