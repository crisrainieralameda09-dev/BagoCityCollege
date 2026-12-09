<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *:focus, *:focus-visible { outline: none !important; }
        * { -webkit-tap-highlight-color: transparent; }

        .login-left {
            background:
                radial-gradient(ellipse at 20% 10%, rgba(253, 185, 19, 0.12) 0%, transparent 45%),
                radial-gradient(ellipse at 80% 90%, rgba(46, 125, 50, 0.15) 0%, transparent 40%),
                linear-gradient(160deg, #002a52 0%, #002a52 45%, #002a52 100%);
        }

        .emblem-ring {
            background: linear-gradient(135deg, #F5B800 0%, #F5B800 30%, #F5B800 50%, #F5B800 75%, #F5B800 100%);
            padding: 5px;
            border-radius: 9999px;
            box-shadow: 0 0 40px rgba(253, 185, 19, 0.35), inset 0 0 12px rgba(255,255,255,0.25);
        }

        .emblem-inner {
            border-radius: 9999px;
            background: linear-gradient(145deg, #ffffff 0%, #e8f0f8 100%);
            padding: 6px;
        }

        .wheat-left, .wheat-right {
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.35));
        }

        .program-card {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25), 0 0 20px rgba(253, 185, 19, 0.08);
        }

        .glow-dot {
            box-shadow: 0 0 10px rgba(46, 125, 50, 0.9);
        }

        .input-ice {
            background: #eef4fa;
            border: 1px solid #d7e3f0;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .input-ice:focus {
            background: #ffffff;
            border-color: #002a52;
            box-shadow: 0 0 0 3px rgba(0, 73, 144, 0.12);
        }

        .sign-in-btn {
            background: linear-gradient(135deg, #002a52 0%, #002a52 100%);
            box-shadow: 0 4px 14px rgba(0, 73, 144, 0.35), inset 0 1px 0 rgba(255,255,255,0.15);
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .sign-in-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0, 73, 144, 0.45), 0 0 20px rgba(253, 185, 19, 0.25);
        }
        .sign-in-btn:active { transform: translateY(0); }

        .textured-bg {
            background-color: #f7f5f0;
            background-image:
                radial-gradient(circle at 15% 20%, rgba(0, 73, 144, 0.03) 0%, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(253, 185, 19, 0.05) 0%, transparent 40%);
        }

        .back-link {
            color: #ffffff;
            transition: color 0.2s;
        }
        .back-link:hover { color: #F5B800; }
    </style>
</head>
<body class="bg-[#002a52] min-h-screen">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- LEFT: Visual Showcase (~60%) -->
        <div class="login-left relative overflow-hidden flex flex-col items-center justify-center px-6 py-12 lg:w-[60%] lg:min-h-screen">

            <!-- Faint line art: campus buildings + academic icons -->
            <svg class="absolute inset-0 w-full h-full opacity-[0.07] pointer-events-none" viewBox="0 0 800 900" preserveAspectRatio="xMidYMid slice" fill="none" stroke="#ffffff" stroke-width="1.5">
                <!-- Main building -->
                <path d="M120 700 L120 420 L200 420 L200 380 L280 380 L280 420 L360 420 L360 700" />
                <path d="M160 700 L160 460 L320 460 L320 700" />
                <path d="M200 380 L200 340 L240 340 L240 380" />
                <path d="M160 480 L320 480 M160 540 L320 540 M160 600 L320 600" />
                <!-- Clock tower -->
                <path d="M560 700 L560 300 L640 300 L640 700" />
                <path d="M580 300 L580 240 L620 240 L620 300" />
                <circle cx="600" cy="270" r="14" />
                <path d="M600 270 L600 260 M600 270 L608 273" />
                <!-- Side building -->
                <path d="M660 700 L660 500 L740 500 L740 700" />
                <path d="M680 500 L680 460 L720 460 L720 500" />
                <!-- Graduation cap -->
                <path d="M400 120 L330 160 L400 200 L470 160 Z" />
                <path d="M400 200 L400 240 M370 175 L340 190 M430 175 L460 190" />
                <path d="M340 190 L340 230 M460 190 L460 230" />
                <!-- Open book -->
                <path d="M120 180 Q170 160 220 180 L220 230 Q170 210 120 230 Z" />
                <path d="M220 180 Q270 160 320 180 L320 230 Q270 210 220 230 Z" />
                <path d="M170 195 L170 215 M270 195 L270 215" />
                <!-- Light rays -->
                <path d="M60 60 L60 140 M30 90 L90 90" opacity="0.5" />
                <path d="M740 120 L740 200 M710 160 L770 160" opacity="0.5" />
            </svg>

            <!-- Back to Website -->
            <a href="{{ url('/') }}" class="back-link absolute top-6 left-6 z-20 inline-flex items-center gap-2 text-sm font-bold bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2 rounded-full border border-white/50 shadow-lg">
                <i class="fas fa-arrow-left"></i> Back to Website
            </a>

            <!-- Emblem with wheat & foliage -->
            <div class="relative z-10 flex items-center gap-4 sm:gap-8 mb-8">
                <!-- Wheat (left) -->
                <svg class="wheat-left w-14 h-24 sm:w-20 sm:h-32" viewBox="0 0 80 120" fill="none">
                    <path d="M40 115 Q38 80 40 50" stroke="#F5B800" stroke-width="3" stroke-linecap="round"/>
                    <path d="M40 100 Q25 95 18 82 Q32 88 40 100" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 100 Q55 95 62 82 Q48 88 40 100" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 85 Q25 80 18 67 Q32 73 40 85" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 85 Q55 80 62 67 Q48 73 40 85" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 70 Q25 65 18 52 Q32 58 40 70" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 70 Q55 65 62 52 Q48 58 40 70" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 55 Q25 50 18 37 Q32 43 40 55" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 55 Q55 50 62 37 Q48 43 40 55" fill="#F5B800" opacity="0.9"/>
                    <path d="M40 40 Q30 35 25 25 Q35 30 40 40" fill="#F5B800"/>
                    <path d="M40 40 Q50 35 55 25 Q45 30 40 40" fill="#F5B800"/>
                </svg>

                <!-- Circular emblem -->
                <div class="emblem-ring">
                    <div class="emblem-inner">
                        <img src="/storage/bcc_logo.png" alt="BCC Emblem" class="w-28 h-28 sm:w-36 sm:h-36 object-contain rounded-full">
                    </div>
                </div>

                <!-- Foliage (right) -->
                <svg class="wheat-left w-14 h-24 sm:w-20 sm:h-32" viewBox="0 0 80 120" fill="none">
                    <path d="M40 115 Q42 80 40 50" stroke="#2E7D32" stroke-width="3" stroke-linecap="round"/>
                    <path d="M40 100 Q55 95 62 82 Q48 88 40 100" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 100 Q25 95 18 82 Q32 88 40 100" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 85 Q55 80 62 67 Q48 73 40 85" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 85 Q25 80 18 67 Q32 73 40 85" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 70 Q55 65 62 52 Q48 58 40 70" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 70 Q25 65 18 52 Q32 58 40 70" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 55 Q55 50 62 37 Q48 43 40 55" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 55 Q25 50 18 37 Q32 43 40 55" fill="#2E7D32" opacity="0.9"/>
                    <path d="M40 40 Q50 35 55 25 Q45 30 40 40" fill="#2E7D32"/>
                    <path d="M40 40 Q30 35 25 25 Q35 30 40 40" fill="#2E7D32"/>
                </svg>
            </div>

            <!-- College name -->
            <div class="text-center mb-10 relative z-10">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-wide" style="background: linear-gradient(180deg, #F5B800 0%, #F5B800 50%, #F5B800 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 2px 20px rgba(253,185,19,0.3);">BAGO CITY</h1>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-wide text-white -mt-1" style="text-shadow: 0 2px 15px rgba(0,0,0,0.4);">COLLEGE</h1>
                <p class="mt-3 text-blue-200/80 text-sm sm:text-base tracking-[0.3em] uppercase font-semibold">Excellence in Higher Education</p>
            </div>

            <!-- Program showcase carousel -->
            <div class="w-full max-w-lg relative z-10" x-data="{
                programs: [
                    { name: 'Bachelor of Science in Information System', icon: 'fa-laptop-code' },
                    { name: 'Bachelor of Elementary Education', icon: 'fa-chalkboard-teacher' },
                    { name: 'Bachelor of Science in Criminology', icon: 'fa-shield-halved' },
                    { name: 'Bachelor of Arts', icon: 'fa-palette' },
                    { name: 'Bachelor of Science in Office Administration', icon: 'fa-briefcase' }
                ],
                current: 0,
                init() { setInterval(() => { this.current = (this.current + 1) % this.programs.length }, 4000) }
            }">
                <div class="program-card rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="glow-dot w-3 h-3 rounded-full bg-[#2E7D32] inline-block"></span>
                        <span class="text-[#2E7D32] font-bold text-sm tracking-widest uppercase">Accredited Programs</span>
                    </div>
                    <div class="relative h-20 overflow-hidden">
                        <template x-for="(program, index) in programs" :key="index">
                            <div x-show="current === index"
                                 x-transition:enter="transition ease-out duration-500"
                                 x-transition:enter-start="opacity-0 translate-y-6"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-300 absolute"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-6"
                                 class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-[#F5B800]/20 border border-[#F5B800]/40 flex items-center justify-center flex-shrink-0">
                                    <i class="fas text-[#F5B800] text-lg" :class="program.icon"></i>
                                </div>
                                <div>
                                    <i class="fas fa-circle-check text-[#2E7D32] mr-2"></i>
                                    <span class="text-white font-semibold text-lg" x-text="program.name"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="flex justify-center gap-2 mt-5">
                        <template x-for="(program, index) in programs" :key="index">
                            <button @click="current = index" class="w-2 h-2 rounded-full transition-all" :class="current === index ? 'bg-[#F5B800] w-6' : 'bg-white/30'"></button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Decorative bottom wave -->
            <svg class="absolute bottom-0 left-0 w-full opacity-20" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="#ffffff">
                <path d="M0,60 C300,120 900,0 1200,60 L1200,120 L0,120 Z"></path>
            </svg>
        </div>

        <!-- RIGHT: Login Form (~40%) -->
        <div class="textured-bg relative flex items-center justify-center px-6 py-12 lg:w-[40%] lg:min-h-screen">
            <div class="w-full max-w-md">

                <!-- Crest -->
                <div class="text-center mb-8">
                    <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-24 w-24 object-contain mx-auto mb-4 drop-shadow-lg">
                    <h2 class="text-3xl font-bold text-[#002a52]">Bago City College</h2>
                    <p class="text-gray-500 mt-1">Sign in to your account</p>
                </div>

                @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm flex items-center gap-2">
                    <i class="fas fa-circle-exclamation"></i> {{ session('error') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="email" id="email" name="email" required
                                class="input-ice w-full pl-11 pr-4 py-3.5 rounded-xl text-gray-800 placeholder-gray-400"
                                placeholder="Enter your email" value="{{ old('email') }}">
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
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#002a52] focus:ring-[#002a52]">
                            <span class="ml-2 text-sm text-gray-600">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="sign-in-btn w-full text-white font-bold py-4 px-4 rounded-xl text-lg tracking-wide flex items-center justify-center gap-2">
                        <i class="fas fa-right-to-bracket"></i> Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="#" class="text-[#002a52] hover:text-[#F5B800] font-semibold transition">Contact the Registrar</a>
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-xs text-gray-400 text-center mb-3 font-semibold uppercase tracking-wider">Test Accounts</p>
                    <div class="text-xs text-gray-500 space-y-1.5 text-center">
                        <p><span class="font-semibold text-gray-600">Super Admin:</span> superadmin@bagocitycollege.edu.ph / password</p>
                        <p><span class="font-semibold text-gray-600">Admin:</span> admin@bagocitycollege.edu.ph / password</p>
                        <p><span class="font-semibold text-gray-600">Faculty:</span> faculty@bagocitycollege.edu.ph / password</p>
                        <p><span class="font-semibold text-gray-600">Student:</span> student@bagocitycollege.edu.ph / password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
