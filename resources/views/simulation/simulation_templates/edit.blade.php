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
                    <h5>Edit Template Simulasi</h5>
                    <button id="btncancel" type="button" class="btn-close"></button>
                </div>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card mb-4">
                        <h5 class="card-header">Upload Template Simulasi</h5>
                        <form action="{{ route('simulationTemplates.update', $encodedDataName) }}" method="post"
                            enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="templateName">Nama File*</label>
                                        <input type="text" id="templateName" class="form-control"
                                            placeholder="Masukkan Nama File" name="templateName" autocomplete="off"
                                            required />
                                        <div class="invalid-feedback">Wajib isi Nama File.</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label" for="templateFile">Upload File (.xlsx)*</label>
                                        <input type="file" id="templateFile" class="form-control" name="templateFile" accept=".xlsx" />
                                        <div class="invalid-feedback">Wajib upload file .xlsx.</div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // Form validation for bootstrap
            (function() {
                'use strict'
                window.addEventListener('load', function() {
                    var forms = document.getElementsByClassName('needs-validation')
                    Array.prototype.filter.call(forms, function(form) {
                        form.addEventListener('submit', function(event) {
                            if (form.checkValidity() === false) {
                                event.preventDefault()
                                event.stopPropagation()
                            }
                            form.classList.add('was-validated')
                        }, false)
                    })
                }, false)
            })()
        });

        $("#btncancel").on('click', function() {
            window.location.href = "{{ route('simulationTemplates.index') }}";
        });
    </script>
@endsection
