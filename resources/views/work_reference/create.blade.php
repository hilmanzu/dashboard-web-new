@extends('include/admin-header', ['activePage' => $activePage])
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
                    <h5>Tambah Dokumen</h5>
                    <button id="btncancel" type="button" class="btn-close"></button>
                </div>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card mb-4">
                        <h5 class="card-header">Dokumen Acuan Kerja</h5>
                        <form action="{{ route('workReference.store') }}" method="post" id="createForm"
                            enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="wrdName">Nama Dokumen Acuan Kerja*</label>
                                        <input type="text" id="wrdName" class="form-control"
                                            placeholder="Masukkan Nama Dokumen Acuan Kerja" name="wrdName"
                                            autocomplete="off" required />
                                        <div class="invalid-feedback">Wajib isi Nama Dokumen Acuan Kerja.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="documentNumber">Nomor Dokumen*</label>
                                        <input type="text" id="documentNumber" class="form-control"
                                            placeholder="Masukkan Nomor Dokumen" name="documentNumber" autocomplete="off"
                                            required />
                                        <div class="invalid-feedback">Wajib isi Nomor Dokumen.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="divisionName">Divisi*</label>
                                        <div class="input-group">
                                            <input type="hidden" class="form-control" id="divisionId" name="divisionId"
                                                autocomplete="off" value="{{ old('divisionId') ?? ($divisionId ?? 1) }}" />
                                            <input type="text" class="form-control" disabled id="divisionName"
                                                name="divisionName" autocomplete="off"
                                                value="{{ old('name') ?? ($division->name ?? 'Divisi Admin') }}" required />
                                            <div class="invalid-feedback">Wajib isi Divisi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="documentType">Tipe Dokumen*</label>
                                        <div class="input-group">
                                            <select class="form-select" id="documentType" name="documentType" required>
                                                @foreach ($options as $option)
                                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Wajib isi Tipe Dokumen.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="mitraName">Deskripsi Dokumen*</label>
                                        <div class="input-group">
                                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                            <div class="invalid-feedback">Wajib isi Deskripsi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="startDate">Tanggal Berlaku*</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control flatpickr-validation"
                                                placeholder="YYYY-MM-DD" id="startDate" name="startDate" autocomplete="off"
                                                required />
                                            <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                            <div class="invalid-feedback">Wajib isi Tanggal Berlaku.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="endDate">Tanggal Berakhir*</label>
                                        <div class="input-group input-group-merge">
                                            <input type="text" class="form-control flatpickr-validation"
                                                placeholder="YYYY-MM-DD" id="endDate" name="endDate" autocomplete="off"
                                                required />
                                            <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                            <div class="invalid-feedback">Wajib isi Tanggal Berakhir.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group document-div">
                                        <label>Dokumen</label>
                                        <input type="file" name="document" class="form-control document" multiple
                                            accept="application/pdf" required>
                                        <div class="invalid-feedback">Wajib unggah file</div>
                                    </div>
                                    <div class="col-md-8 docs">

                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <footer class="text-center text-white" style="background-color: white">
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
            </footer>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
@endsection
