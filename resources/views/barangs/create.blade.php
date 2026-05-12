<form action="{{ url('/barangs/store') }}" method="POST" id="form-tambah" enctype="multipart/form-data">
    @csrf
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- HEADER -->
            <div class="modal-header bg-white">
                <div>
                    <h5 class="modal-title fw-bold">
                        Tambah Barang Baru
                    </h5>
                    <small class="text-muted">
                        Lengkapi informasi barang
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Gambar Barang
                    </label>

                    <div id="upload-box" class="border rounded-4 bg-light text-center p-5 position-relative"
                        style="cursor:pointer; border-style:dashed !important;">

                        <input type="file" name="barang_gambar" id="barang_gambar" class="d-none" accept="image/*">

                        <!-- ICON -->
                        <!-- PLACEHOLDER -->
                        <div id="upload-placeholder">

                            <!-- ICON GAMBAR -->
                            <div class="mb-3">

                                <i class="fas fa-image"
                                    style="
                font-size:70px;
                color:#0d6efd;
            ">
                                </i>

                            </div>

                            <!-- ICON UPLOAD -->
                            <div class="mb-3">

                                <i class="fas fa-cloud-upload-alt"
                                    style="
                font-size:40px;
                color:#6c757d;
            ">
                                </i>
                            </div>

                            <h6 class="fw-bold mb-1">
                                Klik untuk memilih file
                            </h6>

                            <small class="text-muted">
                                atau seret gambar ke sini
                            </small>

                            <div class="mt-2">
                                <small class="text-secondary">
                                    JPG, PNG, JPEG maksimal 2MB
                                </small>
                            </div>

                        </div>

                        <!-- PREVIEW -->
                        <div id="preview-container"
                            style="{{ isset($barang) && $barang->barang_gambar ? '' : 'display:none;' }}">

                            <img id="preview-image"
                                src="{{ isset($barang) && $barang->barang_gambar ? asset('storage/' . $barang->barang_gambar) : '' }}"
                                class="img-fluid rounded-3 shadow-sm border"
                                style="max-height:250px; object-fit:cover;">

                            <div class="mt-3">
                                <small class="text-muted">
                                    Klik atau seret gambar lain untuk mengganti
                                </small>
                            </div>

                        </div>

                    </div>

                    <small id="error-barang_gambar" class="text-danger"></small>

                </div>

                <!-- FORM -->
                <div class="row">
                    <!-- KIRI -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Barang
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="barang_nama" id="barang_nama" class="form-control">
                            <small id="error-barang_nama" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Kategori
                                <span class="text-danger">*</span>
                            </label>
                            <select name="kategori_id" id="kategori_id" class="form-select">
                                <option value="">
                                    Pilih kategori
                                </option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">
                                        {{ $kategori->kategori_nama }}
                                    </option>
                                @endforeach
                            </select>
                            <small id="error-kategori_id" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Jumlah Stok
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="barang_stok" id="barang_stok" class="form-control">
                            <small id="error-barang_stok" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Harga Jual (Rp)
                            </label>
                            <input type="number" name="barang_harga_jual" id="barang_harga_jual" class="form-control">
                            <small id="error-barang_harga_jual" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Berat / Ukuran
                            </label>
                            <input type="text" name="barang_berat_atau_ukuran" id="barang_berat_atau_ukuran"
                                class="form-control">
                            <small id="error-barang_berat_atau_ukuran" class="error-text text-danger"></small>
                        </div>
                    </div>

                    <!-- KANAN -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Satuan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="barang_satuan" id="barang_satuan" class="form-control">
                            <small id="error-barang_satuan" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Stok Minimum
                            </label>
                            <input type="number" name="barang_stok_minimum" id="barang_stok_minimum"
                                class="form-control">
                            <small id="error-barang_stok_minimum" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Harga Beli (Rp)
                            </label>
                            <input type="number" name="barang_harga_beli" id="barang_harga_beli"
                                class="form-control">
                            <small id="error-barang_harga_beli" class="error-text text-danger"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Lokasi Simpan
                            </label>
                            <input type="text" name="barang_lokasi_simpan" id="barang_lokasi_simpan"
                                class="form-control">
                            <small id="error-barang_lokasi_simpan" class="error-text text-danger"></small>
                        </div>
                    </div>
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label class="form-label">
                        Deskripsi
                    </label>
                    <textarea name="barang_deskripsi" id="barang_deskripsi" rows="4" class="form-control"></textarea>
                    <small id="error-barang_deskripsi" class="error-text text-danger"></small>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-success">
                    Simpan Barang
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $("#form-tambah").validate({
            rules: {
                barang_gambar: {
                    required: false,
                },
                barang_nama: {
                    required: true,
                    maxlength: 255
                },
                kategori_id: {
                    required: true
                },
                barang_harga_beli: {
                    required: false,
                    number: true,
                    min: 0
                },
                barang_harga_jual: {
                    required: false,
                    number: true,
                    min: 0
                },
                barang_stok: {
                    required: true,
                    number: true,
                    min: 0
                },
                barang_min_stok: {
                    required: false,
                    number: true,
                    min: 0
                },
                barang_satuan: {
                    required: true,
                    maxlength: 50
                },
                barang_berat_atau_ukuran: {
                    required: false,
                    maxlength: 100
                },
                barang_lokasi_simpan: {
                    required: false,
                    maxlength: 255
                }
            },
            submitHandler: function(form) {
                let formData = new FormData(form);

                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: formData,

                    processData: false,
                    contentType: false,

                    success: function(response) {

                        $('#myModal').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message
                        });

                        dataBarang.ajax.reload();
                    },
                    error: function(xhr) {
                        const res = xhr.responseJSON;
                        $('.error-text').text('');
                        if (res && res.errors) {
                            $.each(res.errors, function(key, val) {
                                $('#error-' + key).text(val[0]);
                            });
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message ||
                                'Terjadi kesalahan saat menyimpan data.'
                        });
                    }
                });
                return false;
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            }
        });

        const uploadBox = document.getElementById('upload-box');
        const fileInput = document.getElementById('barang_gambar');
        const previewImage = document.getElementById('preview-image');
        const previewContainer = document.getElementById('preview-container');
        const uploadPlaceholder = document.getElementById('upload-placeholder');

        // klik box
        uploadBox.addEventListener('click', () => {
            fileInput.click();
        });

        // pilih file
        fileInput.addEventListener('change', function(e) {
            showPreview(this.files[0]);
        });

        // drag over
        uploadBox.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadBox.classList.add('border-primary');
        });

        // drag leave
        uploadBox.addEventListener('dragleave', function() {
            uploadBox.classList.remove('border-primary');
        });

        // drop file
        uploadBox.addEventListener('drop', function(e) {

            e.preventDefault();

            uploadBox.classList.remove('border-primary');

            const file = e.dataTransfer.files[0];

            fileInput.files = e.dataTransfer.files;

            showPreview(file);
        });

        // preview function
        function showPreview(file) {

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function(e) {

                previewImage.src = e.target.result;

                previewContainer.style.display = 'block';

                uploadPlaceholder.style.display = 'none';
            }

            reader.readAsDataURL(file);
        }
    });
</script>
