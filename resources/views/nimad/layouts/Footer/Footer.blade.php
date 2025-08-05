<div class="footer-wrap pd-20 mb-20 card-box">
    Kedai Paparipi Admin Panel - Dashboard Pemesanan Meja © {{ date('Y') }}
</div>
</div>
</div>

<!-- js -->
<script src="{{ asset('nimad/vendors/scripts/core.js') }}"></script>
<script src="{{ asset('nimad/vendors/scripts/script.min.js') }}"></script>
<script src="{{ asset('nimad/vendors/scripts/process.js') }}"></script>
<script src="{{ asset('nimad/vendors/scripts/layout-settings.js') }}"></script>

<!-- DataTables Scripts -->
<script src="{{ asset('nimad/src/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('nimad/src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('nimad/src/plugins/datatables/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('nimad/src/plugins/datatables/js/responsive.bootstrap4.min.js') }}"></script>

<!-- Optional: ApexCharts jika dibutuhkan di halaman lain -->
<script src="{{ asset('nimad/src/plugins/apexcharts/apexcharts.min.js') }}"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- IMPORTANT: Scripts khusus halaman dimuat dulu -->
@stack('scripts')

<script>
    $(document).ready(function() {
        // Setup CSRF token untuk AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTable HANYA jika belum diinisialisasi di halaman khusus
        if (!$.fn.DataTable.isDataTable('.data-table')) {
            $('.data-table').DataTable({
                responsive: true,
                columnDefs: [{
                    "targets": "datatable-nosort",
                    "orderable": false,
                }],
                "order": [
                    [0, "desc"] // Default sorting
                ],
                "pageLength": 25,
                "language": {
                    "sProcessing": "Memproses...",
                    "sLengthMenu": "Tampilkan _MENU_ data per halaman",
                    "sZeroRecords": "Tidak ditemukan data yang sesuai",
                    "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "sInfoFiltered": "(difilter dari _MAX_ total data)",
                    "sSearch": "Cari:",
                    "oPaginate": {
                        "sFirst": "Pertama",
                        "sPrevious": "Sebelumnya",
                        "sNext": "Selanjutnya",
                        "sLast": "Terakhir"
                    }
                }
            });
        }

        // Konfirmasi sebelum delete dengan SweetAlert2
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var message = $(this).data('message') || 'Apakah Anda yakin ingin menghapus data ini?';

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Konfirmasi approve/reject pemesanan dengan SweetAlert2
        $(document).on('click', 'a[href*="change-status"]', function(e) {
            e.preventDefault();
            var link = $(this).attr('href');
            var text = $(this).text().trim();
            var isApprove = link.includes('disetujui');
            var isReject = link.includes('ditolak');

            var title = '';
            var message = '';
            var confirmButtonColor = '';
            var confirmButtonText = '';

            if (isApprove) {
                title = 'Setujui Pemesanan?';
                message = 'Meja akan menjadi tidak tersedia setelah disetujui.';
                confirmButtonColor = '#28a745';
                confirmButtonText = 'Ya, Setujui!';
            } else if (isReject) {
                title = 'Tolak Pemesanan?';
                message = 'Meja akan tersedia kembali setelah ditolak.';
                confirmButtonColor = '#ffc107';
                confirmButtonText = 'Ya, Tolak!';
            }

            Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmButtonColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                }
            });
        });

        // Konfirmasi untuk approve/reject lama (untuk backward compatibility)
        $(document).on('click', 'a[href*="approve"], a[href*="reject"]', function(e) {
            e.preventDefault();
            var link = $(this).attr('href');
            var isApprove = link.includes('approve');

            var title = isApprove ? 'Setujui Pemesanan?' : 'Tolak Pemesanan?';
            var message = isApprove ?
                'Meja akan menjadi tidak tersedia setelah disetujui.' :
                'Meja akan tetap tersedia setelah ditolak.';
            var confirmButtonColor = isApprove ? '#28a745' : '#ffc107';
            var confirmButtonText = isApprove ? 'Ya, Setujui!' : 'Ya, Tolak!';

            Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: confirmButtonColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                }
            });
        });
    });

    // Show success/error messages dengan SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>


