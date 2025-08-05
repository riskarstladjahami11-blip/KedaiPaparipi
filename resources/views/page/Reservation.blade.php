@include('page.header.Header')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('images/page/bg_3.jpg') }}');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 text-center mb-4">
                <h1 class="mb-2 bread">Book a table</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('home') }}">Home <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Book a Table</span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-3" id="sbpaparipimunculuntukkebawah">
    <div class="container">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h5><i class="fa fa-check-circle"></i> BERHASIL!</h5>
                {{ session('success') }}

                {{-- TOMBOL WHATSAPP JIKA ADA --}}
                @if (session('show_whatsapp_button') && session('whatsapp_redirect'))
                    <div class="mt-3">
                        <a href="{{ session('whatsapp_redirect') }}" target="_blank" class="btn btn-success btn-lg">
                            <i class="fab fa-whatsapp"></i> Kirim ke Admin WhatsApp
                        </a>
                        <br><small class="text-muted mt-2 d-block">
                            Klik tombol di atas untuk mengirim detail pemesanan ke admin melalui WhatsApp
                        </small>
                    </div>
                @endif

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5><i class="fa fa-exclamation-triangle"></i> ERROR!</h5>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Info Message --}}
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <h5><i class="fa fa-info-circle"></i> INFO</h5>
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>
</section>

<section class="paparipi-reservation-section">
    <div class="container">
        <div class="row">
            @foreach ($meja as $item)
                <div class="col-md-4 mb-4">
                    <div class="paparipi-card">
                        {{-- GAMBAR MEJA --}}
                        <div id="melihatgambarfull" class="paparipi-card-img"
                            style="background-image: url('{{ $item->image_url }}');">
                            <div class="paparipi-price-tag">
                                {{ $item->kapasitas }} Orang
                            </div>
                        </div>

                        <div class="paparipi-card-body">
                            {{-- NAMA MEJA DAN STATUS --}}
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="paparipi-card-title">{{ $item->nama_meja }}</h5>
                                {{-- STATUS BERDASARKAN KONDISI --}}
                                @if ($item->stok <= 0)
                                    <span class="paparipi-status-tag unavailable">Tidak Tersedia</span>
                                @elseif($item->pending_count > 0)
                                    <span class="paparipi-status-tag pending">Pending</span>
                                @else
                                    <span class="paparipi-status-tag available">Tersedia</span>
                                @endif
                            </div>

                            {{-- INFO WIFI --}}
                            <p class="paparipi-card-info">
                                <i class="fa fa-wifi"></i> {{ $item->wifi ? 'Wifi Tersedia' : 'Tanpa Wifi' }}
                            </p>

                            {{-- DESKRIPSI --}}
                            <p class="paparipi-card-desc">{{ $item->deskripsi }}</p>

                            {{-- TOMBOL BERDASARKAN KONDISI --}}
                            @if ($item->stok <= 0)
                                {{-- STOK HABIS --}}
                                <a href="#" class="btn btn-secondary disabled paparipi-btn-pesan">
                                    Tidak Tersedia
                                </a>
                            @elseif($item->pending_count > 0)
                                {{-- ADA PENDING --}}
                                <a href="#" class="btn btn-warning disabled paparipi-btn-pesan">
                                    Pending...
                                </a>
                            @else
                                {{-- TERSEDIA NORMAL --}}
                                <a href="{{ route('reservation.form', $item->id_meja) }}"
                                    class="btn btn-primary paparipi-btn-pesan">
                                    Pesan Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('page.footer.Footer')

<link rel="stylesheet" href="{{ asset('css/page/paparipi-reservation.css') }}">
