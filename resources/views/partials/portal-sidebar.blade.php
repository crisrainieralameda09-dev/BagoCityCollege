@php
    $psUser = auth()->user();
    $psIsSuper = $psUser?->hasRole('Super Admin') ?? false;
    $psKeys = $psUser ? \App\Models\ModuleAccess::keysForUser($psUser) : [];
    $psRestricted = count($psKeys) > 0;
    $psAllowed = function ($key) use ($psIsSuper, $psRestricted, $psKeys) {
        if ($psIsSuper || ! $psRestricted) {
            return true;
        }
        return in_array($key, $psKeys);
    };

    // grant key => [admin route name, label, icon]
    $psAdminMap = [
        'announcements' => ['admin.announcements.index', 'Announcements', 'fa-newspaper'],
        'home' => ['admin.hero-slides.index', 'Hero Slides', 'fa-images'],
        'research-journal' => ['admin.research-journals.index', 'Research Journal', 'fa-book-journal-whills'],
        'courier' => ['admin.courier-posts.index', 'The Courier', 'fa-newspaper'],
        'office-of-administration' => ['admin.administration.edit', 'Office of Admission', 'fa-building-user'],
        'scholarship-programs' => ['admin.scholarships.index', 'Scholarship Programs', 'fa-award'],
        'about' => ['admin.about.edit', 'About Page', 'fa-info-circle'],
        'history-mandate' => ['admin.history.edit', 'History & Mandate', 'fa-landmark'],
        'mission-vision' => ['admin.mission.edit', 'Mission & Vision', 'fa-bullseye'],
        'president' => ['admin.president.edit', 'College President', 'fa-user-tie'],
        'institutional-officers' => ['admin.officers.index', 'Institutional Officers', 'fa-users-gear'],
        'support-services' => ['admin.services.index', 'Support Services', 'fa-hand-holding-heart'],
        'quality-assurance' => ['admin.qa.index', 'Quality Assurance', 'fa-award'],
        'emergency-response' => ['admin.emergency.index', 'Emergency Response', 'fa-truck-medical'],
        'career-development' => ['admin.career-services.index', 'Career Development', 'fa-briefcase'],
        'guidance-counseling' => ['admin.guidance-services.index', 'Guidance & Counseling', 'fa-comments'],
        'work-at-bcc' => ['admin.work-at-bcc.index', 'Work at BCC', 'fa-clipboard-list'],
        'directory' => ['admin.directory.index', 'Directory', 'fa-address-book'],
        'downloads' => ['admin.downloads.index', 'Downloads', 'fa-download'],
    ];

    // Modules with no admin editor — link to the public page instead.
    $psPublicMap = array_diff_key(config('site-modules'), array_flip(array_keys($psAdminMap)));
    $psPublicMap = collect($psPublicMap)->reject(fn ($m, $k) => in_array($k, ['academic-program', 'department', 'scholarship-detail', 'scholastech-student', 'scholastech-faculty']));

    $psHasAcademics = $psAllowed('academics') || count(array_filter($psKeys, fn ($k) => str_starts_with($k, 'dept.'))) > 0;
    $psDashRoute = $psUser?->hasRole('Faculty') ? 'faculty.dashboard' : ($psUser?->hasRole('Student') ? 'student.dashboard' : 'admin.dashboard');
