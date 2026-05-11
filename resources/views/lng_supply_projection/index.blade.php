@extends('include/admin-header', ['activePage' => 'lngSupplyProjection'])
@section('container')
<div class="layout-page">
    @include('layouts/partials/top_navbar',['module'=>'Proyeksi Supply LNG'])
    @include('include.flash-message')

    <!-- Content wrapper -->
    <div class="mt-lg-3 pt-lg-4">
        <div class="card mx-4">
            <div class="d-flex justify-content-between align-items-center">
                {{-- <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-outline-info" style="margin-left: 24px" data-bs-toggle="modal" data-bs-target="#filter">Filter
                    </button>
                </div> --}}
                {{-- Filter Supply Projection --}}
                <div class="d-flex m-3 align-items-center">
                    <div class="m-2">
                        @if (auth()->user()->userInfo->type != 2)
                        <select id="userType" class="form-select form-select-md" aria-label=".form-select-md example">
                            <option selected value="">Tipe Pengguna</option>
                            <option value="1">Internal</option>
                            <option value="2">External</option>
                        </select>
                        @endif
                    </div>
                    <div class="m-2">
                        <select id="administrationStatus" class="form-select form-select-md" aria-label=".form-select-md example">
                        <option selected value="">Status Administrasi</option>
                        <option value="sscs_in_progress">SSCS (Progress)</option>
                        <option value="sscs_completed">SSCS (Completed)</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="m-2">
                        <select id="operationalStatus" class="form-select form-select-md" aria-label=".form-select-md example">
                            <option selected value="">Status Operasional</option>
                            <option value="unloading_process">Unloading Process</option>
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="m-2">
                        <button id="saveFilter" type="button" class="btn btn-outline-info m-1">Filter</button>
                        <button id="resetFilter" type="button" class="btn btn-outline-danger m-1" data-bs-dismiss="modal">Hapus Filter</button>
                    </div>
                </div>
                <div class="d-flex m-3 align-items-center">
                    <a href="/lng-supply-projection/export" class="btn btn-success" style="height: 38px;max-width: 222px;margin-right: 16px">Export<p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                    <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;margin-right: 8px;">
                        Tambah Pasokan<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                    </button>
                </div>
            </div>
        </div>
        <div class="card mx-4 my-4">
            <div class="card-datatable rounded mx-3 my-4" style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                <table id="lngSupplyProjection" class="table table-striped">
                    <thead class="">
                        <tr>
                            <th>NO</th>
                            <th>KODE</th>
                            <th>ETD</th>
                            <th>ETA</th>
                            <th>NOMOR KARGO</th>
                            <th>SUMBER LNG</th>
                            <th>PENGANGKUT LNG</th>
                            <th>TERMINAL</th>
                            <th>RENCANA</th>
                            <th>REALISASI</th>
                            <th>WAKTU TERSISA</th>
                            <th>STATUS</th>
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
                @if (auth()->user()->userInfo->type != 2)
                <p>Tipe Pengguna</p>
                <select id="userType" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                    <option selected value="">Semua Tipe</option>
                    <option value="1">Internal</option>
                    <option value="2">External</option>
                </select>
                @endif
                <p>Status Administrasi</p>
                <select id="administrationStatus" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                    <option selected value="">Semua Status</option>
                    <option value="sscs_in_progress">SSCS (Progress)</option>
                    <option value="sscs_completed">SSCS (Completed)</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <p>Status Operasional</p>
                <select id="operationalStatus" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                    <option selected value="">Semua Status</option>
                    <option value="unloading_process">Unloading Process</option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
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
<div class="modal fade" id="changeAdministrationStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="margin-top: 20%">
            <div class="modal-header">
                <h2 class="modal-title mx-auto">Ubah Status Administrasi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('lngSupplyProjection.updateAdministrationStatus') }}" method="post" id="updateAdministrationStatus" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            @csrf
                            <input type="hidden" value="" name="LNGSupplyProjectionId" id="LNGSupplyProjectionId" />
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
                    <button id="nextship" type="submit" class="btn btn-primary" data-bs-dismiss="modal">Terapkan</button>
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
            <form action="{{ route('lngSupplyProjection.updateOperationalStatus') }}" method="post" id="updateOperationalStatus" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            @csrf
                            <input type="hidden" value="" name="LNGSupplyProjectionId" id="LNGSupplyProjectionId2" />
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
@endsection

