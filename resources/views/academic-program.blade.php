@extends('layouts.site')

@section('title', $program->name . ' - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'bannerParent' => ['label' => 'Academics', 'url' => route('academics')],
        'breadcrumb' => $program->name,
        'eyebrow' => $program->degree_level ?? 'Academic Program',
        'heading' => $program->name,
        'subtitle' => $program->duration_years ? $program->duration_years.'-year program' : null,
    ])

    <!-- Program Details -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    @if($program->image_url)
                        <div class="h-64 md:h-80 bg-cover bg-center rounded-2xl shadow-lg mb-6 border border-gray-200" style="background-image: url('{{ $program->image_url }}')"></div>
                    @endif

                    @if($program->description)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-info-circle text-[#F5B800]"></i>
                                About This Program
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->description }}</div>
                        </div>
                    @endif

                    @if($program->benefits)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 mb-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-star text-[#F5B800]"></i>
                                Program Benefits
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->benefits }}</div>
                        </div>
                    @endif

                    @if($program->career_opportunities)
                        <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-5 md:p-6 border border-gray-100">
                            <h2 class="text-2xl font-extrabold text-[#0056B3] mb-4 flex items-center gap-3">
                                <i class="fas fa-briefcase text-[#F5B800]"></i>
                                Career Opportunities
                            </h2>
                            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $program->career_opportunities }}</div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 p-6 border border-gray-100 sticky top-24">
                        <h3 class="text-lg font-extrabold text-[#0056B3] mb-4">Program Details</h3>
                        <div class="space-y-4">
                            @if($program->degree_level)
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-graduation-cap text-[#0056B3] w-5"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Degree Level</p>
                                        <p class="font-semibold text-gray-800">{{ $program->degree_level }}</p>
                                    </div>
                                </div>
                            @endif
                            @if($program->duration_years)
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-clock text-[#0056B3] w-5"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Duration</p>
                                        <p class="font-semibold text-gray-800">{{ $program->duration_years }} years</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($program->activeGalleries->isNotEmpty())
        <section aria-labelledby="program-gallery-title" class="bg-white py-8 sm:py-12">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="program-gallery-title" class="mb-4 text-2xl font-bold text-[#002a52]">Program gallery</h2>
                <div class="relative aspect-video overflow-hidden rounded-2xl border border-slate-200 bg-slate-50"
                     x-data="{
                         currentSlide: 0,
                         totalSlides: {{ $program->activeGalleries->count() }},
                         init() {
                             if (this.totalSlides > 1) {
                                 setInterval(() => { this.currentSlide = (this.currentSlide + 1) % this.totalSlides; }, 5000);
                             }
                         }
                     }">
                    @foreach($program->activeGalleries as $index => $gallery)
                        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption ?? $program->name }}" loading="lazy"
                             x-show="currentSlide === {{ $index }}" @if(! $loop->first) x-cloak @endif
                             class="absolute inset-0 h-full w-full object-contain">
                    @endforeach

                    @if($program->activeGalleries->count() > 1)
                        <button type="button" aria-label="Previous photo" @click="currentSlide = (currentSlide - 1 + totalSlides) % totalSlides" class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-[#002a52] text-white focus-visible:ring-2 focus-visible:ring-[#F5B800]">
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" aria-label="Next photo" @click="currentSlide = (currentSlide + 1) % totalSlides" class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-[#002a52] text-white focus-visible:ring-2 focus-visible:ring-[#F5B800]">
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    @endif
                </div>
            </div>
        </section>
    @endif

@endsection
