<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thuê Xe Admin Portal - Hệ Thống Quản Trị Xe Cao Cấp')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .font-mono-num {
            font-family: 'Space Grotesk', ui-monospace, monospace;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-blue-600 selection:text-white">

    {{-- Top Announcement Bar (Luxury Midnight Navy - Pure Typography) --}}
    <div class="bg-slate-950 text-slate-300 text-xs py-2 px-4 border-b border-slate-800/80 hidden sm:block">
        <div class="max-w-7xl 2xl:max-w-screen-2xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <span class="text-sky-400 font-medium">
                    <a href="tel:0981632437" class="text-white font-bold hover:text-sky-300 transition">Hotline 24/7: <span class="font-mono-num tracking-wide">0981632437</span></a>
                </span>
                <span class="text-slate-400">
                    Bãi xe trung tâm TP. Hồ Chí Minh • Giao nhận xe tận nơi
                </span>
            </div>
            <div class="flex items-center space-x-4 text-[11px]">
                <span class="bg-blue-950 text-sky-300 px-2.5 py-0.5 rounded-full border border-blue-800/60 font-medium">
                    Khử khuẩn & Kiểm tra kỹ thuật 100% trước khi giao
                </span>
                <span class="text-slate-400">
                    Bảo hiểm vật chất 2 chiều
                </span>
            </div>
        </div>
    </div>

    {{-- Main Navbar (Sticky Navigation - Clean Minimalist Luxury) --}}
    <nav class="bg-white/95 backdrop-blur-md border-b border-slate-200/90 sticky top-0 z-50 shadow-xs transition duration-200">
        <div class="max-w-7xl 2xl:max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 w-full min-w-0">
                
                {{-- Brand & Main Navigation --}}
                <div class="flex items-center space-x-4 lg:space-x-6 min-w-0 flex-1 mr-2 sm:mr-4">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            {{-- Admin Brand Logo (Pure Typography & Luxury Badge) --}}
                            <a href="{{ route('admin.home') }}" class="flex items-center space-x-2.5 flex-shrink-0 group">
                                <div class="px-2.5 py-1.5 rounded-lg bg-slate-950 text-white font-black text-xs tracking-wider shadow-sm group-hover:bg-blue-600 transition-colors">
                                    3TL
                                </div>
                                <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                    <span class="text-base font-black tracking-tight text-slate-900 leading-none">3TL <span class="text-blue-600">Cars</span></span>
                                </div>
                            </a>

                            {{-- Admin Menu Links (7 Items, Proper Spacing, No Icons) --}}
                            <div class="hidden lg:flex items-center space-x-1 flex-nowrap flex-shrink-0">
                                <a href="{{ route('admin.home') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.home') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Trang chủ
                                </a>
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Thống kê
                                </a>
                                <a href="{{ route('admin.vehicles.index') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.vehicles.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Quản lý xe
                                </a>
                                <a href="{{ route('admin.rental-contracts.index') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.rental-contracts.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Hợp đồng & Đơn thuê
                                </a>
                                <a href="{{ route('admin.users.index') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Người dùng
                                </a>
                                <a href="{{ route('services') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('services') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Dịch vụ
                                </a>
                                <a href="{{ route('chatbot.index') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request()->routeIs('chatbot.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/80 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Trợ lý AI
                                </a>
                            </div>
                        @else
                            {{-- Customer Brand Logo --}}
                            <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-2.5 flex-shrink-0 group">
                                <div class="px-2.5 py-1.5 rounded-lg bg-slate-950 text-white font-black text-xs tracking-wider shadow-sm group-hover:bg-blue-600 transition-colors">
                                    3TL
                                </div>
                                <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                    <span class="text-base font-black tracking-tight text-slate-900 leading-none">3TL <span class="text-blue-600">Cars</span></span>
                                </div>
                            </a>
                            <div class="hidden lg:flex items-center space-x-1 flex-nowrap flex-shrink-0">
                                <a href="{{ route('customer.dashboard') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('customer.dashboard') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Trang chủ
                                </a>
                                <a href="{{ route('customer.vehicles.search') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('customer.vehicles.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Tìm & Thuê xe
                                </a>
                                <a href="{{ route('customer.rentals') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('customer.rentals*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Lịch sử thuê xe
                                </a>
                                <a href="{{ route('services') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('services') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Dịch vụ
                                </a>
                                <a href="{{ route('chatbot.index') }}" 
                                   class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('chatbot.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                    Trợ lý AI
                                </a>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('home') }}" class="flex items-center space-x-2.5 flex-shrink-0 group">
                            <div class="px-2.5 py-1.5 rounded-lg bg-slate-950 text-white font-black text-xs tracking-wider shadow-sm group-hover:bg-blue-600 transition-colors">
                                3TL
                            </div>
                            <div class="flex items-center space-x-1.5 whitespace-nowrap">
                                <span class="text-base font-black tracking-tight text-slate-900 leading-none">3TL <span class="text-blue-600">Cars</span></span>
                            </div>
                        </a>
                        <div class="hidden md:flex items-center space-x-1 flex-nowrap flex-shrink-0">
                            <a href="{{ route('services') }}" 
                               class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('services') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                Dịch vụ & Giới thiệu
                            </a>
                            <a href="{{ route('chatbot.index') }}" 
                               class="whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('chatbot.*') ? 'bg-blue-50 text-blue-600 font-bold border border-blue-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                                Trợ lý AI
                            </a>
                        </div>
                    @endauth
                </div>

                {{-- Right Navigation: Hotline, Account & RED Logout Button --}}
                <div class="flex items-center space-x-2.5 sm:space-x-3.5 flex-shrink-0">
                    {{-- Quick Hotline Pill (Pure Typography) --}}
                    <a href="tel:0981632437" 
                       class="hidden xl:inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium border border-slate-200/80 transition whitespace-nowrap flex-shrink-0">
                        <span class="text-slate-500">Hotline:</span>
                        <span class="font-bold font-mono-num text-slate-900">0981632437</span>
                    </a>

                    @auth
                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('customer.profile') }}" 
                               class="hidden sm:flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-slate-100/80 hover:bg-slate-200/80 border border-slate-200 text-xs text-slate-700 transition flex-shrink-0 {{ request()->routeIs('customer.profile') ? 'ring-2 ring-blue-500 bg-blue-50/50' : '' }}">
                                <span class="font-bold text-xs text-slate-900 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase">Khách</span>
                            </a>
                        @else
                            {{-- Admin Account Info Badge --}}
                            <div class="hidden sm:flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-xs flex-shrink-0">
                                <span class="font-bold text-slate-900 text-xs truncate max-w-[130px]">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] font-black text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 uppercase">Admin</span>
                            </div>
                        @endif

                        {{-- Nút Đăng Xuất Màu Đỏ Nổi Bật Dễ Nhìn (Red Logout Button - No Icon) --}}
                        <form action="{{ route('logout') }}" method="POST" class="inline flex-shrink-0">
                            @csrf
                            <button type="submit" 
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-red-600 hover:bg-red-700 active:bg-red-800 shadow-sm shadow-red-500/25 transition-all duration-150 cursor-pointer whitespace-nowrap"
                                    title="Đăng xuất khỏi hệ thống">
                                Đăng xuất
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-bold text-slate-700 hover:text-blue-600 px-3 py-1.5 transition whitespace-nowrap">
                            Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700 transition shadow-blue-500/20 whitespace-nowrap">
                            Đăng ký
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Mobile & Tablet Navigation links --}}
        @auth
            <div class="lg:hidden border-t border-slate-200 px-4 py-2 flex items-center space-x-1.5 overflow-x-auto bg-slate-50/95 scrollbar-none">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.home') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('admin.home') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Trang chủ</a>
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Thống kê</a>
                    <a href="{{ route('admin.vehicles.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('admin.vehicles.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Quản lý xe</a>
                    <a href="{{ route('admin.rental-contracts.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('admin.rental-contracts.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Hợp đồng & Đơn thuê</a>
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Người dùng</a>
                    <a href="{{ route('services') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('services') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Dịch vụ</a>
                    <a href="{{ route('chatbot.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('chatbot.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 bg-white border border-slate-200' }}">Trợ lý AI</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('customer.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Trang chủ</a>
                    <a href="{{ route('customer.vehicles.search') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('customer.vehicles.*') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Tìm xe</a>
                    <a href="{{ route('customer.rentals') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('customer.rentals*') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Đơn thuê</a>
                    <a href="{{ route('services') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('services') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Dịch vụ</a>
                    <a href="{{ route('chatbot.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('chatbot.*') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Trợ lý AI</a>
                    <a href="{{ route('customer.profile') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('customer.profile') ? 'bg-blue-600 text-white' : 'text-slate-600' }}">Tài khoản</a>
                @endif
            </div>
        @else
            <div class="md:hidden border-t border-slate-200 px-4 py-2 flex space-x-2 overflow-x-auto bg-slate-50/90 scrollbar-none">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('home') ? 'bg-blue-600 text-white' : 'text-slate-600 bg-white border border-slate-200' }}">Trang chủ</a>
                <a href="{{ route('services') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('services') ? 'bg-blue-600 text-white' : 'text-slate-600 bg-white border border-slate-200' }}">Dịch vụ</a>
                <a href="{{ route('chatbot.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap flex-shrink-0 {{ request()->routeIs('chatbot.*') ? 'bg-blue-600 text-white' : 'text-slate-600 bg-white border border-slate-200' }}">Trợ lý AI</a>
            </div>
        @endauth
    </nav>

    {{-- Alert Messages (Clean Typographic Badges - No Icons) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-900 flex items-center justify-between shadow-xs">
                <div class="flex items-center space-x-2.5">
                    <span class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-black uppercase tracking-wider">Thành công</span>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-900 flex items-center justify-between shadow-xs">
                <div class="flex items-center space-x-2.5">
                    <span class="px-2 py-0.5 rounded bg-rose-600 text-white text-[10px] font-black uppercase tracking-wider">Lỗi</span>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-900 shadow-xs">
                <div class="flex items-center space-x-2.5 font-bold mb-2 text-sm">
                    <span class="px-2 py-0.5 rounded bg-rose-600 text-white text-[10px] font-black uppercase tracking-wider">Thông báo</span>
                    <span>Vui lòng kiểm tra lại thông tin:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 ml-4 text-rose-800">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Rich 4-Column Footer (Luxury Slate Automotive - No Icons) --}}
    <footer class="bg-slate-950 text-slate-300 border-t border-slate-800 pt-16 pb-12 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
                
                {{-- Col 1: Brand & Representative (2 cols) --}}
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center space-x-2.5">
                        <div class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700/80 text-white font-black text-xs tracking-wider shadow-sm">
                            3TL
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <span class="text-xl font-black text-white tracking-tight leading-none">3TL <span class="text-blue-500">Cars</span></span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 max-w-sm leading-relaxed">
                        Nền tảng thuê xe tự lái và có tài xế trực tuyến hàng đầu TP. Hồ Chí Minh. Cam kết 100% xe đời mới, bảo dưỡng định kỳ chính hãng, bảo hiểm vật chất toàn diện và giao xe tận nhà hỏa tốc.
                    </p>
                    <div class="pt-2 space-y-2 text-xs text-slate-400">
                        <p class="flex items-center space-x-2">
                            <img src="{{ asset('images/anh_khoa.png') }}" alt="Lê Nguyễn Anh Khoa" class="w-5 h-5 rounded-full object-cover border border-slate-600">
                            <span class="text-sky-400">Đại diện dịch vụ:</span>
                            <strong class="text-white font-semibold">Lê Nguyễn Anh Khoa</strong>
                        </p>
                        <p class="flex items-center space-x-2">
                            <span class="text-sky-400">Hotline 24/7:</span>
                            <a href="tel:0981632437" class="text-white font-mono-num text-sm hover:underline font-bold">0981632437</a>
                        </p>
                        <p class="flex items-center space-x-2">
                            <span class="text-sky-400">Email hỗ trợ:</span>
                            <span class="text-slate-300">cskh@chothuexe.vn</span>
                        </p>
                        <p class="flex items-start space-x-2">
                            <span class="text-sky-400 flex-shrink-0 mt-0.5">Trụ sở & Bãi xe:</span>
                            <span class="text-slate-300 leading-relaxed">Công viên phần mềm Quang Trung, Tòa nhà JPVE, Đ. Số 2, Trung Mỹ Tây, Hồ Chí Minh, Vietnam</span>
                        </p>
                    </div>
                </div>

                {{-- Col 2: Phân khúc xe --}}
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-xs tracking-wider uppercase">Dòng Xe Thuê</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('customer.vehicles.search', ['type' => 'Sedan']) }}" class="hover:text-white transition">Xe Sedan 4-5 chỗ</a></li>
                        <li><a href="{{ route('customer.vehicles.search', ['keyword' => 'Yamaha']) }}" class="hover:text-white transition">Yamaha</a></li>
                        <li><a href="{{ route('customer.vehicles.search', ['keyword' => 'Honda']) }}" class="hover:text-white transition">Honda</a></li>
                        <li><a href="{{ route('customer.vehicles.search', ['keyword' => 'VinFast']) }}" class="hover:text-white transition">Vinfast</a></li>
                        <li><a href="{{ route('customer.vehicles.search', ['type' => 'Xe điện']) }}" class="hover:text-white transition">Xe điện thông minh</a></li>
                        <li><a href="{{ route('customer.vehicles.search', ['type' => 'Khác']) }}" class="hover:text-white transition">Dòng xe khác</a></li>
                    </ul>
                </div>

                {{-- Col 3: Chính sách & Dịch vụ --}}
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-xs tracking-wider uppercase">Thông Tin & Dịch Vụ</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('services') }}" class="text-sky-400 hover:text-white font-medium transition">Về chúng tôi & Dịch vụ</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Thủ tục & giấy tờ nhận xe</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Chính sách bảo hiểm 2 chiều</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Giao nhận xe tận nhà TPHCM</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-white transition">Điều khoản sử dụng dịch vụ</a></li>
                    </ul>
                </div>

                {{-- Col 4: Đối tác & Thanh toán --}}
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-xs tracking-wider uppercase">Phương Thức Thanh Toán</h4>
                    <p class="text-xs text-slate-400 leading-normal">
                        Hệ thống hỗ trợ chuyển khoản nhanh VietQR 24/7 hoặc thanh toán tiền mặt trực tiếp khi nhận xe.
                    </p>
                    <div class="grid grid-cols-3 gap-2 pt-1 text-center text-[10px] font-bold">
                        <span class="bg-blue-900/40 text-sky-300 py-1.5 px-2 rounded-lg border border-blue-700/40">VietQR</span>
                        <span class="bg-amber-900/40 text-amber-300 py-1.5 px-2 rounded-lg border border-amber-700/40">Tiền mặt</span>
                        <span class="bg-slate-900 text-slate-300 py-1.5 px-2 rounded-lg border border-slate-800">MB Bank</span>
                        <span class="bg-slate-900 text-slate-300 py-1.5 px-2 rounded-lg border border-slate-800">VCB</span>
                        <span class="bg-slate-900 text-slate-300 py-1.5 px-2 rounded-lg border border-slate-800">MoMo</span>
                        <span class="bg-slate-900 text-slate-300 py-1.5 px-2 rounded-lg border border-slate-800">Napas 24/7</span>
                    </div>
                </div>

            </div>

            {{-- Bottom copyright --}}
            <div class="pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>© {{ date('Y') }} Thuê xe Admin Portal. Bảo lưu mọi quyền.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-slate-400 transition">Quyền riêng tư</a>
                    <a href="#" class="hover:text-slate-400 transition">Điều khoản dịch vụ</a>
                    <a href="#" class="hover:text-slate-400 transition">An toàn chuyến đi</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Chatbot Widget --}}
    @if(!request()->routeIs('chatbot.*'))
        @include('partials.chat-widget')
    @endif

</body>
</html>
