<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login admin
     */
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Session::has('admin_logged_in')) {
            return redirect()->route('nimad.index');
        }

        return view('nimad.login.index');
    }

    /**
     * Proses login admin dengan reCAPTCHA v2
     */
    public function processLogin(Request $request)
    {
        // Validasi input dasar
        $request->validate([
            'username' => 'required|string|min:3|max:50',
            'password' => 'required|string|min:6',
            'g-recaptcha-response' => 'required'
        ], [
            'username.required' => 'Username harus diisi',
            'username.min' => 'Username minimal 3 karakter',
            'username.max' => 'Username maksimal 50 karakter',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'g-recaptcha-response.required' => 'Silakan verifikasi reCAPTCHA dengan mencentang "I\'m not a robot"'
        ]);

        // Validasi reCAPTCHA v2
        if (!$this->validateRecaptchaV2($request->input('g-recaptcha-response'))) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Verifikasi reCAPTCHA gagal. Silakan centang "I\'m not a robot" dan coba lagi.');
        }

        // Cek dan update login attempts
        $loginAttempts = $this->getLoginAttempts($request->ip());
        if ($loginAttempts >= 5) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam 15 menit.')
                ->with('login_attempts', $loginAttempts);
        }

        // Cari user berdasarkan username atau email
        $admin = DB::table('nimadkp')
            ->where('username', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        // Cek apakah user ada dan password cocok
        if ($admin && Hash::check($request->password, $admin->password)) {
            // Reset login attempts setelah berhasil
            $this->resetLoginAttempts($request->ip());

            // Set session login dengan timestamp
            Session::put('admin_logged_in', true);
            Session::put('admin_id', $admin->id);
            Session::put('admin_username', $admin->username);
            Session::put('admin_email', $admin->email);
            Session::put('admin_login_time', now());
            Session::put('admin_last_activity', now());
            Session::put('admin_ip', $request->ip());
            Session::put('admin_user_agent', $request->userAgent());

            // Set session lifetime ke 30 menit (600 detik)
            config(['session.lifetime' => 30]);

            // Log successful login
            $this->logLoginActivity($admin->id, 'success', $request->ip(), $request->userAgent());

            // Redirect ke dashboard dengan pesan sukses
            return redirect()->route('nimad.index')->with('success', 'Selamat datang, ' . $admin->username . '! Session akan berakhir dalam 30 menit.');
        }

        // Login gagal - increment login attempts
        $this->incrementLoginAttempts($request->ip());
        $newAttempts = $this->getLoginAttempts($request->ip());

        // Log failed login
        $this->logLoginActivity($admin->id ?? null, 'failed', $request->ip(), $request->userAgent(), $request->username);

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username/Email atau Password tidak sesuai')
            ->with('login_attempts', $newAttempts);
    }

    /**
     * Validasi Google reCAPTCHA v2
     */
    private function validateRecaptchaV2($recaptchaResponse)
    {
        $secretKey = env('RECAPTCHA_SECRET_KEY');
        
        if (!$secretKey) {
            // Jika tidak ada secret key, skip validasi (untuk development)
            if (env('APP_ENV') === 'local') {
                \Log::info('reCAPTCHA validation skipped - development mode');
                return true;
            } else {
                \Log::error('reCAPTCHA secret key not configured');
                return false;
            }
        }

        if (empty($recaptchaResponse)) {
            \Log::warning('Empty reCAPTCHA response received');
            return false;
        }

        try {
            $response = Http::timeout(10)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => request()->ip()
            ]);

            if (!$response->successful()) {
                \Log::error('reCAPTCHA API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return false;
            }

            $responseData = $response->json();
            
            // Log response untuk debugging (hanya di development)
            if (env('APP_ENV') === 'local') {
                \Log::debug('reCAPTCHA response', $responseData);
            }

            // Cek apakah verifikasi berhasil
            if (!isset($responseData['success']) || !$responseData['success']) {
                \Log::warning('reCAPTCHA verification failed', [
                    'error_codes' => $responseData['error-codes'] ?? 'unknown',
                    'ip' => request()->ip()
                ]);
                return false;
            }

            // Optional: Cek hostname (untuk security ekstra)
            if (isset($responseData['hostname'])) {
                $allowedHosts = [
                    'localhost',
                    '127.0.0.1',
                    'kedaipaparipi.tes',
                    parse_url(env('APP_URL'), PHP_URL_HOST)
                ];
                
                if (!in_array($responseData['hostname'], array_filter($allowedHosts))) {
                    \Log::warning('reCAPTCHA hostname mismatch', [
                        'received' => $responseData['hostname'],
                        'allowed' => $allowedHosts
                    ]);
                    // Dalam development, masih allow meskipun hostname tidak match
                    if (env('APP_ENV') !== 'local') {
                        return false;
                    }
                }
            }

            \Log::info('reCAPTCHA verification successful', [
                'ip' => request()->ip(),
                'hostname' => $responseData['hostname'] ?? 'unknown'
            ]);

            return true;

        } catch (\Exception $e) {
            \Log::error('reCAPTCHA validation exception', [
                'message' => $e->getMessage(),
                'ip' => request()->ip()
            ]);
            
            // Dalam production, return false jika ada error
            // Dalam development, bisa return true untuk testing
            return env('APP_ENV') === 'local';
        }
    }

    /**
     * Get login attempts untuk IP tertentu
     */
    private function getLoginAttempts($ip)
    {
        $attempts = Session::get('login_attempts_' . md5($ip), 0);
        $lastAttempt = Session::get('last_attempt_' . md5($ip));
        
        // Reset attempts jika sudah lebih dari 15 menit
        if ($lastAttempt && Carbon::parse($lastAttempt)->addMinutes(15)->isPast()) {
            Session::forget(['login_attempts_' . md5($ip), 'last_attempt_' . md5($ip)]);
            return 0;
        }
        
        return $attempts;
    }

    /**
     * Increment login attempts
     */
    private function incrementLoginAttempts($ip)
    {
        $ipHash = md5($ip);
        $attempts = $this->getLoginAttempts($ip) + 1;
        Session::put('login_attempts_' . $ipHash, $attempts);
        Session::put('last_attempt_' . $ipHash, now());
        
        \Log::warning('Login attempt failed', [
            'ip' => $ip,
            'attempts' => $attempts,
            'user_agent' => request()->userAgent()
        ]);
    }

    /**
     * Reset login attempts
     */
    private function resetLoginAttempts($ip)
    {
        $ipHash = md5($ip);
        Session::forget(['login_attempts_' . $ipHash, 'last_attempt_' . $ipHash]);
        
        \Log::info('Login attempts reset for IP: ' . $ip);
    }

    /**
     * Log login activity
     */
    private function logLoginActivity($adminId, $status, $ip, $userAgent, $username = null)
    {
        try {
            DB::table('login_logs')->insert([
                'admin_id' => $adminId,
                'username' => $username,
                'ip_address' => $ip,
                'user_agent' => substr($userAgent, 0, 500), // Limit user agent length
                'status' => $status,
                'created_at' => now()
            ]);
        } catch (\Exception $e) {
            // Jika tabel login_logs belum ada, log ke file saja
            \Log::info('Login activity: ' . $status, [
                'admin_id' => $adminId,
                'username' => $username,
                'ip' => $ip,
                'user_agent' => $userAgent
            ]);
        }
    }

    /**
     * Test reCAPTCHA (untuk development)
     */
    public function testRecaptcha(Request $request)
    {
        // Hanya untuk development
        if (env('APP_ENV') !== 'local') {
            abort(404);
        }

        $recaptchaResponse = $request->input('g-recaptcha-response');
        $isValid = $this->validateRecaptchaV2($recaptchaResponse);

        return response()->json([
            'recaptcha_response' => $recaptchaResponse ? 'Present' : 'Missing',
            'response_length' => strlen($recaptchaResponse ?? ''),
            'is_valid' => $isValid,
            'site_key' => env('RECAPTCHA_SITE_KEY'),
            'has_secret_key' => !empty(env('RECAPTCHA_SECRET_KEY')),
            'app_env' => env('APP_ENV'),
            'ip' => request()->ip()
        ]);
    }

    /**
     * Extend Session (AJAX)
     */
    public function extendSession(Request $request)
    {
        // Cek apakah admin masih login
        if (!Session::has('admin_logged_in')) {
            return response()->json([
                'success' => false,
                'message' => 'Session tidak valid'
            ], 401);
        }

        // Update last activity time
        Session::put('admin_last_activity', now());
        
        // Regenerate session ID untuk keamanan
        Session::regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Session berhasil diperpanjang',
            'expires_at' => now()->addMinutes(30)->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Check Session Status (AJAX)
     */
    public function checkSession(Request $request)
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json([
                'valid' => false,
                'message' => 'Session expired'
            ]);
        }

        $lastActivity = Session::get('admin_last_activity');
        $timeLimit = now()->subMinutes(30); // 30 menit yang lalu

        // Cek apakah session sudah expired
        if ($lastActivity && Carbon::parse($lastActivity)->lt($timeLimit)) {
            // Session expired, hapus session
            $this->forceLogout();
            
            return response()->json([
                'valid' => false,
                'message' => 'Session expired due to inactivity'
            ]);
        }

        // Update last activity
        Session::put('admin_last_activity', now());

        return response()->json([
            'valid' => true,
            'admin' => [
                'id' => Session::get('admin_id'),
                'username' => Session::get('admin_username'),
                'email' => Session::get('admin_email'),
                'last_activity' => Session::get('admin_last_activity')
            ]
        ]);
    }

    /**
     * Logout admin
     */
    public function logout()
    {
        $username = Session::get('admin_username', 'Admin');
        $adminId = Session::get('admin_id');
        
        // Log logout activity
        if ($adminId) {
            $this->logLoginActivity($adminId, 'logout', request()->ip(), request()->userAgent());
        }
        
        // Hapus semua session admin
        $this->forceLogout();
        
        // Redirect ke halaman login dengan pesan
        return redirect()->route('nimad.login')->with('success', 'Sampai jumpa, ' . $username . '! Anda berhasil logout.');
    }

    /**
     * Force logout (untuk session expired)
     */
    private function forceLogout()
    {
        Session::forget(['admin_logged_in', 'admin_id', 'admin_username', 'admin_email', 'admin_login_time', 'admin_last_activity', 'admin_ip', 'admin_user_agent']);
        Session::flush();
        Session::regenerate();
    }

    /**
     * Get Admin Info (AJAX)
     */
    public function getAdminInfo()
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        $loginTime = Session::get('admin_login_time');
        $lastActivity = Session::get('admin_last_activity');

        return response()->json([
            'admin' => [
                'id' => Session::get('admin_id'),
                'username' => Session::get('admin_username'),
                'email' => Session::get('admin_email'),
                'login_time' => $loginTime ? Carbon::parse($loginTime)->format('d/m/Y H:i:s') : null,
                'last_activity' => $lastActivity ? Carbon::parse($lastActivity)->format('d/m/Y H:i:s') : null,
                'session_duration' => $loginTime ? Carbon::parse($loginTime)->diffForHumans() : null,
                'ip_address' => Session::get('admin_ip'),
                'user_agent' => Session::get('admin_user_agent')
            ]
        ]);
    }

    /**
     * Get login statistics (untuk monitoring)
     */
    public function getLoginStats()
    {
        if (!Session::has('admin_logged_in')) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        try {
            // Stats hari ini
            $today = DB::table('login_logs')
                ->whereDate('created_at', now())
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status');

            // Stats 7 hari terakhir
            $lastWeek = DB::table('login_logs')
                ->where('created_at', '>=', now()->subDays(7))
                ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
                ->groupBy('date', 'status')
                ->get();

            return response()->json([
                'today' => $today,
                'last_week' => $lastWeek,
                'generated_at' => now()->format('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Stats not available',
                'message' => 'Login logs table may not exist'
            ]);
        }
    }
}