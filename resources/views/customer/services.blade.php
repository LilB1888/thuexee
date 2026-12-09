@extends('layouts.app')

@section('title', 'Dịch Vụ & Giới Thiệu - Thuê Xe TP. Hồ Chí Minh')

@section('content')
<div class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-white pt-12 pb-20 relative overflow-hidden">
    {{-- Ambient Decorative Lights --}}
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none -z-0"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-600/15 rounded-full blur-3xl pointer-events-none -z-0"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Hero Badge & Title --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full text-xs font-bold bg-blue-500/10 text-blue-400 border border-blue-500/20 backdrop-blur-md mb-4">
                <span>GIẢI PHÁP THUÊ XE TỰ LÁI & CÓ TÀI CHUẨN 5 SAO</span>
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                Vươn Tầm Trải Nghiệm Cầm Lái Cùng <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-teal-300">Thuê Xe Sài Gòn</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-light">
                Cam kết 100% xe đời mới sang trọng, thủ tục số hóa nhanh gọn trong 5 phút và giao nhận xe tận nhà hỏa tốc khắp TP. Hồ Chí Minh.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('customer.vehicles.search') }}" 
                   class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                    Khám Phá & Đặt Xe Ngay
                </a>
                <a href="tel:0981632437" 
                   class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-sm backdrop-blur-md transition flex items-center space-x-2">
                    <span>Hotline: 0981632437</span>
                </a>
            </div>
        </div>

        {{-- Main Contact & Service Representative Card --}}
        <div class="rounded-3xl bg-slate-800/80 backdrop-blur-xl border border-slate-700/80 p-8 sm:p-10 shadow-2xl shadow-black/40 mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                {{-- Representative Avatar & Name --}}
                <div class="lg:col-span-4 flex flex-col items-center text-center sm:flex-row sm:text-left lg:flex-col lg:text-center space-y-4 sm:space-y-0 sm:space-x-5 lg:space-x-0 lg:space-y-4 border-b lg:border-b-0 lg:border-r border-slate-700/80 pb-6 lg:pb-0 lg:pr-8">
                    <div class="relative">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-gradient-to-tr from-blue-500 to-teal-400 p-1 shadow-xl shadow-blue-500/30 overflow-hidden">
                            <img src="{{ asset('images/anh_khoa.png') }}" 
                                 alt="Lê Nguyễn Anh Khoa" 
                                 class="w-full h-full object-cover rounded-xl shadow-inner">
                        </div>
                        <span class="absolute -bottom-2 -right-2 bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-slate-900 shadow">
                            Online 24/7
                        </span>
                    </div>

                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-400 block">Đại Diện & Điều Hành Dịch Vụ</span>
                        <h2 class="text-2xl font-black text-white mt-1">Lê Nguyễn Anh Khoa</h2>
                        <p class="text-xs text-slate-400 mt-1">Trưởng bộ phận Vận hành & Trải nghiệm khách hàng</p>
                        
                        <div class="mt-4 flex items-center justify-center sm:justify-start lg:justify-center space-x-2">
                            <a href="tel:0981632437" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-xs font-bold hover:bg-emerald-500/30 transition">
                                <span>Gọi trực tiếp</span>
                            </a>
                            <a href="https://zalo.me/0981632437" target="_blank" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 border border-blue-500/30 text-xs font-bold hover:bg-blue-500/30 transition">
                                <span>Chat Zalo</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Contact Info Details --}}
                <div class="lg:col-span-8 space-y-4">
                    <h3 class="text-lg font-bold text-white">
                        Thông Tin Liên Hệ & Trụ Sở Điều Hành Thuê Xe
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                        {{-- Hotline --}}
                        <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-700/60 flex items-start space-x-3.5">
                            <span class="p-2.5 rounded-xl bg-blue-500/10 text-blue-400 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <div>
                                <span class="text-slate-400 text-xs block">Hotline Điều Xe 24/7</span>
                                <a href="tel:0981632437" class="text-lg font-black text-white hover:text-blue-400 font-mono transition">
                                    0981632437
                                </a>
                                <span class="text-[11px] text-emerald-400 block mt-0.5">Tư vấn chọn xe & xử lý sự cố tức thì</span>
                            </div>
                        </div>

                        {{-- Email & Giờ làm việc --}}
                        <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-700/60 flex items-start space-x-3.5">
                            <span class="p-2.5 rounded-xl bg-purple-500/10 text-purple-400 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <div>
                                <span class="text-slate-400 text-xs block">Thời Gian Phục Vụ</span>
                                <span class="text-sm font-bold text-white block mt-0.5">24/7 Không Ngày Nghỉ</span>
                                <span class="text-[11px] text-slate-400 block">Sẵn sàng giao nhận xe kể cả Lễ, Tết & đêm muộn</span>
                            </div>
                        </div>

                        {{-- Địa chỉ văn phòng --}}
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-900/60 border border-slate-700/60 flex items-start space-x-3.5">
                            <span class="p-2.5 rounded-xl bg-amber-500/10 text-amber-400 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div class="flex-1">
                                <span class="text-slate-400 text-xs block">Địa Chỉ Văn Phòng & Trung Tâm Bàn Giao Xe</span>
                                <strong class="text-white text-sm font-semibold block mt-0.5 leading-relaxed">
                                    Công viên phần mềm Quang, Tòa nhà JPVE, Đ. Số 2, Trung Mỹ Tây, Hồ Chí Minh 700000, Vietnam
                                </strong>
                                <span class="text-[11px] text-blue-400 block mt-1">
                                    Bãi đỗ xe rộng rãi, thuận tiện kiểm tra và bàn giao trực tiếp
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Phạm vi giao xe --}}
                    <div class="p-3.5 rounded-xl bg-blue-950/40 border border-blue-800/40 flex items-center space-x-3 text-xs text-blue-200">
                        <span>
                            <strong>Giao nhận xe tận nhà:</strong> Phủ sóng 24 quận, huyện TP.HCM và đón/trả khách tại sân bay Tân Sơn Nhất theo yêu cầu.
                        </span>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- Content Section: Detailed Introduction & Service Pillars --}}
