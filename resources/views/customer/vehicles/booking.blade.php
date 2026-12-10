@extends('layouts.app')

@section('title', 'Xác nhận đặt thuê xe - ' . $vehicle->name)

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('customer.vehicles.show', ['vehicle' => $vehicle, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
           class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center space-x-1">
            <span>← Quay lại thông tin chi tiết xe</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
            Xác Nhận Đặt Thuê Xe
        </h1>
        <p class="text-sm text-slate-500">
            Kiểm tra thông tin lịch trình, tùy chỉnh ngày trả xe và chọn phương thức thanh toán
        </p>
    </div>

    {{-- Error notification --}}
    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
            <p class="font-bold">Vui lòng kiểm tra lại thông tin đặt xe:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Cột trái: Tóm tắt thông tin xe & chi phí --}}
        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/80 sticky top-24">
                <div class="relative h-52 rounded-xl overflow-hidden mb-5 group border border-slate-100 shadow-sm bg-slate-100">
                    <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 left-3 text-white text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-900/70 backdrop-blur-sm flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-400 fill-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span>{{ number_format($vehicle->rating ?? 4.9, 1) }}</span>
                        <span class="text-slate-300">({{ $vehicle->review_count ?? 24 }} đánh giá)</span>
                    </div>
                    <div class="absolute top-3 right-3 bg-blue-600/90 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                        {{ $vehicle->type }}
                    </div>
                </div>

                <h2 class="text-xl font-bold text-slate-900">{{ $vehicle->name }}</h2>
                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-md">Biển số: <strong class="font-mono text-slate-900">{{ $vehicle->license_plate }}</strong></span>
                    <span class="text-emerald-700 font-medium bg-emerald-50 px-2.5 py-1 rounded-md inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Đã kiểm định an toàn</span>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Đơn giá theo ngày:</span>
                        <strong class="text-slate-900">{{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Thời gian thuê:</span>
                        <strong id="sidebarDays" class="text-slate-900 font-bold">{{ $numberOfDays }} ngày</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Bảo hiểm chuyến đi:</span>
                        <span class="text-emerald-600 font-semibold">Đã bao gồm</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Phụ phí phát sinh:</span>
                        <span class="text-emerald-600 font-semibold">0 ₫</span>
                    </div>
                </div>

                {{-- Quy định thanh toán trước khi nhận xe --}}
                <div class="mt-6 p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <div class="text-xs text-amber-900 leading-relaxed">
                        <strong class="font-bold text-amber-950 block mb-1">Quy định bàn giao xe:</strong>
                        Khách hàng phải <span class="font-bold underline text-amber-950">hoàn tất thanh toán</span> (chuyển khoản VietQR hoặc trả tiền mặt cho nhân viên) và <span class="font-bold text-amber-950">được hệ thống xác nhận thanh toán thành công</span> thì mới được nhận chìa khóa và bàn giao xe.
                    </div>
                </div>

                <div class="mt-3 p-3.5 rounded-xl bg-blue-50/70 border border-blue-100">
                    <div class="text-xs text-blue-800 leading-relaxed">
                        Đội ngũ CSKH sẽ liên hệ xác minh thông tin giấy phép lái xe và chuẩn bị xe giao tận nơi theo yêu cầu.
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: Form thông tin, Ngày trả xe & Thanh toán --}}
        <div class="lg:col-span-7">
            <div class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm border border-slate-200/80">
                <h3 class="text-lg font-bold text-slate-900 mb-6 pb-3 border-b border-slate-100 flex items-center justify-between">
                    <span>Hợp đồng & Lịch trình thuê</span>
                    <span class="text-xs font-normal text-slate-400">Bước 2/2</span>
                </h3>

                <form action="{{ route('customer.bookings.store') }}" method="POST" id="bookingForm">
                    @csrf
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                    <div class="space-y-6">
                        {{-- Khách hàng --}}
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Người thuê xe
                            </label>
                            <input type="text" value="{{ auth()->user()->name }} ({{ auth()->user()->email }})" disabled
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 font-semibold cursor-not-allowed">
                        </div>

                        {{-- Thông tin xác minh người thuê (Bắt buộc) --}}
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">
                                        Thông tin xác minh người thuê <span class="text-rose-500">*</span>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Bắt buộc nhập đầy đủ Số CCCD/CMND gắn chip, GPLX và Địa chỉ thường trú / hiện tại để đặt xe và lập hợp đồng.
                                    </p>
                                </div>
                                @if(auth()->user()->hasCompleteBookingProfile())
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">
                                        Đã xác minh hồ sơ
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                                        Cần bổ sung đầy đủ
                                    </span>
                                @endif
                            </div>

                            @unless(auth()->user()->hasCompleteBookingProfile())
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                                    Hồ sơ của bạn chưa đầy đủ. Vui lòng điền đủ 3 thông tin bên dưới; hệ thống sẽ tự động lưu vào hồ sơ cá nhân của bạn cho các lần đặt tiếp theo.
                                </div>
                            @endunless

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Số CCCD / CMND gắn chip <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="citizen_id" required minlength="9" maxlength="30"
                                           value="{{ old('citizen_id', auth()->user()->citizen_id) }}"
                                           placeholder="001202008888"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                    @error('citizen_id')
                                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                        Số Giấy phép lái xe (GPLX) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="driver_license" required minlength="6" maxlength="30"
                                           value="{{ old('driver_license', auth()->user()->driver_license) }}"
                                           placeholder="B2 - 790123456789"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                    @error('driver_license')
                                        <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Địa chỉ thường trú / hiện tại <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="address" required minlength="5" maxlength="255"
                                       value="{{ old('address', auth()->user()->address) }}"
                                       placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố..."
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                                @error('address')
                                    <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Lịch trình nhận/trả xe (Có thể sửa ngày trả xe) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                    Ngày nhận xe
                                </label>
                                <input type="date" 
                                       id="start_date" 
                                       name="start_date" 
                                       value="{{ $startDate }}" 
                                       readonly
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 cursor-not-allowed">
                                <span class="text-[11px] text-slate-400 mt-1 block">Ngày bắt đầu tính cước</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-blue-600 mb-1.5 flex items-center justify-between">
                                    <span>Ngày trả xe</span>
                                    <span class="text-[11px] font-normal text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full">Có thể chỉnh sửa</span>
                                </label>
                                <input type="date" 
                                       id="end_date" 
                                       name="end_date" 
                                       value="{{ $endDate }}" 
                                       min="{{ $startDate }}" 
                                       required
                                       class="w-full rounded-xl border-2 border-blue-400 bg-white px-4 py-3 text-sm font-bold text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 shadow-sm transition">
                                <span class="text-[11px] text-blue-600 font-medium mt-1 block">
                                    Thay đổi ngày trả để cập nhật chi phí tương ứng
                                </span>
                            </div>
                        </div>

                        {{-- Bảng tính chi phí động --}}
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200/80 space-y-3">
                            <div class="flex justify-between text-sm text-slate-600">
                                <span>Công thức tính:</span>
                                <span id="summaryFormula" class="font-semibold text-slate-800">
                                    {{ number_format($vehicle->price_per_day, 0, ',', '.') }} ₫ × {{ $numberOfDays }} ngày
                                </span>
                            </div>
                            <div class="pt-3 border-t border-slate-200 flex items-baseline justify-between">
                                <span class="text-base font-bold text-slate-900">Tổng thanh toán:</span>
                                <div class="text-right">
                                    <span id="summaryTotal" class="text-3xl font-extrabold text-blue-600">
                                        {{ number_format($totalAmount, 0, ',', '.') }} ₫
                                    </span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Đã bao gồm VAT & toàn bộ dịch vụ</span>
                                </div>
                            </div>
                        </div>

                        {{-- PHẦN CHỌN PHƯƠNG THỨC THANH TOÁN --}}
                        <div class="pt-2">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-bold uppercase tracking-wider text-slate-800">
                                    Phương thức thanh toán
                                </h4>
                                <span class="text-xs font-semibold text-slate-500">
                                    Chọn 1 trong 2 phương thức
                                </span>
                            </div>

                            {{-- Radio options: VietQR & Tiền mặt --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                                <label id="label_bank_transfer" 
                                       class="relative flex items-center p-4 rounded-2xl border-2 border-blue-600 bg-blue-50/40 cursor-pointer transition shadow-2xs hover:border-blue-500">
                                    <input type="radio" 
                                       name="payment_method" 
                                       value="bank_transfer" 
                                       checked 
                                       onchange="togglePaymentMethod(this.value)"
                                       class="text-blue-600 focus:ring-blue-500 h-4 w-4">
                                    <div class="ml-3">
                                        <span class="block text-xs font-bold text-slate-900">Chuyển khoản VietQR</span>
                                        <span class="block text-[11px] text-slate-500">Quét mã QR qua mọi App Ngân hàng</span>
                                    </div>
                                </label>

                                <label id="label_cash" 
                                       class="relative flex items-center p-4 rounded-2xl border-2 border-slate-200 bg-white cursor-pointer transition shadow-2xs hover:border-blue-300">
                                    <input type="radio" 
                                       name="payment_method" 
                                       value="cash" 
                                       onchange="togglePaymentMethod(this.value)"
                                       class="text-blue-600 focus:ring-blue-500 h-4 w-4">
                                    <div class="ml-3">
                                        <span class="block text-xs font-bold text-slate-900">Tiền mặt</span>
                                        <span class="block text-[11px] text-slate-500">Thanh toán trực tiếp cho nhân viên</span>
                                    </div>
                                </label>
                            </div>

                            {{-- Khung 1: Chuyển khoản VietQR (Mặc định) --}}
                            <div id="bankTransferBox" class="p-5 sm:p-6 rounded-2xl bg-gradient-to-br from-blue-50/90 via-indigo-50/40 to-slate-50 border-2 border-blue-200 shadow-sm transition">
                                <div class="text-center sm:text-left flex flex-col sm:flex-row items-center gap-6">
                                    <div class="flex-shrink-0 text-center">
                                        <img id="vietqrImage" 
                                             src="https://img.vietqr.io/image/MB-0988888888-compact2.png?amount={{ (int)$totalAmount }}&addInfo=THUEXE%20{{ urlencode($vehicle->license_plate) }}" 
                                             alt="Mã VietQR Chuyển Khoản" 
                                             class="w-44 h-44 rounded-xl bg-white p-2.5 border border-slate-200 shadow-md mx-auto">
                                        <span class="text-[11px] font-semibold text-slate-500 mt-2 block">
                                            Quét bằng mọi App Ngân hàng
                                        </span>
                                    </div>

                                    <div class="flex-1 space-y-2.5 text-xs text-slate-700 w-full">
                                        <div class="font-bold text-sm text-blue-900 mb-2">
                                            Thông tin chuyển khoản thanh toán:
                                        </div>
                                        <div class="flex justify-between items-center border-b border-blue-100 pb-2">
                                            <span class="text-slate-500">Ngân hàng:</span>
                                            <strong class="text-slate-900 font-bold">MB Bank (Quân Đội)</strong>
                                        </div>
                                        <div class="flex justify-between items-center border-b border-blue-100 pb-2">
                                            <span class="text-slate-500">Số tài khoản:</span>
                                            <strong class="font-mono text-blue-700 font-extrabold text-base tracking-wider">0988888888</strong>
                                        </div>
                                        <div class="flex justify-between items-center border-b border-blue-100 pb-2">
                                            <span class="text-slate-500">Chủ tài khoản:</span>
                                            <strong class="text-slate-900 uppercase font-bold">CONG TY CHO THUE XE</strong>
                                        </div>
                                        <div class="flex justify-between items-center border-b border-blue-100 pb-2">
                                            <span class="text-slate-500">Số tiền:</span>
                                            <strong id="qrTotalDisplay" class="font-extrabold text-rose-600 text-base">
                                                {{ number_format($totalAmount, 0, ',', '.') }} ₫
                                            </strong>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-slate-500">Nội dung CK:</span>
                                            <strong class="font-mono bg-blue-100/80 text-blue-900 px-2 py-0.5 rounded font-bold">THUEXE {{ $vehicle->license_plate }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-blue-200/60 text-[11px] text-blue-800">
                                    Vui lòng hoàn tất chuyển khoản trước giờ nhận xe để nhân viên kiểm tra xác nhận và bàn giao chìa khóa.
                                </div>
                            </div>

                            {{-- Khung 2: Tiền mặt (Ẩn ban đầu) --}}
                            <div id="cashBox" class="hidden p-5 sm:p-6 rounded-2xl bg-gradient-to-br from-amber-50/90 via-orange-50/40 to-slate-50 border-2 border-amber-300 shadow-sm space-y-4 transition">
                                <div class="flex items-start space-x-3.5">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                                    </div>
                                    <div class="space-y-1">
                                        <h5 class="text-sm font-bold text-amber-950">Quy định thanh toán tiền mặt</h5>
                                        <p class="text-xs text-amber-900 leading-relaxed">
                                            Quý khách đã chọn phương thức trả tiền mặt trực tiếp cho nhân viên giao xe. Số tiền cần chuẩn bị:
                                        </p>
                                        <div class="mt-1">
                                            <span id="cashTotalDisplay" class="text-2xl font-black text-rose-600">
                                                {{ number_format($totalAmount, 0, ',', '.') }} ₫
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-4 rounded-xl bg-white/90 border border-amber-200 text-xs text-slate-700 space-y-2.5">
                                    <div class="font-bold text-amber-950 text-xs uppercase tracking-wide">
                                        ĐIỀU KIỆN NHẬN XE BẮT BUỘC:
                                    </div>
                                    <ul class="space-y-2">
                                        <li class="flex items-start space-x-2">
                                            <span class="text-emerald-600 font-bold">1.</span>
                                            <span>Quý khách thanh toán đúng số tiền trên bằng tiền mặt cho nhân viên bàn giao xe.</span>
                                        </li>
                                        <li class="flex items-start space-x-2">
                                            <span class="text-emerald-600 font-bold">2.</span>
                                            <span><strong class="text-rose-700 font-bold">Nhân viên phải cập nhật trạng thái "ĐÃ THU TIỀN" trên hệ thống trước.</strong></span>
                                        </li>
                                        <li class="flex items-start space-x-2">
                                            <span class="text-emerald-600 font-bold">3.</span>
                                            <span>Sau khi hệ thống xác nhận thanh toán thành công, nhân viên mới được phép bàn giao chìa khóa và xe cho quý khách.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="text-[11px] text-amber-800">
                                    Quý khách sẽ được ký biên bản bàn giao xe và nhận phiếu xác nhận thanh toán ngay sau khi hoàn tất.
                                </div>
                            </div>
                        </div>

                        {{-- Cam kết điều khoản --}}
                        <div class="flex items-start space-x-2 text-xs text-slate-500 pt-2">
                            <input type="checkbox" id="terms" required checked class="mt-0.5 rounded text-blue-600 focus:ring-blue-500">
                            <label for="terms">
                                Tôi cam kết xuất trình đầy đủ Giấy phép lái xe và CCCD gốc khi nhận xe, tuân thủ đúng nội quy thuê xe của hệ thống.
                            </label>
                        </div>

                        {{-- Submit button --}}
                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-base shadow-lg shadow-emerald-600/20 transition flex items-center justify-center">
                                <span>Xác nhận & Gửi yêu cầu đặt xe</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>

<script>
    const pricePerDay = {{ (float)$vehicle->price_per_day }};
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const summaryFormula = document.getElementById('summaryFormula');
    const summaryTotal = document.getElementById('summaryTotal');
    const sidebarDays = document.getElementById('sidebarDays');
    const qrTotalDisplay = document.getElementById('qrTotalDisplay');
    const cashTotalDisplay = document.getElementById('cashTotalDisplay');
    const vietqrImage = document.getElementById('vietqrImage');
    const licensePlate = "{{ $vehicle->license_plate }}";

    // Toggle Payment Method Box
    function togglePaymentMethod(method) {
        const bankBox = document.getElementById('bankTransferBox');
        const cashBox = document.getElementById('cashBox');
        const labelBank = document.getElementById('label_bank_transfer');
        const labelCash = document.getElementById('label_cash');

        if (method === 'cash') {
            bankBox.classList.add('hidden');
            cashBox.classList.remove('hidden');
            labelCash.classList.add('border-blue-600', 'bg-blue-50/40');
            labelCash.classList.remove('border-slate-200', 'bg-white');
            labelBank.classList.remove('border-blue-600', 'bg-blue-50/40');
            labelBank.classList.add('border-slate-200', 'bg-white');
        } else {
            cashBox.classList.add('hidden');
            bankBox.classList.remove('hidden');
            labelBank.classList.add('border-blue-600', 'bg-blue-50/40');
            labelBank.classList.remove('border-slate-200', 'bg-white');
            labelCash.classList.remove('border-blue-600', 'bg-blue-50/40');
            labelCash.classList.add('border-slate-200', 'bg-white');
        }
    }

    // Recalculate days and price when return date changes
    function recalculateReturnDate() {
        const startVal = startDateInput.value;
        const endVal = endDateInput.value;

        if (!startVal || !endVal) return;

        const start = new Date(startVal);
        const end = new Date(endVal);

        if (end < start) {
            alert('Ngày trả xe không thể trước ngày nhận xe.');
            endDateInput.value = startVal;
            return recalculateReturnDate();
        }

        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        const total = diffDays * pricePerDay;
        const formattedTotal = new Intl.NumberFormat('vi-VN').format(total) + ' ₫';
        const formattedPrice = new Intl.NumberFormat('vi-VN').format(pricePerDay) + ' ₫';

        // Update UI
        if (sidebarDays) sidebarDays.innerText = diffDays + ' ngày';
        if (summaryFormula) summaryFormula.innerText = formattedPrice + ' × ' + diffDays + ' ngày';
        if (summaryTotal) summaryTotal.innerText = formattedTotal;
        if (qrTotalDisplay) qrTotalDisplay.innerText = formattedTotal;
        if (cashTotalDisplay) cashTotalDisplay.innerText = formattedTotal;

        // Update QR Code Image
        if (vietqrImage) {
            vietqrImage.src = `https://img.vietqr.io/image/MB-0988888888-compact2.png?amount=${total}&addInfo=THUEXE%20${encodeURIComponent(licensePlate)}`;
        }
    }

    endDateInput.addEventListener('change', recalculateReturnDate);
</script>
@endsection