@include('page.header.Header')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('images/page/bg_3.jpg') }}');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate text-center mb-4">
                <h1 class="mb-2 bread">Pesan Meja</h1>
                <p class="breadcrumbs">
                    <span class="mr-2">
                        <a href="{{ route('home') }}">Home <i class="ion-ios-arrow-forward"></i></a>
                    </span>
                    <span class="mr-2">
                        <a href="{{ route('reservation') }}">Book a Table <i class="ion-ios-arrow-forward"></i></a>
                    </span>
                    <span>Form Pemesanan <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt ftco-no-pb" id="sbpaparipimunculuntukkebawah">
    <div class="container-fluid px-0">
        <div class="row d-flex no-gutters">
            {{-- FORM PEMESANAN - KIRI --}}
            <div class="col-md-6 order-md-last ftco-animate makereservation p-4 p-md-5 pt-5">
                <div class="py-md-5">
                    <div class="heading-section ftco-animate mb-5">
                        <span class="subheading">Pesan Meja</span>
                        <h2 class="mb-4">Form Pemesanan</h2>
                    </div>

                    {{-- Tampilkan semua error dari session --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            <strong>ERROR:</strong> {{ session('error') }}
                        </div>
                    @endif

                    {{-- Tampilkan success message --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            <strong>SUCCESS:</strong> {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tampilkan error jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>VALIDATION ERRORS:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Tampilkan success message --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesanan">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_pelanggan">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                        class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                        placeholder="Nama Lengkap Anda" value="{{ old('nama_pelanggan') }}" required>
                                    @error('nama_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="email@example.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paparipi_wa_input">No WhatsApp <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="no_wa" id="paparipi_wa_input"
                                        class="form-control @error('no_wa') is-invalid @enderror"
                                        placeholder="No Whatsapp Aktif" value="{{ old('no_wa') }}" required>
                                    @error('no_wa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_booking">Tanggal Booking <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_booking" id="tanggal_booking"
                                        class="form-control @error('tanggal_booking') is-invalid @enderror"
                                        value="{{ old('tanggal_booking', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                                        required>
                                    @error('tanggal_booking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="waktu_booking">Waktu Booking <span class="text-danger">*</span></label>
                                    <input type="time" name="waktu_booking" id="waktu_booking"
                                        class="form-control @error('waktu_booking') is-invalid @enderror"
                                        value="{{ old('waktu_booking', '19:00') }}" required>
                                    @error('waktu_booking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_meja">Meja Dipilih</label>
                                    <input type="text" class="form-control" value="{{ $meja->nama_meja }}" disabled>
                                    {{-- Hidden input untuk id_meja --}}
                                    <input type="hidden" name="id_meja" value="{{ $meja->id_meja }}">
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary py-3 px-5 btn-block">
                                        📋 BUAT PEMESANAN SEKARANG
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- INFO MEJA YANG DIPILIH - KANAN --}}
            <div class="col-md-6 d-flex align-items-stretch">
                <div class="reservation-meja-info w-100 p-4" style="background-color: #f8f9fa;">
                    <div class="text-center mb-4">
                        <h3 class="mb-3">Detail Meja yang Dipilih</h3>
                    </div>

                    {{-- Gambar Meja --}}
                    <div id="melihatgambarfull" class="paparipi-card-img"
                        style="background-image: url('{{ $meja->image_url }}');">
                    </div>

                    {{-- Info Detail Meja --}}
                    <div class="meja-details">
                        <h4 class="mb-3 text-primary">{{ $meja->nama_meja }}</h4>

                        <div class="info-item d-flex align-items-center mb-2">
                            <i class="fa fa-users text-primary mr-3"></i>
                            <span><strong>Kapasitas:</strong> {{ $meja->kapasitas }} Orang</span>
                        </div>

                        <div class="info-item d-flex align-items-center mb-2">
                            <i class="fa fa-wifi text-primary mr-3"></i>
                            <span><strong>WiFi:</strong>
                                @if ($meja->wifi)
                                    <span class="badge badge-success">Tersedia</span>
                                @else
                                    <span class="badge badge-secondary">Tidak Tersedia</span>
                                @endif
                            </span>
                        </div>

                        <div class="info-item d-flex align-items-center mb-3">
                            <i class="fa fa-check-circle text-success mr-3"></i>
                            <span><strong>Status:</strong>
                                <span class="badge badge-success">{{ $meja->status_text }}</span>
                            </span>
                        </div>

                        @if ($meja->deskripsi)
                            <div class="deskripsi-meja">
                                <h6 class="text-primary">Deskripsi:</h6>
                                <p class="text-muted">{{ $meja->deskripsi }}</p>
                            </div>
                        @endif

                        {{-- Info Tambahan --}}
                        <div class="mt-4 p-3 bg-white rounded">
                            <h6 class="text-primary mb-2">Informasi Penting:</h6>
                            <ul class="list-unstyled mb-0 small text-muted">
                                <li><i class="fa fa-info-circle mr-2"></i>Pemesanan akan diverifikasi admin</li>
                                <li><i class="fa fa-clock mr-2"></i>Konfirmasi max 1x24 jam</li>
                                <li><i class="fab fa-whatsapp mr-2"></i>Notifikasi via WhatsApp</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('page.footer.Footer')
