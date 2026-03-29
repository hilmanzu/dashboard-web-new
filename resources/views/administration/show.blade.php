@extends('include/admin-header', ['activePage' => 'administration'])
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
                    <h5>Detail Kontrak</h5>
                    <button id="btnclose" type="button" class="btn-close"></button>
                </div>
                @if (count($administration->addendums) > 0)
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs mx-1 justify-content-center" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#day1" role="tab"
                                    aria-selected="true" type="button">
                                    Administrasi Kontrak
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#day2" role="tab"
                                    aria-selected="false" type="button">
                                    Adendum
                                </button>
                            </li>
                        </ul>
                    </div>
                @endif
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Ajax Sourced Server-side -->
                    <div class="row justify-content-md-center">
                        <div class="col-sm-8">
                            <div class="tab-content">
                                <div class="tab-pane fade active show" id="day1" role="tabpanel">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Administrasi Kontrak
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="container-fluid">
                                                <div class="row mx-auto">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="contractNameTitle">Nama
                                                                    Kontrak</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->contract_name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractDivisionTitle">Divisi</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractDivision">{{ $administration->division->name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="contractName">Nama
                                                                    Mitra</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->mitra_name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">Kategori</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->category_name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">Deskripsi</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->description }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="contractName">Tanggal
                                                                    Mulai</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->start_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="contractName">Tanggal
                                                                    Selesai</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">{{ $administration->end_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">Status</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label" for="contractName">
                                                                    {!! $badge !!}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="contractName">Dokumen</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <ul class="list-group">
                                                                @foreach ($administration->documents as $item)
                                                                    <a class="list-group-item d-flex align-items-center justify-content-between"
                                                                        href="{{ asset('storage/' . $item->url) }}"
                                                                        target="_blank">
                                                                        {{ substr($item->url, 43) }}
                                                                        <i class="ti ti-download"></i>
                                                                    </a>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="day2" role="tabpanel">
                                    @foreach ($administration->addendums as $idx => $addendum)
                                        <div class="card mb-3">
                                            <div class="card-header d-flex align-items-center justify-content-between">
                                                <h4 class="card-title">Addendum {{ $idx + 1 }}</h4>
                                                <button type='button' class='btn' data-bs-toggle='dropdown'
                                                    aria-expanded='false'>
                                                    <i class='ti ti-dots-vertical'></i>
                                                </button>
                                                <ul class='dropdown-menu'>
                                                    <li><a class='dropdown-item edit' id='edit-adm'
                                                            href="{{ route('administration.editAddendum', $addendum->id) }}">Edit</a>
                                                    </li>
                                                    <li>
                                                        <form action='/administration/deleteAddendum/{{ $addendum->id }}'
                                                            method='POST'>
                                                            @csrf
                                                            <button type='submit' class='dropdown-item delete/'
                                                                id="{{ $addendum->id }}">Hapus</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="card-body">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label">Tanggal Adendum</label>
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <label
                                                                class="form-label">{{ Date('d F Y', strtotime($addendum->addendum_date)) }}</label>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label">Deskripsi</label>
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <label class="form-label">{{ $addendum->description }}</label>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label">Dokumen</label>
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <ul class="list-group">
                                                                @foreach ($addendum->documents as $item)
                                                                    <a class="list-group-item d-flex align-items-center justify-content-between"
                                                                        href="{{ asset('storage/' . $item->url) }}"
                                                                        target="_blank">
                                                                        {{ substr($item->url, 43) }}
                                                                        <i class="ti ti-download"></i>
                                                                    </a>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="text-center text-white" style="background-color: white">
                    <div class="d-flex justify-content-end text-center p-3">
                        <a href="{{ route('administration.createAddendum', $administration->id) }}"
                            class="btn btn-info mx-2">
                            Adendum
                            <i class="menu-icon tf-icons ti ti-file-description"></i>
                        </a>
                        <div class='btn-group'>
                            <button type='button' class='btn'
                                style="background-color: initial !important; color: initial !important;"
                                data-bs-toggle='dropdown' aria-expanded='false'>
                                <i class='ti ti-dots-vertical'></i>
                            </button>
                            <ul class='dropdown-menu'>
                                <li><a class='dropdown-item edit' id='edit-adm'
                                        href="{{ route('administration.edit', $administration->id) }}">Edit</a></li>
                                <li>
                                    <form action='/administration/delete/{{ $administration->id }}' method='POST'>
                                        @csrf
                                        <button type='submit' class='dropdown-item delete/'
                                            id="{{ $administration->id }}">Hapus</button>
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
            window.location = `/administration/`
        });
    </script>
@endsection
