@extends('include/admin-header', ['activePage' => 'lngSupplyProjection'])
@section('container')
<div class="layout-page">
    @include('include.flash-message')
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center p-4 mb-4" style="background-color: white">
            <h5>Detail Ship Nomination</h5>
            <button id="btnclose" type="button" class="btn-close"></button>
        </div>
        <div class="mb-3 container" style="background-color: white; padding: 24px;border-radius: 20px">
            <!-- Personal Info -->
            <h5>Informasi Proyeksi Pasokan</h5>
            {{-- col 1 --}}
            <div class="d-flex flex-row justify-content-between" style="border-color: #DFDFE3">
                <div class="card" style="width: 33%">
                    <div class="card-body">
                        <h6 class="card-title">REALISASI PASOKAN</h6>
                        <p class="card-text" id="realization"></p>
                    </div>
                </div>
                <div class="card" style="width: 33%">
                    <div class="card-body">
                        <h6 class="card-title">STATUS ADMINISTRASI</h6>
                        <div class="d-flex flex-row  align-items-center">
                            @if ($lngSupplyProjections->administration_status == "info")
                                <span class='badge bg-secondary' style='width:150px'>Info</span>
                            @elseif ($lngSupplyProjections->administration_status == "nominated")
                                <span class='badge bg-warning' style='width:150px'>Nominated</span>
                            @elseif ($lngSupplyProjections->administration_status == "sscs_in_progress")
                                <span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span>
                            @elseif ($lngSupplyProjections->administration_status == "sscs_completed")
                                <span class='badge bg-info' style='width:150px'>SSCS (Completed)</span>
                            @elseif ($lngSupplyProjections->administration_status == "completed")
                                <span class='badge bg-success' style='width:150px'>Completed</span>
                            @elseif ($lngSupplyProjections->administration_status == "cancelled")
                                <span class='badge bg-danger' style='width:150px'>Cancelled</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card" style="width: 33%">
                    <div class="card-body">
                        <h6 class="card-title">STATUS OPERASIONAL</h6>
                        <div class="d-flex flex-row  align-items-center">
                            @if ($lngSupplyProjections->operational_status == "unloading_process")
                                <span class='badge badge-dot bg-primary me-1'></span> Unloading Process
                            @elseif ($lngSupplyProjections->operational_status == "completed")
                                <span class='badge badge-dot bg-success me-1'></span> Success
                            @elseif ($lngSupplyProjections->operational_status == "pending")
                                <span class='badge badge-dot bg-black me-1'></span> Pending
                            @elseif ($lngSupplyProjections->operational_status == "cancelled")
                                <span class='badge badge-dot bg-danger me-1'></span> Cancelled
                            @elseif ($lngSupplyProjections->operational_status == "sail_to_terminal")
                                <span class='badge badge-dot bg-warning me-1'></span> Sail to Terminal
                            @elseif ($lngSupplyProjections->operational_status == null)
                                <span class='badge badge-dot bg-secondary me-1'></span> Not Started
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{-- col 2 --}}
            <div class="col-md-12 my-3">
                <div class="accordion-collapse collapse show">
                    <div>
                        <div class="row g-3">
                            <div class="col-md-6 py-3">
                                <label>No. Kargo</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->cargo_number }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Waktu Tersisa</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->time_left }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Perkiraan Waktu Keberangkatan</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->est_departure }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Perkiraan Waktu Kedatangan</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->est_arrival }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Pemilik Kargo</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->cargo_owner }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Sumber LNG</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->lng_source }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Pengangkut LNG</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->lng_carrier }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Terminal</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3">{{ $lngSupplyProjections->terminal }}</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label>Nominasi LNG</label>
                            </div>
                            <div class="col-md-6 py-3">
                                <label class="ml-3" id="nominated-lng"></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="text-center text-white" style="background-color: white">
            <div class="d-flex justify-content-end text-center p-3">
                <a href=" {{ route('lngSupplyProjection.edit', $lngSupplyProjections->id) }} " class="btn btn-secondary">
                    Edit<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="-4 0 20 20">
                        <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                    </svg>
                </a>
                <div class="mx-2">
                    <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                            <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                        </svg>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('lngSupplyProjection.download', $lngSupplyProjections->id)}}">Download</a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>
    <!--/ Content -->
    @endsection

    @section('javascript')
    <script type="text/javascript">
        $("#btnclose").click(function() {
            window.location = `/lng-supply-projection/`
        });
        $("#nominated-lng").html(new Intl.NumberFormat("id-ID").format({{$lngSupplyProjections->lng_nominated}})); 
        $("#realization").html(new Intl.NumberFormat("id-ID").format({{$lngSupplyProjections->realization}})); 
        
    </script>
    @endsection