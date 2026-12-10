<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $journal->exists ? 'Edit' : 'Add' }} Journal - Bago City College</title>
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
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $journal->exists ? 'Edit Journal' : 'Add Journal' }}</h1>

        <form method="POST" enctype="multipart/form-data" action="{{ $journal->exists ? route('admin.research-journals.update', $journal) : route('admin.research-journals.store') }}" class="bg-white rounded-lg shadow p-6 space-y-5">
            @csrf
            @if($journal->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $journal->title) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">{{ old('description', $journal->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Volume</label>
                    <input type="text" name="volume" value="{{ old('volume', $journal->volume) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm" placeholder="e.g. 1">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Issue</label>
                    <input type="text" name="issue" value="{{ old('issue', $journal->issue) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm" placeholder="e.g. 2">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Published Date</label>
                    <input type="date" name="published_date" value="{{ old('published_date', $journal->published_date?->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">File (Word .doc/.docx or PDF, max 20MB) {{ $journal->exists ? '' : '*' }}</label>
                <input type="file" name="file" {{ $journal->exists ? '' : 'required' }} accept=".doc,.docx,.pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
                @if($journal->exists)
                    <p class="text-xs text-gray-400 mt-1">Current: <a href="{{ $journal->file_url }}" target="_blank" class="text-[#0056B3] font-semibold">{{ $journal->download_name }}</a> — upload a new file only to replace it.</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Display File Name (optional)</label>
                    <input type="text" name="file_name" value="{{ old('file_name', $journal->file_name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm" placeholder="Defaults to uploaded filename">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $journal->sort_order ?? 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $journal->exists ? $journal->is_active : true) ? 'checked' : '' }} class="rounded border-gray-300">
                Active (visible on the public page)
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-[#0056B3] hover:bg-[#002a52] text-white px-6 py-2.5 rounded-full text-sm font-bold">{{ $journal->exists ? 'Update' : 'Save Journal' }}</button>
                <a href="{{ route('admin.research-journals.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-full text-sm font-bold">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div>
</body>
</html>
