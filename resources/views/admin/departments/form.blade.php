<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $department->exists ? 'Edit' : 'Add' }} Department - Bago City College</title>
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
        <div class="bg-white rounded-lg shadow p-5">
            <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $department->exists ? 'Edit Department' : 'Add Department' }}</h1>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" enctype="multipart/form-data">
                @csrf
                @if($department->exists) @method('PUT') @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department Name</label>
                    <input type="text" name="name" value="{{ old('name', $department->name) }}" required placeholder="e.g. Information System" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $department->tagline) }}" placeholder="e.g. Shaping the Future of Technology" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('description', $department->description) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Full department description.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Curriculum Highlights</label>
                    <textarea name="curriculum" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('curriculum', $department->curriculum) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Key courses and curriculum highlights.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Career Opportunities</label>
                    <textarea name="career_opportunities" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('career_opportunities', $department->career_opportunities) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Potential career paths for graduates.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    @if($department->image_url)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-1">Current image:</p>
                            <img src="{{ $department->image_url }}" alt="Department image" class="h-32 rounded-lg object-cover">
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $department->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first.</p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $department->exists ? $department->is_active : true) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                        <i class="fas fa-save mr-2"></i> {{ $department->exists ? 'Update Department' : 'Add Department' }}
                    </button>
                    <a href="{{ route('admin.departments.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-md transition">Cancel</a>
                </div>
            </form>

            @if($department->exists)
            <!-- Posters Management -->
            <div class="mt-6 border-t pt-6">
                <h3 class="text-lg font-bold text-[#0056b3] mb-4">Department Posters</h3>
                <p class="text-sm text-gray-600 mb-4">Upload posters and announcements for this department.</p>

                <!-- Existing Posters -->
                @if($department->posters->count() > 0)
                <div class="space-y-4 mb-6">
                    <h4 class="font-semibold text-gray-700">Current Posters</h4>
                    @foreach($department->posters as $poster)
                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border">
                        <div class="flex-shrink-0">
                            <img src="{{ $poster->image_url }}" alt="{{ $poster->title }}" class="h-24 w-24 object-cover rounded-lg">
                        </div>
                        <div class="flex-1">
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
                                <input type="text" value="{{ $poster->title }}" disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm">
                            </div>
                            @if($poster->description)
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                                <textarea disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm" rows="2">{{ $poster->description }}</textarea>
                            </div>
                            @endif
                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                @if($poster->date)
                                <span>Date: {{ $poster->date->format('M d, Y') }}</span>
                                @endif
                                <span>Order: {{ $poster->sort_order }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('admin.departments.edit', $department) }}#poster-{{ $poster->id }}" class="text-[#0056b3] hover:text-[#004494] text-sm font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.departments.posters.destroy', [$department, $poster]) }}" onsubmit="return confirm('Delete this poster?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold">Delete</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Add New Poster -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <h4 class="font-semibold text-gray-700 mb-3">Add New Poster</h4>
                    <form method="POST" action="{{ route('admin.departments.posters.store', $department) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
                                <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Date</label>
                                <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Image</label>
                            <input type="file" name="image" required accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm"></textarea>
                        </div>
                        <div class="flex items-center gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="0" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm w-24">
                            </div>
                            <div class="flex items-center mt-5">
                                <input type="checkbox" name="is_active" value="1" checked class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </div>
                        </div>
                        <button type="submit" class="bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-2 px-4 rounded-md transition text-sm">
                            <i class="fas fa-plus mr-2"></i> Add Poster
                        </button>
                    </form>
                </div>
            </div>

            <!-- Achievements Management -->
            <div class="mt-6 border-t pt-6">
                <h3 class="text-lg font-bold text-[#0056b3] mb-4">Department Achievements</h3>
                <p class="text-sm text-gray-600 mb-4">Add photos of achievements, awards, and highlights for this department.</p>

                <!-- Existing Achievements -->
                @if($department->achievements->count() > 0)
                <div class="space-y-4 mb-6">
                    <h4 class="font-semibold text-gray-700">Current Achievements</h4>
                    @foreach($department->achievements as $achievement)
                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border">
                        <div class="flex-shrink-0">
                            <img src="{{ $achievement->image_url }}" alt="{{ $achievement->title }}" class="h-24 w-24 object-cover rounded-lg">
                        </div>
                        <div class="flex-1">
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
                                <input type="text" value="{{ $achievement->title }}" disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm">
                            </div>
                            @if($achievement->description)
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                                <textarea disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-sm" rows="2">{{ $achievement->description }}</textarea>
                            </div>
                            @endif
                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                @if($achievement->date)
                                <span>Date: {{ $achievement->date->format('M d, Y') }}</span>
                                @endif
                                <span>Order: {{ $achievement->sort_order }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('admin.departments.edit', $department) }}#achievement-{{ $achievement->id }}" class="text-[#0056b3] hover:text-[#004494] text-sm font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.departments.achievements.destroy', [$department, $achievement]) }}" onsubmit="return confirm('Delete this achievement?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold">Delete</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Add New Achievement -->
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <h4 class="font-semibold text-gray-700 mb-3">Add New Achievement</h4>
                    <form method="POST" action="{{ route('admin.departments.achievements.store', $department) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
                                <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Date</label>
                                <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Image</label>
                            <input type="file" name="image" required accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm"></textarea>
                        </div>
                        <div class="flex items-center gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="0" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm w-24">
                            </div>
                            <div class="flex items-center mt-5">
                                <input type="checkbox" name="is_active" value="1" checked class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </div>
                        </div>
                        <button type="submit" class="bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-2 px-4 rounded-md transition text-sm">
                            <i class="fas fa-plus mr-2"></i> Add Achievement
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
</div>
</body>
</html>
