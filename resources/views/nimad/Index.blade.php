@include('nimad.layouts.Header.Header', ['slot' => ''])

<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-4">
            <img src="{{ asset('nimad/vendors/images/banner-img.png') }}" alt="">
        </div>
        <div class="col-md-8">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Selamat datang kembali <div class="weight-600 font-30 text-blue">Admin Kedai Paparipi!</div>
            </h4>
            <p class="font-18 max-width-600">Dashboard untuk mengelola pemesanan meja, menu, dan operasional kedai.
                Pantau semua aktivitas pemesanan dan kelola reservasi pelanggan dengan mudah.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="dw dw-calendar1 fa-2x"></i>
                    </div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $totalPemesanan ?? 0 }}</div>
                    <div class="weight-600 font-14">Total Pemesanan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div class="icon-box bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="dw dw-hourglass fa-2x"></i>
                    </div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $pemesananPending ?? 0 }}</div>
                    <div class="weight-600 font-14">Pending</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div class="icon-box bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="dw dw-check fa-2x"></i>
                    </div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $pemesananDisetujui ?? 0 }}</div>
                    <div class="weight-600 font-14">Disetujui</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 mb-30">
        <div class="card-box height-100-p widget-style1">
            <div class="d-flex flex-wrap align-items-center">
                <div class="progress-data">
                    <div class="icon-box bg-info text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="dw dw-apartment fa-2x"></i>
                    </div>
                </div>
                <div class="widget-data">
                    <div class="h4 mb-0">{{ $mejaTersedia ?? 0 }}</div>
                    <div class="weight-600 font-14">Meja Tersedia</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-box mb-30">
    <h2 class="h4 pd-20">Pemesanan Terbaru</h2>
    <table class="data-table table nowrap">
        <thead>
            <tr>
                <th class="table-plus">ID</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>No. WhatsApp</th>
                <th>Meja</th>
                <th>Tanggal Booking</th>
                <th>Waktu Booking</th>
                <th>Status</th>
                <th class="datatable-nosort">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemesananTerbaru ?? [] as $pemesanan)
                <tr>
                    <td class="table-plus">
                        <strong>#{{ $pemesanan->id_pemesanan }}</strong>
                    </td>
                    <td>
                        <h5 class="font-16">{{ $pemesanan->nama_pelanggan }}</h5>
                        <small
                            class="text-muted">{{ $pemesanan->waktu_pesan ? \Carbon\Carbon::parse($pemesanan->waktu_pesan)->diffForHumans() : '' }}</small>
                    </td>
                    <td>{{ $pemesanan->email ?? '-' }}</td>
                    <td>
                        @if ($pemesanan->no_wa)
                            <a href="https://wa.me/{{ $pemesanan->no_wa }}" target="_blank" class="text-success">
                                <i class="fa fa-whatsapp"></i> {{ $pemesanan->no_wa }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <strong>{{ $pemesanan->nama_meja ?? 'Meja #' . $pemesanan->id_meja }}</strong><br>
                        <small class="text-muted">Kapasitas: {{ $pemesanan->kapasitas ?? '-' }} orang</small>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($pemesanan->tanggal_booking)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($pemesanan->waktu_booking)->format('H:i') }}</td>
                    <td>
                        @if ($pemesanan->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($pemesanan->status == 'disetujui')
                            <span class="badge badge-success">Disetujui</span>
                        @elseif($pemesanan->status == 'ditolak')
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#"
                                role="button" data-toggle="dropdown">
                                <i class="dw dw-more"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                {{-- Action berdasarkan status --}}
                                @if ($pemesanan->status == 'pending')
                                    <a class="dropdown-item text-success"
                                        href="{{ route('nimad.pemesanan.change-status', [$pemesanan->id_pemesanan, 'disetujui']) }}">
                                        <i class="dw dw-check"></i> Setujui
                                    </a>
                                    <a class="dropdown-item text-warning"
                                        href="{{ route('nimad.pemesanan.change-status', [$pemesanan->id_pemesanan, 'ditolak']) }}">
                                        <i class="dw dw-ban"></i> Tolak
                                    </a>
                                @endif

                                @if ($pemesanan->status == 'disetujui')
                                    <a class="dropdown-item text-info"
                                        href="{{ route('nimad.struk.generate', $pemesanan->id_pemesanan) }}"
                                        target="_blank">
                                        <i class="dw dw-invoice"></i> Cetak Struk
                                    </a>
                                    <a class="dropdown-item text-warning"
                                        href="{{ route('nimad.pemesanan.change-status', [$pemesanan->id_pemesanan, 'ditolak']) }}">
                                        <i class="dw dw-ban"></i> Ubah ke Ditolak
                                    </a>
                                @endif

                                @if ($pemesanan->status == 'ditolak')
                                    <a class="dropdown-item text-info"
                                        href="{{ route('nimad.struk.generate', $pemesanan->id_pemesanan) }}"
                                        target="_blank">
                                        <i class="dw dw-invoice"></i> Cetak Struk
                                    </a>
                                    <a class="dropdown-item text-success"
                                        href="{{ route('nimad.pemesanan.change-status', [$pemesanan->id_pemesanan, 'disetujui']) }}">
                                        <i class="dw dw-check"></i> Ubah ke Disetujui
                                    </a>
                                @endif

                                {{-- Divider sebelum delete --}}
                                <div class="dropdown-divider"></div>

                                {{-- Delete tersedia di semua status --}}
                                <form action="{{ route('nimad.pemesanan.destroy', $pemesanan->id_pemesanan) }}"
                                    method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item btn-delete text-danger"
                                        data-message="Yakin hapus pemesanan ini? Meja akan kembali tersedia.">
                                        <i class="dw dw-delete-3"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        <div class="py-4">
                            <i class="dw dw-calendar1 fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada pemesanan</h5>
                            <p class="text-muted">Pemesanan dari pelanggan akan muncul di sini</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('nimad.layouts.Footer.Footer')
