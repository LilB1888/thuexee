<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        // Quản trị viên (admin) có toàn quyền truy cập tất cả chức năng và giao diện
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Người dùng có vai trò phù hợp với nhóm route
        if (in_array($userRole, $roles, true)) {
            return $next($request);
        }

        // Nếu khách hàng vô tình bấm vào hoặc refresh link trang quản trị
        if ($userRole === 'customer') {
            return redirect()
                ->route('customer.dashboard')
                ->with('error', 'Bạn không có quyền truy cập vào khu vực này.');
        }

        abort(403, 'Bạn không có quyền truy cập.');
    }
}
