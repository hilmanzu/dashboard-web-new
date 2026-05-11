@extends('include/admin-header', ['activePage' => 'databaseOperation'])
@section('container')
    <style>
        /* table th {
                        white-space: nowrap;
                      } */
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Database Operation'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <form action="{!! route('databaseOperation.index') !!}">
                        <div class="d-flex m-3 align-items-center justify-content-center flex-row">
                            <div class="form-group mb-3 mx-3">
                                <label for="">Tanggal Awal</label>
                                <input type="text" class="form-control datepicker" name="start_date"
                                    id="datepicker-startdate" value="<?php echo request()->query('start_date') ? request()->query('start_date') : date('Y-m-d', strtotime('now')); ?>" />
                            </div>
                            <div class="form-group">
                                <div class="form-group mb-3">
                                    <label for="">Tanggal Akhir</label>
                                    <input type="text" class="form-control datepicker" name="end_date"
                                        id="datepicker-enddate" value="<?php echo request()->query('end_date') ? request()->query('end_date') : date('Y-m-d', strtotime('now')); ?>" />
                                </div>
                            </div>
                            <button class="btn btn-outline-info" style="margin-left: 24px" type="submit">Filter</button>
                            @if (request()->query('start_date') && request()->query('end_date'))
                                <a class="btn btn-outline-danger text-danger" href="{!! route('databaseOperation.index') !!}"
                                    style="margin-left: 24px">Hapus Filter
                                </a>
                            @endif
                        </div>
                    </form>
                    @if (request()->query('start_date') && request()->query('end_date'))
                        <div class="d-flex m-3 align-items-center">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#exportdatabaseoperation"
                                style="height: 38px;max-width: 222px;margin-right: 16px">
                                Export<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            <div class="modal fade" id="exportdatabaseoperation" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title">Filter</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 col-md-3 align-items-center justify-content-center">
                                        <a class="btn btn-success btn-lg w-100"
                                            href="{!! route('databaseOperation.export', ['type' => 'fsru']) . '?' !!}{{ !isset($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'] }}">FSRU</a>
                                    </div>
                                    <div class="col-12 col-md-3 align-items-center justify-content-center">
                                        <a class="btn btn-info btn-lg w-100"
                                            href="{!! route('databaseOperation.export', ['type' => 'orf']) . '?' !!}{{ !isset($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'] }}">ORF</a>
                                    </div>
                                    <div class="col-12 col-md-3 align-items-center justify-content-center">
                                        <a class="btn btn-warning btn-lg w-100"
                                            href="{!! route('databaseOperation.export', ['type' => 'ots']) . '?' !!}{{ !isset($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'] }}">OTS</a>
                                    </div>
                                    <div class="col-12 col-md-3 align-items-center justify-content-center">
                                        <a class="btn btn-default btn-lg w-100"
                                            href="{!! route('databaseOperation.export', ['type' => 'bog']) . '?' !!}{{ !isset($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'] }}">BOG
                                            Warranty</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-body mx-3">
                    <ul class="nav nav-tabs" id="tabDbOperation" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="fsru-tab" data-bs-toggle="tab" data-bs-target="#fsru"
                                type="button" role="tab" aria-controls="fsru" aria-selected="true"
                                data-table="tableFsru">FSRU Operation</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="orf-tab" data-bs-toggle="tab" data-bs-target="#orf"
                                type="button" role="tab" aria-controls="orf" aria-selected="false"
                                data-table="tableOrf">ORF Operation</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ots-tab" data-bs-toggle="tab" data-bs-target="#ots"
                                type="button" role="tab" aria-controls="ots" aria-selected="false"
                                data-table="tableOts">OTS Operation</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="bog-tab" data-bs-toggle="tab" data-bs-target="#bog"
                                type="button" role="tab" aria-controls="bog" aria-selected="false"
                                data-table="tableBogWarranty">BOG Warranty</button>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content p-0" id="contentTabDbOperation">
                <div class="tab-pane fade show active" id="fsru" role="tabpanel" aria-labelledby="fsru-tab">
                    <div class="card mx-4 my-4">
                        <div class="rounded mx-3 my-4"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <table id="tableFsru" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date</th>
                                        <th>LNG Inventory <small>(㎥)</small></th>
                                        <th>MDO Stock <small>(Ton)</small></th>
                                        <th>BOG <small>(Ton)</small></th>
                                        <th>Pressure FSRU <small>(PSI)</small></th>
                                        <th>Temp. FSRU <small>(⁰C)</small></th>
                                        <th>Level Tank 1 <small>(meter)</small></th>
                                        <th>Level Tank 2 <small>(meter)</small></th>
                                        <th>Level Tank 3 <small>(meter)</small></th>
                                        <th>Level Tank 4 <small>(meter)</small></th>
                                        <th>Temperature Tank 1 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 2 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 3 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 4 <small>(⁰C)</small></th>
                                        <th>Pressure Tank 1 <small>(kpa)</small></th>
                                        <th>Pressure Tank 2 <small>(kpa)</small></th>
                                        <th>Pressure Tank 3 <small>(kpa)</small></th>
                                        <th>Pressure Tank 4 <small>(kpa)</small></th>
                                        <th>Cargo Aktivities</th>
                                        <th>Note</th>
                                        <th>Operator</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="orf" role="tabpanel" aria-labelledby="orf-tab">
                    <div class="card mx-4 my-4">
                        <div class="rounded mx-3 my-4"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <table id="tableOrf" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date</th>
                                        <th>Pressure Upstream (PSI)</th>
                                        <th>Temperature Upstream (⁰F)</th>
                                        <th>Pressure Downstream (PSI)</th>
                                        <th>Temperature Downstream (⁰F)</th>
                                        <th>Nomination (BBTU)</th>
                                        <th>Volume Delivery (MMSCF)</th>
                                        <th>Energy Delivery (BBTU)</th>
                                        <th>GHV (BTU/SCF)</th>
                                        <th>Dewpoint (⁰F)</th>
                                        <th>Allocation</th>
                                        <th>Note</th>
                                        <th>Operator</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="ots" role="tabpanel" aria-labelledby="ots-tab">
                    <div class="card mx-4 my-4">
                        <div class="rounded mx-3 my-4"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <table id="tableOts" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date</th>
                                        <th>Source</th>
                                        <th>Pressure Upstream (PSI)</th>
                                        <th>Temperature Upstream (⁰F)</th>
                                        <th>Pressure Down (PSI)</th>
                                        <th>Temperature Downstream (⁰F)</th>
                                        <th>Volume Delivery (MMSCF)</th>
                                        <th>Energy Delivery (BBTU)</th>
                                        <th>GHV (BTU/SCF)</th>
                                        <th>Dewpoint (⁰F)</th>
                                        <th>Note</th>
                                        <th>Operator</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="bog" role="tabpanel" aria-labelledby="bog-tab">
                    <div class="card mx-4 my-4">
                        <div class="rounded mx-3 my-4"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <table id="tableBogWarranty" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date</th>
                                        <th>GHV Conversion (MMBtu/m³)</th>
                                        <th>Total LNG Consumption(MMBtu)</th>
                                        <th>Total BOG (㎥)</th>
                                        <th>Allowed BOG (㎥)</th>
                                        <th>BOG Percentage (%)</th>
                                        <th>Temperature Tank 1 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 2 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 3 <small>(⁰C)</small></th>
                                        <th>Temperature Tank 4 <small>(⁰C)</small></th>
                                        <th>Pressure Tank 1 <small>(kpa)</small></th>
                                        <th>Pressure Tank 2 <small>(kpa)</small></th>
                                        <th>Pressure Tank 3 <small>(kpa)</small></th>
                                        <th>Pressure Tank 4 <small>(kpa)</small></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('javascript')
        <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
        </script>
        <script>
            moment.locale('id')

            const startpicker = $("#datepicker-startdate").datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
            }).on('changeDate', function(selected) {
                var minDate = new Date(selected.date.valueOf());
                $("#datepicker-enddate").datepicker('setStartDate', minDate);
            });;


            const endpicker = $("#datepicker-enddate").datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
            });

            const tableFsru = $('#tableFsru').DataTable({
                searching: true,
                scrollX: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 2
                },
                ajax: {
                    url: "{!! route('databaseOperation.get_fsru') !!}",
                    data: function(d) {
                        if (getUrlVars() && getUrlVars()['start_date'] && getUrlVars()['end_date']) {
                            return jQuery.extend({}, d, {
                                start_date: getUrlVars()['start_date'],
                                end_date: getUrlVars()['end_date'],
                            });
                        }
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: function(data) {
                            return moment(data.Date).format('LL')
                        },
                        name: 'Date',
                        // searchable: false
                    },
                    {
                        data: 'LNG_Inventory',
                        name: 'LNG_Inventory',
                        searchable: false,
                    },
                    {
                        data: 'MDO_Stock',
                        name: 'MDO_Stock',
                        searchable: false,
                    },
                    {
                        data: 'BOG',
                        name: 'BOG',
                        searchable: false,
                    },
                    {
                        data: 'P_FSRU',
                        name: 'P_FSRU',
                        searchable: false,
                    },
                    {
                        data: 'T_FSRU',
                        name: 'T_FSRU',
                        searchable: false,
                    },
                    {
                        data: 'L1',
                        name: 'L1',
                        searchable: false,
                    },
                    {
                        data: 'L2',
                        name: 'L2',
                        searchable: false,
                    },
                    {
                        data: 'L3',
                        name: 'L3',
                        searchable: false,
                    },
                    {
                        data: 'L4',
                        name: 'L4',
                        searchable: false,
                    },
                    {
                        data: 'T1',
                        name: 'T1',
                        searchable: false,
                    },
                    {
                        data: 'T2',
                        name: 'T2',
                        searchable: false,
                    },
                    {
                        data: 'T3',
                        name: 'T3',
                        searchable: false,
                    },
                    {
                        data: 'T4',
                        name: 'T4',
                        searchable: false,
                    },
                    {
                        data: 'P1',
                        name: 'P1',
                        searchable: false,
                    },
                    {
                        data: 'P2',
                        name: 'P2',
                        searchable: false,
                    },
                    {
                        data: 'P3',
                        name: 'P3',
                        searchable: false
                    },
                    {
                        data: 'P4',
                        name: 'P4',
                        searchable: false,
                    },
                    {
                        data: 'Cargo_Aktivities',
                        name: 'Cargo_Aktivities'
                    },
                    {
                        data: 'Note_FSRU',
                        name: 'Note_FSRU'
                    },
                    {
                        data: 'Operator',
                        name: 'Operator'
                    }
                ],
                order: [
                    [1, 'desc']
                ],
            });

            const tableOrf = $('#tableOrf').DataTable({
                searching: true,
                scrollX: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 2
                },
                ajax: {
                    url: "{!! route('databaseOperation.get_orf') !!}",
                    data: function(d) {
                        if (getUrlVars() && getUrlVars()['start_date'] && getUrlVars()['end_date']) {
                            return jQuery.extend({}, d, {
                                start_date: getUrlVars()['start_date'],
                                end_date: getUrlVars()['end_date'],
                            });
                        }
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: function(data) {
                            return moment(data.Date).format('LL')
                        },
                        name: 'Date',
                        // searchable: false
                    },
                    {
                        data: 'Pup',
                        name: 'Pup',
                        searchable: false
                    },
                    {
                        data: 'Tup',
                        name: 'Tup',
                        searchable: false
                    },
                    {
                        data: 'Pdown',
                        name: 'Pdown',
                        searchable: false
                    },
                    {
                        data: 'Tdown',
                        name: 'Tdown',
                        searchable: false
                    },
                    {
                        data: 'Nomination',
                        name: 'Nomination',
                        searchable: false
                    },
                    {
                        data: 'Volume_Delivery',
                        name: 'Volume_Delivery',
                        searchable: false
                    },
                    {
                        data: 'Energy_Delivery',
                        name: 'Energy_Delivery',
                        searchable: false
                    },
                    {
                        data: 'GHV',
                        name: 'GHV',
                        searchable: false
                    },
                    {
                        data: 'Dewpoint',
                        name: 'Dewpoint',
                        searchable: false
                    },
                    {
                        data: 'Allocation',
                        name: 'Allocation',
                    },
                    {
                        data: 'Note_orf',
                        name: 'Note_orf',
                    },
                    {
                        data: 'Operator',
                        name: 'Operator',
                    }
                ],
                order: [
                    [1, 'desc']
                ]
            });


            const tableOts = $('#tableOts').DataTable({
                searching: true,
                scrollX: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 2
                },
                ajax: {
                    url: "{!! route('databaseOperation.get_ots') !!}",
                    data: function(d) {
                        if (getUrlVars() && getUrlVars()['start_date'] && getUrlVars()['end_date']) {
                            return jQuery.extend({}, d, {
                                start_date: getUrlVars()['start_date'],
                                end_date: getUrlVars()['end_date'],
                            });
                        }
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: function(data) {
                            return moment(data.Date).format('LL')
                        },
                        name: 'Date',
                        // searchable: false
                    },
                    {
                        data: 'Source',
                        name: 'Source'
                    },
                    {
                        data: 'Pup',
                        name: 'Pup',
                        searchable: false
                    },
                    {
                        data: 'Tup',
                        name: 'Tup',
                        searchable: false
                    },
                    {
                        data: 'Pdown',
                        name: 'Pdown',
                        searchable: false
                    },
                    {
                        data: 'Tdown',
                        name: 'Tdown',
                        searchable: false
                    },
                    {
                        data: 'Volume_Delivery',
                        name: 'Volume_Delivery',
                        searchable: false
                    },
                    {
                        data: 'Energy_Delivery',
                        name: 'Energy_Delivery',
                        searchable: false
                    },
                    {
                        data: 'GHV',
                        name: 'GHV',
                        searchable: false
                    },
                    {
                        data: 'Dewpoint',
                        name: 'Dewpoint',
                        searchable: false
                    },
                    {
                        data: 'Note_ots',
                        name: 'Note_ots',
                    },
                    {
                        data: 'Operator',
                        name: 'Operator',
                    }
                ],
                order: [
                    [1, 'desc']
                ]
            });


            const tableBogWarranty = $('#tableBogWarranty').DataTable({
                searching: true,
                scrollX: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 2
                },
                ajax: {
                    url: "{!! route('databaseOperation.get_fsru') !!}",
                    data: function(d) {
                        if (getUrlVars() && getUrlVars()['start_date'] && getUrlVars()['end_date']) {
                            return jQuery.extend({}, d, {
                                start_date: getUrlVars()['start_date'],
                                end_date: getUrlVars()['end_date'],
                            });
                        }
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: function(data) {
                            return moment(data.Date).format('LL')
                        },
                        name: 'Date',
                        // searchable: false
                    },
                    {
                        data: 'ghv_conversion',
                        name: 'ghv_conversion',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'Total_NG_Consumption',
                        name: 'Total_NG_Consumption',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'total_bog',
                        name: 'total_bog',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'allowed_bog',
                        name: 'allowed_bog',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'bog_percentage',
                        name: 'bog_percentage',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'T1',
                        name: 'T1',
                        searchable: false,
                    },
                    {
                        data: 'T2',
                        name: 'T2',
                        searchable: false,
                    },
                    {
                        data: 'T3',
                        name: 'T3',
                        searchable: false,
                    },
                    {
                        data: 'T4',
                        name: 'T4',
                        searchable: false,
                    },
                    {
                        data: 'P1',
                        name: 'P1',
                        searchable: false,
                    },
                    {
                        data: 'P2',
                        name: 'P2',
                        searchable: false,
                    },
                    {
                        data: 'P3',
                        name: 'P3',
                        searchable: false
                    },
                    {
                        data: 'P4',
                        name: 'P4',
                        searchable: false,
                    },
                ],
                order: [
                    [1, 'desc']
                ],
            });

            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(event) {
                tableFsru.columns.adjust().draw();
                tableOrf.columns.adjust().draw();
                tableOts.columns.adjust().draw();
                tableBogWarranty.columns.adjust().draw();
            })


            function getUrlVars() {
                var vars = [],
                    hash;
                var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
                for (var i = 0; i < hashes.length; i++) {
                    hash = hashes[i].split('=');
                    vars.push(hash[0]);
                    vars[hash[0]] = hash[1];
                }
                return vars;
            }
        </script>
    @endsection