@section('javascript')
<script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $("#btnadd").click(function() {
        window.location = `/lng-supply-projection/create`
    });

    $(document).on('click', '.view', function() {
        const id = $(this).attr('id')

        window.location = `/lng-supply-projection/${id}`
    })

    $(document).on('click', '.download', function() {
        const id = $(this).attr('id')

        window.location = `/lng-supply-projection/download/${id}`
    })

     $(document).on('click', '.delete', function () {
        const id = $(this).attr('id')

        Swal.fire({
            title: "Yakin untuk menghapus data ?",
            text: "Ship Nomination dan Laytime & Demurrage yang berkaitan dengan data ini akan terhapus.",
            icon: 'warning',
            showCancelButton: true,
            showConfirmButton: true,
            confirmButtonText : 'Hapus',
            cancelButtonText : 'Batal',
        }).then(resp => {
            if(resp.value){
                $.ajax({
                    url: `/lng-supply-projection/delete/${id}`,
                    type: 'post',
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
    moment.locale('id');
    dataTable = $('#lngSupplyProjection').DataTable({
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
        ajax: "{!! route('lngSupplyProjection.index') !!}",
        columns: [{
                data: 'sts_ke',
                name: 'sts_ke'
            },
            {
                data: 'kode_sts',
                name: 'kode_sts'
            },
            {
                data: function(data){
                  return moment(data.est_departure).format('LL')
                },
                name: 'est_departure'
            },
            {
                data: function(data){
                  return moment(data.est_arrival).format('LL')
                },
                name: 'est_arrival'
            },
            {
                data: 'cargo_owner_format',
                name: 'cargo_owner_format',
            },
            {
                data: 'lng_source',
                name: 'lng_source'
            },
            {
                data: 'lng_carrier',
                name: 'lng_carrier'
            },
            {
                data: 'terminal',
                name: 'terminal'
            },
            {
                data: function(data){
                    return new Intl.NumberFormat("id-ID").format(data.lng_nominated);
                },
                name: 'lng_nominated'
            },
            {
                data: function(data){
                    return new Intl.NumberFormat("id-ID").format(data.realization);
                },
                name: 'realization'
            },
            {
                data: 'time_left',
                name: 'time_left',
            },
            {
                data: 'raw_status',
                name: 'raw_status'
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
            }
        ],
        order: [[2, 'desc']]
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
    $(document).on('click', '.edit', function() {
        const id = $(this).attr('id')

        window.location = `/lng-supply-projection/edit/${id}`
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

    dataTable.on('preXhr.dt', function (e, settings, data) {
        if(document.getElementById('userType')?.value) {
            data.userType = document.getElementById('userType').value;
        }

        if(document.getElementById('administrationStatus').value) {
            data.administrationStatus = document.getElementById('administrationStatus').value;
        }

        if(document.getElementById('operationalStatus').value) {
            data.operationalStatus = document.getElementById('operationalStatus').value;
        }
    })

    $('#resetFilter').click(function () {
        window.location = `/lng-supply-projection`
    });

    $('#saveFilter').click(function () {
        let userType = document.getElementById('userType')?.value;
        let administrationStatus = document.getElementById('administrationStatus').value;
        let operationalStatus = document.getElementById('operationalStatus').value;

        if (userType?.includes("Semua")) {
            userType = null;
        }

        if (administrationStatus.includes("Semua")) {
            administrationStatus = null;
        }
        if (operationalStatus.includes("Semua")) {
            operationalStatus = null;
        }

        dataTable.draw();

        $('#filter').modal('hide');
    });

    @if(session('success'))
        toastr.success("{{ session('success') }}", 'Berhasil!');
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}", 'Gagal!');
    @endif
</script>
@endsection
