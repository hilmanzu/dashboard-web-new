@extends('include/admin-header', ['activePage' => 'dashboard'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Dashboard'])
        @include('include.flash-message')

        <style>
            option[disabled] {
                color: white;
                background-color: gray;
            }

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

            .username,
            .usertype {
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

            .lng-icon.highlight-icon .ti {
                font-size: 2 em;
            }

            .lng-title {
                font-weight: 400;
                font-size: 13px;
                line-height: 20px;
            }

            .lng-value,
            .survey-total {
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

            .card-subtitle {
                background-clip: border-box;
                border-radius: 0.375rem;
                padding-block: 0.5rem;
                padding-inline: 1rem;
            }

            #sts-chart {
                height: 400px !important;
            }

            table th {
                white-space: nowrap;
            }
        </style>
        <div class="mt-5 mx-4">
            <div class="row mb-4">
                @if (is_null(Auth::user()->signature) && Auth::user()->isAdmin())
                    <div class="col-12">
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <span class="alert-icon text-warning me-2">
                                <i class="ti ti-bell ti-xs"></i>
                            </span>
                            <div class="d-flex align-items-center justify-content-between flex-grow-1">
                                Anda dimohon untuk upload tandatangan di pengaturan akun terlebih dahulu.
                                <a class="btn btn-outline-warning" href="{{ route('account.index') }}">Upload Tandatangan</a>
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
                                        <img src="{{ auth()->user()->profile_picture != null ? asset('storage/profile/' . auth()->user()->profile_picture) : asset('images/user-placeholder.png') }}"
                                            alt="avatar" width="32" style="border-radius:50%" height="32" />
                                    </div>
                                    <div class="d-flex flex-column justify-content-center align-items-center mb-2">
                                        <p class="card-text m-0 username">{{ auth()->user()->name }}</p>
                                        @if (!auth()->user()->isAdmin())
                                            <p class="text-muted m-0 usertype">{{ $type }}</p>
                                            <p class="text-muted m-0 division">{{ $division }} - {{ $duty }}</p>
                                        @endif
                                    </div>
                                    @if (!auth()->user()->isAdmin())
                                        <a href="/account" class="btn btn-info">Pengaturan Akun</a>
                                    @else
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if (in_array('card_survey_kepuasan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
                    <div class="col">
                        <div class="card">
                            <div class="card-content collapse show" aria-expanded="true">
                                <div class="card-header">
                                    <div class="row justify-content-between">
                                        <div class="col-6 d-flex align-items-center justify-content-start">
                                            <h4 class="card-title m-0">Kepuasan Pelanggan</h4>
                                        </div>
                                        <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                            <label class="mx-3">Tahun</label>
                                            <select id="yearDropdown" class="form-control form-select"
                                                onchange="updateYear()">
                                                @for ($i = date('Y'); $i >= date('Y') - 10; $i--)
                                                    <option value="{{ $i }}"
                                                        {{ $i == date('Y') ? 'selected' : '' }}>
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="card-body" id="kepuasanPelangganCard">
                                    <div class="row">
                                        <div class="col-5">
                                            <div class="d-flex mb-3">
                                                <div class="lng-icon"
                                                    style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                                    1
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0 lng-title">Semester 1</p>
                                                    <p class="m-0 lng-value">
                                                        {{ $surveySummary['semester_1'] != 0 ? number_format((float) $surveySummary['semester_1'], 2, '.', '') : '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="lng-icon"
                                                    style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
                                                    2
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0 lng-title">Semester 2</p>
                                                    <p class="m-0 lng-value">
                                                        {{ number_format((float) $surveySummary['semester_2'], 2, '.', '') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-7">
                                            <div class="d-flex align-items-center justify-content-start mb-3">
                                                <div class="lng-icon highlight-icon "
                                                    style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                                    <i class="ti ti-clipboard-text"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0">Total</p>
                                                    <p class="m-0 survey-total">
                                                        {{ number_format((float) $surveySummary['total'], 2, '.', '') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-start">
                                                <div class="lng-icon highlight-icon"
                                                    style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                                    <i class="ti ti-target"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0">Target Capaian</p>
                                                    <p class="m-0 survey-total">
                                                        {{ $targetScore != 0 ? number_format((float) $targetScore, 2, '.', '') : '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="status mt-3 fs-5 d-flex justify-content-end">
                                                <span id="statusCapaian" class="badge"
                                                    style="background: {{ $surveySummary['total'] >= $targetScore ? 'rgba(40, 199, 111, 0.16)' : 'rgba(234, 84, 85, 0.16)' }};
                                                        color: {{ $surveySummary['total'] >= $targetScore ? 'green' : 'red' }}">
                                                    {{ $surveySummary['total'] >= $targetScore ? 'Tercapai' : 'Tidak Tercapai' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if (in_array('card_keluhan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
                    <div class="col">
                        <div class="card">
                            <div class="card-content collapse show" aria-expanded="true">
                                <div class="card-header">
                                    <h4 class="card-title">Keluhan Pelanggan</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-column">
                                        <div class="d-flex mb-3">
                                            <div class="lng-icon"
                                                style="color: #EA5455; background: rgba(234, 84, 85, 0.08);">
                                                <i class="ti ti-inbox"></i>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <p class="text-muted m-0 lng-title">Aktif</p>
                                                <p class="m-0 lng-value" id="keluhan-aktif">-</p>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="lng-icon"
                                                style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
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
            @if (in_array('card_penerimaan_lng', $dashboardAccess) ||
                    in_array('card_penyaluran_gas', $dashboardAccess) ||
                    in_array('card_bog', $dashboardAccess) ||
                    Auth::user()->isAdmin())
                {{-- CARD PENERIMAAN LNG --}}
                <div class="row mb-4">
                    @if (in_array('card_penerimaan_lng', $dashboardAccess) || Auth::user()->isAdmin())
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
                                                <div class="lng-icon"
                                                    style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                                    <i class="ti ti-chart-bar"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0 lng-title">Tahun {{ date('Y') }} (m³)</p>
                                                    <p class="m-0 lng-value"id="lng-current">-</p>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="lng-icon"
                                                    style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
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
                    {{-- CARD PENYALURAN --}}
                    @if (in_array('card_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
                        <div class="col">
                            <div class="card">
                                <div class="card-content collapse show" aria-expanded="true">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                            Penyaluran Gas
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="d-flex mb-3">
                                                    <div class="lng-icon"
                                                        style="color: #EA5455; background: rgba(234, 84, 85, 0.08);">
                                                        <i class="ti ti-ship"></i>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <p class="text-muted m-0 lng-title">Tahun {{ date('Y') }}
                                                            (MMBTU)
                                                        </p>
                                                        <p class="m-0 lng-value" id="energy_delivery_current">-</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex">
                                                    <div class="lng-icon"
                                                        style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                                        <i class="ti ti-device-desktop-analytics"></i>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <p class="text-muted m-0 lng-title">Total (MMBTU)</p>
                                                        <p class="m-0 lng-value" id="energy_delivery_total">-</p>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-6">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <div class="lng-icon highlight-icon"
                                                        style="color: #28C76F; background: rgba(40, 199, 111, 0.08);">
                                                        <i class="ti ti-clipboard-text"></i>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <h2 class="text-muted m-0" style="font-size: 18px">Latest Energy
                                                            Delivery (MMBTUD)</h2>
                                                        <h2 class="m-0 survey-total" style="font-size: 18px"
                                                            id="energy_delivery_yesterday">
                                                            -
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    @endif
                    {{-- Temporal Disable --}}
                    {{-- <div class="col">
                            <div class="card">
                                <div class="card-content collapse show" aria-expanded="true">
                                    <div class="card-header">
                                        <h4 class="card-title">
                                           Remaining Inventory
                                        </h4>
                                    </div>
                                    <div class="card-body">
                                      <div class="d-flex flex-column">
                                        <!-- PGN Section -->
                                        <div class="d-flex mb-3 align-items-center">
                                            <div class="lng-icon"
                                                style="color: #219bff; background: rgba(115, 103, 240, 0.08);">
                                                <i class="ti ti-clipboard-text"></i>
                                            </div>
                                            <div class="d-flex flex-row ms-3">
                                                <p class="text m-0 fs-4 fw-bold mb-1">PGN</p> <!-- Bigger text -->
                                                <div class="d-flex flex-column ms-3">
                                                    <p class="m-0 lng-value fs-6">{{ $remaining_inventory_pgn_m3 }} m³</p> <!-- Smaller text -->
                                                    <p class="m-0 lng-value fs-6">{{ $remaining_inventory_pgn_mmbtu }} BBTU</p> <!-- Smaller text -->
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PLN Section -->
                                        <div class="d-flex align-items-center">
                                            <div class="lng-icon"
                                                style="color: #ffbf00; background: rgba(255, 159, 67, 0.08);">
                                                <i class="ti ti-clipboard-text"></i>
                                            </div>
                                            <div class="d-flex flex-row ms-3">
                                                <p class="text m-0 fs-4 fw-bold mb-1">PLN</p> <!-- Bigger text -->
                                                <div class="d-flex flex-column ms-3">
                                                    <p class="m-0 lng-value fs-6">{{ $remaining_inventory_pln_m3 }} m³</p> <!-- Smaller text -->
                                                    <p class="m-0 lng-value fs-6">{{ $remaining_inventory_pln_mmbtu }} BBTU</p> <!-- Smaller text -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    {{-- @if (in_array('card_bog', $dashboardAccess) || Auth::user()->isAdmin())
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
                                                <div class="lng-icon"
                                                    style="color: #242745; background: rgba(115, 103, 240, 0.08);">
                                                    <i class="ti ti-calendar"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0" id="  -title">BOG Terakhir
                                                        {{ date('d F Y') }} (%)</p>
                                                    <p class="m-0 lng-value" id="bog_daily">-</p>
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="lng-icon"
                                                    style="color: #FF9F43; background: rgba(255, 159, 67, 0.08);">
                                                    <i class="ti ti-calendar-event"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <p class="text-muted m-0">Bulan {{ date('F') }} (%)</p>
                                                    <p class="m-0 lng-value" id="bog_monthly">-</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif --}}
                </div>
            @endif
            {{-- @include('dashboard.charts.tank', ['tanks' => $tanks]) --}}
            @if (in_array('chart_penerimaan_lng', $dashboardAccess) ||
                    in_array('chart_penyaluran_gas', $dashboardAccess) ||
                    Auth::user()->isAdmin())
                <div class="row mb-4">
                    @if (in_array('chart_penerimaan_lng', $dashboardAccess) || Auth::user()->isAdmin())
                        <div class="col">
                            <div class="card">
                                <div class="card-content collapse show" aria-expanded="true">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-6 d-flex align-items-center justify-content-start">
                                                <h4 class="card-title m-0">Penerimaan LNG (m³)</h4>
                                            </div>
                                        </div>
                                        <div class="row justify-content-between">
                                            <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                                <label class="mx-3">Tahun</label>
                                                <select id="penerimaan-lng-chart-year" class="form-control form-select">
                                                    @for ($i = date('Y'); $i >= $lng_first_year; $i--)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                                <label class="mx-3">Tahun Perbandingan</label>
                                                <select id="penerimaan-lng-chart-comparison-year"
                                                    class="form-control form-select">
                                                    <option value="" selected>-</option>
                                                    @for ($i = date('Y'); $i >= $lng_first_year; $i--)
                                                        <option value="{{ $i }}"
                                                            {{ $i == date('Y') ? 'disabled' : '' }}>{{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row justify-content-between"
                                        style="padding-inline: 3rem; margin-top: 1rem">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color:  #242745; background: rgba(115, 103, 240, 0.08);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                    id="total-lng-label">Total
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-lng-for-year">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-sts-label">Total Jumlah STS
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-sts">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11); ">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-cargo-label">Total Standar Kago</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="std-cargo">-</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Perbandingan --}}
                                    <div class="d-none flex-row justify-content-between"
                                        style="padding-inline: 3rem; margin-top: 1rem" id = "comparison-section-lng">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color:  #242745; background: rgba(115, 103, 240, 0.08);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                    id="total-lng-comparison-label">Perbandingan Tahun
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-lng-for-year-comparison">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-sts-comparison-label">Perbandingan Tahun
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-sts-comparison">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11); ">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-cargo-comparison-label">Perbandingan Tahun
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="std-cargo-comparison">-</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Perbedaan --}}
                                    <div class="d-none flex-row justify-content-between"
                                        style="padding-inline: 3rem; margin-top: 1rem" id = "difference-section-lng">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color:  #242745; background: rgba(115, 103, 240, 0.08);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                    id="total-lng-difference-label">Perbedaan
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-lng-for-year-difference">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-sts-difference-label">Perbedaan
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-sts-difference">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11); ">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="total-lng-difference-label">Perbedaan
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="std-cargo-difference">-</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="container-fluid">
                                            <div class="row align-items-center justify-content-end">
                                                <div class="col-12">
                                                    <div id="penerimaan-lng-chart"></div>
                                                </div>
                                            </div>
                                            <p class="text-info font-weight-normal " style="font-size: 15px;">* 1 standar
                                                kargo setara 130.000 m3</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (in_array('chart_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
                        <div class="col">
                            <div class="card">
                                <div class="card-content collapse show" aria-expanded="true">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-6 d-flex align-items-center justify-content-start">
                                                <h4 class="card-title m-0">Penyaluran Gas (YTD)</h4>
                                            </div>
                                            <div class="row justify-content-between">
                                                <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                                    <label class="mx-3">Tahun</label>
                                                    <select id="energy-year" class="form-control form-select">
                                                        @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                                            <option value="{{ $i }}">{{ $i }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                                                    <label class="mx-3">Tahun Perbandingan</label>
                                                    <select id="energy-year-comparison" class="form-control form-select">
                                                        <option value="" selected>-</option>
                                                        @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                                            <option value="{{ $i }}"
                                                                {{ $i == date('Y') ? 'disabled' : '' }}>
                                                                {{ $i }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row justify-content-between"
                                        style="padding-inline: 3rem; margin-top: 1rem">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                    id="total-energy-label">Total
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-energy-for-year">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="average-energy-label">Daily
                                                    Average</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average-energy-for-year">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="  justify-content-center card-subtitle "
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);  ">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="average-energy-input-label">
                                                    Utilization
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average_energy_input">-</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Comparison --}}
                                    <div class="d-none flex-row justify-content-between" id="comparison-section"
                                        style="padding-inline: 3rem; margin-top: 1rem">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                    id="total-energy-comparison-label">Tahun Perbandingan</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-energy-for-year-comparison">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="average-energy-comparison-label">Tahun Perbandingan</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average-energy-for-year-comparison">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                    id="average-energy-input-comparison-label">Tahun Perbandingan</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average-energy-input-comparison">-</p>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Difference --}}
                                    <div class="d-none flex-row justify-content-between" id="difference-section"
                                        style="padding-inline: 3rem; margin-top: 1rem">
                                        <div class=" " style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px ">
                                                    Perbedaan</p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="total-energy-for-year-difference">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px">Perbedaan
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average-energy-for-year-difference">-</p>
                                            </div>
                                        </div>
                                        <div class="" style="width: 100%">
                                            <div class="justify-content-center card-subtitle"
                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);">
                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px">Perbedaan
                                                </p>
                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                    id="average-energy-input-difference">-</p>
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
            @endif

            {{-- @include('dashboard.charts.send-out-penyaluran-gas', ['energy_first_year' => $energy_first_year]) --}}

            {{-- CHART STS & BOG --}}
            @if (in_array('chart_jumlah_sts', $dashboardAccess) ||
                    in_array('chart_bog', $dashboardAccess) ||
                    in_array('chart_penyaluran_gas', $dashboardAccess) ||
                    Auth::user()->isAdmin())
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
                                                @if (in_array('chart_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="bog-tab" data-bs-toggle="tab"
                                                            data-bs-target="#energy-chart-card" type="button"
                                                            role="tab" aria-controls="bog"
                                                            aria-selected="false">Penyaluran Gas</button>
                                                    </li>
                                                @endif
                                                @if (in_array('chart_bog', $dashboardAccess) || Auth::user()->isAdmin())
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="bog-fsru-tab" data-bs-toggle="tab"
                                                            data-bs-target="#bog-fsru-chart-card" type="button"
                                                            role="tab" aria-controls="bog-fsru"
                                                            aria-selected="false">Boil
                                                            of Gas (BoG) FSRU</button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="bog-tua-tab" data-bs-toggle="tab"
                                                            data-bs-target="#bog-tua-chart-card" type="button"
                                                            role="tab" aria-controls="bog-tua"
                                                            aria-selected="false">Boil
                                                            of Gas (BoG) TUA</button>
                                                    </li>
                                                @endif
                                                @if (in_array('chart_jumlah_sts', $dashboardAccess) || Auth::user()->isAdmin())
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="sts-tab" data-bs-toggle="tab"
                                                            data-bs-target="#sts-chart-card" type="button"
                                                            role="tab" aria-controls="sts"
                                                            aria-selected="true">Jumlah STS</button>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="tab-content p-0 pt-3" id="contentTabTableDashboardStatistik">
                                        @if (in_array('chart_jumlah_sts', $dashboardAccess) || Auth::user()->isAdmin())
                                            <div class="tab-pane fade" id="sts-chart-card" role="tabpanel"
                                                aria-labelledby="sts-tab">
                                                <div class="row align-items-center justify-content-end">
                                                    <div class="col-10">
                                                        <h5 class="card-title">Jumlah Statistik</h5>
                                                    </div>
                                                    <div
                                                        class="col-4 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Tahun</label>
                                                        <select id="sts-year" class="form-control form-select">
                                                            @for ($i = date('Y'); $i >= $lng_first_year; $i--)
                                                                <option value="{{ $i }}">{{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <div id="sts-chart"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (in_array('chart_bog', $dashboardAccess) || Auth::user()->isAdmin())
                                            <div class="tab-pane fade" id="bog-fsru-chart-card" role="tabpanel"
                                                aria-labelledby="bog-tab">
                                                <div class="row align-items-center justify-content-end">
                                                    <div class="col-10">
                                                        <h5 class="card-title">Boil of Gas (%)</h5>
                                                    </div>
                                                    <div
                                                        class="col-4 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Tahun</label>
                                                        <select id="bog-fsru-year" class="form-control form-select">
                                                            @for ($i = date('Y'); $i >= $bog_first_year; $i--)
                                                                <option value="{{ $i }}">{{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <div id="bog-fsru-chart"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="bog-tua-chart-card" role="tabpanel"
                                                aria-labelledby="bog-tab">
                                                <div class="row align-items-center justify-content-end">
                                                    <div class="col-10">
                                                        <h5 class="card-title">Boil of Gas (%)</h5>
                                                    </div>
                                                    <div
                                                        class="col-4 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Tahun</label>
                                                        <select id="bog-tua-year" class="form-control form-select">
                                                            @for ($i = date('Y'); $i >= $bog_first_year; $i--)
                                                                <option value="{{ $i }}">{{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div
                                                        class="col-4 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Company</label>
                                                        <select id="bog-tua-company" class="form-control form-select">
                                                            <option value="total">Total</option>
                                                            <option value="pgnpln">PGN & PLN</option>
                                                            <option value="pgn">PGN</option>
                                                            <option value="pln">PLN</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <div id="bog-tua-chart"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (in_array('chart_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
                                            <div class="tab-pane fade" id="energy-chart-card" role="tabpanel"
                                                aria-labelledby="energy-tab">
                                                <div class="row align-items-center justify-content-end">
                                                    <div class="col-10">
                                                        <h5 class="card-title">Penyaluran Gas (YTD)</h5>
                                                    </div>
                                                    <div
                                                        class="col-4 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Tahun</label>
                                                        <select id="energy-year-statistic"
                                                            class="form-control form-select">
                                                            @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                                                <option value="{{ $i }}">{{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div
                                                        class="col-6 d-flex align-items-center justify-content-end flex-row">
                                                        <label class="mx-3">Tahun Perbandingan</label>
                                                        <select id="energy-year-comparison-statistic"
                                                            class="form-control form-select">
                                                            <option value="" selected>-</option>
                                                            @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                                                <option value="{{ $i }}"
                                                                    {{ $i == date('Y') ? 'disabled' : '' }}>
                                                                    {{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="d-flex flex-row justify-content-between"
                                                        style="padding-inline: 3rem; margin-top: 1rem">
                                                        <div class=" " style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                                <p
                                                                    style="font-size: 15px; font-weight: 300; margin-bottom: -4px "id="total-energy-statistic-label">
                                                                    Total
                                                                </p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="total-energy-for-year-statistic">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="  justify-content-center card-subtitle "
                                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                                    id="average-energy-statistic-label">Daily
                                                                    Average</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average-energy-for-year-statistic">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="  justify-content-center card-subtitle "
                                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);  ">
                                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                                    id="average-energy-statistic-input-label">
                                                                    Utilization
                                                                </p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average_energy_input-statistic">-</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- Comparison --}}
                                                    <div class="d-none flex-row justify-content-between"
                                                        id="comparison-section-statistic"
                                                        style="padding-inline: 3rem; margin-top: 1rem">
                                                        <div class=" " style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px "
                                                                    id="total-energy-statistic-comparison-label">Tahun
                                                                    Perbandingan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="total-energy-for-year-statistic-comparison">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                                    id="average-energy-statistic-comparison-label">Tahun
                                                                    Perbandingan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average-energy-for-year-statistic-comparison">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);">
                                                                <p style="font-size: 15px; font-weight: 300; margin-bottom: -4px"
                                                                    id="average-energy-statistic-input-comparison-label">
                                                                    Tahun Perbandingan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average-energy-input-statistic-comparison">-</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- Difference --}}
                                                    <div class="d-none flex-row justify-content-between"
                                                        id="difference-section-statistic"
                                                        style="padding-inline: 3rem; margin-top: 1rem">
                                                        <div class=" " style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #25af63; background: #28c76f2c;">
                                                                <p
                                                                    style="font-size: 15px; font-weight: 300; margin-bottom: -4px ">
                                                                    Perbedaan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="total-energy-for-year-statistic-difference">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #219bff; background: rgba(67, 186, 255, 0.116);">
                                                                <p
                                                                    style="font-size: 15px; font-weight: 300; margin-bottom: -4px">
                                                                    Perbedaan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average-energy-for-year-statistic-difference">-</p>
                                                            </div>
                                                        </div>
                                                        <div class="" style="width: 100%">
                                                            <div class="justify-content-center card-subtitle"
                                                                style="margin-left: 20px; margin-top: -4px; color: #7554ea; background: rgba(154, 84, 234, 0.11);">
                                                                <p
                                                                    style="font-size: 15px; font-weight: 300; margin-bottom: -4px">
                                                                    Perbedaan</p>
                                                                <p style="font-size: 20px; font-weight: 600; margin-bottom: -4px"
                                                                    id="average-energy-input-statistic-difference">-</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <div class="col-12">
                                                    <div id="energy-chart-statistic"></div>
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
    {{-- END CHART STS & BOG --}}

    {{-- TABLE RANGKUMAN LAPORAN --}}
    @if (in_array('laporan_proyeksi', $dashboardAccess) ||
            in_array('laporan_laytime', $dashboardAccess) ||
            in_array('laporan_nominasi_lng', $dashboardAccess) ||
            in_array('laporan_keluhan_pelanggan', $dashboardAccess) ||
            in_array('laporan_administrasi_kontrak', $dashboardAccess) ||
            in_array('laporan_dokumen_acuan_kerja', $dashboardAccess) ||
            Auth::user()->isAdmin())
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
                                        @if (in_array('laporan_proyeksi', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="proyeksi-tab" data-bs-toggle="tab"
                                                    data-bs-target="#proyeksi-table-card" type="button" role="tab"
                                                    aria-controls="proyeksi" aria-selected="true">Proyeksi
                                                    Pasokan</button>
                                            </li>
                                        @endif
                                        @if (in_array('laporan_laytime', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="laytime-tab" data-bs-toggle="tab"
                                                    data-bs-target="#laytime-table-card" type="button" role="tab"
                                                    aria-controls="laytime" aria-selected="true">Laytime &
                                                    Demurage</button>
                                            </li>
                                        @endif
                                        @if (in_array('laporan_nominasi_lng', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="nominasi-tab" data-bs-toggle="tab"
                                                    data-bs-target="#nominasi-table-card" type="button" role="tab"
                                                    aria-controls="proyeksi" aria-selected="true">Nominasi LNG</button>
                                            </li>
                                        @endif
                                        @if (in_array('laporan_keluhan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="keluhan-tab" data-bs-toggle="tab"
                                                    data-bs-target="#keluhan-table-card" type="button" role="tab"
                                                    aria-controls="keluhan" aria-selected="true">Keluhan
                                                    Pelanggan</button>
                                            </li>
                                        @endif
                                        @if (in_array('laporan_administrasi_kontrak', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="administrasi-tab" data-bs-toggle="tab"
                                                    data-bs-target="#administrasi-table-card" type="button"
                                                    role="tab" aria-controls="administrasi"
                                                    aria-selected="true">Administrasi Kontrak</button>
                                            </li>
                                        @endif
                                        @if (in_array('laporan_dokumen_acuan_kerja', $dashboardAccess) || Auth::user()->isAdmin())
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab"
                                                    data-bs-target="#dokumen-table-card" type="button" role="tab"
                                                    aria-controls="dokumen" aria-selected="true">Dokumen Acuan
                                                    Kerja</button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content p-0" id="contentTabTableDashboard">
                                @if (in_array('laporan_proyeksi', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="proyeksi-table-card" role="tabpanel"
                                        aria-labelledby="proyeksi-tab">
                                        <div class="row align-items-center justify-content-end">
                                            <div class="col-12">
                                                <table id="lngSupplyProjection" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>PEMILIK KARGO</th>
                                                            <th class="text-center">ETD</th>
                                                            <th class="text-center">ETA</th>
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
                                @if (in_array('laporan_laytime', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="laytime-table-card" role="tabpanel"
                                        aria-labelledby="administrasi-tab">
                                        <div class="row align-items-center justify-content-end">
                                            <div class="col-12">
                                                <table id="laytimeDemurrage" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>PEMILIK KARGO</th>
                                                            <th>SUMBER KARGO</th>
                                                            <th>ETD</th>
                                                            <th>ETA</th>
                                                            <th>KAPAL</th>
                                                            <th>TANGGAL KEGIATAN STS</th>
                                                            <th>KONDISI TANGKI</th>
                                                            <th>GROSS VOLUME</th>
                                                            <th>NET ENERGY MMBTU</th>
                                                            <th>IZINKAN LAYTIME</th>
                                                            <th>REALISASI LAYTIME</th>
                                                            <th>DEMURRAGE</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('laporan_nominasi_lng', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="nominasi-table-card" role="tabpanel"
                                        aria-labelledby="nominasi-tab">
                                        <div class="row align-items-center justify-content-end">
                                            <div class="col-12">
                                                <table id="lngNomination" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>NAMA KLIEN</th>
                                                            <th>NOMINATION DATE</th>
                                                            <th>EFFECTIVE DATE & TIME</th>
                                                            <th>TUA (BBTUD)</th>
                                                            <th>PGN (BBTUD)</th>
                                                            <th>TOTAL (BBTUD)</th>
                                                            @if (Auth::user()->userInfo->type != 2)
                                                                <th>KONFIRMASI (BBTUD)</th>
                                                            @endif
                                                            <th>GHV (BTU/SCF)</th>
                                                            <th>TUA (MMSCFD)</th>
                                                            <th>PGN (MMSCFD)</th>
                                                            <th>TOTAL (MMSCFD)</th>
                                                            @if (Auth::user()->userInfo->type != 2)
                                                                <th>KETERSEDIAAN (MMSCFD)</th>
                                                            @endif
                                                            <th>STATUS</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('laporan_keluhan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="keluhan-table-card" role="tabpanel"
                                        aria-labelledby="keluhan-tab">
                                        <div class="row align-items-center justify-content-end">
                                            <div class="col-12">
                                                <table id="keluhanPelanggan" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>NO KELUHAN</th>
                                                            <th>PELAPOR</th>
                                                            <th>TANGGAL LAPORAN</th>
                                                            <th>PENANGGUNG JAWAB</th>
                                                            <th>DIVISI TERKAIT</th>
                                                            <th>WAKTU SELESAI</th>
                                                            <th>STATUS</th>
                                                            <th>TINDAKAN</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('laporan_administrasi_kontrak', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="administrasi-table-card" role="tabpanel"
                                        aria-labelledby="administrasi-tab">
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
                                @if (in_array('laporan_dokumen_acuan_kerja', $dashboardAccess) || Auth::user()->isAdmin())
                                    <div class="tab-pane fade" id="dokumen-table-card" role="tabpanel"
                                        aria-labelledby="dokumen-tab">
                                        <div class="row align-items-center justify-content-end">
                                            <div class="col-12">
                                                <table id="workReferenceDocument" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>NAMA</th>
                                                            <th>NOMOR DOKUMEN</th>
                                                            <th>TIPE</th>
                                                            <th>STATUS</th>
                                                            <th>TANGGAL BERLAKU</th>
                                                            <th>TANGGAL BERAKHIR</th>
                                                            <th>REVISI</th>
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
    {{-- END TABLE RANGKUMAN LAPORAN --}}

    </div>
    </div>
@endsection
@section('javascript')
    <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
    </script>
    <script type="text/javascript">
        moment.locale('id');
        $("#tabTableDashboard .nav-item:first-child button").trigger('click');
        $("#tabTableDashboardStatistik .nav-item:first-child button").trigger('click');

        function updateYear() {
            const selectedYear = $("#yearDropdown").val();

            // Display loading message
            $("#kepuasanPelangganCard .lng-value").text('...');
            $("#kepuasanPelangganCard .survey-total").text('...');

            // Send AJAX request to update the data on the server
            $.ajax({
                url: "{{ route('dashboard.updateYear') }}", // Replace with the correct route
                type: 'post',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "year": selectedYear
                },
                success: function(resp) {
                    // Handle the updated data  

                    const total = resp.data.surveySummary.total;
                    const target = resp.data.targetScore;

                    const statusElement = $("#statusCapaian");
                    if (total >= target) {
                        statusElement
                            .text("Tercapai")
                            .css("background", "rgba(40, 199, 111, 0.16)")
                            .css("color", "green");
                    } else {
                        statusElement
                            .text("Tidak Tercapai")
                            .css("background", "rgba(234, 84, 85, 0.16)")
                            .css("color", "red");
                    }

                    $("#kepuasanPelangganCard .lng-value:first").text(resp.data.surveySummary.semester_1
                        .toFixed(2));
                    $("#kepuasanPelangganCard .lng-value:last").text(resp.data.surveySummary.semester_2.toFixed(
                        2));
                    $("#kepuasanPelangganCard .survey-total:first").text(resp.data.surveySummary.total.toFixed(
                        2));
                    $("#kepuasanPelangganCard .survey-total:last").text(resp.data.targetScore.toFixed(
                        2));
                },
                error: function(err) {
                    // Display an error message
                    $("#kepuasanPelangganCard .lng-value").text('Error');
                    $("#kepuasanPelangganCard .survey-total").text('Error');
                    alert(err.responseJSON.message);
                }
            });
        }



        @if (in_array('card_keluhan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
            $.ajax({
                url: `{{ route('dashboard.keluhan_pelanggan') }}`,
                success: function(resp) {
                    $("#keluhan-aktif").html(resp.open);
                    $("#keluhan-selesai").html(resp.closed);
                },
                error: function(err) {
                    alert(err.responseJSON.message);
                }
            })
        @endif

        @if (in_array('card_penerimaan_lng', $dashboardAccess) || Auth::user()->isAdmin())
            $.ajax({
                url: `{{ route('dashboard.lng_supply') }}`,
                success: function(resp) {
                    $("#lng-current").html(`${resp.current_year ? resp.current_year : '-' }`);
                    $("#lng-total").html(`${resp.all_data ? resp.all_data : '-' }`);
                },
                error: function(err) {
                    alert(err.responseJSON.message);
                }
            })
        @endif

        @if (in_array('card_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
            $.ajax({
                url: `{{ route('dashboard.energy_delivery') }}`,
                success: function(resp) {
                    $("#energy_delivery_current").html(`${resp.current_year}`);
                    $("#energy_delivery_total").html(`${resp.all_data}`);
                    $("#energy_delivery_yesterday").html(`${resp.data_yesterday}`);
                },
                error: function(err) {
                    alert(err.responseJSON.message);
                }
            })
        @endif

        @if (in_array('card_bog', $dashboardAccess) || Auth::user()->isAdmin())
            $.ajax({
                url: `{{ route('dashboard.bog') }}`,
                success: function(resp) {
                    $("#bog_daily").html(`${resp.bog_daily}`);
                    $("#bog_monthly").html(`${resp.bog_monthly}`);
                    $("#bog-title").html(`BOG Terakhir ${moment(resp.bog_date).format('LL')} (%)`);
                },
                error: function(err) {
                    alert(err.responseJSON.message);
                }
            })
        @endif

        @if (in_array('chart_penerimaan_lng', $dashboardAccess) || Auth::user()->isAdmin())
            get_lng_chart(new Date().getFullYear());

            $("#penerimaan-lng-chart-year").on('change', function() {
                get_lng_chart(this.value);

                if ($("#penerimaan-lng-chart-comparison-year").val() !== "") {
                    $("#comparison-section-lng").removeClass("d-none").addClass("d-flex");
                    $("#difference-section-lng").removeClass("d-none").addClass("d-flex");
                    compare_lng_chart($("#penerimaan-lng-chart-comparison-year").val());
                } else {
                    $("#comparison-section-lng").removeClass("d-flex").addClass("d-none");
                    $("#difference-section-lng").removeClass("d-flex").addClass("d-none");
                }


                $("#penerimaan-lng-chart-comparison-year option").each(function() {
                    if (this.value === $("#penerimaan-lng-chart-year").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
            })

            $("#penerimaan-lng-chart-comparison-year").on('change', function() {
                if (this.value === "") {
                    get_lng_chart($("#penerimaan-lng-chart-year").val());
                    $("#comparison-section-lng").removeClass("d-flex").addClass("d-none");
                    $("#difference-section-lng").removeClass("d-flex").addClass("d-none");
                } else {
                    compare_lng_chart(this.value);
                    $("#comparison-section-lng").removeClass("d-none").addClass("d-flex");
                    $("#difference-section-lng").removeClass("d-none").addClass("d-flex");
                }




                $("#penerimaan-lng-chart-year option").each(function() {
                    if (this.value === $("#penerimaan-lng-chart-comparison-year").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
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
                yaxis: [{
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }],
                tooltip: {
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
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
                  <td><strong>Max</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.max)}</td>
                </tr>
                <tr>
                  <td><strong>Min</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.min)}</td>
                </tr>
                <tr>
                  <td><strong>Avg</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${new Intl.NumberFormat("id-ID").format(data.mean)}</td>
                </tr>
                <tr>
                <td><strong>Total STS</strong></td>
                <td>:</td>
                <td style="text-align: right">${data.totsts}</td>
              </tr>
              </table>
            `;
                    }
                }
            };
            var lngChart = new ApexCharts(document.querySelector("#penerimaan-lng-chart"), lngOptions);
            lngChart.render();

            var currentYearLngResponse = undefined;
            var comparisonYearLngResponse = undefined;

            function fetch_lng_data(lng_year, callback) {
                $.ajax({
                    url: `{{ route('dashboard.lng_supply_chart') }}`,
                    type: 'post',
                    data: {
                        "_token": `{{ csrf_token() }}`,
                        "year": lng_year
                    },
                    success: function(resp) {
                        callback(resp);
                    },
                    error: function(err) {
                        alert(err.responseJSON.message);
                    },
                })
            }

            function compare_lng_chart(lng_year_comparison) {
                if (lngChart)
                    lngChart.updateSeries([{
                        data: []
                    }]);
                const lng_year = $("#penerimaan-lng-chart-year").val();

                fetch_lng_data(lng_year_comparison, (response) => {
                    comparisonYearLngResponse = response;

                    let comparisonData, totalLngForComparisonYear, totalStsComparison, StdCargoComparison;
                    //  averageLngForComparisonYear, averageLngForComparisonInput;
                    let lngYearData, totalLngForYear, totalSts, stdCargo;
                    // , averageLngForYear, averageLngForInput;

                    if (lng_year_comparison == new Date().getFullYear() || lng_year == new Date().getFullYear()) {
                        // Comparison year data
                        comparisonData = comparisonYearLngResponse.data_to_current_month;
                        totalStsComparison = comparisonYearLngResponse.total_sts_to_current_month;
                        StdCargoComparison = comparisonYearLngResponse.std_cargo_to_current_month;
                        totalLngForComparisonYear = comparisonYearLngResponse.total_lng_for_year_to_current_month;
                        // averageLngForComparisonYear = comparisonYearLngResponse.average_lng_for_year_to_current_month;
                        // averageLngForComparisonInput = comparisonYearLngResponse.average_lng_input_to_current_month;
                    } else {
                        // Comparison year data
                        comparisonData = comparisonYearLngResponse.data;
                        totalStsComparison = comparisonYearLngResponse.total_sts;
                        StdCargoComparison = comparisonYearLngResponse.std_cargo;
                        totalLngForComparisonYear = comparisonYearLngResponse.total_lng_for_year;
                        // averageLngForComparisonYear = comparisonYearLngResponse.average_lng_for_year;
                        // averageLngForComparisonInput = comparisonYearLngResponse.average_lng_input;
                    };
                    // Energy year data
                    lngYearData = currentYearLngResponse.data;
                    totalSts = currentYearLngResponse.total_sts;
                    stdCargo = currentYearLngResponse.std_cargo;
                    totalLngForYear = currentYearLngResponse.total_lng_for_year;
                    // averageLngForYear = currentYearLngResponse.average_lng_for_year;
                    // averageLngForInput = currentYearLngResponse.average_lng_input;




                    lngChart.updateSeries([{
                            color: '#242745',
                            name: lng_year,
                            data: lngYearData // updated to use energyYearData
                        },
                        {
                            color: '#FFA500',
                            name: lng_year_comparison,
                            data: comparisonData // updated to use comparisonData
                        }
                    ]);

                    // Label
                    $('#total-lng-label').html("Total " + lng_year);
                    $('#total-lng-sts-label').html("Jumlah STS " + lng_year);
                    $('#total-lng-cargo-label').html("Jumlah Standar Kargo " + lng_year);
                    //Comparison
                    $('#total-lng-comparison-label').html("Total " + lng_year_comparison);
                    $('#total-lng-sts-comparison-label').html("Jumlah STS " + lng_year_comparison);
                    $('#total-lng-cargo-comparison-label').html("Jumlah Standar Kargo " + lng_year_comparison);

                    // Display total LNG for the year
                    const totalLngPercentageDiff = ((totalLngForYear - totalLngForComparisonYear) /
                        totalLngForComparisonYear) * 100;
                    $('#total-lng-for-year').html(
                        `${new Intl.NumberFormat('id-ID').format(totalLngForYear)} <span style="font-size: 16px; font-weight: normal;">m³</span>`
                    );
                    $('#total-lng-for-year-comparison').html(
                        `${new Intl.NumberFormat('id-ID').format(totalLngForComparisonYear)} <span style="font-size: 16px; font-weight: normal;">m³</span>`
                    );
                    $('#total-lng-for-year-difference').html(
                        `${new Intl.NumberFormat('id-ID').format(totalLngForYear - totalLngForComparisonYear)} <span style="font-size: 16px; font-weight: normal;">m³</span> <span style="color:${totalLngPercentageDiff >= 0 ? '#48cf84' : '#ea5455'}">(${totalLngPercentageDiff.toFixed(2)}%)</span>`
                    );

                    // Display average LNG for the year
                    // const averageLngPercentageDiff = ((averageLngForYear - averageLngForComparisonYear) / averageLngForComparisonYear) * 100;
                    // $('#average-lng-for-year').html(`${new Intl.NumberFormat('id-ID').format(averageLngForYear)} <span style="font-size: 16px; font-weight: normal;">m³</span>`);
                    // $('#average-lng-for-year-comparison').html(`${new Intl.NumberFormat('id-ID').format(averageLngForComparisonYear)} <span style="font-size: 16px; font-weight: normal;">m³</span>`);
                    // $('#average-lng-for-year-difference').html(`${new Intl.NumberFormat('id-ID').format(averageLngForYear - averageLngForComparisonYear)} <span style="font-size: 16px; font-weight: normal;">m³</span> <span style="color:${averageLngPercentageDiff >= 0 ? '#48cf84' : '#ea5455'}">(${averageLngPercentageDiff.toFixed(2)}%)</span>`);

                    // // Display average LNG by input
                    // const averageLngInputPercentageDiff = ((averageLngForInput - averageLngForComparisonInput) / averageLngForComparisonInput) * 100;
                    // $('#average_lng_input').html(`${new Intl.NumberFormat('id-ID').format(averageLngForInput)} <span style="font-size: 16px; font-weight: normal;">m³</span>`);
                    // $('#average_lng_input-comparison').html(`${new Intl.NumberFormat('id-ID').format(averageLngForComparisonInput)} <span style="font-size: 16px; font-weight: normal;">m³</span>`);
                    // $('#average_lng_input-difference').html(`${new Intl.NumberFormat('id-ID').format(averageLngForInput - averageLngForComparisonInput)} <span style="font-size: 16px; font-weight: normal;">m³</span> <span style="color:${averageLngInputPercentageDiff >= 0 ? '#48cf84' : '#ea5455'}">(${averageLngInputPercentageDiff.toFixed(2)}%)</span>`);

                    const totalStsDiff = ((totalSts - totalStsComparison) / totalStsComparison) * 100;
                    $('#total-sts').html(new Intl.NumberFormat('id-ID').format(totalSts) +
                        ' <span style="font-size: 16px; font-weight: normal;">Kali</span>');
                    $('#total-sts-comparison').html(new Intl.NumberFormat('id-ID').format(totalStsComparison) +
                        ' <span style="font-size: 16px; font-weight: normal;">Kali</span>');
                    $('#total-sts-difference').html(
                        `${new Intl.NumberFormat('id-ID').format(totalSts - totalStsComparison)} <span style="font-size: 16px; font-weight: normal;">Kali</span> <span style="color:${totalStsDiff >= 0 ? '#48cf84' : '#ea5455'}">(${totalStsDiff.toFixed(2)}%)</span>`
                    );

                    const stdCargoDiff = ((stdCargo - StdCargoComparison) / StdCargoComparison) * 100;
                    $('#std-cargo').html(new Intl.NumberFormat('id-ID').format(stdCargo) +
                        ' <span style="font-size: 16px; font-weight: normal;">STD.Cargo</span>');
                    $('#std-cargo-comparison').html(new Intl.NumberFormat('id-ID').format(StdCargoComparison) +
                        ' <span style="font-size: 16px; font-weight: normal;">STD.Cargo</span>');
                    $('#std-cargo-difference').html(
                        `${new Intl.NumberFormat('id-ID').format(stdCargo - StdCargoComparison)} <span style="font-size: 16px; font-weight: normal;">STD.Cargo</span> <span style="color:${stdCargoDiff >= 0 ? '#48cf84' : '#ea5455'}">(${stdCargoDiff.toFixed(2)}%)</span>`
                    );
                });
            }

            function get_lng_chart(lng_year) {

                if (lngChart)
                    lngChart.updateSeries([{
                        data: []
                    }]);

                fetch_lng_data(lng_year, (response) => {
                    currentYearLngResponse = response;

                    lngChart.updateSeries([{
                        // data: resp.data
                        color: '#242745',
                        data: currentYearLngResponse.data
                    }]);

                    // Label
                    $('#total-lng-label').html("Total " + lng_year);
                    $('#total-lng-sts-label').html("Jumlah STS " + lng_year);
                    $('#total-lng-cargo-label').html("Jumlah Standar Kargo " + lng_year);

                    // Display total LNG for the year
                    const totalLngForYear = currentYearLngResponse.total_lng_for_year;
                    $('#total-lng-for-year').html(new Intl.NumberFormat('id-ID').format(totalLngForYear) +
                        ' <span style="font-size: 16px; font-weight: normal;">m³</span>');

                    //     // Display average LNG for the year
                    //     const averagLngForYear = currentYearLngResponse.average_lng_for_year;
                    //     $('#average-lng-for-year').html(new Intl.NumberFormat('id-ID').format(
                    //             averagLngForYear) +
                    //         ' <span style="font-size: 16px; font-weight: normal;">m³</span>');
                    //     //Display average LNG by input
                    //     const averageLngForInput = currentYearLngResponse.average_lng_input;
                    //     $('#average_lng_input').html(new Intl.NumberFormat('id-ID').format(averageLngForInput) +
                    //         ' <span style="font-size: 16px; font-weight: normal;">m³</span>');

                    // Display average LNG for the year
                    const totalSTS = currentYearLngResponse.total_sts;
                    $('#total-sts').html(new Intl.NumberFormat('id-ID').format(
                            totalSTS) +
                        ' <span style="font-size: 16px; font-weight: normal;">Kali</span>');
                    //Display average LNG by input
                    const stdCargo = currentYearLngResponse.std_cargo;
                    $('#std-cargo').html(new Intl.NumberFormat('id-ID').format(stdCargo) +
                        ' <span style="font-size: 16px; font-weight: normal;">STD.Cargo</span>');
                });
            }
        @endif

        @if (in_array('chart_penyaluran_gas', $dashboardAccess) || Auth::user()->isAdmin())
            get_energy_chart(new Date().getFullYear());

            $("#energy-year").on('change', function() {
                get_energy_chart(this.value);

                if ($("#energy-year-comparison").val() !== "") {
                    compare_energy_chart($("#energy-year-comparison").val());
                    $("#comparison-section").removeClass("d-none").addClass("d-flex");
                    $("#difference-section").removeClass("d-none").addClass("d-flex");
                } else {
                    $("#comparison-section").removeClass("d-flex").addClass("d-none");
                    $("#difference-section").removeClass("d-flex").addClass("d-none");
                }


                $("#energy-year-comparison option").each(function() {
                    if (this.value === $("#energy-year").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
            })

            $("#energy-year-comparison").on('change', function() {
                if (this.value === "") {
                    $("#comparison-section").removeClass("d-flex").addClass("d-none");
                    $("#difference-section").removeClass("d-flex").addClass("d-none");
                    get_energy_chart($("#energy-year").val());
                } else {
                    $("#comparison-section").removeClass("d-none").addClass("d-flex");
                    $("#difference-section").removeClass("d-none").addClass("d-flex");
                    compare_energy_chart(this.value);
                }

                $("#energy-year option").each(function() {
                    if (this.value === $("#energy-year-comparison").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
            })

            //statistic energy chart
            get_energy_chart_statistic(new Date().getFullYear());

            $("#energy-year-statistic").on('change', function() {
                get_energy_chart_statistic(this.value);

                if ($("#energy-year-comparison-statistic").val() !== "") {
                    $("#comparison-section-statistic").removeClass("d-none").addClass("d-flex");
                    $("#difference-section-statistic").removeClass("d-none").addClass("d-flex");
                    compare_energy_chart_statistic($("#energy-year-comparison-statistic").val());
                } else {
                    $("#comparison-section-statistic").removeClass("d-flex").addClass("d-none");
                    $("#difference-section-statistic").removeClass("d-flex").addClass("d-none");
                }


                $("#energy-year-comparison-statistic option").each(function() {
                    if (this.value === $("#energy-year-statistic").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
            })

            $("#energy-year-comparison-statistic").on('change', function() {
                if (this.value === "") {
                    $("#comparison-section-statistic").removeClass("d-flex").addClass("d-none");
                    $("#difference-section-statistic").removeClass("d-flex").addClass("d-none");
                    get_energy_chart_statistic($("#energy-year-statistic").val());
                } else {
                    $("#comparison-section-statistic").removeClass("d-none").addClass("d-flex");
                    $("#difference-section-statistic").removeClass("d-none").addClass("d-flex");
                    compare_energy_chart_statistic(this.value);
                }

                $("#energy-year-statistic option").each(function() {
                    if (this.value === $("#energy-year-comparison-statistic").val())
                        $(this).prop('disabled', true);
                    else
                        $(this).prop('disabled', false);
                })
            })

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
                yaxis: [{
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }],
                series: [],
                noData: {
                    text: 'Loading...'
                },
                tooltip: {
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
                        var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
                        return `

                        <div style="padding: 1em">
                        <table>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${data.values}</td>
                        </tr>
                        <tr>
                            <td><strong>Max</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${data.max}</td>
                        </tr>
                        <tr>
                            <td><strong>Min</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${data.min}</td>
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

            var energyStatisticOptions = {
                chart: {
                    type: 'line',
                    height: '400px',
                    toolbar: {
                        tools: {
                            download: true,
                            selection: false,
                            zoom: false,
                            zoomin: false,
                            zoomout: false,
                            pan: false,
                            reset: false,
                            customIcons: []
                        }
                    },
                },
                dataLabels: {
                    enabled: true,
                    enabledOnSeries: [1, 3],
                    formatter: function(val) {
                        return new Intl.NumberFormat('id-ID').format(val.toFixed(2));
                    }
                },
                plotOptions: {
                    bar: {
                        dataLabels: {
                            orientation: 'vertical',
                            position: 'center' // bottom/center/top
                        }
                    }
                },
                yaxis: [{
                    title: {
                        text: "Total"
                    },
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }, {
                    opposite: true,
                    title: {
                        text: 'Rata rata'
                    },
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }, {
                    show: false,
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }, {
                    opposite: true,
                    show: false,
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }],
                series: [],
                noData: {
                    text: 'Loading...'
                },
                tooltip: {
                    shared: false,
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
                        console.log(series, seriesIndex, dataPointIndex, w);
                        let data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];

                        let dataBarTahun = w.globals.initialSeries[(seriesIndex == 0 || seriesIndex == 1) ? 0 : 2]

                        return `
                        <div style="padding: 1em">
                        <table>
                        <tr>
                        ${w.globals.initialSeries[seriesIndex].data[dataPointIndex].x} ${(seriesIndex == 0 || seriesIndex == 1) ? $("#energy-year-statistic").val() : $("#energy-year-comparison-statistic").val()}
                        </tr>
                        <tr>
                            <td><strong>Total</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${dataBarTahun.data[dataPointIndex].values}</td>
                        </tr>
                        <tr>
                            <td><strong>Max</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${dataBarTahun.data[dataPointIndex].max}</td>
                        </tr>
                        <tr>
                            <td><strong>Min</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${dataBarTahun.data[dataPointIndex].min}</td>
                        </tr>
                        <tr>
                            <td><strong>Avg</strong></td>
                            <td>:</td>
                            <td style="text-align: right">${dataBarTahun.data[dataPointIndex].mean}</td>
                        </tr>
                        </table>
                        </div>`;
                    }
                }
            };

            var energyChart = new ApexCharts(document.querySelector("#energy-chart"), energyOptions);
            energyChart.render();

            var energyChartStatistic = new ApexCharts(document.querySelector("#energy-chart-statistic"),
                energyStatisticOptions);
            energyChartStatistic.render();

            ///

            // function get_energy_chart() {
            //     const energy_year = $("#energy-year").val();

            //     $.ajax({
            //         url: `{{ route('dashboard.energy_chart') }}`,
            //         type: 'post',
            //         data: {
            //             "_token": `{{ csrf_token() }}`,
            //             "year": energy_year
            //         },
            //         success: function(resp) {
            //             energyChart.updateSeries([{
            //                 data: resp.data
            //             }])
            //             // Display total LNG for the year
            //             const totalEnergyForYear = resp.total_energy_for_year;
            //             $('#total-energy-for-year').html(new Intl.NumberFormat('id-ID').format(
            //                     totalEnergyForYear) +
            //                 ' <span style="font-size: 12px; font-weight: normal;">BBTU</span>');


            //             // Display average LNG for the year
            //             const averageEnergyForYear = resp.average_energy_for_year;
            //             $('#average-energy-for-year').html(new Intl.NumberFormat('id-ID').format(
            //                     averageEnergyForYear) +
            //                 ' <span style="font-size: 12px; font-weight: normal;">BBTUD</span>');
            //             //Display Utilization
            //             const averageEnergyForInput = resp.average_energy_input;
            //             $('#average_energy_input').html(new Intl.NumberFormat('id-ID').format(
            //                     averageEnergyForInput) +
            //                 ' <span style="font-size: 12px; font-weight: normal;">%</span>');
            //         },
            //         error: function(err) {
            //             alert(err.responseJSON.message);
            //         }
            //     })
            // }
            var currentYearEnergyResponse = undefined;
            var comparisonYearEnergyResponse = undefined;

            function fetch_energy_data(energy_year, callback) {
                $.ajax({
                    url: `{{ route('dashboard.energy_chart') }}`,
                    type: 'post',
                    data: {
                        "_token": `{{ csrf_token() }}`,
                        "year": energy_year
                    },
                    success: function(resp) {
                        callback(resp);
                    },
                    error: function(err) {
                        alert(err.responseJSON.message);
                    },
                })
            }

            function compare_energy_chart(energy_year_comparison) {
                if (energyChart) {
                    energyChart.updateSeries([{
                        data: []
                    }]);
                }

                const energy_year = $("#energy-year").val();
                fetch_energy_data(energy_year_comparison, (response) => {
                    comparisonYearEnergyResponse = response;

                    let comparisonData, comparisonTotalEnergy, comparisonAverageEnergy, comparisonAverageInput;
                    let energyYearData, energyYearTotalEnergy, energyYearAverageEnergy, energyYearAverageInput;

                    if (energy_year_comparison == new Date().getFullYear() || energy_year == new Date()
                        .getFullYear()) {
                        // Comparison year data
                        comparisonData = comparisonYearEnergyResponse.data_to_current_month;
                        comparisonTotalEnergy = comparisonYearEnergyResponse.total_energy_for_year_to_current_month;
                        comparisonAverageEnergy = comparisonYearEnergyResponse
                            .average_energy_for_year_to_current_month;
                        comparisonAverageInput = comparisonYearEnergyResponse.average_energy_input_to_current_month;

                        // Energy year data
                        energyYearData = currentYearEnergyResponse.data_to_current_month;
                        energyYearTotalEnergy = currentYearEnergyResponse.total_energy_for_year_to_current_month;
                        energyYearAverageEnergy = currentYearEnergyResponse
                            .average_energy_for_year_to_current_month;
                        energyYearAverageInput = currentYearEnergyResponse.average_energy_input_to_current_month;
                    } else {
                        // Comparison year data
                        comparisonData = comparisonYearEnergyResponse.data;
                        comparisonTotalEnergy = comparisonYearEnergyResponse.total_energy_for_year;
                        comparisonAverageEnergy = comparisonYearEnergyResponse.average_energy_for_year;
                        comparisonAverageInput = comparisonYearEnergyResponse.average_energy_input;

                        // Energy year data
                        energyYearData = currentYearEnergyResponse.data;
                        energyYearTotalEnergy = currentYearEnergyResponse.total_energy_for_year;
                        energyYearAverageEnergy = currentYearEnergyResponse.average_energy_for_year;
                        energyYearAverageInput = currentYearEnergyResponse.average_energy_input;
                    }

                    energyChart.updateSeries([{
                        color: '#28C76F',
                        name: energy_year,
                        data: energyYearData
                    }, {
                        color: '#FFA500',
                        name: energy_year_comparison,
                        data: comparisonData
                    }]);

                    //label
                    $('#total-energy-label').html("Total " + energy_year);
                    $('#average-energy-label').html("Daily Average " + energy_year);
                    $('#average-energy-input-label').html("Utilization " + energy_year);
                    //comparison
                    $('#total-energy-comparison-label').html("Total " + energy_year_comparison);
                    $('#average-energy-comparison-label').html("Daily Average " + energy_year_comparison);
                    $('#average-energy-input-comparison-label').html("Utilization" + energy_year_comparison);

                    const totalEnergyPercentageDiff = ((energyYearTotalEnergy - comparisonTotalEnergy) /
                        comparisonTotalEnergy) * 100;
                    $('#total-energy-for-year').html(
                        new Intl.NumberFormat('id-ID').format(energyYearTotalEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                    $('#total-energy-for-year-comparison').html(
                        new Intl.NumberFormat('id-ID').format(comparisonTotalEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                    $('#total-energy-for-year-difference').html(
                        new Intl.NumberFormat('id-ID').format(energyYearTotalEnergy - comparisonTotalEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>' +
                        ' <span style="color:' + ((totalEnergyPercentageDiff >= 0) ? '#48cf84' : '#ea5455') +
                        '">(' +
                        totalEnergyPercentageDiff.toFixed(2) + '%)</span>');

                    // Display average Energy for the year
                    const averageEnergyPercentageDiff = ((energyYearAverageEnergy - comparisonAverageEnergy) /
                        comparisonAverageEnergy) * 100;
                    $('#average-energy-for-year').html(
                        new Intl.NumberFormat('id-ID').format(energyYearAverageEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                    $('#average-energy-for-year-comparison').html(
                        new Intl.NumberFormat('id-ID').format(comparisonAverageEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                    $('#average-energy-for-year-difference').html(
                        new Intl.NumberFormat('id-ID').format(energyYearAverageEnergy -
                            comparisonAverageEnergy) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>' +
                        ' <span style="color:' + ((averageEnergyPercentageDiff >= 0) ? '#48cf84' : '#ea5455') +
                        '">(' +
                        averageEnergyPercentageDiff.toFixed(2) + '%)</span>');

                    // Display average Energy by input
                    const averageEnergyInputPercentageDiff = ((energyYearAverageInput - comparisonAverageInput) /
                        comparisonAverageInput) * 100;
                    $('#average-energy-input').html(
                        new Intl.NumberFormat('id-ID').format(energyYearAverageInput) +
                        ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                    $('#average-energy-input-comparison').html(
                        new Intl.NumberFormat('id-ID').format(comparisonAverageInput) +
                        ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                    $('#average-energy-input-difference').html(
                        new Intl.NumberFormat('id-ID').format(energyYearAverageInput - comparisonAverageInput) +
                        ' <span style="font-size: 16px; font-weight: normal;">%</span>' +
                        ' <span style="color:' + ((averageEnergyInputPercentageDiff >= 0) ? '#48cf84' :
                            '#ea5455') + '">(' +
                        averageEnergyInputPercentageDiff.toFixed(2) + '%)</span>');
                });
            }

            function get_energy_chart(energy_year) {
                if (energyChart)
                    energyChart.updateSeries([{
                        data: []
                    }]);

                fetch_energy_data(energy_year, (response) => {
                    currentYearEnergyResponse = response;

                    energyChart.updateSeries([{
                        // data: resp.data
                        color: '#28C76F',
                        data: currentYearEnergyResponse.data
                    }]);

                    // Label
                    $('#total-energy-label').html("Total " + energy_year);
                    $('#average-energy-label').html("Daily Average " + energy_year);
                    $('#average-energy-input-label').html("Utilization " + energy_year);

                    // Display total Energy for the year
                    const totalEnergyForYear = currentYearEnergyResponse.total_energy_for_year;
                    $('#total-energy-for-year').html(new Intl.NumberFormat('id-ID').format(totalEnergyForYear) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                    // Display average Energy for the year
                    const averagEnergyForYear = currentYearEnergyResponse.average_energy_for_year;
                    $('#average-energy-for-year').html(new Intl.NumberFormat('id-ID').format(
                            averagEnergyForYear) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                    //Display average Energy by input
                    const averageEnergyForInput = currentYearEnergyResponse.average_energy_input;
                    $('#average_energy_input').html(new Intl.NumberFormat('id-ID').format(averageEnergyForInput) +
                        ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                });
            }

            // Energy Chart Statistic

            function compare_energy_chart_statistic(energy_year_comparison) {
                if (energyChartStatistic)
                    energyChartStatistic.updateSeries([{
                        data: []
                    }]);

                const energy_year = $("#energy-year-statistic").val();
                fetch_energy_data(energy_year_comparison,
                    (response) => {
                        comparisonYearEnergyResponse = response;

                        let comparisonData, comparisonAverageData, comparisonTotalEnergy, comparisonAverageEnergy,
                            comparisonAverageInput;
                        let energyYearData, energyYearAverageData, energyYearTotalEnergy, energyYearAverageEnergy,
                            energyYearAverageInput;

                        if (energy_year_comparison == new Date().getFullYear() || energy_year == new Date()
                            .getFullYear()) {
                            // Comparison year data
                            comparisonData = comparisonYearEnergyResponse.data_to_current_month;
                            comparisonAverageData = comparisonYearEnergyResponse
                                .average_energy_per_day_to_current_month;
                            comparisonTotalEnergy = comparisonYearEnergyResponse.total_energy_for_year_to_current_month;
                            comparisonAverageEnergy = comparisonYearEnergyResponse
                                .average_energy_for_year_to_current_month;
                            comparisonAverageInput = comparisonYearEnergyResponse.average_energy_input_to_current_month;

                            // Energy year data
                            energyYearData = currentYearEnergyResponse.data_to_current_month;
                            energyYearAverageData = currentYearEnergyResponse.average_energy_per_day_to_current_month;
                            energyYearTotalEnergy = currentYearEnergyResponse.total_energy_for_year_to_current_month;
                            energyYearAverageEnergy = currentYearEnergyResponse
                                .average_energy_for_year_to_current_month;
                            energyYearAverageInput = currentYearEnergyResponse.average_energy_input_to_current_month;
                        } else {
                            // Comparison year data
                            comparisonData = comparisonYearEnergyResponse.data;
                            comparisonAverageData = comparisonYearEnergyResponse.avarage_energy_per_day;
                            comparisonTotalEnergy = comparisonYearEnergyResponse.total_energy_for_year;
                            comparisonAverageEnergy = comparisonYearEnergyResponse.average_energy_for_year;
                            comparisonAverageInput = comparisonYearEnergyResponse.average_energy_input;

                            // Energy year data
                            energyYearData = currentYearEnergyResponse.data;
                            energyYearAverageData = currentYearEnergyResponse.avarage_energy_per_day;
                            energyYearTotalEnergy = currentYearEnergyResponse.total_energy_for_year;
                            energyYearAverageEnergy = currentYearEnergyResponse.average_energy_for_year;
                            energyYearAverageInput = currentYearEnergyResponse.average_energy_input;
                        }

                        energyStatisticOptions.yaxis[0].seriesName = energy_year
                        energyStatisticOptions.yaxis[2].seriesName = energy_year
                        energyStatisticOptions.yaxis[1].seriesName = "Average per Day " + energy_year,
                            energyStatisticOptions.yaxis[3].seriesName = "Average per Day " + energy_year,
                            energyChartStatistic.updateOptions(energyStatisticOptions)

                        energyChartStatistic.updateSeries([{
                            color: '#28C76F',
                            type: 'bar',
                            name: energy_year,
                            data: energyYearData
                        }, {
                            color: '#219bff',
                            type: 'line',
                            name: "Average per Day " + energy_year,
                            data: energyYearAverageData
                        }, {
                            color: '#FFA500',
                            type: 'bar',
                            name: energy_year_comparison,
                            data: comparisonData
                        }, {
                            color: '#EB5B00',
                            type: 'line',
                            name: "Average per Day " + energy_year_comparison,
                            data: comparisonAverageData
                        }]);

                        //label
                        $('#total-energy-statistic-label').html("Total " + energy_year);
                        $('#average-energy-statistic-label').html("Daily Average " + energy_year);
                        $('#average-energy-statistic-input-label').html("Utilization " + energy_year);
                        //comparison
                        $('#total-energy-statistic-comparison-label').html("Total " + energy_year_comparison);
                        $('#average-energy-statistic-comparison-label').html("Daily Average " + energy_year_comparison);
                        $('#average-energy-statistic-input-comparison-label').html("Utilization " +
                            energy_year_comparison);

                        const totalEnergyPercentageDiff = ((energyYearTotalEnergy - comparisonTotalEnergy) /
                            comparisonTotalEnergy) * 100;
                        $('#total-energy-for-year-statistic').html(
                            new Intl.NumberFormat('id-ID').format(energyYearTotalEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                        $('#total-energy-for-year-statistic-comparison').html(
                            new Intl.NumberFormat('id-ID').format(comparisonTotalEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                        $('#total-energy-for-year-statistic-difference').html(
                            new Intl.NumberFormat('id-ID').format(energyYearTotalEnergy - comparisonTotalEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>' +
                            ' <span style="color:' + ((totalEnergyPercentageDiff >= 0) ? '#48cf84' : '#ea5455') +
                            '">(' +
                            totalEnergyPercentageDiff.toFixed(2) + '%)</span>');

                        // Display average Energy for the year
                        const averageEnergyPercentageDiff = ((energyYearAverageEnergy - comparisonAverageEnergy) /
                            comparisonAverageEnergy) * 100;
                        $('#average-energy-for-year-statistic').html(
                            new Intl.NumberFormat('id-ID').format(energyYearAverageEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                        $('#average-energy-for-year-statistic-comparison').html(
                            new Intl.NumberFormat('id-ID').format(comparisonAverageEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                        $('#average-energy-for-year-statistic-difference').html(
                            new Intl.NumberFormat('id-ID').format(energyYearAverageEnergy -
                                comparisonAverageEnergy) +
                            ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>' +
                            ' <span style="color:' + ((averageEnergyPercentageDiff >= 0) ? '#48cf84' : '#ea5455') +
                            '">(' +
                            averageEnergyPercentageDiff.toFixed(2) + '%)</span>');

                        // Display average Energy by input
                        const averageEnergyInputPercentageDiff = ((energyYearAverageInput - comparisonAverageInput) /
                            comparisonAverageInput) * 100;
                        $('#average-energy-input-statistic').html(
                            new Intl.NumberFormat('id-ID').format(energyYearAverageInput) +
                            ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                        $('#average-energy-input-statistic-comparison').html(
                            new Intl.NumberFormat('id-ID').format(comparisonAverageInput) +
                            ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                        $('#average-energy-input-statistic-difference').html(
                            new Intl.NumberFormat('id-ID').format(energyYearAverageInput - comparisonAverageInput) +
                            ' <span style="font-size: 16px; font-weight: normal;">%</span>' +
                            ' <span style="color:' + ((averageEnergyInputPercentageDiff >= 0) ? '#48cf84' :
                                '#ea5455') + '">(' +
                            averageEnergyInputPercentageDiff.toFixed(2) + '%)</span>');
                    }
                );
            }

            function get_energy_chart_statistic(energy_year) {
                if (energyChartStatistic)
                    energyChartStatistic.updateSeries([{
                        data: []
                    }]);

                fetch_energy_data(energy_year, (response) => {
                    currentYearEnergyResponse = response;

                    energyChartStatistic.updateSeries([{
                        // data: resp.data
                        color: '#28C76F',
                        type: 'column',
                        name: 'Total ' + energy_year,
                        data: currentYearEnergyResponse.data
                    }, {
                        color: '#219bff',
                        type: 'line',
                        name: "AVG/Day " + energy_year,
                        data: currentYearEnergyResponse.avarage_energy_per_day
                    }]);

                    // Label
                    $('#total-energy-label').html("Total " + energy_year);
                    $('#average-energy-label').html("Daily Average " + energy_year);
                    $('#average-energy-input-label').html("Utilization " + energy_year);

                    // Display total Energy for the year
                    const totalEnergyForYear = currentYearEnergyResponse.total_energy_for_year;
                    $('#total-energy-for-year-statistic').html(new Intl.NumberFormat('id-ID').format(
                            totalEnergyForYear) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTU</span>');
                    // Display average Energy for the year
                    const averagEnergyForYear = currentYearEnergyResponse.average_energy_for_year;
                    $('#average-energy-for-year-statistic').html(new Intl.NumberFormat('id-ID').format(
                            averagEnergyForYear) +
                        ' <span style="font-size: 16px; font-weight: normal;">BBTUD</span>');
                    //Display average Energy by input
                    const averageEnergyForInput = currentYearEnergyResponse.average_energy_input;
                    $('#average_energy_input-statistic').html(new Intl.NumberFormat('id-ID').format(
                            averageEnergyForInput) +
                        ' <span style="font-size: 16px; font-weight: normal;">%</span>');
                });
            }
        @endif

        @if (in_array('chart_jumlah_sts', $dashboardAccess) || Auth::user()->isAdmin())
            get_lng_sts_chart();
            $("#sts-year").on('change', function() {
                stsChart.updateSeries([])
                get_lng_sts_chart();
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
                yaxis: [{
                    labels: {
                        formatter: function(val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        }
                    }
                }],
                tooltip: {
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
                        var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
                        return `<div style="padding: 1em">Jumlah STS:${data.y}</div>`;
                    }
                }
            };
            var stsChart = new ApexCharts(document.querySelector("#sts-chart"), stsOptions);
            stsChart.render();

            function get_lng_sts_chart() {
                const sts_year = $("#sts-year").val();

                $.ajax({
                    url: `{{ route('dashboard.get_sts_chart') }}`,
                    type: 'post',
                    data: {
                        "_token": `{{ csrf_token() }}`,
                        "year": sts_year
                    },
                    success: function(resp) {
                        stsChart.updateSeries([{
                            data: resp
                        }])
                    },
                    error: function(err) {
                        alert(err.responseJSON.message);
                    }
                })
            }
        @endif

        @if (in_array('chart_bog', $dashboardAccess) || Auth::user()->isAdmin())
            get_bog_fsru_chart();
            $("#bog-fsru-year").on('change', function() {
                bogFSRUChart.updateSeries([])
                get_bog_fsru_chart();
            })

            var bogFSRUOptions = {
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
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
                        var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
                        return `
              <div style="padding: 1em">
              <table>
                <tr>
                  <td><strong>Max</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.max}</td>
                </tr>
                <tr>
                  <td><strong>Min</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.min}</td>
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
            var bogFSRUChart = new ApexCharts(document.querySelector("#bog-fsru-chart"), bogFSRUOptions);
            bogFSRUChart.render();

            function get_bog_fsru_chart() {
                const bog_year = $("#bog-fsru-year").val();

                $.ajax({
                    url: `{{ route('dashboard.bog_chart') }}`,
                    type: 'post',
                    data: {
                        "_token": `{{ csrf_token() }}`,
                        "year": bog_year,
                        "type": "fsru"
                    },
                    success: function(resp) {
                        bogFSRUChart.updateSeries([{
                            data: resp
                        }])
                    },
                    error: function(err) {
                        alert(err.responseJSON.message);
                    }
                })
            }

            // chart TUA

            get_bog_tua_chart();
            $("#bog-tua-year").on('change', function() {
                bogTUAChart.updateSeries([])
                get_bog_tua_chart();
            })
            $("#bog-tua-company").on('change', function() {
                bogTUAChart.updateSeries([])
                get_bog_tua_chart();
            })

            var bogTUAOptions = {
                chart: {
                    type: 'bar',
                    height: 400,
                    stacked: false,
                },
                series: [],
                dataLabels: {
                    enabled: false
                },
                noData: {
                    text: 'Loading...'
                },
                tooltip: {
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex,
                        w
                    }) {
                        var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];
                        return `
              <div style="padding: 1em">
              <table>
                <tr>
                  <td><strong>Max</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.max}</td>
                </tr>
                <tr>
                  <td><strong>Min</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.min}</td>
                </tr>
                <tr>
                  <td><strong>Avg</strong></td>
                  <td>:</td>
                  <td style="text-align: right">${data.mean}</td>
                </tr>
              </table>
            `;
                    }
                },
                xaxis: {
                    type: 'category',
                    position: 'bottom',
                    labels: {
                        show: true
                    },
                    axisBorder: {
                        show: true
                    },
                    axisTicks: {
                        show: true
                    },
                },
                yaxis: {
                    forceNiceScale: true,
                    axisBorder: {
                        show: true
                    },
                    axisTicks: {
                        show: true
                    }
                },
                annotations: {
                    yaxis: [{
                        y: 0,
                        borderColor: '#999',
                        strokeDashArray: 0,
                        borderWidth: 3,
                        label: {
                            text: '0%',
                            style: {
                                color: "#000",
                                background: "#fff",
                                fontSize: '10px'
                            }
                        }
                    }]
                }
            };


            var bogTUAChart = new ApexCharts(document.querySelector("#bog-tua-chart"), bogTUAOptions);
            bogTUAChart.render();

            function get_bog_tua_chart() {
                const year = $("#bog-tua-year").val();
                const company = $("#bog-tua-company").val();

                $.ajax({
                    url: `{{ route('dashboard.bog_chart') }}`,
                    type: 'POST',
                    data: {
                        "_token": `{{ csrf_token() }}`,
                        "year": year,
                        "company": company,
                        "type": "tua"
                    },
                    success: function(resp) {
                        if (company === 'pgnpln') {
                            bogTUAChart.updateOptions({
                                chart: {
                                    stacked: true
                                },
                            });
                            bogTUAChart.updateSeries([{
                                    name: 'PLN',
                                    data: resp.pln
                                },
                                {
                                    name: 'PGN',
                                    data: resp.pgn
                                }
                            ]);
                        } else {
                            bogTUAChart.updateOptions({
                                chart: {
                                    stacked: false
                                },
                                tooltip: {
                                    shared: false
                                }
                            });
                            bogTUAChart.updateSeries([{
                                name: company.toUpperCase(),
                                data: resp
                            }]);
                        }

                    },
                    error: function(err) {
                        alert(err.responseJSON?.message || 'Error');
                    }
                });
            }
        @endif

        @if (in_array('laporan_proyeksi', $dashboardAccess) || Auth::user()->isAdmin())
            $('#lngSupplyProjection').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                autowidth: false,
                ajax: "{!! route('dashboard.lng_supply_report') !!}",
                lengthMenu: [
                    [5, 10, 25, 50],
                    [5, 10, 25, 50],
                ],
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
                        data: function(data) {
                            return moment(data.est_departure).format('LL')
                        },
                        name: 'est_departure',
                        class: 'text-nowrap'
                    },
                    {
                        data: function(data) {
                            return moment(data.est_arrival).format('LL')
                        },
                        name: 'est_arrival',
                        class: 'text-nowrap'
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
                        data: function(data) {
                            return new Intl.NumberFormat("id-ID").format(data.lng_nominated);
                        },
                        name: 'lng_nominated'
                    },
                    {
                        data: function(data) {
                            return new Intl.NumberFormat("id-ID").format(data.realization);
                        },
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
                        searchable: false,
                    }
                ],
                order: [
                    [3, 'desc']
                ]
            })
        @endif

        @if (in_array('laporan_laytime', $dashboardAccess) || Auth::user()->isAdmin())
            $('#laytimeDemurrage').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 3
                },
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                autowidth: false,
                ajax: "{!! route('dashboard.laytime_report') !!}",
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'cargo_owner',
                        name: 'cargo_owner',
                    },
                    {
                        data: 'lng_carrier',
                        name: 'lng_carrier',
                    },
                    {
                        data: function(data) {
                            return moment(data.ship_nomination.scheduled_loading).format('LL')
                        },
                        name: 'ship_nomination.scheduled_loading',
                        class: 'text-nowrap'
                    },
                    {
                        data: function(data) {
                            return moment(data.ship_nomination.scheduled_unloading).format('LL')
                        },
                        name: 'ship_nomination.scheduled_unloading',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'ship_name',
                        name: 'ship_name',
                    },
                    {
                        data: 'sts_date',
                        name: 'sts_date',
                    },
                    {
                        data: 'tank_condition',
                        name: 'tank_condition',
                    },
                    {
                        data: function(data) {
                            return new Intl.NumberFormat("id-ID").format(data.gross_volume);
                        },
                        name: 'gross_volume',
                    },
                    {
                        data: function(data) {
                            return new Intl.NumberFormat("id-ID").format(data.net_energy);
                        },
                        name: 'net_energy',
                    },
                    {
                        data: 'allowed_time',
                        name: 'allowed_time',
                    },
                    {
                        data: 'realization_laytime',
                        name: 'realization_laytime',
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
                order: [
                    [4, 'desc']
                ],
                lengthMenu: [
                    [5, 10, 25, 50],
                    [5, 10, 25, 50],
                ],
            })
        @endif

        @if (in_array('laporan_nominasi_lng', $dashboardAccess) || Auth::user()->isAdmin())
            $('#lngNomination').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                ajax: "{!! route('dashboard.lng_nomination_report') !!}",
                order: [
                    [2, 'desc']
                ],
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'client_name',
                        name: 'client_name',
                    },
                    {
                        data: function(data) {
                            return moment(data.nomination_date).format('DD MMMM YYYY HH:mm');
                        },
                        name: 'nomination_date',
                    },
                    {
                        data: function(data) {
                            return moment(data.effective_date).format('DD MMMM YYYY HH:mm');
                        },
                        name: 'effective_date',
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
                    @if (Auth::user()->userInfo->type != 2)
                        {
                            data: 'confirmation_bbtud',
                            name: 'confirmation_bbtud',
                        },
                    @endif {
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
                    @if (Auth::user()->userInfo->type != 2)
                        {
                            data: 'availability_mmscfd',
                            name: 'availability_mmscfd',
                        },
                    @endif {
                        data: 'raw_status',
                        name: 'raw_status',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        visible: false,
                        searchable: false,
                    },
                ],
                @if (Auth::user()->userInfo->type != 2)
                    order: [
                        [12, 'desc']
                    ],
                @else
                    order: [
                        [10, 'desc']
                    ],
                @endif
                lengthMenu: [
                    [5, 10, 25, 50],
                    [5, 10, 25, 50],
                ],
            })
        @endif

        @if (in_array('laporan_keluhan_pelanggan', $dashboardAccess) || Auth::user()->isAdmin())
            $('#keluhanPelanggan').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                processing: true,
                serverSide: true,
                ajax: "{!! route('dashboard.keluhan_report') !!}",
                autoWidth: false,
                order: [
                    [3, 'desc']
                ],
                columns: [{
                        data: null,
                        sortable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'no_keluhan',
                        name: 'no_keluhan'
                    },
                    {
                        data: 'identitas_pelapor',
                        name: 'identitas_pelapor'
                    },
                    {
                        data: function(data) {
                            return moment(data.created_at).format('LLL')
                        },
                        name: 'created_at',
                        width: "40%"
                    },
                    {
                        data: function(data) {
                            return `Divisi ${data.penanggung_jawab.name}`;
                        },
                        name: 'penanggung_jawab.name'
                    },
                    {
                        data: function(data) {
                            return data.divisi_terkait ? `Divisi ` + data.divisi_terkait.name : "-";
                        },
                        name: 'divisi_terkait.name'
                    },
                    {
                        data: function(data) {
                            return data.waktu_selesai ? moment(data.waktu_selesai).format('LLL') : "-";
                        },
                        name: 'waktu_selesai',
                        width: "40%"
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        visible: false,
                        searchable: false,
                    },
                ],
                order: [
                    [8, 'desc']
                ],
                lengthMenu: [
                    [5, 10, 25, 50],
                    [5, 10, 25, 50],
                ],
                autoWidth: false
            });
        @endif

        @if (in_array('laporan_administrasi_kontrak', $dashboardAccess) || Auth::user()->isAdmin())
            $('#administrationContract').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: "{!! route('dashboard.administrasi_kontrak_report') !!}",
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
                        data: function(data) {
                            return moment(data.start_date).format('LL')
                        },
                        name: 'start_date'
                    },
                    {
                        data: function(data) {
                            return moment(data.end_date).format('LL')
                        },
                        name: 'end_date'
                    },
                    {
                        data: function(data) {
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
                        searchable: false,
                        visible: false
                    },
                ],
                order: [
                    [5, 'desc']
                ],
                lengthMenu: [
                    [5, 10, 25, 50],
                    [5, 10, 25, 50],
                ],
            })
        @endif

        @if (in_array('laporan_dokumen_acuan_kerja', $dashboardAccess) || Auth::user()->isAdmin())
            $('#workReferenceDocument').DataTable({
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 1
                },
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: "{!! route('workReference.index') !!}",
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'wrd_name',
                        name: 'wrd_name',
                    },
                    {
                        data: 'document_number',
                        name: 'document_number'
                    },
                    {
                        data: 'document_type',
                        name: 'document_type'
                    },
                    {
                        data: function(data) {
                            if (data.status_text == null)
                                return `<span class="badge bg-label-info" data-sortable-duration="1970-01-01">-</span>`;

                            return `<span class="badge bg-label-${data.status_color}" data-sortable-duration="${data.sortable_duration}">${ data.status_text }</span>`;
                        },
                        name: 'status'
                    },
                    {
                        data: function(data) {
                            return moment(data.start_date).format('LL')
                        },
                        name: 'start_date'
                    },
                    {
                        data: function(data) {
                            return moment(data.end_date).format('LL')
                        },
                        name: 'end_date'
                    },
                    {
                        data: function(data) {
                            return data.revisions_count > 1 ? `${data.revisions_count - 1} Revisi` : `-`;
                        },
                        name: 'revisions_count'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        searchable: false,
                        visible: false
                    },
                ],
                order: [
                    [5, 'desc']
                ]
            });
        @endif

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
        });
    </script>
@endsection
