<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Access Control - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">User Access Control</h1>
                <p class="text-sm text-gray-500 mt-1">Assign per-module access for website users and Technopal (TP) users. Users with no grants configured have full access.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.access-control.preview') }}" class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-full text-sm font-bold transition"><i class="fas fa-eye"></i> Preview API</a>
                <form method="POST" action="{{ route('admin.access-control.sync') }}">
                    @csrf
                    <button class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-4 py-2 rounded-full text-sm font-bold transition"><i class="fas fa-sync"></i> Sync TP Users</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow mb-6 p-5">
            <h2 class="text-lg font-bold text-[#0056b3] mb-3">Technopal Users <span class="text-sm font-normal text-gray-400">({{ $tpUsers->count() }})</span></h2>
            <form method="POST" action="{{ route('admin.access-control.tp-users.store') }}" class="flex flex-wrap items-end gap-3 mb-4 pb-4 border-b border-gray-100">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">User Code (e.g. P301)</label>
                    <input type="text" name="api_id" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40" placeholder="P301">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Name (optional)</label>
                    <input type="text" name="name" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full" placeholder="Full name">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Role</label>
                    <select name="role" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="">— None —</option>
                        <option value="Super Admin">Super Admin</option>
                        <option value="Admin">Admin</option>
                        <option value="Faculty">Faculty</option>
                        <option value="Student" selected>Student</option>
                    </select>
                </div>
                <button class="bg-[#0056b3] hover:bg-[#002a52] text-white px-4 py-2 rounded-full text-sm font-bold">Add TP User</button>
            </form>
            <div class="space-y-4">
                @forelse($tpUsers as $tp)
                    @php $g = $grants->get('t' . $tp->api_id, collect()); @endphp
                    <details class="border border-gray-200 rounded-lg">
                        <summary class="px-4 py-3 cursor-pointer flex items-center justify-between">
                            <span><span class="font-semibold text-gray-800">{{ $tp->name ?: $tp->api_id }}</span> <span class="text-xs text-gray-400 ml-2">ID: {{ $tp->api_id }}{{ $tp->role ? ' · '.$tp->role : '' }}</span></span>
                            <span class="text-xs text-gray-400">{{ $g->count() }} module(s) granted</span>
                        </summary>
                        <form method="POST" action="{{ route('admin.access-control.update') }}" class="px-4 pb-4">
                            @csrf
                            <input type="hidden" name="subject_type" value="tp">
                            <input type="hidden" name="subject_id" value="{{ $tp->api_id }}">
                            <div class="mt-3 flex items-center gap-3">
                                <label class="text-xs font-semibold text-gray-500">Access Role</label>
                                <select name="role" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                    <option value="">— None —</option>
                                    <option value="Super Admin" {{ $tp->role === 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                                    <option value="Admin" {{ $tp->role === 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="Faculty" {{ $tp->role === 'Faculty' ? 'selected' : '' }}>Faculty</option>
                                    <option value="Student" {{ $tp->role === 'Student' ? 'selected' : '' }}>Student</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 mt-3">
                                @foreach($modules as $key => $mod)
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input type="checkbox" name="modules[]" value="{{ $key }}" {{ $g->contains('module_key', $key) ? 'checked' : '' }} class="rounded border-gray-300">
                                        {{ $mod['label'] }}
                                    </label>
                                @endforeach
                            </div>
                            <button class="mt-3 bg-[#0056b3] hover:bg-[#002a52] text-white px-4 py-1.5 rounded-full text-xs font-bold">Save Access</button>
                        </form>
                    </details>
                @empty
                    <p class="text-sm text-gray-500">No TP users yet. Add user codes above (e.g. P301, P302) or configure the API URL in <code>.env</code> (TECHNOPAL_API_URL) then click <strong>Sync TP Users</strong>.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-5">
            <h2 class="text-lg font-bold text-[#0056b3] mb-3">Website Users <span class="text-sm font-normal text-gray-400">({{ $users->count() }})</span></h2>
            <div class="space-y-4">
                @foreach($users as $u)
                    @php
                        $g = $grants->get('u' . $u->id, collect());
                        $tpG = $u->tp_user_id ? ($grants->get('t' . $u->tp_user_id, collect())) : collect();
                        $all = $g->merge($tpG);
                    @endphp
                    <details class="border border-gray-200 rounded-lg">
                        <summary class="px-4 py-3 cursor-pointer flex items-center justify-between">
                            <span><span class="font-semibold text-gray-800">{{ $u->name }}</span> <span class="text-xs text-gray-400 ml-2">{{ $u->email }}{{ $u->tp_user_id ? ' · TP: '.$u->tp_user_id : '' }}</span></span>
                            <span class="text-xs text-gray-400">{{ $all->count() }} module(s) granted</span>
                        </summary>
                        <form method="POST" action="{{ route('admin.access-control.update') }}" class="px-4 pb-4">
                            @csrf
                            <input type="hidden" name="subject_type" value="user">
                            <input type="hidden" name="subject_id" value="{{ $u->id }}">
                            @php $uRole = $u->getRoleNames()->first(); @endphp
                            <div class="mt-3 flex items-center gap-3">
                                <label class="text-xs font-semibold text-gray-500">Access Role</label>
                                <select name="role" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                    <option value="">— None —</option>
                                    <option value="Super Admin" {{ $uRole === 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                                    <option value="Admin" {{ $uRole === 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="Faculty" {{ $uRole === 'Faculty' ? 'selected' : '' }}>Faculty</option>
                                    <option value="Student" {{ $uRole === 'Student' ? 'selected' : '' }}>Student</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 mt-3">
                                @foreach($modules as $key => $mod)
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input type="checkbox" name="modules[]" value="{{ $key }}" {{ $all->contains('module_key', $key) ? 'checked' : '' }} class="rounded border-gray-300">
                                        {{ $mod['label'] }}
                                    </label>
                                @endforeach
                            </div>
                            <button class="mt-3 bg-[#0056b3] hover:bg-[#002a52] text-white px-4 py-1.5 rounded-full text-xs font-bold">Save Access</button>
                        </form>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>
