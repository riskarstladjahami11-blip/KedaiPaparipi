<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // ===============================================
    // DASHBOARD
    // ===============================================
    // Ganti method index() di AdminController.php dengan yang ini:

    public function index()
    {
        // Statistik untuk dashboard
        $totalPemesanan = DB::table('pemesanan')->count();
        $pemesananPending = DB::table('pemesanan')->where('status', 'pending')->count();
        $pemesananDisetujui = DB::table('pemesanan')->where('status', 'disetujui')->count();
        $pemesananDitolak = DB::table('pemesanan')->where('status', 'ditolak')->count();
        $mejaTersedia = DB::table('meja')->where('stok', '>', 0)->count();
        
        // Pemesanan terbaru untuk tabel dashboard - URUTKAN BERDASARKAN WAKTU TERBARU
        $pemesananTerbaru = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->orderBy('pemesanan.waktu_pesan', 'desc') // Terbaru di atas
            ->limit(10)
            ->get();

        return view('nimad.Index', compact(
            'totalPemesanan',
            'pemesananPending', 
            'pemesananDisetujui',
            'pemesananDitolak',
            'mejaTersedia',
            'pemesananTerbaru'
        ));
    }

    public function pemesananChangeStatus($id, $status)
    {
        // Validasi status
        if (!in_array($status, ['pending', 'disetujui', 'ditolak'])) {
            return redirect()->back()->with('error', 'Status tidak valid');
        }

        // Ambil data pemesanan untuk mendapatkan id_meja
        $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
        
        if (!$pemesanan) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        // Update status pemesanan
        $updated = DB::table('pemesanan')
            ->where('id_pemesanan', $id)
            ->update(['status' => $status]);

        if ($updated) {
            // Update stok meja berdasarkan status
            if ($status === 'disetujui') {
                // Jika disetujui, meja menjadi tidak tersedia
                DB::table('meja')
                    ->where('id_meja', $pemesanan->id_meja)
                    ->update(['stok' => 0]);
            } else {
                // Jika pending atau ditolak, meja tetap/kembali tersedia
                DB::table('meja')
                    ->where('id_meja', $pemesanan->id_meja)
                    ->update(['stok' => 1]);
            }

            $message = '';
            switch ($status) {
                case 'disetujui':
                    $message = 'Pemesanan berhasil disetujui dan meja telah dibooking';
                    break;
                case 'ditolak':
                    $message = 'Pemesanan berhasil ditolak dan meja kembali tersedia';
                    break;
                case 'pending':
                    $message = 'Status pemesanan berhasil diubah menjadi pending';
                    break;
            }

            return redirect()->back()->with('success', $message);
        }
        
        return redirect()->back()->with('error', 'Gagal mengubah status pemesanan');
    }

    // ===============================================
    // PEMESANAN MANAGEMENT
    // ===============================================
    // Ganti method-method pemesanan di AdminController.php dengan yang ini:

    public function pemesananIndex()
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->orderBy('pemesanan.waktu_pesan', 'desc') // Terbaru di atas
            ->get();

        return view('nimad.pemesanan.index', compact('pemesanan'));
    }

    public function pemesananPending()
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->where('pemesanan.status', 'pending')
            ->orderBy('pemesanan.waktu_pesan', 'desc') // Terbaru di atas
            ->get();

        return view('nimad.pemesanan.index', compact('pemesanan'));
    }

    public function pemesananDisetujui()
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->where('pemesanan.status', 'disetujui')
            ->orderBy('pemesanan.waktu_pesan', 'desc') // Terbaru di atas
            ->get();

        return view('nimad.pemesanan.index', compact('pemesanan'));
    }

    public function pemesananDitolak()
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->where('pemesanan.status', 'ditolak')
            ->orderBy('pemesanan.waktu_pesan', 'desc') // Terbaru di atas
            ->get();

        return view('nimad.pemesanan.index', compact('pemesanan'));
    }


    public function pemesananApprove($id)
    {
        // Ambil data pemesanan untuk mendapatkan id_meja
        $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
        
        if (!$pemesanan) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        // Update status pemesanan menjadi disetujui (tanpa updated_at karena tidak ada di struktur tabel)
        $updated = DB::table('pemesanan')
            ->where('id_pemesanan', $id)
            ->update(['status' => 'disetujui']);

        if ($updated) {
            // Update stok meja menjadi 0 (tidak tersedia)
            DB::table('meja')
                ->where('id_meja', $pemesanan->id_meja)
                ->update(['stok' => 0]);

            return redirect()->back()->with('success', 'Pemesanan berhasil disetujui dan meja telah dibooking');
        }
        
        return redirect()->back()->with('error', 'Gagal menyetujui pemesanan');
    }

    public function pemesananReject($id)
    {
        // Ambil data pemesanan untuk mendapatkan id_meja
        $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
        
        if (!$pemesanan) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        // Update status pemesanan menjadi ditolak (tanpa updated_at)
        $updated = DB::table('pemesanan')
            ->where('id_pemesanan', $id)
            ->update(['status' => 'ditolak']);

        if ($updated) {
            // Pastikan stok meja tetap 1 (tersedia)
            DB::table('meja')
                ->where('id_meja', $pemesanan->id_meja)
                ->update(['stok' => 1]);

            return redirect()->back()->with('success', 'Pemesanan berhasil ditolak dan meja tetap tersedia');
        }
        
        return redirect()->back()->with('error', 'Gagal menolak pemesanan');
    }

    public function pemesananDestroy($id)
    {
        // Ambil data pemesanan untuk mendapatkan id_meja
        $pemesanan = DB::table('pemesanan')->where('id_pemesanan', $id)->first();
        
        if (!$pemesanan) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        // Hapus pemesanan
        $deleted = DB::table('pemesanan')->where('id_pemesanan', $id)->delete();
        
        if ($deleted) {
            // SELALU kembalikan stok meja menjadi 1 (tersedia) ketika pemesanan dihapus
            DB::table('meja')
                ->where('id_meja', $pemesanan->id_meja)
                ->update(['stok' => 1]);

            return redirect()->route('nimad.pemesanan.index')->with('success', 'Pemesanan berhasil dihapus dan meja kembali tersedia');
        }
        
        return redirect()->back()->with('error', 'Gagal menghapus pemesanan');
    }

    // ===============================================
    // MEJA MANAGEMENT
    // ===============================================
    public function mejaIndex()
    {
        $meja = DB::table('meja')->orderBy('id_meja', 'asc')->get();
        return view('nimad.meja.index', compact('meja'));
    }

    public function mejaCreate()
    {
        return view('nimad.meja.create');
    }

    public function mejaShow($id)
    {
        $meja = DB::table('meja')->where('id_meja', $id)->first();
        
        if (!$meja) {
            return redirect()->route('nimad.meja.index')->with('error', 'Meja tidak ditemukan');
        }

        return view('nimad.meja.show', compact('meja'));
    }

    public function mejaEdit($id)
    {
        $meja = DB::table('meja')->where('id_meja', $id)->first();
        
        if (!$meja) {
            return redirect()->route('nimad.meja.index')->with('error', 'Meja tidak ditemukan');
        }

        return view('nimad.meja.edit', compact('meja'));
    }

    public function mejaStore(Request $request)
{
    $request->validate([
        'nama_meja' => 'required|max:100|min:3',
        'kapasitas' => 'required|integer|min:1|max:20',
        'wifi' => 'required|in:0,1',
        'deskripsi' => 'nullable|string|max:500',
        'stok' => 'required|in:0,1',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ], [
        'nama_meja.required' => 'Nama meja harus diisi',
        'nama_meja.min' => 'Nama meja minimal 3 karakter',
        'nama_meja.max' => 'Nama meja maksimal 100 karakter',
        'kapasitas.required' => 'Kapasitas harus diisi',
        'kapasitas.min' => 'Kapasitas minimal 1 orang',
        'kapasitas.max' => 'Kapasitas maksimal 20 orang',
        'wifi.in' => 'Pilihan WiFi tidak valid',
        'stok.in' => 'Pilihan status tidak valid',
        'deskripsi.max' => 'Deskripsi maksimal 500 karakter',
        'gambar.image' => 'File harus berupa gambar',
        'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
        'gambar.max' => 'Ukuran gambar maksimal 2MB'
    ]);

    $data = [
        'nama_meja' => $request->nama_meja,
        'kapasitas' => $request->kapasitas,
        'wifi' => $request->wifi,
        'deskripsi' => $request->deskripsi,
        'stok' => $request->stok,
    ];

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '_', $file->getClientOriginalName()));
        $file->move(public_path('images/meja'), $filename);
        $data['gambar'] = $filename;
    }

    $inserted = DB::table('meja')->insert($data);

    if ($inserted) {
        return redirect()->route('nimad.meja.index')->with('success', 'Meja berhasil ditambahkan');
    }

    return back()->with('error', 'Gagal menambahkan meja');
}

