@include('page.header.Header')

<section class="home-slider owl-carousel js-fullheight">
    <div class="slider-item js-fullheight" style="background-image: url({{ asset('images/page/bg_1.jpg') }});">
        <div class="overlay"></div>
        <div class="container">
            <div class="row slider-text js-fullheight justify-content-center align-items-center"
                data-scrollax-parent="true">
                <div class="col-md-12 col-sm-12 text-center ftco-animate">
                    <span class="subheading">Kedai Paparipi</span>
                    <h1 class="mb-4">Kedai Terbaik</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="slider-item js-fullheight" style="background-image: url({{ asset('images/page/bg_2.jpg') }});">
        <div class="overlay"></div>
        <div class="container">
            <div class="row slider-text js-fullheight justify-content-center align-items-center"
                data-scrollax-parent="true">
                <div class="col-md-12 col-sm-12 text-center ftco-animate">
                    <span class="subheading">Kedai Paparipi</span>
                    <h1 class="mb-4">Bergizi &amp; Enak</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="slider-item js-fullheight" style="background-image: url({{ asset('images/page/bg_3.jpg') }});">
        <div class="overlay"></div>
        <div class="container">
            <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
                <div class="col-md-12 col-sm-12 text-center ftco-animate">
                    <span class="subheading">Kedai Paparipi</span>
                    <h1 class="mb-4">Hidangan Khas yang Lezat</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt ftco-no-pb">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="featured">
                    <div class="row">
                        @if (isset($topRatedMenus) && $topRatedMenus->count() > 0)
                            @foreach ($topRatedMenus->take(4) as $menu)
                                <div class="col-md-3">
                                    <div class="featured-menus ftco-animate">
                                        <div id="melihatgambarfull" class="menu-img img"
                                            style="background-image: url({{ $menu->image_url }});">
                                        </div>
                                        <div class="text text-center">
                                            <h3>{{ $menu->nama }}</h3>
                                            @if ($menu->deskripsi)
                                                <p>{{ Str::limit($menu->deskripsi, 50) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-md-12 text-center">
                                <p>Belum ada menu yang tersedia.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-wrap-about" id="sbpaparipimunculuntukkebawah">
    <div class="container">
        <div class="row">
            <div class="col-md-7 d-flex">
                <div id="melihatgambarfull" class="img img-1 mr-md-2"
                    style="background-image: url({{ asset('images/page/about.jpg') }});">
                </div>
                <div id="melihatgambarfull" class="img img-2 ml-md-2"
                    style="background-image: url({{ asset('images/page/about-1.jpg') }});">
                </div>
            </div>
            <div class="col-md-5 wrap-about pt-5 pt-md-5 pb-md-3 ftco-animate">
                <div class="heading-section mb-4 my-5 my-md-0">
                    <span class="subheading">About</span>
                    <h2 class="mb-4">Kedai Paparipi</h2>
                </div>
                <p>Terletak di Banda Neira, Kedai Paparipi hadir sebagai tempat bersantai sambil menikmati hidangan
                    rumahan khas Maluku. Suasana sederhana, makanan lezat, dan keramahan tuan rumah membuat setiap
                    pengunjung merasa seperti di rumah sendiri.</p>
                <p class="time">
                    <span>Sen - Min <strong>9:00WIT - 24:00 WIT</strong></span>
                    <span><a href="#">+62 812345678</a></span>
                </p>
            </div>
        </div>
    </div>
</section>


<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-2">
            <div class="col-md-12 text-center heading-section ftco-animate">
                <span class="subheading">Layanan</span>
                <h2 class="mb-4">Layanan Katering</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 d-flex align-self-stretch ftco-animate text-center">
                <div class="media block-6 services d-block">
                    <div class="icon d-flex justify-content-center align-items-center">
                        <span class="flaticon-cake"></span>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Pesta Ulang Tahun</h3>
                        <p>Rayakan momen ulang tahun bersama keluarga dan teman di Kedai Paparipi. Kami menyediakan
                            tempat nyaman dengan suasana santai dan hidangan spesial yang bisa dipesan sesuai selera.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-self-stretch ftco-animate text-center">
                <div class="media block-6 services d-block">
                    <div class="icon d-flex justify-content-center align-items-center">
                        <span class="flaticon-meeting"></span>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Pertemuan Bisnis</h3>
                        <p>Tempat yang cocok untuk meeting santai sambil menikmati kopi Banda dan menu pilihan. Nikmati
                            suasana tenang Kedai Paparipi yang mendukung diskusi dan pertemuan bisnis Anda.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-self-stretch ftco-animate text-center">
                <div class="media block-6 services d-block">
                    <div class="icon d-flex justify-content-center align-items-center">
                        <span class="flaticon-tray"></span>
                    </div>
                    <div class="media-body p-2 mt-3">
                        <h3 class="heading">Pesta Pernikahan</h3>
                        <p>Abadikan momen spesial Anda dengan suasana hangat di Kedai Paparipi. Cocok untuk acara
                            intimate wedding atau makan bersama keluarga besar dengan hidangan khas Maluku.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="ftco-section">
    <div class="container">
        <div class="row no-gutters justify-content-center mb-5 pb-2">
            <div class="col-md-12 text-center heading-section ftco-animate">
                <span class="subheading">Spesialisasi</span>
                <h2 class="mb-4">Menu Terbaik Kami</h2>
            </div>
        </div>
        <div class="row no-gutters d-flex align-items-stretch">
            @if (isset($topRatedMenus) && $topRatedMenus->count() > 0)
                @foreach ($topRatedMenus as $index => $menu)
                    <div class="col-md-12 col-lg-6 d-flex align-self-stretch">
                        <div class="menus d-sm-flex ftco-animate align-items-stretch">
                            <div id="melihatgambarfull"
                                class="menu-img img {{ $index % 4 >= 2 ? 'order-md-last' : '' }}"
                                style="background-image: url({{ $menu->image_url }});">
                            </div>
                            <div class="text d-flex align-items-center">
                                <div>
                                    <div class="d-flex">
                                        <div class="one-half">
                                            <h3>{{ $menu->nama }}</h3>
                                        </div>
                                        <div class="one-forth">
                                            <span class="price">{{ $menu->harga_format }}</span>
                                        </div>
                                    </div>
                                    @if ($menu->deskripsi)
                                        <p>{{ Str::limit($menu->deskripsi, 80) }}</p>
                                    @endif

                                    {{-- Rating REALTIME Display --}}
                                    <div class="menu-rating-info mt-2">
                                        @if ($menu->total_reviews > 0)
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="stars-display me-2">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= round($menu->average_rating))
                                                            <i class="fas fa-star text-warning"></i>
                                                        @elseif ($i - 0.5 <= $menu->average_rating)
                                                            <i class="fas fa-star-half-alt text-warning"></i>
                                                        @else
                                                            <i class="far fa-star text-muted"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span class="rating-text">
                                                    <strong>{{ number_format($menu->average_rating, 1) }}</strong>
                                                    <small class="text-muted">
                                                        ({{ $menu->total_reviews }}
                                                        {{ $menu->total_reviews == 1 ? 'ulasan' : 'ulasan' }})
                                                    </small>
                                                </span>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="stars-display me-2">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="far fa-star text-muted"></i>
                                                    @endfor
                                                </div>
                                                <span class="rating-text">
                                                    <small class="text-muted">Belum ada ulasan</small>
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <p><span class="badge badge-info">{{ ucfirst($menu->kategori) }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-md-12 text-center">
                    <p>Belum ada menu yang tersedia.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="ftco-section img" style="background-image: url({{ asset('images/page/bg_3.jpg') }})"
    data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-7 ftco-animate makereservation p-4 px-md-5 pb-md-5">
                <div class="heading-section ftco-animate mb-5 text-center">
                    <span class="subheading">Pesan meja</span>
                    <h2 class="mb-4">Buat Reservasi</h2>
                </div>

                <div class="pl-4 pl-md-0">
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

                    {{-- FORM PEMESANAN --}}
                    <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesananIndex">
                        @csrf
                        <div class="row">
                            {{-- Nama Lengkap --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_pelanggan">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                        class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                        placeholder="Nama Lengkap Anda" value="{{ old('nama_pelanggan') }}" required>
                                    @error('nama_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Email --}}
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

                            {{-- No WhatsApp --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paparipi_wa_input_index">No WhatsApp <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="no_wa" id="paparipi_wa_input"
                                        class="form-control @error('no_wa') is-invalid @enderror"
                                        placeholder="No Whatsapp Aktif" value="{{ old('no_wa') }}" required>
                                    @error('no_wa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Tanggal Booking --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_booking">Tanggal Booking <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_booking" id="tanggal_booking"
                                        class="form-control @error('tanggal_booking') is-invalid @enderror"
                                        value="{{ old('tanggal_booking', date('Y-m-d')) }}"
                                        min="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_booking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Waktu Booking --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="waktu_booking">Waktu Booking <span
                                            class="text-danger">*</span></label>
                                    <input type="time" name="waktu_booking" id="waktu_booking"
                                        class="form-control @error('waktu_booking') is-invalid @enderror"
                                        value="{{ old('waktu_booking', '19:00') }}" required>
                                    @error('waktu_booking')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- PILIH MEJA - DROPDOWN --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_meja">Pilih Meja <span class="text-danger">*</span></label>
                                    <select name="id_meja" id="id_meja"
                                        class="form-control @error('id_meja') is-invalid @enderror" required>
                                        <option value="">-- Pilih Meja --</option>
                                        @if (isset($daftarMeja) && $daftarMeja->count() > 0)
                                            @foreach ($daftarMeja as $meja)
                                                <option value="{{ $meja->id_meja }}"
                                                    {{ old('id_meja') == $meja->id_meja ? 'selected' : '' }}
                                                    {{ !$meja->is_available ? 'disabled' : '' }}
                                                    data-kapasitas="{{ $meja->kapasitas }}"
                                                    data-wifi="{{ $meja->wifi ? 'Ya' : 'Tidak' }}"
                                                    data-status="{{ $meja->status_text }}">
                                                    {{ $meja->nama_meja }} ({{ $meja->kapasitas }} orang)
                                                    - {{ $meja->status_text }}
                                                    @if (!$meja->is_available)
                                                        [TIDAK TERSEDIA]
                                                    @endif
                                                </option>
                                            @endforeach
                                        @else
                                            <option value="" disabled>Tidak ada meja tersedia</option>
                                        @endif
                                    </select>
                                    @error('id_meja')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- INFO MEJA YANG DIPILIH --}}
                            <div class="col-md-12">
                                <div id="info-meja-dipilih" class="alert alert-info d-none">
                                    <h6><i class="fa fa-info-circle"></i> Detail Meja:</h6>
                                    <div id="detail-meja-content">
                                        <!-- Akan diisi via JavaScript -->
                                    </div>
                                </div>
                            </div>

                            {{-- SUBMIT BUTTON --}}
                            <div class="col-md-12 mt-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary py-3 px-5 btn-block">
                                        📋 BUAT PEMESANAN SEKARANG
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- INFO TAMBAHAN --}}
                    <div class="mt-4 p-3 bg-dark rounded text-white opacity-75">
                        <h6 class="text-warning mb-2">Informasi Penting:</h6>
                        <ul class="list-unstyled mb-0 small">
                            <li><i class="fa fa-info-circle mr-2 text-warning"></i>Pemesanan akan diverifikasi admin
                            </li>
                            <li><i class="fa fa-clock mr-2 text-warning"></i>Konfirmasi max 1x24 jam</li>
                            <li><i class="fab fa-whatsapp mr-2 text-warning"></i>Notifikasi via WhatsApp</li>
                            <li><i class="fa fa-calendar mr-2 text-warning"></i>Jam buka: 09:00 - 24:00 WIT</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('page.footer.Footer')
