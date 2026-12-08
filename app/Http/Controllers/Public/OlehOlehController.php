<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\OlehOleh;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OlehOlehController extends Controller
{
    /**
     * Menampilkan katalog oleh-oleh untuk pengunjung.
     *
     * Katalog menampilkan informasi produk dan harga.
     * Transaksi pembelian dilakukan langsung di lokasi.
     */
    public function index(Request $request): View
    {
        // Tampilkan semua produk, termasuk stok yang habis.
        $query = OlehOleh::query();

        // Pencarian berdasarkan nama, jenis, dan deskripsi.
        if ($request->filled('search')) {

            $search = trim(
                (string) $request->input('search')
            );

            if ($search !== '') {

                $query->where(function ($q) use ($search) {

                    $q->where(
                        'nama',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'jenis',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'deskripsi',
                        'like',
                        '%' . $search . '%'
                    );

                });
            }
        }

        // Filter berdasarkan jenis produk.
        if ($request->filled('jenis')) {

            $jenis = trim(
                (string) $request->input('jenis')
            );

            if ($jenis !== '') {

                $query->where(
                    'jenis',
                    $jenis
                );
            }
        }

        // Pengurutan katalog.
        $sort = $request->input(
            'sort',
            'nama_asc'
        );

        switch ($sort) {

            case 'nama_desc':

                $query->orderBy(
                    'nama',
                    'desc'
                );

                break;

            case 'harga_asc':

                $query->orderBy(
                    'harga',
                    'asc'
                );

                break;

            case 'harga_desc':

                $query->orderBy(
                    'harga',
                    'desc'
                );

                break;

            case 'terbaru':

                $query->orderByDesc(
                    'id_oleh_oleh'
                );

                break;

            case 'nama_asc':
            default:

                $query->orderBy(
                    'nama',
                    'asc'
                );

                break;
        }

        $olehOleh = $query->get();

        // Mengambil semua jenis produk untuk pilihan filter.
        // Jenis tetap tersedia meskipun produknya habis stok.
        $jenisOptions = OlehOleh::query()
            ->whereNotNull('jenis')
            ->where('jenis', '!=', '')
            ->select('jenis')
            ->distinct()
            ->orderBy('jenis', 'asc')
            ->pluck('jenis');

        return view(
            'public.oleholeh.index',
            compact(
                'olehOleh',
                'jenisOptions'
            )
        );
    }

    /**
     * Menampilkan detail produk oleh-oleh.
     *
     * Produk tetap dapat dilihat meskipun stok habis.
     */
    public function show(int $id): View
    {
        $olehOleh = OlehOleh::findOrFail($id);

        return view(
            'public.oleholeh.show',
            compact('olehOleh')
        );
    }
}
