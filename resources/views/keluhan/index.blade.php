@extends('include/admin-header', ['activePage' => 'keluhan'])
@section('container')
    <style>
        th,
        td {
            white-space: nowrap;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Keluhan Pelanggan'])
        @include('include.flash-message')

        <div class="m-4 pt-lg-1">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <button type="button" class="btn btn-outline-info" style="margin-left: 24px" data-bs-toggle="modal"
                            data-bs-target="#filter">Filter</button>
                        @if (request()->query('divisi') || request()->query('status'))
                            <a class="btn btn-outline-danger" style="margin-left: 24px"
                                href="{{ route('keluhan.index') }}">Hapus Filter</a>
                        @endif
                    </div>
                    <div class="modal fade" id="filter" tabindex="-1" aria-hidden="true">
                        <form action="{{ route('keluhan.index') }}">
                            <div class="modal-dialog">
                                <div class="modal-content" style="margin-top: 20%">
                                    <div class="modal-header">
                                        <h2 class="modal-title">Filter</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label>Divisi Terkait</label>
                                                    <select class="form-select form-select-lg mb-3" name="divisi"
                                                        aria-label=".form-select-lg example">
                                                        <option value="" selected>Semua Divisi</option>
                                                        @foreach ($divisi as $value)
                                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <select class="form-select form-select-lg mb-3" name="status"
                                                        aria-label=".form-select-lg example">
                                                        <option value="" selected>Semua Status</option>
                                                        <option value="info">
                                                            {{ Auth::user()->userInfo->type == 3 ? 'Submited' : 'Info' }}
                                                        </option>
                                                        <option value="process">Proses</option>
                                                        <option value="closed">Selesai</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="reset" class="btn btn-link">Reset</button>
                                        <button type="submit" class="btn btn-primary">Terapkan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        @if (Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->type == 3)
                            <button id="export" type="button" class="btn btn-success mx-1"
                                style="height: 38px;max-width: 222px;">
                                Export<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                            </button>
                            <a href="{{ route('keluhan.edit_form', ['type' => 'external']) }}" class="btn btn-info mx-1"
                                style="height: 38px;max-width: 222px;">
                                Edit Form Keluhan<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                            </a>
                            <a href="{{ route('keluhan.edit_form', ['type' => 'internal']) }}" class="btn btn-info mx-1"
                                style="height: 38px;max-width: 222px;">
                                Edit Form Penanganan<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                            </a>
                        @endif
                        @if (Auth::user()->userInfo->type == 2)
                            <a href="{{ route('keluhan.create') }}" class="btn btn-info mx-3"
                                style="height: 38px;max-width: 222px;">
                                Isi Form Keluhan<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="keluhan" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Keluhan</th>
                                <th>Pelapor</th>
                                <th>Tanggal Laporan</th>
                                <th>Penanggung Jawab</th>
                                <th>Divisi Terkait</th>
                                <th>Waktu Selesai</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteKeluhan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus keluhan ini?</p>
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
        dataTable = $('#keluhan').DataTable({
            width: '100px',
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                right: 2
            },
            scrollY:'500px',
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('keluhan.index') !!}",
                data: function(d) {
                    if (getUrlVars() && (getUrlVars()['divisi'] || getUrlVars()['status'])) {
                        return jQuery.extend({}, d, {
                            divisi: getUrlVars()['divisi'],
                            status: getUrlVars()['status'],
                        });
                    }
                }
            },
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
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false,
                    width: '20%',
                    class: 'flex align-items-center'
                }
            ],
            autoWidth: false
        });

        dataTable.on('draw', function() {
            regDropdown();
        })

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id');
            const deleteFormElem = document.getElementById('deleteForm');
            deleteFormElem.action = `/keluhan/delete/${id}`;

            $('#deleteKeluhan').modal('show');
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
                $(this).find('.dropdown-toggle').removeClass('dropdown-toggle');
            });
            $('.dropdown-pgn').parent().on('hide.bs.dropdown', function() {
                $(this).append($(this).data("myDropdownMenu"));
                $(this).data("myDropdownMenu").removeAttr('style');

            });

        }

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

        // function confirmDelete(url) {
        //     Swal.fire({
        //         title: 'Yakin untuk menghapus?',
        //         text: "Keluhan yang dihapus tidak dapat dipulihkan",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         showConfirmButton: true,
        //         confirmButtonText: 'Hapus',
        //         cancelButtonText: 'Batal',
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             // If user confirms, create a form dynamically and submit it using the POST method
        //             var form = document.createElement('form');
        //             form.action = url;
        //             form.method = 'POST';

        //             // Add CSRF token input
        //             var csrfInput = document.createElement('input');
        //             csrfInput.type = 'hidden';
        //             csrfInput.name = '_token';
        //             csrfInput.value = '{{ csrf_token() }}';
        //             form.appendChild(csrfInput);

        //             // Add a method override input for Laravel
        //             var methodInput = document.createElement('input');
        //             methodInput.type = 'hidden';
        //             methodInput.name = '_method';
        //             methodInput.value = 'DELETE';
        //             form.appendChild(methodInput);

        //             // Append the form to the body and submit it
        //             document.body.appendChild(form);
        //             form.submit();
        //         }
        //     });
        // }
    </script>
@endsection
