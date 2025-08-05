<!DOCTYPE html>
<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Login Admin - Kedai Paparipi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('nimad/vendors/images/icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('nimad/vendors/images/icon.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('nimad/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('nimad/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('nimad/vendors/styles/style.css') }}">

    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        .alert {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }

        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }

        .text-danger {
            color: #a94442 !important;
        }

        .is-invalid {
            border-color: #a94442 !important;
        }

        .security-notice {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .security-notice i {
            color: #2196f3;
            margin-right: 8px;
        }

        .login-attempts {
            font-size: 12px;
            color: #666;
            text-align: center;
            margin-top: 10px;
        }

        /* reCAPTCHA Container Styling */
        .recaptcha-container {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .recaptcha-info {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 6px;
            padding: 12px;
            margin: 15px 0;
            font-size: 13px;
            color: #0369a1;
            text-align: center;
        }

        .recaptcha-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            margin-left: 8px;
            transition: all 0.3s ease;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-verified {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-expired {
            background-color: #e5e7eb;
            color: #374151;
        }

        /* Responsive reCAPTCHA */
        @media (max-width: 480px) {
            .recaptcha-container {
                padding: 10px;
            }

            .g-recaptcha {
                transform: scale(0.9);
                transform-origin: center;
            }
        }

        @media (max-width: 320px) {
            .g-recaptcha {
                transform: scale(0.77);
                transform-origin: center;
            }
        }

        /* Loading states */
        .login-loading {
            position: relative;
            pointer-events: none;
        }

        .login-loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 10px;
        }

        /* Enhanced button states */
        .btn-disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
            }

            70% {
                box-shadow: 0 0 0 5px rgba(13, 110, 253, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
            }
        }

        /* Password strength indicator */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 5px;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background-color: #dc3545;
            width: 25%;
        }

        .strength-fair {
            background-color: #fd7e14;
            width: 50%;
        }

        .strength-good {
            background-color: #ffc107;
            width: 75%;
        }

        .strength-strong {
            background-color: #198754;
            width: 100%;
        }
    </style>
</head>

