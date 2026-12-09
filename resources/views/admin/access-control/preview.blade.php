<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP API Preview - Bago City College</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-[#0056b3] mb-4">Technopal API Preview</h1>
    @if($result['success'] ?? false)
        <p class="text-green-700 font-semibold mb-2">HTTP {{ $result['status'] }} — {{ count($result['users']) }} users parsed</p>
        <div class="bg-white rounded-lg shadow p-4 overflow-x-auto mb-4">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">API ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
                <tbody>
                @foreach($result['users'] as $u)
                    <tr class="border-b"><td class="py-2 font-mono">{{ $u['api_id'] }}</td><td>{{ $u['name'] }}</td><td>{{ $u['email'] }}</td><td>{{ $u['role'] }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-4 mb-4">
            <p class="font-semibold">Request failed{{ isset($result['status']) ? ' (HTTP '.$result['status'].')' : '' }}</p>
            <pre class="text-xs mt-2 whitespace-pre-wrap break-all">{{ $result['error'] ?? 'No response' }}</pre>
        </div>
    @endif
    <pre class="bg-gray-900 text-green-300 text-xs rounded-lg p-4 overflow-x-auto max-h-96">{{ json_encode($result['raw'] ?? $result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
    <a href="{{ route('admin.access-control.index') }}" class="inline-block mt-4 text-[#0056b3] font-bold">&larr; Back to Access Control</a>
</div>
</body>
</html>
