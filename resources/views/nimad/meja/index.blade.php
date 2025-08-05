@include('nimad.layouts.Header.Header', ['slot' => ''])

<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Manajemen Meja</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('nimad.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Meja</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addMejaModal">
                <i class="dw dw-add"></i> Tambah Meja
            </button>
        </div>
    </div>
</div>

<div class="card-box mb-30">
    <div class="pd-20">
        <h4 class="text-blue h4">Daftar Meja</h4>
        <p class="mb-0">Kelola semua meja yang tersedia di kedai</p>
    </div>
    <div class="pb-20">
        <table class="data-table table stripe hover nowrap">
            <thead>
                <tr>
                    <th class="table-plus datatable-nosort">ID</th>
                    <th>Foto</th>
                    <th>Nama Meja</th>
                    <th>Kapasitas</th>
                    <th>WiFi</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th class="datatable-nosort">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($meja as $item)
                    <tr>
                        <td class="table-plus">
                            <strong>#{{ $item->id_meja }}</strong>
                        </td>
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset('images/meja/' . $item->gambar) }}" alt="{{ $item->nama_meja }}"
                                    class="img-thumbnail"
                                    style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                    onclick="showImageModal('{{ asset('images/meja/' . $item->gambar) }}', '{{ $item->nama_meja }}')">
                            @else
                                <img src="{{ asset('images/page/noimage.jpg') }}" alt="No Image" class="img-thumbnail"
                                    style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
                                    onclick="showImageModal('{{ asset('images/page/noimage.jpg') }}', 'No Image')">
                            @endif
                        </td>
                        <td>
                            <h5 class="font-16">{{ $item->nama_meja }}</h5>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $item->kapasitas }} orang</span>
                        </td>
                        <td>
                            @if ($item->wifi == 1)
                                <span class="badge badge-success">
                                    <i class="fa fa-wifi"></i> Ada WiFi
                                </span>
                            @else
                                <span class="badge badge-secondary">Tanpa WiFi</span>
                            @endif
                        </td>
                        <td>
                            @if ($item->stok > 0)
                                <span class="badge badge-success">
                                    <i class="dw dw-check"></i> Tersedia
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    <i class="dw dw-ban"></i> Dibooking
                                </span>
                            @endif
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
                            <div class="dropdown">
                                <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
                                    href="#" role="button" data-toggle="dropdown">
                                    <i class="dw dw-more"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                    <!-- Edit -->
                                    <a class="dropdown-item edit-meja" href="#" data-id="{{ $item->id_meja }}"
                                        data-nama="{{ $item->nama_meja }}" data-kapasitas="{{ $item->kapasitas }}"
                                        data-wifi="{{ $item->wifi }}" data-stok="{{ $item->stok }}"
                                        data-deskripsi="{{ $item->deskripsi }}" data-gambar="{{ $item->gambar }}">
                                        <i class="dw dw-edit2"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('nimad.meja.destroy', $item->id_meja) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger btn-delete"
                                            data-message="Yakin hapus meja {{ $item->nama_meja }}?\n\nSemua data terkait akan hilang.">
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
                                <i class="dw dw-apartment fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada meja</h5>
                                <p class="text-muted">Mulai tambahkan meja untuk kedai Anda</p>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#addMejaModal">
                                    <i class="dw dw-add"></i> Tambah Meja Pertama
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Meja -->
<div class="modal fade" id="addMejaModal" tabindex="-1" role="dialog" aria-labelledby="addMejaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMejaModalLabel">
                    <i class="dw dw-add text-primary"></i> Tambah Meja Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addMejaForm" action="{{ route('nimad.meja.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_nama_meja"><strong>Nama Meja *</strong></label>
                                <input type="text" class="form-control" id="add_nama_meja" name="nama_meja"
                                    placeholder="Contoh: Meja VIP 1" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_kapasitas"><strong>Kapasitas *</strong></label>
                                <input type="number" class="form-control" id="add_kapasitas" name="kapasitas"
                                    placeholder="Jumlah orang" min="1" max="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="add_wifi"><strong>WiFi</strong></label>
                                <select class="form-control" id="add_wifi" name="wifi">
                                    <option value="1">Ada WiFi</option>
                                    <option value="0">Tidak Ada WiFi</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="add_stok"><strong>Status</strong></label>
                                <select class="form-control" id="add_stok" name="stok">
                                    <option value="1">Tersedia</option>
                                    <option value="0">Tidak Tersedia</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="add_gambar"><strong>Foto Meja</strong></label>
                                <input type="file" class="form-control-file" id="add_gambar" name="gambar"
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
                            <div class="form-group">
                                <label for="add_deskripsi"><strong>Deskripsi</strong></label>
                                <textarea class="form-control" id="add_deskripsi" name="deskripsi" rows="3"
                                    placeholder="Deskripsi tambahan tentang meja..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="dw dw-ban"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="dw dw-check"></i> Simpan Meja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Meja -->
<div class="modal fade" id="editMejaModal" tabindex="-1" role="dialog" aria-labelledby="editMejaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMejaModalLabel">
                    <i class="dw dw-edit2 text-warning"></i> Edit Meja
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editMejaForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_nama_meja"><strong>Nama Meja *</strong></label>
                                <input type="text" class="form-control" id="edit_nama_meja" name="nama_meja"
                                    required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_kapasitas"><strong>Kapasitas *</strong></label>
                                <input type="number" class="form-control" id="edit_kapasitas" name="kapasitas"
                                    min="1" max="20" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="form-group">
                                <label for="edit_wifi"><strong>WiFi</strong></label>
                                <select class="form-control" id="edit_wifi" name="wifi">
                                    <option value="1">Ada WiFi</option>
                                    <option value="0">Tidak Ada WiFi</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="edit_stok"><strong>Status</strong></label>
                                <select class="form-control" id="edit_stok" name="stok">
                                    <option value="1">Tersedia</option>
                                    <option value="0">Tidak Tersedia</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_gambar"><strong>Foto Meja</strong></label>
                                <input type="file" class="form-control-file" id="edit_gambar" name="gambar"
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
                        <i class="dw dw-check"></i> Update Meja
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
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable khusus untuk halaman meja
            $('.data-table').DataTable({
                responsive: true,
                columnDefs: [{
                    "targets": "datatable-nosort",
                    "orderable": false,
                }],
                "order": [
                    [0, "asc"] // Sort by ID ascending untuk meja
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

            // ========== MODAL MEJA FUNCTIONS ==========

            // Preview image untuk form tambah
            $('#add_gambar').change(function() {
                previewImage(this, '#add_preview');
            });

            // Preview image untuk form edit
            $('#edit_gambar').change(function() {
                previewImage(this, '#edit_preview');
            });

            // Handle edit meja
            $(document).on('click', '.edit-meja', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nama = $(this).data('nama');
                var kapasitas = $(this).data('kapasitas');
                var wifi = $(this).data('wifi');
                var stok = $(this).data('stok');
                var deskripsi = $(this).data('deskripsi');
                var gambar = $(this).data('gambar');

                // Set form action
                $('#editMejaForm').attr('action', '/nimad/meja/' + id);

                // Fill form data
                $('#edit_nama_meja').val(nama);
                $('#edit_kapasitas').val(kapasitas);
                $('#edit_wifi').val(wifi);
                $('#edit_stok').val(stok);
                $('#edit_deskripsi').val(deskripsi);

                // Set preview image
                if (gambar && gambar !== 'null') {
                    $('#edit_preview').attr('src', '/images/meja/' + gambar);
                } else {
                    $('#edit_preview').attr('src', '/images/page/noimage.jpg');
                }

                // Show modal
                $('#editMejaModal').modal('show');
            });

            // Reset form ketika modal ditutup
            $('#addMejaModal').on('hidden.bs.modal', function() {
                $('#addMejaForm')[0].reset();
                $('#add_preview').attr('src', '/images/page/noimage.jpg');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            $('#editMejaModal').on('hidden.bs.modal', function() {
                $('#editMejaForm')[0].reset();
                $('#edit_preview').attr('src', '/images/page/noimage.jpg');
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            });

            // Validasi form tambah
            $('#addMejaForm').submit(function(e) {
                var isValid = validateMejaForm('add');
                if (!isValid) {
                    e.preventDefault();
                }
            });

            // Validasi form edit
            $('#editMejaForm').submit(function(e) {
                var isValid = validateMejaForm('edit');
                if (!isValid) {
                    e.preventDefault();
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
        function validateMejaForm(type) {
            var isValid = true;
            var prefix = type === 'add' ? 'add_' : 'edit_';

            // Reset validation
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            // Validasi nama meja
            var nama = $('#' + prefix + 'nama_meja').val().trim();
            if (nama === '') {
                $('#' + prefix + 'nama_meja').addClass('is-invalid');
                $('#' + prefix + 'nama_meja').siblings('.invalid-feedback').text('Nama meja harus diisi');
                isValid = false;
            } else if (nama.length < 3) {
                $('#' + prefix + 'nama_meja').addClass('is-invalid');
                $('#' + prefix + 'nama_meja').siblings('.invalid-feedback').text('Nama meja minimal 3 karakter');
                isValid = false;
            } else if (nama.length > 100) {
                $('#' + prefix + 'nama_meja').addClass('is-invalid');
                $('#' + prefix + 'nama_meja').siblings('.invalid-feedback').text('Nama meja maksimal 100 karakter');
                isValid = false;
            }

            // Validasi kapasitas
            var kapasitas = $('#' + prefix + 'kapasitas').val();
            if (kapasitas === '' || kapasitas < 1 || kapasitas > 20) {
                $('#' + prefix + 'kapasitas').addClass('is-invalid');
                $('#' + prefix + 'kapasitas').siblings('.invalid-feedback').text('Kapasitas harus antara 1-20 orang');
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
