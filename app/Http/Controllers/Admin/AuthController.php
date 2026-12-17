<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\RateLimiter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN PAGE
    |--------------------------------------------------------------------------
    |
    | Satu halaman login digunakan oleh:
    |
    | - admin
    | - kasir_menu
    | - kasir_wahana
    | - kasir_oleholeh
    |
    */

    public function login()
    {
        return view('admin.auth.login');
    }


    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATE
    |--------------------------------------------------------------------------
    */

    public function authenticate(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $credentials = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                ],

                'password' => [
                    'required',
                    'string',
                ],
            ],
            [
                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'password.required' =>
                    'Password wajib diisi.',
            ]
        );

        // BRUTE FORCE PROTECTION
        $rateLimitKey = 'admin-login:' . hash(
            'sha256',
            strtolower((string) $credentials['email']) . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {

            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()
                ->withInput($request->only('email'))
                ->with(
                    'error',
                    "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."
                );
        }

        /*
        |--------------------------------------------------------------------------
        | REMEMBER ME
        |--------------------------------------------------------------------------
        */

        $remember = $request->boolean('remember');


        /*
        |--------------------------------------------------------------------------
        | GUARD
        |--------------------------------------------------------------------------
        */

        $guard = Auth::guard('admin');


        /*
        |--------------------------------------------------------------------------
        | LOGOUT SESSION SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        if ($guard->check()) {
            $guard->logout();
        }


        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        if (!$guard->attempt($credentials, $remember)) {
            RateLimiter::hit($rateLimitKey, 60);

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->with(
                    'error',
                    'Email atau password salah.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | REGENERATE SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | AMBIL USER
        |--------------------------------------------------------------------------
        */

        $user = $guard->user();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */

        if (!$user) {

            $guard->logout();

            $request
                ->session()
                ->invalidate();

            $request
                ->session()
                ->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Login gagal. Silakan coba lagi.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | ROLE
        |--------------------------------------------------------------------------
        */

        $allowedRoles = [

            'admin',

            'kasir_menu',

            'kasir_wahana',

            'kasir_oleholeh',

        ];


        /*
        |--------------------------------------------------------------------------
        | CEK ROLE
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $user->role,
                $allowedRoles,
                true
            )
        ) {

            $guard->logout();

            $request
                ->session()
                ->invalidate();

            $request
                ->session()
                ->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Role akun tidak dikenali.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | REDIRECT BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        RateLimiter::clear($rateLimitKey);

            return $this->redirectByRole(
                $user->role
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $guard = Auth::guard('admin');


        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN
        |--------------------------------------------------------------------------
        */

        if (!$guard->check()) {

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */

        $user = $guard->user();


        /*
        |--------------------------------------------------------------------------
        | SESSION TIDAK VALID
        |--------------------------------------------------------------------------
        */

        if (!$user) {

            $guard->logout();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Sesi login tidak valid.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | BUKAN ADMIN
        |--------------------------------------------------------------------------
        |
        | Kalau kasir mencoba membuka dashboard admin,
        | arahkan kembali ke dashboard sesuai role.
        |
        */

        if ($user->role !== 'admin') {

            return $this->redirectByRole(
                $user->role
            );
        }


        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        $statistics = [

            'total_user' =>
                0,

            'total_menu' =>
                0,

            'total_wahana' =>
                0,

            'total_oleholeh' =>
                0,

            'total_paket_bundling' =>
                0,

            'total_event' =>
                0,

            'total_pesanan' =>
                0,

            'total_pendapatan' =>
                0,

        ];


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.dashboard',
            [

                'user' =>
                    $user,

                'statistics' =>
                    $statistics,

            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | LOGOUT GUARD
        |--------------------------------------------------------------------------
        */

        Auth::guard('admin')->logout();


        /*
        |--------------------------------------------------------------------------
        | INVALIDATE SESSION
        |--------------------------------------------------------------------------
        */

        $request
            ->session()
            ->invalidate();


        /*
        |--------------------------------------------------------------------------
        | REGENERATE CSRF
        |--------------------------------------------------------------------------
        */

        $request
            ->session()
            ->regenerateToken();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Anda berhasil keluar dari sistem.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | REDIRECT BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    |
    | Setiap role diarahkan ke dashboard masing-masing.
    |
    | ADMIN
    |       admin.dashboard
    |
    | KASIR MENU
    |       kasir.menu.dashboard
    |
    | KASIR WAHANA
    |       kasir.wahana.dashboard
    |
    | KASIR OLEH-OLEH
    |       kasir.oleholeh.dashboard
    |
    */

    
private function redirectByRole(string $role)
{
    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');

        case 'kasir_menu':
            return redirect()->route('kasir.menu.pos');

        case 'kasir_oleholeh':
            return redirect()->route('kasir.oleholeh.pos');

        case 'kasir_wahana':
            return redirect()->route('kasir.wahana.satuan.index');

        default:
            Auth::guard('admin')->logout();

            return redirect()
                ->route('login')
                ->with('error', 'Role akun tidak dikenali.');
    }
}
}