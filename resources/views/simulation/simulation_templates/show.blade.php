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
        @include('include.flash-message')
        <div class="content-wrapper">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1"
                    style="background-color: white">
                    <h5>Detail Formula Laytime</h5>
                    <button id="btnclose" type="button" class="btn-close"></button>
                </div>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="row justify-content-md-center">
                        <div class="col-sm-8">
                            <div class="tab-content">
                                <div class="tab-pane fade active show" id="day1" role="tabpanel">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Formula Laytime
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="container-fluid">
                                                <div class="row mx-auto">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="formulaNameTitle">Nama
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="formulaName">{{ $laytimeFormula->formula_name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="formulaVariableA">Variabel
                                                                    A</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label text-wrap"
                                                                    for="formulaVariableA">{{ $laytimeFormula->variable_a }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    @if ($laytimeFormula->variable_b)
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="form-label"
                                                                        for="formulaVariableB">Variabel B</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <label class="form-label text-wrap"
                                                                        for="formulaVariableB">{{ $laytimeFormula->variable_b }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr />
                                                    @endif
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="fungsi">Fungsi</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label text-wrap"
                                                                    for="fungsi">{{ $laytimeFormula->formula }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    @if ($laytimeFormula->laytimeDemurrage)
                                                        <table class="table">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Company</th>
                                                                    <th>Ship Name</th>
                                                                    <th>View Laytime and Demurrage</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($laytimeFormula->laytimeDemurrage as $laytimeDemurrage)
                                                                    <tr>
                                                                        <td> {{ $laytimeDemurrage->shipNomination->client->name }}
                                                                        </td>
                                                                        <td>{{ $laytimeDemurrage->shipNomination->ship->name }}
                                                                        </td>
                                                                        <td>
                                                                            <a href="{{ route('laytimeDemurrage.show', $laytimeDemurrage->id) }}"
                                                                                class="btn btn-info">View</a>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="text-center text-white" style="background-color: white">
                    <div class="d-flex justify-content-end text-center p-3">
                        <div class='btn-group'>
                            <button type='button' class='btn'
                                style="background-color: initial !important; color: initial !important;"
                                data-bs-toggle='dropdown' aria-expanded='false'>
                                <i class='ti ti-dots-vertical'></i>
                            </button>
                            <ul class='dropdown-menu'>
                                <li><a class='dropdown-item edit'
                                        href="{{ route('laytimeFormula.edit', $laytimeFormula->id) }}">Edit</a></li>
                                <li>
                                    <form action="{{ route('laytimeFormula.delete', ['id' => $laytimeFormula->id]) }}"
                                        method='POST'>
                                        @csrf
                                        <button type='submit' class='dropdown-item delete'
                                            id="{{ $laytimeFormula->id }}">Hapus</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        $("#btnclose").click(function() {
            window.location = "{{ route('laytimeFormula.index') }}";
        });
    </script>
@endsection
