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

        /* .accordion-button[data-bs-toggle="collapse"]:after {
                                                content: "";
                                                border-bottom: 0;
                                                border-top: .3em solid;
                                                border-right: .3em solid transparent;
                                                border-left: .3em solid transparent;
                                            }

                                            .accordion-button[data-bs-toggle="collapse"].collapsed:after {
                                                content: "";
                                                border-top: 0;
                                                border-bottom: .3em solid;
                                            } */
    </style>
    <div class="layout-page">
        @include('include.flash-message')
        <div class="content-wrapper">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3" style="background-color: white">
                    <h5>Konfigurasi Mapping Database Master Sheet</h5>
                    <a id="btncancel" href="{{ route('databaseMasterSheet.index') }}" class="btn-close"></a>
                </div>

                <div class="d-flex justify-content-center align-items-center " style="background-color: white;">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        @foreach ($forms as $key => $form)
                            <li class="nav-item">
                                <button class="nav-link {{ $key === array_key_first($forms) ? 'active' : '' }}"
                                    data-bs-toggle="tab" data-bs-target="#form-{{ $form['value'] }}" role="tab"
                                    aria-selected="{{ $key === array_key_first($forms) ? 'true' : 'false' }}">
                                    {{ $form['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card mb-4">
                        <form action="{{ route('databaseMasterSheet.mappingPerform') }}" method="post" id="createForm"
                            enctype="multipart/form-data" class="card-body needs-validation" novalidate>
                            @csrf
                            <div class="accordion">
                                @foreach ($forms as $keyForm => $form)
                                    <section class="tab-content p-0">
                                        <div class="tab-pane fade {{ $keyForm === array_key_first($forms) ? 'active' : '' }} {{ $keyForm === array_key_first($forms) ? 'show' : '' }}"
                                            id="form-{{ $form['value'] }}" role="tabpanel">
                                            <h5 class="card-header" style="padding: 0.5rem 0">Mapping {{ $form['label'] }}
                                            </h5>
                                            @foreach ($form['categories'] as $keyCategory => $category)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header"
                                                        id="heading_{{ strtolower(str_replace(' ', '_', $category['label'])) }}">
                                                        <button
                                                            class="accordion-button {{ $keyCategory === array_key_first($form['categories']) ? '' : 'collapsed' }}"
                                                            type="button" style="padding: 1rem 0" data-bs-toggle="collapse"
                                                            data-bs-target="#{{ strtolower(str_replace(' ', '_', $category['label'])) }}"
                                                            aria-expanded="{{ $keyCategory === array_key_first($form['categories']) ? 'true' : 'false' }}"
                                                            aria-controls="{{ strtolower(str_replace(' ', '_', $category['label'])) }}">
                                                            {{ $category['label'] }}
                                                        </button>
                                                    </h2>
                                                    <div id="{{ strtolower(str_replace(' ', '_', $category['label'])) }}"
                                                        class="accordion-collapse {{ $keyCategory === array_key_first($form['categories']) ? '' : 'collapse' }} {{ $keyCategory === array_key_first($form['categories']) ? 'show' : 'hide' }}"
                                                        aria-labelledby="heading_{{ strtolower(str_replace(' ', '_', $category['label'])) }}">
                                                        @foreach ($category['fields'] as $field)
                                                            <div class="row g-3">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="form-label"
                                                                            for="setting-{{ $field['value'] }}">{{ $field['label'] }}*</label>
                                                                        <input type="text"
                                                                            id="setting-{{ $field['value'] }}"
                                                                            class="form-control"
                                                                            placeholder="Masukkan Kolom {{ $field['label'] }} Pada Excel"
                                                                            name="setting-{{ $field['value'] }}"
                                                                            autocomplete="off"
                                                                            value="{{ $values[$field['value']] ?? '' }}"
                                                                            required />
                                                                        <div class="invalid-feedback">Wajib isi
                                                                            {{ $field['label'] }}.
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <br />
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <hr style="margin: 0.1rem 0" />
                                            @endforeach
                                        </div>
                                    </section>
                                @endforeach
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
