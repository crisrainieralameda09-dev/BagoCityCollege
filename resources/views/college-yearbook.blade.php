@extends('layouts.site')

@section('title', 'College Yearbook - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'College Yearbook',
        'eyebrow' => 'Campus Life',
        'heading' => $module['title'],
        'subtitle' => $module['banner_subtitle'],
    ])

    <!-- Yearbook Content -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] gap-8">
                <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 md:p-10">
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">About the Yearbook</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1 mb-5">More Than Just Photos</h2>
                    <div class="space-y-4 text-[15px] leading-[1.9] text-gray-700 text-justify">
                        @foreach(preg_split('/\n\s*\n/', $module['text']) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-gradient-to-br from-[#002a52] to-[#0056B3] rounded-3xl p-6 md:p-8 text-white shadow-xl shadow-blue-900/20">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center mb-4"><i class="fas fa-book-open text-lg"></i></span>
                        <h3 class="text-lg font-extrabold">Yearbook Highlights</h3>
                        <div class="mt-4 space-y-3 text-sm text-blue-100">
                            <p class="flex items-start gap-3"><i class="fas fa-camera text-[#F5B800] mt-1"></i> Class photos, organization portraits, and event coverage</p>
                            <p class="flex items-start gap-3"><i class="fas fa-award text-[#F5B800] mt-1"></i> Academic achievements and awardees</p>
                            <p class="flex items-start gap-3"><i class="fas fa-users text-[#F5B800] mt-1"></i> Student organizations and campus traditions</p>
                        </div>
                    </div>
                    <div class="bg-[#FFF8E6] border border-[#F5B800]/40 rounded-3xl p-6">
                        <p class="text-sm text-gray-700 leading-relaxed flex gap-3"><i class="fas fa-info-circle text-[#F5B800] text-lg mt-0.5"></i> {{ $module['note_text'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