<body class="login-page">
    <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-lg-7">
                    <img src="{{ asset('nimad/vendors/images/login-page-img.png') }}" alt="Kedai Paparipi Login">
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="login-box bg-white box-shadow border-radius-10" id="loginBox">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Login To Kedai Paparipi</h2>
                        </div>
                        {{-- Alert Messages --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                <i class="dw dw-check mr-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                <i class="dw dw-warning mr-2"></i>{{ session('error') }}
                            </div>
                        @endif

                        {{-- Login Form --}}
                        <form method="POST" action="{{ route('nimad.login.process') }}" id="loginForm">
                            @csrf

                            {{-- Username/Email Input --}}
                            <div class="input-group custom">
                                <input type="text" name="username"
                                    class="form-control form-control-lg @error('username') is-invalid @enderror"
                                    placeholder="Username atau Email" value="{{ old('username') }}" required
                                    autocomplete="username" autofocus id="usernameField">
                                <div class="input-group-append custom">
                                    <span class="input-group-text"><i class="icon-copy dw dw-user1"></i></span>
                                </div>
                            </div>
                            @error('username')
                                <div class="text-danger mb-2" style="font-size: 14px; margin-top: -10px;">
                                    <i class="dw dw-warning mr-1"></i>{{ $message }}
                                </div>
                            @enderror

                            {{-- Password Input --}}
                            <div class="input-group custom">
                                <input type="password" name="password"
                                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                                    placeholder="Password" required autocomplete="current-password" id="passwordField">
                                <div class="input-group-append custom">
                                    <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;"
                                        title="Tampilkan/Sembunyikan Password">
                                        <i class="dw dw-padlock1" id="passwordIcon"></i>
                                    </span>
                                </div>
                            </div>
                            @error('password')
                                <div class="text-danger mb-2" style="font-size: 14px; margin-top: -10px;">
                                    <i class="dw dw-warning mr-1"></i>{{ $message }}
                                </div>
                            @enderror

                            {{-- reCAPTCHA v2 Container --}}
                            <div class="recaptcha-container">
                                <div class="g-recaptcha"
                                    data-sitekey="{{ env('RECAPTCHA_SITE_KEY', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI') }}"
                                    data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired"
                                    data-error-callback="recaptchaError" data-theme="light" data-size="normal">
                                </div>
                            </div>

                            {{-- reCAPTCHA Status Info --}}
                            <div class="recaptcha-info">
                                <i class="dw dw-info"></i>
                                <strong>Status Verifikasi:</strong>
                                <span id="recaptcha-status" class="recaptcha-status status-pending">Belum
                                    Diverifikasi</span>
                            </div>

                            @error('g-recaptcha-response')
                                <div class="alert alert-danger">
                                    <i class="dw dw-warning mr-1"></i>{{ $message }}
                                </div>
                            @enderror

                            {{-- Remember & Forgot Password --}}
                            <div class="row pb-30">
                                <div class="col-6">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1"
                                            name="remember">
                                        <label class="custom-control-label" for="customCheck1">Remember Me</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="forgot-password">
                                        <a href="#" onclick="showForgotPassword()">Lupa Password?</a>
                                    </div>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="input-group mb-0">
                                        <button type="submit" class="btn btn-lg btn-block btn-disabled"
                                            id="loginBtn" disabled>
                                            <i class="dw dw-enter mr-2"></i>
                                            <span id="loginBtnText">Verifikasi reCAPTCHA Dulu</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        {{-- Login Attempts Counter --}}
                        @if (session('login_attempts'))
                            <div class="login-attempts">
                                <i class="dw dw-warning"></i>
                                Percobaan login: {{ session('login_attempts') }}/5
                                @if (session('login_attempts') >= 3)
                                    <br><small class="text-danger">Peringatan: {{ 5 - session('login_attempts') }}
                                        percobaan tersisa</small>
                                @endif
                            </div>
                        @endif
                        {{-- Footer --}}
                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                <i class="dw dw-shield"></i> Dilindungi oleh Google reCAPTCHA v2
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('nimad/vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('nimad/vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('nimad/vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('nimad/vendors/scripts/layout-settings.js') }}"></script>

    <script>
        let recaptchaVerified = false;
        let formSubmitted = false;

        // reCAPTCHA Callback Functions
        function recaptchaCallback(response) {
            if (response && response.length > 0) {
                recaptchaVerified = true;
                updateRecaptchaStatus('Terverifikasi', 'verified');
                enableLoginButton();
                console.log('reCAPTCHA verified successfully');
            }
        }

        function recaptchaExpired() {
            recaptchaVerified = false;
            updateRecaptchaStatus('Kadaluarsa - Verifikasi Ulang', 'expired');
            disableLoginButton('reCAPTCHA Kadaluarsa');
            console.log('reCAPTCHA expired');

            // Auto reset reCAPTCHA
            setTimeout(function() {
                if (typeof grecaptcha !== 'undefined') {
                    grecaptcha.reset();
                }
            }, 1000);
        }

        function recaptchaError() {
            recaptchaVerified = false;
            updateRecaptchaStatus('Error - Refresh Halaman', 'error');
            disableLoginButton('reCAPTCHA Error');
            console.log('reCAPTCHA error occurred');
        }

        // Update reCAPTCHA status display
        function updateRecaptchaStatus(text, status) {
            const statusElement = document.getElementById('recaptcha-status');
            statusElement.textContent = text;
            statusElement.className = 'recaptcha-status status-' + status;
        }

        // Enable login button
        function enableLoginButton() {
            const loginBtn = document.getElementById('loginBtn');
            const loginBtnText = document.getElementById('loginBtnText');

            loginBtn.disabled = false;
            loginBtn.className = 'btn btn-primary btn-lg btn-block';
            loginBtnText.textContent = 'Masuk';

            // Add pulse effect
            loginBtn.classList.add('pulse');
            setTimeout(() => loginBtn.classList.remove('pulse'), 3000);
        }

        // Disable login button
        function disableLoginButton(text) {
            const loginBtn = document.getElementById('loginBtn');
            const loginBtnText = document.getElementById('loginBtnText');

            loginBtn.disabled = true;
            loginBtn.className = 'btn btn-lg btn-block btn-disabled';
            loginBtnText.textContent = text || 'Verifikasi reCAPTCHA Dulu';
            loginBtn.classList.remove('pulse');
        }

        // Password Toggle Function
        function togglePassword() {
            const passwordField = document.getElementById('passwordField');
            const passwordIcon = document.getElementById('passwordIcon');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.className = 'dw dw-eye';
                passwordField.title = 'Password ditampilkan';
            } else {
                passwordField.type = 'password';
                passwordIcon.className = 'dw dw-padlock1';
                passwordField.title = 'Password disembunyikan';
            }
        }

        // Forgot Password Function
        function showForgotPassword() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '🔑 Lupa Password?',
                    html: `
                        <div class="text-left">
                            <p><strong>Hubungi Administrator:</strong></p>
                            <p>📧 Email: admin@kedaipaparipi.com</p>
                            <p>📞 Telepon: (021) 1234-5678</p>
                            <p>💬 WhatsApp: +62 812-3456-7890</p>
                            <hr>
                            <p><small>Sertakan username atau email Anda saat menghubungi administrator.</small></p>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonText: 'Mengerti'
                });
            } else {
                alert(
                    'Hubungi administrator untuk reset password:\n\n📧 Email: admin@kedaipaparipi.com\n📞 Telepon: (021) 1234-5678\n💬 WhatsApp: +62 812-3456-7890'
                );
            }
        }

        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Form validation and submission
        $('#loginForm').on('submit', function(e) {
            if (formSubmitted) {
                e.preventDefault();
                return false;
            }

            const username = $('input[name="username"]').val().trim();
            const password = $('input[name="password"]').val();
            const recaptchaResponse = grecaptcha.getResponse();

            // Validasi input
            if (username.length < 3) {
                e.preventDefault();
                showValidationError('Username minimal 3 karakter');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                showValidationError('Password minimal 6 karakter');
                return false;
            }

            // Validasi reCAPTCHA
            if (!recaptchaVerified || !recaptchaResponse) {
                e.preventDefault();
                showValidationError('Silakan verifikasi reCAPTCHA terlebih dahulu');
                return false;
            }

            // Prevent double submission
            formSubmitted = true;

            // Show loading state
            $('#loginBox').addClass('login-loading');
            $('#loginBtn').html('<i class="fa fa-spinner fa-spin mr-2"></i> Sedang masuk...').prop('disabled',
                true);

            // Allow form to submit naturally
            return true;
        });

        // Show validation error
        function showValidationError(message) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Validasi Error',
                    text: message,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            } else {
                alert(message);
            }
        }

        // Check if reCAPTCHA is loaded
        window.addEventListener('load', function() {
            // Check after 3 seconds
            setTimeout(function() {
                if (typeof grecaptcha === 'undefined') {
                    console.error('reCAPTCHA failed to load');
                    updateRecaptchaStatus('Gagal Memuat - Cek Koneksi', 'error');
                    disableLoginButton('reCAPTCHA Tidak Tersedia');
                } else {
                    console.log('reCAPTCHA loaded successfully');
                }
            }, 3000);

            // Auto-reset reCAPTCHA every 5 minutes to prevent expiration
            setInterval(function() {
                if (!recaptchaVerified && typeof grecaptcha !== 'undefined') {
                    try {
                        grecaptcha.reset();
                        updateRecaptchaStatus('Reset Otomatis - Verifikasi Ulang', 'pending');
                    } catch (e) {
                        console.log('Auto reset failed:', e);
                    }
                }
            }, 300000);
        });

        // Enhance user experience with input focus effects
        $('#usernameField, #passwordField').on('focus', function() {
            $(this).parent().addClass('focused');
        }).on('blur', function() {
            $(this).parent().removeClass('focused');
        });

        // Auto-complete protection
        setTimeout(function() {
            $('input[name="username"]').attr('autocomplete', 'username');
            $('input[name="password"]').attr('autocomplete', 'current-password');
        }, 1000);

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter' && recaptchaVerified) {
                $('#loginForm').submit();
            }
        });

        if (!window.fetch) {
            console.warn('Browser compatibility issue detected');
            updateRecaptchaStatus('Browser Tidak Didukung', 'error');
        }
    </script>

    <!-- SweetAlert2 for better UX (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
