@extends('include/admin-header', ['activePage' => 'dashboard'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar',['module'=>'Dashboard'])
        @include('include.flash-message')

        <style>
            .iconClass {
                position: relative;
                left: -20px;
            }

            .iconClass p {
                position: absolute;
                top: -10px;
                right: -10px;
                display: block;
                border-radius: 20px;
                background-color: red;
                align-self: center;
                color: white;
                font-size: 12px;
                padding: 2px;
            }

            .username, .usertype {
                font-weight: 600;
            }

            .username {
                font-size: 18px;
                line-height: 24px;
            }

            .usertype {
                font-size: 15px;
                line-height: 22px;
            }

            .division {
                font-weight: 400;
                font-size: 13px;
                line-height: 20px;
            }

            .lng-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 30px;
                margin-right: 16px;
                width: 42px;
                height: 42px;
            }
            .lng-icon.highlight-icon .ti{
              font-size: 2.5em;
            }

            .lng-title {
                font-weight: 400;
                font-size: 13px;
                line-height: 20px;
            }

            .lng-value {
                font-weight: 600;
                font-size: 18px;
                line-height: 24px;
            }

            .card {
                min-height: 210px;
            }

            .card-header .card-title {
                font-weight: 600;
                font-size: 18px;
                line-height: 24px;
            }
            #sts-chart {
              height: 400px!important;
            }

            table th {
              white-space: nowrap;
            }
        </style>
        <div class="mt-5 mx-4">
            <div class="row mb-4">
                @if(is_null(Auth::user()->signature) && Auth::user()->userInfo->type == 1)
                  <div class="col-12">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                      <span class="alert-icon text-warning me-2">
                        <i class="ti ti-bell ti-xs"></i>
                      </span>
                      <div class="d-flex align-items-center justify-content-between flex-grow-1">
                        Anda dimohon untuk upload tandatangan di pengaturan akun terlebih dahulu.
                        <a class="btn btn-outline-warning" href="{{route('account.index')}}">Upload Tandatangan</a>
                      </div>
                    </div>
                  </div>
                @endif
                <div class="col">
                    <div class="card">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="d-flex flex-column justify-content-center align-items-center">
                                    <div class="avatar mb-2">
                                        <img 
                                        src="{{auth()->user()->profile_picture != null ? asset('storage/profile/'.auth()->user()->profile_picture) : asset('images/user-placeholder.png') }}"  
                                            alt="avatar" width="32"
                                            style="border-radius:50%"
                                            height="32"/>
                                    </div>
                                        <div class="d-flex flex-column justify-content-center align-items-center mb-2">
                                            <p class="card-text m-0 username">{{ auth()->user()->name }}</p>
                                            @if(!auth()->user()->isAdmin())
                                                <p class="text-muted m-0 usertype">{{ $type  }}</p>
                                                <p class="text-muted m-0 division">{{ $division }} - {{ $duty }}</p>
                                            @endif
                                        </div>
                                        @if(!auth()->user()->isAdmin())
                                            <a href="/account" class="btn btn-info">Pengaturan Akun</a>
                                        @else
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(Auth::user()->can('survey.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                  <h4 class="card-title">Survey Kepuasan Pelanggan</h4>
                              </div>
                              <div class="card-body">
                                  <div class="row">
                                      <div class="col-6">
                                          <div class="d-flex mb-3">
                                              <div class="lng-icon" style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                                  1
                                              </div>
                                              <div class="d-flex flex-column">
                                                  <p class="text-muted m-0 lng-title">Semester 1</p>
                                                  <p class="m-0 lng-value">
                                                      {{$surveySummary['semester_1'] != 0 ? number_format((float)$surveySummary['semester_1'], 2, '.', '') : '-'}}
                                                  </p>
                                              </div>
                                          </div>
                                          <div class="d-flex">
                                              <div class="lng-icon" style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
                                                  2
                                              </div>
                                              <div class="d-flex flex-column">
                                                  <p class="text-muted m-0 lng-title">Semester 2</p>
                                                  <p class="m-0 lng-value">{{number_format((float)$surveySummary['semester_2'], 2, '.', '')}}</p>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="col-6">
                                          <div class="d-flex align-items-center justify-content-center">
                                              <div class="lng-icon highlight-icon" style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                                  <i class="ti ti-clipboard-text"></i>
                                              </div>
                                              <div class="d-flex flex-column">
                                                  <h2 class="text-muted m-0">Total</h2>
                                                  <h2 class="m-0">{{number_format((float)$surveySummary['total'], 2, '.', '')}}</h2>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
                @if(Auth::user()->can('keluhan.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                  <h4 class="card-title">Keluhan Pelanggan</h4>
                              </div>
                              <div class="card-body">
                                  <div class="d-flex flex-column">
                                      <div class="d-flex mb-3">
                                          <div class="lng-icon" style="color: #EA5455; background: rgba(234, 84, 85, 0.08);">
                                              <i class="ti ti-inbox"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0 lng-title">Aktif</p>
                                              <p class="m-0 lng-value" id="keluhan-aktif">-</p>
                                          </div>
                                      </div>
                                      <div class="d-flex">
                                          <div class="lng-icon" style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                              <i class="ti ti-mail-forward"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0 lng-title">Selesai</p>
                                              <p class="m-0 lng-value" id="keluhan-selesai">-</p>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
            </div>
            <div class="row mb-4">
               @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                    <div class="card">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-header">
                                <h4 class="card-title">
                                    Penerimaan LNG
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column">
                                    <div class="d-flex mb-3">
                                        <div class="lng-icon" style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                            <i class="ti ti-chart-bar"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="text-muted m-0 lng-title">Tahun {{date('Y')}} (m³)</p>
                                            <p class="m-0 lng-value"id="lng-current">-</p>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="lng-icon" style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
                                            <i class="ti ti-device-desktop-analytics"></i>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="text-muted m-0 lng-title">Total (m³)</p>
                                            <p class="m-0 lng-value"id="lng-total">-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                @endif
                @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                  <h4 class="card-title">
                                      Penyaluran Gas
                                  </h4>
                              </div>
                              <div class="card-body">
                                  <div class="d-flex flex-column">
                                      <div class="d-flex mb-3">
                                          <div class="lng-icon" style="color: #EA5455; background: rgba(234, 84, 85, 0.08);">
                                              <i class="ti ti-ship"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0 lng-title">Tahun {{date('Y')}} (MMBTU)</p>
                                              <p class="m-0 lng-value" id="energy_delivery_current">-</p>
                                          </div>
                                      </div>
                                      <div class="d-flex">
                                          <div class="lng-icon" style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                              <i class="ti ti-device-desktop-analytics"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0 lng-title">Total (MMBTU)</p>
                                              <p class="m-0 lng-value" id="energy_delivery_total">-</p>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
                @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                  <h4 class="card-title">
                                      Boil of Gas (BoG)
                                  </h4>
                              </div>
                              <div class="card-body">
                                  <div class="d-flex flex-column">
                                      <div class="d-flex mb-3">
                                          <div class="lng-icon" style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                              <i class="ti ti-calendar"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0" id="bog-title">BOG Terakhir {{date('d F Y')}} (%)</p>
                                              <p class="m-0 lng-value" id="bog_daily">-</p>
                                          </div>
                                      </div>
                                      <div class="d-flex">
                                          <div class="lng-icon" style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
                                              <i class="ti ti-calendar-event"></i>
                                          </div>
                                          <div class="d-flex flex-column">
                                              <p class="text-muted m-0">Bulan {{date('F')}} (%)</p>
                                              <p class="m-0 lng-value" id="bog_monthly">-</p>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
            </div>
            <div class="row mb-4">
                @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                <div class="row">
                                  <div class="col-6 d-flex align-items-center justify-content-start">
                                    <h4 class="card-title m-0">Penerimaan LNG (m³)</h4>
                                  </div>
                                  <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                    <label class="mx-3">Tahun</label>
                                    <select id="lng-year" class="form-control">
                                      @for($i = date('Y'); $i >= $lng_first_year; $i--)
                                        <option value="{{$i}}">{{$i}}</option>
                                      @endfor
                                    </select>
                                  </div>
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="container-fluid">
                                  <div class="row align-items-center justify-content-end">
                                    <div class="col-12">
                                      <div id="lng-chart"></div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
                @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                  <div class="col">
                      <div class="card">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-header">
                                  <div class="row">
                                    <div class="col-6 d-flex align-items-center justify-content-start">
                                      <h4 class="card-title m-0">Penyaluran Gas (MMBTUD)</h4>
                                    </div>
                                    <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                      <label class="mx-3">Tahun</label>
                                      <select id="energy-year" class="form-control">
                                        @for($i = date('Y'); $i >= $energy_first_year; $i--)
                                          <option value="{{$i}}">{{$i}}</option>
                                        @endfor
                                      </select>
                                    </div>
                                  </div>
                              </div>
                              <div class="card-body">
                                <div class="container-fluid">
                                  <div class="row align-items-center justify-content-end">
                                    <div class="col-12">
                                      <div id="energy-chart"></div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                          </div>
                      </div>
                  </div>
                @endif
            </div>
            @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('shipNomination.index') || Auth::user()->userInfo->type == 1)
              <div class="row mb-4">
                  <div class="col-12">
                      <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Data Statistik</h4>
                        </div>
                        <div class="card-body">
                          <div class="container-fluid">
                            <div class="row">
                              <div class="col-12">
                                <ul class="nav nav-tabs" id="tabTableDashboardStatistik" role="tablist">
                                  @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('shipNomination.index') || Auth::user()->userInfo->type == 1)
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="sts-tab" data-bs-toggle="tab" data-bs-target="#sts-chart-card" type="button" role="tab" aria-controls="sts" aria-selected="true">Jumlah STS</button>
                                    </li>
                                  @endif
                                  @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="bog-tab" data-bs-toggle="tab" data-bs-target="#bog-chart-card" type="button" role="tab" aria-controls="bog" aria-selected="false">Boil of Gas (BoG)</button>
                                  </li>
                                  @endif
                                </ul>
                              </div>
                            </div>
                            <div class="tab-content p-0 pt-3" id="contentTabTableDashboardStatistik">
                              @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('shipNomination.index') || Auth::user()->userInfo->type == 1)
                                <div class="tab-pane fade" id="sts-chart-card" role="tabpanel" aria-labelledby="sts-tab">
                                  <div class="row align-items-center justify-content-end">
                                    <div class="col-10">
                                      <h5 class="card-title">Jumlah Statistik</h5>
                                    </div>
                                    <div class="col-2 d-flex align-items-center justify-content-end flex-row">
                                        <label class="mx-3">Tahun</label>
                                        <select id="sts-year" class="form-control">
                                          @for($i = date('Y'); $i >= $lng_first_year; $i--)
                                            <option value="{{$i}}">{{$i}}</option>
                                          @endfor
                                        </select>
                                      </div>
                                    <div class="col-12">
                                      <div id="sts-chart"></div>
                                    </div>
                                  </div>
                                </div>
                              @endif
                              @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
                                <div class="tab-pane fade" id="bog-chart-card" role="tabpanel" aria-labelledby="bog-tab">
                                  <div class="row align-items-center justify-content-end">
                                    <div class="col-10">
                                      <h5 class="card-title">Boil of Gas (%)</h5>
                                    </div>
                                    <div class="col-2 d-flex align-items-center justify-content-end flex-row">
                                      <label class="mx-3">Tahun</label>
                                      <select id="bog-year" class="form-control">
                                        @for($i = date('Y'); $i >= $bog_first_year; $i--)
                                          <option value="{{$i}}">{{$i}}</option>
                                        @endfor
                                      </select>
                                    </div>
                                    <div class="col-12">
                                      <div id="bog-chart"></div>
                                    </div>
                                  </div>
                                </div>
                              @endif
                            </div>
                          </div>
                        </div>
                      </div>
                  </div>
              </div>
            @endif
            @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('laytimeDemurrage.index') || Auth::user()->can('administration.index'))
              <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                          <h4 class="card-title">Rangkuman Laporan</h4>
                      </div>
                      <div class="card-body">
                        <div class="container-fluid">
                          <div class="row">
                            <div class="col-12">
                              <ul class="nav nav-tabs" id="tabTableDashboard" role="tablist">
                                @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || ((Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4))) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="proyeksi-tab" data-bs-toggle="tab" data-bs-target="#proyeksi-table-card" type="button" role="tab" aria-controls="proyeksi" aria-selected="true">Proyeksi Pasokan</button>
                                  </li>
                                @endif
                                @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('laytimeDemurrage.index')) || ((Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 6))) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="laytime-tab" data-bs-toggle="tab" data-bs-target="#laytime-table-card" type="button" role="tab" aria-controls="laytime" aria-selected="true">Laytime & Demurage</button>
                                  </li>
                                @endif
                                @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || ((Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4))) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="nominasi-tab" data-bs-toggle="tab" data-bs-target="#nominasi-table-card" type="button" role="tab" aria-controls="proyeksi" aria-selected="true">Nominasi LNG</button>
                                  </li>
                                @endif
                                @if((Auth::user()->can('administration.index') && Auth::user()->userInfo->type == 1) || Auth::user()->userInfo->type == 3)
                                  <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="administrasi-tab" data-bs-toggle="tab" data-bs-target="#administrasi-table-card" type="button" role="tab" aria-controls="administrasi" aria-selected="true">Administrasi Kontrak</button>
                                  </li>
                                @endif
                              </ul>
                            </div>
                          </div>
                          <div class="tab-content p-0" id="contentTabTableDashboard">
                            @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || (Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4)) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                              <div class="tab-pane fade" id="proyeksi-table-card" role="tabpanel" aria-labelledby="proyeksi-tab">
                                <div class="row align-items-center justify-content-end">
                                  <div class="col-12">
                                    <table id="lngSupplyProjection" class="table table-striped">
                                        <thead>
                                          <tr>
                                            <th>NO</th>
                                            <th>PEMILIK KARGO</th>
                                            <th>ETD</th>
                                            <th>ETA</th>
                                            <th>SUMBER LNG</th>
                                            <th>PENGANGKUT LNG</th>
                                            <th>TERMINAL</th>
                                            <th>RENCANA</th>
                                            <th>REALISASI</th>
                                            <th>WAKTU TERSISA</th>
                                            <th>STATUS</th>
                                          </tr>
                                        </thead>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            @endif
                            @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('laytimeDemurrage.index')) || (Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || (Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 6)) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                              <div class="tab-pane fade" id="laytime-table-card" role="tabpanel" aria-labelledby="administrasi-tab">
                                <div class="row align-items-center justify-content-end">
                                  <div class="col-12">
                                    <table id="laytimeDemurrage" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>PEMILIK KARGO</th>
                                                <th>SUMBER KARGO</th>
                                                <th>KAPAL</th>
                                                <th>TANGGAL KEGIATAN STS</th>
                                                <th>KONDISI TANGKI</th>
                                                <th>GROSS VOLUME</th>
                                                <th>NET ENERGY MMBTU</th>
                                                <th>IZINKAN LAYTIME</th>
                                                <th>DEMURRAGE</th>
                                            </tr>
                                        </thead>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            @endif
                            @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || (Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4)) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
                              <div class="tab-pane fade" id="nominasi-table-card" role="tabpanel" aria-labelledby="nominasi-tab">
                                <div class="row align-items-center justify-content-end">
                                  <div class="col-12">
                                    <table id="lngNomination" class="table table-striped">
                                        <thead>
                                            <tr>
                                              <th>NO</th>
                                              <th>NAMA KLIEN</th>
                                              <th>WAKTU DITERIMA</th>
                                              <th>TANGGAL PENYALURAN</th>
                                              <th>TUA (BBTUD)</th>
                                              <th>PGN (BBTUD)</th>
                                              <th>TOTAL (BBTUD)</th>
                                              <th>KONFIRMASI (BBTUD)</th>
                                              <th>GHV (BTU/SCF)</th>
                                              <th>TUA (MMSCFD)</th>
                                              <th>PGN (MMSCFD)</th>
                                              <th>TOTAL (MMSCFD)</th>
                                              <th>KETERSEDIAAN (MMSCFD)</th>
                                              <th>STATUS</th>
                                          </tr>
                                        </thead>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            @endif
                            @if((Auth::user()->can('administration.index') && Auth::user()->userInfo->type == 1) || Auth::user()->userInfo->type == 3)
                              <div class="tab-pane fade" id="administrasi-table-card" role="tabpanel" aria-labelledby="administrasi-tab">
                                <div class="row align-items-center justify-content-end">
                                  <div class="col-12">
                                    <table id="administrationContract" class="table table-striped">
                                      <thead>
                                        <tr>
                                          <th>NO</th>
                                          <th>NAMA KONTRAK</th>
                                          <th>NAMA MITRA</th>
                                          <th>KATEGORI</th>
                                          <th>TANGGAL MULAI</th>
                                          <th>TANGGAL SELESAI</th>
                                          <th>ADENDUM</th>
                                          <th>STATUS</th>
                                        </tr>
                                      </thead>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
            @endif
        </div>
    </div>
