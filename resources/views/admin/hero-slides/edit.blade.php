<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Hero Slide - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
<style>
    html {
        overscroll-behavior: none;
        overscroll-behavior-y: none;
    }
    html, body {
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
    }
</style>
</head>
<body class="bg-gray-100">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            <form method="POST" action="{{ route('admin.hero-slides.update', $heroSlide) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                    <input type="text" name="title" value="{{ $heroSlide->title }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Subtitle</label>
                    <textarea name="subtitle" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">{{ $heroSlide->subtitle }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Current Image</label>
                    <div class="h-32 bg-cover bg-center rounded mb-2" style="background-image: url('{{ $heroSlide->image_url }}')"></div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">New Image (optional)</label>
                    <input type="file" name="image" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Button Text</label>
                    <input type="text" name="button_text" value="{{ $heroSlide->button_text }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Button Link</label>
                    <input type="text" name="button_link" value="{{ $heroSlide->button_link }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $heroSlide->sort_order }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Start Date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ $heroSlide->start_date?->format('Y-m-d') }}" min="{{ now('Asia/Manila')->toDateString() }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <p class="text-xs text-gray-500 mt-1">Leave empty for immediate start. Scheduled slides go live automatically at 8:00 AM on the start date.</p>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">End Date</label>
                        <input type="date" name="end_date" id="end_date" value="{{ $heroSlide->end_date?->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <p class="text-xs text-gray-500 mt-1">Leave empty for no expiration. Cannot be before the start date.</p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $heroSlide->is_active ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                    Update Slide
                </button>
            </form>
        </div>
    </div>
</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const start = document.getElementById('start_date');
        const end = document.getElementById('end_date');
        const today = '{{ now('Asia/Manila')->toDateString() }}';

        function syncEndMin() {
            end.min = start.value || today;
            if (end.value && end.value < end.min) {
                end.value = '';
            }
        }

        start.addEventListener('change', syncEndMin);
        syncEndMin();
    });
</script>
</body>
</html>
