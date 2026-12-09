<!DOCTYPE html>
<html lang="vi" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Giới hạn quyền truy cập | Thuê xe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased flex flex-col justify-center items-center px-4 py-12">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-slate-200/80 shadow-xl shadow-slate-200/50 text-center">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600 mb-6">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
        </div>

        <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider mb-3">
            Mã lỗi 403
        </span>

        <h1 class="text-2xl font-black text-slate-900 mb-2">
            Không có quyền truy cập
        </h1>

        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Tài khoản hiện tại của bạn không có thẩm quyền truy cập vào liên kết hoặc tài nguyên này. Vui lòng chuyển hướng về trang phù hợp hoặc liên hệ quản trị viên.
        </p>

        <div class="space-y-3">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition">
                        Về trang quản trị
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" 
                       class="block w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition">
                        Về trang chủ khách hàng
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" 
                   class="block w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition">
                    Đăng nhập tài khoản
                </a>
            @endauth

            <a href="javascript:history.back()" 
               class="block w-full py-3 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition">
                Quay lại trang trước
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 text-xs text-slate-400">
            Cần hỗ trợ gấp? Hotline: <a href="tel:0981632437" class="text-blue-600 font-bold hover:underline">0981632437</a>
        </div>
    </div>
</body>
</html>
