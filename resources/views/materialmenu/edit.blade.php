@extends('include/admin-header', ['activePage' => 'materialmenu'])
@section('container')
    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
    <div class="layout-page">
        {{-- @include('include.flash-message') --}}
        <div class="content-wrapper">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1"
                    style="background-color: white">
                    <h5>Tambah Material</h5>
                    <button id="btncancel" type="button" class="btn-close"></button>
                </div>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card mb-4">
                        <h5 class="card-header">Informasi Material</h5>
                        <form action="{{ route('materialmenu.performEdit', ['Id' => $data->id]) }}" method="post" id="createForm"
                            enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="material_name">Nama Material*</label>
                                        <input type="text" id="material_name" class="form-control" value="{{$data->material_name}}"
                                            placeholder="Masukkan Nama Material" name="material_name" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="category">Kategori*</label>
                                        <input type="text" list="suggestions1" id="category" class="form-control" value="{{$data->category}}"
                                            placeholder="Masukkan Kategori" name="category" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="material_specification">Spesifikasi*</label>
                                        <input type="text" list="suggestions" id="material_specification" value="{{$data->material_specification}}"
                                            class="form-control" placeholder="Masukkan Spesifikasi"
                                            name="material_specification" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="brand">Brand*</label>
                                        <input type="text" list="suggestions2" id="brand" class="form-control" value="{{$data->brand}}"
                                            placeholder="Masukkan Brand" name="brand" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="vendor">Vendor*</label>
                                        <input type="text" list="suggestions3" id="vendor" class="form-control" value="{{$data->vendor}}"
                                            placeholder="Masukkan Nama Vendor" name="vendor" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="material_code">Kode*</label>
                                        <input type="text" step="any" id="material_code" class="form-control" value="{{$data->material_code}}"
                                            placeholder="Masukkan Kode" name="material_code" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="unit">Satuan*</label>
                                        <input type="text" list="suggestions4" id="unit" class="form-control" value="{{$data->unit}}"
                                            placeholder="Masukkan Satuan" name="unit" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="currency">Mata Uang*</label>
                                        <input type="text" list="suggestions5" id="currency" class="form-control" value="{{$data->currency}}"
                                            placeholder="Masukkan Mata Uang" name="currency" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="material_price">Harga material*</label>
                                        <input type="number" step="any" id="material_price" class="form-control" value="{{$data->material_price}}"
                                            placeholder="Masukkan Harga Satuan" name="material_price"
                                            autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="estArrival">Tanggal Quotation*</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control flatpickr-validation" value="{{$data->quotation_date}}"
                                                placeholder="YYYY-MM-DD" id="estArrival" name="quotation_date"
                                                autocomplete="off" />
                                            <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label" for="document">Link Dokumen*</label>
                                        <input type="text" list="suggestions4" id="document" class="form-control" value="{{$data->document}}"
                                            placeholder="Masukkan Link Dokumen" name="document" autocomplete="off" />
                                    </div>
                                </div>
                            </div>


                <div class="d-flex justify-content-end text-center p-3">
                    <button type="submit" class="btn btn-info mx-2">
                        Kirimkan
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white"
                            class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
                            <path fill-rule="evenodd"
                                d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                        </svg>
                    </button>
                    </form>
                </div>

        </div>
    </div>

    <datalist id="suggestions1">
        @foreach ($data1 as $opt)
            <option value="{{ $opt->category }}">
        @endforeach
    </datalist>

    <datalist id="suggestions2">
        @foreach ($data2 as $opt)
            <option value="{{ $opt->brand }}">
        @endforeach
    </datalist>

    <datalist id="suggestions3">
        @foreach ($data3 as $opt)
            <option value="{{ $opt->vendor }}">
        @endforeach
    </datalist>
    <datalist id="suggestions4">
        @foreach ($data4 as $opt)
            <option value="{{ $opt->unit }}">
        @endforeach
    </datalist>
    <datalist id="suggestions5">
      @foreach ($data5 as $opt)
          <option value="{{ $opt->currency}}">
      @endforeach
  </datalist>


    {{-- dropdown form --}}
@endsection
@section('javascript')
    <script>
        $("#btncancel").click(function() {
            window.location = `/material-menu/`
        });

            $("#createForm").validate({
                ignore: [],
                rules: {
                    material_name: {
                        required: true,
                    },
                    quotation_date: {
                        required: true,
                    },
                    material_price: {
                        required: true,
                    },
                    category: {
                        required: true,
                    },
                    brand: {
                        required: true,
                    },
                    vendor: {
                        required: true,
                    },
                    material_code: {
                        required: true,
                    },
                    unit: {
                      required: true,
                    },
                    currency: {
                      required: true,
                    },
                    document: {
                      required: true,
                    }
                },
                messages: {
                    material_name: {
                        required: "Form ini tidak boleh kosong"
                    },
                    quotation_date: {
                        required: "Form ini tidak boleh kosong"
                    },
                    material_price: {
                        required: "Form ini tidak boleh kosong",
                        number: "Harus input angka"
                    },
                    category: {
                        required: "Form ini tidak boleh kosong"
                    },
                    brand: {
                        required: "Form ini tidak boleh kosong"
                    },
                    vendor: {
                        required: "Form ini tidak boleh kosong"
                    },
                    material_code: {
                        required: "Form ini tidak boleh kosong",
                    },
                    unit: {
                        required: "Form ini tidak boleh kosong",
                    },
                    currency: {
                        required: "Form ini tidak boleh kosong",
                    },
                    document: {
                        required: "Masukan document quotation"
                    }
                },
           });
    </script>
@endsection
