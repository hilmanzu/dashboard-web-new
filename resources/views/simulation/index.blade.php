@extends('include/admin-header', ['activePage' => 'simulation'])
@section('container')
    <style>
        .dataTables_wrapper .dataTables_filter {
            font-weight: bold;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar',['module'=>'Simulasi Inventory'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                        <div class="d-flex m-3 align-items-center">
                                {{-- <div class="input-group">
                                    <input id="searchName" name="searchName" type="text" class="form-control search"
                                        placeholder="Pencarian" aria-describedby="basic-addon2">
                                    <span class="input-group-text" id="basic-addon2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                            class="bi bi-search" viewBox="0 0 16 16">
                                            <path
                                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                        </svg>
                                    </span>
                                </div> --}}
                        </div>
                    <div class="d-flex m-3 align-items-center">
                        {{-- <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#export"
                                style="height: 38px;max-width: 222px;margin-right: 16px">
                            Export<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button> --}}
                        <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px; margin-right: 16px">
                            Tambah Simulasi <p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                        <a href="{{ route('simulationTemplates.index') }}" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Template Simulasi</a>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                     style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                    <table id="simulation" class="table table-striped">
                        <thead>
                        <tr>
                            <th>NO</th>
                            <th>KEBUTUHAN SIMULASI</th>
                            <th>TANGGAL DIBUAT</th>
                            <th>PIC</th>
                            <th>FILE EXCEL</th>
                            <th>ACTION</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteSimulation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus simulasi ini?</p>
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
    <script>
        var simulationUrl;
        @if(session()->has('successCreateSimulation'))
            simulationUrl = '{{session('successCreateSimulation')}}'
            window.open(simulationUrl, "_blank");
        @endif

        var dataTable;

        $("#searchName").keyup(function () {
            dataTable.draw()
        });


        dataTable = $('#simulation').DataTable({
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            scrollY:'500px',
            ajax: "{!! route('simulation.index') !!}",
            order:[[2, 'desc']],
            columns: [
                {
                    data: null,
                    sortable: false,
                    searchable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1
                    }
                },
                {
                    data: 'purpose',
                    name: 'purpose'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    searchable: false
                },
                {
                    data: 'pic',
                    name: 'pic'
                },
                {
                    data: 'excel_url',
                    name: 'excel_url',
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    searchable: false
                }
            ]
        })

        // dataTable.on('preXhr.dt', function (e, settings, data) {
        //     if(document.getElementById('searchName').value) {
        //         data.searchInput = document.getElementById('searchName').value;
        //     }
        // })

        $("#btnadd").click(function () {
            window.location = `/simulation/create`
        });

        $(document).on('click', '.view', function () {
            const id = $(this).attr('id')
            window.location = `/simulation/${id}/show`
        })

        $(document).on('click', '.edit', function () {
            const id = $(this).attr('id')
            window.location = `/simulation/${id}/edit`
        })

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id');
            const deleteFormElem = document.getElementById('deleteForm');
            deleteFormElem.action = `/simulation/${id}/delete`;

            $('#deleteSimulation').modal('show');
        })

        // dataTable.draw();
    </script>
@endsection
