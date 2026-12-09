@extends('layouts.app')

@section('title', 'Chi tiết đơn thuê #' . $rentalContract->id)

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('customer.rentals') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                ← Quay lại danh sách đơn
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                Chi Tiết Hợp Đồng #{{ $rentalContract->id }}
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Khởi tạo ngày: {{ $rentalContract->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <div>
            @if($rentalContract->status === 'pending')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                    Chờ xác nhận
                </span>
            @elseif($rentalContract->status === 'confirmed')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                    Đã xác nhận / Đang hiệu lực
                </span>
            @elseif($rentalContract->status === 'completed')
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    Hoàn thành chuyến đi
                </span>
            @else
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                    Hợp đồng đã hủy
                </span>
            @endif
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @php
        $latestPayment = $rentalContract->latestPayment;
        $isPaid = $latestPayment && $latestPayment->status === 'paid';
        $pMethod = $latestPayment ? $latestPayment->payment_method : 'cash';
    @endphp

    {{-- Điều kiện nhận xe: Phải thanh toán rồi mới được nhận xe --}}
    @if($rentalContract->status !== 'cancelled')
        @if(!$isPaid)
            <div class="mb-6 p-5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-300 text-amber-950 text-xs flex items-start space-x-3.5 shadow-2xs">
                <div class="space-y-1">
                    @if($pMethod === 'cash')
                        <strong class="font-extrabold text-sm text-amber-900 block">Quy định bàn giao xe: Thanh toán tiền mặt & xác nhận trước khi nhận xe</strong>
                        <p class="leading-relaxed">
                            Quý khách đã chọn <strong>Thanh toán tiền mặt</strong>. Vui lòng chuẩn bị sẵn số tiền <strong>{{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫</strong>. 
                            <span class="font-bold underline text-amber-950">Lưu ý bắt buộc:</span> Nhân viên giao xe phải thu tiền và cập nhật xác nhận "Đã thu tiền" trên hệ thống thì mới được phép bàn giao chìa khóa và xe cho quý khách.
                        </p>
                    @else
                        <strong class="font-extrabold text-sm text-amber-900 block">Quy định bàn giao xe: Cần thanh toán chuyển khoản trước khi nhận xe</strong>
                        <p class="leading-relaxed">
                            Theo quy định an toàn, quý khách cần hoàn tất thanh toán 100% tiền thuê trước khi nhận xe và chìa khóa. Quý khách vui lòng quét mã VietQR bên dưới để thanh toán chuyển khoản ngân hàng 24/7 trước khi nhân viên bàn giao xe.
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="mb-6 p-5 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 text-emerald-950 text-xs flex items-start space-x-3.5 shadow-2xs">
                <div class="space-y-1">
                    <strong class="font-extrabold text-sm text-emerald-900 block">
                        Đã thanh toán thành công ({{ $pMethod === 'cash' ? 'Tiền mặt đã thu' : 'Chuyển khoản VietQR' }}) - Đủ điều kiện nhận xe!
                    </strong>
                    <p class="leading-relaxed">
                        Đơn thuê của quý khách đã được hệ thống xác nhận thanh toán đầy đủ. Nhân viên sẽ tiến hành bàn giao xe và chìa khóa đúng thời gian đã hẹn. Vui lòng mang theo bản gốc CCCD và Giấy phép lái xe để làm thủ tục.
                    </p>
                </div>
            </div>
        @endif
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Cột trái: Thông tin xe --}}
        <div class="md:col-span-1">
            <div class="rounded-3xl bg-white p-6 shadow-xs border border-slate-200/80">
                <div class="h-44 rounded-2xl bg-slate-100 overflow-hidden mb-4 relative shadow-inner">
                    <img src="{{ $rentalContract->vehicle->image_url }}" alt="{{ $rentalContract->vehicle->name }}" 
                         class="w-full h-full object-cover">
                    <span class="absolute bottom-2 left-2 bg-slate-900/80 backdrop-blur-md px-2.5 py-0.5 rounded text-[11px] font-bold text-white">
                        {{ $rentalContract->vehicle->type }}
                    </span>
                </div>
                <h3 class="font-extrabold text-base text-slate-900">{{ $rentalContract->vehicle->name }}</h3>
                <div class="mt-3 text-xs text-slate-600 space-y-2 pt-3 border-t border-slate-100">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Biển số:</span>
                        <strong class="font-mono text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $rentalContract->vehicle->license_plate }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Đơn giá:</span>
                        <strong class="text-blue-600 font-bold">{{ number_format($rentalContract->vehicle->price_per_day, 0, ',', '.') }} ₫/ngày</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: Thông tin hợp đồng & chi phí --}}
        <div class="md:col-span-2">
            <div class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-6">

                <div>
                    <h3 class="text-base font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">
                        Lịch trình bàn giao & Hoàn trả xe
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-semibold block">Ngày nhận xe</span>
                            <span class="text-base font-bold text-slate-900 mt-1 block">
                                {{ $rentalContract->start_date->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-semibold block">Ngày trả xe</span>
                            <span class="text-base font-bold text-slate-900 mt-1 block">
                                {{ $rentalContract->end_date->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-base font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <span>Chi tiết thanh toán</span>
                        @php
                            $latestPayment = $rentalContract->latestPayment;
                            $paymentStatus = $latestPayment ? $latestPayment->status : 'pending';
                            $paymentMethod = $latestPayment ? $latestPayment->payment_method : 'cash';
                        @endphp
                        @if($paymentStatus === 'paid')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ✅ Đã thanh toán
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                ⏳ Chờ thanh toán
                            </span>
                        @endif
                    </h3>

                    <div class="space-y-3 text-sm text-slate-600">
                        @php
                            $days = \Carbon\Carbon::parse($rentalContract->start_date)->diffInDays(\Carbon\Carbon::parse($rentalContract->end_date)) + 1;
                        @endphp
                        <div class="flex justify-between">
                            <span>Số ngày thuê:</span>
                            <span class="font-semibold text-slate-800">{{ $days }} ngày</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Đơn giá ngày:</span>
                            <span class="font-semibold text-slate-800">{{ number_format($rentalContract->vehicle->price_per_day, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Hình thức thanh toán:</span>
                            <strong class="text-slate-900">
                                {{ $paymentMethod === 'cash' ? 'Tiền mặt' : 'Chuyển khoản ngân hàng (VietQR)' }}
                            </strong>
                        </div>
                        @if($latestPayment && $latestPayment->paid_at)
                            <div class="flex justify-between text-xs text-emerald-700">
                                <span>Thời gian thanh toán:</span>
                                <strong>{{ $latestPayment->paid_at->format('d/m/Y H:i') }}</strong>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-slate-200/80 flex justify-between items-baseline">
                            <span class="text-base font-bold text-slate-900">Tổng thanh toán:</span>
                            <span class="text-2xl font-extrabold text-blue-600">
                                {{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫
                            </span>
                        </div>
                    </div>

                    {{-- Khung Hướng dẫn thanh toán nếu chưa hoàn tất --}}
                    @if($paymentStatus !== 'paid' && $rentalContract->status !== 'cancelled')
                        @if($paymentMethod === 'cash')
                            {{-- Khung hướng dẫn trả tiền mặt --}}
                            <div class="mt-5 p-5 rounded-2xl bg-gradient-to-br from-amber-50 via-orange-50/40 to-slate-50 border-2 border-amber-300 space-y-3">
                                <div class="flex items-start space-x-3.5">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center text-xs font-black flex-shrink-0 shadow-md">
                                        TIỀN MẶT
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <h4 class="font-bold text-sm text-amber-950">Thanh toán tiền mặt</h4>
                                        <p class="text-slate-600 leading-relaxed">
                                            Số tiền quý khách cần chuẩn bị: 
                                            <strong class="text-rose-600 text-base font-extrabold block my-0.5">
                                                {{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫
                                            </strong>
                                        </p>
                                    </div>
                                </div>
                                <div class="p-3.5 bg-white/95 rounded-xl border border-amber-200 text-xs text-slate-700 space-y-1.5">
                                    <p class="font-bold text-amber-950">
                                        QUY TRÌNH BẮT BUỘC ĐỂ ĐƯỢC NHẬN XE:
                                    </p>
                                    <p>1. Quý khách thanh toán đúng số tiền mặt trên cho nhân viên giao xe.</p>
                                    <p>2. <strong class="text-rose-700 font-bold">Nhân viên sẽ cập nhật xác nhận "Đã thu tiền" trên hệ thống trước.</strong></p>
                                    <p>3. Khi hệ thống chuyển sang trạng thái <strong>"Đã thanh toán"</strong>, nhân viên mới bàn giao chìa khóa và phương tiện cho quý khách.</p>
                                </div>
                            </div>
                        @else
                            {{-- Khung Chuyển Khoản Ngân Hàng VietQR --}}
                            <div class="mt-5 p-5 rounded-2xl bg-gradient-to-br from-blue-50 via-indigo-50/40 to-slate-50 border border-blue-200">
                                <div class="flex flex-col sm:flex-row items-center gap-6">
                                    <div class="text-center flex-shrink-0">
                                        <img src="https://img.vietqr.io/image/MB-0988888888-compact2.png?amount={{ (int)$rentalContract->total_amount }}&addInfo=HD{{ $rentalContract->id }}" 
                                             alt="VietQR Hợp đồng #{{ $rentalContract->id }}" 
                                             class="w-40 h-40 rounded-xl bg-white p-2 border border-slate-200 shadow-sm mx-auto">
                                        <span class="text-[10px] text-slate-400 mt-1 block">Quét bằng App Ngân Hàng</span>
                                    </div>
                                    <div class="flex-1 space-y-2 text-xs text-slate-700 w-full">
                                        <div class="font-bold text-sm text-blue-900 mb-1">
                                            Quét mã VietQR để thanh toán:
                                        </div>
                                        <div class="flex justify-between border-b border-blue-100 pb-1.5">
                                            <span class="text-slate-500">Ngân hàng:</span>
                                            <strong class="text-slate-900">MB Bank (Quân Đội)</strong>
                                        </div>
                                        <div class="flex justify-between border-b border-blue-100 pb-1.5">
                                            <span class="text-slate-500">Số tài khoản:</span>
                                            <strong class="font-mono text-blue-700 font-bold text-sm">0988888888</strong>
                                        </div>
                                        <div class="flex justify-between border-b border-blue-100 pb-1.5">
                                            <span class="text-slate-500">Chủ tài khoản:</span>
                                            <strong class="text-slate-900 uppercase">CONG TY CHO THUE XE</strong>
                                        </div>
                                        <div class="flex justify-between border-b border-blue-100 pb-1.5">
                                            <span class="text-slate-500">Số tiền:</span>
                                            <strong class="text-rose-600 font-bold text-sm">
                                                {{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫
                                            </strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">Nội dung CK:</span>
                                            <strong class="font-mono text-slate-800 bg-white px-2 py-0.5 rounded border border-blue-200 font-bold">HD{{ $rentalContract->id }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                {{-- Hướng dẫn nhận xe --}}
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-2">
                    <p class="font-bold text-slate-800 text-sm">Lưu ý khi nhận xe:</p>
                    <p>• Vui lòng mang theo Căn cước công dân và Giấy phép lái xe bản gốc để đối chiếu khi nhận chìa khóa.</p>
                    <div class="flex items-center space-x-2 pt-1">
                        <img src="{{ asset('images/anh_khoa.png') }}" alt="Lê Nguyễn Anh Khoa" class="w-6 h-6 rounded-full object-cover border border-slate-300">
                        <p>Hotline hỗ trợ giao nhận xe 24/7: <a href="tel:0981632437" class="text-blue-600 font-bold hover:underline">0981632437 (Lê Nguyễn Anh Khoa)</a></p>
                    </div>
                </div>

                {{-- Thao tác hủy nếu pending --}}
                @if($rentalContract->status === 'pending')
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <p class="text-xs text-slate-400">Đơn đang chờ duyệt. Bạn có thể hủy nếu đổi ý.</p>
                        <form action="{{ route('customer.rentals.cancel', $rentalContract) }}" 
                              method="POST" 
                              onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn thuê xe này không?');">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition">
                                ❌ Hủy đơn đặt xe này
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>

    </div>

</div>
@endsection
