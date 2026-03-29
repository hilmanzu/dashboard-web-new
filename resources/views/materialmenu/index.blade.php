@extends('include/admin-header', ['activePage' => 'materialmenu'])
@section('container')
    <style>
        .supply-clickable {
            cursor: pointer;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Material Menu'])
        @include('include.flash-message')

        <div class="m-4 pt-lg-1">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    {{-- Filter Ship Nomination --}}
                    <div class="d-flex m-3 align-items-center">
                        <div class="m-2">
                                <select id="filtercategory" class="form-select form-select-md"
                                    aria-label=".form-select-md example">
                                    <option value="">Select Category</option>
                                    @foreach ($filter1 as $opt)
                                        <option value="{{ $opt->category }}">{{ $opt->category }}</option>
                                    @endforeach
                                </select>
                        </div>
                        <div class="m-2">
                            <select id="filterbrand" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option value="">Select brand</option>
                                @foreach ($filter2 as $opt)
                                    <option value="{{ $opt }}">{{ $opt->brand }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="m-2">
                            <select id="filtervendor" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option value="">Select vendor</option>
                                @foreach ($filter3 as $opt)
                                    <option value="{{ $opt }}">{{ $opt->vendor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="m-2">
                            <button id="saveFilter" type="button" class="btn btn-outline-info m-1">Filter</button>
                            <button id="resetFilter" type="button" class="btn btn-outline-danger m-1"
                                data-bs-dismiss="modal">Hapus Filter</button>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="/material-menu/edit" class="btn btn-secondary"
                            style="height: 38px;max-width: 222px;margin-right: 16px">edit<p class="my-1"
                                style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                        <a href="/ship-nomination/export" class="btn btn-secondary"
                            style="height: 38px;max-width: 222px;margin-right: 16px">Import<p class="my-1"
                                style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p></a>
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addmaterial"
                            style="height: 38px;max-width: 222px;">
                            Add Material <p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="materialmenu" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Material</th>
                                <th>Kategori Material</th>
                                <th>Spesifikasi</th>
                                <th>Brand</th>
                                <th>Vendor</th>
                                <th>Kode Material</th>
                                <th>Satuan</th>
                                <th>Harga Barang</th>
                                <th>Tanggal Quotation</th>
                                <th>Link PDF</th>

                            </tr>
                        </thead>
                    </table>
                </div>
                <!-- Modal import apps-->
                <div class="modal fade" id="addmaterial" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content" style="margin-top: 20%">
                            <div class="modal-header">
                                <h2 class="modal-title mx-auto">Drop Excel File</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form action="{{ route('materialmenu.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="file">Choose a file:</label>
                                <input type="file" id="file" name="file" accept=".xlsx, .xls, .csv">


                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-primary" type="submit">Upload and Import</button>
                            </form>
                        </div>
                        {{-- end menu  --}}
                    </div>
                </div>
            </div>
        </div>
        <!--End Modal Add Ship Nomination-->
    </div>
    </div>
    <!--/ Ajax Sourced Server-side -->
    <!--/ Content -->
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src=""></script>
    <script type="text/javascript">
        let searchAddmaterial = $("#searchAddmaterial").val();
        moment.locale('id');

        $(document).ready(function() {
            var dataTable
            dataTable = $('#materialmenu').DataTable({
                scrollX: true,
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                scrollCollapse: true,
                fixedColumns: {
                    right: 2
                },
                scrollY:'500px',
                autoWidth: false,
                ajax: "{!! route('materialmenu.index') !!}",
                order: [
                    [2, 'desc']
                ],
                columns: [{
                        data: 'material_name',
                        name: 'material_name',
                    },
                    {
                        data: 'category',
                        name: 'category',
                    },
                    {
                        data: 'material_specification',
                        name: 'material_specification',
                        class: 'text-center',
                    },
                    {
                        data: 'brand',
                        name: 'brand'
                    },
                    {
                        data: 'vendor',
                        name: 'vendor',
                    },
                    {
                        data: 'material_code',
                        name: 'material_code',
                    },
                    {
                        data: 'unit',
                        name: 'unit'
                    },
                    {
                        data: 'formatted_price',
                        name: 'formatted_price',
                    },
                    {
                        data: 'quotation_date',
                        name: 'quotation_date '
                    },
                    {
                        data: 'document',
                        name: 'document',
                        render: function(data, type, row) {
                            // Assuming 'document' is the column containing the document URL
                            return '<a href="' + data + '" target="_blank">Link Document</a>';
                        }
                    }
                ],
                order: [
                    [2, 'desc']
                ]
            })
            $('#resetFilter').click(function() {
                window.location = `/ship-nomination`
            });

            $('#saveFilter').click(function() {
                let userType = document.getElementById('userType')?.value;
                let requestType = document.getElementById('requestType').value;
                let administrationStatus = document.getElementById('administrationStatus').value;

                if (userType?.includes("All")) {
                    userType = null;
                }

                if (requestType.includes("All")) {
                    requestType = null;
                }

                if (administrationStatus.includes("All")) {
                    administrationStatus = null;
                }

                dataTable.draw();

                $('#filter').modal('hide');
            });

            $("search").keyup(function() {
                console.log('searchAddShip', searchAddShip)
            });


            dataTable.on('draw', function() {
                regDropdown();
            })

            // $(document).on('click', '.view', function() {
            //     const id = $(this).attr('id')

            //     window.location = `/ship-nomination/${id}`
            // })

            // $(document).on('click', '.download', function() {
            //     const id = $(this).attr('id')

            //     window.location = `/ship-nomination/download/${id}`
            // })

            // $(".supply-clickable").on('click', function(){
            //   const target = $(this).data('target');
            //   $(".supply-clickable").each(() => {
            //     $(`input[type="radio"]`).removeAttr('checked');
            //   })

            //   $(`input[type="radio"][id="${target}"]`).attr('checked', true);
            // })

            // $(document).on('click', '.edit', function() {
            //     const id = $(this).attr('id')

            //     window.location = `/ship-nomination/edit/${id}`
            // })
            /*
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





                    $(document).on('click', '.delete', function () {
                        const id = $(this).attr('id')

                        Swal.fire({
                            title: "Yakin untuk menghapus data ?",
                            text: "Laytime & Demurrage yang berkaitan dengan data ini akan terhapus.",
                            icon: 'warning',
                            showCancelButton: true,
                            showConfirmButton: true,
                            confirmButtonText : 'Hapus',
                            cancelButtonText : 'Batal',
                        }).then(resp => {
                            if(resp.value){
                                $.ajax({
                                    url: `/ship-nomination/delete/${id}`,
                                    type: 'post',
                                    data: {
                                        "_token" : `{{ csrf_token() }}`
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
                        window.location = `/ship-nomination`
                    });




                    */
        });
    </script>
@endsection
