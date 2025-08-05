<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\Menu;

class RatingController extends Controller
{
    /**
     * Store a newly created rating in storage dengan realtime update.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'selected_menus' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string'
        ]);

        // Decode selected menus (dari JSON string)
        $selectedMenus = json_decode($request->selected_menus, true);

        if (!$selectedMenus || !is_array($selectedMenus)) {
            return response()->json([
                'success' => false,
                'message' => 'Menu harus dipilih'
            ], 400);
        }

        // Simpan rating untuk setiap menu yang dipilih
        $savedRatings = [];
        $updatedMenus = [];

        foreach ($selectedMenus as $menuId) {
            // Pastikan menu exists
            $menu = Menu::find($menuId);
            if ($menu) {
                // Simpan rating baru
                $rating = Rating::create([
                    'menu_id' => $menuId,
                    'username' => $request->nama,
                    'email' => $request->email,
                    'nilai' => $request->rating,
                    'komentar' => $request->komentar
                ]);

                $savedRatings[] = $rating;

                // Hitung ulang rata-rata rating REALTIME untuk menu ini
                $avgRating = $this->calculateMenuAverageRating($menuId);
                $totalReviews = $this->calculateMenuTotalReviews($menuId);

                $updatedMenus[] = [
                    'menu_id' => $menuId,
                    'menu_nama' => $menu->nama,
                    'new_average_rating' => $avgRating,
                    'total_reviews' => $totalReviews,
                    'rating_stars' => $this->generateStarsHTML($avgRating)
                ];
            }
        }

        // Return response untuk AJAX dengan data updated
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Rating berhasil disimpan!',
                'data' => [
                    'saved_ratings' => $savedRatings,
                    'updated_menus' => $updatedMenus
                ]
            ]);
        }

        // Redirect dengan flash message untuk form biasa
        return redirect()->back()->with('success', 'Rating berhasil disimpan!');
    }

    /**
     * Hitung rata-rata rating untuk menu tertentu REALTIME
     */
    private function calculateMenuAverageRating($menuId)
    {
        $average = Rating::where('menu_id', $menuId)->avg('nilai');
        return $average ? round($average, 1) : 0;
    }

    /**
     * Hitung total jumlah rating untuk menu tertentu
     */
    private function calculateMenuTotalReviews($menuId)
    {
        return Rating::where('menu_id', $menuId)->count();
    }

    /**
     * Generate HTML untuk bintang rating
     */
    private function generateStarsHTML($averageRating)
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= round($averageRating)) {
                $html .= '<i class="fas fa-star text-warning"></i>';
            } elseif ($i - 0.5 <= $averageRating) {
                $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
            } else {
                $html .= '<i class="far fa-star text-muted"></i>';
            }
        }
        return $html;
    }

    /**
     * Get updated rating data untuk AJAX request
     */
    public function getUpdatedRatings(Request $request)
    {
        $menuIds = $request->input('menu_ids', []);
        $updatedMenus = [];

        foreach ($menuIds as $menuId) {
            $menu = Menu::find($menuId);
            if ($menu) {
                $avgRating = $this->calculateMenuAverageRating($menuId);
                $totalReviews = $this->calculateMenuTotalReviews($menuId);

                $updatedMenus[] = [
                    'menu_id' => $menuId,
                    'menu_nama' => $menu->nama,
                    'average_rating' => $avgRating,
                    'total_reviews' => $totalReviews,
                    'rating_stars' => $this->generateStarsHTML($avgRating)
                ];
            }
        }

        return response()->json([
            'success' => true,
            'updated_menus' => $updatedMenus
        ]);
    }

    public function getMenuComments(Request $request)
    {
        $menuId = $request->input('menu_id');

        if (!$menuId) {
            return response()->json([
                'success' => false,
                'message' => 'Menu ID diperlukan'
            ], 400);
        }

        // Ambil menu info
        $menu = Menu::find($menuId);
        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        // Ambil semua rating/komentar untuk menu ini
        $ratings = Rating::where('menu_id', $menuId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung rata-rata dan total
        $averageRating = $this->calculateMenuAverageRating($menuId);
        $totalReviews = $this->calculateMenuTotalReviews($menuId);

        // Format data untuk response
        $formattedRatings = $ratings->map(function ($rating) {
            return [
                'id' => $rating->id,
                'username' => $rating->username,
                'email' => $rating->email,
                'nilai' => $rating->nilai,
                'komentar' => $rating->komentar,
                'created_at' => $rating->created_at->format('d M Y'),
                'created_at_time' => $rating->created_at->format('H:i'),
                'rating_stars' => $this->generateStarsHTML($rating->nilai)
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'menu' => [
                    'id' => $menu->id,
                    'nama' => $menu->nama,
                    'harga_format' => $menu->harga_format,
                    'image_url' => $menu->image_url
                ],
                'summary' => [
                    'average_rating' => $averageRating,
                    'total_reviews' => $totalReviews,
                    'rating_stars' => $this->generateStarsHTML($averageRating)
                ],
                'ratings' => $formattedRatings
            ]
        ]);
    }
}
