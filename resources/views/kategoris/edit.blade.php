@empty($kategori)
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
                    Data kategori tidak tersedia.
                </div>
            </div>
        </div>
    </div>
@else
    <form action="{{ url('/kategoris/' . $kategori->id . '/update') }}" method="POST" id="form-edit"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">

                {{-- HEADER --}}
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div>
                        <h4 class="modal-title fw-bold text-primary mb-1">
                            Edit Kategori
                        </h4>
                        <small class="text-muted">
                            Ubah data kategori
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                {{-- BODY --}}
                <div class="modal-body px-4 pb-2">
                    <div class="row g-4">
                        {{-- KIRI --}}
                        <div class="col-md-6">
                            {{-- Nama --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Kategori
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="kategori_nama" class="form-control"
                                    value="{{ $kategori->kategori_nama }}">
                                <small id="error-kategori_nama" class="text-danger"></small>
                            </div>
                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mt-3">

                        <label class="form-label fw-semibold">
                            Deskripsi
                        </label>
                        <textarea name="kategori_deskripsi" rows="4" class="form-control">{{ $kategori->kategori_deskripsi }}</textarea>
                        <small id="error-kategori_deskripsi" class="text-danger"></small>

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
                    kategori_nama: {
                        required: true,
                        maxlength: 255
                    },
                    kategori_deskripsi: {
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

                            dataKategoris.ajax.reload();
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
    </script>
@endempty
