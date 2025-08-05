<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Menampilkan halaman contact
     */
    public function index()
    {
        return view('page.contact');
    }

    /**
     * Kirim email contact form ke rifaltomia25@gmail.com
     */
    public function send(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subject harus diisi.',
            'message.required' => 'Pesan harus diisi.',
        ]);

        try {
            // Subject email
            $emailSubject = 'Pesan dari Website Kedai Paparipi - ' . $validated['subject'];

            // Isi email simple
            $emailBody = "=== PESAN BARU DARI WEBSITE KEDAI PAPARIPI ===\n\n";
            $emailBody .= "Nama: " . $validated['name'] . "\n";
            $emailBody .= "Email: " . $validated['email'] . "\n";
            $emailBody .= "Subject: " . $validated['subject'] . "\n";
            $emailBody .= "Waktu: " . now()->format('d/m/Y H:i:s') . "\n";
            $emailBody .= "-------------------------------------------\n\n";
            $emailBody .= "PESAN:\n" . $validated['message'] . "\n\n";
            $emailBody .= "-------------------------------------------\n";
            $emailBody .= "Email ini dikirim otomatis dari website Kedai Paparipi\n";
            $emailBody .= "Untuk membalas, klik Reply di email ini.";

            Mail::raw($emailBody, function ($message) use ($validated, $emailSubject) {
                $message->to('kedaipaparipi@gmail.com')
                    ->subject($emailSubject)
                    ->replyTo($validated['email'], $validated['name']);
            });

            return redirect()->route('contact')
                ->with('success', 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi Kedai Paparipi.');
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Contact form error: ' . $e->getMessage());

            return redirect()->route('contact')
                ->with('error', 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi nanti.')
                ->withInput();
        }
    }
}
