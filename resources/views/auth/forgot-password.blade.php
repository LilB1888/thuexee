<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Cho Thuê Xe Tự Lái</title>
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
    <div class="fixed top-0 left-1/3 w-96 h-96 bg-amber-600/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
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
            <span>Quay về Đăng nhập</span>
        </a>
    </header>

    {{-- Main Container --}}
    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">

            {{-- Main Form Card --}}
            <div class="rounded-3xl bg-slate-900/80 backdrop-blur-xl border border-slate-800 p-8 sm:p-10 shadow-2xl shadow-black/60 relative">
                
                {{-- Card Top Badge --}}
                <div class="text-center mb-8">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20 mb-3">
                        Khôi Phục Quyền Truy Cập
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Quên Mật Khẩu?
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-2">
                        Nhập Email hoặc Số điện thoại đã đăng ký để tìm tài khoản và tiến hành đặt lại mật khẩu mới
                    </p>
                </div>

                {{-- Thông báo lỗi --}}
                @if($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-500/10 border border-rose-500/30 p-3.5 text-rose-400 text-xs">
                        <div class="font-semibold mb-1 flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            <span>Không tìm thấy tài khoản:</span>
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.verify') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Email hoặc Số điện thoại đã đăng ký
                        </label>
                        <div>
                            <input
                                type="text"
                                name="identifier"
                                value="{{ old('identifier') }}"
                                class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
                                placeholder="name@example.com hoặc 0912345678"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    {{-- Nút Xác thực --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 hover:from-blue-500 hover:to-indigo-500 transition duration-200 transform active:scale-[0.99] flex items-center justify-center space-x-2"
                        >
                            <span>Tiếp tục xác minh</span>
                        </button>
                    </div>

                </form>

                {{-- Phân cách --}}
                <div class="mt-8 pt-6 border-t border-slate-800/80 text-center">
                    <p class="text-xs text-slate-400">
                        Bạn đã nhớ lại mật khẩu?
                        <a href="{{ route('login') }}" class="font-bold text-blue-400 hover:text-blue-300 ml-1 transition">
                            Quay lại Đăng nhập
                        </a>
                    </p>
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
