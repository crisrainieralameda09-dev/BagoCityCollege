<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Scholars - {{ $scholarship->name }} - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
<style>
    html { overscroll-behavior: none; overscroll-behavior-y: none; }
    html, body { overflow-x: hidden; -webkit-overflow-scrolling: touch; }
</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">Scholars / Grantees</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $scholarship->name }} — {{ $scholarship->grantees->count() }} scholar{{ $scholarship->grantees->count() === 1 ? '' : 's' }} listed</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full text-sm font-bold transition">
                    <i class="fas fa-edit"></i> Edit Program
                </a>
                <a href="{{ route('admin.scholarships.index') }}" class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full text-sm font-bold transition">
                    <i class="fas fa-arrow-left"></i> All Scholarships
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Add manually -->
            <div class="bg-white rounded-lg shadow p-5">
                <h2 class="text-lg font-bold text-[#0056b3] mb-4"><i class="fas fa-user-plus mr-2"></i>Add Scholar</h2>
                <form method="POST" action="{{ route('admin.scholarships.grantees.store', $scholarship) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-1">Full Name</label>
                        <input type="text" name="name" required placeholder="e.g. Juan Dela Cruz" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:border-[#0056b3]">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-1">Details <span class="font-normal text-gray-400">(optional)</span></label>
                        <textarea name="details" rows="3" placeholder="e.g. BSIT 3rd Year, SY 2025-2026" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:border-[#0056b3]"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-2.5 rounded-md text-sm transition">
                        <i class="fas fa-plus mr-1"></i> Add Scholar
                    </button>
                </form>
            </div>

            <!-- Import -->
            <div class="bg-white rounded-lg shadow p-5">
                <h2 class="text-lg font-bold text-[#0056b3] mb-2"><i class="fas fa-file-import mr-2"></i>Import from Excel / CSV</h2>
                <p class="text-xs text-gray-500 mb-4 leading-relaxed">
                    Upload a <strong>.csv</strong> file (in Excel: <em>File → Save As → CSV UTF-8</em>). The first row must be headers. A column named like <em>Name/Scholar/Student</em> becomes the scholar name; a column like <em>Details/Course/Year</em> becomes details; all other columns are shown as extra table columns automatically.
                </p>
                <form method="POST" action="{{ route('admin.scholarships.grantees.import', $scholarship) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="file" accept=".csv,.txt" required class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#0056b3]/10 file:text-[#0056b3] file:font-bold hover:file:bg-[#0056b3] hover:file:text-white transition">
                    <button type="submit" class="w-full bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] font-bold py-2.5 rounded-md text-sm transition">
                        <i class="fas fa-upload mr-1"></i> Import Scholars
                    </button>
                </form>
                <div class="mt-4 bg-[#FFF8E6] border border-[#F5B800]/40 rounded-lg p-3 text-xs text-gray-600 leading-relaxed">
                    <i class="fas fa-info-circle text-[#F5B800] mr-1"></i>
                    Example CSV: <code class="bg-gray-100 px-1 rounded">Name,Course,Year</code><br>
                    <code class="bg-gray-100 px-1 rounded">Juan Dela Cruz,BSIT,3rd Year</code>
                </div>
            </div>

            <!-- Info -->
            <div class="bg-white rounded-lg shadow p-5">
                <h2 class="text-lg font-bold text-[#0056b3] mb-4"><i class="fas fa-list mr-2"></i>Scholar List</h2>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>This table appears publicly on the <strong>Scholarship Programs</strong> page when a card is clicked.</li>
                    <li>Imported extra columns (e.g. Course, Year, Amount) show automatically — no setup needed.</li>
                    <li>Duplicate names are allowed; delete individual rows anytime.</li>
                </ul>
            </div>
        </div>

        <!-- Scholars table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-800">Scholars / Grantees <span class="text-gray-400 font-normal text-sm">({{ $scholarship->grantees->count() }})</span></h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#0056b3] text-white">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold w-12">#</th>
                            <th class="px-4 py-3 text-left font-semibold">Name</th>
                            <th class="px-4 py-3 text-left font-semibold">Details</th>
                            @foreach($columns as $col)
                                <th class="px-4 py-3 text-left font-semibold">{{ $col }}</th>
                            @endforeach
                            <th class="px-4 py-3 text-right font-semibold w-20">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($scholarship->grantees as $grantee)
                            <tr>
                                <td class="px-4 py-3 text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-bold text-gray-800">{{ $grantee->name }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $grantee->details }}</td>
                                @foreach($columns as $col)
                                    <td class="px-4 py-3 text-gray-600">{{ $grantee->data[$col] ?? '' }}</td>
                                @endforeach
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.scholarships.grantees.destroy', [$scholarship, $grantee]) }}" data-confirm="Remove {{ $grantee->name }}?" data-confirm-title="Confirm removal" data-confirm-action="Remove" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-full bg-red-50 hover:bg-red-600 text-red-500 hover:text-white inline-flex items-center justify-center transition" title="Delete">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 4 + count($columns) }}" class="px-4 py-10 text-center text-gray-500">
                                    No scholars yet. Add one manually or import a CSV file above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>