public function mejaUpdate(Request $request, $id)
{
    $request->validate([
        'nama_meja' => 'required|max:100|min:3',
        'kapasitas' => 'required|integer|min:1|max:20',
        'wifi' => 'required|in:0,1',
        'deskripsi' => 'nullable|string|max:500',
        'stok' => 'required|in:0,1',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ], [
        'nama_meja.required' => 'Nama meja harus diisi',
        'nama_meja.min' => 'Nama meja minimal 3 karakter',
        'nama_meja.max' => 'Nama meja maksimal 100 karakter',
        'kapasitas.required' => 'Kapasitas harus diisi',
        'kapasitas.min' => 'Kapasitas minimal 1 orang',
        'kapasitas.max' => 'Kapasitas maksimal 20 orang',
        'wifi.in' => 'Pilihan WiFi tidak valid',
        'stok.in' => 'Pilihan status tidak valid',
        'deskripsi.max' => 'Deskripsi maksimal 500 karakter',
        'gambar.image' => 'File harus berupa gambar',
        'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
        'gambar.max' => 'Ukuran gambar maksimal 2MB'
    ]);

    $data = [
        'nama_meja' => $request->nama_meja,
        'kapasitas' => $request->kapasitas,
        'wifi' => $request->wifi,
        'deskripsi' => $request->deskripsi,
        'stok' => $request->stok,
    ];

    if ($request->hasFile('gambar')) {
        // Hapus gambar lama jika ada
        $oldMeja = DB::table('meja')->where('id_meja', $id)->first();
        if ($oldMeja && $oldMeja->gambar && file_exists(public_path('images/meja/' . $oldMeja->gambar))) {
            unlink(public_path('images/meja/' . $oldMeja->gambar));
        }

        $file = $request->file('gambar');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '_', $file->getClientOriginalName()));
        $file->move(public_path('images/meja'), $filename);
        $data['gambar'] = $filename;
    }

    $updated = DB::table('meja')->where('id_meja', $id)->update($data);

    if ($updated) {
        return redirect()->route('nimad.meja.index')->with('success', 'Meja berhasil diperbarui');
    }

    return back()->with('error', 'Gagal memperbarui meja');
}

    public function mejaDestroy($id)
    {
        // Cek apakah meja sedang digunakan dalam pemesanan
        $pemesanan = DB::table('pemesanan')->where('id_meja', $id)->exists();
        
        if ($pemesanan) {
            return redirect()->back()->with('error', 'Meja tidak dapat dihapus karena terdapat pemesanan yang menggunakan meja ini');
        }

        // Hapus gambar jika ada
        $meja = DB::table('meja')->where('id_meja', $id)->first();
        if ($meja && $meja->gambar && file_exists(public_path('images/meja/' . $meja->gambar))) {
            unlink(public_path('images/meja/' . $meja->gambar));
        }

        $deleted = DB::table('meja')->where('id_meja', $id)->delete();

        if ($deleted) {
            return redirect()->route('nimad.meja.index')->with('success', 'Meja berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus meja');
    }

    // ===============================================
    // MENU MANAGEMENT
    // ===============================================


    // Update method menu di AdminController.php

    public function menuIndex()
    {
        $menu = DB::table('menu')->orderBy('created_at', 'desc')->get();
        return view('nimad.menu.index', compact('menu'));
    }

    public function menuStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100|min:3',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|numeric|min:0|max:10000000',
            'kategori' => 'required|in:makanan,minuman,sarapan',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'nama.required' => 'Nama menu harus diisi',
            'nama.min' => 'Nama menu minimal 3 karakter',
            'nama.max' => 'Nama menu maksimal 100 karakter',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
            'harga.max' => 'Harga maksimal Rp 10.000.000',
            'kategori.required' => 'Kategori harus dipilih',
            'kategori.in' => 'Kategori tidak valid',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'image.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        $data = [
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'created_at' => now(),
            'updated_at' => now()
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '_', $file->getClientOriginalName()));
            $file->move(public_path('images/menu'), $filename);
            $data['image'] = $filename;
        }

        $inserted = DB::table('menu')->insert($data);

        if ($inserted) {
            return redirect()->route('nimad.menu.index')->with('success', 'Menu berhasil ditambahkan');
        }

        return back()->with('error', 'Gagal menambahkan menu');
    }

    public function menuUpdate(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:100|min:3',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|numeric|min:0|max:10000000',
            'kategori' => 'required|in:makanan,minuman,sarapan',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'nama.required' => 'Nama menu harus diisi',
            'nama.min' => 'Nama menu minimal 3 karakter',
            'nama.max' => 'Nama menu maksimal 100 karakter',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
            'harga.max' => 'Harga maksimal Rp 10.000.000',
            'kategori.required' => 'Kategori harus dipilih',
            'kategori.in' => 'Kategori tidak valid',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'image.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        $data = [
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'updated_at' => now()
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            $oldMenu = DB::table('menu')->where('id', $id)->first();
            if ($oldMenu && $oldMenu->image && file_exists(public_path('images/menu/' . $oldMenu->image))) {
                unlink(public_path('images/menu/' . $oldMenu->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '_', $file->getClientOriginalName()));
            $file->move(public_path('images/menu'), $filename);
            $data['image'] = $filename;
        }

        $updated = DB::table('menu')->where('id', $id)->update($data);

        if ($updated) {
            return redirect()->route('nimad.menu.index')->with('success', 'Menu berhasil diperbarui');
        }

        return back()->with('error', 'Gagal memperbarui menu');
    }

    public function menuDestroy($id)
    {
        // Cek apakah menu memiliki rating
        $rating = DB::table('rating')->where('menu_id', $id)->exists();
        
        if ($rating) {
            return redirect()->back()->with('error', 'Menu tidak dapat dihapus karena terdapat rating yang terkait');
        }

        // Hapus gambar jika ada
        $menu = DB::table('menu')->where('id', $id)->first();
        if ($menu && $menu->image && file_exists(public_path('images/menu/' . $menu->image))) {
            unlink(public_path('images/menu/' . $menu->image));
        }

        $deleted = DB::table('menu')->where('id', $id)->delete();

        if ($deleted) {
            return redirect()->route('nimad.menu.index')->with('success', 'Menu berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus menu');
    }

    public function menuCreate()
    {
        return view('nimad.menu.create');
    }

    public function menuKategori()
    {
        $makanan = DB::table('menu')->where('kategori', 'makanan')->count();
        $minuman = DB::table('menu')->where('kategori', 'minuman')->count();
        $sarapan = DB::table('menu')->where('kategori', 'sarapan')->count();

        return view('nimad.menu.kategori', compact('makanan', 'minuman', 'sarapan'));
    }

    public function menuShow($id)
    {
        $menu = DB::table('menu')->where('id', $id)->first();
        
        if (!$menu) {
            return redirect()->route('nimad.menu.index')->with('error', 'Menu tidak ditemukan');
        }

        return view('nimad.menu.show', compact('menu'));
    }

    public function menuEdit($id)
    {
        $menu = DB::table('menu')->where('id', $id)->first();
        
        if (!$menu) {
            return redirect()->route('nimad.menu.index')->with('error', 'Menu tidak ditemukan');
        }

        return view('nimad.menu.edit', compact('menu'));
    }


    // ===============================================
    // RATING MANAGEMENT
    // ===============================================
    // Update method rating di AdminController.php

    public function ratingIndex()
    {
        $rating = DB::table('rating')
            ->leftJoin('menu', 'rating.menu_id', '=', 'menu.id')
            ->select('rating.*', 'menu.nama as nama_menu', 'menu.image as menu_image')
            ->orderBy('rating.created_at', 'desc')
            ->get();

        // Ambil daftar menu untuk dropdown
        $menuList = DB::table('menu')->select('id', 'nama', 'kategori')->orderBy('nama', 'asc')->get();

        return view('nimad.rating.index', compact('rating', 'menuList'));
    }

    public function ratingStore(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'username' => 'required|max:50|min:2',
            'email' => 'required|email|max:100',
            'nilai' => 'required|numeric|min:1|max:5',
            'komentar' => 'nullable|string|max:1000'
        ], [
            'menu_id.required' => 'Menu harus dipilih',
            'menu_id.exists' => 'Menu yang dipilih tidak valid',
            'username.required' => 'Username harus diisi',
            'username.min' => 'Username minimal 2 karakter',
            'username.max' => 'Username maksimal 50 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email maksimal 100 karakter',
            'nilai.required' => 'Rating harus dipilih',
            'nilai.numeric' => 'Rating harus berupa angka',
            'nilai.min' => 'Rating minimal 1',
            'nilai.max' => 'Rating maksimal 5',
            'komentar.max' => 'Komentar maksimal 1000 karakter'
        ]);

        $data = [
            'menu_id' => $request->menu_id,
            'username' => $request->username,
            'email' => $request->email,
            'nilai' => $request->nilai,
            'komentar' => $request->komentar,
            'created_at' => now(),
            'updated_at' => null
        ];

        $inserted = DB::table('rating')->insert($data);

        if ($inserted) {
            return redirect()->route('nimad.rating.index')->with('success', 'Rating berhasil ditambahkan');
        }

        return back()->with('error', 'Gagal menambahkan rating');
    }

    public function ratingUpdate(Request $request, $id)
    {
        $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'username' => 'required|max:50|min:2',
            'email' => 'required|email|max:100',
            'nilai' => 'required|numeric|min:1|max:5',
            'komentar' => 'nullable|string|max:1000'
        ], [
            'menu_id.required' => 'Menu harus dipilih',
            'menu_id.exists' => 'Menu yang dipilih tidak valid',
            'username.required' => 'Username harus diisi',
            'username.min' => 'Username minimal 2 karakter',
            'username.max' => 'Username maksimal 50 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email maksimal 100 karakter',
            'nilai.required' => 'Rating harus dipilih',
            'nilai.numeric' => 'Rating harus berupa angka',
            'nilai.min' => 'Rating minimal 1',
            'nilai.max' => 'Rating maksimal 5',
            'komentar.max' => 'Komentar maksimal 1000 karakter'
        ]);

        $data = [
            'menu_id' => $request->menu_id,
            'username' => $request->username,
            'email' => $request->email,
            'nilai' => $request->nilai,
            'komentar' => $request->komentar,
            'updated_at' => now()
        ];

        $updated = DB::table('rating')->where('id', $id)->update($data);

        if ($updated) {
            return redirect()->route('nimad.rating.index')->with('success', 'Rating berhasil diperbarui');
        }

        return back()->with('error', 'Gagal memperbarui rating');
    }

    public function ratingShow($id)
    {
        $rating = DB::table('rating')
            ->leftJoin('menu', 'rating.menu_id', '=', 'menu.id')
            ->select('rating.*', 'menu.nama as nama_menu', 'menu.image')
            ->where('rating.id', $id)
            ->first();

        if (!$rating) {
            return redirect()->route('nimad.rating.index')->with('error', 'Rating tidak ditemukan');
        }

        return view('nimad.rating.show', compact('rating'));
    }

    public function ratingDestroy($id)
    {
        $deleted = DB::table('rating')->where('id', $id)->delete();

        if ($deleted) {
            return redirect()->route('nimad.rating.index')->with('success', 'Rating berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus rating');
    }

    // ===============================================
    // STRUK MANAGEMENT
    // ===============================================
    public function strukIndex()
    {
        $struk = DB::table('struk')
            ->leftJoin('pemesanan', 'struk.id_pemesanan', '=', 'pemesanan.id_pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('struk.*', 'pemesanan.nama_pelanggan', 'meja.nama_meja')
            ->orderBy('struk.waktu_generate', 'desc')
            ->get();

        return view('nimad.struk.index', compact('struk'));
    }

    public function strukGenerate($id_pemesanan)
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('pemesanan.*', 'meja.nama_meja', 'meja.kapasitas', 'meja.wifi', 'meja.deskripsi', 'meja.gambar')
            ->where('pemesanan.id_pemesanan', $id_pemesanan)
            ->first();

        if (!$pemesanan) {
            return redirect()->back()->with('error', 'Pemesanan tidak ditemukan');
        }

        // Hanya bisa cetak struk untuk pemesanan yang disetujui atau ditolak
        if (!in_array($pemesanan->status, ['disetujui', 'ditolak'])) {
            return redirect()->back()->with('error', 'Struk hanya dapat dibuat untuk pemesanan yang sudah disetujui atau ditolak');
        }

        // Generate kode booking
        $kodeBooking = 'KP' . str_pad($id_pemesanan, 4, '0', STR_PAD_LEFT);
        
        // Format nama file: status-KODE-meja-tanggal-waktu.pdf
        $statusText = ucfirst($pemesanan->status);
        $mejaNama = str_replace(' ', '_', $pemesanan->nama_meja ?? 'Meja_' . $pemesanan->id_meja);
        $tanggal = \Carbon\Carbon::parse($pemesanan->tanggal_booking)->format('d_m_Y');
        $waktu = \Carbon\Carbon::parse($pemesanan->waktu_booking)->format('H_i');
        
        $filename = "{$pemesanan->status}-{$kodeBooking}-{$mejaNama}-{$tanggal}-{$waktu}.pdf";
        
        // Simpan record struk ke database
        $strukId = DB::table('struk')->insertGetId([
            'id_pemesanan' => $id_pemesanan,
            'nama_file' => $filename,
            'keterangan' => $pemesanan->status,
            'waktu_generate' => now()
        ]);

        // Data untuk template
        $data = [
            'pemesanan' => $pemesanan,
            'kodeBooking' => $kodeBooking,
            'strukId' => $strukId,
            'tanggalGenerate' => now()->format('d/m/Y H:i')
        ];

        $pdf = Pdf::loadView('nimad.struk.generate', $data)
            ->setPaper([0, 0, 255.09, 741.89], 'portrait')
            ->setOptions([
                'dpi' => 96,
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => false,
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => false,
                'margin_top' => 5,
                'margin_right' => 3,
                'margin_bottom' => 5,
                'margin_left' => 3
            ]);

        return $pdf->download($filename);
    }

    public function strukShow($id)
    {
        $struk = DB::table('struk')
            ->leftJoin('pemesanan', 'struk.id_pemesanan', '=', 'pemesanan.id_pemesanan')
            ->leftJoin('meja', 'pemesanan.id_meja', '=', 'meja.id_meja')
            ->select('struk.*', 'pemesanan.*', 'meja.nama_meja', 'meja.kapasitas')
            ->where('struk.id_struk', $id)
            ->first();

        if (!$struk) {
            return redirect()->route('nimad.struk.index')->with('error', 'Struk tidak ditemukan');
        }

        return view('nimad.struk.show', compact('struk'));
    }

    public function strukDestroy($id)
    {
        $deleted = DB::table('struk')->where('id_struk', $id)->delete();

        if ($deleted) {
            return redirect()->route('nimad.struk.index')->with('success', 'Struk berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus struk');
    }
}