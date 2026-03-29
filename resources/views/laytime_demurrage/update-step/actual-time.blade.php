@extends('include/admin-header', ['activePage' => 'laytimeDemurrage'])
@section('container')
    <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Laytime & Demurrage</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center flex-column" style="margin: 5%;height: 100%;">
                <!-- Ajax Sourced Server-side -->
                <div class="card">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Formula Laytime</h5>
                        </div>
                        <hr />
                        <select class="form-select" id="laytimeFormula" name="laytimeFormula" required>
                            <option value="">Pilih Formula</option>
                            @foreach ($laytimeFormulaOptions as $options)
                                <option value="{{ $options['id'] }}" @if ($laytimeDemurrage->laytime_formula_id === $options['id']) selected @endif>
                                    {{ $options['formula_name'] }}</option>
                            @endforeach
                            <option value="-1">+ Tambah Formula</option>
                        </select>
                        <hr />
                        @if (!$laytimeDemurrage->laytimeFormula)
                            <div class="d-flex justify-content-between m-2 align-items-center">
                                <a href="{{ route('laytimeDemurrage.editAdditional', $laytimeDemurrage->id) }}"
                                    class="btn btn-info mx-2" id="back">
                                    <i class="ti ti-arrow-left"></i>
                                    Kembali
                                </a>
                            </div>
                        @else
                            <div class="content-header mb-3">
                                <h5 class="mb-0">Informasi Waktu Aktual</h5>
                            </div>
                            <hr />
                            <form action="{{ route('laytimeDemurrage.updateActualTime', $laytimeDemurrage->id) }}"
                                method="post" id="storeActualTime" enctype="multipart/form-data" class="needs-validation"
                                novalidate>
                                {{ method_field('PUT') }}
                                @csrf
                                <div class="row g-3">
                                    <div class="table-responsive text-nowrap">
                                        <table class="table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>DESKRIPSI</th>
                                                    <th>WAKTU AKTUAL (HH:MM)</th>
                                                    <th>WAKTU AKTUAL (HOURS)</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @foreach ($laytimeDemurrage->getInformasiOperasional() as $key => $value)
                                                    <tr>
                                                        <td>{{ $key }}</td>
                                                        <td>{{ $value['Actual Time']['HH'] }}:{{ $value['Actual Time']['MM'] }}
                                                        </td>
                                                        <td>{{ $value['Actual Time']['Decimal Hours'] }}</td>
                                                    </tr>
                                                @endforeach
                                                @foreach ($demurrageCalculated as $key => $value)
                                                    @if ($key === 'Laytime Realized' || $key === 'Demurrage')
                                                        @continue
                                                    @endif

                                                    <tr>
                                                        <td>{{ $key }}</td>
                                                        <td>{{ $value['Actual Time']['HH'] }}:{{ $value['Actual Time']['MM'] }}
                                                        </td>
                                                        <td>{{ $value['Actual Time']['Decimal Hours'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <table class="table my-3">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>DESKRIPSI</th>
                                                    <th>WAKTU AKTUAL (HH:MM)</th>
                                                    <th>WAKTU AKTUAL (HOURS)</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                <tr>
                                                    <td>Realisasi Laytime</td>
                                                    <td>{{ $demurrageCalculated['Laytime Realized']['Actual Time']['HH'] }}:{{ $demurrageCalculated['Laytime Realized']['Actual Time']['MM'] }}
                                                    </td>
                                                    <td>{{ $demurrageCalculated['Laytime Realized']['Actual Time']['Decimal Hours'] }}
                                                    </td>
                                                    <input id="realizationTimeHours" type="hidden"
                                                        value="{{ $demurrageCalculated['Laytime Realized']['Actual Time']['Decimal Hours'] }}" /><input
                                                        id="laytimeDemurrageId" type="hidden" name="laytimeDemurrageId"
                                                        value="{{ $laytimeDemurrage->id }}" /></td>
                                                </tr>
                                                <tr>
                                                    <td>Allowed Laytime</td>
                                                    <td></td>
                                                    <td>
                                                        <input type="number" step="any" id="allowedLaytime"
                                                            class="form-control" name="allowedLaytime"
                                                            placeholder="Masukkan Waktu" required
                                                            value="{{ $laytimeDemurrage->allowed_time }}" />
                                                        <input type="hidden" id="isDemurrage" class="form-control"
                                                            name="isDemurrage" placeholder="Masukkan Waktu"
                                                            value="{{ $laytimeDemurrage->is_demurrage == true ? 'true' : 'false' }}" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Demurrage</td>
                                                    <td></td>
                                                    <td>
                                                        <p id="isDemurrageP">
                                                            @if ($laytimeDemurrage->is_demurrage == true)
                                                                <span class="badge bg-label-danger">Demurrage</span>
                                                            @else
                                                                <span class="badge bg-label-success">Tidak</span>
                                                            @endif
                                                        </p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between m-2 align-items-center">
                                    <a href="{{ route('laytimeDemurrage.editAdditional', $laytimeDemurrage->id) }}"
                                        class="btn btn-info mx-2" id="back">
                                        <i class="ti ti-arrow-left"></i>
                                        Kembali
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Lanjut</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                    <!-- /Default Icons Wizard -->
                </div>
            </div>
        </div>
    </div>
@endsection


@section('javascript')
    <script type="text/javascript">
        $('#flatpickr-date').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date").prop('readonly', false)
        $('#flatpickr-date2').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date2").prop('readonly', false)
        $(function() {
            $("#allowedLaytime").on('keyup', function() {
                const realizationTime = document.getElementById('realizationTimeHours').value
                const allowedTime = $(this).val()
                const isDemurrageInput = document.getElementById('isDemurrage')

                if (parseFloat(realizationTime) > parseFloat(allowedTime)) {
                    $('#isDemurrageP').empty().append(
                        '<span class=\"badge bg-label-danger\">Demurrage</span>')
                    isDemurrageInput.value = true
                } else {
                    $('#isDemurrageP').empty().append('<span class=\"badge bg-label-success\">Tidak</span>')
                    isDemurrageInput.value = false
                }
            })

        });

        $('#laytimeFormula').on('change', function() {
            if ($(this).val() === '-1') {
                window.location.href = "{{ route('laytimeFormula.create') }}"
                return
            }

            window.location.href =
                "{{ route('laytimeDemurrage.editActualTime', ['id' => $laytimeDemurrage->id]) }}" +
                "?laytimeFormula=" + $(this).val()
        })
    </script>
@endsection
