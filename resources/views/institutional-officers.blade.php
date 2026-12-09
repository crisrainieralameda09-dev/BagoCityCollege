@extends('layouts.site')

@section('title', 'Institutional Officers - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Institutional Officers</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Leadership</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">College Officials</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">The officials who serve across {{ $collegeConfig['name'] ?? 'Bago City College' }}. Click a card to view details.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Officials -->
    <section class="bg-gray-50 py-10" x-data="{ lightbox: null }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Leadership</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">College Officials</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($officers as $officer)
                    <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 cursor-pointer" @click="open = !open">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="px-6 pt-6 pb-5 text-center">
                            <!-- Circular photo -->
                            <div class="w-56 h-56 mx-auto rounded-full bg-white border-4 border-[#0056B3] shadow-lg overflow-hidden flex items-center justify-center cursor-zoom-in" @click.stop="lightbox = '{{ $officer->photo_url }}'">
                                @if($officer->photo_url)
                                    <img src="{{ $officer->photo_url }}" alt="{{ $officer->name }}" class="w-full h-full object-cover object-top">
                                @else
                                    <span class="text-6xl font-extrabold text-[#0056B3]">{{ $officer->initials() }}</span>
                                @endif
                            </div>
                            <h3 class="mt-4 text-lg font-extrabold text-gray-800">{{ $officer->name }}</h3>
                            <p class="text-sm font-bold text-[#0056B3]">{{ $officer->position }}</p>

                            <!-- Expandable details -->
                            <div x-show="open" x-cloak class="mt-4 text-left">
                                <div class="border-t border-gray-100 pt-4">
                                    @if($officer->bio)
                                        <p class="text-[13px] text-gray-600 leading-relaxed whitespace-pre-line">{{ $officer->bio }}</p>
                                    @else
                                        <p class="text-[13px] text-gray-400 italic">No additional details available.</p>
                                    @endif
                                </div>
                            </div>

                            <p class="mt-4 text-[11px] font-bold uppercase tracking-wider text-[#F5B800] flex items-center justify-center gap-1.5">
                                <span x-text="open ? 'Hide details' : 'View details'"></span>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open && 'rotate-180'"></i>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        College officials listing coming soon.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="lightbox = null" x-transition.opacity>
            <div class="relative">
                <div class="bg-white p-3 rounded-lg shadow-2xl">
                    <button @click="lightbox = null" class="absolute top-5 right-5 text-gray-600 hover:text-[#F5B800] transition-colors z-10 bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    <img :src="lightbox" alt="Officer photo" class="max-w-full max-h-[85vh] object-contain rounded" @click.stop>
                </div>
            </div>
        </div>
    </section>

    <!-- Department Heads -->
    @if($departmentHeads->count() > 0)
    <section class="bg-white py-10" x-data="{ lightbox: null }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Academic Leadership</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">Department Heads</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($departmentHeads as $head)
                    <div x-data="{ open: false }" class="bg-gray-50 rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 cursor-pointer" @click="open = !open">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="px-6 pt-6 pb-5 text-center">
                            <!-- Circular photo -->
                            <div class="w-48 h-48 mx-auto rounded-full bg-white border-4 border-[#0056B3] shadow-lg overflow-hidden flex items-center justify-center cursor-zoom-in" @click.stop="lightbox = '{{ $head->photo_url }}'">
                                @if($head->photo_url)
                                    <img src="{{ $head->photo_url }}" alt="{{ $head->name }}" class="w-full h-full object-cover object-top">
                                @else
                                    <span class="text-5xl font-extrabold text-[#0056B3]">{{ $head->initials() }}</span>
                                @endif
                            </div>
                            <h3 class="mt-4 text-lg font-extrabold text-gray-800">{{ $head->name }}</h3>
                            <p class="text-sm font-bold text-[#0056B3]">{{ $head->position }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $head->department }}</p>

                            <!-- Expandable details -->
                            <div x-show="open" x-cloak class="mt-4 text-left">
                                <div class="border-t border-gray-200 pt-4">
                                    @if($head->bio)
                                        <p class="text-[13px] text-gray-600 leading-relaxed whitespace-pre-line">{{ $head->bio }}</p>
                                    @else
                                        <p class="text-[13px] text-gray-400 italic">No additional details available.</p>
                                    @endif
                                </div>
                            </div>

                            <p class="mt-4 text-[11px] font-bold uppercase tracking-wider text-[#F5B800] flex items-center justify-center gap-1.5">
                                <span x-text="open ? 'Hide details' : 'View details'"></span>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open && 'rotate-180'"></i>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        Department heads listing coming soon.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="lightbox = null" x-transition.opacity>
            <div class="relative">
                <div class="bg-white p-3 rounded-lg shadow-2xl">
                    <button @click="lightbox = null" class="absolute top-5 right-5 text-gray-600 hover:text-[#F5B800] transition-colors z-10 bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    <img :src="lightbox" alt="Department Head photo" class="max-w-full max-h-[85vh] object-contain rounded" @click.stop>
                </div>
            </div>
        </div>
    </section>
    @endif
    <!-- Additional College Officials -->
    @if($additionalOfficials->count() > 0)
    <section class="bg-gray-50 py-10" x-data="{ lightbox: null }">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">Additional Leadership</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0056B3] mt-2">More College Officials</h2>
                <div class="h-1 w-16 bg-[#F5B800] rounded-full mt-3 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($additionalOfficials as $official)
                    <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg shadow-blue-900/5 overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 cursor-pointer" @click="open = !open">
                        <div class="h-2 bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#F5B800]"></div>
                        <div class="px-6 pt-6 pb-5 text-center">
                            <!-- Circular photo -->
                            <div class="w-56 h-56 mx-auto rounded-full bg-white border-4 border-[#0056B3] shadow-lg overflow-hidden flex items-center justify-center cursor-zoom-in" @click.stop="lightbox = '{{ $official->photo_url }}'">
                                @if($official->photo_url)
                                    <img src="{{ $official->photo_url }}" alt="{{ $official->name }}" class="w-full h-full object-cover object-top">
                                @else
                                    <span class="text-6xl font-extrabold text-[#0056B3]">{{ $official->initials() }}</span>
                                @endif
                            </div>
                            <h3 class="mt-4 text-lg font-extrabold text-gray-800">{{ $official->name }}</h3>
                            <p class="text-sm font-bold text-[#0056B3]">{{ $official->position }}</p>

                            <!-- Expandable details -->
                            <div x-show="open" x-cloak class="mt-4 text-left">
                                <div class="border-t border-gray-100 pt-4">
                                    @if($official->bio)
                                        <p class="text-[13px] text-gray-600 leading-relaxed whitespace-pre-line">{{ $official->bio }}</p>
                                    @else
                                        <p class="text-[13px] text-gray-400 italic">No additional details available.</p>
                                    @endif
                                </div>
                            </div>

                            <p class="mt-4 text-[11px] font-bold uppercase tracking-wider text-[#F5B800] flex items-center justify-center gap-1.5">
                                <span x-text="open ? 'Hide details' : 'View details'"></span>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open && 'rotate-180'"></i>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                        Additional officials listing coming soon.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="lightbox = null" x-transition.opacity>
            <div class="relative">
                <div class="bg-white p-3 rounded-lg shadow-2xl">
                    <button @click="lightbox = null" class="absolute top-5 right-5 text-gray-600 hover:text-[#F5B800] transition-colors z-10 bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                    <img :src="lightbox" alt="Additional Official photo" class="max-w-full max-h-[85vh] object-contain rounded" @click.stop>
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection
