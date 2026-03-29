@extends('layouts/auth-master')
@section('container')
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" /> --}}
    <div class="d-flex w-100 h-100 flex-column">
        <!-- Content wrapper -->
        <div class="pt-lg-1 w-100" style="height: 100%;;min-height: 94vh">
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
                <div style="height: 12px;width: 33%;background-color: #00CFE8;border-radius: 12px"></div>
            </div>
            {{-- main --}}
            <!-- Ajax Sourced Server-side -->
            <div class="card" style=" margin: 0% 30%; margin-top: 24px">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <h5 class="mb-0">Data Pelanggan</h5>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button type="button" class="btn-link addMore" style="border-width: 0; color: #242745">+
                            Tambah
                            Bagian</button>
                    </div>
                </div>
            </div>
            <form action="{{ route('survey.savetostore') }}" multiple="multiple" method="post" id="pertanyaanSurvey"
                enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf
                <div class="card"
                    style=" margin: 24px 30%; border-top-width: 10px; border-top-color: rgba(75, 70, 92, 0.25)">
                    <div class="col-12 p-4">
                        <!-- Account Details -->
                        {{-- newphase --}}
                        <div class=" fieldGroupCopy d-flex flex-column" hidden>
                            <div class="d-flex flex-row mb-3" style="width: 100%">
                                <div class="col-sm-12">
                                    <label class="form-label" for="pelanggan">Nama Bagian*</label>
                                    <input type="text" id="pelanggan" class="form-control" name="pelanggan"
                                        placeholder="Masukan Pertanyaan" required />
                                    <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                </div>
                                <button id="remove" type="button" data-bs-toggle='dropdown'
                                    style="margin-top: 20px; border-width: 0;background-color: white; margin-left: -8px">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="24"
                                        fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"
                                        style="background-color: white">
                                        <path
                                            d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                                    </svg>
                                </button>
                                <ul class='dropdown-menu'>
                                    <li><a class='dropdown-item addQuestionCopy'>Tambah
                                            Pertanyaan</a></li>
                                    <li>
                                        <a class='dropdown-item addPartCopy'> Tambah
                                            Bagian</a>
                                    </li>
                                    </li>
                                    <li><a class='dropdown-item' data-bs-toggle="modal" data-bs-target="#delete">Hapus</a>
                                    </li>

                                </ul>
                            </div>
                            {{-- add question --}}
                            <div class="form-group fieldQuestion1" style="display: none;">
                            </div>
                            <div class="form-group fieldQuestion1Copy" style="display: none;">
                                <div class="d-flex flex-column" style="width: 100%">
                                    <div class="col-sm-12">
                                        <input type="text" id="pelanggan" class="form-control" name="pelanggan" required
                                            style=" background-color:rgba(168, 170, 174, 0.16)" />
                                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                    </div>
                                </div>
                            </div>
                            {{-- end add question --}}

                            {{-- add part --}}
                            <div class="form-group fieldPart1" style="display: none;">
                            </div>
                            <div class="form-group fieldPart1Copy" hidden>
                                <div class="d-flex flex-column" style="width: 100%">
                                    <div class="d-flex flex-row" style="width: 100%">
                                        <div class="col-sm-8">
                                            <label class="form-label" for="pelanggan">Pertanyaan*</label>
                                            <input type="text" id="pelanggan" class="form-control" name="pelanggan"
                                                required placeholder="Masukan pertanyaan" />
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label" for="pelanggan">Type Jawaban (skala)*</label>
                                            <input type="text" id="pelanggan" class="form-control" name="pelanggan"
                                                required />
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end add part --}}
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
                        <div class="form-group fieldGroup d-flex flex-column" style="width: 100%" hidden>
                        </div>
                        {{-- end phase --}}
                    </div>
                </div>
            </form>
            <!-- /Default Icons Wizard -->
        </div>
        <div class="card">
            <div class="d-flex justify-content-between m-2 align-items-center">
                <button type="button" class="btn btn-secondary mx-2" id="back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white"
                        class="bi bi-arrow-left" viewBox="0 0 16 16" style="margin-right: 8px">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                    </svg>
                    Kembali
                </button>
                <button id="next" type="submit" form="pertanyaanSurvey" class="btn btn-info mx-2"
                    style="background-color: #00CFE8">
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
    {{-- delete --}}
@endsection
@section('javascript')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>
        $('.my-select').selectpicker();

        $("#back").click(function() {
            window.location = `/survey/create/datapelanggan`
        });
        $('#next').click(function() {

            const form = document.getElementById('pertanyaanSurvey')
            form.submit()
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
            // main
            $(".addQuestion").click(function() {
                if ($('body').find('.fieldQuestion').length < maxGroup) {
                    var fieldHTML = '<div class="form-group fieldQuestion">' + $(".fieldQuestionCopy")
                        .html() +
                        '</div>';
                    $('body').find('.fieldQuestion:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' groups are allowed.');
                }
            });

            $(".addPart").click(function() {
                if ($('body').find('.fieldPart').length < maxGroup) {
                    var fieldHTML = '<div class="form-group fieldPart">' + $(".fieldPartCopy").html() +
                        '</div>';
                    $('body').find('.fieldPart:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' groups are allowed.');
                }
            });


            $(".addQuestionCopy").click(function() {
                // alert('addQuestionCopy')
                if ($('body').find('.fieldQuestion1').length < maxGroup) {
                    var fieldHTML = '<div class="form-group fieldQuestion1">' + $(".fieldQuestion1Copy")
                        .html() +
                        '</div>';
                    $('body').find('.fieldQuestion1:last').after(fieldHTML);
                } else {
                    alert('Maximum ' + maxGroup + ' groups are allowed.');
                }
            });

            $(".addPartCopy").click(function() {
                // alert('addPartCopy')
                if ($('body').find('.fieldPart1').length < maxGroup) {
                    var fieldHTML = '<div class="form-group fieldPart1">' + $(".fieldPart1Copy").html() +
                        '</div>';
                    $('body').find('.fieldPart1:last').after(fieldHTML);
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
