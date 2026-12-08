<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KasirOutletController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $kasirs = Admin::query()
            ->where('role', Admin::ROLE_KASIR_WAHANA)
            ->with('outlet')
            ->orderByDesc('id_user')
            ->get();

        return view(
            'Admin.kasir-outlet.index',
            compact('kasirs')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('Admin.kasir-outlet.create');
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
        ], [
            'nama.required' =>
                'Nama kasir wajib diisi.',

            'email.required' =>
                'Email kasir wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.ends_with' =>
                'Email wajib menggunakan @noyogimbalblora.com.',

            'email.unique' =>
                'Email sudah digunakan oleh akun lain.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',
        ]);

        Admin::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => Admin::ROLE_KASIR_WAHANA,
        ]);

        return redirect()
            ->route('admin.kasir-outlet.index')
            ->with(
                'success',
                'Akun kasir outlet berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $kasir = Admin::query()
            ->where('role', Admin::ROLE_KASIR_WAHANA)
            ->where('id_user', $id)
            ->with('outlet')
            ->firstOrFail();

        return view(
            'Admin.kasir-outlet.edit',
            compact('kasir')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $kasir = Admin::query()
            ->where('role', Admin::ROLE_KASIR_WAHANA)
            ->where('id_user', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'ends_with:@noyogimbalblora.com',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore(
                        $kasir->id_user,
                        'id_user'
                    ),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
        ], [
            'nama.required' =>
                'Nama kasir wajib diisi.',

            'email.required' =>
                'Email kasir wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.ends_with' =>
                'Email wajib menggunakan @noyogimbalblora.com.',

            'email.unique' =>
                'Email sudah digunakan oleh akun lain.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',
        ]);

        $kasir->nama = $validated['nama'];
        $kasir->email = $validated['email'];

        if (!empty($validated['password'])) {
            $kasir->password = $validated['password'];
        }

        $kasir->save();

        return redirect()
            ->route('admin.kasir-outlet.index')
            ->with(
                'success',
                'Akun kasir outlet berhasil diperbarui.'
            );
    }
}