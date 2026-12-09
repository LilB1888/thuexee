{{-- Floating Chatbot Widget (Cố định chuẩn góc dưới bên phải màn hình) --}}
<div id="ai-chat-widget-root" style="position: fixed !important; bottom: 24px !important; right: 24px !important; z-index: 99999 !important;">

    {{-- Chat Popup Window (Mở lên ngay phía trên nút bấm ở góc dưới bên phải) --}}
    <div id="chat-widget-window" 
         style="position: fixed !important; bottom: 95px !important; right: 24px !important; z-index: 99999 !important; display: none;"
         class="flex flex-col w-[92vw] sm:w-[420px] h-[580px] max-h-[80vh] bg-white rounded-3xl shadow-2xl border border-slate-200/90 overflow-hidden transition-all duration-200 origin-bottom-right">
        
        {{-- Header của Widget --}}
        <div class="px-5 py-4 bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 text-white flex items-center justify-between border-b border-white/10 flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-md shadow-blue-500/30">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                        </svg>
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 ring-2 ring-slate-900"></span>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h4 class="text-sm font-bold text-white leading-tight">Trợ Lý AI Thuê Xe</h4>
                        <span class="bg-blue-500/30 text-blue-300 text-[10px] font-extrabold px-1.5 py-0.5 rounded-full border border-blue-400/30">24/7</span>
                    </div>
                    <p class="text-[11px] text-slate-300 flex items-center space-x-1 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sẵn sàng hỗ trợ Quý khách</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center space-x-1">
                {{-- Nút mở toàn màn hình --}}
                <a href="{{ route('chatbot.index') }}" 
                   title="Mở toàn màn hình" 
                   class="p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                    </svg>
                </a>
                {{-- Nút đóng / thu nhỏ --}}
                <button type="button" 
                        id="widget-close-btn" 
                        class="p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer"
                        title="Thu nhỏ">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Thanh gợi ý nhanh --}}
        <div class="px-4 py-2.5 bg-slate-100/90 border-b border-slate-200 flex items-center space-x-1.5 overflow-x-auto text-[11px] flex-shrink-0 scrollbar-none">
            @if(auth()->check() && auth()->user()->isAdmin())
                <button type="button" onclick="widgetSendPrompt('Tổng doanh thu hiện tại của hệ thống')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 hover:bg-blue-100 border border-blue-200 font-semibold transition cursor-pointer">
                    📊 Tổng doanh thu
                </button>
                <button type="button" onclick="widgetSendPrompt('Có bao nhiêu đơn thuê chờ duyệt?')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 font-semibold transition cursor-pointer">
                    📋 Đơn chờ duyệt
                </button>
                <button type="button" onclick="widgetSendPrompt('Báo cáo tình trạng đội xe hệ thống')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200 font-semibold transition cursor-pointer">
                    🚗 Tình trạng đội xe
                </button>
            @elseif(auth()->check())
                <button type="button" onclick="widgetSendPrompt('Kiểm tra đơn thuê của tôi')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-800 hover:bg-indigo-100 border border-indigo-200 font-semibold transition cursor-pointer">
                    📑 Đơn thuê của tôi
                </button>
                <button type="button" onclick="widgetSendPrompt('Tìm xe dưới 1 triệu/ngày')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                    💰 Dưới 1 triệu
                </button>
                <button type="button" onclick="widgetSendPrompt('Báo giá thuê xe 7 chỗ')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                    🚗 Giá xe 7 chỗ
                </button>
            @else
                <button type="button" onclick="widgetSendPrompt('Tìm xe dưới 1 triệu/ngày')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                    💰 Dưới 1 triệu
                </button>
                <button type="button" onclick="widgetSendPrompt('Báo giá thuê xe 7 chỗ')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                    🚗 Giá xe 7 chỗ
                </button>
                <button type="button" onclick="widgetSendPrompt('Thủ tục thuê xe tự lái cần gì?')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                    📄 Thủ tục thuê xe
                </button>
            @endif
            <button type="button" onclick="widgetSendPrompt('Hotline liên hệ trực tiếp')" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-white text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200 font-medium transition cursor-pointer">
                📞 Hotline 24/7
            </button>
        </div>

        {{-- Vùng hiển thị tin nhắn (Cuộn) --}}
        <div id="widget-messages" class="flex-1 p-4 overflow-y-auto space-y-3 bg-slate-50/70 text-xs sm:text-sm">
            
            {{-- Tin nhắn chào mừng mặc định --}}
            <div class="flex items-start space-x-2.5 widget-msg-bot">
                <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0 shadow-xs mt-0.5">
                    AI
                </div>
                <div class="max-w-[85%] bg-white rounded-2xl rounded-tl-sm p-3.5 text-slate-800 border border-slate-200/90 shadow-2xs leading-relaxed space-y-1.5">
                    <p class="font-bold text-blue-900 text-xs">
                        👋 Xin chào {{ auth()->check() ? auth()->user()->name : 'Quý khách' }}!
                    </p>
                    <p class="text-slate-600 text-xs">
                        @if(auth()->check() && auth()->user()->isAdmin())
                            Em là Trợ lý AI quản trị. Em có thể báo cáo nhanh doanh thu, kiểm tra đơn chờ duyệt và tình trạng đội xe hệ thống!
                        @elseif(auth()->check())
                            Em là Trợ lý AI của <strong>Thuê Xe</strong>. Em có thể tư vấn giá, tra cứu lịch sử đơn thuê và tìm xe nhanh chóng!
                        @else
                            Em là Trợ lý AI của <strong>Thuê Xe</strong>. Em có thể tư vấn giá thuê, thủ tục và tìm xe phù hợp cho chuyến đi của Quý khách!
                        @endif
                    </p>
                </div>
            </div>

        </div>

        {{-- Hiệu ứng đang soạn tin --}}
        <div id="widget-typing" class="hidden px-4 py-2 bg-slate-50/70 flex items-center space-x-2 text-xs text-slate-500 border-t border-slate-100">
            <div class="w-5 h-5 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-[9px]">AI</div>
            <div class="flex space-x-1 items-center bg-white px-2.5 py-1 rounded-full border border-slate-200 shadow-2xs">
                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-bounce"></span>
                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                <span class="text-[10px] text-slate-500 font-medium ml-1">Đang trả lời...</span>
            </div>
        </div>

        {{-- Form nhập tin nhắn --}}
        <div class="p-3 bg-white border-t border-slate-200 flex-shrink-0">
            <form id="widget-chat-form" class="flex items-center space-x-2">
                <div class="relative flex-1">
                    <input type="text" 
                           id="widget-chat-input" 
                           placeholder="Hỏi về giá xe, thủ tục..." 
                           autocomplete="off"
                           class="w-full rounded-xl border border-slate-300 pl-3.5 pr-8 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition font-medium bg-slate-50 focus:bg-white text-slate-900 placeholder:text-slate-400">
                </div>

                <button type="submit" 
                        id="widget-send-btn"
                        class="p-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-blue-500/25 transition transform active:scale-95 flex-shrink-0 cursor-pointer"
                        title="Gửi tin">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
            </form>
            <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1.5 px-1">
                <span>Lịch sử được lưu tự động</span>
                <a href="tel:0981632437" class="text-blue-600 font-bold hover:underline">Hotline: 0981632437</a>
            </div>
        </div>

    </div>

    {{-- Nút Tròn Nổi Mở Chatbot ở góc phải dưới (Floating Trigger Button) --}}
    <button type="button" 
            id="chat-widget-trigger-btn" 
            style="cursor: pointer !important; box-shadow: 0 10px 30px -5px rgba(37, 99, 235, 0.45) !important;"
            class="flex items-center space-x-2.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 hover:from-blue-500 hover:to-indigo-500 text-white p-3.5 sm:px-4 sm:py-3.5 rounded-2xl border border-white/20 transition transform hover:scale-105 active:scale-95 duration-200 group"
            title="Mở Trợ lý AI tư vấn thuê xe">
        <div class="relative flex items-center justify-center">
            <svg class="w-6 h-6 text-white group-hover:rotate-6 transition duration-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
            </svg>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-emerald-400 ring-2 ring-slate-900 animate-pulse"></span>
        </div>
        <div class="hidden sm:flex flex-col text-left leading-tight">
            <span class="text-xs font-black tracking-wide">Trợ Lý AI</span>
            <span class="text-[10px] text-blue-100 font-medium">Tư vấn xe 24/7</span>
        </div>
    </button>

