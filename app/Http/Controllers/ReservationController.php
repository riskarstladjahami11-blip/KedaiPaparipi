<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meja;
use App\Models\Pemesanan;

class ReservationController extends Controller
{
    /**
     * Tampilkan form pemesanan untuk meja tertentu
     */
    public function form($id_meja)
    {
        // Cari meja berdasarkan ID
        $meja = Meja::where('id_meja', $id_meja)->first();

        // Jika meja tidak ditemukan
        if (!$meja) {
            return redirect()->route('reservation')
                ->with('error', 'Meja tidak ditemukan.');
        }

        // Jika meja tidak tersedia (stok = 0)
        if ($meja->stok <= 0) {
            return redirect()->route('reservation')
                ->with('error', 'Maaf, meja ini sudah tidak tersedia.');
        }

        return view('page.pemesananmeja', compact('meja'));
    }

    /**
     * Proses pemesanan - VERSION SIMPLE UNTUK DEBUG
     */
    public function store(Request $request)
    {
        // DEBUGGING: Tampilkan semua data yang diterima
        \Log::info('Form submitted with data:', $request->all());

        // COMMENT OUT DEBUG MODE - BIARKAN PROSES NORMAL
        // if (config('app.debug')) {
        //     return response()->json([
        //         'status' => 'debug',
        //         'message' => 'Form submitted successfully!',
        //         'data' => $request->all(),
        //         'method' => $request->method()
        //     ]);
        // }

        // Validasi input PALING SEDERHANA
        if (!$request->nama_pelanggan) {
            return redirect()->back()->with('error', 'Nama pelanggan wajib diisi');
        }

        if (!$request->email) {
            return redirect()->back()->with('error', 'Email wajib diisi');
        }

        if (!$request->no_wa) {
            return redirect()->back()->with('error', 'No WhatsApp wajib diisi');
        }

        if (!$request->id_meja) {
            return redirect()->back()->with('error', 'ID Meja tidak valid');
        }

        // Cek meja masih tersedia
        $meja = Meja::find($request->id_meja);
        if (!$meja) {
            return redirect()->route('reservation')
                ->with('error', 'Meja tidak ditemukan.');
        }

        if ($meja->stok <= 0) {
            return redirect()->route('reservation')
                ->with('error', 'Maaf, meja sudah tidak tersedia.');
        }

        try {
            // Test koneksi database dulu
            \Log::info('Testing database connection...');
            $dbTest = \DB::connection()->getPdo();
            \Log::info('Database connection OK');

            // Test apakah tabel pemesanan ada
            \Log::info('Testing table pemesanan...');
            $tableTest = \DB::table('pemesanan')->count();
            \Log::info('Table pemesanan exists with ' . $tableTest . ' records');

            // Insert manual ke database tanpa model dulu
            \Log::info('Attempting to insert data...');
            $insertData = [
                'nama_pelanggan' => $request->nama_pelanggan,
                'email' => $request->email,
                'no_wa' => $request->no_wa,
                'tanggal_booking' => $request->tanggal_booking ?: date('Y-m-d'),
                'waktu_booking' => $request->waktu_booking ?: date('H:i:s'),
                'id_meja' => $request->id_meja,
                'status' => 'pending',
                'waktu_pesan' => now()
            ];

            \Log::info('Data to insert:', $insertData);

            $insertResult = \DB::table('pemesanan')->insert($insertData);
            \Log::info('Insert result: ' . ($insertResult ? 'success' : 'failed'));

            // Ambil ID yang baru saja diinsert
            $lastId = \DB::getPdo()->lastInsertId();
            \Log::info('Last insert ID: ' . $lastId);

            $kode_booking = 'KP-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);

            // Log sukses
            \Log::info('Pemesanan berhasil disimpan', [
                'id' => $lastId,
                'kode_booking' => $kode_booking
            ]);

            // KIRIM WHATSAPP KE ADMIN
            $this->sendWhatsAppToAdmin($request, $lastId, $kode_booking);

            // Redirect dengan pesan sukses
            return redirect()->route('reservation')
                ->with('success', "✅ PEMESANAN BERHASIL! Kode booking: {$kode_booking}. Admin akan segera menghubungi Anda di nomor WhatsApp: {$request->no_wa}");
        } catch (\Exception $e) {
            // Log error detail yang SANGAT LENGKAP
            \Log::error('=== DETAILED ERROR START ===');
            \Log::error('Error message: ' . $e->getMessage());
            \Log::error('Error file: ' . $e->getFile());
            \Log::error('Error line: ' . $e->getLine());
            \Log::error('Error code: ' . $e->getCode());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            \Log::error('Request data: ' . json_encode($request->all()));
            \Log::error('=== DETAILED ERROR END ===');

            return redirect()->back()
                ->with('error', 'ERROR DETAIL: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')')
                ->withInput();
        }
    }

