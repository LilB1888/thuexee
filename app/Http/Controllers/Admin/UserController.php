<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Danh sách người dùng
     */
    public function index(Request $request)
    {
        $keyword = $request->query('keyword');
        $role = $request->query('role');

        $query = User::withCount('rentalContracts')->latest();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%")
                    ->orWhere('citizen_id', 'like', "%{$keyword}%");
            });
        }

        if ($role && in_array($role, ['customer', 'admin'])) {
            $query->where('role', $role);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'keyword', 'role'));
    }

    /**
     * Form chỉnh sửa thông tin người dùng
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Cập nhật thông tin người dùng
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:customer,admin',
            'citizen_id' => 'nullable|string|max:30',
            'driver_license' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Họ tên không được để trống.',
            'email.required' => 'Email không được để trống.',
            'email.unique' => 'Email này đã tồn tại trên hệ thống.',
            'phone.unique' => 'Số điện thoại này đã tồn tại trên hệ thống.',
            'role.in' => 'Vai trò không hợp lệ.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
        ]);

        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return back()->with('error', 'Bạn không thể tự hạ quyền quản trị viên của chính mình.');
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã cập nhật thông tin người dùng #'.$user->id.' ('.$user->name.') thành công.');
    }

    /**
     * Xóa tài khoản người dùng
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Bạn không thể tự xóa tài khoản của chính mình.');
        }

        if ($user->rentalContracts()->whereIn('status', ['pending', 'confirmed'])->exists()) {
            return back()->with('error', 'Không thể xóa người dùng đang có hợp đồng thuê xe hoạt động.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Đã xóa người dùng '.$user->name.' thành công.');
    }
}
