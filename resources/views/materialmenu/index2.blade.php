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
            <div class="card mt-3">
                <div class="d-flex justify-content-between m-2 align-items-center">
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
                                    <option value="{{ $opt->brand }}">{{ $opt->brand }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="m-2">
                            <select id="filtervendor" class="form-select form-select-md"
                                aria-label=".form-select-md example">
                                <option value="">Select vendor</option>
                                @foreach ($filter3 as $opt)
                                    <option value="{{ $opt->vendor }}">{{ $opt->vendor }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="m-2">
                            <button id="saveFilters" type="button" class="btn btn-outline-info m-1">Filter</button>
                            <button id="resetFilter" type="button" class="btn btn-outline-danger m-1"
                                data-bs-dismiss="modal">Hapus Filter</button>
                        </div>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                            data-bs-target="#addshipnomination" style="height: 38px;max-width: 222px;">
                            Import <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-upload"></i>
                            </p>
                        </button>
                        <div class="d-flex m-3 align-items-center">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#exportmaterial" style="height: 38px;max-width: 222px">
                                Export<p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                        class="fas fa-download"></i></p>
                            </button>
                        </div>
                        <div>
                            <a href="/material-menu/create" class="btn btn-info"
                                style="height: 38px;max-width: 222px;margin-right: 16px">Tambah Material<p class="my-1"
                                    style="font-size: 28px;margin-left: 8px">+</p></a>
                        </div>
                        {{-- <button id="btnadd" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Add Material <p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button> --}}
                    </div>
                </div>
            </div>
            <div class="modal fade" id="exportmaterial" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Export Tabel</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <p class="text-center">Pilih data yang ingin diexport</p>
                        <div class="modal-body my-0">
                            <div class="container">
                                {{-- ini baiknya namanya disesuikan dengan material-menu ya, soalnya masi pake opeartion - rafi --}}
                                <div class="row">
                                    <div class="my-1 align-items-center justify-content-center">
                                        <a class="btn btn-success btn-lg w-100" href="/material-menu/export">Equipment</a>
                                    </div>
                                    <div class="my-1 align-items-center justify-content-center">
                                        <a class="btn btn-info btn-lg w-100"
                                            href="{!! route('databaseOperation.export', ['type' => 'orf']) . '?' !!}{{ !isset($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'] }}">Services</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Import Excel-->
            <div class="modal fade" id="addshipnomination" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Import Excel File</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class=" mb-3 d-flex">
                                <a href="{{ route('materialmenu.downloadTemplate') }}" class="btn btn-info"
                                    style="width: 20rem; height: 38px; margin-right: 16px;">
                                    Unduh Template Excel
                                    <p class="my-1" style="font-size: 14px; margin-left: 8px">
                                        <i class="fas fa-download"></i>
                                    </p>
                                </a>
                                <p class="">Pastikan untuk import file sesuai template yang disediakan</p>
                            </div>
                            <form action="{{ route('materialmenu.import') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <label for="file">Import File (.xlsx, .xls, .csv):</label>
                                <input type="file" id="file" class="form-control" name="file"
                                    accept=".xlsx, .xls, .csv">
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-primary" type="submit">Upload and Import</button>
                                </div>
                            </form>
                        </div>
                        {{-- end menu  --}}
                    </div>
                </div>
            </div>

            <!--End Modal Import Excel-->
            <div class="card my-4">
                <div class="card-body mx-3">
                    <ul class="nav nav-tabs" id="tabDbOperation" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="fsru-tab" data-bs-toggle="tab" data-bs-target="#fsru"
                                type="button" role="tab" aria-controls="fsru" aria-selected="true"
                                data-table="tableFsru">Equipment</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="orf-tab" data-bs-toggle="tab" data-bs-target="#orf"
                                type="button" role="tab" aria-controls="orf" aria-selected="false"
                                data-table="tableOrf">Services</button>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content p-0" id="contentTabDbOperation">
                <div class="tab-pane fade show active" id="fsru" role="tabpanel" aria-labelledby="fsru-tab">
                    <div class="card my-4">
                        <div class="rounded mx-3 my-4 card-datatable"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <table id="materialmenu" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Material</th>
                                        <th>Kategori Material</th>
                                        <th>Spesifikasi</th>
                                        <th>Brand</th>
                                        <th>Vendor</th>
                                        <th>Kode Material</th>
                                        <th>Satuan</th>
                                        <th>Harga Barang</th>
                                        <th>Tanggal Quotation</th>
                                        {{-- <th>Status</th> --}}
                                        <th>Link PDF</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="orf" role="tabpanel" aria-labelledby="orf-tab">
                    <div class="card my-4">
                        <div class="rounded mx-3 my-4"
                            style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                            <p style="text-align: center">This fiture is in development phase...</p>
                            {{-- <table id="tableOrf" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Service</th>
                                        <th>Kategori Service</th>
                                        <th>Spesifikasi</th>
                                        <th>Brand</th>
                                        <th>Vendor</th>
                                        <th>Kode Service</th>
                                        <th>Satuan</th>
                                        <th>Harga Barang</th>
                                        <th>Tanggal Quotation</th>
                                        <th>Link PDF</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteMaterial" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus material ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" class="btn btn-danger">Iya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteMaterial" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus material ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" class="btn btn-danger">Iya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--/ Ajax Sourced Server-side -->
        <!--/ Content -->
    @endsection

    @section('javascript')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
        </script>
        <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
        </script>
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
                    deferRender: true,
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
                            data: null,
                            sortable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1
                            }
                        },
                        {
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
                        //Cek ini Mas Rafi
                        // {

                        //     data: 'raw_status',
                        //     name: 'raw_status'

                        // },
                        {
                            data: 'document',
                            name: 'document',
                            render: function(data, type, row) {

                                // Assuming 'document' is the column containing the document URL
                                return '<a href="' + data +
                                    '" target="_blank" class="btn btn-info" style="height: 28px;width: 7rem">Link PDF</a>';
                                return '<a href="' + data +
                                    '" target="_blank" class="btn btn-info" style="height: 28px;width: 7rem">Link PDF</a>';
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            searchable: false
                        }
                    ],
                    order: [
                        [1, 'asc']
                    ]
                })
                $('#resetFilter').click(function() {
                    window.location = `/material-menu`
                });
                $('#saveFilters').click(function() {
                    let categoryFilter = document.getElementById('filtercategory').value;
                    let brandFilter = document.getElementById('filterbrand').value;
                    let vendorFilter = document.getElementById('filtervendor').value;

                    // Log the filters for debugging
                    console.log('Category Filter:', categoryFilter);
                    console.log('Brand Filter:', brandFilter);
                    console.log('Vendor Filter:', vendorFilter);

                    // Check if the filter value is 'all' and set it to null
                    if (categoryFilter.includes("all")) {
                        categoryFilter = null;
                    }
                    if (brandFilter.includes("all")) {
                        brandFilter = null;
                    }
                    if (vendorFilter.includes("all")) {
                        vendorFilter = null;
                    }

                    // Apply the filters to the DataTable
                    dataTable.column('category:name').search(categoryFilter);
                    dataTable.column('brand:name').search(brandFilter);
                    dataTable.column('vendor:name').search(vendorFilter);

                    // Redraw the DataTable
                    dataTable.draw();

                    // Hide the filter modal
                    $('#filter').modal('hide');
                });


                dataTable.on('draw', function() {
                    regDropdown();
                })

                dataTable.on('preXhr.dt', function(e, settings, data) {
                    if (document.getElementById('filtercategory').value) {
                        data.categoryFilter = document.getElementById('filtercategory').value;
                    }
                    if (document.getElementById('filterbrand').value) {
                        data.brandFilter = document.getElementById('filterbrand').value;
                    }
                    if (document.getElementById('filtervendor').value) {
                        data.vendorFilter = document.getElementById('filtervendor').value;
                    }
                });


                $(document).on('click', '.delete', function() {
                    const id = $(this).attr('id');
                    const deleteFormElem = document.getElementById('deleteForm');
                    deleteFormElem.action = `/material-menu/delete/${id}`;

                    $('#deleteMaterial').modal('show');
                })

                $(document).on('click', '.edit', function() {
                    const id = $(this).attr('id')
                    window.location = `/material-menu/edit/${id}`
                })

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
            });
        </script>
    @endsection
