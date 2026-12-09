@extends('layouts.site')

@section('title', 'Admission Requirements - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">Admission Requirements</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Enroll at BCC</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Admission Requirements</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">Complete list of documents and qualifications needed to take the entrance examination and to enroll at Bago City College.</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Requirements -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Entrance Exam Requirements -->
                <div class="bg-white rounded-3xl shadow-lg shadow-blue-900/5 border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-[#001f42] to-[#0056B3] px-7 py-5 flex items-center gap-4">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clipboard-list text-lg"></i>
                        </span>
                        <div>
                            <h2 class="text-xl font-extrabold text-white">For the Entrance Exam</h2>
                            <p class="text-blue-200 text-xs mt-0.5">Submit these requirements at the Office of Admissions &amp; Registrar</p>
                        </div>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach([
                            'Duly accomplished Admission / Exam application form',
                            'One (1) piece recent 1x1 or 2x2 ID photo with white background',
                            'Photocopy of PSA-issued Birth Certificate',
                            'Form 138 / Report Card (original and photocopy) — for incoming Grade 12 students',
                            'Highest diploma, transcript of records, or Honorable Dismissal — for transferees and graduates',
                            'Certificate of Good Moral Conduct from the last school attended',
                            'Valid school ID (if currently enrolled)',
                            'Medical certificate (if required by the program)',
                            'Proof of residency — Barangay Certificate or any government-issued ID',
                        ] as $item)
                            <li class="flex items-start gap-3 px-7 py-3.5 hover:bg-blue-50/40 transition-colors">
                                <span class="w-6 h-6 rounded-full bg-[#F5B800]/15 text-[#B8860B] flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-check text-[10px]"></i>
                                </span>
                                <span class="text-sm text-gray-700 leading-relaxed">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Enrollment Requirements -->
                <div class="bg-white rounded-3xl shadow-lg shadow-blue-900/5 border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-[#002a52] to-[#001f42] px-7 py-5 flex items-center gap-4">
                        <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-graduate text-lg"></i>
                        </span>
                        <div>
                            <h2 class="text-xl font-extrabold text-white">For Enrollment</h2>
                            <p class="text-blue-200 text-xs mt-0.5">Required after passing the entrance examination</p>
                        </div>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach([
                            'Fully accomplished Enrollment / Registration form',
                            'Photocopy of PSA-issued Birth Certificate',
                            'Form 138 or certified true copy of grades',
                            'Certificate of Good Moral Conduct',
                            'Medical Certificate',
                            'Two (2) copies of 1x1 or 2x2 ID photos',
                            'Barangay Clearance / Certificate of Residency',
                            'Honorable Dismissal or Diploma (for transferees)',
                            'Proof of passing the entrance examination / exam results',
                            'Parent or guardian\'s valid ID and signature on the enrollment form',
                        ] as $item)
                            <li class="flex items-start gap-3 px-7 py-3.5 hover:bg-blue-50/40 transition-colors">
                                <span class="w-6 h-6 rounded-full bg-[#0056B3]/10 text-[#0056B3] flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-check text-[10px]"></i>
                                </span>
                                <span class="text-sm text-gray-700 leading-relaxed">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Steps -->
            <div class="mt-12">
                <div class="text-center mb-8">
                    <span class="text-[#F5B800] text-xs font-bold tracking-[0.25em] uppercase">How to Enroll</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#002a52] mt-2">Step-by-Step Process</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach([
                        ['fa-file-alt', 'Submit Requirements', 'Submit your documents at the Office of Admissions & Registrar.'],
                        ['fa-pencil-alt', 'Take the Exam', 'Take the entrance / placement examination on the scheduled date.'],
                        ['fa-chart-line', 'Check Results', 'Wait for the official list of passers or check your results.'],
                        ['fa-id-card', 'Enroll & Pay', 'Secure your subjects, pay the required fees, and claim your student ID.'],
                        ['fa-calendar-check', 'Start Classes', 'Attend orientation and begin your classes at Bago City College.'],
                    ] as $i => $step)
                        <div class="relative bg-white rounded-2xl border border-gray-100 p-5 text-center shadow-sm hover:shadow-md transition-shadow">
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 w-7 h-7 rounded-full bg-[#F5B800] text-[#002a52] text-xs font-extrabold flex items-center justify-center shadow">{{ $i + 1 }}</span>
                            <span class="w-11 h-11 mx-auto rounded-xl bg-[#0056B3]/10 text-[#0056B3] flex items-center justify-center mb-3 mt-1">
                                <i class="fas {{ $step[0] }}"></i>
                            </span>
                            <h3 class="text-sm font-extrabold text-[#002a52]">{{ $step[1] }}</h3>
                            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">{{ $step[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Note -->
            <div class="mt-10 bg-gradient-to-r from-[#001f42] to-[#002a52] rounded-2xl p-6 md:p-8 text-white flex flex-col md:flex-row items-start md:items-center gap-5">
                <span class="w-12 h-12 rounded-2xl bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-lg"></i>
                </span>
                <div>
                    <h3 class="font-extrabold text-lg">Need help or have questions?</h3>
                    <p class="text-blue-100 text-sm mt-1">Visit the Office of Administration for details, or ask BCC Infobot — the BCC assistant — using the chat button at the bottom right of the page.</p>
                </div>
                <a href="{{ route('office-of-administration') }}" class="md:ml-auto inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#002a52] px-5 py-2.5 rounded-full text-sm font-bold transition flex-shrink-0">
                    Office of Administration <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
