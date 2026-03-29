@extends('include/admin-header', ['activePage' => 'users'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Manajemen Pengguna'])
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
                        @if ($type == 1)
                            <button type="button" class="btn btn-outline-info" style="margin-left: 24px" data-bs-toggle="modal"
                                data-bs-target="#filterusers">Filter
                            </button>
                        @endif
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="{{ route('users.import') }}" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Import<p class="my-1"
                                style="font-size: 28px;margin-left: 8px">+</p></a>
                        <button type="button" class="btn btn-success" id="export-user-management"
                            style="height: 38px;max-width: 222px;margin-right: 16px">
                            Export
                        </button>
                        <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Tambah Pengguna<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <ul class="nav nav-tabs mx-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="internal-tab" data-bs-toggle="tab" data-bs-target="#internal"
                            type="button" role="tab" aria-controls="internal" aria-selected="true">Internal</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="external-tab" data-bs-toggle="tab" data-bs-target="#external"
                            type="button" role="tab" aria-controls="external" aria-selected="true">External</button>
                    </li>
                </ul>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                    style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                    <table id="users" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA PENGGUNA</th>
                                <th>DIVISI</th>
                                <th>DEPARTEMEN</th>
                                @if (request()->query('type') == 2)
                                    <th>PERUSAHAAN</th>
                                @else
                                    <th>JABATAN</th>
                                @endif
                                <th>TANGGAL DIBUAT</th>
                                <th>STATUS</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal fade" id="filterusers" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title">Filter</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Divisi</p>
                            <select id="division" class="form-select form-select-lg mb-3"
                                aria-label=".form-select-lg example">
                                <option selected value="">Semua Divisi</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach>
                            </select>
                            <p>Departemen</p>
                            <select id="department" class="form-select form-select-lg mb-3"
                                aria-label=".form-select-lg example">
                                <option selected value="">Semua Departemen</option>
                                @foreach ($departments as $departemen)
                                    <option value="{{ $departemen->id }}">{{ $departemen->name }}</option>
                                @endforeach>
                            </select>
                            <p>Jabatan</p>
                            <select id="duty" class="form-select form-select-lg mb-3"
                                aria-label=".form-select-lg example">
                                <option selected value="">Semua Jabatan</option>
                                @foreach ($duties as $duty)
                                    <option value="{{ $duty->id }}">{{ $duty->name }}</option>
                                @endforeach>
                            </select>
                            <p>Status</p>
                            <select id="status" class="form-select form-select-lg mb-3"
                                aria-label=".form-select-lg example">
                                <option selected value="">Semua Status</option>
                                <option value="1">Active</option>
                                <option value="2">Not Active</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button id="reset-filter" type="button" class="btn btn-link"
                                data-bs-dismiss="modal">Reset</button>
                            <button id="save-filter" type="button" class="btn btn-primary"
                                data-bs-dismiss="modal">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!--/ Content -->
    <form id="changeStatusForm" action="" method="post">
        @csrf
        <input id="statusFormInput" type="hidden" name="status">
    </form>

    <div class="modal fade" id="deleteUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus user ini?</p>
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
        const urlParams = new URLSearchParams(window.location.search);
        var dataTable;
        var type = {{ $type }}
        dataTable = $('#users').DataTable({
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            fixedColumns: {
                right: 2
            },
            scrollY:'500px',
            ajax: "{!! route('users.index') !!}",
            columns: [{
                    data: null,
                    sortable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1
                    }
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'division',
                    name: 'division'
                },
                {
                    data: 'department',
                    name: 'department'
                },
                @if (request()->query('type') == 2)
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                @else
                    {
                        data: 'duty',
                        name: 'duty'
                    },
                @endif {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'aksi',
                    name: 'aksi'
                }
            ]
        })

        if (urlParams.get('type')) {
            const internalTab = document.getElementById('internal-tab');
            internalTab.classList.remove('active');

            const externalTab = document.getElementById('external-tab');
            externalTab.classList.add('active');
        } else {
            const internalTab = document.getElementById('internal-tab');
            internalTab.classList.add('active');

            const externalTab = document.getElementById('external-tab');
            externalTab.classList.remove('active');
        }

        dataTable.on('preXhr.dt', function(e, settings, data) {
            if (document.getElementById('division').value) {
                data.division = document.getElementById('division').value;
            }

            if (document.getElementById('department').value) {
                data.department = document.getElementById('department').value;
            }

            if (document.getElementById('duty').value) {
                data.duty = document.getElementById('duty').value;
            }

            if (document.getElementById('status').value) {
                data.status = document.getElementById('status').value;
            }


            // if(document.getElementById('searchName').value) {
            //     data.name = document.getElementById('searchName').value;
            // }

            data.type = type
        })

        $('#reset-filter').click(function() {
            window.location = `/users`
        });

        $('#save-filter').click(function() {
            let division = document.getElementById('division').value;
            let department = document.getElementById('department').value;
            let duty = document.getElementById('duty').value;
            let status = document.getElementById('status').value;

            if (division.includes("Semua")) division = "";
            if (department.includes("Semua")) department = "";
            if (duty.includes("Semua")) duty = "";
            if (status.includes("Semua")) status = "";

            dataTable.draw();

        });

        $('#internal-tab').click(function() {
            window.location = `/users`
        });
        $('#external-tab').click(function() {
            window.location = `/users?type=2`
        });

        $("#btnadd").click(function() {
            window.location = `/users/create`
        });

        $("#searchName").keyup(function() {
            dataTable.draw()
        });



        $(document).on('click', '.view', function() {
            const id = $(this).attr('id')

            window.location = `/users/${id}/show`
        })
        $(document).on('click', '.edit', function() {
            const id = $(this).attr('id')

            window.location = `/users/${id}/edit`
        })

        $(document).on('click', '.edit', function() {
            const id = $(this).attr('id')

            window.location = `/users/${id}/edit`
        })

        $(document).on('click', '#export-user-management', function() {
            window.location = `/users/export-user-management?type=${type}`
        })

        $(document).on('click', '.changeStatus', function() {
            const id = $(this).attr('id');
            const status = $(this).attr('data-status');
            const changeStatusFormElem = document.getElementById('changeStatusForm');
            const statusFormInputElem = document.getElementById('statusFormInput');

            var action = `/users/${id}/edit-status`
            action += '?type=' + type
            changeStatusFormElem.action = action


            if (status == 1) {
                statusFormInput.value = 0
            } else {
                statusFormInput.value = 1
            }

            changeStatusFormElem.submit();
        })

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id');
            const deleteFormElem = document.getElementById('deleteForm');
            deleteFormElem.action = `/users/${id}/delete`;

            $('#deleteUser').modal('show');
        })

        dataTable.draw();
    </script>
@endsection
