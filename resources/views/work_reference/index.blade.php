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
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Dokumen Acuan Kerja'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex align-items-center">
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="{{ route('workReference.export') }}" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Export<p class="my-1"
                                style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                        <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Tambah Dokumen<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                    style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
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
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="filter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title">Filter</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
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
    </div> --}}
    <!--End Modal Filter Ship Nomination- -->

    <!--/ Content -->
    <div class="modal fade" id="deleteDocument" tabindex="-1" aria-hidden="true">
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
            window.location = "{{ route('workReference.create') }}"
        });

        var dataTable;

        moment.locale('id');
        dataTable = $('#workReferenceDocument').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                right: 1
            },
            scrollY: '500px',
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
                    data: function(data) {
                        let button =
                            `<a class='view btn btn-default' href='{{ route('workReference.show', '') }}/${data.id}'><i class='ti ti-eye'></i></a>`;
                        button += `<div class='btn-group'>
                            <button type='button' class='btn btn-default dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                                <i class='ti ti-dots-vertical'></i>
                            </button>
                            <ul class='dropdown-menu dropdown-pgn'>
                                <li><a class='dropdown-item edit' href='{{ route('workReference.edit', '') }}/${data.id}'>Edit</a></li>
                                <li><a href='{{ route('workReference.revise', '') }}/${data.id}' class='dropdown-item revise' id='${data.id}'>Revisi</a></li>
                                <li><a class='dropdown-item delete' id='${data.id}'>Hapus</a></li>
                            </ul>
                        </div>`;

                        return button;
                    },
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
                [0, 'asc']
            ]
        });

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
            deleteFormElem.action = `{{ route('workReference.delete', '') }}/${id}`;

            $('#deleteDocument').modal('show');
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
