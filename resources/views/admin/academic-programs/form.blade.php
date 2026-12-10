<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $program->exists ? 'Edit' : 'Add' }} Program - Bago City College</title>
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
            <h1 class="text-2xl font-bold text-[#0056b3] mb-6">{{ $program->exists ? 'Edit Program' : 'Add Program' }}</h1>

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $program->exists ? route('admin.academic-programs.update', $program) : route('admin.academic-programs.store') }}" enctype="multipart/form-data">
                @csrf
                @if($program->exists) @method('PUT') @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Program Name</label>
                    <input type="text" name="name" value="{{ old('name', $program->name) }}" required placeholder="e.g. Bachelor of Science in Information Systems" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Degree Level</label>
                    <input type="text" name="degree_level" value="{{ old('degree_level', $program->degree_level) }}" placeholder="e.g. Bachelor, Master, Doctorate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Duration (Years)</label>
                    <input type="number" name="duration_years" value="{{ old('duration_years', $program->duration_years) }}" min="1" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Program Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    @if($program->image_url)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500 mb-1">Current image:</p>
                            <img src="{{ $program->image_url }}" alt="Program image" class="h-32 rounded-lg object-cover">
                        </div>
                    @endif
                </div>

                <!-- Gallery Images -->
                @if($program->exists)
                <div class="mb-6 border-t pt-6">
                    <h3 class="text-lg font-bold text-[#0056b3] mb-4">Gallery Images</h3>
                    <p class="text-sm text-gray-600 mb-4">Upload multiple images to create a slider on the program page.</p>

                    <!-- Existing Galleries -->
                    @if($program->galleries->count() > 0)
                    <div class="space-y-4 mb-6">
                        <h4 class="font-semibold text-gray-700">Current Gallery Images</h4>
                        @foreach($program->galleries as $gallery)
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg border">
                            <div class="flex-shrink-0">
                                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption }}" class="h-24 w-24 object-cover rounded-lg">
                            </div>
                            <div class="flex-1">
                                <div class="mb-2">
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">Caption</label>
                                    <input type="text" name="gallery_captions_update[{{ $gallery->id }}]" value="{{ $gallery->caption }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                                </div>
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="delete_galleries[]" value="{{ $gallery->id }}" class="form-checkbox h-4 w-4 text-red-600 rounded">
                                        <span class="ml-2 text-sm text-red-600">Delete</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <!-- New Gallery Upload -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Upload New Gallery Images</label>
                        <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                        <p class="text-xs text-gray-500 mt-1">You can select multiple images. Captions will be added in order.</p>

                        <!-- Caption inputs will be generated dynamically -->
                        <div id="gallery-captions" class="mt-4 space-y-2"></div>
                    </div>
                </div>
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('description', $program->description) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">What the program is about.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Benefits</label>
                    <textarea name="benefits" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('benefits', $program->benefits) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">What students gain from this program.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Career Opportunities</label>
                    <textarea name="career_opportunities" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">{{ old('career_opportunities', $program->career_opportunities) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Potential career paths for graduates.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $program->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3]">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first.</p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $program->exists ? $program->is_active : true) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-[#0056b3] rounded">
                        <span class="ml-2 text-gray-700">Active (show on website)</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-[#0056b3] hover:bg-[#004494] text-white font-bold py-3 px-4 rounded-md transition">
                        <i class="fas fa-save mr-2"></i> {{ $program->exists ? 'Update Program' : 'Add Program' }}
                    </button>
                    <a href="{{ route('admin.academic-programs.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-md transition">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const galleryInput = document.querySelector('input[name="gallery_images[]"]');
    const captionsContainer = document.getElementById('gallery-captions');

    if (galleryInput && captionsContainer) {
        galleryInput.addEventListener('change', function(e) {
            captionsContainer.innerHTML = '';
            const files = Array.from(e.target.files);

            files.forEach((file, index) => {
                const captionDiv = document.createElement('div');
                captionDiv.className = 'flex items-center gap-3';
                captionDiv.innerHTML = `
                    <span class="text-sm text-gray-600 w-32 truncate">${file.name}</span>
                    <input type="text" name="gallery_captions[${index}]" placeholder="Caption for image ${index + 1}" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-[#0056b3] text-sm">
                `;
                captionsContainer.appendChild(captionDiv);
            });
        });
    }
});
</script>
</body>
</html>
