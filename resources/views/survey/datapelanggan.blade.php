@extends('layouts/auth-master')
@section('container')
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" /> --}}
    <div class="d-flex w-100 h-100 flex-column">
        <!-- Content wrapper -->
        <div class="pt-lg-1 w-100">
            {{-- header --}}
            <div class="card mb-3">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <p style="color: #4B465C; font-weight: 600">Tambah Survey</p>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button id="btnclose" type="button" class="btn-close"></button>
                    </div>
                </div>
            </div>
            {{-- indicator --}}
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 33%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 33%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 33%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            {{-- main --}}
            <!-- Ajax Sourced Server-side -->
            <div class="card" style=" margin: 0% 30%;margin-top: 24px;">
                <div class="col-12 p-4">
                    <!-- Account Details -->
                    <div id="account-details" class="content">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex m-3 align-items-center justify-content-center ">
                                <h5 class="mb-0">Data Pelanggan</h5>
                            </div>
                            <div class="d-flex m-3 align-items-center">
                                <button id="btnadd" type="button" class="btn-link addMore" style="border-width: 0">+
                                    Tambah
                                    Pertanyaan</button>
                            </div>
                        </div>
                        <hr />
                        <form action="{{ route('survey.pertanyaansurvey') }}" multiple="multiple" method="post"
                            id="datapelanggan" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf

                            {{-- new phase --}}
                            <form method="post" action="">
                                <div class="form-group fieldGroup">
                                    <div class="d-flex flex-row g-3 my-2" style="width: 100%">
                                        <div class="col-sm-8">
                                            <label class="form-label" for="question">Masukan Pertanyaan*</label>
                                            <input type="text" id="question" class="form-control" name="question"
                                                placeholder="Masukan Pertanyaan" required />
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label" for="answer">Tipe Jawaban*</label>
                                            <select class="form-select form-select-m" title="Jawaban Singkat">
                                                <option value="1" selected>Jawaban Singkat</option>
                                                <option value="2">Paragraf</option>
                                                <option value="3">Skala</option>
                                                <option value="4">Tanggal dan Waktu</option>
                                            </select>
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                        {{-- <button id="remove" type="button" class="btn-close" style="margin-top: 32px"
                                            data-bs-toggle="modal" data-bs-target="#delete"></button> --}}
                                    </div>
                                </div>
                                {{-- <input type="submit" name="submit" class="btn btn-primary btn-sm" value="Submit" /> --}}
                            </form>
                            <div class="form-group fieldGroupCopy" style="display: none;">
                                <div class="d-flex flex-row g-3 my-2" style="width: 100%">
                                    <div class="col-sm-8">
                                        <label class="form-label" for="question">Masukan Pertanyaan*</label>
                                        <input type="text" id="question" class="form-control" name="question"
                                            placeholder="Masukan Pertanyaan" required />
                                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label" for="answer">Tipe Jawaban*</label>
                                        <select class="form-select form-select-m" title="Jawaban Singkat">
                                            <option value="1" selected>Jawaban Singkat</option>
                                            <option value="2">Paragraf</option>
                                            <option value="3">Skala</option>
                                            <option value="4">Tanggal dan Waktu</option>
                                        </select>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                    </div>
                                    <button id="remove" type="button" class="btn-close" style="margin-top: 32px"
                                        data-bs-toggle="modal" data-bs-target="#delete"></button>
                                    {{-- modal delete --}}
                                    <div class="modal fade" id="delete" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="margin-top: 20%">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Konfirmasi Hapus</h2>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">

                                                    {{-- menu --}}
                                                    <p>Apakah Anda yakin ingin menghapus pertanyaan ini?</p>
                                                    {{-- end menu  --}}
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batalkan</button>
                                                    <button id="savetargtcapaian" type="button" class="btn btn-primary remove"
                                                        data-bs-dismiss="modal"
                                                        style="background-color: #EA5455; border-color: white">Iya,
                                                        Hapus</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end modal delete --}}
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Default Icons Wizard -->
            </div>
        </div>
        {{-- delete --}}
        <div class="card" style="position: absolute;bottom:0; left: 0; right: 0;">
            <div class="d-flex justify-content-between m-2 align-items-center">
                <button type="button" class="btn btn-secondary mx-2" id="back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white"
                        class="bi bi-arrow-left" viewBox="0 0 16 16" style="margin-right: 8px">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                    </svg>
                    Kembali
                </button>
                <button type="submit" form="datapelanggan" class="btn btn-info mx-2" style="background-color: #00CFE8">
                    Lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white"
                        class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
                        <path fill-rule="evenodd"
                            d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>
        $("#btnadd").click(function() {
            // window.location = `/survey/create/`;
        });
        $('.my-select').selectpicker();

        $("#back").click(function() {
            window.location = `/survey/create/`
        });
    </script>
    {{-- more field --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // membatasi jumlah inputan
            var maxGroup = 10;

            //melakukan proses multiple input 
            $(".addMore").click(function() {
                if ($('body').find('.fieldGroup').length < maxGroup) {
                    var fieldHTML = '<div class="form-group fieldGroup">' + $(".fieldGroupCopy").html() +
                        '</div>';
                    $('body').find('.fieldGroup:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' groups are allowed.');
                }
            });

            //remove fields group
            $("body").on("click", ".remove", function() {
                $(this).parents(".fieldGroup").remove();
            });
        });
    </script>
@endsection
