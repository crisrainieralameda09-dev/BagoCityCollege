@extends('layouts.site')

@section('title', 'Guidance & Counseling - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Guidance & Counseling',
        'eyebrow' => 'Student Services',
        'heading' => 'Guidance & Counseling Office',
        'subtitle' => 'Comprehensive guidance and counseling services to support student well-being and personal development.',
    ])

    @include('partials.college-service-list', [
        'entries' => $services,
        'emptyMessage' => 'Guidance and counseling services coming soon.',
    ])
@endsection
