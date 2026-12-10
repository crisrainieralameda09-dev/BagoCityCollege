@php
    $hasOldInput = old('form_key') === $formKey;
    $fieldValue = fn (string $field, mixed $default = null): mixed => $hasOldInput ? old($field, $default) : $default;
@endphp

<input type="hidden" name="form_key" value="{{ $formKey }}">

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="{{ $formKey }}-title" class="mb-1 block text-sm font-semibold text-slate-800">Title</label>
        <input id="{{ $formKey }}-title" name="title" value="{{ $fieldValue('title', $post?->title) }}" required maxlength="255" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
    </div>
    <div class="sm:col-span-2">
        <label for="{{ $formKey }}-description" class="mb-1 block text-sm font-semibold text-slate-800">Details</label>
        <textarea id="{{ $formKey }}-description" name="description" rows="4" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-600 focus:ring-1 focus:ring-blue-600">{{ $fieldValue('description', $post?->description) }}</textarea>
    </div>
    <div>
        <label for="{{ $formKey }}-date" class="mb-1 block text-sm font-semibold text-slate-800">Display date</label>
        <input id="{{ $formKey }}-date" type="date" name="date" value="{{ $fieldValue('date', $post?->date?->toDateString()) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
    </div>
    <div>
        <label for="{{ $formKey }}-sort" class="mb-1 block text-sm font-semibold text-slate-800">Order on the same date</label>
        <input id="{{ $formKey }}-sort" type="number" name="sort_order" min="0" value="{{ $fieldValue('sort_order', $post?->sort_order ?? 0) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
    </div>
    <div class="sm:col-span-2">
        <label for="{{ $formKey }}-image" class="mb-1 block text-sm font-semibold text-slate-800">{{ $post?->image_url ? 'Replace image' : 'Image (optional)' }}</label>
        <input id="{{ $formKey }}-image" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:font-semibold file:text-[#002a52]">
        @if($post?->image_url)
            <label class="mt-3 flex w-fit items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remove_image" value="1" @checked($fieldValue('remove_image', false))>
                Remove current image
            </label>
        @endif
    </div>
    <label class="flex w-fit items-center gap-2 text-sm font-semibold text-slate-800 sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked($fieldValue('is_active', $post?->is_active ?? true))>
        Show on the department page
    </label>
</div>
