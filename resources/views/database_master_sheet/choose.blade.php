@extends('include/admin-header', ['activePage' => $activePage])
@section('container')
    <div class="layout-page">
        <style>
            .required {
                color: #db4437;
            }

            .step {
                height: 12px;
                width: 50%;
                background-color: #a8aaae;
                border-radius: 12px;
            }

            .step-active {
                background-color: #00cfe8 !important;
            }

            .hidden {
                display: none !important;
            }

            .swal2-backdrop-show {
                z-index: 9999 !important;
            }
        </style>
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div
                class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3"
                style="background-color: white; border-bottom-width: 1"
            >
                <h5>Choose Master Sheet</h5>
                <a id="btncancel" href="{{ route('databaseMasterSheet.index') }}" class="btn-close"></a>
            </div>

            <div class="d-flex justify-content-center align-item-center mt-4" style="margin-bottom: 200px">
                <!-- Ajax Sourced Server-side -->
                <div class="card" style="width: 90%">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    @if (! request()->query->has('driveId'))
                                        <li class="breadcrumb-item" aria-current="page">Drive</li>
                                    @else
                                        @php
                                            $breadcrumbLink = route('databaseMasterSheet.choose', array_merge(request()->query->has('import') && request()->query->get('import') == 'true' ? ['import' => 'true'] : [], ['driveId' => request()->query->get('driveId'), 'fullPath' => '']));
                                        @endphp

                                        @foreach ($breadcrumbs as $key => $breadcrumb)
                                            @php
                                                $breadcrumbLink .= '/' . $breadcrumb;
                                            @endphp

                                            <li
                                                class="breadcrumb-item {{ $key === array_key_last($breadcrumbs) ? 'active' : '' }}"
                                                aria-current="page"
                                            >
                                                <a href="{{ $breadcrumbLink }}">{{ $breadcrumb }}</a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ol>
                            </nav>
                        </div>
                        <hr />
                        <!-- Form -->
                        <section class="tab-content p-0">
                            <div class="tab-pane fade active show" id="import-form" role="tabpanel">
                                <div class="list-group">
                                    @if (request()->query->has('driveId'))
                                        <a href="{{ $pathBefore }}" class="list-group-item list-group-item-action">
                                            <i class="fa-solid fa-arrow-turn-up"></i>
                                            Back
                                        </a>
                                    @endif

                                    @if (! empty($data['drives']))
                                        @foreach ($data['drives'] as $driveId => $driveName)
                                            <a
                                                href="{{ route('databaseMasterSheet.choose') }}/?{{ $query }}&driveId={{ $driveId }}"
                                                class="list-group-item list-group-item-action"
                                            >
                                                <i class="fa-solid fa-hard-drive"></i>
                                                {{ $driveName }}
                                            </a>
                                        @endforeach
                                    @endif

                                    @if (! empty($data['folders']))
                                        @foreach ($data['folders'] as $folderId => $folderName)
                                            <a
                                                href="{{ route('databaseMasterSheet.choose') }}/?{{ $query }}&usePath={{ $folderName }}"
                                                class="list-group-item list-group-item-action"
                                            >
                                                <i class="fa-solid fa-folder-closed"></i>
                                                {{ $folderName }}
                                            </a>
                                        @endforeach
                                    @endif

                                    @if (! empty($data['files']))
                                        @foreach ($data['files'] as $fileId => $fileName)
                                            <a
                                                href="{{ route('databaseMasterSheet.choose') }}/?driveId={{ $driveId }}&fileId={{ $fileId }}{{ request()->query->has('import') && request()->query->get('import') == 'true' ? '&import=true' : '' }}"
                                                class="list-group-item list-group-item-action"
                                            >
                                                <i class="fa-solid fa-file-excel"></i>
                                                {{ $fileName }}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </section>
                        <!-- Form -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
