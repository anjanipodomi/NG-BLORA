<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TiketWahana;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class TiketWahanaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $tiketWahanas = TiketWahana::query()
            ->with('outlet')
            ->orderByDesc('id_tiket_wahana')
            ->get();

        $outlets = Outlet::query()
            ->orderBy('nama_outlet')
            ->get();

        return view(
            'admin.tiket-wahana.index',
            compact('tiketWahanas', 'outlets')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $outlets = Outlet::query()
            ->where('status', 'Aktif')
            ->orderBy('nama_outlet')
            ->get();

        return view(
            'admin.tiket-wahana.create',
            compact('outlets')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user = auth('admin')->user();

        if (!$user) {
            return redirect()
                ->route('admin.tiket-wahana.create')
                ->with(
                    'error',
                    'Sesi admin tidak ditemukan. Silakan login kembali.'
                );
        }

        $harga = preg_replace(
            '/\D/',
            '',
            (string) $request->input('harga')
        );

        $request->merge([
            'harga' => $harga,
        ]);

        $validated = $request->validate([
            'id_outlet' => [
                'nullable',
                'integer',
                'exists:outlets,id_outlet',
            ],

            'nama_wahana' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'sometimes',
                'required',
                'in:HTM,Wahana',
            ],

            'harga' => [
                'required',
                'integer',
                'min:2000',
                'max:50000',
            ],

            'status' => [
                'required',
                'in:Tersedia,Tidak Tersedia',
            ],

            'ketentuan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $validated['id_user'] = $user->id_user;

        $gambarBaru = null;

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request
                ->file('gambar')
                ->store(
                    'tiket-wahana',
                    'public'
                );

            $validated['gambar'] = $gambarBaru;
        }

        try {
            TiketWahana::create($validated);
        } catch (Throwable $e) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            report($e);

            throw $e;
        }

        return redirect()
            ->route('admin.tiket-wahana.index')
            ->with(
                'success',
                'Tiket wahana berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $tiketWahana = TiketWahana::query()
            ->where('id_tiket_wahana', $id)
            ->firstOrFail();

        $outlets = Outlet::query()
            ->where(function ($query) use ($tiketWahana) {
                $query->where('status', 'Aktif')
                    ->orWhere(
                        'id_outlet',
                        $tiketWahana->id_outlet
                    );
            })
            ->orderBy('nama_outlet')
            ->get();

        return view(
            'admin.tiket-wahana.edit',
            compact('tiketWahana', 'outlets')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $tiketWahana = TiketWahana::query()
            ->where(
                'id_tiket_wahana',
                $id
            )
            ->firstOrFail();

        $harga = preg_replace(
            '/\D/',
            '',
            (string) $request->input('harga')
        );

        $request->merge([
            'harga' => $harga,
        ]);

        $validated = $request->validate([
            'id_outlet' => [
                'nullable',
                'integer',
                'exists:outlets,id_outlet',
            ],

            'nama_wahana' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'sometimes',
                'required',
                'in:HTM,Wahana',
            ],

            'harga' => [
                'required',
                'integer',
                'min:2000',
                'max:50000',
            ],

            'status' => [
                'required',
                'in:Tersedia,Tidak Tersedia',
            ],

            'ketentuan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $gambarLama = $tiketWahana->gambar;
        $gambarBaru = null;

        if ($request->hasFile('gambar')) {
            $gambarBaru = $request
                ->file('gambar')
                ->store(
                    'tiket-wahana',
                    'public'
                );

            $validated['gambar'] = $gambarBaru;
        }

        try {
            DB::transaction(function () use (
                $tiketWahana,
                $validated
            ) {
                $tiketWahana->update($validated);
            });
        } catch (Throwable $e) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            report($e);

            throw $e;
        }

        if (
            $gambarBaru &&
            $gambarLama &&
            $gambarLama !== $gambarBaru
        ) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.tiket-wahana.index')
            ->with(
                'success',
                'Tiket wahana berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    |
    | HAPUS SAMPAI KE AKAR
    |
    | Tidak hanya menghapus tiket_wahanas.
    |
    | Semua record anak yang mempunyai foreign key menuju tiket tersebut
    | akan dihapus terlebih dahulu secara rekursif.
    |
    | Contoh:
    |
    | tiket_wahanas
    |      ↓
    | detail_pesanans
    |
    | tiket_wahanas
    |      ↓
    | paket_bundling_wahanas
    |
    | Jika di kemudian hari ada tabel anak baru yang memiliki FK ke
    | tiket_wahanas, sistem juga akan menemukannya melalui
    | information_schema tanpa perlu menambahkan nama tabel secara manual.
    |
    */


    public function destroy($id)
    {
        $tiketWahana = TiketWahana::query()
            ->where('id_tiket_wahana', $id)
            ->firstOrFail();

        $tiketWahana->update([
            'status' => 'Tidak Tersedia',
        ]);

        return redirect()
            ->route('admin.tiket-wahana.index')
            ->with(
                'success',
                'Tiket berhasil dinonaktifkan dari katalog. Riwayat transaksi tetap tersimpan.'
            );
    }    
}
