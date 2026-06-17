<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'دسترسی غیرمجاز. فقط ادمین‌ها می‌توانند از این بخش استفاده کنند.',
            ], 403);
        }

        return $next($request);
    }
}