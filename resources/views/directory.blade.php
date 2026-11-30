@extends('layouts.site')

@section('title', 'Directory - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Directory</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Contact Information</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">College Directory</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">Find contact information for departments, offices, and administrative units at Bago City College.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Directory Grid -->
    <section class="bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($items as $item)
                    <div class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="p-6">
                            <div class="flex items-start gap-4">
                                <span class="w-12 h-12 rounded-xl bg-[#0056B3] text-white flex items-center justify-center flex-shrink-0">
                                    <i class="fas {{ $item->icon }} text-xl"></i>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-extrabold text-gray-800 mb-1">{{ $item->department }}</h3>
                                    @if($item->head_name)
                                        <p class="text-sm text-gray-600 font-semibold">{{ $item->head_name }}</p>
                                        @if($item->head_position)
                                            <p class="text-xs text-gray-500">{{ $item->head_position }}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 space-y-2 text-sm">
                                @if($item->phone)
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <i class="fas fa-phone text-[#0056B3] w-4"></i>
                                        <a href="tel:{{ $item->phone }}" class="hover:text-[#0056B3] transition-colors">{{ $item->phone }}</a>
                                    </div>
                                @endif
                                @if($item->email)
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <i class="fas fa-envelope text-[#0056B3] w-4"></i>
                                        <a href="mailto:{{ $item->email }}" class="hover:text-[#0056B3] transition-colors truncate">{{ $item->email }}</a>
                                    </div>
                                @endif
                                @if($item->location)
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <i class="fas fa-map-marker-alt text-[#0056B3] w-4"></i>
                                        <span>{{ $item->location }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        Directory information coming soon.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
