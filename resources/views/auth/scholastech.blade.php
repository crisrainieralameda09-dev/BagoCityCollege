<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? ($isStudent ? 'ScholasTech Student Login' : 'ScholasTech Faculty Login') }} - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *:focus, *:focus-visible { outline: none !important; }
        * { -webkit-tap-highlight-color: transparent; }

        .panel-bg {
            background:
                radial-gradient(ellipse at 20% 15%, {{ $isStudent ? 'rgba(46,125,50,0.35)' : 'rgba(253,185,19,0.18)' }} 0%, transparent 45%),
                radial-gradient(ellipse at 85% 85%, {{ $isStudent ? 'rgba(0,86,179,0.45)' : 'rgba(0,59,115,0.5)' }} 0%, transparent 45%),
                linear-gradient(160deg, {{ $isStudent ? '#123c1e' : '#001f42' }} 0%, {{ $isStudent ? '#1b5e20' : '#0056B3' }} 45%, {{ $isStudent ? '#002a52' : '#002a52' }} 100%);
        }

        .emblem-ring {
            background: linear-gradient(135deg, {{ $isStudent ? '#7bc47f' : '#F5B800' }} 0%, {{ $isStudent ? '#d9f0da' : '#F5B800' }} 30%, {{ $isStudent ? '#7bc47f' : '#F5B800' }} 50%, {{ $isStudent ? '#2E7D32' : '#F5B800' }} 75%, {{ $isStudent ? '#7bc47f' : '#F5B800' }} 100%);
            padding: 5px;
            border-radius: 9999px;
            box-shadow: 0 0 40px {{ $isStudent ? 'rgba(46,125,50,0.4)' : 'rgba(253,185,19,0.35)' }}, inset 0 0 12px rgba(255,255,255,0.25);
        }

        .emblem-inner {
            border-radius: 9999px;
            background: linear-gradient(145deg, #ffffff 0%, #e8f0f8 100%);
            padding: 6px;
        }

        .accent-badge {
            background: {{ $isStudent ? '#2E7D32' : '#F5B800' }};
            color: {{ $isStudent ? '#ffffff' : '#002a52' }};
        }

        .title-gradient {
            background: linear-gradient(180deg, {{ $isStudent ? '#8fd694' : '#F5B800' }} 0%, {{ $isStudent ? '#d9f0da' : '#F5B800' }} 50%, {{ $isStudent ? '#8fd694' : '#F5B800' }} 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .input-ice {
            background: #eef4fa;
            border: 1px solid #d7e3f0;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .input-ice:focus {
            background: #ffffff;
            border-color: {{ $isStudent ? '#2E7D32' : '#002a52' }};
            box-shadow: 0 0 0 3px {{ $isStudent ? 'rgba(46,125,50,0.12)' : 'rgba(0,73,144,0.12)' }};
        }

        .sign-in-btn {
            background: {{ $isStudent ? 'linear-gradient(135deg,#1b5e20 0%,#2E7D32 55%,#0056B3 100%)' : 'linear-gradient(135deg,#F5B800 0%,#F5B800 100%)' }};
            color: {{ $isStudent ? '#ffffff' : '#002a52' }};
            box-shadow: 0 4px 14px {{ $isStudent ? 'rgba(27,94,32,0.4)' : 'rgba(253,185,19,0.35)' }}, inset 0 1px 0 rgba(255,255,255,0.2);
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .sign-in-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px {{ $isStudent ? 'rgba(27,94,32,0.5)' : 'rgba(253,185,19,0.45)' }}, 0 0 20px {{ $isStudent ? 'rgba(46,125,50,0.35)' : 'rgba(0,86,179,0.3)' }};
        }
        .sign-in-btn:active { transform: translateY(0); }

        .textured-bg {
            background-color: #f7f5f0;
            background-image:
                radial-gradient(circle at 15% 20%, {{ $isStudent ? 'rgba(46,125,50,0.05)' : 'rgba(0,73,144,0.03)' }} 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, {{ $isStudent ? 'rgba(0,86,179,0.05)' : 'rgba(253,185,19,0.06)' }} 0%, transparent 40%);
        }

        .back-link {
            color: {{ $isStudent ? '#2E7D32' : '#002a52' }};
            transition: color 0.2s;
        }
        .back-link:hover { color: {{ $isStudent ? '#1b5e20' : '#F5B800' }}; }

        .switch-link {
            color: {{ $isStudent ? '#2E7D32' : '#002a52' }};
        }
        .switch-link:hover { color: {{ $isStudent ? '#1b5e20' : '#F5B800' }}; }
    </style>
</head>
<body class="bg-[#002a52] min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- LEFT: Visual panel -->
        <div class="panel-bg relative overflow-hidden flex flex-col items-center justify-center px-6 py-12 lg:w-[55%] lg:min-h-screen">
            <svg class="absolute inset-0 w-full h-full opacity-[0.07] pointer-events-none" viewBox="0 0 800 900" preserveAspectRatio="xMidYMid slice" fill="none" stroke="#ffffff" stroke-width="1.5">
                <path d="M120 700 L120 420 L200 420 L200 380 L280 380 L280 420 L360 420 L360 700" />
                <path d="M160 700 L160 460 L320 460 L320 700" />
                <path d="M200 380 L200 340 L240 340 L240 380" />
                <path d="M160 480 L320 480 M160 540 L320 540 M160 600 L320 600" />
                <path d="M560 700 L560 300 L640 300 L640 700" />
                <path d="M580 300 L580 240 L620 240 L620 300" />
                <circle cx="600" cy="270" r="14" />
                <path d="M600 270 L600 260 M600 270 L608 273" />
                <path d="M660 700 L660 500 L740 500 L740 700" />
                <path d="M680 500 L680 460 L720 460 L720 500" />
                <path d="M400 120 L330 160 L400 200 L470 160 Z" />
                <path d="M400 200 L400 240 M370 175 L340 190 M430 175 L460 190" />
                <path d="M340 190 L340 230 M460 190 L460 230" />
                <path d="M120 180 Q170 160 220 180 L220 230 Q170 210 120 230 Z" />
                <path d="M220 180 Q270 160 320 180 L320 230 Q270 210 220 230 Z" />
                <path d="M170 195 L170 215 M270 195 L270 215" />
            </svg>

            <a href="{{ url('/') }}" class="back-link absolute top-6 left-6 z-20 inline-flex items-center gap-2 text-sm font-bold bg-white/95 hover:bg-white backdrop-blur px-4 py-2 rounded-full border border-white shadow-lg">
                <i class="fas fa-arrow-left"></i> Back to Website
            </a>

            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="emblem-ring mb-6">
                    <div class="emblem-inner">
                        <img src="/storage/bcc_logo.png" alt="BCC Emblem" class="w-28 h-28 sm:w-32 sm:h-32 object-contain rounded-full">
                    </div>
                </div>

                <span class="accent-badge inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.25em] px-4 py-1.5 rounded-full mb-4">
                    <i class="fas fa-graduation-cap"></i> {{ $brand ?? 'ScholasTech' }}
                </span>

                <h1 class="text-4xl sm:text-5xl font-black tracking-wide title-gradient">BAGO CITY</h1>
                <h1 class="text-4xl sm:text-5xl font-black tracking-wide text-white -mt-1">COLLEGE</h1>
                <p class="mt-3 text-blue-100/90 text-sm sm:text-base tracking-[0.25em] uppercase font-semibold">
                    {{ $systemLabel ?? ($isStudent ? 'Student Information System' : 'Faculty Information System') }}
                </p>
                <p class="mt-2 text-blue-200/70 text-xs sm:text-sm max-w-sm">
                    {{ $sideText ?? ($isStudent ? 'Sign in to view your grades, enrollment, and academic records.' : 'Sign in to manage classes, grades, and student records.') }}
                </p>
            </div>
        </div>

        <!-- RIGHT: Login Form -->
        <div class="textured-bg relative flex items-center justify-center px-6 py-12 lg:w-[45%] lg:min-h-screen">
            <div class="w-full max-w-md">

                <div class="text-center mb-8">
                    <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-20 w-20 object-contain mx-auto mb-4 drop-shadow-lg">
                    <h2 class="text-2xl font-bold text-[#002a52]">{{ $formHeading ?? ($isStudent ? 'Student Login' : 'Faculty Login') }}</h2>
                    <p class="text-gray-500 mt-1">{{ $formSub ?? 'Sign in to your ScholasTech account' }}</p>
                </div>

                @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-center gap-2">
                    <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="portal" value="scholastech">
                    <input type="hidden" name="expected_role" value="{{ $isStudent ? 'Student' : 'Faculty' }}">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">{{ $isStudent ? 'Student ID Number or Email' : 'Employee ID or Email' }}</label>
                        <div class="relative">
                            <i class="fas fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="email" name="login" required autocomplete="username"
                                class="input-ice w-full pl-11 pr-4 py-3.5 rounded-xl text-gray-800 placeholder-gray-400"
                                placeholder="Enter your {{ $isStudent ? 'student ID' : 'employee ID' }} or email" value="{{ old('login', old('email')) }}">
                        </div>
                        @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="password" id="password" name="password" required
                                class="input-ice w-full pl-11 pr-4 py-3.5 rounded-xl text-gray-800 placeholder-gray-400"
                                placeholder="Enter your password">
                        </div>
                        @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 {{ $isStudent ? 'text-[#2E7D32]' : 'text-[#002a52]' }} focus:ring-[#002a52]">
                            <span class="ml-2 text-sm text-gray-600">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="sign-in-btn w-full font-bold py-4 px-4 rounded-xl text-lg tracking-wide flex items-center justify-center gap-2">
                        <i class="fas fa-right-to-bracket"></i> Sign In
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">
                        @if(isset($switchPrompt))
                            {{ $switchPrompt }}
                            <a href="{{ $switchUrl }}" class="switch-link font-semibold transition">{{ $switchLabel }}</a>
                        @else
                            {{ $isStudent ? 'Faculty or staff?' : 'Student?' }}
                            <a href="{{ $isStudent ? route('scholastech.faculty') : route('scholastech.student') }}" class="switch-link font-semibold transition">
                                {{ $isStudent ? 'Go to Faculty Login' : 'Go to Student Login' }}
                            </a>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
