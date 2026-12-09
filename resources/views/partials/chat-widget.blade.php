<!-- BCC Chatbot Widget -->
<div id="bcc-chat" class="fixed bottom-4 left-4 right-4 md:left-auto md:bottom-5 md:right-5 z-20 font-sans">
    <!-- Chat panel -->
    <div id="bcc-chat-panel" class="hidden absolute bottom-16 left-0 right-0 md:left-auto md:bottom-24 md:right-0 md:w-[92vw] md:max-w-sm bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col">
        <!-- Header -->
        <div class="bg-[#002a52] px-4 py-3.5 flex items-center gap-3 flex-shrink-0">
            <span class="w-10 h-10 rounded-full bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0">
                <i class="fas fa-robot text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="text-white font-bold text-sm leading-tight">BCC Infobot</p>
                <p class="text-blue-200 text-[11px] flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block"></span>Campus AI Technology</p>
            </div>
            <button id="bcc-chat-close" class="ml-auto text-white/70 hover:text-white transition-colors" aria-label="Close chat">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Messages -->
        <div id="bcc-chat-messages" class="flex-1 overflow-y-auto px-3 py-3 space-y-3 bg-gray-50"></div>

        <!-- Suggestions -->
        <div id="bcc-chat-suggestions" class="px-3 pb-2 flex flex-wrap gap-1.5 hidden"></div>

        <!-- Input -->
        <form id="bcc-chat-form" class="px-3 pb-3 pt-1 flex gap-2 flex-shrink-0 border-t border-gray-100 bg-white">
            <input type="text" id="bcc-chat-input" autocomplete="off" placeholder="Ask about admissions, fees, programs..."
                class="min-w-0 flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm text-[#002a52] focus:outline-none focus:border-[#002a52] focus:ring-1 focus:ring-[#002a52]">
            <button type="submit" class="w-9 h-9 rounded-full bg-[#002a52] hover:bg-[#002a52] text-white flex items-center justify-center transition flex-shrink-0" aria-label="Send">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </form>
    </div>

    <!-- Toggle button -->
    <style>
        @keyframes bccChatPulse {
            0% { transform: scale(1); opacity: 0.65; }
            70%, 100% { transform: scale(1.65); opacity: 0; }
        }
        .bcc-chat-pulse-ring {
            animation: bccChatPulse 2.2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
    </style>
    <div class="relative flex md:inline-flex">
        <!-- Desktop callout bubble -->
        <div id="bcc-chat-callout" class="hidden md:block opacity-0 scale-95 pointer-events-none absolute right-[72px] bottom-7 w-48 bg-[#0056B3] text-white rounded-2xl px-5 py-4 shadow-[0_14px_34px_rgba(0,42,82,0.45)] cursor-pointer select-none transition-all duration-300 hover:-translate-y-0.5">
            <p class="text-2xl font-extrabold leading-[1.1] tracking-tight">Got an<br>Inquiry?</p>
            <p class="text-xs font-bold underline underline-offset-2 mt-1.5 text-white/95">click the chatbot icon</p>
            <span class="absolute -right-1.5 bottom-5 w-3.5 h-3.5 bg-[#0056B3] rotate-45"></span>
        </div>

        <span class="bcc-chat-pulse-ring absolute inset-0 rounded-full bg-[#60a5fa] pointer-events-none"></span>
        <button id="bcc-chat-toggle" class="w-full h-12 md:w-14 md:h-14 rounded-full bg-[#0056B3] text-[#F5B800] shadow-[0_12px_28px_rgba(0,42,82,0.5)] flex items-center justify-center transition-transform hover:scale-105 relative" aria-label="Open chat">
            <span id="bcc-chat-icon-open" class="inline-flex items-center gap-2.5 relative z-10">
                <i class="fas fa-comment text-lg md:hidden text-white"></i>
                <i class="fas fa-comments hidden md:inline text-2xl text-[#F5B800]"></i>
                <span class="md:hidden text-white font-bold text-base tracking-wide">Got an Inquiry?</span>
            </span>
            <i class="fas fa-times text-xl md:text-2xl hidden relative z-10" id="bcc-chat-icon-close"></i>
        </button>
    </div>
</div>

<script>
(function () {
    var toggle = document.getElementById('bcc-chat-toggle');
    var callout = document.getElementById('bcc-chat-callout');
    var panel = document.getElementById('bcc-chat-panel');
    var closeBtn = document.getElementById('bcc-chat-close');
    var form = document.getElementById('bcc-chat-form');
    var input = document.getElementById('bcc-chat-input');
    var messages = document.getElementById('bcc-chat-messages');
    var suggestionsBox = document.getElementById('bcc-chat-suggestions');
    var iconOpen = document.getElementById('bcc-chat-icon-open');
    var iconClose = document.getElementById('bcc-chat-icon-close');
    var greeted = false;
    var suggestionsDone = false;

    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

    function scrollDown() { messages.scrollTop = messages.scrollHeight; }

    function addMsg(text, isBot, link) {
        var div = document.createElement('div');
        div.className = 'flex ' + (isBot ? 'justify-start' : 'justify-end');
        var bubble = document.createElement('div');
        bubble.className = isBot
            ? 'max-w-[85%] bg-white border border-gray-100 text-[#002a52] text-sm rounded-2xl rounded-tl-sm px-3.5 py-2.5 shadow-sm leading-relaxed'
            : 'max-w-[85%] bg-[#002a52] text-white text-sm rounded-2xl rounded-tr-sm px-3.5 py-2.5 shadow-sm leading-relaxed';
        bubble.innerHTML = esc(text).replace(/\n/g, '<br>');
        if (link && link.url) {
            var a = document.createElement('a');
            var safeUrl = (link.url.charAt(0) === '/' || link.url.indexOf('https://') === 0) ? link.url : '#';
            a.href = safeUrl;
            a.className = 'mt-2 inline-flex items-center gap-1.5 bg-[#F5B800] hover:bg-[#ffd21f] text-[#002a52] text-xs font-bold px-3 py-1.5 rounded-full transition';
            a.innerHTML = '<i class="fas fa-arrow-right text-[10px]"></i> ' + esc(link.label || 'Open page');
            bubble.appendChild(document.createElement('br'));
            bubble.appendChild(a);
        }
        div.appendChild(bubble);
        messages.appendChild(div);
        scrollDown();
    }

    function renderSuggestions(list) {
        if (suggestionsDone) { suggestionsBox.classList.add('hidden'); return; }
        suggestionsBox.innerHTML = '';
        if (!list || !list.length) { suggestionsBox.classList.add('hidden'); return; }
        suggestionsBox.classList.remove('hidden');
        list.forEach(function (q) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'text-[11px] bg-[#002a52]/10 hover:bg-[#002a52] hover:text-white text-[#002a52] font-semibold px-2.5 py-1 rounded-full transition truncate max-w-full';
            b.textContent = q.length > 42 ? q.slice(0, 42) + '…' : q;
            b.onclick = function () { input.value = q; send(); };
            suggestionsBox.appendChild(b);
        });
    }

    function greet() {
        if (greeted) return;
        greeted = true;
        addMsg('Hi! I\'m BCC Infobot, your BCC assistant. Ask me about admissions, scholarships, payments, programs, or any college service — I can also take you to the right page.', true);
        fetch(@json(route('chat')), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { renderSuggestions(d.suggestions); })
            .catch(function () {});
    }

    function send() {
        var q = input.value.trim();
        if (!q) return;
        addMsg(q, false);
        input.value = '';
        suggestionsDone = true;
        suggestionsBox.classList.add('hidden');
        var typing = document.createElement('div');
        typing.className = 'flex justify-start';
        typing.innerHTML = '<div class="bg-white border border-gray-100 rounded-2xl rounded-tl-sm px-3.5 py-2.5 shadow-sm"><span class="inline-flex gap-1"><span class="w-1.5 h-1.5 rounded-full bg-[#002a52] animate-bounce"></span><span class="w-1.5 h-1.5 rounded-full bg-[#002a52] animate-bounce" style="animation-delay:.15s"></span><span class="w-1.5 h-1.5 rounded-full bg-[#002a52] animate-bounce" style="animation-delay:.3s"></span></span></div>';
        messages.appendChild(typing);
        scrollDown();
        fetch(@json(route('chat')) + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                typing.remove();
                addMsg(d.answer || 'Sorry, I couldn\'t find an answer to that.', true, d.link);
            })
            .catch(function () {
                typing.remove();
                addMsg('Sorry, something went wrong. Please try again.', true);
            });
    }

    function showCallout() {
        if (!callout || !panel.classList.contains('hidden')) return;
        callout.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
        callout.classList.add('opacity-100', 'scale-100');
    }
    function hideCallout() {
        if (!callout) return;
        callout.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        callout.classList.remove('opacity-100', 'scale-100');
    }

    var calloutHideTimer = null;
    function scheduleCalloutCycle() {
        showCallout();
        clearTimeout(calloutHideTimer);
        calloutHideTimer = setTimeout(hideCallout, 8000);
    }

    setTimeout(function () {
        scheduleCalloutCycle();
        setInterval(scheduleCalloutCycle, 20000);
    }, 3000);

    function openChat() {
        panel.classList.remove('hidden');
        iconOpen.classList.add('hidden');
        iconClose.classList.remove('hidden');
        hideCallout();
        greet();
        setTimeout(function () { input.focus(); }, 100);
    }
    function closeChat() {
        panel.classList.add('hidden');
        iconOpen.classList.remove('hidden');
        iconClose.classList.add('hidden');
    }

    toggle.addEventListener('click', function () {
        panel.classList.contains('hidden') ? openChat() : closeChat();
    });
    if (callout) callout.addEventListener('click', openChat);
    closeBtn.addEventListener('click', closeChat);
    form.addEventListener('submit', function (e) { e.preventDefault(); send(); });
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); send(); } });
})();
</script>
