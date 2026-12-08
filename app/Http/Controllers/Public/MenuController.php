<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Menampilkan katalog menu untuk pengunjung.
     * Harga dan transaksi tidak ditampilkan di halaman public.
     */
    public function index(Request $request): View
    {
        $query = Menu::query()
            ->where('status', 'Tersedia');

        // Pencarian nama, kategori, dan deskripsi menu.
        if ($request->filled('search')) {
            $search = trim(
                (string) $request->input('search')
            );

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'nama_menu',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'kategori',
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

        // Filter berdasarkan kategori.
        if ($request->filled('kategori')) {
            $kategori = trim(
                (string) $request->input('kategori')
            );

            if ($kategori !== '') {
                $query->where(
                    'kategori',
                    $kategori
                );
            }
        }

        // Urutkan menu berdasarkan nama.
        $query->orderBy(
            'nama_menu',
            'asc'
        );

        $menus = $query->get();

        $categories = [
            'Paket Kenyang',
            'Minuman',
            'Sambal',
            'Lainnya',
        ];

        return view(
            'public.menu.index',
            compact(
                'menus',
                'categories'
            )
        );
    }

    /**
     * Menampilkan detail menu.
     */
    public function show(int $id): View
    {
        $menu = Menu::query()
            ->where('status', 'Tersedia')
            ->findOrFail($id);

        return view(
            'public.menu.show',
            compact('menu')
        );
    }
}
