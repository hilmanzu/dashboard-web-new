@extends('include/admin-header', ['activePage' => 'lngSupplyProjection'])
@section('container')
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
<div class="layout-page">
    {{-- @include('include.flash-message') --}}
    <div class="content-wrapper">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1" style="background-color: white">
                <h5>Tambah Pasokan</h5>
                <button id="btncancel" type="button" class="btn-close"></button>
            </div>
            <div class="container-xxl flex-grow-1 container-p-y">
                <!-- Ajax Sourced Server-side -->
                <div class="card mb-4">
                    <h5 class="card-header">Informasi Proyeksi Pasokan</h5>
                    <form action="{{ route('lngSupplyProjection.store') }}" method="post" id="createForm" enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label" for="cargoNumber">Nomor Kargo*</label>
                                    <input type="text" id="cargoNumber" class="form-control" placeholder="Masukkan nomor kargo" name="cargoNumber" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="estDeparture">Perkiraan Waktu Keberangkatan*</label>
                                    <div class="input-group input-group-merge">
                                        <input type="text" class="form-control flatpickr-validation" placeholder="YYYY-MM-DD" id="estDeparture" name="estDeparture" autocomplete="off" />
                                        <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="estArrival">Perkiraan Waktu Kedatangan*</label>
                                    <div class="input-group input-group-merge">
                                        <input type="text" class="form-control flatpickr-validation" placeholder="YYYY-MM-DD" id="estArrival" name="estArrival" autocomplete="off" />
                                        <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label" for="cargoOwner">Pemilik Kargo*</label>
                                    <input type="text" list="suggestions" id="cargoOwner" class="form-control" placeholder="Masukkan pemilik kargo" name="cargoOwner" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="lngSource">Sumber LNG*</label>
                                    <input type="text" list="suggestions2" id="lngSource" class="form-control" placeholder="Masukkan sumber LNG" name="lngSource" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="lngCarrier">Pengangkut LNG*</label>
                                    <input type="text" list="suggestions3" id="lngCarrier" class="form-control" placeholder="Masukkan pengangkut LNG" name="lngCarrier" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"  for="terminal">Terminal*</label>
                                    <input type="text" list="suggestions4" id="terminal" class="form-control" placeholder="Masukkan terminal" name="terminal" autocomplete="off" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="lngNomination">Nominasi LNG (m3)*</label>
                                    <input type="number" step="any" id="lngNomination" class="form-control" placeholder="Masukkan nominasi LNG" name="lngNomination" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>

        <footer class="text-center text-white" style="background-color: white">
            <div class="d-flex justify-content-end text-center p-3">
                <button type="submit" class="btn btn-info mx-2">
                    Kirimkan
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
                        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                    </svg>
                </button>
                </form>
            </div>
        </footer>
    </div>
</div>

<div class="modal fade" id="filter" tabindex="1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="margin-top: 20%">
            <div class="modal-header">
                <h2 class="modal-title">Konfirmasi Proyeksi Pasokan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- menu --}}
                <p>Karena waktu permintaan proyeksi pasokan anda kurang dari 1 bulan, selanjutnya Anda diharapkan untuk mengisi form ship nomination</p>
            </div>
            <div class="modal-footer">
                <a class="btn btn-link" href="/lng-supply-projection">Lewati</a>
                <form action="{{ route('shipNomination.storeSupplyProjection') }}" method="post" id="storeSupplyProjection" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="LNGId" class="form-control" name="LNGId" />
                    <button type="submit" class="btn btn-primary">Isi Ship Nomination</a>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- dropdown form --}}
<datalist id="suggestions">
  @foreach ($projectiondata1 as $opt)
  <option value="{{$opt->cargo_owner}}">
  @endforeach
</datalist>

<datalist id="suggestions2">
  @foreach ($projectiondata2 as $opt)
  <option value="{{$opt->lng_source}}">
  @endforeach
</datalist>

<datalist id="suggestions3">
  @foreach ($projectiondata3 as $opt)
  <option value="{{$opt->lng_carrier}}">
  @endforeach
</datalist>

<datalist id="suggestions4">
  @foreach ($projectiondata4 as $opt)
  <option value="{{$opt->terminal}}">
  @endforeach
</datalist>


@endsection
@section('javascript')
@if(Session::has('open_modal'))
<script>
    $(function() {
        $("#LNGId").val(`{{Session::get('lng_id')}}`);
        $('#filter').modal('show');
    });
</script>
@endif
<script>
    $("#btncancel").click(function() {
        window.location = `/lng-supply-projection/`
    });

    $(document).ready(function() {
        $.validator.setDefaults({
            submitHandler: function(form) {
                form.submit();
            },
        });

        $("#createForm").validate({
            ignore: [],
            rules: {
                cargoNumber: {
                    required: true,
                },
                estDeparture: {
                    required: true,
                },
                estArrival: {
                    required: true,
                },
                cargoOwner: {
                    required: true,
                },
                lngSource: {
                    required: true,
                },
                lngCarrier: {
                    required: true,
                },
                terminal: {
                    required: true,
                },
                lngNomination: {
                    required: true,
                    number: true,
                }
            },
            messages: {
                cargoNumber: {
                    required: "Form ini tidak boleh kosong"
                },
                estDeparture: {
                    required: "Form ini tidak boleh kosong"
                },
                estArrival: {
                    required: "Form ini tidak boleh kosong"
                },
                cargoOwner: {
                    required: "Form ini tidak boleh kosong"
                },
                lngSource: {
                    required: "Form ini tidak boleh kosong"
                },
                lngCarrier: {
                    required: "Form ini tidak boleh kosong"
                },
                terminal: {
                    required: "Form ini tidak boleh kosong"
                },
                lngNomination: {
                  required: "Form ini tidak boleh kosong",
                  number: "Harus input angka"
                }
            },
            errorElement: "span",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                element.closest(".form-group").append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass("is-invalid");
            },
        });
    });


</script>
@endsection
