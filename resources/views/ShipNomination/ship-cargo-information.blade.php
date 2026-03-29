@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Ajax Sourced Server-side -->
        <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
            <h5>Add Ship Nomination</h5>
        </div>
        <?php if (isset($shipNomination) && $shipNomination->lng_supply_projection_id != null) : ?>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
        <?php else : ?>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-center align-item-center" style="margin-bottom: 15%; margin-left:  15%;margin-right:  15%; margin-top: 5% ;height: 100%;">
            <div class="card">
                <div class="col-12 p-4">
                    <!-- Account Details -->
                    <div id="account-details" class="content">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Cargo Information</h5>
                        </div>
                        <hr />
                        <form action="{{ route('shipNomination.storeCargoInformation') }}" method="post" id="storeCargoInformation" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="cargoQuantity">Quantity (m3)*</label>
                                    <input type="number" step="any" id="cargoQuantity" class="form-control" name="cargoQuantity" placeholder="Input quantity" value="{{ old('lng_nominated') ?? $shipNomination->LNGSupplyProjection->lng_nominated ?? '' }}" required autocomplete="off" />
                                    <input type="hidden" class="form-control" name="shipNominationId" value="{{ $shipNomination->id }}" />
                                    <div class="invalid-feedback">Please Fill Quantity (m3).</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="cargoDensity">Density (kg/m3)*</label>
                                    <input type="number" step="any" id="cargoDensity" class="form-control" name="cargoDensity" placeholder="Input Density" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Density (kg/m3).</div>
                                </div>
                                <div class="col-12 d-flex justify-content-between">
                                    @php
                                        $shipNominationId = substr(url()->current(), strrpos(url()->current(), '/') + 1);
                                    @endphp
                                    <a href="{{ route('shipNomination.editShipME', $shipNominationId) }}" class="btn btn-secondary btn-prev">
                                        <i class="ti ti-arrow-left me-sm-1"></i>
                                        <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Default Icons Wizard -->
    </div>
</div>
@endsection