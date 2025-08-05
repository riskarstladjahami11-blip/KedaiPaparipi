<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'pemesanan';

    /**
     * Primary key custom
     */
    protected $primaryKey = 'id_pemesanan';

    /**
     * Field yang boleh diisi mass assignment
     */
    protected $fillable = [
        'nama_pelanggan',
        'email',
        'no_wa',
        'tanggal_booking',
        'waktu_booking',
        'id_meja',
        'status'
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'tanggal_booking' => 'date',
        'waktu_booking' => 'datetime:H:i',
        'waktu_pesan' => 'datetime'
    ];

    /**
     * Timestamps Laravel (created_at, updated_at)
     * Karena ada waktu_pesan, kita tetap pakai timestamps
     */
    public $timestamps = true;

    /**
     * Relationship dengan meja (belongs to)
     */
    public function meja()
    {
        return $this->belongsTo(Meja::class, 'id_meja', 'id_meja');
    }

    /**
     * Relationship dengan struk (one to many)
     */
    public function struk()
    {
        return $this->hasMany(Struk::class, 'id_pemesanan', 'id_pemesanan');
    }

    /**
     * Accessor untuk status dengan badge color
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'disetujui' => 'success',
            'ditolak' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    /**
     * Accessor untuk status text Indonesia
     */
    public function getStatusTextAttribute()
    {
        $status = [
            'pending' => 'Menunggu Konfirmasi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak'
        ];

        return $status[$this->status] ?? 'Unknown';
    }

    /**
     * Accessor untuk tanggal booking format Indonesia
     */
    public function getTanggalBookingFormatAttribute()
    {
        return $this->tanggal_booking->format('d F Y');
    }

    /**
     * Accessor untuk waktu booking format 24 jam
     */
    public function getWaktuBookingFormatAttribute()
    {
        return $this->waktu_booking->format('H:i');
    }

    /**
     * Accessor untuk waktu pesan format Indonesia
     */
    public function getWaktuPesanFormatAttribute()
    {
        return $this->created_at->format('d F Y - H:i');
    }

    /**
     * Scope untuk status tertentu
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk pemesanan pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk pemesanan disetujui
     */
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    /**
     * Scope untuk pemesanan ditolak
     */
    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    /**
     * Method untuk approve pemesanan
     */
    public function approve()
    {
        $this->update(['status' => 'disetujui']);
        
        // Set stok meja menjadi 0
        $this->meja->book();
        
        return $this;
    }

    /**
     * Method untuk reject pemesanan
     */
    public function reject()
    {
        $this->update(['status' => 'ditolak']);
        
        // Stok meja tetap 1 (tidak berubah)
        // Tidak perlu update stok karena tetap tersedia
        
        return $this;
    }

    /**
     * Method untuk mendapatkan detail lengkap untuk WhatsApp
     */
    public function getWhatsappMessageAttribute()
    {
        $message = "*PEMESANAN MEJA BARU - KEDAI PAPARIPI*\n\n";
        $message .= "📋 *Detail Pemesanan:*\n";
        $message .= "• ID Pemesanan: {$this->id_pemesanan}\n";
        $message .= "• Nama: {$this->nama_pelanggan}\n";
        $message .= "• Email: {$this->email}\n";
        $message .= "• No WA: {$this->no_wa}\n\n";
        
        $message .= "🪑 *Detail Meja:*\n";
        $message .= "• Meja: {$this->meja->nama_meja}\n";
        $message .= "• Kapasitas: {$this->meja->kapasitas} Orang\n";
        $message .= "• WiFi: " . ($this->meja->wifi ? 'Tersedia' : 'Tidak Tersedia') . "\n\n";
        
        $message .= "📅 *Jadwal Booking:*\n";
        $message .= "• Tanggal: {$this->tanggal_booking_format}\n";
        $message .= "• Waktu: {$this->waktu_booking_format} WIT\n\n";
        
        $message .= "⏰ *Waktu Pesan:* {$this->waktu_pesan_format}\n\n";
        $message .= "💡 Silakan konfirmasi pemesanan ini melalui admin panel.";

        return $message;
    }

    /**
     * Method untuk generate kode booking unik
     */
    public function getKodeBookingAttribute()
    {
        return 'KP-' . str_pad($this->id_pemesanan, 4, '0', STR_PAD_LEFT);
    }
}