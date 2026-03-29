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
                    <h5>Detail Dokumen</h5>
                    <button id="btnclose" type="button" class="btn-close"></button>
                </div>
                @if (count($workReferenceDocument->revisions) > 1)
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs mx-1 justify-content-center" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#day1" role="tab"
                                    aria-selected="true" type="button">
                                    Dokumen Acuan Kerja
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#day2" role="tab"
                                    aria-selected="false" type="button">
                                    Revisi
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
                                                Dokumen Acuan Kerja
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="container-fluid">
                                                <div class="row mx-auto">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="wrdNameTitle">Nama
                                                                    Dokumen</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="wrdName">{{ $workReferenceDocument->wrd_name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="documentNumber">Nomor
                                                                    Dokumen</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="documentNumber">{{ $workReferenceDocument->document_number }}</label>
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
                                                                    for="contractDivision">{{ $workReferenceDocument->division->name }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="documentType">Tipe
                                                                    Dokumen</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="documentType">{{ $workReferenceDocument->document_type }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="description">Deskripsi</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="description">{{ $workReferenceDocument->description }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="startDate">Tanggal
                                                                    Berlaku</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="startDate">{{ $workReferenceDocument->getCurrentDocument()->revision_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="endDate">Tanggal
                                                                    Berakhir</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="endDate">{{ $workReferenceDocument->end_date }}</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label"
                                                                    for="documentStatus">Status</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="form-label" for="documentStatus">
                                                                    <span
                                                                        class="badge bg-label-{{ $workReferenceDocument->getStatusColor() }}">
                                                                        {{ $workReferenceDocument->getStatusText() }}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="form-label" for="document">Dokumen</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <ul class="list-group">
                                                                <a class="list-group-item d-flex align-items-center justify-content-between"
                                                                    href="{{ $latestDocument->url }}" target="_blank">
                                                                    {{ $latestDocument->file_name }}
                                                                    <i class="ti ti-download"></i>
                                                                </a>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="day2" role="tabpanel">
                                    @foreach ($workReferenceDocument->revisions as $idx => $revision)
                                        <div class="card mb-3">
                                            <div class="card-header d-flex align-items-center justify-content-between">
                                                <h4 class="card-title">{{ $idx === 0 ? 'Original' : 'Revisi ' . $idx }}
                                                </h4>
                                                <button type='button' class='btn' data-bs-toggle='dropdown'
                                                    aria-expanded='false'>
                                                    <i class='ti ti-dots-vertical'></i>
                                                </button>
                                                <ul class='dropdown-menu'>
                                                    <li>
                                                        <form
                                                            action='{{ route('workReference.revise.delete', $revision->id) }}'
                                                            method='POST'>
                                                            @csrf
                                                            <button type='submit' class='dropdown-item delete/'
                                                                id="{{ $revision->id }}">Hapus</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="card-body">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-12 col-md-4">
                                                            <label
                                                                class="form-label">{{ $idx === 0 ? 'Tanggal Dibuat' : 'Tanggal Revisi' }}</label>
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <label
                                                                class="form-label">{{ Date('d F Y', strtotime($revision->revision_date)) }}</label>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    @if ($idx !== 0)
                                                        <div class="row">
                                                            <div class="col-12 col-md-4">
                                                                <label class="form-label">Deskripsi</label>
                                                            </div>
                                                            <div class="col-12 col-md-8">
                                                                <label
                                                                    class="form-label">{{ $revision->description }}</label>
                                                            </div>
                                                        </div>
                                                        <hr />
                                                    @endif
                                                    <div class="row">
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label">Dokumen</label>
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <ul class="list-group">
                                                                <a class="list-group-item d-flex align-items-center justify-content-between"
                                                                    href="{{ $revision->url }}" target="_blank">
                                                                    {{ $revision->file_name }}
                                                                    <i class="ti ti-download"></i>
                                                                </a>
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
                        <a href="{{ route('workReference.revise', $workReferenceDocument->id) }}"
                            class="btn btn-info mx-2">
                            Revisi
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
                                        href="{{ route('workReference.edit', $workReferenceDocument->id) }}">Edit</a></li>
                                <li>
                                    <form
                                        action="{{ route('workReference.delete', ['id' => $workReferenceDocument->id]) }}"
                                        method='POST'>
                                        @csrf
                                        <button type='submit' class='dropdown-item delete/'
                                            id="{{ $workReferenceDocument->id }}">Hapus</button>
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
            window.location = "{{ route('workReference.index') }}";
        });
    </script>
@endsection
