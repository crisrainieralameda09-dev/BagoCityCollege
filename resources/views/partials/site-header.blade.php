<!-- Sticky two-tier header -->
@php
    $departments = \App\Models\Department::active()->get();
    $navUser = auth()->user();
    $navRestrictedKeys = [];
    $navRestricted = false;
    if ($navUser && ! $navUser->hasRole('Super Admin')) {
        $navRestrictedKeys = \App\Models\ModuleAccess::keysForUser($navUser);
        $navRestricted = count($navRestrictedKeys) > 0;
    }
    $navDeptSlugs = $navRestricted
        ? array_values(array_filter(array_map(fn ($k) => str_starts_with($k, 'dept.') ? substr($k, 5) : null, $navRestrictedKeys)))
        : [];
    if ($navRestricted) {
        $departments = $departments->filter(fn ($d) => in_array($d->slug, $navDeptSlugs))->values();
    }
    $navProgDeptCache = [];
    $navItemAllowed = function ($url) use ($navRestricted, $navRestrictedKeys, $navDeptSlugs, &$navProgDeptCache) {
        if (! $navRestricted || ! $url) {
            return true;
        }
        if (preg_match('~^/academics/([^/?#]+)~', $url, $m)) {
            if (! array_key_exists($m[1], $navProgDeptCache)) {
                $navItem = \App\Models\NavigationItem::where('url', '/academics/' . $m[1])->first();
                $deptSlug = null;
                if ($navItem && $navItem->parent) {
                    $dept = \App\Models\Department::where('name', $navItem->parent->label)->first();
                    $deptSlug = $dept?->slug;
                }
                $navProgDeptCache[$m[1]] = $deptSlug;
            }
            $deptSlug = $navProgDeptCache[$m[1]];

            return ($deptSlug && in_array($deptSlug, $navDeptSlugs)) || in_array('academics', $navRestrictedKeys);
        }
        if (preg_match('~^/departments/([^/?#]+)~', $url, $m)) {
            return in_array($m[1], $navDeptSlugs);
        }
        return true;
    };
