<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $department->exists ? 'Edit' : 'Add' }} Department - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow p-5">
            <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $department->exists ? 'Edit Department' : 'Add Department' }}</h1>

            @if(session('success'))
                <p role="status" class="mb-4 rounded-md bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('success') }}</p>
            @endif

            @if($department->exists)
                <nav aria-label="Department editor" class="mb-5 flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold text-[#0056B3]">
                    <a href="#department-profile" class="underline underline-offset-4">Department details</a>
                    <a href="#department-updates" class="underline underline-offset-4">Posts and achievements</a>
                    @if($department->is_active)
                        <a href="{{ route('department', $department) }}" class="underline underline-offset-4">View public department page</a>
                    @endif
                </nav>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $profileValue = fn (string $field, mixed $default): mixed => old('form_key', 'department-profile') === 'department-profile' ? old($field, $default) : $default;
            @endphp

            <form id="department-profile" method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="form_key" value="department-profile">
                @if($department->exists) @method('PUT') @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department Name</label>
                    <input type="text" name="name" value="{{ $profileValue('name', $department->name) }}" required placeholder="e.g. Information System" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tagline</label>
                    <input type="text" name="tagline" value="{{ $profileValue('tagline', $department->tagline) }}" placeholder="e.g. Shaping the Future of Technology" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ $profileValue('description', $department->description) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Full department description.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Curriculum Highlights</label>
                    <textarea name="curriculum" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ $profileValue('curriculum', $department->curriculum) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Key courses and curriculum highlights.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Career Opportunities</label>
                    <textarea name="career_opportunities" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ $profileValue('career_opportunities', $department->career_opportunities) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Potential career paths for graduates.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department cover image</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    @if($department->image_url)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-1">Current image:</p>
                            <img src="{{ $department->image_url }}" alt="Department cover image" class="h-32 max-w-full rounded-lg object-contain">
                            <label class="mt-2 flex w-fit items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="remove_image" value="1" @checked($profileValue('remove_image', false))>
                                Remove current image
                            </label>
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $profileValue('sort_order', $department->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first.</p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ $profileValue('is_active', $department->exists ? $department->is_active : true) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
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
                <section id="department-updates" class="mt-8 scroll-mt-4 border-t border-slate-200 pt-6" aria-labelledby="editor-updates-title">
                    <h2 id="editor-updates-title" class="text-xl font-bold text-[#002a52]">Department updates</h2>

                    @foreach([
                        ['label' => 'Announcements', 'kind' => 'announcement', 'routes' => 'posters', 'posts' => $department->posters],
                        ['label' => 'Achievements', 'kind' => 'achievement', 'routes' => 'achievements', 'posts' => $department->achievements],
                    ] as $group)
                        <div class="mt-6 space-y-3">
                            <h3 class="text-lg font-semibold text-slate-900">{{ $group['label'] }}</h3>
                            @php($formKey = 'new-'.$group['kind'])
                            <details id="{{ $formKey }}" @if(old('form_key') === $formKey) open @endif class="rounded-lg border border-blue-200 bg-blue-50/30">
                                <summary class="cursor-pointer px-4 py-3 font-semibold text-[#0056B3] focus-visible:ring-2 focus-visible:ring-blue-600">Add {{ $group['kind'] }}</summary>
                                <form method="POST" action="{{ route('admin.departments.'.$group['routes'].'.store', $department) }}" enctype="multipart/form-data" class="space-y-4 border-t border-blue-100 p-4">
                                    @csrf
                                    @include('admin.departments.post-fields', ['post' => null, 'formKey' => $formKey])
                                    <button type="submit" class="rounded-md bg-[#0056B3] px-4 py-2 font-semibold text-white hover:bg-[#002a52] focus-visible:ring-2 focus-visible:ring-blue-600">Save {{ $group['kind'] }}</button>
                                </form>
                            </details>

                            @forelse($group['posts'] as $post)
                                @php($formKey = $group['kind'].'-'.$post->getKey())
                                <details id="{{ $formKey }}" @if(old('form_key') === $formKey) open @endif class="rounded-lg border border-slate-200">
                                    <summary class="cursor-pointer break-words px-4 py-3 font-semibold text-[#002a52] focus-visible:ring-2 focus-visible:ring-blue-600">
                                        {{ $post->title }}
                                        <span class="ml-1 text-xs font-medium {{ $post->is_active ? 'text-green-700' : 'text-slate-600' }}">{{ $post->is_active ? 'Published' : 'Hidden' }}</span>
                                    </summary>
                                    <div class="space-y-4 border-t border-slate-200 p-4">
                                        @if($post->image_url)
                                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="max-h-40 max-w-full rounded-md object-contain">
                                        @endif
                                        <form method="POST" action="{{ route('admin.departments.'.$group['routes'].'.update', [$department, $post]) }}" enctype="multipart/form-data" class="space-y-4">
                                            @csrf
                                            @method('PUT')
                                            @include('admin.departments.post-fields', ['post' => $post, 'formKey' => $formKey])
                                            <button type="submit" class="rounded-md bg-[#0056B3] px-4 py-2 font-semibold text-white hover:bg-[#002a52] focus-visible:ring-2 focus-visible:ring-blue-600">Save changes</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.departments.'.$group['routes'].'.destroy', [$department, $post]) }}" data-confirm="Delete this department update?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded text-sm font-semibold text-red-700 underline underline-offset-4 focus-visible:ring-2 focus-visible:ring-red-600">Delete {{ $group['kind'] }}</button>
                                        </form>
                                    </div>
                                </details>
                            @empty
                                <p class="text-sm text-slate-600">No {{ strtolower($group['label']) }} yet.</p>
                            @endforelse
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
</div>
</div>
</body>
</html>
