<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RentalContract;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerController extends Controller
{
    /**
     * Dashboard khách hàng
     */
    public function dashboard()
    {
        $userId = Auth::id();

        // Thống kê cá nhân
        $pendingCount = RentalContract::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $confirmedCount = RentalContract::where('user_id', $userId)
            ->where('status', 'confirmed')
            ->count();

        $completedCount = RentalContract::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $totalSpent = RentalContract::where('user_id', $userId)
            ->whereIn('status', ['confirmed', 'completed'])
            ->sum('total_amount');

        // Danh sách đơn đặt gần đây (3 đơn mới nhất)
        $recentRentals = RentalContract::with('vehicle')
            ->where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        // Danh sách xe nổi bật có sẵn để thuê
        $featuredVehicles = Vehicle::where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        return view('customer.dashboard', compact(
            'pendingCount',
            'confirmedCount',
            'completedCount',
            'totalSpent',
            'recentRentals',
            'featuredVehicles'
        ));
    }

    /**
     * Tìm xe & lọc xe (Ngày nhận/trả là tùy chọn)
     */
    public function searchVehicles(Request $request)
    {
        $request->validate([
            'start_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'keyword' => 'nullable|string|max:100',
            'type' => 'nullable|string|max:50',
            'sort' => 'nullable|string|in:price_asc,price_desc,latest',
        ], [
            'start_date.after_or_equal' => 'Ngày nhận xe không được ở quá khứ.',
            'end_date.after_or_equal' => 'Ngày trả xe phải sau hoặc bằng ngày nhận xe.',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $keyword = $request->keyword;
        $type = $request->type;
        $sort = $request->sort ?? 'price_asc';

        // Lấy danh sách các loại xe để hiển thị bộ lọc
        $availableTypes = Vehicle::select('type')->distinct()->pluck('type');

        $query = Vehicle::where('status', '!=', 'maintenance');

        // Lọc theo khoảng ngày nếu người dùng chọn ngày
        if ($startDate && $endDate) {
            $query->whereDoesntHave('rentalContracts', function ($q) use ($startDate, $endDate) {
                $q->whereIn('status', ['pending', 'confirmed'])
                    ->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
            });
        }

        // Lọc theo từ khóa tìm kiếm (tên xe, biển số hoặc mã số phương tiện)
        if ($keyword) {
            $query->searchKeyword($keyword);
        }

        // Lọc theo loại xe
        if ($type) {
            if ($type === 'Khác' || $type === 'khac') {
                $query->where(function ($q) {
                    $q->where('type', 'like', '%Khác%')
                        ->orWhere(function ($sub) {
                            $sub->where('type', 'not like', '%Sedan%')
                                ->where('type', 'not like', '%SUV%')
                                ->where('type', 'not like', '%7 chỗ%')
                                ->where('type', 'not like', '%MPV%')
                                ->where('type', 'not like', '%điện%');
                        });
                });
            } else {
                $query->where('type', 'like', "%{$type}%");
            }
        }

        // Sắp xếp
        if ($sort === 'price_desc') {
            $query->orderByDesc('price_per_day');
        } elseif ($sort === 'latest') {
            $query->latest();
        } else {
            $query->orderBy('price_per_day');
        }

        $vehicles = $query->paginate(9)->withQueryString();

        return view('customer.vehicles.search', compact(
            'vehicles',
            'startDate',
            'endDate',
            'keyword',
            'type',
            'sort',
            'availableTypes'
        ));
    }

    /**
     * Chi tiết xe trước khi xác nhận đặt xe
     */
    public function showVehicle(Request $request, Vehicle $vehicle)
    {
        $startDate = $request->query('start_date', Carbon::today()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->addDay()->toDateString());

        // Đảm bảo ngày kết thúc >= ngày bắt đầu
        if (Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
            $endDate = $startDate;
        }

        $numberOfDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $totalAmount = $numberOfDays * $vehicle->price_per_day;

        // Kiểm tra xe có đang bị đặt trong khoảng thời gian này không
        $isBooked = $vehicle->isBookedForDates($startDate, $endDate);

        // Hợp đồng hiện tại nếu có
        $activeContract = $vehicle->currentActiveContract();

        return view('customer.vehicles.show', compact(
            'vehicle',
            'startDate',
            'endDate',
            'numberOfDays',
            'totalAmount',
            'isBooked',
            'activeContract'
        ));
    }

    /**
     * Trang đặt xe (Xác nhận đặt xe)
     */
    public function createBooking(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required' => 'Vui lòng chọn ngày nhận xe.',
            'start_date.after_or_equal' => 'Ngày nhận xe không thể ở quá khứ.',
            'end_date.required' => 'Vui lòng chọn ngày trả xe.',
            'end_date.after_or_equal' => 'Ngày trả xe phải sau hoặc bằng ngày nhận.',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Kiểm tra xe có bị người khác đặt không
        if ($vehicle->isBookedForDates($startDate, $endDate)) {
            return redirect()
                ->route('customer.vehicles.show', [
                    'vehicle' => $vehicle,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ])
                ->with('error', 'Xe này hiện đã có người đặt trong thời gian bạn chọn. Vui lòng chọn ngày khác.');
        }

        // Tính số ngày thuê
        $numberOfDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $totalAmount = $numberOfDays * $vehicle->price_per_day;

        return view('customer.vehicles.booking', compact(
            'vehicle',
            'startDate',
            'endDate',
            'numberOfDays',
            'totalAmount'
        ));
    }

    /**
     * Lưu hợp đồng thuê xe & Tạo bản ghi thanh toán
     */
    public function storeBooking(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'payment_method' => 'required|in:bank_transfer,cash',
        ];

        $messages = [
            'vehicle_id.required' => 'Thiếu thông tin phương tiện.',
            'start_date.required' => 'Vui lòng chọn ngày nhận xe.',
            'start_date.after_or_equal' => 'Ngày nhận xe không thể ở quá khứ.',
            'end_date.required' => 'Vui lòng chọn ngày trả xe.',
            'end_date.after_or_equal' => 'Ngày trả xe phải sau hoặc bằng ngày nhận.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
            'citizen_id.required' => 'Vui lòng nhập Số CCCD / CMND gắn chip.',
            'citizen_id.min' => 'Số CCCD / CMND gắn chip phải có ít nhất 9 ký tự.',
            'citizen_id.max' => 'Số CCCD / CMND gắn chip không được vượt quá 30 ký tự.',
            'driver_license.required' => 'Vui lòng nhập Số Giấy phép lái xe (GPLX).',
            'driver_license.min' => 'Số Giấy phép lái xe (GPLX) phải có ít nhất 6 ký tự.',
            'driver_license.max' => 'Số Giấy phép lái xe (GPLX) không được vượt quá 30 ký tự.',
            'address.required' => 'Vui lòng nhập Địa chỉ thường trú / hiện tại.',
            'address.min' => 'Địa chỉ thường trú / hiện tại phải có ít nhất 5 ký tự.',
            'address.max' => 'Địa chỉ thường trú / hiện tại không được vượt quá 255 ký tự.',
        ];

        $hasProfileInputs = $request->hasAny(['citizen_id', 'driver_license', 'address']);
        if ($hasProfileInputs) {
            $rules['citizen_id'] = 'required|string|min:9|max:30';
            $rules['driver_license'] = 'required|string|min:6|max:30';
            $rules['address'] = 'required|string|min:5|max:255';
        }

        $data = $request->validate($rules, $messages);

        if ($hasProfileInputs) {
            $user->update([
                'citizen_id' => trim($data['citizen_id']),
                'driver_license' => trim($data['driver_license']),
                'address' => trim($data['address']),
            ]);
        } elseif (! $user->hasCompleteBookingProfile()) {
            $missing = implode(', ', $user->missingBookingProfileFields());

            return back()
                ->withInput()
                ->with('error', 'Bạn cần nhập đầy đủ thông tin bắt buộc trước khi đặt xe: '.$missing.'.');
        }

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        // Kiểm tra lại tính khả dụng (ngăn chặn tình trạng 2 người cùng đặt 1 xe)
        if ($vehicle->isBookedForDates($data['start_date'], $data['end_date'])) {
            return redirect()
                ->route('customer.vehicles.show', [
                    'vehicle' => $vehicle,
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                ])
                ->with('error', 'Rất tiếc! Xe này vừa có người khác đặt trước. Vui lòng chọn xe khác.');
        }

        $numberOfDays = Carbon::parse($data['start_date'])->diffInDays(Carbon::parse($data['end_date'])) + 1;
        $totalAmount = $numberOfDays * $vehicle->price_per_day;

        $contract = DB::transaction(function () use ($data, $vehicle, $totalAmount) {
            $rentalContract = RentalContract::create([
                'user_id' => Auth::id(),
                'vehicle_id' => $vehicle->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_amount' => $totalAmount,
                'total_price' => $totalAmount,
                'status' => 'pending',
            ]);

            Payment::create([
                'rental_contract_id' => $rentalContract->id,
                'amount' => $totalAmount,
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
            ]);

            return $rentalContract;
        });

        $successMsg = $data['payment_method'] === 'cash'
            ? 'Đặt xe thành công! Mã đơn: #'.$contract->id.'. Quý khách chọn thanh toán tiền mặt khi nhận xe. Lưu ý: Phải thanh toán và có xác nhận của nhân viên thì mới được nhận xe.'
            : 'Đặt xe thành công! Mã đơn: #'.$contract->id.'. Quý khách vui lòng quét mã VietQR để hoàn tất chuyển khoản trước khi nhận xe.';

        return redirect()
            ->route('customer.rentals.show', $contract)
            ->with('success', $successMsg);
    }

    /**
     * Danh sách lịch sử thuê xe
     */
    public function rentals(Request $request)
    {
        $status = $request->status;

        $query = RentalContract::with(['vehicle', 'latestPayment'])
            ->where('user_id', Auth::id());

        if ($status && in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();

        return view('customer.rentals.index', compact('rentals', 'status'));
    }

    /**
     * Xem chi tiết hợp đồng thuê xe của khách
     */
    public function showRental(RentalContract $rentalContract)
    {
        if ($rentalContract->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem hợp đồng này.');
        }

        $rentalContract->load(['vehicle', 'payments', 'latestPayment']);

        return view('customer.rentals.show', compact('rentalContract'));
    }

    /**
     * Hủy đơn thuê xe khi đang chờ xác nhận
     */
    public function cancelRental(RentalContract $rentalContract)
    {
        if ($rentalContract->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thực hiện thao tác này.');
        }

        if ($rentalContract->status !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn đặt xe khi đang ở trạng thái Chờ xác nhận.');
        }

        $rentalContract->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Đã hủy đơn đặt xe #'.$rentalContract->id.' thành công.');
    }

    /**
     * Xem thông tin tài khoản
     */
    public function profile()
    {
        $user = Auth::user();

        return view('customer.profile', compact('user'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20|unique:users,phone,'.$user->id,
            'citizen_id' => 'required|string|min:9|max:30',
            'driver_license' => 'required|string|min:6|max:30',
            'address' => 'required|string|min:5|max:255',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'phone.unique' => 'Số điện thoại này đã được sử dụng bởi tài khoản khác.',
            'citizen_id.required' => 'Vui lòng nhập Số CCCD / CMND gắn chip.',
            'citizen_id.min' => 'Số CCCD / CMND gắn chip phải có ít nhất 9 ký tự.',
            'driver_license.required' => 'Vui lòng nhập Số Giấy phép lái xe (GPLX).',
            'driver_license.min' => 'Số Giấy phép lái xe (GPLX) phải có ít nhất 6 ký tự.',
            'address.required' => 'Vui lòng nhập Địa chỉ thường trú / hiện tại.',
            'address.min' => 'Địa chỉ thường trú / hiện tại phải có ít nhất 5 ký tự.',
        ]);

        $user->update($data);

        return back()->with('success', 'Cập nhật thông tin tài khoản thành công.');
    }

    /**
     * Đổi mật khẩu
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công.');
    }

    /**
     * Trang thông tin Dịch vụ & Giới thiệu
     */
    public function services()
    {
        return view('customer.services');
    }
}
