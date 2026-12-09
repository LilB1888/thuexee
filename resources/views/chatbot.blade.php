@extends('layouts.app')

@section('title', 'Trợ Lý AI Tư Vấn Thuê Xe - Hỗ Trợ Trực Tuyến 24/7')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    {{-- Breadcrumb & Title --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 mb-1.5">
                <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.home') : route('customer.dashboard')) : route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Trợ lý AI tư vấn</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight flex items-center space-x-3">
                <span>Trợ Lý Ảo Tư Vấn Thuê Xe</span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-bold bg-blue-100 text-blue-800">
                    AI 24/7
                </span>
            </h1>
            <p class="text-sm sm:text-base text-slate-500 mt-1.5">
                Tư vấn chọn xe, tra cứu bảng giá theo ngày, giải đáp thủ tục thuê xe tự lái và hỗ trợ đặt xe nhanh chóng.
            </p>
        </div>

        <div class="flex items-center space-x-3 flex-shrink-0">
            <a href="tel:0981632437" class="inline-flex items-center space-x-2.5 px-5 py-2.5 rounded-2xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-sm sm:text-base font-bold transition shadow-xs">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Hotline: 0981632437</span>
            </a>
            <button type="button" id="clear-chat-btn" class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition" title="Bắt đầu cuộc trò chuyện mới">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                <span>Hội thoại mới</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Left Sidebar: Quick Questions & Featured Vehicles --}}
        <div class="lg:col-span-4 xl:col-span-3 space-y-6 order-2 lg:order-1">
            
            {{-- Quick Questions --}}
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-xs sm:text-sm font-black text-slate-500 uppercase tracking-wider mb-4 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Câu hỏi thường gặp</span>
                </h3>
                <div class="space-y-2.5">
                    @foreach($suggestions as $question)
                        <button type="button" 
                                onclick="sendQuickPrompt('{{ addslashes($question) }}')" 
                                class="w-full text-left text-xs sm:text-sm text-slate-700 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 border border-slate-200/70 hover:border-blue-300 p-3 rounded-2xl transition font-medium flex items-center justify-between group">
                            <span>{{ $question }}</span>
                            <span class="text-slate-300 group-hover:text-blue-500 group-hover:translate-x-0.5 transition font-bold text-sm">→</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Featured Vehicles Mini Showcase --}}
            @if(isset($featuredVehicles) && $featuredVehicles->isNotEmpty())
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                    <h3 class="text-xs sm:text-sm font-black text-slate-500 uppercase tracking-wider mb-4 flex items-center space-x-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-19.5 0h19.5m-19.5 0l1.83-5.49A2.25 2.25 0 0 1 5.99 7.25h12.02a2.25 2.25 0 0 1 2.135 1.51L21.75 14.25" />
                        </svg>
                        <span>Xe sẵn sàng bàn giao</span>
                    </h3>
                    <div class="space-y-3.5">
                        @foreach($featuredVehicles as $car)
                            <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('customer.vehicles.show', $car) : route('customer.vehicles.search') }}" 
                               class="flex items-center space-x-3.5 p-2.5 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200 group">
                                <div class="w-16 h-14 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                                    <img src="{{ $car->image_url ?: 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=300&q=80' }}" 
                                         alt="{{ $car->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs sm:text-sm font-bold text-slate-900 truncate group-hover:text-blue-600 transition">{{ $car->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $car->seats }} chỗ • {{ $car->transmission }}</p>
                                    <p class="text-xs sm:text-sm font-extrabold text-blue-600">{{ number_format($car->price_per_day, 0, ',', '.') }}đ/ngày</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Support Guarantee Card --}}
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-blue-950 text-white rounded-3xl p-6 shadow-md">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-500/20 text-blue-300 flex items-center justify-center font-bold text-xs border border-blue-400/30">
                        24/7
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Giao xe hỏa tốc tận nhà</h4>
                        <p class="text-xs text-slate-300">Khắp TP. Hồ Chí Minh</p>
                    </div>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Đại diện dịch vụ <strong>Lê Nguyễn Anh Khoa</strong> luôn hỗ trợ bạn trực tiếp qua Hotline <strong>0981632437</strong>.
                </p>
            </div>

        </div>

        {{-- Right: Main Expanded Chat Box --}}
        <div class="lg:col-span-8 xl:col-span-9 order-1 lg:order-2">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl shadow-slate-200/50 flex flex-col h-[780px] lg:h-[820px] max-h-[85vh] overflow-hidden">
                
                {{-- Chat Header --}}
                <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-slate-950 via-slate-900 to-blue-950 text-white flex items-center justify-between border-b border-white/10 flex-shrink-0">
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-lg shadow-blue-500/40">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                                </svg>
                            </div>
                            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-emerald-400 ring-2 ring-slate-900"></span>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2.5">
                                <h3 class="text-base sm:text-lg font-black text-white">Trợ Lý Ảo Thuê Xe</h3>
                                <span class="bg-blue-500/30 text-blue-300 text-xs font-black px-2.5 py-0.5 rounded-full border border-blue-400/40">AI ASSISTANT</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-300 flex items-center space-x-2 mt-0.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>Trực tuyến 24/7 • Sẵn sàng giải đáp mọi thắc mắc</span>
                            </p>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center space-x-3 text-xs sm:text-sm text-slate-300 bg-white/10 px-4 py-2 rounded-2xl backdrop-blur-sm border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        <span>TP. Hồ Chí Minh</span>
                    </div>
                </div>

                {{-- Chat Messages Scroll Area --}}
                <div id="chat-messages" class="flex-1 p-5 sm:p-8 overflow-y-auto space-y-5 bg-slate-50/70">
                    
                    {{-- Welcome Message from Bot --}}
                    <div class="flex items-start space-x-3.5 message-bot">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-md mt-0.5">
                            AI
                        </div>
                        <div class="max-w-[92%] sm:max-w-[85%] bg-white rounded-3xl rounded-tl-sm p-5 sm:p-6 text-slate-800 text-sm sm:text-base border border-slate-200/90 shadow-sm leading-relaxed space-y-3">
                            <p class="font-extrabold text-blue-900 text-base sm:text-lg">
                                👋 Xin chào {{ auth()->check() ? auth()->user()->name : 'quý khách' }}! Em là Trợ lý AI của dịch vụ Thuê Xe TP.HCM.
                            </p>
                            <p class="text-slate-600">
                                Em có thể giúp quý khách giải quyết nhanh các nhu cầu:
                            </p>
                            <ul class="space-y-1.5 text-slate-600 list-disc list-inside ml-1 text-sm sm:text-base">
                                @if(auth()->check() && auth()->user()->isAdmin())
                                    <li><strong>Báo cáo quản trị:</strong> Thống kê tổng doanh thu thực tế, hợp đồng chờ duyệt và tình trạng đội xe.</li>
                                @elseif(auth()->check())
                                    <li><strong>Lịch sử đơn thuê:</strong> Tra cứu nhanh tình trạng các hợp đồng và đơn xe quý khách đã đặt.</li>
                                @endif
                                <li><strong>Báo giá thuê xe:</strong> Cập nhật chi phí thuê theo ngày các dòng Sedan 4-5 chỗ, Crossover, SUV 7 chỗ, MPV, xe điện VinFast (có link xem xe trực tiếp).</li>
                                <li><strong>Tư vấn thủ tục:</strong> Giấy tờ cần có (CCCD/GPLX B2) và chính sách đặt cọc minh bạch.</li>
                                <li><strong>Tra cứu xe sẵn có:</strong> Tìm xe phù hợp theo mục đích công tác, du lịch hay gia đình.</li>
                            </ul>
                            <p class="text-slate-500 pt-1 text-xs sm:text-sm">
                                Quý khách vui lòng nhập câu hỏi bên dưới hoặc bấm vào các câu hỏi gợi ý nhanh bên trái nhé!
                            </p>
                            <span class="block text-xs text-slate-400 text-right mt-1.5">Vừa xong</span>
                        </div>
                    </div>

                </div>

                {{-- Typing Indicator --}}
                <div id="typing-indicator" class="hidden px-8 py-3 bg-slate-50/70 flex items-center space-x-2 text-sm text-slate-500">
                    <div class="w-7 h-7 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">AI</div>
                    <div class="flex space-x-1.5 items-center bg-white px-4 py-2 rounded-full border border-slate-200 shadow-xs">
                        <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce"></span>
                        <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                        <span class="w-2 h-2 bg-blue-600 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                        <span class="text-xs sm:text-sm text-slate-600 font-medium ml-1.5">Đang soạn câu trả lời...</span>
                    </div>
                </div>

                {{-- Chat Input Form --}}
                <div class="p-5 sm:p-6 bg-white border-t border-slate-200/90 flex-shrink-0">
                    <form id="chat-form" class="flex items-center space-x-3">
                        @csrf
                        <div class="relative flex-1">
                            <input type="text" 
                                   id="chat-input" 
                                   placeholder="Nhập câu hỏi của bạn (ví dụ: Giá xe 7 chỗ, thủ tục thuê xe cần gì, có xe điện không?)..." 
                                   autocomplete="off"
                                   class="w-full rounded-2xl border border-slate-300 pl-5 pr-12 py-4 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition font-medium bg-slate-50 focus:bg-white text-slate-900 placeholder:text-slate-400 shadow-inner">
                        </div>

                        <button type="submit" 
                                id="send-btn"
                                class="px-6 sm:px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-black text-sm sm:text-base shadow-lg shadow-blue-500/30 transition transform active:scale-95 flex items-center space-x-2 flex-shrink-0">
                            <span>Gửi</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                            </svg>
                        </button>
                    </form>
                    <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 mt-3 px-1 gap-1">
                        <span>Trợ lý AI tư vấn tự động dựa trên dữ liệu xe thực tế của hệ thống.</span>
                        <span>Cần giữ xe hỏa tốc, vui lòng liên hệ Hotline: <a href="tel:0981632437" class="text-blue-600 font-bold hover:underline">0981632437</a></span>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
    const chatMessages = document.getElementById('chat-messages');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    const typingIndicator = document.getElementById('typing-indicator');
    const clearChatBtn = document.getElementById('clear-chat-btn');

    // Conversation history to send for multi-turn context
    let conversationHistory = [];

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function formatTime() {
        const now = new Date();
        return now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    }

    // Markdown-to-HTML parser for bold, links, bullet points, and newlines
    function parseMessage(text) {
        let escaped = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        // Bold: **text**
        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong class="font-bold text-slate-900">$1</strong>');

        // Markdown links: [title](url)
        escaped = escaped.replace(/\[(.*?)\]\((.*?)\)/g, function(match, title, url) {
            if (title.includes('👉') || title.includes('Xem & Đặt') || title.includes('Đặt xe') || title.includes('Dashboard') || title.includes('Quản Lý')) {
                return `<a href="${url}" class="inline-flex items-center gap-1.5 mx-1 my-1 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 text-xs sm:text-sm font-bold transition shadow-xs">${title}</a>`;
            }
            return `<a href="${url}" class="text-blue-600 underline font-bold hover:text-blue-800 inline-flex items-center">${title}</a>`;
        });

        // Bullet points starting with • or -
        escaped = escaped.replace(/^[•\-]\s*(.*)$/gm, '<li class="ml-4">$1</li>');

        // Line breaks
        escaped = escaped.replace(/\n/g, '<br>');

        return escaped;
    }

    function appendUserMessage(text) {
        const timeStr = formatTime();
        const msgDiv = document.createElement('div');
        msgDiv.className = 'flex items-start justify-end space-x-3.5 message-user';
        msgDiv.innerHTML = `
            <div class="max-w-[92%] sm:max-w-[85%] bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-3xl rounded-tr-sm p-5 sm:p-6 text-sm sm:text-base shadow-md shadow-blue-500/15 leading-relaxed">
                <p class="font-medium">${parseMessage(text)}</p>
                <span class="block text-xs text-blue-200 text-right mt-1.5">${timeStr}</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-md mt-0.5">
                {{ auth()->check() ? mb_substr(auth()->user()->name, 0, 1) : 'Bạn' }}
            </div>
        `;
        chatMessages.appendChild(msgDiv);
        scrollToBottom();
    }

    function appendBotMessage(text) {
        const timeStr = formatTime();
        const msgDiv = document.createElement('div');
        msgDiv.className = 'flex items-start space-x-3.5 message-bot';
        msgDiv.innerHTML = `
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-md mt-0.5">
                AI
            </div>
            <div class="max-w-[92%] sm:max-w-[85%] bg-white rounded-3xl rounded-tl-sm p-5 sm:p-6 text-slate-800 text-sm sm:text-base border border-slate-200/90 shadow-sm leading-relaxed space-y-2.5">
                <div class="text-slate-800 leading-relaxed font-normal">
                    ${parseMessage(text)}
                </div>
                <span class="block text-xs text-slate-400 text-right mt-1.5">${timeStr}</span>
            </div>
        `;
        chatMessages.appendChild(msgDiv);
        scrollToBottom();
    }

    async function sendMessage(messageText) {
        if (!messageText || messageText.trim() === '') return;

        const text = messageText.trim();
        appendUserMessage(text);
        chatInput.value = '';
        chatInput.focus();

        // Add user message to history
        conversationHistory.push({ role: 'user', content: text });

        // Show typing indicator
        typingIndicator.classList.remove('hidden');
        sendBtn.disabled = true;
        scrollToBottom();

        try {
            const response = await fetch("{{ route('chatbot.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    message: text,
                    history: conversationHistory.slice(-8), // Send last 8 messages for context
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                appendBotMessage(data.reply);
                conversationHistory.push({ role: 'model', content: data.reply });
            } else {
                appendBotMessage('Dạ hiện tại hệ thống đang bận một chút. Bạn vui lòng liên hệ trực tiếp hotline **0981632437** (Lê Nguyễn Anh Khoa) để được phục vụ ngay nhé!');
            }
        } catch (error) {
            console.error('Chat error:', error);
            appendBotMessage('Không thể kết nối đến máy chủ. Bạn vui lòng kiểm tra kết nối mạng hoặc gọi hotline **0981632437** nhé!');
        } finally {
            typingIndicator.classList.add('hidden');
            sendBtn.disabled = false;
            scrollToBottom();
        }
    }

    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        sendMessage(chatInput.value);
    });

    function sendQuickPrompt(promptText) {
        sendMessage(promptText);
    }

    clearChatBtn.addEventListener('click', async function() {
        if (confirm('Bạn có muốn bắt đầu cuộc trò chuyện mới và xóa lịch sử cũ?')) {
            try {
                await fetch("{{ route('chatbot.clear') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    }
                });
            } catch (e) {
                console.error(e);
            }
            conversationHistory = [];
            const allMessages = chatMessages.querySelectorAll('.message-user, .message-bot');
            allMessages.forEach((msg, idx) => {
                if (idx > 0) msg.remove();
            });
            chatInput.focus();
        }
    });

    // Tự động nạp lịch sử tin nhắn từ database khi tải trang
    async function loadSavedHistory() {
        try {
            const res = await fetch("{{ route('chatbot.history') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data.status === 'success' && Array.isArray(data.messages) && data.messages.length > 0) {
                    data.messages.forEach(item => {
                        if (item.sender === 'user') {
                            appendUserMessage(item.message);
                            conversationHistory.push({ role: 'user', content: item.message });
                        } else {
                            appendBotMessage(item.message);
                            conversationHistory.push({ role: 'model', content: item.message });
                        }
                    });
                    scrollToBottom();
                }
            }
        } catch (e) {
            console.error('Lỗi nạp lịch sử:', e);
        }
    }
    loadSavedHistory();
</script>
@endsection
