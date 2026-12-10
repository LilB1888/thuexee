@extends('layouts.app')

@section('title', 'Chi tiết xe - ' . $vehicle->name)

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('customer.vehicles.search', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
                <span>← Quay lại danh sách tìm xe</span>
            </a>
            <div class="flex flex-wrap items-center gap-3 mt-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    Chi Tiết Phương Tiện
                </h1>
                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-900 text-white font-mono text-xs sm:text-sm font-black tracking-wide shadow-xs" title="Sao chép mã số phương tiện này để hỏi Trợ lý AI">
                    Mã số: {{ $vehicle->vehicle_code }}
                </span>
            </div>
            <p class="text-sm text-slate-500">
                Xem đầy đủ thông số kỹ thuật, tiện nghi và lịch trống trước khi đặt xe
            </p>
        </div>

        <div>
            @if($isBooked)
                <span class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Đã có người đặt</span>
                </span>
            @else
                <span class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Có sẵn để thuê ngay</span>
                </span>
            @endif
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Cột trái: Thông số, Hình ảnh & Tiện nghi (8 cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Card Hình ảnh & Tên xe --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <div class="h-64 sm:h-96 rounded-2xl bg-slate-50 relative overflow-hidden group border border-slate-100 flex items-center justify-center">
                    <img id="mainVehicleImage"
                         src="{{ $vehicle->image_url }}" 
                         alt="{{ $vehicle->name }}" 
                         class="w-full h-full object-contain sm:object-cover transition-all duration-300">

                    {{-- Badges on Image --}}
                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                        <span class="bg-slate-900/80 backdrop-blur-md px-3.5 py-1.5 rounded-xl text-xs font-extrabold text-white shadow-md">
                            {{ $vehicle->type }}
                        </span>
                        <span class="bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-xl text-xs font-bold text-slate-800 shadow-md flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>{{ $vehicle->rating }}</span>
                            <span class="text-slate-400 font-normal">({{ $vehicle->review_count }} chuyến)</span>
                        </span>
                    </div>

                    <div class="absolute top-4 right-4">
                        <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white shadow-md {{ $isBooked ? 'bg-rose-500' : 'bg-emerald-500' }}">
                            {{ $isBooked ? 'Đã có người đặt' : 'Sẵn sàng bàn giao' }}
                        </span>
                    </div>

                    {{-- Active Angle Label Badge --}}
                    @if(count($vehicle->gallery_images) > 1)
                        <div class="absolute bottom-4 right-4">
                            <span id="activeAngleBadge" class="bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl border border-white/20 shadow">
                                <span id="activeAngleText">{{ $vehicle->gallery_images[0]['title'] }}</span>
                            </span>
                        </div>
                    @endif

                    {{-- Bottom Overlay Tag --}}
                    <div class="absolute bottom-4 left-4 bg-slate-900/70 backdrop-blur-md px-3 py-1 rounded-lg text-xs text-white flex items-center space-x-2">
                        <span>Bảo hiểm vật chất 2 chiều</span>
                        <span>•</span>
                        <span>Khử khuẩn 100%</span>
                    </div>
                </div>

                {{-- Hàng thumbnails chọn góc chụp --}}
                @if(count($vehicle->gallery_images) > 1)
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                HÌNH ẢNH THỰC TẾ (BẤM ĐỂ XEM CÁC GÓC CHỤP):
                            </span>
                            <span class="text-[11px] text-slate-400 font-medium">
                                {{ count($vehicle->gallery_images) }} góc chụp
                            </span>
                        </div>
                        <div class="grid grid-cols-4 gap-2 sm:gap-3">
                            @foreach($vehicle->gallery_images as $idx => $gImg)
                                <button type="button"
                                        onclick="switchVehicleAngle('{{ $gImg['url'] }}', '{{ $gImg['title'] }}', {{ $idx }})"
                                        class="angle-thumb-btn group relative rounded-2xl overflow-hidden border-2 transition-all p-1 bg-slate-50 focus:outline-none {{ $idx === 0 ? 'border-blue-600 shadow-md shadow-blue-500/20 ring-2 ring-blue-400/40 bg-blue-50/40' : 'border-slate-200 hover:border-blue-400 hover:bg-slate-100/80' }}"
                                        data-angle-index="{{ $idx }}"
                                        title="{{ $gImg['title'] }}">
                                    <div class="aspect-4/3 rounded-xl overflow-hidden bg-white">
                                        <img src="{{ $gImg['url'] }}" alt="{{ $gImg['title'] }}" class="w-full h-full object-contain sm:object-cover group-hover:scale-105 transition duration-300">
                                    </div>
                                    <div class="mt-1 px-1 text-center">
                                        <span class="block text-[10px] sm:text-[11px] font-bold text-slate-700 truncate group-hover:text-blue-600">
                                            {{ $gImg['title'] }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $vehicle->name }}</h2>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-500">
                            <span>Mã phương tiện: <strong class="font-mono text-blue-700 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded">{{ $vehicle->vehicle_code }}</strong></span>
                            <span>•</span>
                            <span>Biển số: <strong class="font-mono text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $vehicle->license_plate }}</strong></span>
                            <span>•</span>
                            <span>Phân khúc: <strong class="text-slate-800">{{ $vehicle->type }}</strong></span>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-xs text-slate-400 block font-medium">Đơn giá thuê</span>
                        <span class="text-2xl sm:text-3xl font-extrabold text-blue-600">
                            {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                        </span>
                        <span class="text-xs text-slate-400">/ngày</span>
                    </div>
                </div>

                {{-- Thông số kỹ thuật 6 ô chi tiết --}}
                <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Số chỗ ngồi</span>
                        <span class="text-sm font-extrabold text-slate-900 block mt-1">{{ $vehicle->seats ?? 5 }} chỗ</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Hộp số</span>
                        <span class="text-sm font-extrabold text-slate-900 block mt-1">{{ $vehicle->transmission ?? 'Tự động' }}</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Nhiên liệu</span>
                        <span class="text-sm font-extrabold text-slate-900 block mt-1">{{ $vehicle->fuel ?? 'Xăng' }}</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Biển số</span>
                        <span class="text-sm font-extrabold font-mono text-slate-900 block mt-1">{{ $vehicle->license_plate }}</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Bảo hiểm</span>
                        <span class="text-sm font-extrabold text-emerald-600 block mt-1">2 Chiều toàn diện</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center hover:bg-blue-50/50 hover:border-blue-200 transition">
                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block">Trạng thái</span>
                        <span class="text-sm font-extrabold {{ $isBooked ? 'text-rose-600' : 'text-emerald-600' }} block mt-1">
                            {{ $isBooked ? 'Đã có người đặt' : 'Sẵn sàng giao' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- 3 Ảnh góc chụp khác của xe --}}
            @if(count($vehicle->gallery_images) > 1)
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6 pb-4 border-b border-slate-100">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-700 font-bold text-xs uppercase tracking-wider">
                                    Đa chiều ngoại thất
                                </span>
                                <span class="text-xs text-slate-400 font-medium">100% Ảnh thực tế xe</span>
                            </div>
                            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1">
                                3 Góc Chụp Thực Tế Khác Của Xe
                            </h3>
                        </div>
                        <p class="text-xs text-slate-500 sm:text-right max-w-xs">
                            Bấm vào từng ảnh hoặc nút phóng to để quan sát chi tiết góc nghiêng, đuôi xe và thân xe
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        @foreach(array_slice($vehicle->gallery_images, 1) as $otherIdx => $angle)
                            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 p-3 hover:border-blue-400 hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <div class="relative aspect-4/3 rounded-xl overflow-hidden bg-white border border-slate-100 shadow-2xs cursor-pointer"
                                         onclick="switchVehicleAngle('{{ $angle['url'] }}', '{{ $angle['title'] }}', {{ $otherIdx + 1 }}); document.getElementById('mainVehicleImage').scrollIntoView({behavior: 'smooth', block: 'center'});">
                                        <img src="{{ $angle['url'] }}" 
                                             alt="{{ $angle['title'] }}" 
                                             class="w-full h-full object-contain sm:object-cover group-hover:scale-105 transition duration-500">
                                        <span class="absolute top-2 left-2 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                                            Góc #{{ $otherIdx + 2 }}
                                        </span>
                                    </div>
                                    <div class="mt-3">
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-blue-600 transition">
                                            {{ $angle['title'] }}
                                        </h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            Ngoại thất sáng bóng, chuẩn form nguyên bản.
                                        </p>
                                    </div>
                                </div>
                                <button type="button" 
                                        onclick="switchVehicleAngle('{{ $angle['url'] }}', '{{ $angle['title'] }}', {{ $otherIdx + 1 }}); document.getElementById('mainVehicleImage').scrollIntoView({behavior: 'smooth', block: 'center'});"
                                        class="mt-3 w-full py-2 rounded-xl bg-white hover:bg-blue-600 text-slate-700 hover:text-white border border-slate-200 hover:border-blue-600 font-bold text-xs transition flex items-center justify-center space-x-1.5 shadow-2xs">
                                    <span>Xem góc lớn này</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Mô tả chi tiết --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <span>Mô tả & Đặc điểm phương tiện</span>
                </h3>
                <div class="text-sm text-slate-600 leading-relaxed space-y-3">
                    <p>
                        {{ $vehicle->description ?? 'Phương tiện được bảo dưỡng định kỳ tại các xưởng chính hãng, đảm bảo vận hành êm ái, cách âm vượt trội và tiết kiệm nhiên liệu tối đa trên mọi cung đường đô thị cũng như đường dài.' }}
                    </p>
                    <p>
                        Xe luôn được rửa dọn sạch sẽ, khử mùi nano thơm tho và kiểm tra kỹ thuật an toàn (phanh, lốp, nước làm mát, đèn chiếu sáng) trước khi bàn giao cho khách hàng.
                    </p>
                </div>
            </div>

            {{-- Tiện nghi & Trang bị --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <span>Tiện nghi & Trang bị an toàn</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700">
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Màn hình cảm ứng kết nối Apple CarPlay & Android Auto</span>
                    </div>
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Camera lùi HD & Cảm biến cảnh báo va chạm đa điểm</span>
                    </div>
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Hệ thống an toàn ABS, EBD & Cân bằng điện tử ESP</span>
                    </div>
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Điều hòa 2 vùng độc lập làm lạnh nhanh & lọc không khí</span>
                    </div>
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Định vị dẫn đường vệ tinh GPS & Cảm biến áp suất lốp</span>
                    </div>
                    <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-50">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Hệ thống túi khí an toàn đa điểm quanh xe</span>
                    </div>
                </div>
            </div>

            {{-- Quy định & Giấy tờ thuê xe --}}
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80">
                <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center space-x-2">
                    <span>Quy định & Thủ tục nhận xe</span>
                </h3>
                <div class="space-y-4 text-sm text-slate-600">
                    <div class="flex items-start space-x-3">
                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">1</span>
                        <p><strong>Giấy tờ cần xuất trình:</strong> Bản gốc Căn cước công dân gắn chip (hoặc Hộ chiếu) và Giấy phép lái xe ô tô hạng B1/B2 còn hạn hiệu lực.</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">2</span>
                        <p><strong>Tài sản thế chấp:</strong> Xe máy kèm cà vẹt gốc chính chủ (trị giá trên 15 triệu) hoặc chuyển khoản cọc thế chấp 10.000.000 ₫ (hoàn trả 100% qua tài khoản ngân hàng ngay khi kết thúc hợp đồng).</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">3</span>
                        <p><strong>Quy định trả xe:</strong> Bàn giao xe đúng giờ, vệ sinh xe sạch sẽ và mức nhiên liệu tương đương lúc nhận xe.</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Cột phải: Khung Đặt xe & Chọn ngày (4 cols) --}}
        <div class="lg:col-span-4">
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-xs border border-slate-200/80 sticky top-24 space-y-6">

                <div>
                    <span class="text-xs text-slate-400 uppercase font-bold tracking-wider">Chi phí thuê xe</span>
                    <div class="mt-1 flex items-baseline space-x-1">
                        <span class="text-3xl font-extrabold text-blue-600">
                            {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫
                        </span>
                        <span class="text-sm text-slate-500 font-medium">/ngày</span>
                    </div>
                </div>

                {{-- Form kiểm tra & Đặt xe --}}
                <form action="{{ route('customer.vehicles.booking', $vehicle) }}" method="GET" id="detailBookingForm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                                Ngày nhận xe
                            </label>
                            <input type="date" 
                                   id="detailStartDate" 
                                   name="start_date" 
                                   value="{{ $startDate }}" 
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">
                                Ngày trả xe
                            </label>
                            <input type="date" 
                                   id="detailEndDate" 
                                   name="end_date" 
                                   value="{{ $endDate }}" 
                                   min="{{ $startDate }}"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-white"
                                   required>
                        </div>

                        {{-- Tạm tính chi phí --}}
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100 space-y-2 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>Thời gian thuê:</span>
                                <strong id="displayDays" class="text-slate-900 font-bold">{{ $numberOfDays }} ngày</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Đơn giá/ngày:</span>
                                <span class="font-semibold text-slate-800">{{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫</span>
                            </div>
                            <div class="flex justify-between text-emerald-600 font-semibold">
                                <span>Bảo hiểm chuyến đi:</span>
                                <span>Miễn phí</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between items-baseline">
                                <span class="text-sm font-bold text-slate-900">Tổng tạm tính:</span>
                                <span id="displayTotal" class="text-2xl font-black text-blue-600">
                                    {{ number_format($totalAmount, 0, ',', '.') }} ₫
                                </span>
                            </div>
                        </div>

                        {{-- Cảnh báo / Nút bấm --}}
                        @if($isBooked)
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                                <div class="font-bold flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    <span>Xe này đã có người đặt</span>
                                </div>
                                <p>Rất tiếc, xe đã được khách khác đặt trong thời gian này. Vui lòng chọn ngày khác hoặc chọn xe khác.</p>
                            </div>

                            <button type="button" disabled
                                    class="w-full py-4 rounded-2xl bg-slate-200 text-slate-400 font-bold text-sm cursor-not-allowed text-center select-none shadow-none">
                                Đã có người đặt - Không thể chọn
                            </button>
                        @else
                            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Xe có sẵn trong khoảng thời gian đã chọn!</span>
                            </div>

                            @if(auth()->check() && ! auth()->user()->hasCompleteBookingProfile())
                                <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs space-y-1">
                                    <p class="font-bold">Yêu cầu xác minh thông tin trước khi đặt xe</p>
                                    <p>
                                        Bạn cần bổ sung đầy đủ Số CCCD / CMND gắn chip, Số GPLX và Địa chỉ thường trú / hiện tại ở bước xác nhận hoặc trong
                                        <a href="{{ route('customer.profile') }}" class="underline font-semibold text-amber-900 hover:text-amber-700">Hồ sơ cá nhân</a>.
                                    </p>
                                </div>
                            @endif

                            <button type="submit" 
                                    class="w-full py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-sm shadow-lg shadow-blue-500/25 transition flex items-center justify-center space-x-2">
                                <span>Tiến hành Xác nhận đặt xe →</span>
                            </button>
                        @endif

                    </div>
                </form>

                <div class="border-t border-slate-100 pt-4 space-y-3">
                    <div class="flex items-center justify-center space-x-1 text-xs text-slate-400">
                        <span>Cam kết xe chính chủ - Không phụ phí ẩn</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center space-x-3">
                        <img src="{{ asset('images/anh_khoa.png') }}" 
                             alt="Lê Nguyễn Anh Khoa" 
                             class="w-10 h-10 rounded-xl object-cover border border-blue-200 shadow-sm shrink-0">
                        <div class="text-xs">
                            <span class="block font-bold text-slate-800">Tư vấn nhận xe tận nơi 24/7</span>
                            <a href="tel:0981632437" class="text-blue-600 font-extrabold hover:underline">0981632437 (Lê Nguyễn Anh Khoa)</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
    function switchVehicleAngle(url, title, index) {
        const mainImg = document.getElementById('mainVehicleImage');
        const badgeText = document.getElementById('activeAngleText');

        if (mainImg) {
            mainImg.classList.add('opacity-30', 'scale-98');
            setTimeout(() => {
                mainImg.src = url;
                mainImg.classList.remove('opacity-30', 'scale-98');
            }, 120);
        }

        if (badgeText) {
            badgeText.textContent = title;
        }

        document.querySelectorAll('.angle-thumb-btn').forEach((btn, idx) => {
            if (idx === index) {
                btn.className = 'angle-thumb-btn group relative rounded-2xl overflow-hidden border-2 transition-all p-1 bg-blue-50/40 border-blue-600 shadow-md shadow-blue-500/20 ring-2 ring-blue-400/40 focus:outline-none';
            } else {
                btn.className = 'angle-thumb-btn group relative rounded-2xl overflow-hidden border-2 transition-all p-1 bg-slate-50 border-slate-200 hover:border-blue-400 hover:bg-slate-100/80 focus:outline-none';
            }
        });
    }

    const pricePerDay = {{ (float)$vehicle->price_per_day }};
    const startDateInput = document.getElementById('detailStartDate');
    const endDateInput = document.getElementById('detailEndDate');
    const displayDays = document.getElementById('displayDays');
    const displayTotal = document.getElementById('displayTotal');

    function updateDetailsCalculation() {
        const startVal = startDateInput.value;
        const endVal = endDateInput.value;

        if (startVal && endVal) {
            endDateInput.min = startVal;
            const start = new Date(startVal);
            const end = new Date(endVal);

            if (end < start) {
                endDateInput.value = startVal;
                return updateDetailsCalculation();
            }

            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            const total = diffDays * pricePerDay;

            if (displayDays) displayDays.innerText = diffDays + ' ngày';
            if (displayTotal) displayTotal.innerText = new Intl.NumberFormat('vi-VN').format(total) + ' ₫';
        }
    }

    startDateInput.addEventListener('change', function() {
        updateDetailsCalculation();
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('start_date', startDateInput.value);
        currentUrl.searchParams.set('end_date', endDateInput.value);
        window.location.href = currentUrl.toString();
    });

    endDateInput.addEventListener('change', function() {
        updateDetailsCalculation();
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('start_date', startDateInput.value);
        currentUrl.searchParams.set('end_date', endDateInput.value);
        window.location.href = currentUrl.toString();
    });
</script>
@endsection
