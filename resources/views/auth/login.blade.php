<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in - Bago City College</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/bcc_logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .campus-overlay {
            background:
                linear-gradient(180deg, rgba(1, 22, 43, 0.86), rgba(1, 22, 43, 0.12) 41%, rgba(1, 22, 43, 0.18) 58%, rgba(1, 22, 43, 0.92)),
                linear-gradient(90deg, rgba(1, 22, 43, 0.23), transparent 75%);
        }
    </style>
</head>
<body class="min-h-screen bg-[#fbfaf7] text-slate-900 antialiased">
    <main class="relative grid min-h-screen w-full lg:grid-cols-[minmax(0,1.24fr)_minmax(0,1fr)]">
        <nav aria-label="College website" class="absolute left-4 top-4 z-20 sm:left-8 sm:top-6 lg:left-9 xl:left-10">
            <a href="{{ url('/') }}" class="inline-flex min-h-10 items-center gap-2 rounded-md px-2 text-sm font-semibold text-[#002a52] transition-colors hover:bg-[#002a52]/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056B3] lg:text-white lg:hover:bg-white/10 lg:focus-visible:outline-[#F5B800]">
                <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                Back to website
            </a>
        </nav>

        <section aria-labelledby="login-title" class="flex items-center justify-center bg-[#fbfaf7] px-5 pb-10 pt-20 sm:px-10 sm:pb-12 sm:pt-24 lg:col-start-2 lg:row-start-1 lg:min-h-screen lg:px-12 lg:py-14 xl:px-16">
            <div class="w-full max-w-[27rem]">
                <div class="mb-7 sm:mb-9">
                    <img src="{{ asset('storage/bcc_logo.png') }}" alt="Bago City College seal" width="225" height="224" class="mb-5 h-auto w-16 object-contain lg:hidden">
                    <div class="mb-4 h-1 w-9 rounded-full bg-[#F5B800]" aria-hidden="true"></div>
                    <h1 id="login-title" class="text-4xl font-bold tracking-tight text-[#002a52] sm:text-5xl">Sign in</h1>
                    <p class="mt-3 max-w-[32ch] text-sm leading-relaxed text-slate-600 sm:text-base">Use your username or Technopal user code and password.</p>
                </div>

                @if(session('error'))
                    <div role="alert" class="mb-5 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <i class="fas fa-circle-exclamation mt-0.5" aria-hidden="true"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="mb-2 block text-sm font-semibold text-slate-800">Username / User Code</label>
                        <div class="relative">
                            <i class="fas fa-user pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-500" aria-hidden="true"></i>
                            <input type="text" id="login" name="login" autocomplete="username" required value="{{ old('login') ?: old('email') }}"
                                placeholder="Enter your username or user code"
                                @if($errors->has('login') || $errors->has('email')) aria-invalid="true" aria-describedby="login-error" @endif
                                class="min-h-12 w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-500 focus:border-[#0056B3] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0056B3]/20">
                        </div>
                        @if($errors->has('login') || $errors->has('email'))
                            <p id="login-error" class="mt-1.5 text-sm text-red-700">{{ $errors->first('login') ?: $errors->first('email') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-800">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-500" aria-hidden="true"></i>
                            <input type="password" id="password" name="password" autocomplete="current-password" required placeholder="Enter your password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                class="min-h-12 w-full rounded-xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-500 focus:border-[#0056B3] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0056B3]/20">
                        </div>
                        @error('password')
                            <p id="password-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex min-h-8 w-fit cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                            class="h-4 w-4 accent-[#0056B3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056B3]">
                        Remember me
                    </label>

                    <button type="submit" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#072f55] px-4 py-3 text-base font-bold text-white transition-colors hover:bg-[#0056B3] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0056B3]">
                        Sign in <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-7 border-t border-slate-200 pt-5 text-sm leading-relaxed text-slate-600">
                    Don’t have an account?
                    <a href="{{ route('directory') }}" class="font-semibold text-[#0056B3] underline decoration-[#0056B3]/40 underline-offset-4 hover:decoration-current">Contact the Registrar</a>
                </p>
            </div>
        </section>

        <section aria-label="Bago City College and accredited programs" class="relative isolate flex min-h-[23rem] min-w-0 flex-col justify-between gap-20 overflow-hidden bg-[#082c4b] px-5 pb-5 pt-7 text-white sm:px-8 sm:pb-7 sm:pt-9 lg:col-start-1 lg:row-start-1 lg:min-h-screen lg:gap-24 lg:px-9 lg:pb-9 lg:pt-24 xl:px-10 xl:pb-10">
            @if(filled($campusImageUrl ?? null))
                <img src="{{ $campusImageUrl }}" alt="" class="absolute inset-0 h-full w-full object-cover object-[center_48%] sm:object-[58%_center]" fetchpriority="high">
            @endif
            <div class="campus-overlay absolute inset-0" aria-hidden="true"></div>

            <div class="relative flex items-center gap-4 sm:gap-5">
                <img src="{{ asset('storage/bcc_logo.png') }}" alt="" width="225" height="224" class="hidden h-auto w-16 shrink-0 object-contain drop-shadow-lg lg:block xl:w-20">
                <div class="min-w-0">
                    <p class="text-xl font-bold leading-tight tracking-tight text-white sm:text-2xl xl:text-3xl">Bago City College</p>
                    <p class="mt-1 text-sm font-medium text-blue-100">Bago City, Negros Occidental</p>
                </div>
            </div>

            <div class="relative w-full max-w-[32rem]">
                <div x-data="{
                    programs: [
                        { name: 'Bachelor of Science in Criminology', icon: 'fa-shield-halved' },
                        { name: 'Bachelor of Arts in English', icon: 'fa-book-open' },
                        { name: 'Bachelor of Arts in History', icon: 'fa-landmark' },
                        { name: 'Bachelor of Science in Office Administration', icon: 'fa-briefcase' },
                        { name: 'Bachelor of Science in Information System', icon: 'fa-laptop-code' },
                        { name: 'Bachelor of Secondary Education Major in Filipino', icon: 'fa-language' },
                        { name: 'Bachelor of Physical Education', icon: 'fa-person-running' },
                        { name: 'Bachelor of Elementary Education', icon: 'fa-chalkboard-teacher' },
                        { name: 'Bachelor of Secondary Education Major in Mathematics', icon: 'fa-calculator' },
                        { name: 'Bachelor of Secondary Education Major in Social Studies', icon: 'fa-globe' }
                    ],
                    current: 0,
                    init() { setInterval(() => { this.current = (this.current + 1) % this.programs.length }, 4000) }
                }">
                    <div class="overflow-hidden rounded-2xl border border-white/25 bg-[#061e38]/90 backdrop-blur-sm">
                        <h2 class="flex items-center gap-2.5 px-3 pt-3 text-xs font-semibold text-blue-100 sm:px-4 sm:pt-4">
                            <i class="fas fa-award text-sm text-[#FFD044]" aria-hidden="true"></i>
                            Accredited Programs
                        </h2>

                        <div class="px-3 pb-1 pt-2 sm:px-4">
                            <div class="relative h-24 overflow-hidden rounded-xl bg-white/10 sm:h-20">
                                <template x-for="(program, index) in programs" :key="index">
                                    <div x-show="current === index"
                                         x-transition:enter="transition ease-out duration-500"
                                         x-transition:enter-start="opacity-0 translate-y-6"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-300 absolute"
                                         x-transition:leave-start="opacity-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 -translate-y-6"
                                         class="inset-0 flex h-full w-full items-center gap-3 px-3 sm:gap-4 sm:px-4">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#FFD044] text-[#06243e] sm:h-11 sm:w-11" aria-hidden="true">
                                            <i class="fas text-sm" :class="program.icon"></i>
                                        </span>
                                        <span class="min-w-0 break-words text-sm font-bold leading-snug text-white sm:text-base" x-text="program.name"></span>
                                    </div>
                                </template>
                            </div>
                            <div class="flex justify-center gap-0.5 pt-1 sm:gap-1">
                                <template x-for="(program, index) in programs" :key="index">
                                    <button type="button" @click="current = index" :aria-label="program.name" :aria-pressed="current === index"
                                        class="grid h-8 min-w-0 max-w-8 flex-1 place-items-center rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#F5B800]">
                                        <span aria-hidden="true" class="h-1.5 max-w-full rounded-full transition-all" :class="current === index ? 'w-5 bg-[#FFD044]' : 'w-1.5 bg-white/40'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
