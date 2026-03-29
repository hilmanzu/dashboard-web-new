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
        @include('layouts/partials/top_navbar', ['module' => 'Formula Laytime'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex align-items-center">
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="{{ route('laytimeFormula.create') }}" class="btn btn-info"
                            style="height: 38px;max-width: 222px;">
                            Tambah Formula<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                    style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                    <table id="laytimeFormula" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA</th>
                                <th>VARIABEL A</th>
                                <th>VARIABEL B</th>
                                <th>FUNGSI</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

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
                        <p>Apakah Anda yakin ingin menghapus formula ini?</p>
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
        var dataTable;

        moment.locale('id');
        dataTable = $('#laytimeFormula').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                right: 1
            },
            scrollY:'500px',
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: "{!! route('laytimeFormula.index') !!}",
            columns: [{
                    data: null,
                    sortable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1
                    }
                },
                {
                    data: 'formula_name',
                    name: 'formula_name',
                },
                {
                    data: 'variable_a',
                    name: 'variable_a'
                },
                {
                    data: 'variable_b',
                    name: 'variable_b'
                },
                {
                    data: 'formula',
                    name: 'formula'
                },
                {
                    data: function(data) {
                        let button =
                            `<a class='view btn btn-default' href='{{ route('laytimeFormula.show', '') }}/${data.id}'><i class='ti ti-eye'></i></a>`;
                        button += `<div class='btn-group'>
                        <button type='button' class='btn btn-default dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                            <i class='ti ti-dots-vertical'></i>
                        </button>
                        <ul class='dropdown-menu dropdown-pgn'>
                            <li><a class='dropdown-item edit' href='{{ route('laytimeFormula.edit', '') }}/${data.id}'>Edit</a></li>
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
                [5, 'desc']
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
            deleteFormElem.action = `{{ route('laytimeFormula.delete', '') }}/${id}`;

            $('#deleteDocument').modal('show');
        });
    </script>
@endsection