<script>
    // Session Timer Configuration (30 minutes = 1800 seconds)
    let sessionDuration = 1800; // 30 minutes in seconds
    let sessionTimer = sessionDuration;
    let timerInterval;
    let warningShown = false;

    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Start Session Timer
    function startSessionTimer() {
        timerInterval = setInterval(function() {
            sessionTimer--;
            updateTimerDisplay();

            // Show warning at 2 minutes remaining
            if (sessionTimer === 120 && !warningShown) {
                showSessionWarning();
                warningShown = true;
            }

            // Auto logout when timer reaches 0
            if (sessionTimer <= 0) {
                autoLogout();
            }
        }, 1000);
    }

    // Update Timer Display
    function updateTimerDisplay() {
        let minutes = Math.floor(sessionTimer / 60);
        let seconds = sessionTimer % 60;
        let display = minutes + ':' + (seconds < 30 ? '0' : '') + seconds;

        $('#session-timer').text(display);
        $('#session-time-display').text(display);

        // Change color when time is running out
        if (sessionTimer <= 120) { // 2 minutes
            $('#session-timer').removeClass('notification-active').addClass('badge-danger');
        } else if (sessionTimer <= 300) { // 5 minutes
            $('#session-timer').removeClass('notification-active').addClass('badge-warning');
        }
    }

    // Show Session Warning
    function showSessionWarning() {
        Swal.fire({
            title: '⚠️ Session Akan Berakhir!',
            text: 'Session Anda akan berakhir dalam 2 menit. Apakah Anda ingin melanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Perpanjang Session',
            cancelButtonText: 'Logout Sekarang',
            allowOutsideClick: false,
            allowEscapeKey: false,
            timer: 30000, // Auto close after 30 seconds
            timerProgressBar: true,
            didClose: () => {
                // If user doesn't respond, logout automatically
                if (sessionTimer <= 90) {
                    autoLogout();
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                extendSession();
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                performLogout();
            }
        });
    }

    // Extend Session
    function extendSession() {
        $.ajax({
            url: '{{ route('nimad.extend-session') }}',
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    sessionTimer = sessionDuration; // Reset to 10 minutes
                    warningShown = false;
                    $('#session-timer').removeClass('badge-danger badge-warning').addClass(
                        'notification-active');

                    Swal.fire({
                        title: '✅ Session Diperpanjang!',
                        text: 'Session Anda telah diperpanjang 30 menit lagi.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal memperpanjang session. Anda akan logout otomatis.',
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false
                });
                setTimeout(autoLogout, 3000);
            }
        });
    }

    // Auto Logout
    function autoLogout() {
        clearInterval(timerInterval);

        Swal.fire({
            title: '🔒 Session Berakhir!',
            text: 'Session Anda telah berakhir. Anda akan diarahkan ke halaman login.',
            icon: 'info',
            timer: 3000,
            showConfirmButton: false,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didClose: () => {
                window.location.href = '{{ route('nimad.logout') }}';
            }
        });
    }

    // Confirm Logout
    function confirmLogout() {
        Swal.fire({
            title: '🚪 Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar dari admin panel?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                performLogout();
            }
        });
    }

    // Perform Logout
    function performLogout() {
        clearInterval(timerInterval);

        // Show loading
        Swal.fire({
            title: 'Sedang Logout...',
            text: 'Mohon tunggu sebentar.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Redirect to logout
        setTimeout(() => {
            window.location.href = '{{ route('nimad.logout') }}';
        }, 1000);
    }

    // Show Profile
    function showProfile() {
        Swal.fire({
            title: '👤 Profile Admin',
            html: `
                            <div class="text-left">
                                <p><strong>Username:</strong> {{ Session::get('admin_username', 'Admin') }}</p>
                                <p><strong>Email:</strong> {{ Session::get('admin_email', 'admin@kedaipaparipi.com') }}</p>
                                <p><strong>Status:</strong> <span class="badge badge-success">Online</span></p>
                                <p><strong>Last Login:</strong> {{ date('d/m/Y H:i') }}</p>
                            </div>
                        `,
            icon: 'info',
            confirmButtonText: 'Tutup'
        });
    }

    // Reset Session Timer on Activity
    function resetSessionOnActivity() {
        if (sessionTimer < sessionDuration - 60) { // Only reset if more than 1 minute has passed
            sessionTimer = sessionDuration;
            warningShown = false;
            $('#session-timer').removeClass('badge-danger badge-warning').addClass('notification-active');
        }
    }

    // Monitor User Activity
    $(document).on('click keypress scroll mousemove', function() {
        resetSessionOnActivity();
    });

    // Start Timer on Page Load
    $(document).ready(function() {
        startSessionTimer();

        // Show welcome message
        @if (session('success'))
            Swal.fire({
                title: '🎉 Selamat Datang!',
                text: '{{ session('success') }}',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    });
</script>
</body>

</html>