@endphp
<aside class="w-16 md:w-64 flex-shrink-0 bg-[#002a52] text-white flex flex-col h-screen sticky top-0 overflow-y-auto">
    <!-- Brand -->
    <div class="flex items-center gap-3 px-3 md:px-5 py-5 border-b border-white/10">
        <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-10 w-10 md:h-11 md:w-11 object-contain flex-shrink-0">
        <div class="hidden md:block leading-tight">
            <span class="font-extrabold text-sm tracking-wide block">Bago City College</span>
            <span class="text-blue-200 text-[10px] font-medium">{{ $psUser?->getRoleNames()->first() ?? 'Portal' }} Panel</span>
        </div>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-2 md:px-3 py-4 space-y-1">
        <a href="{{ route($psDashRoute) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs($psDashRoute) ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-gauge-high w-5 text-center"></i><span class="hidden md:inline">Dashboard</span>
        </a>
        <a href="{{ url('/') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition text-blue-100 hover:bg-white/10 hover:text-white">
            <i class="fas fa-globe w-5 text-center"></i><span class="hidden md:inline">View Site</span>
        </a>

        @if($psAllowed('announcements'))
        <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-newspaper w-5 text-center"></i><span class="hidden md:inline">Announcements</span>
        </a>
        @endif
        @if($psAllowed('home'))
        <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.hero-slides.*') ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-images w-5 text-center"></i><span class="hidden md:inline">Hero Slides</span>
        </a>
        @endif
        @if($psAllowed('research-journal'))
        <a href="{{ route('admin.research-journals.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.research-journals.*') ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-book-journal-whills w-5 text-center"></i><span class="hidden md:inline">Research Journal</span>
        </a>
        @endif
        @if($psAllowed('courier'))
        <a href="{{ route('admin.courier-posts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.courier-posts.*') ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-newspaper w-5 text-center"></i><span class="hidden md:inline">The Courier</span>
        </a>
        @endif

        @if($psHasAcademics)
        <a href="{{ route('admin.departments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.departments.*') || request()->routeIs('admin.academic-programs.*') ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-graduation-cap w-5 text-center"></i><span class="hidden md:inline">Academics</span>
        </a>
        @endif

        @php
            $admissionsLinks = array_intersect_key($psAdminMap, array_flip(['office-of-administration', 'scholarship-programs']));
            $collegeLinks = array_diff_key($psAdminMap, array_flip(['announcements', 'home', 'research-journal', 'courier', 'office-of-administration', 'scholarship-programs']));
            $publicLinks = $psPublicMap
                ->filter(fn ($module, $key) => $psAllowed($key) && \Illuminate\Support\Facades\Route::has($module['route']))
                ->map(fn ($module) => [$module['route'], $module['label'], 'fa-arrow-up-right-from-square']);
            $portalGroups = [
                ['label' => 'Admissions & Scholarships', 'icon' => 'fa-file-signature', 'links' => collect($admissionsLinks)->filter(fn ($link, $key) => $psAllowed($key)), 'admin' => true],
                ['label' => 'Bago City College', 'icon' => 'fa-university', 'links' => collect($collegeLinks)->filter(fn ($link, $key) => $psAllowed($key)), 'admin' => true],
                ['label' => 'Public Pages', 'icon' => 'fa-globe', 'links' => $publicLinks, 'admin' => false],
            ];
        @endphp

        @foreach($portalGroups as $group)
            @continue($group['links']->isEmpty())
            @php
                $links = $group['links']->map(function (array $link) use ($group): array {
                    [$routeName, $label, $icon] = $link;
                    $routePattern = $group['admin'] ? \Illuminate\Support\Str::beforeLast($routeName, '.').'.*' : $routeName;

                    return ['route' => $routeName, 'label' => $label, 'icon' => $icon, 'active' => request()->routeIs($routePattern)];
                });
            @endphp
            @component('partials.dashboard-sidebar-dropdown', [
                'label' => $group['label'],
                'icon' => $group['icon'],
                'expanded' => $links->contains('active', true),
            ])
                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}" title="{{ $link['label'] }}" @if($link['active']) aria-current="page" @endif
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold leading-5 transition {{ $link['active'] ? 'bg-[#F5B800] text-[#002a52]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas {{ $link['icon'] }} w-4 shrink-0 text-center text-xs" aria-hidden="true"></i>
                        <span class="sr-only min-w-0 break-words md:not-sr-only">{{ $link['label'] }}</span>
                    </a>
                @endforeach
            @endcomponent
        @endforeach
    </nav>

    <!-- Bottom user -->
    <div class="px-2 md:px-3 py-4 border-t border-white/10">
        <div class="hidden md:flex items-center gap-3 px-2 mb-2">
            <span class="w-9 h-9 rounded-full bg-[#F5B800] text-[#002a52] flex items-center justify-center font-extrabold text-sm flex-shrink-0">{{ strtoupper(substr($psUser?->name ?? '?', 0, 1)) }}</span>
            <div class="min-w-0 leading-tight">
                <p class="text-sm font-bold truncate">{{ $psUser?->name }}</p>
                <p class="text-[11px] text-blue-200 truncate">{{ $psUser?->getRoleNames()->first() }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-blue-100 hover:bg-white/10 hover:text-white transition">
                <i class="fas fa-right-from-bracket w-5 text-center"></i><span class="hidden md:inline">Logout</span>
            </button>
        </form>
    </div>
</aside>
