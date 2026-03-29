@extends('include/admin-header', ['activePage' => 'lngSupplyProjection'])
@section('container')
<div class="layout-page">
    @include('include.flash-message')
    <div class="content-wrapper">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1" style="background-color: white">
                <h5>Edit Pasokan</h5>
                <button id="btnclose" type="button" class="btn-close"></button>
            </div>
            <div class="container-xxl flex-grow-1 container-p-y">
                <!-- Ajax Sourced Server-side -->
                <div class="card mb-4">
                    <h5 class="card-header">Informasi Proyeksi Pasokan</h5>
                    <form action="{{ route('lngSupplyProjection.update', $lngSupplyProjection->id) }}" method="post" id="storeLNG" enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                        {{ method_field('PUT') }}
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label" for="cargoNumber">Nomor Kargo*</label>
                                <input type="text" id="cargoNumber" class="form-control" placeholder="Masukkan nomor kargo" name="cargoNumber" required value="{{ old('cargo_number') ?? ($lngSupplyProjection->cargo_number ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="flatpickr-date">Perkiraan Waktu Keberangkatan*</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date" name="estDeparture" required value="{{ old('est_departure') ?? ($lngSupplyProjection->est_departure ?? '') }}" />
                                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                    <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="flatpickr-date2">Perkiraan Waktu Kedatangan*</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date2" name="estArrival" required value="{{ old('est_arrival') ?? ($lngSupplyProjection->est_arrival ?? '') }}" />
                                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                    <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label" for="cargoOwner">Pemilik Kargo*</label>
                                <input type="text" id="cargoOwner" class="form-control" placeholder="Masukkan pemilik kargo" name="cargoOwner" required value="{{ old('cargo_owner') ?? ($lngSupplyProjection->cargo_owner ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="lngSource">Sumber LNG*</label>
                                <input type="text" id="lngSource" class="form-control" placeholder="Masukkan pemilik kargo" name="lngSource" required value="{{ old('lng_source') ?? ($lngSupplyProjection->lng_source ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="lngCarrier">Pengangkut LNG*</label>
                                <input type="text" id="lngCarrier" class="form-control" placeholder="Masukkan pemilik kargo" name="lngCarrier" required value="{{ old('lng_carrier') ?? ($lngSupplyProjection->lng_carrier ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="terminal">Terminal*</label>
                                <input type="text" id="terminal" class="form-control" placeholder="Masukkan pemilik kargo" name="terminal" required value="{{ old('terminal') ?? ($lngSupplyProjection->terminal ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="lngNomination">Nominasi LNG*</label>
                                <input type="text" id="lngNomination" class="form-control" placeholder="Masukkan pemilik kargo" name="lngNomination" required value="{{ old('lng_nominated') ?? ($lngSupplyProjection->lng_nominated ?? '') }}" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <footer class="text-center text-white" style="background-color: white">
            <div class="d-flex justify-content-end text-center p-3">
                <button id="btnclose1" type="button" class="btn btn-secondary">
                    Batalkan
                </button>
                <button type="submit" form="storeLNG" class="btn btn-info mx-2" value="Update">
                    Simpan dan Kirim <i class="fas fa-save" style="margin-left: 10px;"></i>
                </button>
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
                <a class="btn btn-link" data-bs-dismiss="modal">Lewati</a>
                <a href="{{route ('shipNomination.createSupplyProjection')}}" class="btn btn-primary">Isi Ship Nomination</a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
@if(Session::has('open_modal') && is_null($lngSupplyProjection->ship_nomination_id))
<script>
    $(function() {
        $('#filter').modal('show');
    });
</script>
@endif
<script type="text/javascript">
    $("#btnclose").click(function() {
        window.location = `/lng-supply-projection/`
    });
    $("#btnclose1").click(function() {
        window.location = `/lng-supply-projection/`
    });
</script>
@endsection