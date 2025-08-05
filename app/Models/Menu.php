<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'image'
    ];

    protected $casts = [
        'harga' => 'decimal:0',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relasi ke Model Rating
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'menu_id');
    }

    /**
     * Scope untuk filter berdasarkan kategori
     */
    public function scopeKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    /**
     * Accessor untuk URL gambar
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            // Jika path sudah lengkap (dimulai dengan http)
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            // Jika hanya nama file, tambahkan path asset
            return asset('images/menu/' . $this->image);
        }
        
        // Default image jika tidak ada
        return asset('images/page/noimage.jpg');
    }

    /**
     * Accessor untuk format harga rupiah
     */
    public function getHargaFormatAttribute()
    {
        return 'Rp' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Accessor untuk rata-rata rating
     */
    public function getAverageRatingAttribute()
    {
        if ($this->ratings && $this->ratings->count() > 0) {
            return round($this->ratings->avg('nilai'), 1);
        }
        return 0;
    }

    /**
     * Accessor untuk total jumlah rating
     */
    public function getTotalRatingAttribute()
    {
        if ($this->ratings) {
            return $this->ratings->count();
        }
        return 0;
    }

    /**
     * Static method untuk mendapatkan menu top rated - Versi Sederhana
     */
    public static function getTopRated($limit = null)
    {
        $menus = self::with('ratings')->get();
        
        // Jika tidak ada menu, return collection kosong
        if ($menus->isEmpty()) {
            return collect([]);
        }
        
        // Sort berdasarkan average rating
        $sorted = $menus->sortByDesc(function ($menu) {
            return $menu->average_rating;
        });

        if ($limit) {
            return $sorted->take($limit);
        }

        return $sorted;
    }
}