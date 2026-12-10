@extends('layouts.site')

@section('title', 'Work at BCC - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Work at BCC',
        'eyebrow' => 'Join Our Team',
        'heading' => 'Work at Bago City College',
        'subtitle' => 'Explore career opportunities and join our community of educators and professionals.',
    ])

    @include('partials.college-service-list', [
        'entries' => $items,
        'listingLabel' => 'Opportunity',
        'emptyMessage' => 'Work opportunities coming soon.',
    ])
@endsection
