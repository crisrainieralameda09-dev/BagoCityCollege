@extends('layouts.site')

@section('title', 'Institutional Support Services - Bago City College')

@section('content')
    @include('partials.college-page-banner', [
        'breadcrumb' => 'Institutional Support Services',
        'eyebrow' => 'Student Support',
        'heading' => 'Institutional Support Services',
        'subtitle' => 'Offices and centers that support students, faculty, and the Bago City College community.',
    ])

    @include('partials.college-service-list', [
        'entries' => $services,
        'emptyMessage' => 'Support services listing coming soon.',
    ])
@endsection
