@include('page.header.Header')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('images/page/bg_3.jpg') }}');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate text-center mb-4">
                <h1 class="mb-2 bread">Menu</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home <i
                                class="ion-ios-arrow-forward"></i></a></span> <span>Menu <i
                            class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="ftco-search">
            <div class="row">
                <div class="col-md-12 nav-link-wrap">
                    <div class="nav nav-pills d-flex text-center" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <a class="nav-link ftco-animate active" id="v-pills-semua-tab" data-toggle="pill"
                            href="#v-pills-semua" role="tab" aria-controls="v-pills-semua"
                            aria-selected="true">Semua</a>

                        <a class="nav-link ftco-animate" id="v-pills-sarapan-tab" data-toggle="pill"
                            href="#v-pills-sarapan" role="tab" aria-controls="v-pills-sarapan"
                            aria-selected="false">Sarapan</a>

                        <a class="nav-link ftco-animate" id="v-pills-makanan-tab" data-toggle="pill"
                            href="#v-pills-makanan" role="tab" aria-controls="v-pills-makanan"
                            aria-selected="false">Makanan</a>

                        <a class="nav-link ftco-animate" id="v-pills-minuman-tab" data-toggle="pill"
                            href="#v-pills-minuman" role="tab" aria-controls="v-pills-minuman"
                            aria-selected="false">Minuman</a>

                    </div>
                </div>
                <div class="col-md-12 tab-wrap">

                    <div class="tab-content" id="v-pills-tabContent">

                        {{-- TAB SEMUA MENU --}}
                        <div class="tab-pane fade show active" id="v-pills-semua" role="tabpanel"
                            aria-labelledby="v-pills-semua-tab">
                            <div class="row no-gutters d-flex align-items-stretch" id="semua-menu-container">
                                @forelse($semuaMenu as $index => $menu)
                                    <div class="col-md-12 col-lg-6 d-flex align-self-stretch menu-item {{ $index >= 10 ? 'd-none' : '' }}"
                                        data-kategori="semua" data-index="{{ $index }}">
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
                                                        <p>{{ $menu->deskripsi }}</p>
                                                    @endif

                                                    {{-- Rating dan Review Info --}}
                                                    <div class="menu-rating-info mt-2">
                                                        @if ($menu->total_reviews > 0)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <div class="stars-display me-2">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= round($menu->average_rating))
                                                                            <i class="fas fa-star text-warning"></i>
                                                                        @else
                                                                            <i class="far fa-star text-muted"></i>
                                                                        @endif
                                                                    @endfor
                                                                </div>
                                                                <span class="rating-text">
                                                                    <strong>{{ number_format($menu->average_rating, 1) }}</strong>
                                                                    <small
                                                                        class="text-muted">({{ $menu->total_reviews }}
                                                                        ulasan)</small>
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

                                                    <p><span
                                                            class="badge badge-info">{{ ucfirst($menu->kategori) }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center">
                                        <p class="text-muted">Belum ada menu tersedia.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- TAB SARAPAN --}}
                        <div class="tab-pane fade" id="v-pills-sarapan" role="tabpanel"
                            aria-labelledby="v-pills-sarapan-tab">
                            <div class="row no-gutters d-flex align-items-stretch" id="sarapan-menu-container">
                                @forelse($sarapanMenu as $index => $menu)
                                    <div class="col-md-12 col-lg-6 d-flex align-self-stretch menu-item {{ $index >= 10 ? 'd-none' : '' }}"
                                        data-kategori="sarapan" data-index="{{ $index }}">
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
                                                        <p>{{ $menu->deskripsi }}</p>
                                                    @endif

                                                    {{-- Rating dan Review Info --}}
                                                    <div class="menu-rating-info mt-2">
                                                        @if ($menu->total_reviews > 0)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <div class="stars-display me-2">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= round($menu->average_rating))
                                                                            <i class="fas fa-star text-warning"></i>
                                                                        @else
                                                                            <i class="far fa-star text-muted"></i>
                                                                        @endif
                                                                    @endfor
                                                                </div>
                                                                <span class="rating-text">
                                                                    <strong>{{ number_format($menu->average_rating, 1) }}</strong>
                                                                    <small
                                                                        class="text-muted">({{ $menu->total_reviews }}
                                                                        ulasan)</small>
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

                                                    <p><span
                                                            class="badge badge-info">{{ ucfirst($menu->kategori) }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center">
                                        <p class="text-muted">Belum ada menu sarapan tersedia.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- TAB MAKANAN --}}
                        <div class="tab-pane fade" id="v-pills-makanan" role="tabpanel"
                            aria-labelledby="v-pills-makanan-tab">
                            <div class="row no-gutters d-flex align-items-stretch" id="makanan-menu-container">
                                @forelse($makananMenu as $index => $menu)
                                    <div class="col-md-12 col-lg-6 d-flex align-self-stretch menu-item {{ $index >= 10 ? 'd-none' : '' }}"
                                        data-kategori="makanan" data-index="{{ $index }}">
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
                                                        <p>{{ $menu->deskripsi }}</p>
                                                    @endif

                                                    {{-- Rating dan Review Info --}}
                                                    <div class="menu-rating-info mt-2">
                                                        @if ($menu->total_reviews > 0)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <div class="stars-display me-2">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= round($menu->average_rating))
                                                                            <i class="fas fa-star text-warning"></i>
                                                                        @else
                                                                            <i class="far fa-star text-muted"></i>
                                                                        @endif
                                                                    @endfor
                                                                </div>
                                                                <span class="rating-text">
                                                                    <strong>{{ number_format($menu->average_rating, 1) }}</strong>
                                                                    <small
                                                                        class="text-muted">({{ $menu->total_reviews }}
                                                                        ulasan)</small>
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

                                                    <p><span
                                                            class="badge badge-info">{{ ucfirst($menu->kategori) }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center">
                                        <p class="text-muted">Belum ada menu makanan tersedia.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- TAB MINUMAN --}}
                        <div class="tab-pane fade" id="v-pills-minuman" role="tabpanel"
                            aria-labelledby="v-pills-minuman-tab">
                            <div class="row no-gutters d-flex align-items-stretch" id="minuman-menu-container">
                                @forelse($minumanMenu as $index => $menu)
                                    <div class="col-md-12 col-lg-6 d-flex align-self-stretch menu-item {{ $index >= 10 ? 'd-none' : '' }}"
                                        data-kategori="minuman" data-index="{{ $index }}">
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
                                                        <p>{{ $menu->deskripsi }}</p>
                                                    @endif

                                                    {{-- Rating dan Review Info --}}
                                                    <div class="menu-rating-info mt-2">
                                                        @if ($menu->total_reviews > 0)
                                                            <div class="d-flex align-items-center mb-2">
                                                                <div class="stars-display me-2">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= round($menu->average_rating))
                                                                            <i class="fas fa-star text-warning"></i>
                                                                        @else
                                                                            <i class="far fa-star text-muted"></i>
                                                                        @endif
                                                                    @endfor
                                                                </div>
                                                                <span class="rating-text">
                                                                    <strong>{{ number_format($menu->average_rating, 1) }}</strong>
                                                                    <small
                                                                        class="text-muted">({{ $menu->total_reviews }}
                                                                        ulasan)</small>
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

                                                    <p><span
                                                            class="badge badge-info">{{ ucfirst($menu->kategori) }}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center">
                                        <p class="text-muted">Belum ada menu minuman tersedia.</p>
                                    </div>
                                @endforelse
                            </div>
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
                    <span class="subheading">Rating</span>
                    <h2 class="mb-4">Masukkan Menu</h2>
                </div>

                <form id="ratingForm" action="{{ route('rating.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control"
                                    placeholder="Nama anda" value="{{ old('nama') }}">
                                <div class="error-message">Nama harus diisi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="Email anda" value="{{ old('email') }}">
                                <div class="error-message">Email harus diisi dengan format yang benar</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Menu</label>
                                <div class="custom-multiple-select" id="menuSelect">
                                    <div class="select-container" onclick="toggleDropdown()">
                                        <div class="selected-items" id="selectedItems">
                                            <div class="empty-state">Pilih menu...</div>
                                        </div>
                                        <div class="dropdown-arrow"></div>
                                    </div>
                                    <div class="dropdown-menu" id="dropdownMenu">
                                        <div class="search-container">
                                            <input type="text" class="search-input" placeholder="Cari menu..."
                                                id="searchInput" onkeyup="filterOptions()"
                                                onclick="event.stopPropagation()">
                                            <div class="search-icon">🔍</div>
                                        </div>

                                        @foreach ($menuByKategori as $kategori => $menus)
                                            @if ($menus->count() > 0)
                                                <div class="option-group">
                                                    <div class="group-header">{{ ucfirst($kategori) }}</div>
                                                    @foreach ($menus as $menu)
                                                        <div class="option-item" onclick="toggleOption(this)"
                                                            data-value="{{ $menu->id }}"
                                                            data-name="{{ $menu->nama }}"
                                                            data-price="{{ $menu->harga }}"
                                                            data-image="{{ $menu->image_url }}">
                                                            <div class="option-checkbox"></div>
                                                            <div class="option-content">
                                                                <img src="{{ $menu->image_url }}"
                                                                    alt="{{ $menu->nama }}" class="option-image">
                                                                <div class="option-details">
                                                                    <div class="option-name">{{ $menu->nama }}
                                                                    </div>
                                                                    <div class="option-price">
                                                                        {{ $menu->harga_format }}</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <input type="hidden" name="selected_menus" id="selectedMenus">
                                <div class="error-message">Pilih minimal satu menu</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="rating">Rating</label>
                                <div class="star-rating" id="starRating">
                                    <input type="radio" id="star5" name="rating" value="5">
                                    <label for="star5" title="5 bintang">★</label>
                                    <input type="radio" id="star4" name="rating" value="4">
                                    <label for="star4" title="4 bintang">★</label>
                                    <input type="radio" id="star3" name="rating" value="3">
                                    <label for="star3" title="3 bintang">★</label>
                                    <input type="radio" id="star2" name="rating" value="2">
                                    <label for="star2" title="2 bintang">★</label>
                                    <input type="radio" id="star1" name="rating" value="1">
                                    <label for="star1" title="1 bintang">★</label>
                                    <span class="rating-text" id="ratingText">Pilih rating</span>
                                </div>
                                <div class="error-message">Rating harus dipilih</div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="komentar">Komentar</label>
                                <textarea name="komentar" id="komentar" class="form-control" rows="4" placeholder="Tulis komentar anda...">{{ old('komentar') }}</textarea>
                                <div class="error-message">Komentar harus diisi</div>
                            </div>
                        </div>

                        <div class="col-md-12 mt-3">
                            <div class="form-group text-center">
                                <button type="submit" id="submitBtn"
                                    class="btn btn-primary py-3 px-5">Kirim</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- SECTION KOMENTAR MENU - GANTI BAGIAN YANG ADA --}}
            <div class="col-md-5 ftco-animate makereservation p-4 px-md-5 pb-md-5">
                <div class="heading-section ftco-animate mb-5 text-center">
                    <span class="subheading">Reviews</span>
                    <h2 class="mb-4">Komentar Menu</h2>
                </div>

                {{-- DROPDOWN PILIH MENU --}}
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="selectMenuKomentar">Pilih Menu</label>
                            <div class="select-wrap one-third">
                                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                <select name="menu_id" id="selectMenuKomentar" class="form-control">
                                    <option value="">-- Pilih Menu untuk Lihat Komentar --</option>
                                    @foreach ($menuByKategori as $kategori => $menus)
                                        @if ($menus->count() > 0)
                                            <optgroup label="{{ ucfirst($kategori) }}">
                                                @foreach ($menus as $menu)
                                                    <option value="{{ $menu->id }}"
                                                        data-nama="{{ $menu->nama }}"
                                                        data-harga="{{ $menu->harga_format }}"
                                                        data-image="{{ $menu->image_url }}">
                                                        {{ $menu->nama }} ({{ $menu->harga_format }})
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LOADING INDICATOR --}}
                <div id="loadingComments" class="text-center d-none">
                    <i class="fa fa-spinner fa-spin"></i> Memuat komentar...
                </div>

                {{-- CONTAINER UNTUK MENAMPILKAN KOMENTAR --}}
                <div id="komentarContainer" class="d-none">
                    {{-- INFO MENU YANG DIPILIH --}}
                    <div id="menuInfo" class="card mb-4" style="border: none;">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-3">
                                    <img id="menuImage" src="" alt="" class="img-fluid rounded"
                                        style="width: 60px; height: 60px; object-fit: cover;">
                                </div>
                                <div class="col-9">
                                    <h6 id="menuNama" class="mb-1"></h6>
                                    <p id="menuHarga" class="mb-1" style="font-size: 14px;"></p>
                                    <div id="menuRatingSummary" class="d-flex align-items-center">
                                        <div id="menuStars" class="mr-2"></div>
                                        <span id="menuRatingText" style="font-size: 14px;"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DAFTAR KOMENTAR --}}
                    <div id="komentarList" class="comments-container">
                        <!-- Komentar akan dimuat via AJAX -->
                    </div>

                    {{-- EMPTY STATE --}}
                    <div id="emptyComments" class="text-center d-none" style="color: rgba(255,255,255,0.7);">
                        <i class="fa fa-comment-slash fa-3x mb-3"></i>
                        <p>Belum ada komentar untuk menu ini.</p>
                        <small>Jadilah yang pertama memberikan ulasan!</small>
                    </div>
                </div>

                {{-- DEFAULT STATE --}}
                <div id="defaultState" class="text-center" style="color: rgba(255,255,255,0.7);">
                    <i class="fa fa-comments fa-3x mb-3"></i>
                    <p>Pilih menu di atas untuk melihat komentar dan rating.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .ftco-section.img {
        background-image: url('{{ asset('images/page/bg_3.jpg') }}') !important;
        background-attachment: fixed !important;
        background-size: cover !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        position: relative !important;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ==============================
        // 🔧 MENU TAB & FORM VISIBILITY
        // ==============================
        console.log('🔧 Menu tab fix initialized...');

        setTimeout(function() {
            $('.ftco-section.img').show().css({
                'display': 'block !important',
                'visibility': 'visible !important'
            });
            console.log('✅ Form sections forced to show');
        }, 100);

        $('#v-pills-tab a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
            const targetTab = e.target.getAttribute('href');
            console.log('🔄 Tab changed to:', targetTab);

            setTimeout(function() {
                $('.ftco-section.img').show().css({
                    'display': 'block !important',
                    'visibility': 'visible !important'
                });
                $('.makereservation').show().css({
                    'display': 'block !important',
                    'visibility': 'visible !important'
                });
                console.log('✅ Form visibility restored after tab change');
            }, 50);
        });

        setInterval(function() {
            const $formSection = $('.ftco-section.img');
            if ($formSection.length && !$formSection.is(':visible')) {
                console.log('⚠️ Form hidden detected, restoring...');
                $formSection.show().css({
                    'display': 'block !important',
                    'visibility': 'visible !important'
                });
            }
        }, 2000);

        // ==============================
        // 💬 KOMENTAR MENU AJAX
        // ==============================
        const selectMenu = document.getElementById('selectMenuKomentar');
        const loadingComments = document.getElementById('loadingComments');
        const komentarContainer = document.getElementById('komentarContainer');
        const defaultState = document.getElementById('defaultState');
        const komentarList = document.getElementById('komentarList');
        const emptyComments = document.getElementById('emptyComments');

        const menuImage = document.getElementById('menuImage');
        const menuNama = document.getElementById('menuNama');
        const menuHarga = document.getElementById('menuHarga');
        const menuStars = document.getElementById('menuStars');
        const menuRatingText = document.getElementById('menuRatingText');

        if (selectMenu) {
            selectMenu.addEventListener('change', function() {
                const menuId = this.value;

                if (!menuId) {
                    komentarContainer.classList.add('d-none');
                    defaultState.classList.remove('d-none');
                    return;
                }

                defaultState.classList.add('d-none');
                komentarContainer.classList.add('d-none');
                loadingComments.classList.remove('d-none');

                loadMenuComments(menuId);
            });
        }

        function loadMenuComments(menuId) {
            fetch(`{{ route('rating.menu-comments') }}?menu_id=${menuId}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loadingComments.classList.add('d-none');

                    if (data.success) {
                        menuImage.src = data.data.menu.image_url;
                        menuImage.alt = data.data.menu.nama;
                        menuNama.textContent = data.data.menu.nama;
                        menuHarga.textContent = data.data.menu.harga_format;

                        menuStars.innerHTML = data.data.summary.rating_stars;
                        menuRatingText.textContent =
                            data.data.summary.total_reviews > 0 ?
                            `${data.data.summary.average_rating}/5 (${data.data.summary.total_reviews} ulasan)` :
                            'Belum ada ulasan';

                        if (data.data.ratings && data.data.ratings.length > 0) {
                            renderComments(data.data.ratings);
                            komentarList.classList.remove('d-none');
                            emptyComments.classList.add('d-none');
                        } else {
                            komentarList.classList.add('d-none');
                            emptyComments.classList.remove('d-none');
                        }

                        komentarContainer.classList.remove('d-none');
                    } else {
                        console.error('Error loading comments:', data.message);
                        defaultState.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loadingComments.classList.add('d-none');
                    defaultState.classList.remove('d-none');
                });
        }

        function renderComments(ratings) {
            let html = '';
            ratings.forEach(rating => {
                html += `
                    <div class="comment-item">
                        <div class="comment-header">
                            <div class="d-flex align-items-center">
                                <span class="comment-user">${escapeHtml(rating.username)}</span>
                                <span class="rating-badge ml-2">${rating.nilai}/5</span>
                            </div>
                            <div class="comment-date">
                                ${rating.created_at} • ${rating.created_at_time}
                            </div>
                        </div>
                        <div class="comment-rating">
                            ${rating.rating_stars}
                        </div>
                        <div class="comment-text">
                            ${escapeHtml(rating.komentar)}
                        </div>
                    </div>
                `;
            });
            komentarList.innerHTML = html;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    });
</script>

@include('page.footer.Footer')
