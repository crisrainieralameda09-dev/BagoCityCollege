<aside class="w-16 md:w-64 flex-shrink-0 bg-gradient-to-b from-[#002a52] to-[#0056B3] text-white flex flex-col h-screen sticky top-0 overflow-hidden" x-data="{ bccOpen: {{ request()->routeIs('admin.about.*') || request()->routeIs('admin.history.*') || request()->routeIs('admin.mission.*') || request()->routeIs('admin.president.*') || request()->routeIs('admin.officers.*') || request()->routeIs('admin.services.*') || request()->routeIs('admin.qa.*') || request()->routeIs('admin.emergency.*') || request()->routeIs('admin.career-services.*') || request()->routeIs('admin.guidance-services.*') || request()->routeIs('admin.work-at-bcc.*') || request()->routeIs('admin.downloads.*') || request()->routeIs('admin.directory.*') || request()->routeIs('admin.academic-programs.*') ? 'true' : 'false' }}, academicsOpen: {{ request()->routeIs('admin.academic-programs.*') ? 'true' : 'false' }}, admOpen: {{ request()->routeIs('admin.scholarships.*') || request()->routeIs('admin.administration.*') ? 'true' : 'false' }} }">
    <!-- Brand -->
    <div class="flex items-center gap-3 px-3 md:px-5 py-5 border-b border-white/10">
        <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-10 w-10 md:h-11 md:w-11 object-contain flex-shrink-0">
        <div class="hidden md:block leading-tight">
            <span class="font-extrabold text-sm tracking-wide block">Bago City College</span>
            <span class="text-blue-200 text-[10px] font-medium">{{ auth()->user()->hasRole('Super Admin') ? 'Super Admin' : 'Admin' }} Panel</span>
        </div>
    </div>

    <!-- Menu -->
        @php
        $sbUser = auth()->user();
        $sbIsSuper = $sbUser?->hasRole('Super Admin') ?? false;
        $sbKeys = $sbUser ? \App\Models\ModuleAccess::keysForUser($sbUser) : [];
        $sbRestricted = count($sbKeys) > 0;
        $sbHasDeptGrant = count(array_filter($sbKeys, fn ($k) => str_starts_with($k, 'dept.'))) > 0;
        $sbMap = [
            "admin.announcements." => "announcements",
            "admin.hero-slides." => "home",
            "admin.research-journals." => "research-journal",
            "admin.courier-posts." => "courier",
            "admin.departments." => "academics",
            "admin.academic-programs." => "academics",
            "admin.administration." => "office-of-administration",
            "admin.scholarships." => "scholarship-programs",
            "admin.about." => "about",
            "admin.history." => "history-mandate",
            "admin.mission." => "mission-vision",
            "admin.president." => "president",
            "admin.officers." => "institutional-officers",
            "admin.services." => "support-services",
            "admin.qa." => "quality-assurance",
            "admin.emergency." => "emergency-response",
            "admin.career-services." => "career-development",
            "admin.guidance-services." => "guidance-counseling",
            "admin.work-at-bcc." => "work-at-bcc",
            "admin.directory." => "directory",
            "admin.downloads." => "downloads",
        ];
        $sbCan = function ($routeName) use ($sbIsSuper, $sbRestricted, $sbKeys, $sbMap, $sbHasDeptGrant) {
            if ($sbIsSuper || ! $sbRestricted) {
                return true;
            }
            if (str_starts_with($routeName, 'admin.departments.') || str_starts_with($routeName, 'admin.academic-programs.')) {
                return in_array('academics', $sbKeys) || $sbHasDeptGrant;
            }
            foreach ($sbMap as $prefix => $key) {
                if (str_starts_with($routeName, $prefix)) {
                    return in_array($key, $sbKeys);
                }
            }
            return true;
        };
        $sbShowWebsite = $sbCan('admin.hero-slides.index') || $sbCan('admin.research-journals.index') || $sbCan('admin.courier-posts.index');
        $sbShowAcademics = $sbCan('admin.departments.index');
        $sbShowAdm = $sbCan('admin.administration.edit') || $sbCan('admin.scholarships.index');
        $sbShowBcc = $sbCan('admin.about.edit') || $sbCan('admin.history.edit') || $sbCan('admin.mission.edit')
            || $sbCan('admin.president.edit') || $sbCan('admin.officers.index') || $sbCan('admin.services.index')
            || $sbCan('admin.qa.index') || $sbCan('admin.emergency.index') || $sbCan('admin.career-services.index')
            || $sbCan('admin.guidance-services.index') || $sbCan('admin.work-at-bcc.index')
            || $sbCan('admin.directory.index') || $sbCan('admin.downloads.index');
    @endphp
