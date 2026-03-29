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
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center" style="margin: 5%;height: 100%;">
                <!-- Ajax Sourced Server-side -->
                <div class="card">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Input laytime dan Demurrage</h5>
                        </div>
                        <hr />
                        <form action="{{ route('laytimeDemurrage.store') }}" method="post" id="storeRequestInformation"
                            enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="cargoNumber">Informasi Kargo*</label>
                                    <input type="text" id="cargoNumber" class="form-control" name="cargoNumber"
                                        placeholder="Input Nomor Kargo" required
                                        value="{{ old('cargo_number') ?? ($laytimeDemurrage->shipNomination->LNGSupplyProjection->cargo_number ?? '') }}" />
                                    <input type="hidden" class="form-control" name="laytimeDemurrageId"
                                        value="{{ $laytimeDemurrage->id }}" required />
                                    <div class="invalid-feedback">Masukkan Nomor Kargo.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="cargoOwner">Pemilik Kargo*</label>
                                    <input type="text" id="cargoOwner" class="form-control" name="cargoOwner"
                                        placeholder="Input Pemilik Kargo" required
                                        value="{{ old('cargo_owner') ?? ($laytimeDemurrage->shipNomination->LNGSupplyProjection->cargo_owner ?? '') }}" />
                                    <div class="invalid-feedback">Masukkan Pemilik Kargo.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="lngCarrier">Sumber LNG*</label>
                                    <input type="text" id="lngCarrier" class="form-control" name="lngCarrier"
                                        placeholder="Input Sumber LNG" required
                                        value="{{ old('lng_carrier') ?? ($laytimeDemurrage->shipNomination->LNGSupplyProjection->lng_source ?? '') }}" />
                                    <div class="invalid-feedback">Masukkan Sumber LNG.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="shipName">Kapal*</label>
                                    <input type="text" id="shipName" class="form-control" name="shipName"
                                        placeholder="Masukkan Kapal" required autocomplete="off"
                                        value="{{ old('shipName') ?? ($laytimeDemurrage->ship_name ?? ($laytimeDemurrage->shipNomination->ship->name ?? '')) }}" />
                                    <div class="invalid-feedback">Masukkan Kapal.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="scheduledSts">Tanggal Kegiatan STS*</label>
                                    <input type="text" class="form-control float-right" id="scheduledSts"
                                        name="scheduledSts"
                                        value="{{ old('scheduledSts') ?? date('m/d/Y', strtotime($laytimeDemurrage->sts_start_time ?? 'now')) }} - {{ date('m/d/Y', strtotime($laytimeDemurrage->sts_end_time ?? 'now')) }}"
                                        required />
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="tankCondition">Kondisi Tank*</label>
                                    <input type="text" id="tankCondition" class="form-control" name="tankCondition"
                                        placeholder="Input Tank Condition" required autocomplete="off"
                                        value="{{ old('tankCondition') ?? ($laytimeDemurrage->tank_condition ?? '') }}" />
                                    <div class="invalid-feedback">Masukkan Kondisi Tank.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="grossVolume">Volume Gross (m3)*</label>
                                    <input type="number" step="any" id="grossVolume" class="form-control"
                                        name="grossVolume" placeholder="Input Gross Volume" required autocomplete="off"
                                        value="{{ old('grossVolume') ?? ($laytimeDemurrage->gross_volume ?? ($laytimeDemurrage->shipNomination->LNGSupplyProjection->lng_nominated ?? '')) }}" />
                                    <div class="invalid-feedback">Masukkan Volume Gross.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="netEnergy">Net Energy(MMBTU)*</label>
                                    <input type="number" step="any" id="netEnergy" class="form-control"
                                        name="netEnergy" placeholder="Input Net Energy" required autocomplete="off"
                                        value="{{ old('netEnergy') ?? ($laytimeDemurrage->net_energy ?? '') }}" />
                                    <div class="invalid-feedback">Masukkan Net Energy.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="dokumen">Upload Dokumen</label>
                                    <input type="file" id="dokumen" class="form-control" name="dokumen[]"
                                        multiple />
                                </div>
                                <div class="col-sm-6">
                                    @if (!is_null($laytimeDemurrage->files))
                                        <ul class="list-group">
                                            @foreach ($laytimeDemurrage->files as $item)
                                                <li class="list-group-item list-group-files d-flex align-items-center justify-content-between"
                                                    data-id={{ $item->id }}>
                                                    {{ $item->filename }}
                                                    <div class="align-items-center justify-content-center">
                                                        <a href="{{ asset('storage/laytime-demurage/' . $item->filename) }}"
                                                            target="_blank">
                                                            <i class="ti ti-download"></i>
                                                        </a>
                                                        <i class="fa fa-times delete-file ml-2 text-danger" role="button"
                                                            data-id="{{ $item->id }}"></i>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div class="col-12 d-flex justify-content-between">
                                    <a class="btn btn-default btn-next" href="{{ url('laytime-demurrage') }}">
                                        <i class="ti ti-arrow-left"></i>
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Kembali</span>
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Lanjut</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /Default Icons Wizard -->
                </div>
            </div>
        </div>
    </div>
@endsection


@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        $('#flatpickr-date').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date").prop('readonly', false)
        $('#flatpickr-date2').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date2").prop('readonly', false)
        $(document).ready(function() {
            $('#scheduledSts').daterangepicker();
        });

        $(".delete-file").on('click', function() {
            const id = $(this).data('id');
            return Swal.fire({
                icon: 'warning',
                title: 'Apakah anda yakin akan menghapus file ?',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                denyButtonText: 'Batal'
            }).then((result) => {
                if (result) {
                    $.ajax({
                        url: `{{ route('laytimeDemurrage.deleteFile') }}`,
                        type: 'post',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        success: function() {
                            Swal.fire(
                                'File berhasil dihapus!',
                                '',
                                'success'
                            );
                            $(`.list-group-files[data-id="${id}"]`).remove();
                        },
                        error: function() {
                            Swal.fire(
                                'File gagal dihapus!',
                                '',
                                'error'
                            )
                        }
                    })
                }
            })
        })
    </script>
@endsection
