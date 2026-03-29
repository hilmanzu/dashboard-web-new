@extends('include/admin-header', ['activePage' => 'laytimeDemurrage'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Laytime & Demurrage'])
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
                /* margin: 16px;
                                                                                        margin-top: 12px */
            }
        </style>
        <!-- Content wrapper -->
        <div class="m-2 pt-lg-2">
            <div class="card mx-3 mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex mx-4 my-3 align-items-center">
                        <div class="m-2">
                            <select id="demurrageStatus" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option selected value="">Status</option>
                                <option value="1">Demurrage</option>
                                <option value="0">Tidak Demurrage</option>
                            </select>
                        </div>
                        <div class="m-2">
                            <button id="saveFilter" type="button" class="btn btn-outline-info m-1">Filter</button>
                            <button id="resetFilter" type="button" class="btn btn-outline-danger m-1"
                                data-bs-dismiss="modal">Hapus Filter</button>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="/laytime-demurrage/export" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Export<p class="my-1"
                                style="font-size: 28px;margin-left: 8px">+</p></a>
                        <a href="{{ route('laytimeFormula.index') }}" class="btn btn-info"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Formula Laytime</a>
                    </div>
                </div>
            </div>
            <div class="card mx-3 mt-4">
                <div class="card-datatable rounded mx-3 my-4"
                    style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                    <table id="laytimeDemurrage" class="table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>KODE</th>
                                <th>ETD</th>
                                <th>ETA</th>
                                <th>PEMILIK KARGO</th>
                                <th>SUMBER KARGO</th>
                                <th>KAPAL</th>
                                <th>TANGGAL KEGIATAN STS</th>
                                <th>KONDISI TANGKI</th>
                                <th>GROSS VOLUME</th>
                                <th>NET ENERGY MMBTU</th>
                                <th>IZINKAN LAYTIME</th>
                                <th>REALISASI LAYTIME</th>
                                <th>DEMURRAGE</th>
                                <th>STATUS</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal fade" id="filter" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title">Filter</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Status Demurrage</p>
                            <select id="demurrageStatus" class="form-select form-select-lg mb-3"
                                aria-label=".form-select-lg example">
                                <option selected value="">Semua Status</option>
                                <option value="1">Demurrage</option>
                                <option value="0">Tidak Demurrage</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button id="resetFilter" type="button" class="btn btn-link"
                                data-bs-dismiss="modal">Reset</button>
                            <button id="saveFilter" type="button" class="btn btn-primary">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        moment.locale('id');
        $("#btnadd").click(function() {
            window.location = `{{ route('lngSupplyProjection.create') }}`
        });
        $(document).on('click', '.view', function() {
            const id = $(this).attr('id')

            window.location = `{{ route('lngSupplyProjection.show', '') }}/${id}`
        });
        $(document).on('click', '.download', function() {
            const id = $(this).attr('id')

            window.location = `{{ route('lngSupplyProjection.download', '') }}/${id}`
        });

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id')

            Swal.fire({
                title: "Yakin untuk menghapus data ?",
                text: "Data ini akan dihapus.",
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal',
            }).then(resp => {
                if (resp.value) {
                    $.ajax({
                        url: `{{ route('laytimeDemurrage.destroy', '') }}/${id}`,
                        type: 'post',
                        data: {
                            "_token": `{{ csrf_token() }}`
                        },
                        success: function(resp) {
                            return Swal.fire('Berhasil !', 'Data berhasil dihapus !', 'success')
                                .then(() => {
                                    dataTable.ajax.reload();
                                })
                        },
                        error: function(err) {
                            return Swal.fire('Gagal !', 'Data gagal dihapus !', 'error');
                        }
                    })
                }
            })
        });

        var dataTable
        dataTable = $('#laytimeDemurrage').DataTable({
            scrollX: true,
            scrollY:'500px',
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            ajax: "{!! route('laytimeDemurrage.index') !!}",
            columns: [{
                    data: 'sts_ke',
                    name: 'sts_ke'
                },
                {
                    data: 'kode_sts',
                    name: 'kode_sts'
                },                {
                    data: function(data) {
                        return moment(data.ship_nomination.scheduled_loading).format('LL')
                    },
                    name: 'ship_nomination.scheduled_loading',
                },
                {
                    data: function(data) {
                        return moment(data.ship_nomination.scheduled_unloading).format('LL')
                    },
                    name: 'ship_nomination.scheduled_unloading',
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
                    data: 'ship_nomination_status',
                    name: 'ship_nomination_status',
                    defaultContent: 'Belum input',
                    orderable: false,
                    searchable: false,
                },
                {
                    data: 'aksi',
                    name: 'aksi'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    visible: false,
                    searchable: false,
                },
            ],
            order: [
                [2, 'desc']
            ]
        })

        dataTable.on('draw', function() {
            regDropdown();
        })

        function regDropdown() {
            $('.dropdown-pgn').parent().on('shown.bs.dropdown', function() {
                var $menu = $("ul", this);
                offset = $menu.offset();
                position = $menu.position();
                $('body').append($menu);
                $menu.show();
                $menu.css('position', 'absolute');
                $menu.css('top', (offset.top) + 'px');
                $menu.css('left', (offset.left) + 'px');
                $(this).data("myDropdownMenu", $menu);
            });
            $('.dropdown-pgn').parent().on('hide.bs.dropdown', function() {
                $(this).append($(this).data("myDropdownMenu"));
                $(this).data("myDropdownMenu").removeAttr('style');

            });
        }
        $(document).on('click', '.create', function() {
            const id = $(this).attr('id')

            window.location = `{{ route('laytimeDemurrage.create', '') }}/${id}`
        })

        $(document).on('click', '.changeAdministrationStatus', function() {
            const id = $(this).attr('id')
            let LNGSupplyProjectionId = document.getElementById('LNGSupplyProjectionId')
            LNGSupplyProjectionId.value = id

            $('#changeAdministrationStatus').modal('show');
        })

        $(document).on('click', '.changeOperationalStatus', function() {
            const id = $(this).attr('id')
            let LNGSupplyProjectionId = document.getElementById('LNGSupplyProjectionId')
            LNGSupplyProjectionId.value = id

            let LNGSupplyProjectionId2 = document.getElementById('LNGSupplyProjectionId2')
            LNGSupplyProjectionId2.value = id

            $('#changeOperationalStatus').modal('show');
        })

        $(document).on('click', '.view', function() {
            const id = $(this).attr('id')

            window.location = `{{ route('laytimeDemurrage.show', '') }}/${id}`
        })

        $(document).on('click', '.edit', function() {
            const id = $(this).attr('id')

            window.location = `{{ route('laytimeDemurrage.edit', '') }}/${id}`
        })

        dataTable.on('preXhr.dt', function(e, settings, data) {
            if (document.getElementById('demurrageStatus').value) {
                data.demurrageStatus = document.getElementById('demurrageStatus').value;
            }
        })

        $('#resetFilter').click(function() {
            window.location = `{{ route('laytimeDemurrage.index') }}`
        });

        $('#saveFilter').click(function() {
            let demurrageStatus = document.getElementById('demurrageStatus').value;

            if (demurrageStatus.includes("Semua")) {
                demurrageStatus = null;
            }

            dataTable.draw();

            $('#filter').modal('hide');
        });
    </script>
@endsection
