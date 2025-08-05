{{-- resources/views/page/about.blade.php --}}
@include('page.header.Header')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('images/page/bg_3.jpg') }}');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate text-center mb-4">
                <h1 class="mb-2 bread">About</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home <i
                                class="ion-ios-arrow-forward"></i></a></span> <span>About <i
                            class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-wrap-about" id="sbpaparipimunculuntukkebawah">
    <div class="container">
        <div class="row">
            <div class="col-md-7 d-flex">
                <div id="melihatgambarfull"class="img img-1 mr-md-2"
                    style="background-image: url({{ asset('images/page/about.jpg') }});">
                </div>
                <div id="melihatgambarfull"class="img img-2 ml-md-2"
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
                    pengunjung merasa seperti di rumah
                    sendiri.</br> Kami menyajikan berbagai menu masakan lokal yang dimasak langsung dengan bahan segar
                    dari pasar tradisional Banda. Tempat yang pas untuk sarapan, makan siang, atau sekadar minum
                    kopi sambil bercengkerama.</p>
                <p class="time">
                    <span>Senin - Minggu <strong>9:00WIT - 24:00 WIT</strong></span>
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
                <h2 class="mb-4">Layanan KedaiPaparipi</h2>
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
        <div class="row justify-content-center mb-5 pb-2">
            <div class="col-md-12 text-center heading-section ftco-animate">
                <span class="subheading">Chef</span>
                <h2 class="mb-4">Our Master Chef</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 ftco-animate">
                <div class="staff">
                    <div id="melihatgambarfull" class="img"
                        style="background-image: url({{ asset('images/page/chef-4.jpg') }});"></div>
                    <div class="text pt-4">
                        <h3>John Smooth</h3>
                        <span class="position mb-2">Restaurant Owner</span>
                        <div class="faded">
                            <ul class="ftco-social d-flex">
                                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 ftco-animate">
                <div class="staff">
                    <div id="melihatgambarfull" class="img"
                        style="background-image: url({{ asset('images/page/chef-2.jpg') }});"></div>
                    <div class="text pt-4">
                        <h3>Rebeca Welson</h3>
                        <span class="position mb-2">Head Chef</span>
                        <div class="faded">
                            <ul class="ftco-social d-flex">
                                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a>
                                </li>
                                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 ftco-animate">
                <div class="staff">
                    <div id="melihatgambarfull" class="img"
                        style="background-image: url({{ asset('images/page/chef-3.jpg') }});"></div>
                    <div class="text pt-4">
                        <h3>Kharl Branyt</h3>
                        <span class="position mb-2">Chef</span>
                        <div class="faded">
                            <ul class="ftco-social d-flex">
                                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a>
                                </li>
                                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 ftco-animate">
                <div class="staff">
                    <div id="melihatgambarfull" class="img"
                        style="background-image: url({{ asset('images/page/chef-1.jpg') }});"></div>
                    <div class="text pt-4">
                        <h3>Luke Simon</h3>
                        <span class="position mb-2">Chef</span>
                        <div class="faded">
                            <ul class="ftco-social d-flex">
                                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a>
                                </li>
                                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section img" style="background-image: url({{ asset('images/page/bg_3.jpg') }})"
    data-stellar-background-ratio="0.5">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-7 ftco-animate makereservation p-4 px-md-5 pb-md-5">
                <div class="heading-section ftco-animate mb-5 text-center">
                    <span class="subheading">Pesan Meja</span>
                    <h2 class="mb-4">Buat Reservasi</h2>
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

                {{-- FORM PEMESANAN --}}
                <form action="{{ route('pemesanan.store') }}" method="POST" id="formPemesananAbout">
                    @csrf
                    <div class="row">
                        {{-- Nama Lengkap --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_pelanggan_about">Nama Lengkap <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_pelanggan" id="nama_pelanggan_about"
                                    class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                    placeholder="Nama Lengkap anda" value="{{ old('nama_pelanggan') }}" required>
                                @error('nama_pelanggan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email_about">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email_about"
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
                                <label for="paparipi_wa_input_about">No WhatsApp <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="no_wa" id="paparipi_wa_input_about"
                                    class="form-control @error('no_wa') is-invalid @enderror"
                                    placeholder="No WhatsApp Aktif" value="{{ old('no_wa') }}" required>
                                @error('no_wa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- PILIH MEJA - DROPDOWN --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_meja_about">Pilih Meja <span class="text-danger">*</span></label>
                                <div class="select-wrap one-third">
                                    <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                    <select name="id_meja" id="id_meja_about"
                                        class="form-control @error('id_meja') is-invalid @enderror" required>
                                        <option value="">-- Pilih Meja --</option>
                                        @if (isset($daftarMeja) && $daftarMeja->count() > 0)
                                            @foreach ($daftarMeja as $meja)
                                                <option value="{{ $meja->id_meja }}"
                                                    {{ old('id_meja') == $meja->id_meja ? 'selected' : '' }}
                                                    {{ !$meja->is_available ? 'disabled' : '' }}
                                                    data-kapasitas="{{ $meja->kapasitas }}"
                                                    data-wifi="{{ $meja->wifi ? 'Yes' : 'No' }}"
                                                    data-status="{{ $meja->status_text }}">
                                                    {{ $meja->nama_meja }} ({{ $meja->kapasitas }} pax)
                                                    @if (!$meja->is_available)
                                                        - UNAVAILABLE
                                                    @endif
                                                </option>
                                            @endforeach
                                        @else
                                            <option value="" disabled>Tidak ada meja tersedia</option>
                                        @endif
                                    </select>
                                </div>
                                @error('id_meja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Tanggal Booking --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_booking_about">Tanggal Booking <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tanggal_booking" id="tanggal_booking_about"
                                    class="form-control @error('tanggal_booking') is-invalid @enderror"
                                    value="{{ old('tanggal_booking', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                                    required>
                                @error('tanggal_booking')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Waktu Booking --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="waktu_booking_about">Waktu Booking <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="waktu_booking" id="waktu_booking_about"
                                    class="form-control @error('waktu_booking') is-invalid @enderror"
                                    value="{{ old('waktu_booking', '19:00') }}" required>
                                @error('waktu_booking')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- INFO MEJA YANG DIPILIH --}}
                        <div class="col-md-12">
                            <div id="info-meja-dipilih-about" class="alert alert-info d-none">
                                <h6><i class="fa fa-info-circle"></i> Detail Meja:</h6>
                                <div id="detail-meja-content-about">
                                    <!-- Akan diisi via JavaScript -->
                                </div>
                            </div>
                        </div>

                        {{-- SUBMIT BUTTON --}}
                        <div class="col-md-12 mt-3">
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary py-3 px-5">
                                    📋 Buat Pemesanan Sekarang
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
</section>



@include('page.footer.Footer')