    /**
     * Kirim WhatsApp ke Admin - METHOD SIMPLE
     */
    private function sendWhatsAppToAdmin($request, $pemesananId, $kodeBooking)
    {
        $adminPhone = '6281240206683';

        // Buat pesan WhatsApp
        $message = "*PEMESANAN MEJA BARU - KEDAI PAPARIPI* 🍽️\n\n";
        $message .= "📋 *Detail Pemesanan:*\n";
        $message .= "• ID Pemesanan: {$pemesananId}\n";
        $message .= "• Kode Booking: {$kodeBooking}\n";
        $message .= "• Nama: {$request->nama_pelanggan}\n";
        $message .= "• Email: {$request->email}\n";
        $message .= "• No WA: {$request->no_wa}\n\n";

        $message .= "🪑 *Detail Meja:*\n";
        // Ambil data meja
        $meja = \DB::table('meja')->where('id_meja', $request->id_meja)->first();
        if ($meja) {
            $message .= "• Meja: {$meja->nama_meja}\n";
            $message .= "• Kapasitas: {$meja->kapasitas} Orang\n";
            $message .= "• WiFi: " . ($meja->wifi ? 'Tersedia' : 'Tidak Tersedia') . "\n\n";
        }

        $message .= "📅 *Jadwal Booking:*\n";
        $message .= "• Tanggal: " . date('d F Y', strtotime($request->tanggal_booking)) . "\n";
        $message .= "• Waktu: {$request->waktu_booking} WIT\n\n";

        $message .= "⏰ *Waktu Pesan:* " . date('d F Y - H:i') . " WIT\n\n";
        $message .= "💡 Silakan konfirmasi pemesanan ini melalui admin panel.\n";
        $message .= "📱 Balas pesan ini untuk konfirmasi.";

        try {
            // OPTION 1: WhatsApp Web Auto-Redirect (SIMPLE)
            $encodedMessage = urlencode($message);
            $whatsappUrl = "https://wa.me/{$adminPhone}?text={$encodedMessage}";

            // Log WhatsApp URL untuk debugging
            \Log::info('WhatsApp URL generated:', [
                'url' => $whatsappUrl,
                'admin_phone' => $adminPhone,
                'pemesanan_id' => $pemesananId
            ]);

            // Simpan URL ke session untuk redirect di frontend
            session(['whatsapp_redirect' => $whatsappUrl]);
            session(['show_whatsapp_button' => true]);

            \Log::info('WhatsApp message prepared for admin', [
                'admin_phone' => $adminPhone,
                'pemesanan_id' => $pemesananId,
                'message_length' => strlen($message)
            ]);
        } catch (\Exception $e) {
            // Log error tapi jangan gagalkan proses pemesanan
            \Log::error('Failed to prepare WhatsApp message', [
                'error' => $e->getMessage(),
                'pemesanan_id' => $pemesananId
            ]);
        }
    }
}
