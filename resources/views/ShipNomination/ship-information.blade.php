@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
    <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Add Ship Nomination</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
                <!-- Ajax Sourced Server-side -->
                <div class="card">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Ship Information</h5>
                        </div>
                        <hr />
                        <form action="{{ route('shipNomination.storeShipInformation') }}" method="post"
                            id="storeRequestInformation" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label">Ship Name*</label>
                                    <input type="text" list="suggestions1" id="shipName" class="form-control" name="shipName"
                                    placeholder="Input Ship Name" required autocomplete="off" value="{{ old('shipName') ?? $shipNomination->LNGSupplyProjection->lng_carrier ?? '' }}" />
                                    <input type="hidden" class="form-control" name="shipNominationId"
                                        value="{{ $shipNomination->id }}" required />
                                    <div class="invalid-feedback">Please enter your ship name.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="imoNumber">No. IMO*</label>
                                    <input type="text" list="suggestions2" id="imoNumber" class="form-control" name="imoNumber"
                                        placeholder="Input No. IMO" required autocomplete="off" />
                                    <div class="invalid-feedback">Please enter no imo.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="scheduledLoading">Scheduled Lifting (Loading)*</label>
                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date" name="scheduledLoading" required autocomplete="off" value="{{ old('est_departure') ?? $shipNomination->LNGSupplyProjection->est_departure ?? '' }}" />
                                    <div class="invalid-feedback">Please enter scheduled lifting.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="scheduledUnloading">Scheduled Unloading*</label>
                                    <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="flatpickr-date2"
                                        name="scheduledUnloading" required autocomplete="off" value="{{ old('est_arrival') ?? $shipNomination->LNGSupplyProjection->est_arrival ?? '' }}"/>
                                    <div class="invalid-feedback">Please enter scheduled unloading.</div>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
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

    <datalist id="suggestions1">
      @foreach ($shipdata1 as $opt)
      <option value="{{$opt->name}}">
      @endforeach
    </datalist>

    <datalist id="suggestions2">
      @foreach ($shipdata2 as $opt)
      <option value="{{$opt->imo_number}}">
      @endforeach
    </datalist>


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
    </script>
@endsection
