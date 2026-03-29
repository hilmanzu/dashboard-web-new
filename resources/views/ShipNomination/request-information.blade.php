@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
    <div class="layout-page">
        <div class="content-wrapper">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Add Ship Nomination</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>


            <div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
                <div class="card">
                    <div class="col-12 p-4">
                        <div id="account-details" class="content">
                            <div class="content-header mb-3">
                                <h5 class="mb-0">Request Information</h5>
                            </div>
                            <hr />
                            <form action="{{ route('shipNomination.storeRequestInformation') }}" method="post"
                                id="storeRequestInformation" enctype="multipart/form-data" class="needs-validation"
                                novalidate>
                                @csrf
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <label class="d-block form-label">Request Type*</label>
                                        <div class="form-check mb-2 custom">
                                            <input type="hidden" class="form-control" name="shipNominationId"
                                                value="{{ session()->get('shipNominationId') }}" />

                                            <input type="radio" id="formValidationGender" name="requestType"
                                                class="form-check-input" value="new_vessel_compatibility_study" required />
                                            <label class="form-check-label" for="basic-default-radio-male">New
                                                Vessel-Compatibility</label>
                                        </div>
                                        <div class="form-check custom">
                                            <input type="radio" id="formValidationGender" name="requestType"
                                                class="form-check-input" value="registered_approved_vessel_safety_screening"
                                                required />
                                            <label class="form-check-label"
                                                for="basic-default-radio-female">Registered/Approved Vessel-Safety
                                                Screening</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="clientName">Company Name*</label>
                                        <input type="text" id="clientName" class="form-control" name="clientName"
                                            placeholder="Input Company Name" disabled value="{{Auth::user()->company->name}}" />
                                        <div class="invalid-feedback">Please enter your company name.</div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="clientContact">Company Contact*</label>
                                        <input type="text" id="clientContact" class="form-control" name="clientContact"
                                            placeholder="Input Company Contact" value="{{Auth::user()->company->phone}}" required />
                                        <div class="invalid-feedback">Please enter your company contact.</div>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
