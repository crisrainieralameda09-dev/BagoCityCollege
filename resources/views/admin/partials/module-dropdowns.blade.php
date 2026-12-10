@php
    $groups = [
        'top:students' => ['label' => 'Students', 'icon' => 'fa-user-graduate'],
        'main:extension & community' => ['label' => 'Extension & Community', 'icon' => 'fa-handshake'],
    ];
    $moduleContent = config('student-modules', []);
    $currentContentKey = request()->routeIs('admin.student-modules.edit') ? request()->route('key') : null;
    $currentNavigationId = request()->routeIs('admin.navigation.edit') ? request()->route('navigationItem')->getKey() : null;
@endphp

@foreach($groups as $key => $group)
    @php
        $parent = $moduleDropdowns->get($key);
    @endphp
    @continue(! $parent)

    @php
        $links = $parent->children->map(function ($item) use ($moduleContent, $currentContentKey, $currentNavigationId) {
            $url = (string) $item->url;
            $contentKey = str_starts_with($url, '/') ? substr($url, 1) : '';
            $isCourier = in_array($url, ['/courier', '/bcc-chronicle'], true);
            $hasContentEditor = isset($moduleContent[$contentKey]);
            $settingsUrl = route('admin.navigation.edit', $item);
            $editingSettings = $currentNavigationId === $item->getKey();
            $editingContent = $isCourier
                ? request()->routeIs('admin.courier-posts.*')
                : ($hasContentEditor && $currentContentKey === $contentKey);

            return [
                'item' => $item,
                'href' => $isCourier ? route('admin.courier-posts.index') : ($hasContentEditor ? route('admin.student-modules.edit', $contentKey) : $settingsUrl),
                'hasSeparateEditor' => $isCourier || $hasContentEditor,
                'editingContent' => $editingContent,
                'editingSettings' => $editingSettings,
            ];
        });
        $groupActive = $links->some(fn ($link) => $link['editingContent'] || $link['editingSettings']);
    @endphp

    @component('partials.dashboard-sidebar-dropdown', [
        'label' => $group['label'],
        'icon' => $group['icon'],
        'expanded' => $groupActive,
    ])
        <ul role="list" class="space-y-1">
            @foreach($links as $link)
                @php
                    $item = $link['item'];
                    $primaryActive = $link['editingContent'] || (! $link['hasSeparateEditor'] && $link['editingSettings']);
                @endphp
                <li class="flex items-center gap-1">
                    <a href="{{ $link['href'] }}" title="{{ $item->label }}" @if($primaryActive) aria-current="page" @endif
                        class="flex min-w-0 flex-1 items-center gap-2 rounded-md px-3 py-2 text-sm leading-snug transition {{ $primaryActive ? 'bg-[#F5B800] font-semibold text-[#003B73]' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                        <i class="fas {{ $link['hasSeparateEditor'] ? 'fa-file-lines' : 'fa-link' }} w-4 shrink-0 text-center text-xs" aria-hidden="true"></i>
                        <span class="sr-only min-w-0 break-words md:not-sr-only">{{ $item->label }}</span>
                        @unless($item->is_active)
                            <span class="sr-only text-xs md:not-sr-only">(Hidden)</span>
                        @endunless
                    </a>
                </li>
            @endforeach
            <li>
                <a href="{{ route('admin.navigation.index') }}#navigation-{{ $parent->getKey() }}" title="Manage {{ $group['label'] }} links"
                    class="flex items-center gap-2 rounded-md px-3 py-2 text-xs font-semibold text-blue-100 hover:bg-white/10 hover:text-white">
                    <i class="fas fa-list-ul w-4 shrink-0 text-center" aria-hidden="true"></i>
                    <span class="sr-only md:not-sr-only">Manage menu links<span class="sr-only"> for {{ $group['label'] }}</span></span>
                </a>
            </li>
        </ul>
    @endcomponent
@endforeach
