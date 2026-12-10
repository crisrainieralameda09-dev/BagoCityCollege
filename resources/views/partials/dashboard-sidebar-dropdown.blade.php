<details class="group" @if($expanded) open @endif>
    <summary title="{{ $label }}" class="grid cursor-pointer list-none grid-cols-1 items-center justify-items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold leading-5 transition focus-visible:ring-2 focus-visible:ring-[#F5B800] md:grid-cols-[1.25rem_minmax(0,1fr)_0.75rem] md:justify-items-start [&::-webkit-details-marker]:hidden {{ $expanded ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
        <i class="fas {{ $icon }} w-5 text-center" aria-hidden="true"></i>
        <span class="sr-only min-w-0 break-words md:not-sr-only">{{ $label }}</span>
        <i class="fas fa-chevron-down hidden text-xs transition-transform duration-200 group-open:rotate-180 motion-reduce:transition-none md:block" aria-hidden="true"></i>
    </summary>

    <div class="mt-1 space-y-1 md:ml-5 md:border-l md:border-white/20 md:pl-2">
        {{ $slot }}
    </div>
</details>
