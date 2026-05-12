@empty($barang)
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger fw-bold">
                    Data Tidak Ditemukan
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger mb-0">
                    Data barang tidak tersedia.
                </div>
            </div>
        </div>
    </div>
@else
    <form action="{{ url('/barangs/' . $barang->id . '/update') }}" method="POST" id="form-edit"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">

                {{-- HEADER --}}
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div>
                        <h4 class="modal-title fw-bold text-primary mb-1">
                            Edit Barang
                        </h4>
                        <small class="text-muted">
                            Ubah data barang
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                {{-- BODY --}}
                <div class="modal-body px-4 pb-2">
                    <div class="row g-4">
                        {{-- Gambar --}}
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Gambar Barang
                            </label>

                            <div id="upload-area-edit" class="border rounded-4 p-4 text-center bg-light position-relative"
                                style="
            cursor:pointer;
            border-style:dashed !important;
        ">

                                <input type="file" name="barang_gambar" id="barang_gambar_edit" class="d-none"
                                    accept="image/*">

                                <!-- PREVIEW -->
                                <div id="preview-container-edit">

                                    @if ($barang->barang_gambar)
                                        <img id="preview-image-edit" src="{{ asset('storage/' . $barang->barang_gambar) }}"
                                            class="img-fluid rounded-3 shadow-sm mb-3 mx-auto d-block"
                                            style="
        max-height:220px;
        max-width:100%;
        object-fit:cover;
    ">
                                    @else
                                        <img id="preview-image-edit" class="img-fluid rounded-3 shadow-sm mb-3 d-none"
                                            style="
                        max-height:220px;
                        object-fit:cover;
                    ">
                                    @endif

                                </div>

                                <!-- PLACEHOLDER -->
                                <div id="upload-placeholder-edit" class="{{ $barang->barang_gambar ? 'd-none' : '' }}">

                                    <div class="mb-3">

                                        <i class="fas fa-images text-primary" style="font-size:70px;">
                                        </i>

                                    </div>

                                    <div class="mb-2">

                                        <i class="fas fa-cloud-upload-alt text-secondary" style="font-size:40px;">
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
                                            JPG, PNG maksimal 2MB
                                        </small>
                                    </div>

                                </div>
                                <div class="mt-3">
                                    <small class="text-muted">
                                        Klik atau seret gambar lain untuk mengganti
                                    </small>
                                </div>
                            </div>

                            <small id="error-barang_gambar" class="text-danger"></small>

                        </div>
                        {{-- KIRI --}}
                        <div class="col-md-6">

                            {{-- Nama --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Barang
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="barang_nama" class="form-control"
                                    value="{{ $barang->barang_nama }}">
                                <small id="error-barang_nama" class="text-danger"></small>
                            </div>
                            {{-- Kategori --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Kategori
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="kategori_id" class="form-select">
                                    <option value="">
                                        Pilih kategori
                                    </option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}"
                                            {{ $barang->kategori_id == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->kategori_nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small id="error-kategori_id" class="text-danger"></small>
                            </div>
                            {{-- Stok --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Jumlah Stok
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="barang_stok" class="form-control"
                                    value="{{ $barang->barang_stok }}">
                                <small id="error-barang_stok" class="text-danger"></small>
                            </div>
                            {{-- Harga Jual --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Harga Jual (Rp)
                                </label>
                                <input type="number" name="barang_harga_jual" class="form-control"
                                    value="{{ $barang->barang_harga_jual }}">
                                <small id="error-barang_harga_jual" class="text-danger"></small>
                            </div>
                            {{-- Berat --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Berat / Ukuran
                                </label>
                                <input type="text" name="barang_berat_atau_ukuran" class="form-control"
                                    value="{{ $barang->barang_berat_atau_ukuran }}">
                                <small id="error-barang_berat_atau_ukuran" class="text-danger"></small>
                            </div>
                        </div>
                        {{-- KANAN --}}
                        <div class="col-md-6">
                            {{-- Satuan --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Satuan
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="barang_satuan" class="form-control"
                                    value="{{ $barang->barang_satuan }}">
                                <small id="error-barang_satuan" class="text-danger"></small>
                            </div>
                            {{-- Stok Minimum --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Stok Minimum
                                </label>

                                <input type="number" name="barang_stok_minimum" class="form-control"
                                    value="{{ $barang->barang_stok_minimum }}">

                                <small id="error-barang_stok_minimum" class="text-danger"></small>

                            </div>

                            {{-- Harga Beli --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Harga Beli (Rp)
                                </label>

                                <input type="number" name="barang_harga_beli" class="form-control"
                                    value="{{ $barang->barang_harga_beli }}">

                                <small id="error-barang_harga_beli" class="text-danger"></small>

                            </div>

                            {{-- Lokasi --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Lokasi Simpan
                                </label>

                                <input type="text" name="barang_lokasi_simpan" class="form-control"
                                    value="{{ $barang->barang_lokasi_simpan }}">

                                <small id="error-barang_lokasi_simpan" class="text-danger"></small>

                            </div>

                        </div>

                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mt-3">

                        <label class="form-label fw-semibold">
                            Deskripsi
                        </label>

                        <textarea name="barang_deskripsi" rows="4" class="form-control">{{ $barang->barang_deskripsi }}</textarea>

                        <small id="error-barang_deskripsi" class="text-danger"></small>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 px-4 pb-4">

                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </div>
    </form>

    <script>
        $(document).ready(function() {
            $('#form-edit').validate({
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
                    },
                    barang_deskripsi: {
                        required: false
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

                            let res = xhr.responseJSON;

                            $('.error-text').text('');

                            if (res.errors) {
                                $.each(res.errors, function(key, value) {
                                    $('#error-' + key).text(value[0]);
                                });
                            }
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
        });
        (() => {

            const uploadAreaEdit = document.getElementById('upload-area-edit');

            const fileInputEdit = document.getElementById('barang_gambar_edit');

            const previewImageEdit = document.getElementById('preview-image-edit');

            const placeholderEdit = document.getElementById('upload-placeholder-edit');

            if (!uploadAreaEdit || !fileInputEdit) return;

            // klik upload
            uploadAreaEdit.onclick = () => {

                fileInputEdit.click();

            };

            // preview gambar
            fileInputEdit.onchange = (e) => {

                const file = e.target.files[0];

                if (!file) return;

                const reader = new FileReader();

                reader.onload = (event) => {

                    previewImageEdit.src = event.target.result;

                    previewImageEdit.classList.remove('d-none');

                    previewImageEdit.style.display = 'block';

                    placeholderEdit.style.display = 'none';

                };

                reader.readAsDataURL(file);

            };

            // prevent browser open image
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {

                uploadAreaEdit.addEventListener(eventName, (e) => {

                    e.preventDefault();

                    e.stopPropagation();

                });

            });

            // efek hover drag
            uploadAreaEdit.addEventListener('dragover', () => {

                uploadAreaEdit.classList.add('border-primary');

            });

            uploadAreaEdit.addEventListener('dragleave', () => {

                uploadAreaEdit.classList.remove('border-primary');

            });

            // drop image
            uploadAreaEdit.addEventListener('drop', (e) => {

                uploadAreaEdit.classList.remove('border-primary');

                const files = e.dataTransfer.files;

                if (!files.length) return;

                fileInputEdit.files = files;

                const file = files[0];

                const reader = new FileReader();

                reader.onload = (event) => {

                    previewImageEdit.src = event.target.result;

                    previewImageEdit.classList.remove('d-none');

                    previewImageEdit.style.display = 'block';

                    placeholderEdit.style.display = 'none';

                };

                reader.readAsDataURL(file);

            });

        })();
    </script>
@endempty
