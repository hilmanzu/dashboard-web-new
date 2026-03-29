@extends('include/admin-header', ['activePage' => 'users'])
@section('container')
    <div class="layout-page">
        <style>
            .required {
                color: #DB4437;
            }

            .step {
                height: 12px;
                width: 50%;
                background-color: #A8AAAE;
                border-radius: 12px;
            }

            .step-active {
                background-color: #00CFE8 !important;
            }

            .hidden {
                display: none !important;
            }
        </style>
        @include('include.flash-message')
        <form class="needs-validation" action="{{ route('users.performImport') }}" method="post" id="storeSupplyProjection"
            enctype="multipart/form-data" novalidate>
            @csrf
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                    <h5>Bulk Import Pengguna</h5>
                </div>

                <div class="d-flex justify-content-center align-items-center "
                    style="background-color: white;padding-top: 20px;">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#import-form"
                                role="tab" aria-selected="true">
                                Form Input
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#valid-values" role="tab"
                                aria-selected="false">
                                List Input Valid
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="d-flex justify-content-center align-item-center mt-4"
                    style="height: 100%; margin-bottom: 200px">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card" style="width:90%">
                        <div class="col-12 p-4">
                            <div class="content-header mb-3">
                                <h5 id="title-form" class="mb-0">Import Pengguna</h5>
                            </div>
                            <hr />
                            <!-- Form -->
                            <section class="tab-content p-0">
                                <div class="tab-pane fade active show" id="import-form" role="tabpanel">
                                    <form action="{{ route('users.performImport') }}" method="post" id="createForm"
                                        enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                                        @csrf
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="user-type" class="form-label"><span
                                                            id="label_user_type">Tipe
                                                            Pengguna</span>
                                                        <span class="required">*</span></label>
                                                    <select class="form-select" id="user-type" aria-describedby="user-type"
                                                        name="type_id">
                                                        <option value="1">Internal</option>
                                                        <option value="2">Eksternal</option>
                                                    </select>
                                                    <div class="invalid-feedback">Harus diisi.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row step-1">
                                            <div class="col-12">
                                                <div class="form-group document-div">
                                                    <label>Dokumen <span class="required">*</span></label>
                                                    <input type="file" name="file" class="form-control document"
                                                        multiple accept=".xls,.xlsx" required>
                                                    <div class="invalid-feedback">Wajib unggah file</div>
                                                </div>
                                                <div class="col-md-8 docs">

                                                </div>
                                            </div>
                                        </div>
                                        <br />
                                        <div class="d-flex justify-content-end m-2 align-items-center">
                                            <button class="btn btn-primary btn-next" type="submit">
                                                <span class="align-middle d-sm-inline-block d-none me-sm-1">Kirimkan</span>
                                                <i class="ti ti-arrow-right"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </section>

                            <section class="tab-content p-0">
                                <div class="tab-pane fade hide" id="valid-values" role="tabpanel">
                                    <div class="row g-3">
                                        <div class="table-responsive text-nowrap">
                                            <table class="table my-3">
                                                <thead class="table-light">
                                                    <tr>
                                                        @foreach (array_keys($available_lists) as $header)
                                                            <td>{{ $header }}</td>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                    @php
                                                        $max = max(array_map('count', $available_lists));
                                                    @endphp

                                                    @for ($i = 0; $i < $max; $i++)
                                                        <tr>
                                                            @foreach ($available_lists as $list)
                                                                <td>
                                                                    @if (isset($list[$i]))
                                                                        {{ $list[$i] }}
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Form -->
                        </div>
                    </div>
                </div>
            </div>
            <footer class="text-center text-white"
                style="background-color: white;position: fixed;bottom:0; left: 0; right: 0;">
                <div id="flex-action" class="d-flex p-3 justify-content-end">
                    <a href="{{ route('users.downloadTemplate') }}?type=1" class="btn btn-info">Template Internal</a>
                    <a href="{{ route('users.downloadTemplate') }}?type=2" class="btn btn-info"
                        style="margin-left: 10px;">Template Eksternal</a>
                </div>
            </footer>
        </form>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript"></script>
@endsection
