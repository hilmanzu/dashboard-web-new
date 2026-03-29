@php
    $sheets = $enums->getSheets();
@endphp

@extends('include/admin-header', ['activePage' => $activePage])
@section('container')
    <style>
        table tr th,
        table tr td {
            white-space: nowrap;
        }

        .dropdown-toggle::after {
            display: none;
        }

        th {
            border-top: 1px solid #dddddd;
            border-bottom: 1px solid #dddddd;
            border-right: 1px solid #dddddd;
        }

        th:first-child {
            border-left: 1px solid #dddddd;
        }

        .swal2-backdrop-show {
            z-index: 9999 !important;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Database Master Sheet'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center">
                        <span>Status : &nbsp;</span>
                        <div class="progress" style="width: 200px; height: 25px">
                            <div id="import-progress"
                                class="d-none progress-bar progress-bar-striped progress-bar-animated w-100 h-100"
                                role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"
                                style="background-color: #007bff">
                                <span class="badge">Importing</span>
                            </div>
                            <span id="import-success"
                                class="d-none badge bg-success w-100 h-100 d-flex justify-content-center align-items-center">
                                Up To Date
                            </span>
                            <span id="import-outdate"
                                class="d-none badge bg-warning w-100 h-100 d-flex justify-content-center align-items-center">
                                Out of Date
                            </span>
                            <span id="import-unknown"
                                class="d-none badge bg-warning w-100 h-100 d-flex justify-content-center align-items-center"
                                role="button">
                                Unknown Error
                            </span>
                            <span id="import-error"
                                class="d-none badge bg-danger w-100 h-100 d-flex justify-content-center align-items-center"
                                role="button">
                                Error Occured
                            </span>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="{{ route('databaseMasterSheet.choose') }}" class="btn btn-info"
                            style="height: 38px; max-width: 222px; margin-right: 16px">
                            Set OneDrive
                            <p class="my-1" style="font-size: 14px; margin-left: 8px">
                                <i class="fa-brands fa-microsoft"></i>
                            </p>
                        </a>
                        <a href="{{ route('databaseMasterSheet.mapping') }}" class="btn btn-info"
                            style="height: 38px; max-width: 222px; margin-right: 16px">
                            Konfigurasi Mapping
                            <p class="my-1" style="font-size: 14px; margin-left: 8px">
                                <i class="fas fa-arrows-left-right-to-line"></i>
                            </p>
                        </a>
                        <a href="{{ route('databaseMasterSheet.export') }}" class="btn btn-success"
                            style="height: 38px; max-width: 222px; margin-right: 16px">
                            Export
                            <p class="my-1" style="font-size: 14px; margin-left: 8px">
                                <i class="fas fa-download"></i>
                            </p>
                        </a>
                        <a href="{{ route('databaseMasterSheet.import') }}" class="btn btn-success"
                            style="height: 38px; max-width: 222px; margin-right: 16px">
                            Import
                            <p class="my-1" style="font-size: 14px; margin-left: 8px"><i class="fas fa-upload"></i></p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-body mx-3">
                    <ul class="nav nav-tabs" id="tabMasterSheet" role="tablist">
                        @foreach ($sheets as $key => $sheet)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $key === array_key_first($sheets) ? 'active' : '' }}"
                                    id="sheet-{{ $sheet['value'] }}-tab" data-bs-toggle="tab"
                                    data-bs-target="#sheet-{{ $sheet['value'] }}" type="button" role="tab"
                                    aria-controls="sheet-{{ $sheet['value'] }}" aria-selected="false">
                                    {{ $sheet['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="tab-content p-0">
                @foreach ($sheets as $key => $sheet)
                    <div class="tab-pane fade show {{ $key === array_key_first($sheets) ? 'active' : '' }}"
                        id="sheet-{{ $sheet['value'] }}" role="tabpanel"
                        aria-labelledby="sheet-{{ $sheet['value'] }}-tab">
                        <div class="card mx-4 my-4">
                            <div class="card-datatable rounded mx-3 my-4"
                                style="background-color: white; width: 98%; height: 100%; min-height: 80vh">
                                <table id="table{{ $sheet['value'] }}" class="table table-striped cell-border">
                                    <thead>
                                        @foreach ($enums->getDataTableHeaders($sheet['value']) as $rows)
                                            <tr>
                                                @foreach ($rows as $cols)
                                                    <th class="text-center" rowspan="{{ $cols['rowspan'] }}"
                                                        colspan="{{ $cols['colspan'] }}">
                                                        {{ $cols['label'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const numberFormat = new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2
        });

        let fetchImportStatusInterval = null;
        var errorMessage = '';

        function fetchImportStatus() {
            $.ajax({
                url: "{{ route('databaseMasterSheet.importStatus') }}",
                type: 'GET',
                contentType: "application/json",
                dataType: "json",
                success: function(response) {
                  @foreach ($codes as $status => $code)
                    {{ (array_key_first($codes) == $status) ? '' : 'else' }} if(
                      @foreach ($code as $key => $c)
                        response?.code == '{{ $c }}' {{ !(array_key_last($code) == $key) ? '||' : '' }}
                      @endforeach
                    ) {
                            $('#import-progress').addClass('d-none');
                            $('#import-success').addClass('d-none');
                            $('#import-error').addClass('d-none');
                            $('#import-unknown').addClass('d-none');
                            $('#import-outdate').addClass('d-none');
                            $('#import-{{ $status }}').removeClass('d-none');
                    }

                    @if(array_key_last($codes) == $status)
                      else {
                        $('#import-progress').addClass('d-none');
                        $('#import-success').addClass('d-none');
                        $('#import-error').addClass('d-none');
			$('#import-outdate').addClass('d-none');
                        $('#import-unknown').removeClass('d-none');
                      }
                    @endif
                  @endforeach
                  errorMessage = response?.message || response?.error;
                },
                error: function(response) {
                    swal.close();
                    toastr.error("Terjadi kesalahan saat mengimport data");
                }
            });
        }

        $(document).ready(function() {
            fetchImportStatus();
            fetchImportStatusInterval = setInterval(fetchImportStatus, 5000);

            $('#import-error').on('click', function() {
                Swal.fire({
                    title: 'Error Message',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonText: 'Close'
                });
            });

            $('#import-outdate').on('click', function() {
                Swal.fire({
                    title: 'Message',
                    text: errorMessage,
                    icon: 'warning',
                    confirmButtonText: 'Close'
                });
            });

            $('#import-unknown').on('click', function() {
                Swal.fire({
                    title: 'Error Message',
                    text: errorMessage,
                    icon: 'warning',
                    confirmButtonText: 'Close'
                });
            });
        });

        moment.locale('id');
        @foreach ($sheets as $sheet)
            dataTable{{ $sheet['value'] }} = $('#table{{ $sheet['value'] }}').DataTable({
                scrollX: true,
                scrollY: '500px',
                scrollCollapse: true,
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                autoWidth: false,
                fixedColumns: {
                    @switch($sheet['value'])
                        @case($enums::SHEET_LNG_PROPERTIES)
                        leftColumns: 2
                        @break

                        @default
                        leftColumns: 1
                    @endswitch
                },
                ajax: "{!! route('databaseMasterSheet.index') !!}/?sheet={{ $sheet['value'] }}",
                columnDefs: [{
                    className: 'dt-right',
                    targets: ['_all'],
                    createdCell: function(td, cellData, rowData, row, col) {
                        if (cellData < 0) {
                            $(td).css('color', 'red');
                        }

                        // if cellData is a number, format it
                        if (typeof cellData === 'number') {
                            $(td).css('font-variant-numeric', 'tabular-nums');
                        }
                    }
                }],
                columns: [
                    @foreach ($enums->getTables($sheet['value']) as $table)
                        @foreach ($enums->getColumns($table['value']) as $column)
                            @if ($column['isVisible'] ?? true)
                                {
                                    data: '{{ !$table['parent'] ? $table['table'] . '.' : '' }}{{ $column['column'] }}',
                                    name: '{{ !$table['parent'] ? $table['table'] . '.' : '' }}{{ $column['column'] }}',
                                    sortable: true,
                                    render: function(data, type, row, meta) {
                                        @if ($column['type'] == 'date')
                                            return moment(data).format('dddd, DD MMMM YYYY');
                                        @elseif ($column['type'] == 'percentage')
                                            return numberFormat.format((data * 100.0).toFixed(2)) +
                                                '%';
                                        @else
                                            return (typeof data === 'number') ? numberFormat.format(data
                                                    .toFixed(2)) :
                                                data;
                                        @endif
                                    }
                                },
                            @endif
                        @endforeach
                    @endforeach
                ],
                order: [
                    [0, 'desc']
                ]
            });
        @endforeach

        $('[data-bs-toggle="tab"]').on('click', function(e) {
            $($.fn.dataTable.tables(true)).DataTable()
                .columns.adjust();
        });
    </script>
@endsection
