<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pemesanan - {{ $kodeBooking }}</title>
    <style>
        {!! file_get_contents(public_path('nimad/src/styles/struk.css')) !!}
    </style>
</head>

<body>
    <div class="struk-container">
        <!-- Watermark Background dengan Logo Diagonal -->
        @php
            $watermarkPath = public_path('nimad/vendors/images/deskapp-logo.png');
            $watermarkBase64 = '';
            if (file_exists($watermarkPath)) {
                $watermarkData = file_get_contents($watermarkPath);
                $watermarkBase64 = 'data:image/png;base64,' . base64_encode($watermarkData);
            }
        @endphp

        <!-- Debug Info (hapus setelah berhasil) -->
        <!-- Path: {{ $watermarkPath }} -->
        <!-- File exists: {{ file_exists($watermarkPath) ? 'YES' : 'NO' }} -->

        @if ($watermarkBase64)
            <div class="struk-watermark-logo">
                <img src="{{ $watermarkBase64 }}" alt="Watermark" class="watermark-image">
            </div>
        @else
            <!-- Fallback text watermark jika gambar tidak ada -->
            <div class="struk-watermark">KEDAI PAPARIPI</div>
        @endif

        <div class="struk-content">
            <!-- Header -->
            <div class="struk-header">
                @php
                    $logoPath = public_path('nimad/vendors/images/icon.png');
                    $logoBase64 = '';
                    if (file_exists($logoPath)) {
                        $logoData = file_get_contents($logoPath);
                        $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
                    }
                @endphp

                @if ($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="Logo" class="struk-logo">
                @else
                    <div style="width: 25px; height: 25px; margin: 0 auto 6px; background: #ddd; border-radius: 50%;">
                    </div>
                @endif
                <div class="struk-title">KEDAI PAPARIPI</div>
                <div class="struk-subtitle">Reservasi Meja</div>
                <div class="struk-location">Banda Neira, Maluku</div>
            </div>

            <!-- Kode Booking -->
            <div class="struk-booking-id">{{ $kodeBooking }}</div>

            <!-- Status -->
            <div class="struk-status struk-status-{{ $pemesanan->status }}">
                <div class="struk-status-badge">
                    @if ($pemesanan->status === 'disetujui')
                        [DISETUJUI]
                    @else
                        [DITOLAK]
                    @endif
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Info Pemesanan -->
            <div class="struk-section">
                <div class="struk-section-title">DATA PEMESANAN</div>

                <div class="struk-info-row">
                    <div class="struk-info-label">ID Pesanan:</div>
                    <div class="struk-info-value">#{{ $pemesanan->id_pemesanan }}</div>
                </div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Nama:</div>
                    <div class="struk-info-value">{{ $pemesanan->nama_pelanggan }}</div>
                </div>

                @if ($pemesanan->email)
                    <div class="struk-info-row">
                        <div class="struk-info-label">Email:</div>
                        <div class="struk-info-value">{{ $pemesanan->email }}</div>
                    </div>
                @endif

                @if ($pemesanan->no_wa)
                    <div class="struk-info-row">
                        <div class="struk-info-label">WhatsApp:</div>
                        <div class="struk-info-value">{{ $pemesanan->no_wa }}</div>
                    </div>
                @endif

                <div class="struk-info-row">
                    <div class="struk-info-label">Tgl Pesan:</div>
                    <div class="struk-info-value struk-date-time">
                        {{ $pemesanan->waktu_pesan ? \Carbon\Carbon::parse($pemesanan->waktu_pesan)->format('d/m/Y H:i') : '-' }}
                    </div>
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Info Reservasi -->
            <div class="struk-section">
                <div class="struk-section-title">DETAIL RESERVASI</div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Tanggal:</div>
                    <div class="struk-info-value struk-date-time">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_booking)->format('d/m/Y') }}
                    </div>
                </div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Hari:</div>
                    <div class="struk-info-value">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_booking)->locale('id')->format('l') }}
                    </div>
                </div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Waktu:</div>
                    <div class="struk-info-value struk-date-time">
                        {{ \Carbon\Carbon::parse($pemesanan->waktu_booking)->format('H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Info Meja -->
            <div class="struk-section">
                <div class="struk-section-title">INFORMASI MEJA</div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Meja:</div>
                    <div class="struk-info-value struk-bold">
                        {{ $pemesanan->nama_meja ?? 'Meja #' . $pemesanan->id_meja }}
                    </div>
                </div>

                <div class="struk-info-row">
                    <div class="struk-info-label">Kapasitas:</div>
                    <div class="struk-info-value">{{ $pemesanan->kapasitas ?? '-' }} orang</div>
                </div>

                <div class="struk-info-row">
                    <div class="struk-info-label">WiFi:</div>
                    <div class="struk-info-value">
                        {{ $pemesanan->wifi == 1 ? 'Tersedia' : 'Tidak Ada' }}
                    </div>
                </div>

                @if ($pemesanan->deskripsi)
                    <div class="struk-info-row">
                        <div class="struk-info-label">Deskripsi:</div>
                        <div class="struk-info-value">{{ $pemesanan->deskripsi }}</div>
                    </div>
                @endif
            </div>

            <div class="struk-divider"></div>

            <!-- Status Keterangan -->
            <div class="struk-section">
                <div class="struk-section-title">KETERANGAN</div>
                @if ($pemesanan->status === 'disetujui')
                    <div class="struk-center">
                        <div class="struk-bold">PEMESANAN DISETUJUI</div>
                        <div style="font-size: 9px; margin-top: 5px;">
                            Silakan datang sesuai jadwal.
                            Meja telah direservasi.
                        </div>
                    </div>
                @else
                    <div class="struk-center">
                        <div class="struk-bold">PEMESANAN DITOLAK</div>
                        <div style="font-size: 9px; margin-top: 5px;">
                            Mohon maaf, silakan hubungi
                            kami untuk info lebih lanjut.
                        </div>
                    </div>
                @endif
            </div>

            <div class="struk-divider-solid"></div>

            <!-- Thank You -->
            <div class="struk-thank-you">
                TERIMA KASIH
            </div>

            <!-- Contact Info -->
            <div class="struk-center" style="font-size: 9px; margin: 8px 0;">
                <div>www.kedaipaparipi.com</div>
                <div>info@kedaipaparipi.com</div>
                <div>+62 xxx-xxxx-xxxx</div>
            </div>

            <!-- Footer -->
            <div class="struk-footer">
                <div class="struk-footer-text">
                    Dicetak: {{ $tanggalGenerate }}<br>
                    ID Struk: #{{ $strukId }}<br>
                    Simpan struk ini sebagai bukti
                </div>
            </div>
        </div>
    </div>
</body>

</html>
