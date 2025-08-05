<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Meja;

class PageController extends Controller
{
    /**
     * Menampilkan halaman beranda (alias untuk home)
     */
    public function index()
    {
        return $this->home();
    }

    /**
     * Menampilkan halaman beranda dengan menu top rated dan daftar meja untuk form pemesanan
     */
    public function home()
    {
        // Ambil 6 menu dengan rating rata-rata terbaik - REALTIME CALCULATION
        $topRatedMenus = Menu::leftJoin('rating', 'menu.id', '=', 'rating.menu_id')
            ->select('menu.*')
            ->selectRaw('
                COALESCE(AVG(rating.nilai), 0) as average_rating,
                COALESCE(COUNT(rating.id), 0) as total_reviews
            ')
            ->groupBy(
                'menu.id',
                'menu.nama',
                'menu.deskripsi',
                'menu.harga',
                'menu.kategori',
                'menu.image',
                'menu.created_at',
                'menu.updated_at'
            )
            ->orderByRaw('average_rating DESC, total_reviews DESC')
            ->limit(6)
            ->get();

        // TAMBAHAN BARU: Ambil semua meja dengan status ketersediaan untuk form pemesanan
        $daftarMeja = \DB::table('meja')
            ->leftJoin('pemesanan', function ($join) {
                $join->on('meja.id_meja', '=', 'pemesanan.id_meja')
                    ->whereIn('pemesanan.status', ['pending', 'disetujui']);
            })
            ->select(
                'meja.*',
                \DB::raw('COUNT(pemesanan.id_pemesanan) as booking_aktif_count')
            )
            ->groupBy('meja.id_meja', 'meja.nama_meja', 'meja.gambar', 'meja.kapasitas', 'meja.wifi', 'meja.deskripsi', 'meja.stok')
            ->orderBy('meja.nama_meja', 'asc')
            ->get();

        // Process data meja untuk menentukan status ketersediaan
        $mejaProcessed = $daftarMeja->map(function ($item) {
            $mejaItem = (object) [
                'id_meja' => $item->id_meja,
                'nama_meja' => $item->nama_meja,
                'gambar' => $item->gambar,
                'kapasitas' => $item->kapasitas,
                'wifi' => $item->wifi,
                'deskripsi' => $item->deskripsi,
                'stok' => $item->stok,
                'booking_aktif_count' => $item->booking_aktif_count
            ];

            // Tentukan status ketersediaan
            if ($mejaItem->stok == 0) {
                $mejaItem->status_ketersediaan = 'tidak_tersedia';
                $mejaItem->status_text = 'Tidak Tersedia';
                $mejaItem->is_available = false;
            } elseif ($mejaItem->booking_aktif_count > 0) {
                $mejaItem->status_ketersediaan = 'booking_aktif';
                $mejaItem->status_text = 'Sedang Dibooking';
                $mejaItem->is_available = false;
            } else {
                $mejaItem->status_ketersediaan = 'tersedia';
                $mejaItem->status_text = 'Tersedia';
                $mejaItem->is_available = true;
            }

            // Tambah image_url
            if (empty($mejaItem->gambar) || is_null($mejaItem->gambar)) {
                $mejaItem->image_url = asset('images/page/noimage.jpg');
            } else {
                $mejaItem->image_url = asset('images/meja/' . $mejaItem->gambar);
            }

            return $mejaItem;
        });

        // Debug: tampilkan data untuk memastikan rata-rata benar
        // dd($topRatedMenus->toArray(), $mejaProcessed->toArray()); // uncomment untuk debug

        return view('page.index', compact('topRatedMenus'), ['daftarMeja' => $mejaProcessed]);
    }

    /**
     * Menampilkan halaman tentang kami dengan data meja untuk form pemesanan
     */
    public function about()
    {
        // Ambil data meja dengan status ketersediaan untuk form pemesanan (sama seperti di home)
        $daftarMeja = \DB::table('meja')
            ->leftJoin('pemesanan', function ($join) {
                $join->on('meja.id_meja', '=', 'pemesanan.id_meja')
                    ->whereIn('pemesanan.status', ['pending', 'disetujui']);
            })
            ->select(
                'meja.*',
                \DB::raw('COUNT(pemesanan.id_pemesanan) as booking_aktif_count')
            )
            ->groupBy('meja.id_meja', 'meja.nama_meja', 'meja.gambar', 'meja.kapasitas', 'meja.wifi', 'meja.deskripsi', 'meja.stok')
            ->orderBy('meja.nama_meja', 'asc')
            ->get();

        // Process data meja untuk menentukan status ketersediaan
        $mejaProcessed = $daftarMeja->map(function ($item) {
            $mejaItem = (object) [
                'id_meja' => $item->id_meja,
                'nama_meja' => $item->nama_meja,
                'gambar' => $item->gambar,
                'kapasitas' => $item->kapasitas,
                'wifi' => $item->wifi,
                'deskripsi' => $item->deskripsi,
                'stok' => $item->stok,
                'booking_aktif_count' => $item->booking_aktif_count
            ];

            // Tentukan status ketersediaan
            if ($mejaItem->stok == 0) {
                $mejaItem->status_ketersediaan = 'tidak_tersedia';
                $mejaItem->status_text = 'Tidak Tersedia';
                $mejaItem->is_available = false;
            } elseif ($mejaItem->booking_aktif_count > 0) {
                $mejaItem->status_ketersediaan = 'booking_aktif';
                $mejaItem->status_text = 'Sedang Dibooking';
                $mejaItem->is_available = false;
            } else {
                $mejaItem->status_ketersediaan = 'tersedia';
                $mejaItem->status_text = 'Tersedia';
                $mejaItem->is_available = true;
            }

            // Tambah image_url
            if (empty($mejaItem->gambar) || is_null($mejaItem->gambar)) {
                $mejaItem->image_url = asset('images/page/noimage.jpg');
            } else {
                $mejaItem->image_url = asset('images/meja/' . $mejaItem->gambar);
            }

            return $mejaItem;
        });

        return view('page.about', ['daftarMeja' => $mejaProcessed]);
    }

    /**
     * Menampilkan halaman menu dengan perhitungan rating realtime
     */
    public function menu()
    {
        // Ambil SEMUA menu dengan rata-rata rating realtime
        $semuaMenu = Menu::leftJoin('rating', 'menu.id', '=', 'rating.menu_id')
            ->select('menu.*')
            ->selectRaw('
                COALESCE(AVG(rating.nilai), 0) as average_rating,
                COALESCE(COUNT(rating.id), 0) as total_reviews
            ')
            ->groupBy(
                'menu.id',
                'menu.nama',
                'menu.deskripsi',
                'menu.harga',
                'menu.kategori',
                'menu.image',
                'menu.created_at',
                'menu.updated_at'
            )
            ->orderByRaw('average_rating DESC, total_reviews DESC, menu.nama ASC')
            ->get();

        // Menu berdasarkan kategori dengan rating
        $sarapanMenu = $semuaMenu->where('kategori', 'sarapan');
        $makananMenu = $semuaMenu->where('kategori', 'makanan');
        $minumanMenu = $semuaMenu->where('kategori', 'minuman');

        $menuByKategori = [
            'sarapan' => $sarapanMenu,
            'makanan' => $makananMenu,
            'minuman' => $minumanMenu
        ];

        return view('page.menu', compact(
            'semuaMenu',
            'sarapanMenu',
            'makananMenu',
            'minumanMenu',
            'menuByKategori'
        ));
    }

    /**
     * Menampilkan halaman reservasi meja - DENGAN STATUS PENDING SIMPLE
     */
    public function reservation()
    {
        try {
            // Ambil semua data meja dengan cek apakah ada pemesanan pending
            $meja = \DB::table('meja')
                ->leftJoin('pemesanan', function ($join) {
                    $join->on('meja.id_meja', '=', 'pemesanan.id_meja')
                        ->where('pemesanan.status', '=', 'pending');
                })
                ->select(
                    'meja.*',
                    \DB::raw('COUNT(pemesanan.id_pemesanan) as pending_count')
                )
                ->groupBy('meja.id_meja', 'meja.nama_meja', 'meja.gambar', 'meja.kapasitas', 'meja.wifi', 'meja.deskripsi', 'meja.stok')
                ->orderBy('meja.nama_meja', 'asc')
                ->get();

            // Process data untuk menentukan status
            $mejaProcessed = $meja->map(function ($item) {
                // Convert ke object untuk manipulasi
                $mejaItem = (object) [
                    'id_meja' => $item->id_meja,
                    'nama_meja' => $item->nama_meja,
                    'gambar' => $item->gambar,
                    'kapasitas' => $item->kapasitas,
                    'wifi' => $item->wifi,
                    'deskripsi' => $item->deskripsi,
                    'stok' => $item->stok,
                    'pending_count' => $item->pending_count
                ];

                // Tambah image_url
                if (empty($mejaItem->gambar) || is_null($mejaItem->gambar)) {
                    $mejaItem->image_url = asset('images/page/noimage.jpg');
                } else {
                    $mejaItem->image_url = asset('images/meja/' . $mejaItem->gambar);
                }

                return $mejaItem;
            });

            return view('page.reservation', ['meja' => $mejaProcessed]);
        } catch (\Exception $e) {
            \Log::error('Error in reservation method', [
                'error' => $e->getMessage()
            ]);

            return redirect()->route('home')
                ->with('error', 'Terjadi kesalahan saat memuat halaman reservasi.');
        }
    }
}
