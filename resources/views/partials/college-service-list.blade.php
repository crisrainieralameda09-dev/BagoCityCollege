<div class="bg-slate-50 py-7 sm:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($entries->isNotEmpty())
            <div aria-hidden="true" class="hidden md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 border-y border-slate-200 bg-slate-100 px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-600 md:grid">
                <span>{{ $listingLabel ?? 'Service' }}</span>
                <span>Details</span>
            </div>
        @endif
        <ul role="list" class="divide-y divide-slate-200 border-b border-slate-200 bg-white">
            @forelse($entries as $entry)
                <li class="grid gap-2 px-4 py-4 sm:px-6 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 md:py-5">
                    <h2 class="break-words text-lg font-semibold leading-6 text-[#002a52]">{{ $entry->name }}</h2>
                    @if($entry->description)
                        <p class="max-w-[85ch] whitespace-pre-line break-words leading-relaxed text-slate-700">{{ $entry->description }}</p>
                    @endif
                </li>
            @empty
                <li class="px-4 py-6 text-slate-600 sm:px-6">{{ $emptyMessage }}</li>
            @endforelse
        </ul>
    </div>
</div>
