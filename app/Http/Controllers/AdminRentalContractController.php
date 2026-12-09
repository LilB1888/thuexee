<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RentalContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRentalContractController extends Controller
{
    /**
     * Danh sách hợp đồng
     */
    public function index()
    {
        $contracts = RentalContract::with([
            'user',
            'vehicle',
            'latestPayment',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.rental-contracts.index',
            compact('contracts')
        );
    }

    /**
     * Xem chi tiết hợp đồng
     */
    public function show(RentalContract $rentalContract)
    {
        $rentalContract->load([
            'user',
            'vehicle',
            'payments',
            'latestPayment',
        ]);

        return view(
            'admin.rental-contracts.show',
            compact('rentalContract')
        );
    }

    /**
     * Xác nhận hợp đồng
     */
    public function confirm(RentalContract $rentalContract)
    {
        // Chỉ được xác nhận hợp đồng đang chờ
        if ($rentalContract->status !== 'pending') {
            return back()->with(
                'error',
                'Chỉ có thể xác nhận hợp đồng đang chờ.'
            );
        }

        // Kiểm tra lại lịch xe
        $isBooked = RentalContract::where(
            'vehicle_id',
            $rentalContract->vehicle_id
        )
            ->where('id', '!=', $rentalContract->id)
            ->whereIn('status', [
                'confirmed',
                'pending',
            ])
            ->where(
                'start_date',
                '<=',
                $rentalContract->end_date
            )
            ->where(
                'end_date',
                '>=',
                $rentalContract->start_date
            )
            ->exists();

        if ($isBooked) {
            return back()->with(
                'error',
                'Xe đã có hợp đồng khác trong khoảng thời gian này.'
            );
        }

        // Quy định: Phải thanh toán rồi mới được nhận xe
        $payment = $rentalContract->latestPayment;
        $confirmWithPayment = request()->boolean('confirm_with_payment');

        if (! $payment || $payment->status !== 'paid') {
            if ($confirmWithPayment) {
                // Admin xác nhận đã thu tiền trực tiếp tại quầy và bàn giao xe
                if (! $payment) {
                    Payment::create([
                        'rental_contract_id' => $rentalContract->id,
                        'amount' => $rentalContract->total_amount,
                        'payment_method' => 'cash',
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                } else {
                    $payment->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }
            } else {
                return back()->with(
                    'error',
                    'Không thể bàn giao xe! Quy định: Khách hàng phải thanh toán đầy đủ trước khi nhận xe.'
                );
            }
        }

        DB::transaction(function () use ($rentalContract) {

            // Xác nhận hợp đồng
            $rentalContract->update([
                'status' => 'confirmed',
            ]);

            // Cập nhật xe sang trạng thái đang thuê
            $rentalContract->vehicle->update([
                'status' => 'rented',
            ]);
        });

        return redirect()
            ->route('admin.rental-contracts.index')
            ->with(
                'success',
                'Đã xác nhận thanh toán và bàn giao xe cho khách hàng thành công.'
            );
    }

    /**
     * Hủy hợp đồng
     */
    public function cancel(RentalContract $rentalContract)
    {
        if (! in_array(
            $rentalContract->status,
            ['pending', 'confirmed']
        )) {
            return back()->with(
                'error',
                'Không thể hủy hợp đồng này.'
            );
        }

        DB::transaction(function () use ($rentalContract) {

            $rentalContract->update([
                'status' => 'cancelled',
            ]);

            // Nếu xe đang rented thì đưa về available
            if ($rentalContract->vehicle->status === 'rented') {

                $rentalContract->vehicle->update([
                    'status' => 'available',
                ]);
            }
        });

        return redirect()
            ->route('admin.rental-contracts.index')
            ->with(
                'success',
                'Đã hủy hợp đồng.'
            );
    }

    /**
     * Xác nhận khách đã trả xe
     */
    public function complete(RentalContract $rentalContract)
    {
        if ($rentalContract->status !== 'confirmed') {
            return back()->with(
                'error',
                'Chỉ có thể hoàn thành hợp đồng đã xác nhận.'
            );
        }

        DB::transaction(function () use ($rentalContract) {

            // Hoàn thành hợp đồng
            $rentalContract->update([
                'status' => 'completed',
            ]);

            // Xe trở lại trạng thái có sẵn
            $rentalContract->vehicle->update([
                'status' => 'available',
            ]);
        });

        return redirect()
            ->route('admin.rental-contracts.index')
            ->with(
                'success',
                'Đã xác nhận trả xe. Xe hiện đã sẵn sàng cho thuê.'
            );
    }

    /**
     * Cập nhật trạng thái thanh toán của hợp đồng
     */
    public function updatePayment(RentalContract $rentalContract, Request $request)
    {
        $status = $request->input('status', 'paid');
        if (! in_array($status, ['pending', 'paid'])) {
            return back()->with('error', 'Trạng thái thanh toán không hợp lệ.');
        }

        $payment = $rentalContract->latestPayment;

        if (! $payment) {
            Payment::create([
                'rental_contract_id' => $rentalContract->id,
                'amount' => $rentalContract->total_amount,
                'payment_method' => $request->input('payment_method', 'cash'),
                'status' => $status,
                'paid_at' => $status === 'paid' ? now() : null,
            ]);
        } else {
            $payment->update([
                'status' => $status,
                'paid_at' => $status === 'paid' ? now() : null,
            ]);
        }

        $message = $status === 'paid'
            ? 'Đã xác nhận thanh toán thành công cho hợp đồng #'.$rentalContract->id
            : 'Đã chuyển trạng thái thanh toán về: Chờ thanh toán.';

        return back()->with('success', $message);
    }
}
