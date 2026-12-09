@extends('layouts.app')

@section('title', 'Chi tiết hợp đồng')

@section('content')

<div class="mx-auto max-w-4xl">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Chi tiết hợp đồng
            </h1>

            <p class="text-gray-500">
                Hợp đồng #{{ $rentalContract->id }}
            </p>

        </div>


        <a
            href="{{ route('admin.rental-contracts.index') }}"
            class="rounded-lg bg-gray-700 px-4 py-2 text-white"
        >
            ← Quay lại
        </a>

    </div>


    {{-- Thông báo --}}
    @if(session('success'))

        <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">

            {{ session('error') }}

        </div>

    @endif


    <div class="grid gap-6 md:grid-cols-2">

        {{-- Khách hàng --}}
        <div class="rounded-xl border bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-xl font-bold">
                Thông tin khách hàng
            </h2>

            <div class="space-y-3">

                <p>
                    <strong>Họ tên:</strong>
                    {{ $rentalContract->user->name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $rentalContract->user->email }}
                </p>

            </div>

        </div>


        {{-- Xe --}}
        <div class="rounded-xl border bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-xl font-bold">
                Thông tin xe
            </h2>

            <div class="space-y-3">

                <p>
                    <strong>Tên xe:</strong>
                    {{ $rentalContract->vehicle->name }}
                </p>

                <p>
                    <strong>Loại:</strong>
                    {{ $rentalContract->vehicle->type }}
                </p>

                <p>
                    <strong>Biển số:</strong>
                    {{ $rentalContract->vehicle->license_plate }}
                </p>

                <p>
                    <strong>Giá/ngày:</strong>

                    {{ number_format(
                        $rentalContract->vehicle->price_per_day,
                        0,
                        ',',
                        '.'
                    ) }}

                    ₫

                </p>

            </div>

        </div>


        {{-- Thời gian --}}
        <div class="rounded-xl border bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-xl font-bold">
                Thời gian thuê
            </h2>

            <div class="space-y-3">

                <p>
                    <strong>Ngày nhận:</strong>

                    {{ $rentalContract->start_date->format('d/m/Y') }}

                </p>

                <p>
                    <strong>Ngày trả:</strong>

                    {{ $rentalContract->end_date->format('d/m/Y') }}

                </p>

            </div>

        </div>


        {{-- Thanh toán --}}
        <div class="rounded-xl border bg-white p-6 shadow-sm">

            <h2 class="mb-4 text-xl font-bold flex items-center justify-between">
                <span>Thanh toán</span>
                @php
                    $payment = $rentalContract->latestPayment;
                    $payStatus = $payment ? $payment->status : 'pending';
                    $payMethod = $payment ? $payment->payment_method : 'cash';
                @endphp
                @if($payStatus === 'paid')
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                        Đã thanh toán
                    </span>
                @else
                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-700">
                        Chờ thanh toán
                    </span>
                @endif
            </h2>

            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex justify-between">
                    <span>Tổng tiền:</span>
                    <strong class="text-2xl font-bold text-blue-600">
                        {{ number_format(
                            $rentalContract->total_amount,
                            0,
                            ',',
                            '.'
                        ) }} ₫
                    </strong>
                </div>

                <div class="flex justify-between">
                    <span>Hình thức:</span>
                    <strong class="text-gray-900">
                        {{ $payMethod === 'cash' ? 'Tiền mặt' : 'Chuyển khoản (VietQR)' }}
                    </strong>
                </div>

                @if($payment && $payment->paid_at)
                    <div class="flex justify-between text-xs text-green-700">
                        <span>Đã thu tiền lúc:</span>
                        <strong>{{ $payment->paid_at->format('d/m/Y H:i') }}</strong>
                    </div>
                @endif
            </div>

            {{-- Thao tác cập nhật thanh toán --}}
            <div class="mt-4 pt-3 border-t">
                @if($payStatus === 'pending')
                    <form action="{{ route('admin.rental-contracts.payment.update', $rentalContract) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="paid">
                        <button type="submit" 
                                class="w-full rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-3 text-xs shadow-sm transition"
                                onclick="return confirm('Xác nhận khách đã thanh toán số tiền này?');">
                            ✓ Xác nhận đã thu tiền
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.rental-contracts.payment.update', $rentalContract) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="pending">
                        <button type="submit" 
                                class="w-full rounded-lg border border-gray-300 hover:bg-gray-100 text-gray-600 font-semibold py-2 px-3 text-xs transition"
                                onclick="return confirm('Chuyển trạng thái thanh toán về Chờ thanh toán?');">
                            ↩ Đổi về Chờ thanh toán
                        </button>
                    </form>
                @endif
            </div>

        </div>

    </div>


    {{-- Trạng thái --}}
    <div class="mt-6 rounded-xl border bg-white p-6 shadow-sm">

        <h2 class="mb-4 text-xl font-bold">
            Trạng thái hợp đồng
        </h2>


        @if($rentalContract->status === 'pending')

            <span class="rounded-full bg-yellow-100 px-4 py-2 text-yellow-700">
                Chờ xác nhận
            </span>

        @elseif($rentalContract->status === 'confirmed')

            <span class="rounded-full bg-blue-100 px-4 py-2 text-blue-700">
                Đã xác nhận
            </span>

        @elseif($rentalContract->status === 'completed')

            <span class="rounded-full bg-green-100 px-4 py-2 text-green-700">
                Đã hoàn thành
            </span>

        @else

            <span class="rounded-full bg-red-100 px-4 py-2 text-red-700">
                Đã hủy
            </span>

        @endif

    </div>


    {{-- Nút xử lý --}}
    <div class="mt-6 flex flex-wrap gap-3">

        @if($rentalContract->status === 'pending')

            @if($payStatus !== 'paid')
                @if($payMethod === 'cash')
                    <div class="w-full mb-3 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs">
                        <strong class="font-bold flex items-center space-x-1.5 text-sm mb-1 text-amber-800">
                            <span>Khách hàng chọn: THANH TOÁN TIỀN MẶT</span>
                        </strong>
                        <p>Quy định an toàn bắt buộc: Bạn phải nhận đủ <strong>{{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫</strong> tiền mặt từ khách hàng trước khi bàn giao xe. Nhấn nút dưới đây để xác nhận đã thu tiền và bàn giao xe.</p>
                    </div>

                    {{-- Nút Xác nhận đã thu tiền mặt & Bàn giao xe --}}
                    <form action="{{ route('admin.rental-contracts.confirm', $rentalContract) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="confirm_with_payment" value="1">
                        <button type="submit" 
                                class="rounded-xl bg-amber-600 hover:bg-amber-700 px-5 py-3 font-bold text-white shadow-sm transition flex items-center space-x-2 text-sm"
                                onclick="return confirm('XÁC NHẬN: Bạn đã kiểm tra và nhận đủ {{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫ TIỀN MẶT từ khách hàng để bàn giao xe?');">
                            <span>Đã thu đủ tiền mặt & Bàn giao xe</span>
                        </button>
                    </form>
                @else
                    <div class="w-full mb-3 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs">
                        <strong class="font-bold flex items-center space-x-1.5 text-sm mb-1 text-blue-800">
                            <span>Khách hàng chọn: CHUYỂN KHOẢN (VIETQR)</span>
                        </strong>
                        <p>Theo quy định: Khách hàng phải thanh toán đầy đủ qua chuyển khoản VietQR trước khi nhận xe. Bạn có thể kiểm tra biến động tài khoản và chọn <strong>"Đã nhận chuyển khoản & Bàn giao xe"</strong>.</p>
                    </div>

                    {{-- Nút Xác nhận chuyển khoản & Bàn giao xe --}}
                    <form action="{{ route('admin.rental-contracts.confirm', $rentalContract) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="confirm_with_payment" value="1">
                        <button type="submit" 
                                class="rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-3 font-bold text-white shadow-sm transition flex items-center space-x-2 text-sm"
                                onclick="return confirm('Xác nhận đã kiểm tra tài khoản nhận đủ {{ number_format($rentalContract->total_amount, 0, ',', '.') }} ₫ và bàn giao chìa khóa xe cho khách?');">
                            <span>Đã nhận chuyển khoản & Bàn giao xe</span>
                        </button>
                    </form>
                @endif
            @else
                <form
                    action="{{ route(
                        'admin.rental-contracts.confirm',
                        $rentalContract
                    ) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-3 font-bold text-white shadow-sm transition flex items-center space-x-2 text-sm"
                        onclick="return confirm('Khách hàng đã thanh toán. Xác nhận bàn giao xe ngay?');"
                    >
                        <span>Xác nhận bàn giao xe cho khách</span>
                    </button>
                </form>
            @endif

        @endif


        @if($rentalContract->status === 'confirmed')

            <form
                action="{{ route(
                    'admin.rental-contracts.complete',
                    $rentalContract
                ) }}"
                method="POST"
            >

                @csrf
                @method('PATCH')

                <button
                    class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white"
                    onclick="return confirm('Xác nhận khách đã trả xe?')"
                >
                    Xác nhận đã trả xe
                </button>

            </form>

        @endif


        @if(
            $rentalContract->status === 'pending' ||
            $rentalContract->status === 'confirmed'
        )

            <form
                action="{{ route(
                    'admin.rental-contracts.cancel',
                    $rentalContract
                ) }}"
                method="POST"
            >

                @csrf
                @method('PATCH')

                <button
                    class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white"
                    onclick="return confirm('Bạn có chắc muốn hủy hợp đồng?')"
                >
                    Hủy hợp đồng
                </button>

            </form>

        @endif

    </div>

</div>

@endsection