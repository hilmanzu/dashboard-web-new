@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
    <style>
        .supply-clickable {
            cursor: pointer;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Ship Nomination'])
        @include('include.flash-message')

        <div class="m-4 pt-lg-3">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                    {{-- <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-outline-info" style="margin-left: 24px" data-bs-toggle="modal" data-bs-target="#filter">Filter
                    </button>
                </div> --}}
                    {{-- Filter Ship Nomination --}}
                    <div class="d-flex m-3 align-items-center">
                        <div class="m-2">
                            @if (auth()->user()->userInfo->type != 2)
                                <select id="userType" class="form-select form-select-md" aria-label=".form-select-md example">
                                    <option value="">Tipe Pengguna</option>
                                    <option value="1">Internal</option>
                                    <option value="2">External</option>
                                </select>
                            @endif
                        </div>
                        <div class="m-2">
                            <select id="requestType" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option value="">Tipe Request</option>
                                <option value="new_vessel_compatibility_study">New Vessel-Compatibility Study</option>
                                <option value="registered_approved_vessel_safety_screening">Registered/Approved
                                    Vessel-Safety Screening</option>
                            </select>
                        </div>
                        <div class="m-2">
                            <select id="administrationStatus" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option value="">Status Administrasi</option>
                                <option value="sscs_in_progress">SSCS (Progress)</option>
                                <option value="sscs_completed">SSCS (Completed)</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="m-2">
                            <button id="saveFilter" type="button" class="btn btn-outline-info m-1">Filter</button>
                            <button id="resetFilter" type="button" class="btn btn-outline-danger m-1"
                                data-bs-dismiss="modal">Hapus Filter</button>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="/ship-nomination/export" class="btn btn-success"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Export<p class="my-1"
                                style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                        <button type="button" class="btn btn-info" data-bs-toggle="modal"
                            data-bs-target="#addshipnomination" style="height: 38px;max-width: 222px;margin-right: 8px;">
                            Add Ship Nomination<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="shipNomination" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>ETD</th>
                                <th>ETA</th>
                                <th>Nama Kapal</th>
                                <th>Nama Client</th>
                                <th>Projection</th>
                                <th>Tipe Permintaan</th>
                                <th>Menyetujui</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <!-- Modal Add Ship Nomination-->
                <div class="modal fade" id="addshipnomination" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content" style="margin-top: 20%">
                            <div class="modal-header">
                                <h2 class="modal-title mx-auto">Add Ship Nomination</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-header">
                                <p class="modal-title mx-auto fs-5">Select one of the following options.</p>
                            </div>
                            <form action="" method="post">
                                <div class="modal-body">
                                    {{-- menu --}}
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="card supply-clickable" data-target="withsupply">
                                                <div
                                                    class="card-body d-flex flex-column justify-content-center align-items-center">
                                                    <i class="ti ti-report-search"></i>
                                                    <p class="card-text fs-5 text-center mt-2" style="width: 80%">With
                                                        Supply
                                                        Projection</p>
                                                    <input class="form-check-input" type="radio" name="selectaddship"
                                                        id="withsupply" value="withsupply">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="card supply-clickable" data-target="withoutsupply">
                                                <div
                                                    class="card-body d-flex flex-column justify-content-center align-items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-clipboard-x" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd"
                                                            d="M6.146 7.146a.5.5 0 0 1 .708 0L8 8.293l1.146-1.147a.5.5 0 1 1 .708.708L8.707 9l1.147 1.146a.5.5 0 0 1-.708.708L8 9.707l-1.146 1.147a.5.5 0 0 1-.708-.708L7.293 9 6.146 7.854a.5.5 0 0 1 0-.708z" />
                                                        <path
                                                            d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z" />
                                                        <path
                                                            d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z" />
                                                    </svg>
                                                    <p class="card-text fs-5 text-center mt-2" style="width: 80%">
                                                        Without
                                                        Supply
                                                        Projection</p>
                                                    <input class="form-check-input" type="radio" name="selectaddship"
                                                        id="withoutsupply" value="withoutsupply">
                                                </div>
                                            </div>
                                        </div>
                                        {{-- end menu  --}}
                                    </div>
                            </form>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button id="nextship" type="button" class="btn btn-primary">Next</button>
                            </div>
                            {{-- end menu  --}}
                        </div>
                    </div>
                </div>
            </div>
            <!--End Modal Add Ship Nomination-->
            <!-- Modal Filter Ship Nomination--->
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
                        <option selected value="">All Type</option>
                        <option value="1">Internal</option>
                        <option value="2">External</option>
                    </select>
                    @endif
                    <p>Request Type</p>
                    <select id="requestType" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                        <option selected value="">All Type</option>
                        <option value="new_vessel_compatibility_study">New Vessel-Compatibility Study</option>
                        <option value="registered_approved_vessel_safety_screening">Registered/Approved Vessel-Safety Screening</option>
                    </select>
                    <p>Status Administrasi</p>
                    <select id="administrationStatus" class="form-select form-select-lg mb-3" aria-label=".form-select-lg example">
                        <option selected value="">All Status</option>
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

            <div class="modal fade" id="changeAdministrationStatus" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title">Change Administration Status</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ route('shipNomination.updateAdministrationStatus') }}" method="post"
                            id="updateAdministrationStatus" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" value="" name="shipNominationId" id="shipNominationId" />
                                <label class="form-label" for="administrationStatus">Status</label>
                                <select class="select2" id="administrationStatus" name="administrationStatus">
                                    <option value="sscs_completed">SSCS (Completed)</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-link" data-bs-dismiss="modal">Reset</button>
                                <button id="nextship" type="submit" class="btn btn-primary">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--End Modal Change Administration Status- -->
        </div>
    </div>
    <!--/ Ajax Sourced Server-side -->
    <!--/ Content -->
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
    </script>

    <script type="text/javascript">
        let searchAddShip = $("#searchAddship").val();
        moment.locale('id');

        $(document).ready(function() {
            var dataTable
            dataTable = $('#shipNomination').DataTable({
                scrollX: true,
                scrollY: '500px',
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                autoWidth: false,
                ajax: "{!! route('shipNomination.index') !!}",
                order: [
                    [5, 'desc']
                ],
                columns: [{
                        data: 'sts_ke',
                        name: 'sts_ke'
                    },
                    {
                        data: 'kode_sts',
                        name: 'kode_sts'
                    },
                    {
                        data: function(data) {
                            return moment(data.scheduled_loading).format('LL')
                        },
                        name: 'scheduled_loading',
                        defaultContent: 'Belum diisi'
                    },
                    {
                        data: function(data) {
                            return moment(data.scheduled_unloading).format('LL')
                        },
                        name: 'scheduled_unloading',
                        defaultContent: 'Belum diisi'
                    },
                    {
                        data: 'ship.name',
                        name: 'ship.name',
                        defaultContent: 'Belum diisi'
                    },
                    {
                        data: 'client.name',
                        name: 'client.name',
                        defaultContent: 'Belum diisi'
                    },
                    {
                        data: 'supply_projection',
                        name: 'supply_projection',
                        class: 'text-center',
                    },
                    {
                        data: 'request_type_format',
                        name: 'request_type_format'
                    },
                    {
                        data: 'approved_by.name',
                        name: 'approved_by.name',
                        defaultContent: 'Belum disetujui'
                    },
                    {
                        data: function(data) {
                            return moment(data.created_at).format('LL')
                        },
                        name: 'created_at'
                    },
                    {
                        data: 'raw_status',
                        name: 'raw_status'
                    },
                    {
                        data: 'aksi',
                        name: 'aksi',
                        width: '20%'
                    }
                ],
                order: [
                    [2, 'desc']
                ]
            })

            $(document).on('click', '.view', function() {
                const id = $(this).attr('id')

                window.location = `/ship-nomination/${id}`
            })

            $(document).on('click', '.download', function() {
                const id = $(this).attr('id')

                window.location = `/ship-nomination/download/${id}`
            })

            $(".supply-clickable").on('click', function() {
                const target = $(this).data('target');
                $(".supply-clickable").each(() => {
                    $(`input[type="radio"]`).removeAttr('checked');
                })

                $(`input[type="radio"][id="${target}"]`).attr('checked', true);
            })

            // $(document).on('click', '.edit', function() {
            //     const id = $(this).attr('id')

            //     window.location = `/ship-nomination/edit/${id}`
            // })

            $(document).on('click', '.nominate', function() {
                const id = $(this).attr('id')

                window.location = `/ship-nomination/nominate/${id}`
            })

            $('#nextship').click(function() {
                let selectAddShip = document.getElementsByName('selectaddship');
                let selectAddShipValue = '';

                for (let i = 0; i < selectAddShip.length; i++) {
                    if (selectAddShip[i].checked) {
                        selectAddShipValue = selectAddShip[i].value;
                        break;
                    }
                }

                if (selectAddShipValue === '') {
                    // Menambahkan pesan kesalahan
                    const alertMessage = document.createElement('div');
                    alertMessage.classList.add('alert', 'alert-warning', 'mt-3', 'mb-0');
                    alertMessage.innerHTML = 'Harap pilih salah satu opsi sebelum melanjutkan';

                    const modalBody = document.querySelector('#addshipnomination .modal-body');
                    modalBody.appendChild(alertMessage);

                    // Optional: Hide the alert after a few seconds
                    setTimeout(() => {
                        alertMessage.style.display = 'none';
                    }, 5000);

                    return;
                }

                if (selectAddShipValue === 'withsupply') {
                    window.location = '/ship-nomination/create-lng-supply-projection';
                } else {
                    window.location = '/ship-nomination/create';
                }
            });



            dataTable.on('preXhr.dt', function(e, settings, data) {
                if (document.getElementById('userType')?.value) {
                    data.userType = document.getElementById('userType').value;
                }

                if (document.getElementById('requestType').value) {
                    data.requestType = document.getElementById('requestType').value;
                }

                if (document.getElementById('administrationStatus').value) {
                    data.administrationStatus = document.getElementById('administrationStatus').value;
                }
            })

            dataTable.on('draw', function() {
                regDropdown();
            })

            $(document).on('click', '.delete', function() {
                const id = $(this).attr('id')

                Swal.fire({
                    title: "Yakin untuk menghapus data ?",
                    text: "Laytime & Demurrage yang berkaitan dengan data ini akan terhapus.",
                    icon: 'warning',
                    showCancelButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                }).then(resp => {
                    if (resp.value) {
                        $.ajax({
                            url: `/ship-nomination/delete/${id}`,
                            type: 'post',
                            data: {
                                "_token": `{{ csrf_token() }}`
                            },
                            success: function(resp) {
                                return Swal.fire('Berhasil !',
                                    'Data berhasil dihapus !', 'success').then(
                                    () => {
                                        dataTable.ajax.reload();
                                    })
                            },
                            error: function(err) {
                                return Swal.fire('Gagal !', 'Data gagal dihapus !',
                                    'error');
                            }
                        })
                    }
                })
            });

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

            $('#resetFilter').click(function() {
                window.location = `/ship-nomination`
            });

            $('#saveFilter').click(function() {
                let userType = document.getElementById('userType')?.value;
                let requestType = document.getElementById('requestType').value;
                let administrationStatus = document.getElementById('administrationStatus').value;

                if (userType === "") {
                    userType = null;
                }

                if (requestType === "") {
                    requestType = null;
                }

                if (administrationStatus === "") {
                    administrationStatus = null;
                }

                dataTable.draw();

                $('#filter').modal('hide');
            });

            $("search").keyup(function() {
                console.log('searchAddShip', searchAddShip)
            });

            $(document).on('click', '.changeAdministrationStatus', function() {
                const id = $(this).attr('id')
                let shipNominationId = document.getElementById('shipNominationId');
                shipNominationId.value = id;

                $('#changeAdministrationStatus').modal('show');
            })
        });
    </script>
@endsection