<div class="bg-white py-16 text-slate-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Giới thiệu tâm huyết (Văn mẫu giới thiệu) --}}
        <div class="max-w-4xl mx-auto mb-20">
            <div class="text-center mb-10">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Câu chuyện thương hiệu</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-2">
                    Lời Chào Từ Đội Ngũ Sáng Lập Dịch Vụ Thuê Xe
                </h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="prose prose-slate max-w-none text-base sm:text-lg text-slate-600 leading-relaxed space-y-6 text-justify">
                <p>
                    Chào mừng quý khách đến với <strong class="text-slate-900 font-bold">Dịch vụ Thuê xe</strong> – Thương hiệu dịch vụ cho thuê xe tự lái và xe có tài xế cao cấp, uy tín hàng đầu tại Thành phố Hồ Chí Minh. Khởi nguồn từ khát khao định nghĩa lại chuẩn mực dịch vụ thuê xe tại Việt Nam, hệ thống Thuê xe ra đời nhằm xóa bỏ hoàn toàn những nỗi e ngại của khách hàng về xe cũ kém chất lượng, thủ tục giấy tờ rườm rà hay những phụ phí bất ngờ không rõ ràng.
                </p>

                <div class="p-6 sm:p-8 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50/50 border-l-4 border-blue-600 italic text-slate-800 my-6 shadow-xs">
                    "Tại hệ thống Thuê xe, phương châm làm việc của chúng tôi là: <strong>Mỗi chuyến xe là một sự tin tưởng, mỗi cung đường là một lời cam kết</strong>. Chúng tôi không chỉ trao chìa khóa một chiếc xe sạch đẹp, chúng tôi trao gửi sự an tâm trọn vẹn, niềm vui tự do làm chủ tay lái và phong cách di chuyển đỉnh cao cho bạn cùng gia đình trên mọi nẻo đường."
                    <div class="mt-3 text-right not-italic font-bold text-blue-900 text-sm">
                        — <strong>Lê Nguyễn Anh Khoa</strong>, Trưởng bộ phận Dịch vụ & Vận hành
                    </div>
                </div>

                <p>
                    Đến với dịch vụ Thuê xe tại <strong class="text-slate-900">Tòa nhà JPVE, Công viên phần mềm Quang Trung, Đường Số 2, Trung Mỹ Tây, TP.HCM</strong>, quý khách sẽ được tiếp cận đội xe đa dạng từ các thương hiệu danh tiếng toàn cầu như <em>Toyota, Mazda, Ford, Kia, Mercedes-Benz</em> cho đến thế hệ xe điện thông minh <em>VinFast</em>. Mọi chiếc xe trước khi lăn bánh giao cho khách hàng đều phải trải qua quy trình kiểm định 30 tiêu chí an toàn khắt khe và được khử khuẩn, vệ sinh sạch sẽ thơm mát.
                </p>
            </div>
        </div>

        {{-- 4 Gói Dịch Vụ Chủ Lực --}}
        <div class="mb-20">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Hệ sinh thái dịch vụ</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Các Gói Dịch Vụ Trọng Tâm</h2>
                <p class="text-sm text-slate-500 mt-1">Đa dạng lựa chọn đáp ứng hoàn hảo mọi nhu cầu di chuyển của cá nhân và doanh nghiệp</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Dịch vụ 1 --}}
                <div class="rounded-2xl bg-slate-50 p-6 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9C2.1 11.2 2 11.6 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Thuê Xe Tự Lái Du Lịch & Công Tác</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Chủ động 100% thời gian cho những chuyến đi về quê, dã ngoại Vũng Tàu, Đà Lạt hay công tác liên tỉnh. Đầy đủ phân khúc Sedan, SUV 5-7 chỗ đời mới.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-200 text-xs font-semibold text-blue-600">
                        Chỉ từ 700.000 ₫ / ngày
                    </div>
                </div>

                {{-- Dịch vụ 2 --}}
                <div class="rounded-2xl bg-slate-50 p-6 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Thuê Xe Có Tài Xế Riêng</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Tài xế chuyên nghiệp, chu đáo, ăn mặc lịch sự, thông thuộc địa hình đường phố TP.HCM và các tỉnh. Thảnh thơi nghỉ ngơi và tiếp khách trên xe.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-200 text-xs font-semibold text-emerald-600">
                        Phục vụ chuẩn thương gia
                    </div>
                </div>

                {{-- Dịch vụ 3 --}}
                <div class="rounded-2xl bg-slate-50 p-6 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition group">
                    <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Xe Hoa Cưới & Sự Kiện Cao Cấp</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Dòng xe sang Mercedes-Benz C200, KIA Carnival sang trọng bậc nhất phục vụ lễ cưới hỏi, quay phim, rước dâu và đón tiếp đối tác quan trọng.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-200 text-xs font-semibold text-purple-600">
                        Trọn gói hoa tươi & trang trí
                    </div>
                </div>

                {{-- Dịch vụ 4 --}}
                <div class="rounded-2xl bg-slate-50 p-6 border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition group">
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M8 10h.01"/><path d="M16 10h.01"/><path d="M8 14h.01"/><path d="M16 14h.01"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Hợp Đồng Doanh Nghiệp Theo Tháng</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Giải pháp tối ưu chi phí vận tải cho công ty, chuyên gia nước ngoài. Bảo dưỡng, rửa xe định kỳ tận nơi và hỗ trợ xuất hóa đơn VAT đầy đủ.
                    </p>
                    <div class="mt-4 pt-4 border-t border-slate-200 text-xs font-semibold text-amber-600">
                        Chiết khấu ưu đãi dài hạn
                    </div>
                </div>
            </div>
        </div>

        {{-- 5 Cam Kết Vàng --}}
        <div class="rounded-3xl bg-slate-900 text-white p-8 sm:p-12 mb-16 shadow-xl">
            <div class="max-w-3xl mx-auto text-center mb-10">
                <span class="text-xs font-bold text-blue-400 uppercase tracking-widest">Tiêu chuẩn chất lượng</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-1">5 Cam Kết Vàng Khi Thuê Xe</h2>
                <p class="text-slate-400 text-sm mt-1">Lợi ích tối thượng của khách hàng luôn là kim chỉ nam trong mọi hoạt động của chúng tôi</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <h3 class="font-bold text-white text-base">Bảo Hiểm Vật Chất 2 Chiều</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Tất cả các dòng xe đều được mua bảo hiểm thân vỏ và trách nhiệm dân sự đầy đủ, giúp khách hàng yên tâm vững vàng tay lái.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    <h3 class="font-bold text-white text-base">Giao Nhận Xe Tận Nhà Hỏa Tốc</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Chỉ 30-45 phút sau khi đặt xe, nhân viên sẽ giao xe sạch bóng tận nhà, chung cư hoặc sảnh đón sân bay Tân Sơn Nhất.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>
                    <h3 class="font-bold text-white text-base">Thủ Tục Đơn Giản, Số Hóa</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Không giữ hộ khẩu hay tiền thế chấp lớn. Chỉ cần CCCD gắn chip và Giấy phép lái xe hợp lệ là có thể nhận xe ngay.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <h3 class="font-bold text-white text-base">Thanh Toán VietQR Minh Bạch</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Áp dụng chuyển khoản VietQR tiện lợi, chính xác. Báo giá trọn gói niêm yết, tuyệt đối không có chi phí ẩn phát sinh.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    <h3 class="font-bold text-white text-base">Cứu Hộ & Hỗ Trợ 24/7</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Đội ngũ kỹ thuật viên luôn túc trực ngày đêm để giải đáp mọi thắc mắc và cứu hộ kịp thời nếu xe phát sinh sự cố trên đường.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-800/60 border border-slate-700 space-y-2">
                    <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <h3 class="font-bold text-white text-base">Khử Khuẩn & Sạch Sẽ 100%</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Xe được rửa dọn nội ngoại thất, hút bụi, xịt khử khuẩn nano bạc và kiểm tra áp suất lốp trước từng lượt giao khách.
                    </p>
                </div>
            </div>
        </div>

        {{-- CTA Box & Contact Direct Action --}}
        <div class="rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 p-8 sm:p-12 text-white shadow-xl text-center">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Bạn Đang Cần Thuê Xe Cho Chuyến Đi Sắp Tới?
            </h2>
            <p class="mt-2 text-sm sm:text-base text-blue-100 max-w-2xl mx-auto">
                Hãy liên hệ ngay với anh <strong>Lê Nguyễn Anh Khoa</strong> qua Hotline <strong>0981632437</strong> để nhận báo giá ưu đãi và chọn được mẫu xe ưng ý nhất!
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-4">
                <a href="tel:0981632437" 
                   class="px-8 py-3.5 rounded-xl bg-white text-blue-700 hover:bg-slate-100 font-extrabold text-sm shadow-md transition transform hover:scale-105">
                    Gọi Ngay: 0981632437
                </a>
                <a href="{{ route('customer.vehicles.search') }}" 
                   class="px-8 py-3.5 rounded-xl bg-blue-900/60 hover:bg-blue-900 text-white font-extrabold text-sm border border-white/20 transition">
                    Xem Danh Sách Xe Có Sẵn
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
