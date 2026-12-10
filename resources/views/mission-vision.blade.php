@extends('layouts.site')

@section('title', 'Mission & Vision - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Mission & Vision',
        'eyebrow' => 'Our Purpose',
        'heading' => 'Mission & Vision',
        'subtitle' => ($collegeConfig['name'] ?? 'Bago City College').' · '.($collegeConfig['contact']['address'] ?? 'Bago City, Negros Occidental'),
    ])

    <!-- College-Wide Mission & Vision -->
    <section class="bg-gray-50 py-10">
        <div class="mx-auto max-w-[100rem] px-4 sm:px-6 lg:px-10">
            @if($missionContents->count() > 0)
                @foreach($missionContents as $collegeWide)
                @php
                    $c = $collegeWide->themeColors();
                    $missionContent = $collegeWide->paragraphs();
                    $missionParagraphs = [];
                    $visionParagraphs = [];
                    $inVision = false;
                    foreach ($missionContent as $para) {
                        $lower = strtolower(trim($para));
                        if (in_array($lower, ['vision statement', 'vision', 'our vision'], true)) {
                            $inVision = true;
                            continue;
                        }
                        if (in_array($lower, ['mission statement', 'mission', 'our mission'], true)) {
                            continue;
                        }
                        if ($inVision) {
                            $visionParagraphs[] = $para;
                        } else {
                            $missionParagraphs[] = $para;
                        }
                    }
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                    @foreach([
                        ['title' => 'Mission Statement', 'icon' => 'fa-bullseye', 'paragraphs' => $missionParagraphs],
                        ['title' => 'Vision Statement', 'icon' => 'fa-eye', 'paragraphs' => $visionParagraphs],
                    ] as $statement)
                        <section class="min-w-0 rounded-2xl border border-t-4 border-slate-200 bg-white p-5 shadow-sm sm:p-7 lg:p-8" style="border-top-color: {{ $c['primary'] }};">
                            <div class="flex items-center gap-3.5 border-b border-slate-200 pb-5">
                                <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg" style="background-color: {{ $c['soft'] }}; color: {{ $c['dark'] }};">
                                    <i class="fas {{ $statement['icon'] }}"></i>
                                </span>
                                <h2 class="text-xl font-bold leading-snug tracking-tight text-[#002a52] sm:text-2xl">{{ $statement['title'] }}</h2>
                            </div>

                            <div class="mt-5 space-y-4 break-words text-base leading-relaxed text-slate-700 lg:text-lg lg:leading-relaxed">
                                @foreach($statement['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
                @endforeach
            @else
                <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                    Mission &amp; Vision content coming soon.
                </div>
            @endif
        </div>
    </section>
@endsection