@endsection
@section('javascript')
  <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js')}}"></script>
  <script type="text/javascript">
    $(function(){
      $("#tabTableDashboard .nav-item:first-child button").trigger('click');
      $("#tabTableDashboardStatistik .nav-item:first-child button").trigger('click');
      moment.locale('id');

      @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
        get_bog_chart();
        get_energy_chart();

        $("#bog-year").on('change', function(){
          bogChart.updateSeries([])
          get_bog_chart();
        })
        $("#energy-year").on('change', function(){
          energyChart.updateSeries([])
          get_energy_chart();
        })


        var bogOptions = {
          chart: {
            type: 'bar',
            height: '400px',
          },
          series: [],
          noData: {
            text: 'Loading...'
          },
          dataLabels: {
            enabled: false
          },
          tooltip: {
            custom: function({series, seriesIndex, dataPointIndex, w}) {
              var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
              return `
                <div style="padding: 1em">
                <table>
                  <tr>
                    <td><strong>Min</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${data.min}</td>
                  </tr>
                  <tr>
                    <td><strong>Max</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${data.max}</td>
                  </tr>
                  <tr>
                    <td><strong>Avg</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${data.mean}</td>
                  </tr>
                </table>
              `;
            }
          }
        };
        var bogChart = new ApexCharts(document.querySelector("#bog-chart"), bogOptions);
        bogChart.render();


        var energyOptions = {
          chart: {
            type: 'bar',
            height: '400px',
          },
          plotOptions: {
            bar: {
              dataLabels: {
                orientation: 'vertical',
                position: 'center' // bottom/center/top
              }
            }
          },
          dataLabels: {
            enabled: false
          },
          yaxis: [
            {
              labels: {
                formatter: function(val) {
                  return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                }
              }
            }
          ],
          series: [],
          noData: {
            text: 'Loading...'
          },
          tooltip: {
            custom: function({series, seriesIndex, dataPointIndex, w}) {
              var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
              return `
              
              <div style="padding: 1em">
                <table>
                <tr>
                  <td><strong>Total</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.value}</td>
                </tr>
                <tr>
                  <td><strong>Min</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.min}</td>
                </tr>
                <tr>
                  <td><strong>Max</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.max}</td>
                </tr>
                <tr>
                  <td><strong>Avg</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.mean}</td>
                </tr>
              </table>
              </div>`;
            }
          }
        };
        var energyChart = new ApexCharts(document.querySelector("#energy-chart"), energyOptions);
        energyChart.render();

        $.ajax({
          url: `{{route('dashboard.bog')}}`,
          success: function(resp){
            $("#bog_daily").html( `${resp.bog_daily}`);
            $("#bog_monthly").html(`${resp.bog_monthly}`);
            $("#bog-title").html( `BOG Terakhir ${moment(resp.bog_date).format('LL')} (%)`);

            
          },
          error: function(err){
            alert(err.responseJSON.message);
          }
        })

        $.ajax({
          url: `{{route('dashboard.energy_delivery')}}`,
          success: function(resp){
            $("#energy_delivery_current").html(`${resp.current_year}`);
            $("#energy_delivery_total").html(`${resp.all_data}`);
          },
          error: function(err){
            alert(err.responseJSON.message);
          }
        })

        function get_bog_chart(){
          const bog_year = $("#bog-year").val();

          $.ajax({
            url: `{{route('dashboard.bog_chart')}}`,
            type: 'post',
            data: {
              "_token": `{{csrf_token()}}`,
              "year": bog_year
            },
            success: function(resp){
              bogChart.updateSeries([{
                  data: resp
              }])
            },
            error: function(err){
              alert(err.responseJSON.message);
            }
          })
        }

        function get_energy_chart(){
          const energy_year = $("#energy-year").val();

          $.ajax({
            url: `{{route('dashboard.energy_chart')}}`,
            type: 'post',
            data: {
              "_token": `{{csrf_token()}}`,
              "year": energy_year
            },
            success: function(resp){
              energyChart.updateSeries([{
                  data: resp
              }])
            },
            error: function(err){
              alert(err.responseJSON.message);
            }
          })
        }
      @endif

      @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->can('shipNomination.index') || Auth::user()->userInfo->type == 1)
        get_lng_sts_chart();
        $("#sts-year").on('change', function(){
          lngChart.updateSeries([])
          get_lng_chart();
        })
        var stsOptions = {
          chart: {
            type: 'bar',
            height: '400px',
          },
          series: [],
          noData: {
            text: 'Loading...'
          },
          dataLabels: {
            enabled: false
          },
          yaxis: [
            {
              labels: {
                formatter: function(val) {
                  return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                }
              }
            }
          ],
          tooltip: {
            custom: function({series, seriesIndex, dataPointIndex, w}) {
              var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
              return `<div style="padding: 1em">${data.y}</div>`;
            }
          }
        };
        var stsChart = new ApexCharts(document.querySelector("#sts-chart"), stsOptions);
        stsChart.render();

        function get_lng_sts_chart(){
          const sts_year = $("#sts-year").val();

          $.ajax({
            url: `{{route('dashboard.get_sts_chart')}}`,
            type: 'post',
            data: {
              "_token": `{{csrf_token()}}`,
              "year": sts_year
            },
            success: function(resp){
              stsChart.updateSeries([{
                  data: resp
              }])
            },
            error: function(err){
              alert(err.responseJSON.message);
            }
          })
        }
      @endif



      @if(Auth::user()->can('lngSupplyProjection.index') || Auth::user()->userInfo->type == 1)
        get_lng_chart();

        $("#lng-year").on('change', function(){
          lngChart.updateSeries([])
          get_lng_chart();
        })
        
        var lngOptions = {
          chart: {
            type: 'bar',
            height: '400px',
          },
          plotOptions: {
            bar: {
              dataLabels: {
                orientation: 'vertical',
                position: 'center' // bottom/center/top
              }
            }
          },
          dataLabels: {
            enabled: false
          },
          series: [],
          noData: {
            text: 'Loading...'
          },
          yaxis: [
            {
              labels: {
                formatter: function(val) {
                  return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                }
              }
            }
          ],
          tooltip: {
            custom: function({series, seriesIndex, dataPointIndex, w}) {
              var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
              return `
                <div style="padding: 1em">
                <table>
                  <tr>
                    <td><strong>Total</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.y)}</td>
                  </tr>
                  <tr>
                    <td><strong>Min</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.min)}</td>
                  </tr>
                  <tr>
                    <td><strong>Max</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.max)}</td>
                  </tr>
                  <tr>
                    <td><strong>Avg</strong></td>
                    <td>:</td>
                    <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.mean)}</td>
                  </tr>
                </table>
              `;
            }
          }
        };
        var lngChart = new ApexCharts(document.querySelector("#lng-chart"), lngOptions);
        lngChart.render();

        $.ajax({
          url: `{{route('dashboard.lng_supply')}}`,
          success: function(resp){
            $("#lng-current").html(`${resp.current_year ? resp.current_year : '-' }`);
            $("#lng-total").html(`${resp.all_data ? resp.all_data : '-' }`);
          },
          error: function(err){
            alert(err.responseJSON.message);
          }
        })

        function get_lng_chart(){
          const lng_year = $("#lng-year").val();

          $.ajax({
            url: `{{route('dashboard.lng_supply_chart')}}`,
            type: 'post',
            data: {
              "_token": `{{csrf_token()}}`,
              "year": lng_year
            },
            success: function(resp){
              lngChart.updateSeries([{
                  data: resp
              }])
            },
            error: function(err){
              alert(err.responseJSON.message);
            }
          })
        }
      @endif


      @if(Auth::user()->can('keluhan.index') || Auth::user()->userInfo->type == 1)
        $.ajax({
          url: `{{route('dashboard.keluhan_pelanggan')}}`,
          success: function(resp){
            $("#keluhan-aktif").html(resp.open);
            $("#keluhan-selesai").html(resp.closed);
          },
          error: function(err){
            alert(err.responseJSON.message);
          }
        })
      @endif

      @if((Auth::user()->can('administration.index') && Auth::user()->userInfo->type == 1) || Auth::user()->userInfo->type == 3)
        $('#administrationContract').DataTable({
          scrollX: true,
          scrollCollapse: true,
          fixedColumns: {
              left: 0,
              right: 2
          },
          searching: true,
          paging: true,
          processing: true,
          serverSide: true,
          ajax: "{!! route('administration.index') !!}",
          columns: [{
              data: null,
              sortable: false,
              render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1
              }
            },
            {
              data: 'contract_name',
              name: 'contract_name',
            },
            {
              data: 'mitra_name',
              name: 'mitra_name'
            },
            {
              data: 'category_name',
              name: 'category_name'
            },
            {
              data: function(data){
                return moment(data.start_date).format('LL')
              },
              name: 'start_date'
            },
            {
              data: function(data){
                return moment(data.end_date).format('LL')
              },
              name: 'end_date'
            },
            {
              data: function(data){
                return data.addendums_count > 0 ? `${data.addendums_count} Adendum` : `-`;
              },
              name: 'addendums_count'
            },
            {
              data: 'status',
              name: 'status'
            },
            {
              data: 'created_at',
              name: 'created_at',
              visible: false,
              searchable: false
            }
          ],
          order:[[8, 'desc']],
          lengthMenu: [
            [5, 10, 25, 50],
            [5, 10, 25, 50],
          ],
        })
      @endif

      @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('lngSupplyProjection.index')) || (Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4)) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
        $('#lngSupplyProjection').DataTable({
          scrollX: true,
          width: '100%',
          scrollCollapse: true,
          fixedColumns:   {
            right: 2
          },
          searching: true,
          paging: true,
          processing: true,
          serverSide: true,
          ajax: "{!! route('lngSupplyProjection.index') !!}",
          columns: [{
                  data: null,
                  sortable: false,
                  render: function(data, type, row, meta) {
                      return meta.row + meta.settings._iDisplayStart + 1
                  }
              },
              {
                  data: 'cargo_owner_format',
                  name: 'cargo_owner_format',
              },
              {
                  data: function(data){
                    return moment(data.est_departure).format('LL')
                  },
                  name: 'est_departure'
              },
              {
                  data: function(data){
                    return moment(data.est_arrival).format('LL')
                  },
                  name: 'est_arrival'
              },
              {
                  data: 'lng_source',
                  name: 'lng_source'
              },
              {
                  data: 'lng_carrier',
                  name: 'lng_carrier'
              },
              {
                  data: 'terminal',
                  name: 'terminal'
              },
              {
                  data: 'lng_nominated',
                  name: 'lng_nominated'
              },
              {
                  data: 'realization',
                  name: 'realization'
              },
              {
                  data: 'time_left',
                  name: 'time_left',
              },
              {
                  data: 'raw_status',
                  name: 'raw_status'
              },
              {
                data: 'created_at',
                name: 'created_at',
                visible: false,
                searchable: false
              }
          ],
          order: [[11, 'desc']],
          lengthMenu: [
            [5, 10, 25, 50],
            [5, 10, 25, 50],
          ],
        })
        $('#lngNomination').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                left: 0,
                right: 2
            },
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            ajax: "{!! route('lngNomination.index') !!}",
            order:[[2, 'desc']],
            columns: [
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1
                    }
                },
                {
                    data: 'client_name',
                    name: 'client_name',
                },
                {
                    data: function(data){
                      return moment(data.created_at).format('LL');
                    },
                    name: 'created_at',
                },
                {
                    data: function(data){
                      return moment(data.nomination_date).format('LL');
                    },
                    name: 'nomination_date',
                },
                {
                    data: 'tua_bbtud',
                    name: 'tua_bbtud',
                },
                {
                    data: 'pgn_bbtud',
                    name: 'pgn_bbtud',
                },
                {
                    data: 'total_bbtud',
                    name: 'total_bbtud',
                },
                {
                    data: 'confirmation_bbtud',
                    name: 'confirmation_bbtud',
                },
                {
                    data: 'ghv',
                    name: 'ghv',
                },
                {
                    data: 'tua_mmscfd',
                    name: 'tua_mmscfd',
                },
                {
                    data: 'pgn_mmscfd',
                    name: 'pgn_mmscfd',
                },
                {
                    data: 'total_mmscfd',
                    name: 'total_mmscfd',
                },
                {
                    data: 'availability_mmscfd',
                    name: 'availability_mmscfd',
                },
                {
                    data: 'raw_status',
                    name: 'raw_status',
                }
            ],
            lengthMenu: [
              [5, 10, 25, 50],
              [5, 10, 25, 50],
            ],
        })
      @endif

      @if((Auth::user()->userInfo->type == 2 && Auth::user()->can('laytimeDemurrage.index')) || (Auth::user()->userInfo->type == 1 && (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->division_id == 6)) || Auth::user()->userInfo->type == 3 || Auth::user()->isDirekturUtama())
        $('#laytimeDemurrage').DataTable({
          scrollX: true,
          scrollCollapse: true,
          fixedColumns:   {
            right: 2
          },
          searching: true,
          paging: true,
          processing: true,
          serverSide: true,
          ajax: "{!! route('laytimeDemurrage.index') !!}",
          autowidth: false,
          columns: [
            {
              data: null,
              sortable: false,
              render: function(data, type, row, meta) {
                  return meta.row + meta.settings._iDisplayStart + 1
              }
            },
            {
                data: 'cargo_number',
                name: 'cargo_number',
            },
            {
                data: 'cargo_owner',
                name: 'cargo_owner',
            },
            {
                data: 'ship_name',
                name: 'ship_name',
            },
            {
                data: 'sts_date',
                name: 'sts_date'
            },
            {
                data: 'tank_condition',
                name: 'tank_condition'
            },
            {
                data: 'gross_volume',
                name: 'gross_volume'
            },
            {
                data: 'net_energy',
                name: 'net_energy'
            },
            {
                data: 'allowed_time',
                name: 'allowed_time',
            },
            {
                data: 'demurrage',
                name: 'demurrage',
                defaultContent: 'Belum input'
            },
            {
                data: 'created_at',
                name: 'created_at',
                visible: false,
                searchable: false,
            },
          ],
          order: [[10, 'desc']],
          lengthMenu: [
            [5, 10, 25, 50],
            [5, 10, 25, 50],
          ],
        })
      @endif

      $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e){
        $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
      });
      
    })
  </script>
@endsection