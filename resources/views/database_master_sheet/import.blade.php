@extends('include/admin-header', ['activePage' => $activePage])
@section('container')
    <div class="layout-page">
        <style>
            .required {
                color: #db4437;
            }

            .step {
                height: 12px;
                width: 50%;
                background-color: #a8aaae;
                border-radius: 12px;
            }

            .step-active {
                background-color: #00cfe8 !important;
            }

            .hidden {
                display: none !important;
            }

            .swal2-backdrop-show {
                z-index: 9999 !important;
            }
        </style>
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div
                class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3"
                style="background-color: white; border-bottom-width: 1"
            >
                <h5>Import Master Sheet</h5>
                <a id="btncancel" href="{{ route('databaseMasterSheet.index') }}" class="btn-close"></a>
            </div>

            <div class="d-flex justify-content-center align-item-center mt-4" style="margin-bottom: 200px">
                <!-- Ajax Sourced Server-side -->
                <div class="card" style="width: 90%">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 id="title-form" class="mb-0">Import Master Sheet</h5>
                        </div>
                        <hr />
                        <!-- Form -->
                        <section class="tab-content p-0">
                            <div class="tab-pane fade active show" id="import-form" role="tabpanel">
                                <form
                                    action="{{ route('databaseMasterSheet.performImport') }}"
                                    id="createForm"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    class="card-body needs-validation"
                                >
                                    @csrf
                                    <a
                                        type="button"
                                        class="btn btn-info btn-lg btn-block"
                                        href="{{ route('databaseMasterSheet.choose', ['import' => 'true']) }}"
                                        style="width: 100%"
                                    >
                                        <i class="fa-brands fa-microsoft"></i>
                                        &nbsp;Pilih dari OneDrive
                                    </a>
                                    <hr />
                                    <p class="text-center">atau</p>
                                    <hr />
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group document-div">
                                                <label>
                                                    Dokumen
                                                    <span class="required">*</span>
                                                </label>
                                                <input
                                                    type="file"
                                                    name="file"
                                                    class="form-control document"
                                                    multiple
                                                    accept=".xls,.xlsx"
                                                    required
                                                />
                                                <div class="invalid-feedback">Wajib unggah file</div>
                                            </div>
                                            <div class="col-md-8 docs"></div>
                                        </div>
                                    </div>
                                    <br />
                                    <div class="d-flex justify-content-end m-2 align-items-center">
                                        <button class="btn btn-primary btn-next" type="submit">
                                            <span class="align-middle d-sm-inline-block d-none me-sm-1">Kirimkan</span>
                                            <i class="ti ti-arrow-right"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </section>
                        <!-- Form -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        let fetchImportStatusInterval = null;

        function fetchImportStatus() {
            $.ajax({
                url: "{{ route('databaseMasterSheet.importStatus') }}",
                type: 'GET',
                success: function(response) {
                    if (response.status == 'success') {
                        toastr.success('Data berhasil diimport');
                        Swal.close();

                        clearInterval(fetchImportStatusInterval);

                        setTimeout(function() {
                            window.location.href = "{{ route('databaseMasterSheet.index') }}";
                        }, 1000);
                    } else if (response.status == 'error') {
                        swal.close();
                        toastr.error(response.error);

                        clearInterval(fetchImportStatusInterval);
                    }
                },
                error: function(response) {
                    swal.close();
                    toastr.error("Terjadi kesalahan saat mengimport data");
                }
            });
        }

        @if((session()->get('onedrive') ?? null) != null && session()->get('onedrive') == true)
          $(document).ready(function() {
              Swal.fire({
                  title: 'Mohon tunggu sebentar!!!',
                  html: 'sedang melakukan import data',
                  allowOutsideClick: false,
              })
              Swal.showLoading();

              fetchImportStatusInterval = setInterval(fetchImportStatus, 5000);
          });
        @endif

        $(document).ready(function() {
            $('#createForm').submit(function(e) {
                e.preventDefault();
                var form = $(this);
                var url = form.attr('action');

                var data = new FormData();
                data.append('file', $('input[type=file]')[0].files[0]);
                data.append('_token', $('input[name=_token]').val());

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            title: 'Mohon tunggu sebentar!!!',
                            html: 'sedang melakukan import data',
                            allowOutsideClick: false,
                        })
                        Swal.showLoading();

                        fetchImportStatusInterval = setInterval(fetchImportStatus, 5000);
                    },
                    error: function(response) {
                        toastr.error(response.responseJSON?.error);
                        console.log(response);
                    }
                });
            });
        });
    </script>
@endsection
