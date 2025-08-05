<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'meja';

    /**
     * Primary key custom (bukan 'id' default Laravel)
     */
    protected $primaryKey = 'id_meja';

    /**
     * Field yang boleh diisi mass assignment
     */
    protected $fillable = [
        'nama_meja',
        'gambar',
        'kapasitas',
        'wifi',
        'deskripsi',
        'stok'
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'wifi' => 'boolean',
        'kapasitas' => 'integer',
        'stok' => 'integer'
    ];

    /**
     * Accessor untuk URL gambar lengkap dengan fallback noimage.jpg
     */
    public function getImageUrlAttribute()
    {
        // Jika gambar NULL atau kosong, return noimage.jpg
        if (empty($this->gambar) || is_null($this->gambar)) {
            return asset('images/page/noimage.jpg');
        }
        
        // Jika ada gambar, return dari folder meja
        return asset('images/meja/' . $this->gambar);
    }

    /**
     * Method untuk mengecek apakah meja punya gambar
     */
    public function hasImage()
    {
        return !empty($this->gambar) && !is_null($this->gambar);
    }

    /**
     * Accessor untuk status ketersediaan
     */
    public function getStatusAttribute()
    {
        return $this->stok > 0 ? 'tersedia' : 'tidak_tersedia';
    }

    /**
     * Accessor untuk status text
     */
    public function getStatusTextAttribute()
    {
        return $this->stok > 0 ? 'Tersedia' : 'Tidak Tersedia';
    }

    /**
     * Accessor untuk status class CSS
     */
    public function getStatusClassAttribute()
    {
        return $this->stok > 0 ? 'tersedia' : 'tidak-tersedia';
    }

    /**
     * Scope untuk meja yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }

    /**
     * Scope untuk meja yang tidak tersedia
     */
    public function scopeTidakTersedia($query)
    {
        return $query->where('stok', 0);
    }

    /**
     * Method untuk mengecek apakah meja tersedia
     */
    public function isTersedia()
    {
        return $this->stok > 0;
    }

    /**
     * Relationship dengan pemesanan (one to many)
     */
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_meja', 'id_meja');
    }

    /**
     * Method untuk booking meja (set stok = 0)
     */
    public function book()
    {
        $this->update(['stok' => 0]);
    }

    /**
     * Method untuk release meja (set stok = 1)
     */
    public function release()
    {
        $this->update(['stok' => 1]);
    }
}