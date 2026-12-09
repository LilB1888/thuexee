<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Cho Thuê Xe Tự Lái</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-between selection:bg-blue-600 selection:text-white relative overflow-x-hidden">

    {{-- Subtle decorative ambient lights --}}
    <div class="fixed top-0 left-1/3 w-96 h-96 bg-emerald-600/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 right-1/3 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none -z-10"></div>

    {{-- Header / Logo --}}
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="/" class="flex items-center space-x-2.5 group">
            <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700/80 text-white font-black text-xs tracking-wider shadow-sm group-hover:bg-blue-600 group-hover:border-blue-500 transition-colors">
                3TL
            </div>
            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                <span class="text-base font-black tracking-tight text-white leading-none">3TL <span class="text-blue-500">Cars</span></span>
            </div>
        </a>

        <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition flex items-center space-x-1">
            <span>Hủy & Về Đăng nhập</span>
        </a>
    </header>

    {{-- Main Container --}}
    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">

            {{-- Main Form Card --}}
            <div class="rounded-3xl bg-slate-900/80 backdrop-blur-xl border border-slate-800 p-8 sm:p-10 shadow-2xl shadow-black/60 relative">
                
                {{-- Card Top Badge --}}
                <div class="text-center mb-6">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-3">
                        Cập Nhật Mật Khẩu
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Tạo Mật Khẩu Mới
                    </h1>
                    
                    {{-- User preview badge --}}
                    <div class="mt-3 p-3 rounded-2xl bg-slate-800/60 border border-slate-700/60 text-left flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-base flex-shrink-0">
                            {{ mb_substr($user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1 text-xs">
                            <div class="font-bold text-white truncate">{{ $user->name }}</div>
                            <div class="text-slate-400 truncate">{{ $user->email }} {{ $user->phone ? '• ' . $user->phone : '' }}</div>
                        </div>
                    </div>
                </div>

                {{-- Thông báo lỗi --}}
                @if($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-500/10 border border-rose-500/30 p-3.5 text-rose-400 text-xs">
                        <div class="font-semibold mb-1 flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            <span>Vui lòng kiểm tra lại:</span>
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.update.guest') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Mật khẩu mới (tối thiểu 6 ký tự)
                        </label>
                        <div>
                            <input
                                type="password"
                                name="password"
                                class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                                placeholder="Nhập mật khẩu mới"
                                required
                                minlength="6"
                                autofocus
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Xác nhận mật khẩu mới
                        </label>
                        <div>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition"
                                placeholder="Nhập lại mật khẩu mới"
                                required
                                minlength="6"
                            >
                        </div>
                    </div>

                    {{-- Nút Đổi mật khẩu --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/50 hover:from-emerald-500 hover:to-teal-500 transition duration-200 transform active:scale-[0.99] flex items-center justify-center space-x-2"
                        >
                            <span>Lưu Mật Khẩu & Đăng Nhập</span>
                        </button>
                    </div>

                </form>

                {{-- Phân cách --}}
                <div class="mt-6 pt-5 border-t border-slate-800/80 text-center">
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                        Hủy bỏ & Quay lại đăng nhập
                    </a>
                </div>

            </div>

        </div>
    </main>

    {{-- Footer --}}
    <footer class="py-4 text-center text-xs text-slate-600">
        © {{ date('Y') }} Thuê xe. All rights reserved. Hệ thống thuê xe tự lái thông minh.
    </footer>

</body>
</html>
