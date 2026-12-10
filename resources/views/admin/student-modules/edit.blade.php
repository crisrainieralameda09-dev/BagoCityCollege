<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit {{ $label }} - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*.bcc-no-focus, *:focus, *:focus-visible { outline: none !important; } * { -webkit-tap-highlight-color: transparent; }</style>
<style>
    html { overscroll-behavior: none; overscroll-behavior-y: none; }
    html, body { overflow-x: hidden; -webkit-overflow-scrolling: touch; }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100" x-data="moduleForm()">
<div class="flex h-screen">
@include('admin.partials.sidebar')
<div class="flex-1 min-w-0 overflow-y-auto">

    @include('partials.dashboard-topbar')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0056b3]">Edit: {{ $label }}</h1>
                <p class="text-sm text-gray-500 mt-1">Changes here update the public <strong>{{ $label }}</strong> page immediately.</p>
            </div>
            <a href="{{ route('admin.navigation.index') }}" class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full text-sm font-bold transition">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Navigation
            </a>
        </div>

        <form method="POST" action="{{ route('admin.student-modules.update', $key) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-lg shadow p-6 space-y-5">
                @foreach($fields as $field)
                    @php $value = $payload[$field['name']] ?? null; @endphp

                    @if($field['type'] === 'repeater')
                        <div x-data="{ items: {{ \Illuminate\Support\Js::from($value ?? []) }} }" class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <label class="text-sm font-bold text-gray-700">{{ $field['label'] }}</label>
                                <button type="button" @click="items.push({{ \Illuminate\Support\Js::from(collect($field['fields'])->map(fn($f) => [$f['name'] => ''])->all()) }})" class="text-xs font-bold text-[#0056b3] hover:text-[#003B73]">
                                    <i class="fas fa-plus"></i> Add {{ $field['item_label'] ?? 'Item' }}
                                </button>
                            </div>
                            <template x-for="(item, index) in items" :key="index">
                                <div class="border border-gray-200 rounded-md p-3 mb-3 bg-gray-50">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold text-gray-500 uppercase" x-text="'{{ $field['item_label'] ?? 'Item' }} ' + (index + 1)"></span>
                                        <button type="button" @click="items.splice(index, 1)" class="text-red-500 hover:text-red-700 text-xs font-bold"><i class="fas fa-trash"></i></button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach($field['fields'] as $sub)
                                            <div class="{{ $sub['type'] === 'textarea' ? 'md:col-span-2' : '' }}">
                                                <label class="block text-xs font-semibold text-gray-600 mb-1">{{ $sub['label'] }}</label>
                                                @if($sub['type'] === 'textarea')
                                                    <textarea :name="'payload[{{ $field['name'] }}][' + index + '][{{ $sub['name'] }}]'" x-model="item.{{ $sub['name'] }}" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm"></textarea>
                                                @else
                                                    <input type="text" :name="'payload[{{ $field['name'] }}][' + index + '][{{ $sub['name'] }}]'" x-model="item.{{ $sub['name'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </template>
                            <p x-show="items.length === 0" class="text-xs text-gray-400 italic">No items yet — click "Add" to create one.</p>
                        </div>

                    @elseif($field['type'] === 'lines')
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ $field['label'] }}</label>
                            <textarea name="payload[{{ $field['name'] }}]" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>
                        </div>

                    @else
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ $field['label'] }}</label>
                            @if($field['type'] === 'textarea')
                                <textarea name="payload[{{ $field['name'] }}]" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">{{ $value }}</textarea>
                            @else
                                <input type="text" name="payload[{{ $field['name'] }}]" value="{{ $value }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="bg-white rounded-lg shadow p-5 flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ ($module?->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4">
                    Module page is active
                </label>
                <button type="submit" class="bg-[#F5B800] hover:bg-[#ffd21f] text-[#003B73] px-6 py-2.5 rounded-full text-sm font-bold transition">
                    <i class="fas fa-save mr-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
</div>
<script>
function moduleForm() { return {}; }
</script>
</body>
</html>
