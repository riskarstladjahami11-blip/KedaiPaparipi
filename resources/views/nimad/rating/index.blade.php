@include('nimad.layouts.Header.Header', ['slot' => ''])

<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Manajemen Rating & Review</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nimad.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Rating</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addRatingModal">
                <i class="dw dw-add"></i> Tambah Rating
            </button>
        </div>
    </div>
</div>

<div class="card-box mb-30">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Rating & Review</h4>
        <p class="mb-0">Kelola semua rating dan review dari pelanggan</p>
    </div>
    <div class="pb-20">
        <table class="data-table table stripe hover nowrap">
            <thead>
                <tr>
                    <th class="table-plus datatable-nosort">ID</th>
                    <th>Menu</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th class="datatable-nosort">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rating as $item)
                    <tr>
                        <td class="table-plus">
                            <strong>#{{ $item->id }}</strong>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if ($item->menu_image)
                                    <img src="{{ asset('images/menu/' . $item->menu_image) }}"
                                        alt="{{ $item->nama_menu }}" class="img-thumbnail mr-2"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('images/page/noimage.jpg') }}" alt="No Image"
                                        class="img-thumbnail mr-2"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                @endif
                                <div>
                                    <h6 class="font-14 mb-0">{{ $item->nama_menu ?? 'Menu Tidak Ditemukan' }}</h6>
                                    <small class="text-muted">ID: {{ $item->menu_id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <h5 class="font-16">{{ $item->username }}</h5>
                        </td>
                        <td>{{ $item->email }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rating-stars mr-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $item->nilai)
                                            <i class="fa fa-star text-warning"></i>
                                        @else
                                            <i class="fa fa-star-o text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <strong class="text-warning">{{ $item->nilai }}/5</strong>
                            </div>
                        </td>
                        <td>
                            @if ($item->komentar)
                                <span class="text-truncate" style="max-width: 200px; display: block;"
                                    title="{{ $item->komentar }}">
                                    "{{ Str::limit($item->komentar, 80) }}"
                                </span>
                            @else
                                <span class="text-muted">Tidak ada komentar</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}
                            </small>
                        </td>
                        <td>
                            <div class="dropdown">
                                <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
                                    href="#" role="button" data-toggle="dropdown">
                                    <i class="dw dw-more"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                    <!-- View Detail -->
                                    <a class="dropdown-item view-rating" href="#" data-id="{{ $item->id }}"
                                        data-menu="{{ $item->nama_menu }}" data-username="{{ $item->username }}"
                                        data-email="{{ $item->email }}" data-nilai="{{ $item->nilai }}"
                                        data-komentar="{{ $item->komentar }}" data-created="{{ $item->created_at }}">
                                        <i class="dw dw-eye"></i> Lihat Detail
                                    </a>

                                    <!-- Edit -->
                                    <a class="dropdown-item edit-rating" href="#" data-id="{{ $item->id }}"
                                        data-menu-id="{{ $item->menu_id }}" data-username="{{ $item->username }}"
                                        data-email="{{ $item->email }}" data-nilai="{{ $item->nilai }}"
                                        data-komentar="{{ $item->komentar }}">
                                        <i class="dw dw-edit2"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('nimad.rating.destroy', $item->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger btn-delete"
                                            data-message="Yakin hapus rating dari {{ $item->username }}?\n\nData ini tidak dapat dikembalikan.">
                                            <i class="dw dw-delete-3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            <div class="py-5">
                                <i class="dw dw-analytics-21 fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada rating</h5>
                                <p class="text-muted">Rating dan review dari pelanggan akan muncul di sini</p>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#addRatingModal">
                                    <i class="dw dw-add"></i> Tambah Rating Pertama
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Rating -->
<div class="modal fade" id="addRatingModal" tabindex="-1" role="dialog" aria-labelledby="addRatingModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRatingModalLabel">
                    <i class="dw dw-add text-primary"></i> Tambah Rating Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addRatingForm" action="{{ route('nimad.rating.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_menu_id"><strong>Menu *</strong></label>
                                <select class="form-control" id="add_menu_id" name="menu_id" required>
                                    <option value="">Pilih Menu</option>
                                    @foreach ($menuList as $menu)
                                        <option value="{{ $menu->id }}">{{ $menu->nama }} -
                                            {{ $menu->kategori }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_username"><strong>Username *</strong></label>
                                <input type="text" class="form-control" id="add_username" name="username"
                                    placeholder="Nama pelanggan" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_email"><strong>Email *</strong></label>
                                <input type="email" class="form-control" id="add_email" name="email"
                                    placeholder="email@example.com" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_nilai"><strong>Rating *</strong></label>
                                <div class="star-rating mb-2">
                                    <input type="radio" id="add_star5" name="nilai" value="5">
                                    <label for="add_star5" title="5 stars"><i class="fa fa-star"></i></label>
                                    <input type="radio" id="add_star4" name="nilai" value="4">
                                    <label for="add_star4" title="4 stars"><i class="fa fa-star"></i></label>
                                    <input type="radio" id="add_star3" name="nilai" value="3">
                                    <label for="add_star3" title="3 stars"><i class="fa fa-star"></i></label>
                                    <input type="radio" id="add_star2" name="nilai" value="2">
                                    <label for="add_star2" title="2 stars"><i class="fa fa-star"></i></label>
                                    <input type="radio" id="add_star1" name="nilai" value="1">
                                    <label for="add_star1" title="1 star"><i class="fa fa-star"></i></label>
                                </div>
                                <select class="form-control" id="add_nilai_select" name="nilai" required>
                                    <option value="">Pilih Rating</option>
                                    <option value="1">⭐ 1 - Sangat Buruk</option>
                                    <option value="2">⭐⭐ 2 - Buruk</option>
                                    <option value="3">⭐⭐⭐ 3 - Cukup</option>
                                    <option value="4">⭐⭐⭐⭐ 4 - Baik</option>
                                    <option value="5">⭐⭐⭐⭐⭐ 5 - Sangat Baik</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="add_komentar"><strong>Komentar</strong></label>
                                <textarea class="form-control" id="add_komentar" name="komentar" rows="4"
                                    placeholder="Tulis review tentang menu..."></textarea>
                                <small class="form-text text-muted">Komentar bersifat opsional</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="dw dw-ban"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="dw dw-check"></i> Simpan Rating
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Rating -->
<div class="modal fade" id="editRatingModal" tabindex="-1" role="dialog" aria-labelledby="editRatingModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRatingModalLabel">
                    <i class="dw dw-edit2 text-warning"></i> Edit Rating
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editRatingForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_menu_id"><strong>Menu *</strong></label>
                                <select class="form-control" id="edit_menu_id" name="menu_id" required>
                                    <option value="">Pilih Menu</option>
                                    @foreach ($menuList as $menu)
                                        <option value="{{ $menu->id }}">{{ $menu->nama }} -
                                            {{ $menu->kategori }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_username"><strong>Username *</strong></label>
                                <input type="text" class="form-control" id="edit_username" name="username"
                                    required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_email"><strong>Email *</strong></label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_nilai"><strong>Rating *</strong></label>
                                <select class="form-control" id="edit_nilai_select" name="nilai" required>
                                    <option value="">Pilih Rating</option>
                                    <option value="1">⭐ 1 - Sangat Buruk</option>
                                    <option value="2">⭐⭐ 2 - Buruk</option>
                                    <option value="3">⭐⭐⭐ 3 - Cukup</option>
                                    <option value="4">⭐⭐⭐⭐ 4 - Baik</option>
                                    <option value="5">⭐⭐⭐⭐⭐ 5 - Sangat Baik</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="edit_komentar"><strong>Komentar</strong></label>
                                <textarea class="form-control" id="edit_komentar" name="komentar" rows="4"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="dw dw-ban"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="dw dw-check"></i> Update Rating
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail Rating -->
<div class="modal fade" id="viewRatingModal" tabindex="-1" role="dialog" aria-labelledby="viewRatingModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewRatingModalLabel">
                    <i class="dw dw-eye text-info"></i> Detail Rating
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Menu:</strong></label>
                            <p id="view_menu" class="form-control-static"></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Username:</strong></label>
                            <p id="view_username" class="form-control-static"></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Email:</strong></label>
                            <p id="view_email" class="form-control-static"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Rating:</strong></label>
                            <div id="view_rating" class="form-control-static"></div>
                        </div>
                        <div class="form-group">
                            <label><strong>Tanggal:</strong></label>
                            <p id="view_created" class="form-control-static"></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Komentar:</strong></label>
                            <div id="view_komentar" class="form-control-static bg-light p-3 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="dw dw-ban"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .rating-stars .fa-star {
            font-size: 16px;
        }

        .star-rating {
            direction: rtl;
            display: inline-block;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            color: #ddd;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating label:hover,
        .star-rating label:hover~label,
        .star-rating input[type="radio"]:checked~label {
            color: #ffc107;
        }

        .modal-lg {
            max-width: 900px;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .invalid-feedback {
            display: block;
        }

        .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .modal-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
        }

        .modal-header .close {
            color: white;
            opacity: 0.8;
        }

        .modal-header .close:hover {
            opacity: 1;
        }

        .modal-title i {
            margin-right: 8px;
        }

        .btn {
            border-radius: 6px;
            padding: 8px 16px;
        }

        .btn i {
            margin-right: 6px;
        }

        .card-box {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .data-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .form-control-static {
            padding-top: 7px;
            padding-bottom: 7px;
            margin-bottom: 0;
            min-height: 34px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable khusus untuk halaman rating
            $('.data-table').DataTable({
                responsive: true,
                columnDefs: [{
                    "targets": "datatable-nosort",
                    "orderable": false,
                }],
                "order": [
                    [6, "desc"] // Sort by created_at descending - Terbaru di atas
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

            // ========== MODAL RATING FUNCTIONS ==========

            // Handle view rating detail
            $(document).on('click', '.view-rating', function(e) {
                e.preventDefault();
                var menu = $(this).data('menu');
                var username = $(this).data('username');
                var email = $(this).data('email');
                var nilai = $(this).data('nilai');
                var komentar = $(this).data('komentar');
                var created = $(this).data('created');

                // Fill modal data
                $('#view_menu').text(menu || 'Menu tidak ditemukan');
                $('#view_username').text(username);
                $('#view_email').text(email);
                $('#view_komentar').html(komentar ? '"' + komentar + '"' :
                    '<em class="text-muted">Tidak ada komentar</em>');

                // Create rating stars
                var stars = '';
                for (var i = 1; i <= 5; i++) {
                    if (i <= nilai) {
                        stars += '<i class="fa fa-star text-warning"></i> ';
                    } else {
                        stars += '<i class="fa fa-star-o text-muted"></i> ';
                    }
                }
                stars += '<strong class="ml-2">' + nilai + '/5</strong>';
                $('#view_rating').html(stars);

                // Format date
                if (created) {
                    var date = new Date(created);
                    $('#view_created').text(date.toLocaleDateString('id-ID') + ' ' + date
                        .toLocaleTimeString('id-ID'));
                }

                // Show modal
                $('#viewRatingModal').modal('show');
            });

            // Handle edit rating
            $(document).on('click', '.edit-rating', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var menuId = $(this).data('menu-id');
                var username = $(this).data('username');
                var email = $(this).data('email');
                var nilai = $(this).data('nilai');
                var komentar = $(this).data('komentar');

                // Set form action
                $('#editRatingForm').attr('action', '/nimad/rating/' + id);

                // Fill form data
                $('#edit_menu_id').val(menuId);
                $('#edit_username').val(username);
                $('#edit_email').val(email);
                $('#edit_nilai_select').val(nilai);
                $('#edit_komentar').val(komentar);

                // Show modal
                $('#editRatingModal').modal('show');
            });

            // Reset form ketika modal ditutup
            $('#addRatingModal').on('hidden.bs.modal', function() {
                $('#addRatingForm')[0].reset();
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            $('#editRatingModal').on('hidden.bs.modal', function() {
                $('#editRatingForm')[0].reset();
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            // Validasi form tambah
            $('#addRatingForm').submit(function(e) {
                var isValid = validateRatingForm('add');
                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Validasi form edit
            $('#editRatingForm').submit(function(e) {
                var isValid = validateRatingForm('edit');
                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Sync star rating dengan select
            $('input[name="nilai"]').change(function() {
                $('#add_nilai_select').val($(this).val());
            });

            $('#add_nilai_select').change(function() {
                $('input[name="nilai"][value="' + $(this).val() + '"]').prop('checked', true);
            });
        });

        // ========== UTILITY FUNCTIONS ==========

        // Function untuk validasi form
        function validateRatingForm(type) {
            var isValid = true;
            var prefix = type === 'add' ? 'add_' : 'edit_';

            // Reset validation
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            // Validasi menu
            var menuId = $('#' + prefix + 'menu_id').val();
            if (menuId === '') {
                $('#' + prefix + 'menu_id').addClass('is-invalid');
                $('#' + prefix + 'menu_id').siblings('.invalid-feedback').text('Menu harus dipilih');
                isValid = false;
            }

            // Validasi username
            var username = $('#' + prefix + 'username').val().trim();
            if (username === '') {
                $('#' + prefix + 'username').addClass('is-invalid');
                $('#' + prefix + 'username').siblings('.invalid-feedback').text('Username harus diisi');
                isValid = false;
            } else if (username.length < 2) {
                $('#' + prefix + 'username').addClass('is-invalid');
                $('#' + prefix + 'username').siblings('.invalid-feedback').text('Username minimal 2 karakter');
                isValid = false;
            } else if (username.length > 50) {
                $('#' + prefix + 'username').addClass('is-invalid');
                $('#' + prefix + 'username').siblings('.invalid-feedback').text('Username maksimal 50 karakter');
                isValid = false;
            }

            // Validasi email
            var email = $('#' + prefix + 'email').val().trim();
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '') {
                $('#' + prefix + 'email').addClass('is-invalid');
                $('#' + prefix + 'email').siblings('.invalid-feedback').text('Email harus diisi');
                isValid = false;
            } else if (!emailRegex.test(email)) {
                $('#' + prefix + 'email').addClass('is-invalid');
                $('#' + prefix + 'email').siblings('.invalid-feedback').text('Format email tidak valid');
                isValid = false;
            } else if (email.length > 100) {
                $('#' + prefix + 'email').addClass('is-invalid');
                $('#' + prefix + 'email').siblings('.invalid-feedback').text('Email maksimal 100 karakter');
                isValid = false;
            }

            // Validasi rating
            var nilai = $('#' + prefix + 'nilai_select').val();
            if (nilai === '') {
                $('#' + prefix + 'nilai_select').addClass('is-invalid');
                $('#' + prefix + 'nilai_select').siblings('.invalid-feedback').text('Rating harus dipilih');
                isValid = false;
            }

            return isValid;
        }
    </script>
@endpush

@include('nimad.layouts.Footer.Footer')
