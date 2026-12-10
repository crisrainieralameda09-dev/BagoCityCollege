@extends('layouts.site')

@section('title', 'Scholarship Programs - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Scholarship Programs',
        'eyebrow' => 'Admissions & Scholarships',
        'heading' => 'Scholarship Programs',
        'subtitle' => 'Financial assistance programs that help Bago City College students achieve their academic goals.',
    ])

    <!-- Scholarship Cards -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Financial Aid</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">Available Scholarships</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
                <p class="text-gray-500 mt-4 max-w-2xl mx-auto text-sm leading-relaxed">Explore the scholarship programs offered at Bago City College. Click a card to view eligibility and benefits.</p>
            </div>

            @if($scholarships->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($scholarships as $scholarship)
                        <a href="{{ route('scholarship-detail', $scholarship) }}" class="group bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 block">
                            <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                            <div class="px-6 pt-6 pb-5">
                                <span class="w-16 h-16 rounded-2xl bg-[#0056B3] text-white flex items-center justify-center shadow-lg shadow-blue-900/20 group-hover:bg-[#F5B800] group-hover:text-[#002a52] transition-colors">
                                    <i class="fas {{ $scholarship->icon }} text-2xl"></i>
                                </span>
                                <h3 class="mt-4 text-lg font-extrabold text-gray-800 leading-snug group-hover:text-[#0056B3] transition-colors">{{ $scholarship->name }}</h3>
                                @if($scholarship->description)
                                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ $scholarship->description }}</p>
                                @endif
                                <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#0056B3] group-hover:text-[#F5B800] transition-colors">
                                    View scholars &amp; details <i class="fas fa-arrow-right text-[10px]"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl shadow p-10 text-center">
                    <span class="w-16 h-16 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center mb-4"><i class="fas fa-award text-2xl"></i></span>
                    <h3 class="text-lg font-extrabold text-gray-800">No scholarship programs yet</h3>
                    <p class="text-gray-500 mt-2 text-sm">Scholarship information will be posted here soon.</p>
                </div>
            @endif

            <div class="mt-10 bg-white rounded-3xl border border-gray-100 shadow-xl shadow-blue-900/5 p-6 md:p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                    <span class="w-14 h-14 rounded-2xl bg-[#FFF8E6] border border-[#F5B800]/40 text-[#F5B800] flex items-center justify-center flex-shrink-0"><i class="fas fa-info-circle text-xl"></i></span>
                    <div>
                        <h3 class="text-lg font-extrabold text-[#0056B3]">Need help applying?</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mt-1">For inquiries about scholarship requirements, deadlines, and application status, please visit the Office of Admission or contact the Registrar's Office.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
