{{-- resources/views/page/footer/Footer.blade.php --}}

<footer class="ftco-footer ftco-bg-dark ftco-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Kedai Paparipi</h2>
                    <p>Tempat makan santai yang nyaman banget buat ngopi, makan siang, atau sekadar nongkrong bareng
                        teman.</p>
                    <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3">
                        <li class="ftco-animate"><a
                                href="https://www.instagram.com/kedaipaparipi?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><span
                                    class="icon-instagram"></span></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Waktu Buka</h2>
                    <ul class="list-unstyled open-hours">
                        <li class="d-flex"><span>Senin</span><span>9:00 - 24:00</span></li>
                        <li class="d-flex"><span>Selasa</span><span>9:00 - 24:00</span></li>
                        <li class="d-flex"><span>Rabu</span><span>9:00 - 24:00</span></li>
                        <li class="d-flex"><span>Kamis</span><span>9:00 - 24:00</span></li>
                        <li class="d-flex"><span>Jumat</span><span>9:00 - 02:00</span></li>
                        <li class="d-flex"><span>Sabtu</span><span>9:00 - 02:00</span></li>
                        <li class="d-flex"><span>Minggu</span><span> 9:00 - 02:00</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Instagram</h2>
                    <div class="thumb d-sm-flex">
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-1.jpg') }});">
                        </a>
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-2.jpg') }});">
                        </a>
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-3.jpg') }});">
                        </a>
                    </div>
                    <div class="thumb d-flex">
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-4.jpg') }});">
                        </a>
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-5.jpg') }});">
                        </a>
                        <a href="#" class="thumb-menu img"
                            style="background-image: url({{ asset('images/page/insta-6.jpg') }});">
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Lokasi</h2>
                    <p>Kedai Papripi, Banda Neira, Maluku, Indonesia.</p>
                    <form action="#" class="subscribe-form">
                        <div class="form-group">
                            <input type="text" class="form-control mb-2 text-center"
                                placeholder="Enter email address">
                            <input type="submit" value="Subscribe" class="form-control submit px-3">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p>
                    Copyright &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script> All rights reserved
                    <i class="icon-heart" aria-hidden="true"></i> by <a href="" target="_blank">Kedai
                        Paparipi</a>
                </p>
            </div>
        </div>
    </div>

    <div class="paparipi-scroll-buttons-container">
        <!-- Tombol Scroll ke Atas -->
        <button id="papapiScrollToTop" class="paparipi-scroll-btn paparipi-scroll-up" title="Kembali ke Atas">
            <i class="fas fa-chevron-up"></i>
        </button>

        <!-- Tombol Scroll ke Bawah -->
        <button id="papapiScrollToBottom" class="paparipi-scroll-btn paparipi-scroll-down" title="Ke Bawah">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
</footer>

<!-- loader -->
<div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
        <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
        <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
            stroke-miterlimit="10" stroke="#F96D00" />
    </svg></div>

<script src="{{ asset('js/page/jquery.min.js') }}"></script>
<script src="{{ asset('js/page/jquery-migrate-3.0.1.min.js') }}"></script>
<script src="{{ asset('js/page/popper.min.js') }}"></script>
<script src="{{ asset('js/page/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/page/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/page/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('js/page/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('js/page/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/page/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/page/aos.js') }}"></script>
<script src="{{ asset('js/page/jquery.animateNumber.min.js') }}"></script>
<script src="{{ asset('js/page/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('js/page/jquery.timepicker.min.js') }}"></script>
<script src="{{ asset('js/page/scrollax.min.js') }}"></script>
<script src="{{ asset('js/page/main.js') }}"></script>
<script src="{{ asset('js/page/menu-rating.js') }}"></script>
<script src="{{ asset('js/page/realtime-rating.js') }}"></script>
<script src="{{ asset('js/page/paparipi-wa-format.js') }}"></script>
<script src="{{ asset('js/page/scroll-buttons.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectMeja = document.getElementById('id_meja');
        const infoMeja = document.getElementById('info-meja-dipilih');
        const detailContent = document.getElementById('detail-meja-content');

        if (selectMeja) {
            selectMeja.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (this.value && selectedOption) {
                    const kapasitas = selectedOption.getAttribute('data-kapasitas');
                    const wifi = selectedOption.getAttribute('data-wifi');
                    const status = selectedOption.getAttribute('data-status');

                    detailContent.innerHTML = `
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Kapasitas:</strong> ${kapasitas} Orang
                            </div>
                            <div class="col-md-4">
                                <strong>WiFi:</strong> ${wifi}
                            </div>
                            <div class="col-md-4">
                                <strong>Status:</strong> <span class="badge badge-success">${status}</span>
                            </div>
                        </div>
                    `;

                    infoMeja.classList.remove('d-none');
                } else {
                    infoMeja.classList.add('d-none');
                }
            });

            if (selectMeja.value) {
                selectMeja.dispatchEvent(new Event('change'));
            }
        }

        // SCRIPT: Melihat gambar full screen dari elemen dengan id="melihatgambarfull"
        const bgImageDivs = document.querySelectorAll('#melihatgambarfull');

        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        overlay.style.display = 'flex';
        overlay.style.justifyContent = 'center';
        overlay.style.alignItems = 'center';
        overlay.style.zIndex = '9999';
        overlay.style.cursor = 'zoom-out';
        overlay.style.padding = '20px';
        overlay.style.boxSizing = 'border-box';
        overlay.style.display = 'none';

        const fullImg = document.createElement('img');
        fullImg.style.maxWidth = '100%';
        fullImg.style.maxHeight = '100%';
        fullImg.style.borderRadius = '10px';
        overlay.appendChild(fullImg);

        document.body.appendChild(overlay);

        // Klik untuk menutup overlay
        overlay.addEventListener('click', function() {
            overlay.style.display = 'none';
            fullImg.src = '';
        });

        // Tambahkan event click ke setiap elemen dengan id="melihatgambarfull"
        bgImageDivs.forEach(div => {
            div.style.cursor = 'zoom-in';
            div.addEventListener('click', function() {
                const bg = window.getComputedStyle(div).backgroundImage;
                const urlMatch = bg.match(/url\(["']?(.*?)["']?\)/);

                if (urlMatch && urlMatch[1]) {
                    fullImg.src = urlMatch[1];
                    overlay.style.display = 'flex';
                }
            });
        });
    });
</script>


@yield('extra-js')
</body>

</html>
