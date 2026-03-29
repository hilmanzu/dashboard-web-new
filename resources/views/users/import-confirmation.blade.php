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
                    <h5>Bulk Import Confirmation</h5>
                </div>
                <div class="d-flex justify-content-center align-item-center mt-4" style="height: 100%; margin-bottom: 200px">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card" style="width:90%">
                        <div class="col-12 p-4">
                            <div class="content-header mb-3">
                                <h5 id="title-form" class="mb-0">Konfirmasi Import Pengguna</h5>
                            </div>
                            <hr />
                            <!-- Form -->
                            <form action="{{ route('users.performImport') }}" method="post" id="createForm"
                                enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                                {{ Form::hidden('type_id', $type_id) }}
                                {{ Form::hidden('file_path', $filePath) }}
                                {{ Form::hidden('confirmed', 'true') }}
                                @csrf
                                <div class="row g-3">
                                    <div class="table-responsive text-nowrap">
                                        <table class="table my-3">
                                            <thead class="table-light">
                                                <tr>
                                                    @foreach ($userLists[0] as $header)
                                                        <td>{{ $header }}</td>
                                                    @endforeach
                                                    <td>Status</td>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @foreach ($userLists as $key => $value)
                                                    <tr>
                                                        @if ($key === 0)
                                                            @continue
                                                        @endif
                                                        @foreach ($value as $row)
                                                            <td>{{ $row }}</td>
                                                        @endforeach
                                                        <td>
                                                            <span
                                                                class='badge bg-{{ App\Models\User::isUserExist($type_id == 1 ? $value[7] : $value[9]) ? 'danger' : 'success' }}'
                                                                style='width:150px'>{{ App\Models\User::isUserExist($type_id == 1 ? $value[7] : $value[9]) ? 'Sudah Ada' : 'Belum Ada' }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr />
                                <div class="d-flex justify-content-end m-2 align-items-center">
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Konfirmasi</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                            <!-- Form -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript"></script>
@endsection
