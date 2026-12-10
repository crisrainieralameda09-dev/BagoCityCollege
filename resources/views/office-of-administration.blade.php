@extends('layouts.site')

@section('title', 'Office of Admission - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Office of Admission',
        'eyebrow' => 'Admissions & Scholarships',
        'heading' => $office->title,
        'subtitle' => $office->subtitle,
    ])

    <!-- Office Details -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] gap-8">
                <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 md:p-10">
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">About the Office</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-1 mb-5">{{ $office->title }}</h2>
                    <div class="space-y-4 text-[15px] leading-[1.9] text-gray-700 text-justify">
                        @foreach($office->paragraphs() as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    @if($office->image_url)
                        <div class="rounded-3xl overflow-hidden shadow-xl shadow-blue-900/10 border border-gray-100">
                            <img src="{{ $office->image_url }}" alt="{{ $office->title }}" class="w-full h-56 object-cover">
                        </div>
                    @endif
                    <div class="bg-gradient-to-br from-[#002a52] to-[#0056B3] rounded-3xl p-6 md:p-8 text-white shadow-xl shadow-blue-900/20">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center mb-4"><i class="fas fa-building text-lg"></i></span>
                        <h3 class="text-lg font-extrabold">Office Information</h3>
                        <div class="mt-4 space-y-3 text-sm text-blue-100">
                            @if($office->location)
                                <p class="flex items-start gap-3"><i class="fas fa-map-marker-alt text-[#F5B800] mt-1"></i> {{ $office->location }}</p>
                            @endif
                            @if($office->hours)
                                <p class="flex items-start gap-3"><i class="fas fa-clock text-[#F5B800] mt-1"></i> {{ $office->hours }}</p>
                            @endif
                            @if($office->phone)
                                <p class="flex items-start gap-3"><i class="fas fa-phone text-[#F5B800] mt-1"></i> {{ $office->phone }}</p>
                            @endif
                            @if($office->email)
                                <p class="flex items-start gap-3"><i class="fas fa-envelope text-[#F5B800] mt-1"></i> {{ $office->email }}</p>
                            @endif
                        </div>
                    </div>
                    @if($office->head_name || $office->head_message)
                        <div class="bg-[#FFF8E6] border border-[#F5B800]/40 rounded-3xl p-6">
                            <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#F5B800]">Office Head</p>
                            @if($office->head_name)
                                <p class="text-base font-extrabold text-[#002a52] mt-1">{{ $office->head_name }}</p>
                            @endif
                            @if($office->head_position)
                                <p class="text-xs font-semibold text-gray-500">{{ $office->head_position }}</p>
                            @endif
                            @if($office->head_message)
                                <p class="text-sm text-gray-700 leading-relaxed mt-3">{{ $office->head_message }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
