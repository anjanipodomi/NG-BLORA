<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOutletAktif
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $kasir = Auth::guard('admin')->user();

        abort_unless(
            $kasir && $kasir->role === 'kasir_wahana',
            403,
            'Anda tidak memiliki akses sebagai kasir wahana.'
        );

        $outlet = $kasir->outlet()
            ->where('status', 'Aktif')
            ->first();

        abort_unless(
            $outlet,
            403,
            'Akun kasir belum memiliki outlet aktif. Hubungi Administrator.'
        );

        return $next($request);
    }
}