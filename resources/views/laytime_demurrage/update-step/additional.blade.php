@extends('include/admin-header', ['activePage' => 'laytimeDemurrage'])
@section('container')
    <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Laytime & Demurrage</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center" style="margin: 5%;height: 100%;">
                <!-- Ajax Sourced Server-side -->
                <div class="card">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Informasi Tambahan</h5>
                        </div>
                        <hr />
                        <form action="{{ route('laytimeDemurrage.updateAdditional', $laytimeDemurrage->id) }}"
                            method="post" id="storeRequestInformation" enctype="multipart/form-data"
                            class="needs-validation" novalidate>
                            {{ method_field('PUT') }}
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startPurgingVaporLine">Start Purging Vapor
                                        Line</label>
                                    <div class="input-group date" id="startPurgingVaporLine" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startPurgingVaporLine" data-target="#startPurgingVaporLine"
                                            name="startPurgingVaporLine"
                                            value="{{ !is_null($laytimeDemurrage->start_purging_vapor_line) ? \Carbon\Carbon::parse($laytimeDemurrage->start_purging_vapor_line)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#startPurgingVaporLine"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                    <input type="hidden" class="form-control" name="laytimeDemurrageId"
                                        value="{{ $laytimeDemurrage->id }}" required />
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedPurgingVaporLine">Completed Purging
                                        Vapor Line</label>
                                    <div class="input-group date" id="completedPurgingVaporLine"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedPurgingVaporLine" data-target="#completedPurgingVaporLine"
                                            name="completedPurgingVaporLine"
                                            value="{{ !is_null($laytimeDemurrage->completed_purging_vapor_line) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_purging_vapor_line)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedPurgingVaporLine"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startPurgingLiquidLine">Start Purging Liquid
                                        Line</label>
                                    <div class="input-group date" id="startPurgingLiquidLine" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startPurgingLiquidLine" data-target="#startPurgingLiquidLine"
                                            name="startPurgingLiquidLine"
                                            value="{{ !is_null($laytimeDemurrage->start_purging_liquid_line) ? \Carbon\Carbon::parse($laytimeDemurrage->start_purging_liquid_line)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#startPurgingLiquidLine"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedPurgingLiquidLine">Completed Purging
                                        Liquid Line</label>
                                    <div class="input-group date" id="completedPurgingLiquidLine"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedPurgingLiquidLine" data-target="#completedPurgingLiquidLine"
                                            name="completedPurgingLiquidLine"
                                            value="{{ !is_null($laytimeDemurrage->completed_purging_liquid_line) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_purging_liquid_line)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedPurgingLiquidLine"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="lngcResumeDualBurning">LNGC Resume Dual
                                        Burning</label>
                                    <div class="input-group date" id="lngcResumeDualBurning" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="lngcResumeDualBurning" data-target="#lngcResumeDualBurning"
                                            name="lngcResumeDualBurning"
                                            value="{{ (is_null($laytimeDemurrage->lngc_resume_dual_burning)
                                                    ? null
                                                    : !is_null($laytimeDemurrage->lngc_resume_dual_burning))
                                                ? \Carbon\Carbon::parse($laytimeDemurrage->lngc_resume_dual_burning)->format('d-m-Y H:i')
                                                : '' }}" />
                                        <div class="input-group-append" data-target="#lngcResumeDualBurning"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startWarmEsdTest">Start Warm ESD Test</label>
                                    <div class="input-group date" id="startWarmEsdTest" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startWarmEsdTest" data-target="#startWarmEsdTest" name="startWarmEsdTest"
                                            value="{{ (is_null($laytimeDemurrage->start_warm_esd_test)
                                                    ? null
                                                    : !is_null($laytimeDemurrage->start_warm_esd_test))
                                                ? \Carbon\Carbon::parse($laytimeDemurrage->start_warm_esd_test)->format('d-m-Y H:i')
                                                : '' }}" />
                                        <div class="input-group-append" data-target="#startWarmEsdTest"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedWarmEsdTest">Completed Warm ESD
                                        Test</label>
                                    <div class="input-group date" id="completedWarmEsdTest" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedWarmEsdTest" data-target="#completedWarmEsdTest"
                                            name="completedWarmEsdTest"
                                            value="{{ !is_null($laytimeDemurrage->completed_warm_esd_test) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_warm_esd_test)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedWarmEsdTest"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startColdEsdTest">Start Cold ESD Test</label>
                                    <div class="input-group date" id="startColdEsdTest" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startColdEsdTest" data-target="#startColdEsdTest" name="startColdEsdTest"
                                            value="{{ (is_null($laytimeDemurrage->start_cold_esd_test)
                                                    ? null
                                                    : !is_null($laytimeDemurrage->start_cold_esd_test))
                                                ? \Carbon\Carbon::parse($laytimeDemurrage->start_cold_esd_test)->format('d-m-Y H:i')
                                                : '' }}" />
                                        <div class="input-group-append" data-target="#startColdEsdTest"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedColdEsdTest">Completed Cold ESD
                                        Test</label>
                                    <div class="input-group date" id="completedColdEsdTest" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedColdEsdTest" data-target="#completedColdEsdTest"
                                            name="completedColdEsdTest"
                                            value="{{ (is_null($laytimeDemurrage->completed_cold_esd_test)
                                                    ? null
                                                    : !is_null($laytimeDemurrage->completed_cold_esd_test))
                                                ? \Carbon\Carbon::parse($laytimeDemurrage->completed_cold_esd_test)->format('d-m-Y H:i')
                                                : '' }}" />
                                        <div class="input-group-append" data-target="#completedColdEsdTest"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startPurgingLiquidHose">Start Purging Liquid
                                        Hose</label>
                                    <div class="input-group date" id="startPurgingLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startPurgingLiquidHose" data-target="#startPurgingLiquidHose"
                                            name="startPurgingLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->start_purging_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->start_purging_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#startPurgingLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedPurgingLiquidHose">Completed Purging
                                        Liquid Hose</label>
                                    <div class="input-group date" id="completedPurgingLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedPurgingLiquidHose" data-target="#completedPurgingLiquidHose"
                                            name="completedPurgingLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_purging_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_purging_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedPurgingLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="startPurgingVaporHose">Start Purging Vapor
                                        Hose</label>
                                    <div class="input-group date" id="startPurgingVaporHose" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="startPurgingVaporHose" data-target="#startPurgingVaporHose"
                                            name="startPurgingVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->start_purging_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->start_purging_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#startPurgingVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedPurgingVaporHose">Completed Purging
                                        Vapor Hose</label>
                                    <div class="input-group date" id="completedPurgingVaporHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedPurgingVaporHose" data-target="#completedPurgingVaporHose"
                                            name="completedPurgingVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_purging_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_purging_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedPurgingVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between m-2 align-items-center">
                                    <a href="{{ route('laytimeDemurrage.editSts', $laytimeDemurrage->id) }}"
                                        class="btn btn-secondary mx-2" id="back">
                                        <i class="ti ti-arrow-left"></i>
                                        Kembali
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Lanjut</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /Default Icons Wizard -->
                </div>
            </div>
        </div>
    </div>
@endsection


@section('javascript')
    <script type="text/javascript">
        $('#flatpickr-date').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date").prop('readonly', false)
        $('#flatpickr-date2').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date2").prop('readonly', false)
        $(document).ready(function() {
            const today = new Date();

            //Date and time picker
            $('#startPurgingVaporLine').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedPurgingVaporLine').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedPurgingLiquidLine').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#lngcResumeDualBurning').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#startWarmEsdTest').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedWarmEsdTest').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#startColdEsdTest').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedColdEsdTest').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#startPurgingLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedPurgingLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#startPurgingVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedPurgingVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#startPurgingLiquidLine').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });
        });
    </script>
@endsection
