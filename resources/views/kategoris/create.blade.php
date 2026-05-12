<form action="{{ url('/kategoris/store') }}" method="POST" id="form-tambah" enctype="multipart/form-data">
    @csrf
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- HEADER -->
            <div class="modal-header bg-white">
                <div>
                    <h5 class="modal-title fw-bold">
                        Tambah Kategori Baru
                    </h5>
                    <small class="text-muted">
                        Lengkapi informasi kategori
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">
                <!-- FORM -->
                <div class="row">
                    <!-- KIRI -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Kategori
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="kategori_nama" id="kategori_nama" class="form-control">
                            <small id="error-kategori_nama" class="error-text text-danger"></small>
                        </div>
                    </div>
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label class="form-label">
                        Deskripsi
                    </label>
                    <textarea name="kategori_deskripsi" id="kategori_deskripsi" rows="4" class="form-control"></textarea>
                    <small id="error-kategori_deskripsi" class="error-text text-danger"></small>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-success">
                    Simpan Kategori
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $("#form-tambah").validate({
            rules: {
                kategori_nama: {
                    required: true,
                    maxlength: 255
                },
                kategori_deskripsi: {
                    required: false
                }
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    success: function(response) {
                        if (response.message) {
                            $('#myModal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message
                            });
                            if (typeof dataKategoris !== 'undefined') {
                                dataKategoris.ajax.reload();
                            }
                        }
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
    });
</script>
