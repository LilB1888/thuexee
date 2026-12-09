<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống - Cho Thuê Xe Tự Lái</title>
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
    <div class="fixed top-0 left-1/4 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 right-1/4 w-96 h-96 bg-indigo-600/15 rounded-full blur-3xl pointer-events-none -z-10"></div>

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

        <a href="/" class="text-xs font-semibold text-slate-400 hover:text-white transition flex items-center space-x-1">
            <span>Quay về trang chủ</span>
        </a>
    </header>

    {{-- Main Container --}}
    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">

            {{-- Main Form Card --}}
            <div class="rounded-3xl bg-slate-900/80 backdrop-blur-xl border border-slate-800 p-8 sm:p-10 shadow-2xl shadow-black/60 relative">
                
                {{-- Card Top Badge --}}
                <div class="text-center mb-8">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20 mb-3">
                        Cổng Đăng Nhập Hệ Thống
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Chào Mừng Trở Lại
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-2">
                        Đăng nhập để quản lý lịch trình và trải nghiệm dịch vụ thuê xe
                    </p>
                </div>

                {{-- Thông báo thành công --}}
                @if(session('success'))
                    <div class="mb-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 p-3.5 text-emerald-400 text-xs font-medium flex items-center space-x-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Thông báo lỗi --}}
                @if($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-500/10 border border-rose-500/30 p-3.5 text-rose-400 text-xs">
                        <div class="font-semibold mb-1 flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            <span>Đã xảy ra lỗi:</span>
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Email / SĐT --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Email hoặc Số điện thoại
                        </label>
                        <div>
                            <input
                                type="text"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
                                placeholder="name@example.com hoặc 0912345678"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    {{-- Mật khẩu --}}
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-300">
                                Mật khẩu
                            </label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition">
                                Quên mật khẩu?
                            </a>
                        </div>
                        <div>
                            <input
                                type="password"
                                name="password"
                                class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition"
                                placeholder="••••••••"
                                required
                            >
                        </div>
                    </div>

                    {{-- Nút Đăng nhập --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50 hover:from-blue-500 hover:to-indigo-500 transition duration-200 transform active:scale-[0.99] flex items-center justify-center space-x-2"
                        >
                            <span>Đăng nhập ngay</span>
                        </button>
                    </div>

                </form>

                {{-- Phân cách --}}
                <div class="mt-8 pt-6 border-t border-slate-800/80 text-center">
                    <p class="text-xs text-slate-400">
                        Chưa có tài khoản?
                        <a href="{{ route('register') }}" class="font-bold text-blue-400 hover:text-blue-300 ml-1 transition">
                            Đăng ký tài khoản mới
                        </a>
                    </p>
                </div>

            </div>

            {{-- Trust badges --}}
            <div class="mt-6 flex items-center justify-center space-x-6 text-[11px] text-slate-500">
                <span>Bảo mật chuẩn 256-bit</span>
                <span>•</span>
                <span>Xác thực tức thì</span>
                <span>•</span>
                <span>Hỗ trợ 24/7: 0981632437</span>
            </div>

        </div>
    </main>

    {{-- Footer --}}
    <footer class="py-4 text-center text-xs text-slate-600">
        © {{ date('Y') }} Thuê xe. All rights reserved. Hệ thống thuê xe tự lái thông minh.
    </footer>

</body>
</html>