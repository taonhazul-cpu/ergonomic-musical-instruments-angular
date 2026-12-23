<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('warning', 'Vui lòng đăng nhập tài khoản quản trị!');
        }

        if (auth()->user()->vai_tro !== 1) {
            abort(403, 'Bạn không có quyền truy cập trang quản trị này.');
        }

        return $next($request);
    }
}
