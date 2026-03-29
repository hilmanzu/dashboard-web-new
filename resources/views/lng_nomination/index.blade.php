@extends('include/admin-header', ['activePage' => 'lngNomination'])
<style>
  .dropdown-toggle::after{
    display: none!important;
  }
</style>
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar',['module'=>'Nominasi LNG'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
            <div class="card mx-4">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    {{-- <div class="d-flex mx-3 align-items-center">
                        <button type="button" class="btn btn-outline-info" style="margin-left: 24px"
                                data-bs-toggle="modal"
                                data-bs-target="#filter">Filter
                        </button>
                    </div> --}}
                    {{-- Filter LNG Nomination --}}
                    <div class="d-flex m-3 align-items-center">
                        <div class="m-2">
                            <select id="status" class="form-select form-select-md" aria-label=".form-select-md example">
                                <option selected value="">Status</option>
                                @if (auth()->user()->userInfo->type != 2)
                                    <option value="info">Info</option>
                                @else
                                    <option value="info">Submitted</option>
                                @endif
                                <option value="revision">Revised</option>
                                <option value="nominated">Nomination Accepted</option>
                                <option value="progress">On Progress</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        <div class="m-2">
                            <button id="saveFilter" type="button" class="btn btn-outline-info m-1">Filter</button>
                            <button id="resetFilter" type="button" class="btn btn-outline-danger m-1" data-bs-dismiss="modal">Hapus Filter</button>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href={{route('lngNomination.export')}} class="btn btn-success"
                                style="height: 38px;max-width: 222px;margin-right: 16px">
                            Export<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </a>
                        <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Tambah Nominasi<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mx-4 my-4">
                <div class="card-datatable rounded mx-3 my-4"
                     style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                    <table id="lngNomination" class="table table-striped">
                        <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA KLIEN</th>
                            <th>NOMINATION DATE</th>
                            <th>EFFECTIVE DATE & TIME</th>
                            <th>TUA (BBTUD)</th>
                            <th>PGN (BBTUD)</th>
                            <th>TOTAL (BBTUD)</th>
                            @if(Auth::user()->userInfo->type != 2)
                              <th>KONFIRMASI (BBTUD)</th>
                            @endif
                            <th>GHV (BTU/SCF)</th>
                            <th>TUA (MMSCFD)</th>
                            <th>PGN (MMSCFD)</th>
                            <th>TOTAL (MMSCFD)</th>
                            @if(Auth::user()->userInfo->type != 2)
                              <th>KETERSEDIAAN (MMSCFD)</th>
                            @endif
                            <th>STATUS</th>
                            <th>AKSI</th>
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
                            {{-- menu --}}
                            <p>Status</p>
                            <select id="status" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                                <option selected value="">Semua Status</option>
                                @if (auth()->user()->userInfo->type != 2)
                                    <option value="info">Info</option>
                                @else
                                    <option value="info">Submitted</option>
                                @endif
                                <option value="revision">Revised</option>
                                <option value="nominated">Nomination Accepted</option>
                                <option value="progress">On Progress</option>
                                <option value="done">Done</option>
                            </select>
                            {{-- end menu  --}}
                        </div>
                        <div class="modal-footer">
                            <button id="resetFilter" type="button" class="btn btn-link" data-bs-dismiss="modal">Reset</button>
                            <button id="saveFilter" type="button" class="btn btn-primary">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        moment.locale('id');
        $("#btnadd").click(function () {
            window.location = `/lng-nomination/create`
        });

        $(document).on('click', '.input', function () {
            const id = $(this).attr('id')

            window.location = `/lng-nomination/input/${id}`
        });

        $(document).on('click', '.download', function() {
            const id = $(this).attr('id')

            window.location = `/lng-nomination/download/${id}`
        })

        $(document).on('click', '.revision', function () {
            const id = $(this).attr('id')

            window.location = `/lng-nomination/revision/${id}`
        });

        $(document).on('click', '.view', function() {
            const id = $(this).attr('id')

            window.location = `/lng-nomination/${id}`
        })

        $(document).on('click', '.delete', function () {
            const id = $(this).attr('id')

            Swal.fire({
                text: "Anda yakin menghapus data ini ?",
                icon: 'warning',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText : 'Hapus',
                cancelButtonText : 'Batal',
            }).then(resp => {
                if(resp.value){
                    $.ajax({
                        url: `/lng-nomination/delete/${id}`,
                        type: 'delete',
                        data: {
                            "_token" : `{{csrf_token()}}`
                        },
                        success: function(resp){
                            return Swal.fire('Berhasil !', 'Data berhasil dihapus !', 'success').then(() => {
                                dataTable.ajax.reload();
                            })
                        },
                        error: function(err){
                            return Swal.fire('Gagal !', 'Data gagal dihapus !', 'error');
                        }
                    })
                }
            })
        });

        var dataTable;

        dataTable = $('#lngNomination').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                left: 0,
                right: 2
            },
            scrollY:'500px',
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            ajax: "{!! route('lngNomination.index') !!}",
            order:[[2, 'desc']],
            columns: [
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1
                    }
                },
                {
                    data: 'client_name',
                    name: 'client_name',
                },
                {
                    data: function(data){
                      return moment(data.nomination_date).format('DD MMMM YYYY HH:mm');
                    },
                    name: 'nomination_date',
                },
                {
                    data: function(data){
                      return moment(data.effective_date).format('DD MMMM YYYY HH:mm');
                    },
                    name: 'effective_date',
                },
                {
                    data: 'tua_bbtud',
                    name: 'tua_bbtud',
                },
                {
                    data: 'pgn_bbtud',
                    name: 'pgn_bbtud',
                },
                {
                    data: 'total_bbtud',
                    name: 'total_bbtud',
                },
                @if(Auth::user()->userInfo->type != 2)
                {
                    data: 'confirmation_bbtud',
                    name: 'confirmation_bbtud',
                },
                @endif
                {
                    data: 'ghv',
                    name: 'ghv',
                },
                {
                    data: 'tua_mmscfd',
                    name: 'tua_mmscfd',
                },
                {
                    data: 'pgn_mmscfd',
                    name: 'pgn_mmscfd',
                },
                {
                    data: 'total_mmscfd',
                    name: 'total_mmscfd',
                },
                @if(Auth::user()->userInfo->type != 2)
                {
                    data: 'availability_mmscfd',
                    name: 'availability_mmscfd',
                },
                @endif
                {
                    data: 'raw_status',
                    name: 'raw_status',
                },
                {
                    data: 'action',
                    name: 'action',
                }
            ]
        })

        $(document).on('click', '.edit', function () {
            const id = $(this).attr('id')

            window.location = `/lng-nomination/edit/${id}`
        })

        dataTable.on('preXhr.dt', function (e, settings, data) {
            if(document.getElementById('status').value) {
                data.status = document.getElementById('status').value;
            }
        })

      dataTable.on('draw', function(){
        regDropdown();
      })

      function regDropdown(){
        $('.dropdown-pgn').parent().on('shown.bs.dropdown', function () {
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
        $('.dropdown-pgn').parent().on('hide.bs.dropdown', function () {
            $(this).append($(this).data("myDropdownMenu"));
            $(this).data("myDropdownMenu").removeAttr('style');

        });
      }

        $('#resetFilter').click(function () {
            window.location = `/lng-nomination`
        });

        $('#saveFilter').click(function () {
            let status = document.getElementById('status').value;

            if (status.includes("Semua")) {
                status = null;
            }
            console.log('Final Category Filter:', status);

            dataTable.draw();

            $('#filter').modal('hide');
        });
    </script>
@endsection
