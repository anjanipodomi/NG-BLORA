<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $outlets = Outlet::with('kasir')
            ->withCount('tiketWahanas')
            ->orderBy('nama_outlet')
            ->get();

        $statistics = [
            'total' => $outlets->count(),

            'aktif' => $outlets
                ->where('status', 'Aktif')
                ->count(),

            'nonaktif' => $outlets
                ->where('status', 'Tidak Aktif')
                ->count(),
        ];

        return view('Admin.outlet.index', compact(
            'outlets',
            'statistics'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $kasirs = Admin::where(
                'role',
                Admin::ROLE_KASIR_WAHANA
            )
            ->whereDoesntHave('outlet')
            ->orderBy('nama')
            ->get();

        return view('Admin.outlet.create', compact(
            'kasirs'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validateOutlet($request);

        Outlet::create($validated);

        return redirect()
            ->route('admin.outlet.index')
            ->with(
                'success',
                'Outlet berhasil ditambahkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $outlet = Outlet::with([
                'kasir',
                'tiketWahanas' => function ($query) {
                    $query->orderBy('nama_wahana');
                },
            ])
            ->findOrFail($id);

        return view('Admin.outlet.show', compact(
            'outlet'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $outlet = Outlet::with('kasir')
            ->findOrFail($id);

        $kasirs = Admin::where(
                'role',
                Admin::ROLE_KASIR_WAHANA
            )
            ->where(function ($query) use ($outlet) {

                $query->whereDoesntHave('outlet');

                if ($outlet->id_user !== null) {
                    $query->orWhere(
                        'id_user',
                        $outlet->id_user
                    );
                }
            })
            ->orderBy('nama')
            ->get();

        return view('Admin.outlet.edit', compact(
            'outlet',
            'kasirs'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $outlet = Outlet::findOrFail($id);

        $validated = $this->validateOutlet(
            $request,
            $outlet
        );

        $outlet->update($validated);

        return redirect()
            ->route('admin.outlet.index')
            ->with(
                'success',
                'Outlet berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY / NONAKTIFKAN
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $outlet = Outlet::findOrFail($id);

        $outlet->update([
            'status' => 'Tidak Aktif',
        ]);

        return redirect()
            ->route('admin.outlet.index')
            ->with(
                'success',
                'Outlet berhasil dinonaktifkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    private function validateOutlet(
        Request $request,
        ?Outlet $outlet = null
    ): array {

        $uniqueNama = Rule::unique(
            'outlets',
            'nama_outlet'
        );

        $uniqueKasir = Rule::unique(
            'outlets',
            'id_user'
        );

        if ($outlet !== null) {

            $uniqueNama->ignore(
                $outlet->id_outlet,
                'id_outlet'
            );

            $uniqueKasir->ignore(
                $outlet->id_outlet,
                'id_outlet'
            );
        }

        return $request->validate([

            'nama_outlet' => [
                'required',
                'string',
                'max:150',
                $uniqueNama,
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'id_user' => [
                'nullable',
                'integer',

                Rule::exists('users', 'id_user')
                    ->where(
                        'role',
                        Admin::ROLE_KASIR_WAHANA
                    ),

                $uniqueKasir,
            ],

            'status' => [
                'required',
                Rule::in([
                    'Aktif',
                    'Tidak Aktif',
                ]),
            ],

        ], [

            'nama_outlet.required' =>
                'Nama outlet wajib diisi.',

            'nama_outlet.max' =>
                'Nama outlet maksimal 150 karakter.',

            'nama_outlet.unique' =>
                'Nama outlet sudah digunakan.',

            'deskripsi.max' =>
                'Deskripsi maksimal 2000 karakter.',

            'id_user.exists' =>
                'Akun harus memiliki role Kasir Wahana.',

            'id_user.unique' =>
                'Akun kasir sudah terhubung dengan outlet lain.',

            'status.required' =>
                'Status outlet wajib dipilih.',

            'status.in' =>
                'Status outlet tidak valid.',

        ]);
    }
}