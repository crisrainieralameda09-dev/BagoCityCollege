@extends('layouts.site')

@section('title', 'Academics - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Academics</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Our Programs</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Academic Programs</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">Explore our diverse range of academic programs designed to prepare you for success in your chosen field.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Programs Grid -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($programs as $program)
                    <a href="{{ route('academic-program', $program) }}" class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="p-6">
                            <div class="flex items-start gap-4 mb-4">
                                <span class="w-12 h-12 rounded-xl bg-[#0056B3] text-white flex items-center justify-center flex-shrink-0 group-hover:bg-[#F5B800] group-hover:text-[#002a52] transition-colors">
                                    <i class="fas fa-graduation-cap text-xl"></i>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-extrabold text-gray-800 mb-1 group-hover:text-[#0056B3] transition-colors">{{ $program->name }}</h3>
                                    @if($program->degree_level)
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">{{ $program->degree_level }}</p>
                                    @endif
                                </div>
                            </div>
                            @if($program->duration_years)
                                <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                                    <i class="fas fa-clock text-[#0056B3]"></i>
                                    <span>{{ $program->duration_years }}-year program</span>
                                </div>
                            @endif
                            @if($program->description)
                                <p class="text-sm text-gray-600 line-clamp-3">{{ Str::limit($program->description, 120) }}</p>
                            @endif
                            <div class="mt-4 flex items-center text-[#0056B3] font-semibold text-sm group-hover:text-[#F5B800] transition-colors">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right ml-2 text-xs group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        Academic programs coming soon.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
