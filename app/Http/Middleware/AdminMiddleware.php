<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Nếu chưa đăng nhập hoặc không phải admin/staff
        if (!$user || !$user->role || !in_array($user->role->name, ['admin', 'staff'])) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
