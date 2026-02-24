<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class OnlyAdminMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Nếu chưa đăng nhập hoặc không phải admin
        if (!$user || !$user->role || $user->role->name !== 'admin') {
            abort(403, 'Chỉ admin mới có quyền truy cập trang này.');
        }

        return $next($request);
    }
}