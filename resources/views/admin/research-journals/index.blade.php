<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BCC Research Journal - Bago City College</title>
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
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">BCC Research Journal</h1>
                <p class="text-sm text-gray-500 mt-1">Upload journal issues and research articles (Word / PDF) shown on the public Research page.</p>
            </div>
            <a href="{{ route('admin.research-journals.create') }}" class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-4 py-2 rounded-full text-sm font-bold transition"><i class="fas fa-plus"></i> Add Journal</a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-[#002a52] text-white text-left">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Vol / Issue</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">File</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($journals as $journal)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $journal->title }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $journal->volume ?: '—' }}{{ $journal->issue ? ' / '.$journal->issue : '' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $journal->published_date?->format('M j, Y') ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ $journal->file_url }}" target="_blank" class="text-[#0056B3] font-semibold hover:underline"><i class="fas fa-file-word mr-1"></i>{{ $journal->download_name }}</a>
                        </td>
                        <td class="px-4 py-3">
                            @if($journal->is_active)
                                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">Active</span>
                            @else
                                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-full">Hidden</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.research-journals.edit', $journal) }}" class="text-[#0056B3] hover:underline text-xs font-bold mr-3"><i class="fas fa-edit"></i> Edit</a>
                            <form method="POST" action="{{ route('admin.research-journals.destroy', $journal) }}" class="inline" onsubmit="return confirm('Delete this journal and its file?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-xs font-bold"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">No journals yet. Click "Add Journal" to upload the first one.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</body>
</html>
