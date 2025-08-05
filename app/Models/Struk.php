<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Struk extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'struk';

    /**
     * Primary key custom
     */
    protected $primaryKey = 'id_struk';

    /**
     * Field yang boleh diisi mass assignment
     */
    protected $fillable = [
        'id_pemesanan',
        'nama_file',
        'keterangan'
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'waktu_generate' => 'datetime'
    ];

    /**
     * Timestamps Laravel
     */
    public $timestamps = true;

    /**
     * Relationship dengan pemesanan (belongs to)
     */
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    /**
     * Accessor untuk URL file PDF
     */
    public function getFileUrlAttribute()
    {
        return $this->nama_file ? asset('storage/struk/' . $this->nama_file) : null;
    }

    /**
     * Accessor untuk keterangan dengan warna badge
     */
    public function getKeteranganBadgeAttribute()
    {
        $badges = [
            'disetujui' => 'success',
            'ditolak' => 'danger'
        ];

        return $badges[$this->keterangan] ?? 'secondary';
    }

    /**
     * Accessor untuk keterangan text
     */
    public function getKeteranganTextAttribute()
    {
        $keterangan = [
            'disetujui' => 'Pemesanan Disetujui',
            'ditolak' => 'Pemesanan Ditolak'
        ];

        return $keterangan[$this->keterangan] ?? 'Unknown';
    }

    /**
     * Accessor untuk waktu generate format Indonesia
     */
    public function getWaktuGenerateFormatAttribute()
    {
        return $this->created_at->format('d F Y - H:i');
    }

    /**
     * Method untuk generate nama file PDF
     */
    public static function generateFileName($id_pemesanan, $keterangan)
    {
        $timestamp = now()->format('YmdHis');
        return "struk_{$id_pemesanan}_{$timestamp}_{$keterangan}.pdf";
    }

    /**
     * Scope untuk struk berdasarkan keterangan
     */
    public function scopeByKeterangan($query, $keterangan)
    {
        return $query->where('keterangan', $keterangan);
    }

    /**
     * Scope untuk struk disetujui
     */
    public function scopeDisetujui($query)
    {
        return $query->where('keterangan', 'disetujui');
    }

    /**
     * Scope untuk struk ditolak
     */
    public function scopeDitolak($query)
    {
        return $query->where('keterangan', 'ditolak');
    }

    /**
     * Method untuk cek apakah file PDF ada
     */
    public function fileExists()
    {
        if (!$this->nama_file) return false;
        
        $filepath = storage_path('app/public/struk/' . $this->nama_file);
        return file_exists($filepath);
    }
}