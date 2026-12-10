@extends('layouts.site')

@section('title', 'Career Development - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Career Development',
        'eyebrow' => 'Student Services',
        'heading' => 'Career Development',
        'subtitle' => 'Programs and services to help students prepare for their professional future and career success.',
    ])

    @include('partials.college-service-list', [
        'entries' => $services,
        'emptyMessage' => 'Career development services coming soon.',
    ])
@endsection
