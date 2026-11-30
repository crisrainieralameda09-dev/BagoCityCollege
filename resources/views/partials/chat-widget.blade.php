<!-- BCC Chatbot Widget -->
<div id="bcc-chat" class="fixed bottom-5 right-5 z-[9999] font-sans">
    <!-- Chat panel -->
    <div id="bcc-chat-panel" class="hidden absolute bottom-24 right-0 w-[92vw] max-w-sm bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col" style="height: 480px; max-height: 70vh;">
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#001f42] via-[#002a52] to-[#0056B3] px-4 py-3.5 flex items-center gap-3 flex-shrink-0">
            <span class="w-10 h-10 rounded-full bg-[#F5B800] text-[#002a52] flex items-center justify-center flex-shrink-0">
                <i class="fas fa-robot text-lg"></i>
            </span>
            <div class="min-w-0">
                <p class="text-white font-bold text-sm leading-tight">TOTO</p>
                <p class="text-blue-200 text-[11px] flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block"></span>BCC Assistant — Online</p>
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
                class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm text-[#002a52] focus:outline-none focus:border-[#0056B3] focus:ring-1 focus:ring-[#0056B3]">
            <button type="submit" class="w-9 h-9 rounded-full bg-[#0056B3] hover:bg-[#002a52] text-white flex items-center justify-center transition flex-shrink-0" aria-label="Send">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </form>
    </div>

    <!-- Toggle button -->
    <button id="bcc-chat-toggle" class="w-[72px] h-[72px] rounded-full bg-gradient-to-br from-[#001f42] to-[#0056B3] text-[#F5B800] shadow-2xl shadow-blue-900/40 flex items-center justify-center transition-transform hover:scale-105 relative" aria-label="Open chat">
        <i class="fas fa-comments text-3xl" id="bcc-chat-icon-open"></i>
        <i class="fas fa-times text-3xl hidden" id="bcc-chat-icon-close"></i>
    </button>
</div>

<script>
(function () {
    var toggle = document.getElementById('bcc-chat-toggle');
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
            : 'max-w-[85%] bg-[#0056B3] text-white text-sm rounded-2xl rounded-tr-sm px-3.5 py-2.5 shadow-sm leading-relaxed';
        bubble.innerHTML = esc(text).replace(/\n/g, '<br>');
        if (link && link.url) {
            var a = document.createElement('a');
            a.href = link.url;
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
            b.className = 'text-[11px] bg-[#0056B3]/10 hover:bg-[#0056B3] hover:text-white text-[#0056B3] font-semibold px-2.5 py-1 rounded-full transition truncate max-w-full';
            b.textContent = q.length > 42 ? q.slice(0, 42) + '…' : q;
            b.onclick = function () { input.value = q; send(); };
            suggestionsBox.appendChild(b);
        });
    }

    function greet() {
        if (greeted) return;
        greeted = true;
        addMsg('Hi! I\'m TOTO, your BCC assistant. Ask me about admissions, scholarships, payments, programs, or any college service — I can also take you to the right page.', true);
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
        typing.innerHTML = '<div class="bg-white border border-gray-100 rounded-2xl rounded-tl-sm px-3.5 py-2.5 shadow-sm"><span class="inline-flex gap-1"><span class="w-1.5 h-1.5 rounded-full bg-[#0056B3] animate-bounce"></span><span class="w-1.5 h-1.5 rounded-full bg-[#0056B3] animate-bounce" style="animation-delay:.15s"></span><span class="w-1.5 h-1.5 rounded-full bg-[#0056B3] animate-bounce" style="animation-delay:.3s"></span></span></div>';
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

    function openChat() {
        panel.classList.remove('hidden');
        iconOpen.classList.add('hidden');
        iconClose.classList.remove('hidden');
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
    closeBtn.addEventListener('click', closeChat);
    form.addEventListener('submit', function (e) { e.preventDefault(); send(); });
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); send(); } });
})();
</script>
