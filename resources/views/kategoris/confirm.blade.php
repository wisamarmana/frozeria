@empty($kategori)
    <div id="modal-master" class="modal-dialog modal-md" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle text-danger"
                        style="font-size: 50px;"></i>
                </div>
                <h4 class="fw-bold text-danger">
                    Data Tidak Ditemukan
                </h4>
                <p class="text-muted mb-0">
                    Data kategori tidak tersedia.
                </p>
            </div>
        </div>
    </div>
@else
    <form action="{{ url('/kategoris/' . $kategori->id . '/delete') }}"
        method="POST"
        id="form-delete">

        @csrf
        @method('DELETE')

        <div id="modal-master"
            class="modal-dialog modal-md modal-dialog-centered"
            role="document">
            <div class="modal-content border-0 shadow-sm">
                <!-- BODY -->
                <div class="modal-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <!-- ICON -->
                        <div class="flex-shrink-0">
                            <div class="border border-danger-subtle rounded p-2">
                                <i class="bi bi-exclamation-triangle text-danger"
                                    style="font-size: 24px;"></i>
                            </div>
                        </div>
                        <!-- TEXT -->
                        <div>
                            <h4 class="fw-bold mb-2">
                                Hapus kategori?
                            </h4>
                            <p class="text-muted mb-0"
                                style="line-height: 1.7">
                                Data
                                <strong>
                                    {{ $kategori->kategori_nama }}
                                </strong>
                                akan dihapus permanen dari sistem.
                                Tindakan ini tidak dapat dibatalkan.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- FOOTER -->
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button"
                        class="btn btn-outline-dark btn-sm"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit"
                        class="btn btn-outline-danger btn-sm">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </form>
    <script>
        $(document).ready(function() {
            $("#form-delete").validate({
                submitHandler: function(form) {
                    $.ajax({
                        url: form.action,
                        type: form.method,
                        data: $(form).serialize(),

                        success: function(response) {
                            if (response.status) {
                                $('#myModal').modal('hide');
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message
                                });
                                dataKategoris.ajax.reload();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Terjadi kesalahan di server.'
                            });
                        }
                    });
                    return false;
                }
            });
        });
    </script>
@endempty