@endphp
<header
    x-data="{ mobileMenuOpen: false, searchOpen: false, aboutOpen: false, portalOpen: false, studentPortalOpen: false }"
    x-effect="document.documentElement.style.overflowY = (portalOpen || studentPortalOpen) ? 'hidden' : ''"
    class="bcc-header-shell">
    <div class="bcc-header-wrap hidden lg:block">

        <!-- Row 1: White utility bar — brand left, links center, emergency right -->
        <div class="bcc-row1 border-b border-gray-100">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="bcc-brand flex items-center gap-2.5 flex-shrink-0">
                <img src="/storage/bcc_logo.png" alt="BCC Logo" class="bcc-brand-logo">
                <span class="bcc-brand-name">{{ $collegeConfig['name'] ?? 'Bago City College' }}</span>
            </a>

            <!-- Center utility navigation -->
            <nav class="bcc-utility-nav hidden lg:flex">
                @foreach($topNavigation as $navItem)
                    @if($navItem->type === 'dropdown')
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button type="button" @click="open = !open" class="bcc-utility-link">
                                {{ $navItem->label }}<span class="bcc-caret" :class="open && 'rotate-180'">▾</span>
                            </button>
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="absolute left-1/2 -translate-x-1/2 top-full z-50 pt-1">
                                <div class="w-56 bg-white rounded-lg shadow-xl border border-gray-100 py-2">
                                    @foreach($navItem->children->where('is_active', true)->filter(fn ($c) => $navItemAllowed($c->url)) as $child)
                                        @if($child->url === '#bcc-portal')
                                            <button @click="portalOpen = true; open = false"
                                                class="bcc-drop-link w-full text-left">{{ $child->label }}</button>
                                        @elseif($child->url === '#bcc-student-portal')
                                            <button @click="studentPortalOpen = true; open = false"
                                                class="bcc-drop-link w-full text-left">{{ $child->label }}</button>
                                        @else
                                            <a href="{{ $child->url }}" class="bcc-drop-link">{{ $child->label }}</a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ $navItem->url }}" class="bcc-utility-link">{{ $navItem->label }}</a>
                    @endif
                @endforeach
            </nav>

            <!-- Emergency Response pill -->
            <a href="{{ route('emergency-response') }}" class="bcc-emergency">Emergency Response</a>
        </div>
    </div>

    <!-- Row 2: wider blue bar extending past the white row -->
    <div class="bcc-bluebar-shell">
        <nav class="bcc-bluebar">
            <div class="bcc-bluebar-inner relative">
                <!-- Mobile brand inside blue bar (centered) -->
                <a href="{{ url('/') }}" class="flex lg:hidden items-center justify-center gap-2 absolute left-1/2 -translate-x-1/2 max-w-[calc(100%-84px)]">
                    <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-8 w-8 object-contain flex-shrink-0">
                    <span
                        class="text-white font-bold text-base truncate">{{ $collegeConfig['name'] ?? 'Bago City College' }}</span>
                </a>

                <div class="bcc-bluebar-primary">
                    <!-- Search icon (desktop) -->
                    <button type="button" id="bcc-search-toggle" class="bcc-search-btn" aria-label="Search">
                        <i class="fas fa-search"></i>
                    </button>

                    <!-- Primary navigation links -->
                    @foreach($mainNavigation as $navItem)
                        <div class="bcc-bluebar-item hidden xl:contents">
                            @if($navItem->type === 'dropdown')
                                <div class="relative" x-data="{ open: false }" @mouseenter="open = true"
                                    @mouseleave="open = false">
                                    <button class="bcc-nav-link">
                                        {{ $navItem->label }}<span class="bcc-caret" :class="open && 'rotate-180'">▾</span>
                                    </button>
                                    <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        x-transition:leave="transition ease-in duration-150"
                                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                        class="absolute left-1/2 -translate-x-1/2 top-full pt-2 z-50">
                                        <div
                                            class="w-72 bg-white rounded-lg shadow-2xl border border-gray-100 py-2 max-h-[70vh] overflow-y-auto">
                                            @if(strtolower($navItem->label) === 'academics')
                                                <p class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wider">
                                                    Departments</p>
                                                @foreach($departments as $department)
                                                    <a href="{{ route('department', $department) }}"
                                                        class="bcc-drop-link">{{ $department->name }}</a>
                                                @endforeach
                                            @else
                                                @foreach($navItem->children->where('is_active', true)->filter(fn ($c) => $navItemAllowed($c->url)) as $child)
                                                    <a href="{{ $child->url }}" class="bcc-drop-link">{{ $child->label }}</a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else
                                <a href="{{ $navItem->url }}" class="bcc-nav-link">{{ $navItem->label }}</a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Hamburger (below xl) -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="bcc-bluebar-toggle xl:hidden text-white text-lg px-2" aria-label="Menu">
                    <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                </button>
            </div>

            <!-- Search bar -->
            <div id="bcc-search-bar" class="hidden bg-white border-t border-gray-100 relative">
                <form action="{{ url('/') }}" method="GET"
                    class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex gap-2">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" name="q" id="bcc-search-input" autocomplete="off"
                            placeholder="Search pages, announcements, programs, departments, scholarships..."
                            class="w-full border border-gray-300 rounded-md pl-10 pr-10 py-2 text-sm text-[#002a52] focus:outline-none focus:border-[#002a52] focus:ring-1 focus:ring-[#002a52]">
                        <i id="bcc-search-spinner"
                            class="fas fa-circle-notch fa-spin absolute right-3.5 top-1/2 -translate-y-1/2 text-[#002a52] text-sm hidden"></i>
                    </div>
                    <button type="submit"
                        class="bg-[#002a52] hover:bg-[#002a52] text-white px-5 py-2 rounded-md text-sm font-semibold transition">Search</button>
                </form>

                <!-- Live results dropdown -->
                <div id="bcc-search-results"
                    class="hidden absolute left-0 right-0 top-full bg-white border-b border-gray-200 shadow-2xl z-50 max-h-[70vh] overflow-y-auto">
                    <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8 py-3" id="bcc-search-results-inner"></div>
                </div>
            </div>
            <script>
                (function () {
                    var toggleBtn = document.getElementById('bcc-search-toggle');
                    var bar = document.getElementById('bcc-search-bar');
                    var input = document.getElementById('bcc-search-input');
                    var box = document.getElementById('bcc-search-results');
                    var inner = document.getElementById('bcc-search-results-inner');
                    var spinner = document.getElementById('bcc-search-spinner');
                    if (!input || !box || !inner) return;
                    if (toggleBtn && bar) {
                        toggleBtn.addEventListener('click', function () {
                            var opening = bar.classList.contains('hidden');
                            bar.classList.toggle('hidden');
                            toggleBtn.style.color = opening ? '#F5B800' : '';
                            if (opening) { input.value = ''; hide(); setTimeout(function () { input.focus(); }, 50); }
                        });
                    }
                    var debounceTimer = null, lastQuery = '';
                    var groupLabels = { pages: 'Pages & Modules', announcements: 'Announcements', programs: 'Academic Programs', departments: 'Departments', scholarships: 'Scholarships', services: 'Services & Offices', downloads: 'Downloads', directory: 'Directory', officers: 'Institutional Officers', emergency: 'Emergency Units' };
                    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
                    function hide() { box.classList.add('hidden'); }
                    function render(data) {
                        if (!data || !data.total) {
                            inner.innerHTML = '<p class="text-sm text-gray-500 py-4 text-center">No results found for &quot;' + esc(data ? data.query : lastQuery) + '&quot;</p>';
                        } else {
                            var html = '<div class="space-y-4">';
                            Object.keys(data.groups).forEach(function (key) {
                                var group = data.groups[key];
                                if (!group || !group.length) return;
                                html += '<div><p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400 mb-1.5">' + esc(groupLabels[key] || key) + '</p><div class="divide-y divide-gray-100">';
                                group.slice(0, 4).forEach(function (item) {
                                    html += '<a href="' + esc(item.url) + '" class="flex items-start gap-3 py-2.5 group">'
                                        + '<span class="w-8 h-8 rounded-lg bg-[#002a52]/10 text-[#002a52] group-hover:bg-[#F5B800] group-hover:text-[#002a52] flex items-center justify-center flex-shrink-0 transition-colors"><i class="fas ' + esc(item.icon || 'fa-link') + '"></i></span>'
                                        + '<span class="min-w-0"><span class="block text-sm font-bold text-[#002a52] group-hover:text-[#002a52] transition-colors">' + esc(item.title) + '</span>'
                                        + (item.snippet ? '<span class="block text-xs text-gray-500 mt-0.5">' + esc(item.snippet) + '</span>' : '')
                                        + (item.meta ? '<span class="block text-[11px] text-gray-400 mt-0.5">' + esc(item.meta) + '</span>' : '')
                                        + '</span></a>';
                                });
                                html += '</div></div>';
                            });
                            html += '<a href="{{ url('/') }}?q=' + encodeURIComponent(lastQuery) + '" class="block text-center text-xs font-bold text-[#002a52] hover:text-[#F5B800] pt-1 pb-1 transition-colors">View all results for &quot;' + esc(lastQuery) + '&quot; →</a></div>';
                            inner.innerHTML = html;
                        }
                        box.classList.remove('hidden');
                    }
                    function run() {
                        var q = input.value.trim();
                        lastQuery = q;
                        if (q.length < 2) { hide(); spinner.classList.add('hidden'); return; }
                        spinner.classList.remove('hidden');
                        fetch(@json(route('search')) + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (d) { if (input.value.trim() === q) render(d); })
                            .catch(hide)
                            .finally(function () { spinner.classList.add('hidden'); });
                    }
                    input.addEventListener('input', function () {
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(run, 300);
                    });
                    input.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') { hide(); input.blur(); }
                    });
                    document.addEventListener('click', function (e) {
                        if (!box.contains(e.target) && e.target !== input) hide();
                    });
                })();
            </script>
        </nav>
    </div>

    <!-- Mobile Menu Backdrop -->
    <div x-show="mobileMenuOpen" x-cloak x-transition.opacity.duration.300ms @click="mobileMenuOpen = false"
        class="xl:hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px]"></div>

    <!-- Mobile Menu (Right Slide-Out Drawer) -->
    <div x-show="mobileMenuOpen" x-cloak @keydown.escape.window="mobileMenuOpen = false"
        x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="xl:hidden fixed top-0 right-0 bottom-0 z-[55] w-[85vw] max-w-[320px] bg-[#002a52] shadow-2xl border-l border-white/10 flex flex-col">
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/10 bg-[#001f42] flex-shrink-0">
            <span class="text-sm font-bold uppercase tracking-wider text-[#F5B800]">Menu</span>
            <button type="button" @click="mobileMenuOpen = false"
                class="text-white hover:text-[#F5B800] text-lg px-2 py-1 transition" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="px-4 py-4 space-y-1 flex-1 overflow-y-auto">
            @foreach($mainNavigation as $navItem)
                <div>
                    @if($navItem->type === 'dropdown')
                        <div class="px-3 py-2.5 text-white font-semibold text-base flex items-center justify-between">
                            {{ $navItem->label }}
                            <i class="fas fa-chevron-down text-[10px] text-[#F5B800]"></i>
                        </div>
                        <div class="pl-4 py-1 space-y-0.5 border-l-2 border-[#F5B800]/40 ml-3">
                            @if(strtolower($navItem->label) === 'academics')
                                <p class="px-3 py-1 text-[11px] font-bold text-[#F5B800] uppercase tracking-wider">Departments</p>
                                @foreach($departments as $department)
                                    <a href="{{ route('department', $department) }}"
                                        class="block px-3 py-2 text-[14px] text-blue-100 hover:text-white hover:bg-white/10 rounded transition">{{ $department->name }}</a>
                                @endforeach
                            @else
                                @foreach($navItem->children->where('is_active', true)->filter(fn ($c) => $navItemAllowed($c->url)) as $child)
                                    <a href="{{ $child->url }}"
                                        class="block px-3 py-2 text-[14px] text-blue-100 hover:text-white hover:bg-white/10 rounded transition">{{ $child->label }}</a>
                                @endforeach
                            @endif
                        </div>
                    @else
                        <a href="{{ $navItem->url }}"
                            class="block px-3 py-2.5 text-white font-semibold text-base hover:bg-white/10 rounded transition">{{ $navItem->label }}</a>
                    @endif
                </div>
            @endforeach

            <a href="{{ route('emergency-response') }}"
                class="mt-3 flex items-center justify-center gap-2 bg-[#F5B800] text-[#002a52] px-4 py-2.5 rounded-full text-base font-bold">
                <i class="fas fa-exclamation-triangle"></i> Emergency Response
            </a>

            <div class="pt-4 mt-3 border-t border-white/10">
                <p class="px-3 text-[12px] uppercase tracking-widest text-[#F5B800] font-bold mb-2">Quick Links</p>
                @foreach($topNavigation as $navItem)
                    <div class="mb-2">
                        <p class="px-3 py-1.5 text-white/90 font-semibold text-base">{{ $navItem->label }}</p>
                        <div class="pl-4 space-y-0.5">
                            @foreach($navItem->children->where('is_active', true)->filter(fn ($c) => $navItemAllowed($c->url)) as $child)
                                @if($child->url === '#bcc-portal')
                                    <button @click="portalOpen = true; mobileMenuOpen = false"
                                        class="block w-full text-left px-3 py-1.5 text-[14px] text-blue-100 hover:text-white transition">{{ $child->label }}</button>
                                @elseif($child->url === '#bcc-student-portal')
                                    <button @click="studentPortalOpen = true; mobileMenuOpen = false"
                                        class="block w-full text-left px-3 py-1.5 text-[14px] text-blue-100 hover:text-white transition">{{ $child->label }}</button>
                                @else
                                    <a href="{{ $child->url }}"
                                        class="block px-3 py-1.5 text-[14px] text-blue-100 hover:text-white transition">{{ $child->label }}</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Unified Portal Access Center Modal -->
    <div x-show="portalOpen" x-cloak x-transition.opacity.duration.300ms
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#002a52]/70 backdrop-blur-[3px]"
        @click.self="portalOpen = false" @keydown.escape.window="portalOpen = false">
        <div x-show="portalOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col overflow-hidden">
            <!-- Modal header -->
            <div class="bg-[#002a52] px-6 py-5 flex items-center gap-4 relative">
                <img src="/storage/bcc_logo.png" alt="BCC Logo"
                    class="h-14 w-14 object-contain rounded-full bg-white p-1.5 shadow-lg flex-shrink-0">
                <div>
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">BCC
                        Interactive</span>
                    <h2 class="text-white text-xl md:text-2xl font-extrabold leading-tight">Unified Portal Access Center
                    </h2>
                    <p class="text-blue-200 text-xs mt-0.5">Use this page to access official Bago City College systems.
                    </p>
                </div>
                <button @click="portalOpen = false"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition"
                    aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="h-1 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>

            <!-- Notice -->
            <div class="mx-6 mt-5 flex items-start gap-3 bg-[#FFF8E1] border border-[#F5B800]/40 rounded-xl px-4 py-3">
                <i class="fas fa-info-circle text-[#F5B800] mt-0.5"></i>
                <p class="text-[13px] text-[#7a5b00] leading-relaxed">Some systems, especially ScholasTech and other
                    on-prem hosted services, may be temporarily limited during enrollment and post-enrollment peak
                    operations.</p>
            </div>

            <!-- Portal grid -->
            <div class="overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @php
                        $portals = [
                            ['name' => 'ScholasTech', 'desc' => 'Faculty login portal — grades & records management.', 'url' => route('scholastech.faculty'), 'icon' => 'fa-graduation-cap'],
                            ['name' => 'ClassMaster V1', 'desc' => 'Class and instructional resources portal.', 'url' => 'https://class-master.bagocitycollege.com/', 'icon' => 'fa-chalkboard-teacher'],
                            ['name' => 'ClassMaster V2', 'desc' => 'E-learning platform — courses & class materials (CenLearn).', 'url' => 'https://cenlearn.bccbsis.com/', 'icon' => 'fa-laptop'],
                            ['name' => 'File Master', 'desc' => 'Document repository and shared files.', 'url' => 'https://file-master.bagocitycollege.com/', 'icon' => 'fa-folder-open'],
                            ['name' => 'Alumni Network', 'desc' => 'Connections, updates, and alumni services.', 'url' => 'https://alumni.bagocitycollege.com/', 'icon' => 'fa-users'],
                            ['name' => 'Mail Services', 'desc' => 'Official webmail access for communication.', 'url' => 'https://webmail.bagocitycollege.com/', 'icon' => 'fa-envelope'],
                            ['name' => 'Site Admin', 'desc' => 'Super Admin login panel — sign in to manage the website.', 'url' => url('/login'), 'icon' => 'fa-user-shield'],
                        ];
                    @endphp
                    @foreach($portals as $portal)
                        @php $isInternal = str_starts_with($portal['url'], '/') || str_starts_with($portal['url'], url('/')); @endphp
                        <a href="{{ $portal['url'] }}"
                            class="group flex items-start gap-3 bg-gray-50 hover:bg-[#002a52] border border-gray-200 hover:border-[#002a52] rounded-xl px-4 py-3.5 transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                            <span
                                class="w-10 h-10 rounded-lg bg-[#002a52] group-hover:bg-[#F5B800] text-white group-hover:text-[#002a52] flex items-center justify-center flex-shrink-0 transition-colors">
                                <i class="fas {{ $portal['icon'] }}"></i>
                            </span>
                            <span class="min-w-0">
                                <span
                                    class="block text-[14px] font-bold text-[#002a52] group-hover:text-white transition-colors">{{ $portal['name'] }}</span>
                                <span
                                    class="block text-[12px] text-gray-500 group-hover:text-blue-100 transition-colors leading-snug mt-0.5">{{ $portal['desc'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Modal footer -->
            <div class="border-t border-gray-100 px-6 py-4 bg-gray-50 flex justify-end">
                <button @click="portalOpen = false"
                    class="bg-[#002a52] hover:bg-[#002a52] text-white px-6 py-2.5 rounded-full text-sm font-bold transition">Close</button>
            </div>
        </div>
    </div>

    <!-- Student Portal Access Modal -->
    <div x-show="studentPortalOpen" x-cloak x-transition.opacity.duration.300ms
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#002a52]/70 backdrop-blur-sm"
        @click.self="studentPortalOpen = false" @keydown.escape.window="studentPortalOpen = false">
        <div x-show="studentPortalOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col overflow-hidden">
            <!-- Modal header -->
            <div class="bg-[#002a52] px-6 py-5 flex items-center gap-4 relative">
                <img src="/storage/bcc_logo.png" alt="BCC Logo"
                    class="h-14 w-14 object-contain rounded-full bg-white p-1.5 shadow-lg flex-shrink-0">
                <div>
                    <span class="text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase">For Students</span>
                    <h2 class="text-white text-xl md:text-2xl font-extrabold leading-tight">Student Portal Access</h2>
                    <p class="text-blue-200 text-xs mt-0.5">Choose a system to continue to its login page.</p>
                </div>
                <button @click="studentPortalOpen = false"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition"
                    aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="h-1 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>

            <!-- Portal cards -->
            <div class="overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- ScholasTech — primary -->
                    <a href="{{ route('scholastech.student') }}"
                        class="group sm:col-span-2 flex items-center gap-4 bg-gradient-to-r from-[#1b5e20] to-[#2E7D32] hover:from-[#14532d] hover:to-[#1b5e20] rounded-xl px-5 py-4 transition-all duration-200 hover:shadow-xl hover:-translate-y-0.5 border-2 border-[#7bc47f]/60">
                        <span
                            class="w-12 h-12 rounded-xl bg-white text-[#2E7D32] flex items-center justify-center flex-shrink-0 shadow-lg">
                            <i class="fas fa-graduation-cap text-lg"></i>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center gap-2">
                                <span class="block text-[15px] font-extrabold text-white">ScholasTech</span>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider bg-white text-[#2E7D32] rounded-full px-2 py-0.5">Student
                                    Login</span>
                            </span>
                            <span class="block text-[12px] text-green-100 leading-snug mt-0.5">School Information System
                                — enrollment, grades &amp; records.</span>
                        </span>
                        <i class="fas fa-arrow-right text-sm text-white flex-shrink-0"></i>
                    </a>

                    @php
                        $studentPortals = [
                            ['name' => 'Student Grade Viewer', 'desc' => 'View your grades & academic records.', 'url' => route('grade-viewer'), 'icon' => 'fa-star'],
                            ['name' => 'ClassMaster V1', 'desc' => 'Class & instructional resources.', 'url' => 'https://class-master.bagocitycollege.com/', 'icon' => 'fa-chalkboard-teacher'],
                            ['name' => 'ClassMaster V2', 'desc' => 'E-learning platform — courses & class materials (CenLearn).', 'url' => 'https://cenlearn.bccbsis.com/', 'icon' => 'fa-laptop'],
                        ];
                    @endphp
                    @foreach($studentPortals as $portal)
                        @php $isInternal = str_starts_with($portal['url'], '/') || str_starts_with($portal['url'], url('/')); @endphp
                        <a href="{{ $portal['url'] }}"
                            class="group flex items-start gap-3 bg-gray-50 hover:bg-[#002a52] border border-gray-200 hover:border-[#002a52] rounded-xl px-4 py-3.5 transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                            <span
                                class="w-10 h-10 rounded-lg bg-[#002a52] group-hover:bg-[#F5B800] text-white group-hover:text-[#002a52] flex items-center justify-center flex-shrink-0 transition-colors">
                                <i class="fas {{ $portal['icon'] }}"></i>
                            </span>
                            <span class="min-w-0">
                                <span
                                    class="block text-[14px] font-bold text-[#002a52] group-hover:text-white transition-colors">{{ $portal['name'] }}</span>
                                <span
                                    class="block text-[12px] text-gray-500 group-hover:text-blue-100 transition-colors leading-snug mt-0.5">{{ $portal['desc'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Modal footer -->
            <div class="border-t border-gray-100 px-6 py-4 bg-gray-50 flex justify-end">
                <button @click="studentPortalOpen = false"
                    class="bg-[#002a52] hover:bg-[#002a52] text-white px-6 py-2.5 rounded-full text-sm font-bold transition">Close</button>
            </div>
        </div>
    </div>
</header>