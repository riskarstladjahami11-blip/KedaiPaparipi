@include('nimad.layouts.Header.Header', ['slot' => ''])

<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Manajemen Menu</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nimad.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Menu</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addMenuModal">
                <i class="dw dw-add"></i> Tambah Menu
            </button>
        </div>
    </div>
</div>

<div class="card-box mb-30">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Menu</h4>
        <p class="mb-0">Kelola semua menu makanan dan minuman di kedai</p>
    </div>
    <div class="pb-20">
        <table class="data-table table stripe hover nowrap">
            <thead>
                <tr>
                    <th class="table-plus datatable-nosort">ID</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Dibuat</th>
                    <th class="datatable-nosort">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menu as $item)
                    <tr>
                        <td class="table-plus">
                            <strong>#{{ $item->id }}</strong>
                        </td>
                        <td>
                            @if ($item->image)
                                <img src="{{ asset('images/menu/' . $item->image) }}" alt="{{ $item->nama }}"
                                    class="img-thumbnail"
                                    style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                    onclick="showImageModal('{{ asset('images/menu/' . $item->image) }}', '{{ $item->nama }}')">
                            @else
                                <img src="{{ asset('images/page/noimage.jpg') }}" alt="No Image" class="img-thumbnail"
                                    style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                    onclick="showImageModal('{{ asset('images/page/noimage.jpg') }}', 'No Image')">
                            @endif
                        </td>
                        <td>
                            <h5 class="font-16">{{ $item->nama }}</h5>
                        </td>
                        <td>
                            @if ($item->kategori == 'makanan')
                                <span class="badge badge-success">
                                    <i class="fa fa-cutlery"></i> Makanan
                                </span>
                            @elseif($item->kategori == 'minuman')
                                <span class="badge badge-info">
                                    <i class="fa fa-coffee"></i> Minuman
                                </span>
                            @elseif($item->kategori == 'sarapan')
                                <span class="badge badge-warning">
                                    <i class="fa fa-sun-o"></i> Sarapan
                                </span>
                            @endif
                        </td>
                        <td>
                            <strong class="text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if ($item->deskripsi)
                                <span class="text-truncate" style="max-width: 150px; display: block;"
                                    title="{{ $item->deskripsi }}">
                                    {{ Str::limit($item->deskripsi, 50) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}
                            </small>
                        </td>
                        <td>
                            <div class="dropdown">
                                <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
                                    href="#" role="button" data-toggle="dropdown">
                                    <i class="dw dw-more"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                    <!-- Edit -->
                                    <a class="dropdown-item edit-menu" href="#" data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama }}" data-deskripsi="{{ $item->deskripsi }}"
                                        data-harga="{{ $item->harga }}" data-kategori="{{ $item->kategori }}"
                                        data-image="{{ $item->image }}">
                                        <i class="dw dw-edit2"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('nimad.menu.destroy', $item->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger btn-delete"
                                            data-message="Yakin hapus menu {{ $item->nama }}?\n\nSemua data terkait akan hilang.">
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
                                <i class="dw dw-library fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada menu</h5>
                                <p class="text-muted">Mulai tambahkan menu untuk kedai Anda</p>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#addMenuModal">
                                    <i class="dw dw-add"></i> Tambah Menu Pertama
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="addMenuModal" tabindex="-1" role="dialog" aria-labelledby="addMenuModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMenuModalLabel">
                    <i class="dw dw-add text-primary"></i> Tambah Menu Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addMenuForm" action="{{ route('nimad.menu.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_nama"><strong>Nama Menu *</strong></label>
                                <input type="text" class="form-control" id="add_nama" name="nama"
                                    placeholder="Contoh: Nasi Gudeg" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_harga"><strong>Harga *</strong></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="add_harga" name="harga"
                                        placeholder="25000" min="0" step="500" required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_kategori"><strong>Kategori *</strong></label>
                                <select class="form-control" id="add_kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="makanan">Makanan</option>
                                    <option value="minuman">Minuman</option>
                                    <option value="sarapan">Sarapan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_image"><strong>Foto Menu</strong></label>
                                <input type="file" class="form-control-file" id="add_image" name="image"
                                    accept="image/*">
                                <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <div class="preview-container">
                                    <img id="add_preview" src="{{ asset('images/page/noimage.jpg') }}"
                                        alt="Preview" class="img-thumbnail"
                                        style="width: 200px; height: 150px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="add_deskripsi"><strong>Deskripsi</strong></label>
                                <textarea class="form-control" id="add_deskripsi" name="deskripsi" rows="3"
                                    placeholder="Deskripsi tentang menu..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="dw dw-ban"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="dw dw-check"></i> Simpan Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="editMenuModal" tabindex="-1" role="dialog" aria-labelledby="editMenuModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMenuModalLabel">
                    <i class="dw dw-edit2 text-warning"></i> Edit Menu
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editMenuForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_nama"><strong>Nama Menu *</strong></label>
                                <input type="text" class="form-control" id="edit_nama" name="nama" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_harga"><strong>Harga *</strong></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_harga" name="harga"
                                        min="0" step="500" required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_kategori"><strong>Kategori *</strong></label>
                                <select class="form-control" id="edit_kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="makanan">Makanan</option>
                                    <option value="minuman">Minuman</option>
                                    <option value="sarapan">Sarapan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_image"><strong>Foto Menu</strong></label>
                                <input type="file" class="form-control-file" id="edit_image" name="image"
                                    accept="image/*">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <div class="preview-container">
                                    <img id="edit_preview" src="{{ asset('images/page/noimage.jpg') }}"
                                        alt="Preview" class="img-thumbnail"
                                        style="width: 200px; height: 150px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="edit_deskripsi"><strong>Deskripsi</strong></label>
                                <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="dw dw-ban"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="dw dw-check"></i> Update Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Preview Image -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Preview Gambar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Preview" class="img-fluid">
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .modal-lg {
            max-width: 900px;
        }

        .preview-container {
            text-align: center;
            margin-top: 10px;
        }

        .img-thumbnail {
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .img-thumbnail:hover {
            border-color: #007bff;
            transform: scale(1.05);
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .invalid-feedback {
            display: block;
        }

        .badge {
            font-size: 0.8em;
            padding: 0.4em 0.6em;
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

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #ced4da;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable khusus untuk halaman menu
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

            // ========== MODAL MENU FUNCTIONS ==========

            // Preview image untuk form tambah
            $('#add_image').change(function() {
                previewImage(this, '#add_preview');
            });

            // Preview image untuk form edit
            $('#edit_image').change(function() {
                previewImage(this, '#edit_preview');
            });

            // Handle edit menu
            $(document).on('click', '.edit-menu', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nama = $(this).data('nama');
                var deskripsi = $(this).data('deskripsi');
                var harga = $(this).data('harga');
                var kategori = $(this).data('kategori');
                var image = $(this).data('image');

                // Set form action
                $('#editMenuForm').attr('action', '/nimad/menu/' + id);

                // Fill form data
                $('#edit_nama').val(nama);
                $('#edit_deskripsi').val(deskripsi);
                $('#edit_harga').val(harga);
                $('#edit_kategori').val(kategori);

                // Set preview image
                if (image && image !== 'null') {
                    $('#edit_preview').attr('src', '/images/menu/' + image);
                } else {
                    $('#edit_preview').attr('src', '/images/page/noimage.jpg');
                }

                // Show modal
                $('#editMenuModal').modal('show');
            });

            // Reset form ketika modal ditutup
            $('#addMenuModal').on('hidden.bs.modal', function() {
                $('#addMenuForm')[0].reset();
                $('#add_preview').attr('src', '/images/page/noimage.jpg');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            $('#editMenuModal').on('hidden.bs.modal', function() {
                $('#editMenuForm')[0].reset();
                $('#edit_preview').attr('src', '/images/page/noimage.jpg');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            // Validasi form tambah
            $('#addMenuForm').submit(function(e) {
                var isValid = validateMenuForm('add');
                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Validasi form edit
            $('#editMenuForm').submit(function(e) {
                var isValid = validateMenuForm('edit');
                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Format input harga agar user friendly
            $('#add_harga, #edit_harga').on('input', function() {
                var value = $(this).val();
                if (value && value % 500 !== 0) {
                    // Round to nearest 500
                    var rounded = Math.round(value / 500) * 500;
                    $(this).val(rounded);
                }
            });
        });

        // ========== UTILITY FUNCTIONS ==========

        // Function untuk preview image
        function previewImage(input, targetId) {
            if (input.files && input.files[0]) {
                var file = input.files[0];

                // Validasi tipe file
                if (!file.type.match('image.*')) {
                    Swal.fire('Error!', 'File harus berupa gambar (JPG, JPEG, PNG)', 'error');
                    input.value = '';
                    $(targetId).attr('src', '/images/page/noimage.jpg');
                    return;
                }

                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire('Error!', 'Ukuran file maksimal 2MB', 'error');
                    input.value = '';
                    $(targetId).attr('src', '/images/page/noimage.jpg');
                    return;
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    $(targetId).attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        }

        // Function untuk validasi form
        function validateMenuForm(type) {
            var isValid = true;
            var prefix = type === 'add' ? 'add_' : 'edit_';

            // Reset validation
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            // Validasi nama menu
            var nama = $('#' + prefix + 'nama').val().trim();
            if (nama === '') {
                $('#' + prefix + 'nama').addClass('is-invalid');
                $('#' + prefix + 'nama').siblings('.invalid-feedback').text('Nama menu harus diisi');
                isValid = false;
            } else if (nama.length < 3) {
                $('#' + prefix + 'nama').addClass('is-invalid');
                $('#' + prefix + 'nama').siblings('.invalid-feedback').text('Nama menu minimal 3 karakter');
                isValid = false;
            } else if (nama.length > 100) {
                $('#' + prefix + 'nama').addClass('is-invalid');
                $('#' + prefix + 'nama').siblings('.invalid-feedback').text('Nama menu maksimal 100 karakter');
                isValid = false;
            }

            // Validasi harga
            var harga = $('#' + prefix + 'harga').val();
            if (harga === '' || harga < 0) {
                $('#' + prefix + 'harga').addClass('is-invalid');
                $('#' + prefix + 'harga').siblings('.invalid-feedback').text('Harga harus diisi dan tidak boleh negatif');
                isValid = false;
            } else if (harga > 10000000) {
                $('#' + prefix + 'harga').addClass('is-invalid');
                $('#' + prefix + 'harga').siblings('.invalid-feedback').text('Harga maksimal Rp 10.000.000');
                isValid = false;
            }

            // Validasi kategori
            var kategori = $('#' + prefix + 'kategori').val();
            if (kategori === '') {
                $('#' + prefix + 'kategori').addClass('is-invalid');
                $('#' + prefix + 'kategori').siblings('.invalid-feedback').text('Kategori harus dipilih');
                isValid = false;
            }

            return isValid;
        }

        // Function untuk show image modal
        function showImageModal(imageSrc, title) {
            $('#modalImage').attr('src', imageSrc);
            $('#imageModalLabel').text(title);
            $('#imageModal').modal('show');
        }
    </script>
@endpush

@include('nimad.layouts.Footer.Footer')
