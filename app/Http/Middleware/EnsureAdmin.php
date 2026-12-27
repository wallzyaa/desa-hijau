<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Halaman QR di admin hanya untuk user dengan is_admin = true.
 * Tamu diarahkan ke halaman login admin.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect('/admin/login');
        }

        abort_unless($user->is_admin, 403);

        return $next($request);
    }
}
