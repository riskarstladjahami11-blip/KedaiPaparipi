<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah admin sudah login
        if (!Session::has('admin_logged_in') || !Session::get('admin_logged_in')) {
            return $this->redirectToLogin('Silakan login terlebih dahulu untuk mengakses halaman admin');
        }

        // Cek apakah session admin masih valid
        $adminId = Session::get('admin_id');
        if (!$adminId) {
            return $this->forceLogoutAndRedirect('Session tidak valid, silakan login kembali');
        }

        // Cek session timeout (30 menit)
        $lastActivity = Session::get('admin_last_activity');
        if ($lastActivity) {
            $timeLimit = now()->subMinutes(30);
            
            if (Carbon::parse($lastActivity)->lt($timeLimit)) {
                return $this->forceLogoutAndRedirect('Session telah berakhir karena tidak ada aktivitas selama 30 menit. Silakan login kembali.');
            }
        }

        // Update last activity time
        Session::put('admin_last_activity', now());

        // Jika request adalah AJAX, return JSON response untuk session status
        if ($request->ajax() || $request->wantsJson()) {
            // Set header untuk indicate session is valid
            $response = $next($request);
            if (method_exists($response, 'header')) {
                $response->header('X-Session-Valid', 'true');
                $response->header('X-Session-Expires', now()->addMinutes(30)->timestamp);
            }
            return $response;
        }

        // Jika sudah login dan session valid, lanjutkan request
        return $next($request);
    }

    /**
     * Redirect to login with message
     */
    private function redirectToLogin($message)
    {
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'redirect' => route('nimad.login')
            ], 401);
        }

        return redirect()->route('nimad.login')->with('error', $message);
    }

    /**
     * Force logout and redirect
     */
    private function forceLogoutAndRedirect($message)
    {
        // Hapus semua session admin
        Session::forget(['admin_logged_in', 'admin_id', 'admin_username', 'admin_email', 'admin_login_time', 'admin_last_activity']);
        Session::flush();
        Session::regenerate();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'redirect' => route('nimad.login'),
                'session_expired' => true
            ], 401);
        }

        return redirect()->route('nimad.login')->with('error', $message);
    }
}