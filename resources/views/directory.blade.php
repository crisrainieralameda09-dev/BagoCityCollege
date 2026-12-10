@extends('layouts.site')

@section('title', 'Directory - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Directory',
        'eyebrow' => 'Contact Information',
        'heading' => 'College Directory',
        'subtitle' => 'Find contact information for departments, offices, and administrative units at Bago City College.',
    ])

    <div class="bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if($items->isNotEmpty())
                <div aria-hidden="true" class="hidden md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 border-y border-slate-200 bg-slate-100 px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-600 md:grid">
                    <span>Office or department</span>
                    <span>Contact details</span>
                </div>
            @endif
            <ul role="list" class="divide-y divide-slate-200 border-b border-slate-200 bg-white">
                @forelse($items as $item)
                    <li class="grid gap-2 px-4 py-4 sm:px-6 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-8 md:py-5">
                        <h2 class="break-words text-lg font-semibold leading-6 text-[#002a52]">{{ $item->department }}</h2>

                        @if($item->head_name || $item->phone || $item->email || $item->location)
                            <div class="flex min-w-0 flex-col gap-2 break-words leading-relaxed text-slate-700">
                                @if($item->head_name)
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $item->head_name }}</p>
                                        @if($item->head_position)
                                            <p>{{ $item->head_position }}</p>
                                        @endif
                                    </div>
                                @endif
                                @if($item->phone || $item->email || $item->location)
                                    <dl class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-4 gap-y-1 text-sm">
                                        @if($item->phone)
                                            <dt class="font-medium text-slate-600">Phone</dt>
                                            <dd><a href="tel:{{ $item->phone }}" class="text-[#0056B3] underline underline-offset-4 hover:text-[#002a52]">{{ $item->phone }}</a></dd>
                                        @endif
                                        @if($item->email)
                                            <dt class="font-medium text-slate-600">Email</dt>
                                            <dd><a href="mailto:{{ $item->email }}" class="text-[#0056B3] underline underline-offset-4 hover:text-[#002a52]">{{ $item->email }}</a></dd>
                                        @endif
                                        @if($item->location)
                                            <dt class="font-medium text-slate-600">Location</dt>
                                            <dd>{{ $item->location }}</dd>
                                        @endif
                                    </dl>
                                @endif
                            </div>
                        @endif
                    </li>
                @empty
                    <li class="px-4 py-6 text-slate-600 sm:px-6">Directory information coming soon.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
