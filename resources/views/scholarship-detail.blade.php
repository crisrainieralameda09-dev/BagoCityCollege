@extends('layouts.site')

@section('title', $scholarship->name.' - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <a href="{{ route('scholarship-programs') }}" class="hover:text-[#F5B800] transition-colors">Scholarship Programs</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">{{ $scholarship->name }}</span>
            </nav>
            <div class="flex items-center gap-4 mt-2">
                <span class="w-14 h-14 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fas {{ $scholarship->icon }} text-2xl"></i>
                </span>
                <div>
                    <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-1">Scholarship Program</span>
                    <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">{{ $scholarship->name }}</h1>
                </div>
            </div>
            @if($scholarship->description)
                <p class="text-blue-100 mt-4 max-w-3xl">{{ $scholarship->description }}</p>
            @endif
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if($scholarship->details)
                <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 md:p-10">
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">Program Details</span>
                    <h2 class="text-2xl font-extrabold text-[#0056B3] mt-1 mb-5">Eligibility &amp; Benefits</h2>
                    <div class="space-y-4 text-[15px] leading-[1.9] text-gray-700 text-justify">
                        @foreach(preg_split('/\n\s*\n/', $scholarship->details) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Scholars table -->
            <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 overflow-hidden">
                <div class="px-6 md:px-10 py-6 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">Scholars &amp; Grantees</span>
                        <h2 class="text-2xl font-extrabold text-[#0056B3] mt-1">List of Scholars</h2>
                    </div>
                    <span class="bg-[#0056B3]/10 text-[#0056B3] text-sm font-bold px-4 py-1.5 rounded-full">{{ $grantees->count() }} scholar{{ $grantees->count() === 1 ? '' : 's' }}</span>
                </div>

                @if($grantees->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-[#0056B3] text-white">
                                    <th class="px-5 py-3 text-left font-bold w-12">#</th>
                                    <th class="px-5 py-3 text-left font-bold">Name</th>
                                    @if($grantees->contains(fn ($g) => $g->details))
                                        <th class="px-5 py-3 text-left font-bold">Details</th>
                                    @endif
                                    @foreach($columns as $col)
                                        <th class="px-5 py-3 text-left font-bold">{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($grantees as $grantee)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-5 py-3 text-gray-400">{{ $loop->iteration }}</td>
                                        <td class="px-5 py-3 font-bold text-gray-800">{{ $grantee->name }}</td>
                                        @if($grantees->contains(fn ($g) => $g->details))
                                            <td class="px-5 py-3 text-gray-600">{{ $grantee->details }}</td>
                                        @endif
                                        @foreach($columns as $col)
                                            <td class="px-5 py-3 text-gray-600">{{ $grantee->data[$col] ?? '' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 md:px-10 py-14 text-center">
                        <span class="w-16 h-16 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center mb-4"><i class="fas fa-users text-2xl"></i></span>
                        <h3 class="text-lg font-extrabold text-gray-800">No scholars listed yet</h3>
                        <p class="text-gray-500 mt-2 text-sm">The list of scholars and grantees for this program will be posted here soon.</p>
                    </div>
                @endif
            </div>

            <div class="text-center">
                <a href="{{ route('scholarship-programs') }}" class="inline-flex items-center gap-2 border-2 border-[#0056B3] text-[#0056B3] hover:bg-[#0056B3] hover:text-white px-8 py-3 rounded-full text-sm font-bold transition-all duration-300">
                    <i class="fas fa-arrow-left text-xs"></i> Back to Scholarship Programs
                </a>
            </div>
        </div>
    </section>
@endsection