</div>

{{-- Script điều khiển Widget nổi --}}
<script>
(function() {
    const widgetWindow = document.getElementById('chat-widget-window');
    const triggerBtn = document.getElementById('chat-widget-trigger-btn');
    const closeBtn = document.getElementById('widget-close-btn');
    const widgetMessages = document.getElementById('widget-messages');
    const widgetForm = document.getElementById('widget-chat-form');
    const widgetInput = document.getElementById('widget-chat-input');
    const widgetSendBtn = document.getElementById('widget-send-btn');
    const widgetTyping = document.getElementById('widget-typing');

    let widgetHistoryLoaded = false;
    let widgetConversation = [];

    function scrollWidgetBottom() {
        if (widgetMessages) {
            widgetMessages.scrollTop = widgetMessages.scrollHeight;
        }
    }

    function toggleWidget() {
        if (!widgetWindow) return;
        const isHidden = (widgetWindow.style.display === 'none' || widgetWindow.classList.contains('hidden'));
        if (isHidden) {
            widgetWindow.style.display = 'flex';
            widgetWindow.classList.remove('hidden');
            if (widgetInput) widgetInput.focus();
            scrollWidgetBottom();
            if (!widgetHistoryLoaded) {
                loadHistoryFromDb();
            }
        } else {
            widgetWindow.style.display = 'none';
            widgetWindow.classList.add('hidden');
        }
    }

    if (triggerBtn) {
        triggerBtn.addEventListener('click', toggleWidget);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (widgetWindow) {
                widgetWindow.style.display = 'none';
                widgetWindow.classList.add('hidden');
            }
        });
    }

    function parseWidgetText(text) {
        let escaped = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-slate-900">$1</strong>');
        escaped = escaped.replace(/\[(.*?)\]\((.*?)\)/g, function(match, title, url) {
            if (title.includes('👉') || title.includes('Xem & Đặt') || title.includes('Đặt xe') || title.includes('Dashboard') || title.includes('Quản Lý')) {
                return `<a href="${url}" class="inline-flex items-center gap-1 mx-1 my-0.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 text-[11px] font-bold transition shadow-2xs">${title}</a>`;
            }
            return `<a href="${url}" class="text-blue-600 font-bold hover:text-blue-800 hover:underline inline-flex items-center">${title}</a>`;
        });
        escaped = escaped.replace(/\n/g, '<br>');
        return escaped;
    }

    function appendWidgetUser(text) {
        const div = document.createElement('div');
        div.className = 'flex items-start justify-end space-x-2 widget-msg-user';
        div.innerHTML = `
            <div class="max-w-[85%] bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl rounded-tr-sm p-3 shadow-xs text-xs sm:text-sm">
                <p class="font-medium">${parseWidgetText(text)}</p>
            </div>
            <div class="w-6 h-6 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0 mt-0.5">
                {{ auth()->check() ? mb_substr(auth()->user()->name, 0, 1) : 'B' }}
            </div>
        `;
        widgetMessages.appendChild(div);
        scrollWidgetBottom();
    }

    function appendWidgetBot(text) {
        const div = document.createElement('div');
        div.className = 'flex items-start space-x-2 widget-msg-bot';
        div.innerHTML = `
            <div class="w-6 h-6 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0 mt-0.5">
                AI
            </div>
            <div class="max-w-[85%] bg-white rounded-2xl rounded-tl-sm p-3 text-slate-800 border border-slate-200/90 shadow-2xs text-xs sm:text-sm leading-relaxed">
                ${parseWidgetText(text)}
            </div>
        `;
        widgetMessages.appendChild(div);
        scrollWidgetBottom();
    }

    async function loadHistoryFromDb() {
        widgetHistoryLoaded = true;
        try {
            const res = await fetch("{{ route('chatbot.history') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data.status === 'success' && Array.isArray(data.messages) && data.messages.length > 0) {
                    data.messages.forEach(item => {
                        if (item.sender === 'user') {
                            appendWidgetUser(item.message);
                            widgetConversation.push({ role: 'user', content: item.message });
                        } else {
                            appendWidgetBot(item.message);
                            widgetConversation.push({ role: 'model', content: item.message });
                        }
                    });
                    scrollWidgetBottom();
                }
            }
        } catch (e) {
            console.error('Không thể tải lịch sử chat:', e);
        }
    }

    async function sendWidgetMessage(text) {
        if (!text || text.trim() === '') return;
        const msg = text.trim();
        appendWidgetUser(msg);
        if (widgetInput) widgetInput.value = '';
        widgetConversation.push({ role: 'user', content: msg });

        if (widgetTyping) widgetTyping.classList.remove('hidden');
        if (widgetSendBtn) widgetSendBtn.disabled = true;
        scrollWidgetBottom();

        try {
            const response = await fetch("{{ route('chatbot.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    message: msg,
                    history: widgetConversation.slice(-8)
                })
            });

            const data = await response.json();
            if (response.ok && data.status === 'success') {
                appendWidgetBot(data.reply);
                widgetConversation.push({ role: 'model', content: data.reply });
            } else {
                appendWidgetBot('Dạ hiện tại máy chủ đang bận một chút. Quý khách vui lòng gọi Hotline 0981632437 để được hỗ trợ ngay nhé!');
            }
        } catch (err) {
            appendWidgetBot('Không thể kết nối đến máy chủ. Quý khách vui lòng thử lại hoặc gọi Hotline 0981632437 nhé!');
        } finally {
            if (widgetTyping) widgetTyping.classList.add('hidden');
            if (widgetSendBtn) widgetSendBtn.disabled = false;
            scrollWidgetBottom();
        }
    }

    if (widgetForm) {
        widgetForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendWidgetMessage(widgetInput.value);
        });
    }

    window.widgetSendPrompt = function(promptText) {
        sendWidgetMessage(promptText);
    };
})();
</script>