<nav class="flex-1 px-2 md:px-3 py-4 space-y-1 overflow-y-auto min-h-0">
        @if($sbCan('admin.dashboard'))
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-gauge-high w-5 text-center"></i><span class="hidden md:inline">Dashboard</span>
        </a>
        @endif
        @if($sbCan('admin.announcements.index'))
        <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.announcements.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-newspaper w-5 text-center"></i><span class="hidden md:inline">Announcements</span>
        </a>
        @endif
        @if($sbShowWebsite)
        @if($sbCan('admin.hero-slides.index'))
        <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.hero-slides.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-images w-5 text-center"></i><span class="hidden md:inline">Hero Slides</span>
        </a>
        @endif
        @if($sbIsSuper)
        <a href="{{ route('admin.navigation.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.navigation.*') && !request()->routeIs('admin.navigation.student-modules') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-bars w-5 text-center"></i><span class="hidden md:inline">Navigation</span>
        </a>
        @endif
        @if($sbIsSuper)
        <a href="{{ route('admin.navigation.student-modules') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.navigation.student-modules') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-user-graduate w-5 text-center"></i><span class="hidden md:inline">Website Modules</span>
        </a>
        @endif
        @if($sbIsSuper)
        <a href="{{ route('admin.access-control.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.access-control.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-user-shield w-5 text-center"></i><span class="hidden md:inline">Access Control</span>
        </a>
        @endif
        @if($sbCan('admin.research-journals.index'))
        <a href="{{ route('admin.research-journals.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.research-journals.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-book-journal-whills w-5 text-center"></i><span class="hidden md:inline">Research Journal</span>
        </a>
        @endif
        @if($sbCan('admin.courier-posts.index'))
        <a href="{{ route('admin.courier-posts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.courier-posts.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-newspaper w-5 text-center"></i><span class="hidden md:inline">The Courier</span>
        </a>
        @endif
        @endif

        @if($sbShowAcademics)
        <!-- Academics Dropdown -->
        <button @click="academicsOpen = !academicsOpen" class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.academic-programs.*') || request()->routeIs('admin.departments.*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <i class="fas fa-graduation-cap w-5 text-center"></i><span class="hidden md:inline">Academics</span>
            </span>
            <i class="fas fa-chevron-down w-4 text-center transition-transform duration-300 hidden md:inline" :class="academicsOpen ? 'rotate-180' : ''"></i>
        </button>

        <div x-show="academicsOpen" x-transition class="pl-4 space-y-1" x-cloak>
            @if($sbCan('admin.departments.index'))
            <a href="{{ route('admin.departments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.departments.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-building w-5 text-center text-xs"></i><span class="hidden md:inline">Departments</span>
            </a>
        @endif
        </div>
        @endif

        @if($sbShowAdm)
        <!-- Admissions & Scholarships Dropdown -->
        <button @click="admOpen = !admOpen" class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.scholarships.*') || request()->routeIs('admin.administration.*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="flex items-center gap-3 min-w-0">
                <i class="fas fa-file-signature w-5 text-center flex-shrink-0"></i><span class="hidden md:inline truncate">Admissions &amp; Scholarships</span>
            </span>
            <i class="fas fa-chevron-down w-4 text-center flex-shrink-0 transition-transform duration-300 hidden md:inline" :class="admOpen ? 'rotate-180' : ''"></i>
        </button>

        <div x-show="admOpen" x-transition class="pl-4 space-y-1" x-cloak>
            @if($sbCan('admin.administration.edit'))
            <a href="{{ route('admin.administration.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.administration.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-building-user w-5 text-center text-xs flex-shrink-0"></i><span class="hidden md:inline truncate">Office of Administration</span>
            </a>
        @endif
            @if($sbCan('admin.scholarships.index'))
            <a href="{{ route('admin.scholarships.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.scholarships.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-award w-5 text-center text-xs flex-shrink-0"></i><span class="hidden md:inline truncate">Scholarship Programs</span>
            </a>
        @endif
        </div>
        @endif

        @if($sbShowBcc)
        <!-- BCC Modules Dropdown -->
        <button @click="bccOpen = !bccOpen" class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.about.*') || request()->routeIs('admin.history.*') || request()->routeIs('admin.mission.*') || request()->routeIs('admin.president.*') || request()->routeIs('admin.officers.*') || request()->routeIs('admin.services.*') || request()->routeIs('admin.qa.*') || request()->routeIs('admin.emergency.*') || request()->routeIs('admin.career-services.*') || request()->routeIs('admin.guidance-services.*') || request()->routeIs('admin.work-at-bcc.*') || request()->routeIs('admin.downloads.*') || request()->routeIs('admin.directory.*') ? 'bg-white/10 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
            <span class="flex items-center gap-3">
                <i class="fas fa-university w-5 text-center"></i><span class="hidden md:inline">Bago City College</span>
            </span>
            <i class="fas fa-chevron-down w-4 text-center transition-transform duration-300 hidden md:inline" :class="bccOpen ? 'rotate-180' : ''"></i>
        </button>

        <div x-show="bccOpen" x-transition class="pl-4 space-y-1" x-cloak>
            @if($sbCan('admin.about.edit'))
            <a href="{{ route('admin.about.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.about.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-info-circle w-5 text-center text-xs"></i><span class="hidden md:inline">About Page</span>
            </a>
        @endif
            @if($sbCan('admin.history.edit'))
            <a href="{{ route('admin.history.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.history.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-landmark w-5 text-center text-xs"></i><span class="hidden md:inline">History &amp; Mandate</span>
            </a>
        @endif
            @if($sbCan('admin.mission.edit'))
            <a href="{{ route('admin.mission.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.mission.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-bullseye w-5 text-center text-xs"></i><span class="hidden md:inline">Mission &amp; Vision</span>
            </a>
        @endif
            @if($sbCan('admin.president.edit'))
            <a href="{{ route('admin.president.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.president.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-user-tie w-5 text-center text-xs"></i><span class="hidden md:inline">College President</span>
            </a>
        @endif
            @if($sbCan('admin.officers.index'))
            <a href="{{ route('admin.officers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.officers.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-users-gear w-5 text-center text-xs"></i><span class="hidden md:inline">Institutional Officers</span>
            </a>
        @endif
            @if($sbCan('admin.services.index'))
            <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.services.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-hand-holding-heart w-5 text-center text-xs"></i><span class="hidden md:inline">Support Services</span>
            </a>
        @endif
            @if($sbCan('admin.qa.index'))
            <a href="{{ route('admin.qa.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.qa.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-award w-5 text-center text-xs"></i><span class="hidden md:inline">Quality Assurance</span>
            </a>
        @endif
            @if($sbCan('admin.emergency.index'))
            <a href="{{ route('admin.emergency.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.emergency.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-kit-medical w-5 text-center text-xs"></i><span class="hidden md:inline">Emergency Response</span>
            </a>
        @endif
            @if($sbCan('admin.career-services.index'))
            <a href="{{ route('admin.career-services.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.career-services.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-briefcase w-5 text-center text-xs"></i><span class="hidden md:inline">Career Development</span>
            </a>
        @endif
            @if($sbCan('admin.guidance-services.index'))
            <a href="{{ route('admin.guidance-services.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.guidance-services.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-heart-pulse w-5 text-center text-xs"></i><span class="hidden md:inline">Guidance &amp; Counseling</span>
            </a>
        @endif
            @if($sbCan('admin.work-at-bcc.index'))
            <a href="{{ route('admin.work-at-bcc.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.work-at-bcc.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-building-columns w-5 text-center text-xs"></i><span class="hidden md:inline">Work at BCC</span>
            </a>
        @endif
            @if($sbCan('admin.directory.index'))
            <a href="{{ route('admin.directory.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.directory.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-address-book w-5 text-center text-xs"></i><span class="hidden md:inline">Directory</span>
            </a>
        @endif
            @if($sbCan('admin.downloads.index'))
            <a href="{{ route('admin.downloads.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.downloads.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-download w-5 text-center text-xs"></i><span class="hidden md:inline">Downloads</span>
            </a>
        @endif
            @if($sbIsSuper)
            <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.faqs.*') ? 'bg-[#F5B800] text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-comments w-5 text-center text-xs"></i><span class="hidden md:inline">Chatbot FAQs</span>
            </a>
        @endif
        </div>
        @endif
    </nav>

    <!-- User / Logout -->
    <div class="px-2 md:px-3 py-4 border-t border-white/10">
        <div class="hidden md:block px-3 pb-3">
            <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
            <p class="text-xs text-blue-200 truncate">{{ auth()->user()->email }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-blue-100 hover:bg-red-500/80 hover:text-white transition">
                <i class="fas fa-right-from-bracket w-5 text-center"></i><span class="hidden md:inline">Logout</span>
            </button>
        </form>
    </div>
</aside>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
