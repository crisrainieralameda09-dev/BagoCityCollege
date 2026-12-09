<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mission &amp; Vision - Bago City College</title>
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
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-[#0056b3]">Mission &amp; Vision</h1>
            <p class="text-sm text-gray-500 mt-1">College-wide mission and vision statements for Bago City College.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.mission.update', $mission) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-8">
                <!-- Mission Statement Card -->
                <div class="bg-white rounded-lg shadow p-5 border-t-4" style="border-top-color: #0056B3">
                    <h2 class="text-lg font-bold mb-4" style="color: #0056B3">
                        <i class="fas fa-bullseye mr-2"></i>Mission Statement
                    </h2>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Mission Content</label>
                        <textarea name="mission_content" rows="8" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] font-mono text-sm">{{ old('mission_content', $missionContent['mission'] ?? '') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Enter the mission statement content. This will appear in the Mission Statement card on the public page.</p>
                    </div>
                </div>

                <!-- Vision Statement Card -->
                <div class="bg-white rounded-lg shadow p-5 border-t-4" style="border-top-color: #0056B3">
                    <h2 class="text-lg font-bold mb-4" style="color: #0056B3">
                        <i class="fas fa-eye mr-2"></i>Vision Statement
                    </h2>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Vision Content</label>
                        <textarea name="vision_content" rows="8" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] font-mono text-sm">{{ old('vision_content', $missionContent['vision'] ?? '') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Enter the vision statement content. This will appear in the Vision Statement card on the public page.</p>
                    </div>
                </div>

                <!-- Shared Settings -->
                <div class="bg-white rounded-lg shadow p-5 border-t-4" style="border-top-color: #F5B800">
                    <h2 class="text-lg font-bold mb-4" style="color: #0056B3">
                        <i class="fas fa-cog mr-2"></i>Settings
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Color Theme</label>
                            <select name="theme" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                                @foreach(\App\Models\MissionContent::THEMES as $key => $theme)
                                    <option value="{{ $key }}" {{ old('theme', $mission->theme ?? 'blue-white') === $key ? 'selected' : '' }}>{{ $theme['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Banner / Feature Image</label>
                        @if($mission->image_url)
                            <div class="h-40 bg-cover bg-center rounded mb-2 border border-gray-200" style="background-image: url('{{ $mission->image_url }}')"></div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <p class="text-xs text-gray-500 mt-1">Optional. JPG, PNG, WebP — max 10MB. Leave empty to keep the current image.</p>
                    </div>
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $mission->is_active) ? 'checked' : '' }} class="form-checkbox h-4 w-4 rounded" style="color: #0056B3">
                            <span class="ml-2 text-gray-700">Active (show on website)</span>
                        </label>
                    </div>
                    <button type="submit" class="px-6 py-2.5 text-white font-bold rounded-md transition" style="background: #0056B3">
                        <i class="fas fa-save mr-2"></i> Save Mission &amp; Vision
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</body>
</html>
