@extends('layouts.app')

@section('title', 'Quản lý hợp đồng thuê')

@section('content')

<div class="mx-auto max-w-7xl">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Quản lý hợp đồng thuê
            </h1>

            <p class="mt-1 text-gray-500">
                Theo dõi và xử lý các đơn thuê xe của khách hàng.
            </p>
        </div>

    </div>


    {{-- Thông báo thành công --}}
    @if(session('success'))

        <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">

            {{ session('success') }}

        </div>

    @endif


    {{-- Thông báo lỗi --}}
    @if(session('error'))

        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">

            {{ session('error') }}

        </div>

    @endif


    {{-- Bảng --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-100">

                <tr>

                    <th class="px-6 py-4">
                        Khách hàng
                    </th>

                    <th class="px-6 py-4">
                        Xe
                    </th>

                    <th class="px-6 py-4">
                        Thời gian thuê
                    </th>

                    <th class="px-6 py-4">
                        Tổng tiền
                    </th>

                    <th class="px-6 py-4">
                        Thanh toán
                    </th>

                    <th class="px-6 py-4">
                        Trạng thái
                    </th>

                    <th class="px-6 py-4">
                        Thao tác
                    </th>

                </tr>

                </thead>


                <tbody class="divide-y">

                @forelse($contracts as $contract)

                    <tr class="hover:bg-gray-50">

                        {{-- Khách hàng --}}
                        <td class="px-6 py-4">

                            <div class="font-semibold text-gray-800">
                                {{ $contract->user->name }}
                            </div>

                            <div class="text-sm text-gray-500">
                                {{ $contract->user->email }}
                            </div>

                        </td>


                        {{-- Xe --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $contract->vehicle->image_url }}" alt="{{ $contract->vehicle->name }}" class="w-12 h-10 object-cover rounded-lg border border-slate-200 flex-shrink-0 shadow-xs">
                                <div>
                                    <div class="font-semibold text-slate-900">
                                        {{ $contract->vehicle->name }}
                                    </div>
                                    <div class="text-xs text-slate-500 font-mono">
                                        {{ $contract->vehicle->license_plate }}
                                    </div>
                                </div>
                            </div>
                        </td>


                        {{-- Ngày --}}
                        <td class="px-6 py-4">

                            <div>
                                {{ $contract->start_date->format('d/m/Y') }}
                            </div>

                            <div class="text-sm text-gray-500">
                                đến
                                {{ $contract->end_date->format('d/m/Y') }}
                            </div>

                        </td>


                        {{-- Tổng tiền --}}
                        <td class="px-6 py-4 font-semibold">

                            {{ number_format(
                                $contract->total_amount,
                                0,
                                ',',
                                '.'
                            ) }}

                            ₫

                        </td>

                        {{-- Thanh toán --}}
                        <td class="px-6 py-4">
                            @php
                                $p = $contract->latestPayment;
                                $pStatus = $p ? $p->status : 'pending';
                                $pMethod = $p ? $p->payment_method : 'bank_transfer';
                            @endphp
                            <div class="text-xs font-semibold text-gray-700">
                                {{ $pMethod === 'cash' ? 'Tiền mặt' : 'VietQR' }}
                            </div>
                            <div class="mt-1">
                                @if($pStatus === 'paid')
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">
                                        Đã thanh toán
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-semibold text-yellow-800">
                                        Chờ thanh toán
                                    </span>
                                @endif
                            </div>
                        </td>

                        {{-- Trạng thái --}}
                        <td class="px-6 py-4">

                            @if($contract->status === 'pending')

                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-700">
                                    Chờ xác nhận
                                </span>

                            @elseif($contract->status === 'confirmed')

                                <span class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700">
                                    Đã xác nhận
                                </span>

                            @elseif($contract->status === 'completed')

                                <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700">
                                    Đã hoàn thành
                                </span>

                            @elseif($contract->status === 'cancelled')

                                <span class="rounded-full bg-red-100 px-3 py-1 text-sm text-red-700">
                                    Đã hủy
                                </span>

                            @endif

                        </td>


                        {{-- Thao tác --}}
                        <td class="px-6 py-4">

                            <div class="flex flex-wrap gap-2">

                                {{-- Xem --}}
                                <a
                                    href="{{ route(
                                        'admin.rental-contracts.show',
                                        $contract
                                    ) }}"
                                    class="rounded bg-gray-700 px-3 py-2 text-sm text-white"
                                >
                                    Xem
                                </a>


                                {{-- Xác nhận --}}
                                @if($contract->status === 'pending')

                                    <form
                                        action="{{ route(
                                            'admin.rental-contracts.confirm',
                                            $contract
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded bg-blue-600 px-3 py-2 text-sm text-white"
                                            onclick="return confirm('Xác nhận hợp đồng này?')"
                                        >
                                            Xác nhận
                                        </button>

                                    </form>

                                @endif


                                {{-- Hoàn thành --}}
                                @if($contract->status === 'confirmed')

                                    <form
                                        action="{{ route(
                                            'admin.rental-contracts.complete',
                                            $contract
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded bg-green-600 px-3 py-2 text-sm text-white"
                                            onclick="return confirm('Xác nhận khách đã trả xe?')"
                                        >
                                            Đã trả xe
                                        </button>

                                    </form>

                                @endif


                                {{-- Hủy --}}
                                @if(
                                    $contract->status === 'pending' ||
                                    $contract->status === 'confirmed'
                                )

                                    <form
                                        action="{{ route(
                                            'admin.rental-contracts.cancel',
                                            $contract
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded bg-red-600 px-3 py-2 text-sm text-white"
                                            onclick="return confirm('Bạn có chắc muốn hủy hợp đồng này?')"
                                        >
                                            Hủy
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="px-6 py-12 text-center text-gray-500"
                        >

                            Chưa có hợp đồng thuê xe.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="border-t p-4">

            {{ $contracts->links() }}

        </div>

    </div>

</div>

@endsection