@extends('include/admin-header', ['activePage' => $activePage])
@section('container')
    <style>
        option[disabled] {
            color: white;
            background-color: gray;
        }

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
        @include('include.flash-message')
        <div class="content-wrapper">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1"
                    style="background-color: white">
                    <h5>Tambah Formula</h5>
                    <button id="btncancel" type="button" class="btn-close"></button>
                </div>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card mb-4">
                        <h5 class="card-header">Formula Laytime</h5>
                        <form action="{{ route('laytimeFormula.update', $laytimeFormula->id) }}" method="POST"
                            id="createForm" enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="formulaName">Nama Formula*</label>
                                        <input type="text" id="formulaName" class="form-control"
                                            placeholder="Masukkan Nama Formula" name="formulaName" autocomplete="off"
                                            required value="{{ $laytimeFormula->formula_name }}" />
                                        <div class="invalid-feedback">Wajib isi Nama Formula.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="wrdName">Variabel A*</label>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <select class="form-select" id="startColumnNameStart"
                                                    name="startColumnNameStart" required>
                                                    <option value=""></option>
                                                    @foreach ($laytimeFormula->getAllowedColumnForLaytimeFormula(true) as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($laytimeFormula->start_column_name_start == $key) selected @endif>
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-1">
                                                <p style="line-height: 38px; text-align: center;" class="m-0"> - </p>
                                            </div>
                                            <div class="col-md-4">
                                                <select class="form-select" id="startColumnNameEnd"
                                                    name="startColumnNameEnd" required>
                                                    <option value=""></option>
                                                    @foreach ($laytimeFormula->getAllowedColumnForLaytimeFormula(true) as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($laytimeFormula->start_column_name_end == $key) selected @endif>
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="invalid-feedback">Wajib isi Variabel A.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="wrdName">Variabel B</label>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <select class="form-select" id="endColumnNameStart"
                                                    name="endColumnNameStart">
                                                    <option value=""></option>
                                                    @foreach ($laytimeFormula->getAllowedColumnForLaytimeFormula(true) as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($laytimeFormula->end_column_name_start == $key) selected @endif>
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-1">
                                                <p style="line-height: 38px; text-align: center;" class="m-0"> - </p>
                                            </div>
                                            <div class="col-md-4">
                                                <select class="form-select" id="endColumnNameEnd" name="endColumnNameEnd">
                                                    <option value=""></option>
                                                    @foreach ($laytimeFormula->getAllowedColumnForLaytimeFormula(true) as $key => $value)
                                                        <option value="{{ $key }}"
                                                            @if ($laytimeFormula->end_column_name_end == $key) selected @endif>
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="invalid-feedback">Wajib isi Variabel B.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="formula">Fungsi*</label>
                                        <select class="form-select" id="formula" name="formula" required>
                                            <option value=""></option>
                                            @foreach ($laytimeFormulaEnum as $key => $value)
                                                <option value="{{ $value['value'] }}" id="formula-{{ $value['value'] }}"
                                                    @if ($laytimeFormula->formula_number == $value['value']) selected @endif>{{ $value['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">Wajib isi Fungsi.</div>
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

    <script>
        $varBSet = $("#endColumnNameEnd").val() !== "" && $("#endColumnNameStart").val() !== "";

        $(document).ready(function() {
            validateSelection();
        });

        function validateSelection() {
            $("[id^=formula-]").prop('disabled', !$varBSet);
            $("#formula-0").prop('disabled', $varBSet);

            if ($varBSet && $("#formula").val() == 0) {
                $("#formula").val("");
            } else if (!$varBSet && $("#formula").val() != 0) {
                $("#formula").val("");
            }
        }

        $("#endColumnNameStart").on('change', function() {
            if (this.value !== "" && $("#endColumnNameEnd").val() !== "")
                $varBSet = true;
            else
                $varBSet = false;

            validateSelection();
        })

        $("#endColumnNameEnd").on('change', function() {
            if (this.value !== "" && $("#endColumnNameStart").val() !== "")
                $varBSet = true;
            else
                $varBSet = false;

            validateSelection();
        })

        $("#startColumnNameStart").on('change', function() {
            validateSelection();
        });

        $("#startColumnNameEnd").on('change', function() {
            validateSelection();
        });

        $("#btncancel").on('click', function() {
            window.location.href = "{{ route('laytimeFormula.index') }}";
        });
    </script>
@endsection
