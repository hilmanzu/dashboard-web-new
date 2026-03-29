@extends('include/admin-header', ['activePage' => 'administration'])
@section('container')
    <style>
        table tr th,
        table tr td {
            white-space: nowrap;
        }

        .dropdown-toggle::after {
            display: none;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Administrasi Kontrak'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex align-items-center">
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="/administration/export" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Export<p class="my-1"
                                style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                        <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Tambah Kontrak<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                    style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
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
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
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
                    {{-- menu --}}
                    <p>Status Administrasi</p>
                    <select id="administrationStatus" class="form-select form-select-lg mb-3"
                        aria-label=".form-select-lg example">
                        <option selected value="">Semua Status</option>
                        <option value="sscs_in_progress">SSCS (Progress)</option>
                        <option value="sscs_completed">SSCS (Completed)</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button id="resetFilter" type="button" class="btn btn-link" data-bs-dismiss="modal">Reset</button>
                    <button id="saveFilter" type="button" class="btn btn-primary">Apply</button>
                </div>
            </div>
        </div>
    </div>
    <!--End Modal Filter Ship Nomination- -->

    <!--/ Content -->
    <div class="modal fade" id="changeAdministrationStatus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Ubah Status Administrasi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('lngSupplyProjection.updateAdministrationStatus') }}" method="post"
                    id="updateAdministrationStatus" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                @csrf
                                <input type="hidden" value="" name="LNGSupplyProjectionId"
                                    id="LNGSupplyProjectionId" />
                                <label class="form-label" for="administrationStatus">Status</label>
                                <select class="select2" id="administrationStatus" name="administrationStatus">
                                    <option value="sscs_completed">SSCS (Completed)</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        {{-- end menu  --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link" data-bs-dismiss="modal">Reset</button>
                        <button id="nextship" type="submit" class="btn btn-primary"
                            data-bs-dismiss="modal">Terapkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="changeOperationalStatus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Ubah Status Operasional</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('lngSupplyProjection.updateOperationalStatus') }}" method="post"
                    id="updateOperationalStatus" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                @csrf
                                <input type="hidden" value="" name="LNGSupplyProjectionId"
                                    id="LNGSupplyProjectionId2" />
                                <label class="form-label" for="operationalStatus">Status</label>
                                <select class="select2" id="operationalStatus" name="operationalStatus">
                                    <option value="completed">Completed</option>
                                    <option value="pending">Pending</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        {{-- end menu  --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-primary">Ubah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteAdministration" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus kontrak ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-danger">Iya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $("#btnadd").click(function() {
            window.location = `/administration/create`
        });

        $(document).on('click', '.view', function() {
            const id = $(this).attr('id')

            window.location = `/administration/${id}`
        })

        $(document).on('click', '.download', function() {
            const id = $(this).attr('id')

            window.location = `/administration/download/${id}`
        })

        var dataTable;
        moment.locale('id');
        dataTable = $('#administrationContract').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                right: 2
            },
            scrollY:'500px',
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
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
                    data: 'aksi',
                    name: 'aksi',
                    width: "20%"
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
        })

        dataTable.on('draw', function() {
            regDropdown();
        });

        function regDropdown() {
            $('.dropdown-menu').parent().on('shown.bs.dropdown', function() {
                var $menu = $("ul", this);
                offset = $menu.offset();
                position = $menu.position();
                $('body').append($menu);
                $menu.show();
                $menu.css('position', 'absolute');
                $menu.css('top', (offset.top) + 'px');
                $menu.css('left', (offset.left) + 'px');
                $(this).data("myDropdownMenu", $menu);
                $(this).find('.dropdown-toggle').removeClass('dropdown-toggle');
            });
            $('.dropdown-menu').parent().on('hide.bs.dropdown', function() {
                $(this).append($(this).data("myDropdownMenu"));
                $(this).data("myDropdownMenu").removeAttr('style');

            });

        }

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id');
            const deleteFormElem = document.getElementById('deleteForm');
            deleteFormElem.action = `/administration/delete/${id}`;

            $('#deleteAdministration').modal('show');
        })

        $(document).on('click', '.edit', function() {
            const id = $(this).attr('id');
            window.location = `/administration/edit/${id}`;
        });


        // dataTable.on('preXhr.dt', function(e, settings, data) {
        //   if (document.getElementById('userType')?.value) {
        //     data.userType = document.getElementById('userType').value;
        //   }

        //   if (document.getElementById('administrationStatus').value) {
        //     data.administrationStatus = document.getElementById('administrationStatus').value;
        //   }

        //   if (document.getElementById('operationalStatus').value) {
        //     data.operationalStatus = document.getElementById('operationalStatus').value;
        //   }
        // })
        // dataTable.on('draw', function(){
        //   regDropdown();
        // })

        // function regDropdown(){
        //   $('.dropdown-pgn').parent().on('shown.bs.dropdown', function () {
        //       var $menu = $("ul", this);
        //       offset = $menu.offset();
        //       position = $menu.position();
        //       $('body').append($menu);
        //       $menu.show();
        //       $menu.css('position', 'absolute');
        //       $menu.css('top', (offset.top) + 'px');
        //       $menu.css('left', (offset.left) + 'px');
        //       $(this).data("myDropdownMenu", $menu);
        //   });
        //   $('.dropdown-pgn').parent().on('hide.bs.dropdown', function () {
        //       $(this).append($(this).data("myDropdownMenu"));
        //       $(this).data("myDropdownMenu").removeAttr('style');

        //   });
        // }

        // $('#resetFilter').click(function() {
        //   window.location = `/administration`
        // });

        // $('#saveFilter').click(function() {
        //   let userType = document.getElementById('userType')?.value;
        //   let administrationStatus = document.getElementById('administrationStatus').value;
        //   let operationalStatus = document.getElementById('operationalStatus').value;

        //   if (userType?.includes("Semua")) {
        //     userType = null;
        //   }

        //   if (administrationStatus.includes("Semua")) {
        //     administrationStatus = null;
        //   }
        //   if (operationalStatus.includes("Semua")) {
        //     operationalStatus = null;
        //   }

        //   dataTable.draw();

        //   $('#filter').modal('hide');
        // });
    </script>
@endsection
