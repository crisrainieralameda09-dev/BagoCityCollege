<!-- Dashboard Top Navbar -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <img src="/storage/bcc_logo.png" alt="BCC Logo" class="h-9 w-9 object-contain">
                <p class="text-sm font-bold text-gray-500">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#0056B3] text-[#F5B800] flex items-center justify-center font-extrabold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-800 leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-gray-400 font-semibold">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
