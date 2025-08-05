@include('nimad.layouts.Header.Header', ['slot' => ''])

<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Manajemen Pemesanan</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nimad.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pemesanan</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <div class="dropdown">
                <a class="btn btn-primary dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                    Filter Status
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ route('nimad.pemesanan.index') }}">Semua Status</a>
                    <a class="dropdown-item" href="{{ route('nimad.pemesanan.pending') }}">Pending</a>
                    <a class="dropdown-item" href="{{ route('nimad.pemesanan.disetujui') }}">Disetujui</a>
                    <a class="dropdown-item" href="{{ route('nimad.pemesanan.ditolak') }}">Ditolak</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alert Messages sudah dihandle di layout utama dengan SweetAlert2 --}}

<div class="card-box mb-30">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Pemesanan Meja</h4>

    </div>
    <div class="pb-20">
        <table class="data-table table stripe hover nowrap">
            <thead>
                <tr>
                    <th class="table-plus datatable-nosort">ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>No. WhatsApp</th>
                    <th>Meja</th>
                    <th>Tanggal Booking</th>
                    <th>Waktu Booking</th>
                    <th>Status</th>
                    <th>Waktu Pesan</th>
                    <th class="datatable-nosort">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemesanan as $item)
                    <tr>
                        <td class="table-plus">
                            <strong>#{{ $item->id_pemesanan }}</strong>
                        </td>
                        <td>
                            <h5 class="font-16">{{ $item->nama_pelanggan }}</h5>
                            <small class="text-muted">
                                {{ $item->waktu_pesan ? \Carbon\Carbon::parse($item->waktu_pesan)->diffForHumans() : '' }}
                            </small>
                        </td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>
                            @if ($item->no_wa)
                                <a href="https://wa.me/{{ $item->no_wa }}" target="_blank" class="text-success">
                                    <i class="fa fa-whatsapp"></i> {{ $item->no_wa }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <strong>{{ $item->nama_meja ?? 'Meja #' . $item->id_meja }}</strong><br>
                            <small class="text-muted">Kapasitas: {{ $item->kapasitas ?? '-' }} orang</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu_booking)->format('H:i') }}</td>
                        <td>
                            @if ($item->status == 'pending')
                                <span class="badge badge-warning">
                                    <i class="dw dw-hourglass"></i> Pending
                                </span>
                            @elseif($item->status == 'disetujui')
                                <span class="badge badge-success">
                                    <i class="dw dw-check"></i> Disetujui
                                </span>
                            @elseif($item->status == 'ditolak')
                                <span class="badge badge-danger">
                                    <i class="dw dw-ban"></i> Ditolak
                                </span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $item->waktu_pesan ? \Carbon\Carbon::parse($item->waktu_pesan)->format('d/m/Y H:i') : '-' }}
                            </small>
                        </td>
                        <td>
                            <div class="dropdown">
                                <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
                                    href="#" role="button" data-toggle="dropdown">
                                    <i class="dw dw-more"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                    {{-- Action berdasarkan status --}}
                                    @if ($item->status == 'pending')
                                        <a class="dropdown-item text-success"
                                            href="{{ route('nimad.pemesanan.change-status', [$item->id_pemesanan, 'disetujui']) }}">
                                            <i class="dw dw-check"></i> Setujui
                                        </a>
                                        <a class="dropdown-item text-warning"
                                            href="{{ route('nimad.pemesanan.change-status', [$item->id_pemesanan, 'ditolak']) }}">
                                            <i class="dw dw-ban"></i> Tolak
                                        </a>
                                    @endif

                                    @if ($item->status == 'disetujui')
                                        <a class="dropdown-item text-info"
                                            href="{{ route('nimad.struk.generate', $item->id_pemesanan) }}"
                                            target="_blank">
                                            <i class="dw dw-invoice"></i> Cetak Struk
                                        </a>
                                        <a class="dropdown-item text-warning"
                                            href="{{ route('nimad.pemesanan.change-status', [$item->id_pemesanan, 'ditolak']) }}">
                                            <i class="dw dw-ban"></i> Ubah ke Ditolak
                                        </a>
                                    @endif

                                    @if ($item->status == 'ditolak')
                                        <a class="dropdown-item text-info"
                                            href="{{ route('nimad.struk.generate', $item->id_pemesanan) }}"
                                            target="_blank">
                                            <i class="dw dw-invoice"></i> Cetak Struk
                                        </a>
                                        <a class="dropdown-item text-success"
                                            href="{{ route('nimad.pemesanan.change-status', [$item->id_pemesanan, 'disetujui']) }}">
                                            <i class="dw dw-check"></i> Ubah ke Disetujui
                                        </a>
                                    @endif

                                    {{-- Divider sebelum delete --}}
                                    <div class="dropdown-divider"></div>

                                    {{-- Delete tersedia di semua status --}}
                                    <form action="{{ route('nimad.pemesanan.destroy', $item->id_pemesanan) }}"
                                        method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger btn-delete"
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
                        <td colspan="10" class="text-center">
                            <div class="py-5">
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
</div>

@include('nimad.layouts.Footer.Footer')
