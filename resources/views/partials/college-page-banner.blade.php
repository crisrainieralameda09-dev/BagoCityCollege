@php($isEmergencyBanner = ($bannerVariant ?? null) === 'emergency')

<section class="relative overflow-hidden bg-gradient-to-r text-white {{ $isEmergencyBanner ? 'from-[#450a0a] via-[#b91c1c] to-[#7f1d1d]' : 'from-[#002a52] via-[#0056B3] to-[#002a52]' }}">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
    <div class="relative mx-auto grid max-w-7xl grid-cols-[minmax(0,1fr)_auto] items-center gap-4 px-4 py-8 sm:gap-8 sm:px-6 md:py-10 lg:px-8">
        <div>
            <nav aria-label="Breadcrumb" class="mb-2 flex flex-wrap items-center gap-2 text-[13px] {{ $isEmergencyBanner ? 'text-red-200' : 'text-blue-200' }}">
                <a href="{{ route('home') }}" class="transition-colors hover:text-[#F5B800]">Home</a>
                <i class="fas fa-chevron-right text-[9px]" aria-hidden="true"></i>
                @isset($bannerParent)
                    <a href="{{ $bannerParent['url'] }}" class="transition-colors hover:text-[#F5B800]">{{ $bannerParent['label'] }}</a>
                    <i class="fas fa-chevron-right text-[9px]" aria-hidden="true"></i>
                @endisset
                <span aria-current="page" class="font-semibold text-[#F5B800]">{{ $breadcrumb }}</span>
            </nav>
            @if(filled($eyebrow ?? null))
                <span class="mb-2 inline-block text-[11px] font-bold uppercase tracking-[0.25em] text-[#F5B800]">{{ $eyebrow }}</span>
            @endif
            <h1 class="break-words text-3xl font-extrabold leading-tight md:text-5xl">{{ $heading }}</h1>
            @if(filled($subtitle ?? null))
                <p class="mt-2 max-w-2xl {{ $isEmergencyBanner ? 'text-red-100' : 'text-blue-100' }}">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="rounded-full border border-white/30 bg-white/10 p-1.5 ring-1 ring-white/10 sm:p-2.5">
            <img src="{{ asset('storage/bcc_logo.png') }}" alt="Bago City College seal" width="225" height="224" class="h-auto w-14 sm:w-24 lg:w-32">
        </div>
    </div>
    <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
</section>
