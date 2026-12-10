@extends('layouts.site')

@section('title', 'Quality Assurance @ BCC - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Quality Assurance @ BCC',
        'eyebrow' => 'Excellence',
        'heading' => 'Quality Assurance @ BCC',
        'subtitle' => 'Our commitment to continuous improvement, accountability, and educational excellence across '.($collegeConfig['name'] ?? 'Bago City College').'.',
    ])

    @include('partials.college-service-list', [
        'entries' => $services,
        'listingLabel' => 'Area',
        'emptyMessage' => 'Quality assurance information coming soon.',
    ])
@endsection
