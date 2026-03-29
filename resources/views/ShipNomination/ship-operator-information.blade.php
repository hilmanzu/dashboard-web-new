@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
    <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <!-- Ajax Sourced Server-side -->
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Add Ship Nomination</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center"
                style="margin-bottom: 15%; margin-left:  15%;margin-right:  15%; margin-top: 5% ;height: 100%;">
                <div class="card">
                    <div class="col-12 p-4">
                        <!-- Account Details -->
                        <div id="account-details" class="content">
                            <div class="content-header mb-3">
                                <h5 class="mb-0">Ship Operator Information</h5>
                            </div>
                            <hr />
                            <form action="{{ route('shipNomination.storeShipOperatorInformation') }}" method="post"
                                id="storeShipOperatorInformation" enctype="multipart/form-data" class="needs-validation"
                                novalidate>
                                @csrf
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <label class="d-block form-label">Ship Operator*</label>
                                        <input type="text" list="suggestion1" id="shipOperatorName" class="form-control"
                                            name="shipOperatorName" placeholder="Input Ship Operator" required autocomplete="off" />
                                        <input type="hidden" class="form-control" name="shipNominationId"
                                            value="{{ $shipNomination->id }}" autocomplete="off" />
                                        <div class="invalid-feedback">Please Fill Ship Operator.</div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="shipOperatorContactName">Name*</label>
                                        <input type="text" list="suggestion2" id="shipOperatorContactName" class="form-control"
                                            name="shipOperatorContactName" placeholder="Input Name" required autocomplete="off" />
                                        <div class="invalid-feedback">Please Fill Name.</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="shipOperatorTelephone">Phone Number*</label>
                                        <input type="number" list="suggestion3" id="shipOperatorTelephone" class="form-control"
                                            name="shipOperatorTelephone" placeholder="Input phone number" required autocomplete="off" />
                                        <div class="invalid-feedback">Please Fill Phone Number.</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="shipOperatorHandphone">Handphone Number*</label>
                                        <input type="number" list="suggestion4" id="shipOperatorHandphone" class="form-control"
                                            name="shipOperatorHandphone" placeholder="Input handphone number" required autocomplete="off" />
                                        <div class="invalid-feedback">Please Fill Handphone Number</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="shipOperatorFax">Fax</label>
                                        <input type="number" list="suggestion5" id="shipOperatorFax" class="form-control"
                                            name="shipOperatorFax" placeholder="Input fax" autocomplete="off" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="shipOperatorEmail">Email*</label>
                                        <input type="email" list="suggestion6" id="shipOperatorEmail" class="form-control"
                                            name="shipOperatorEmail" placeholder="Input handphone number" required autocomplete="off" />
                                        <div class="invalid-feedback">Please Fill Email.</div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-between">
                                        @php
                                            $shipNominationId = substr(url()->current(), strrpos(url()->current(), '/') + 1);
                                        @endphp
                                        <a href="{{ route('shipNomination.editShipOwner', $shipNominationId) }}" class="btn btn-secondary btn-prev">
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

    <datalist id="suggestion1">
      @foreach ($shipdata1 as $opt)
      <option value="{{$opt->name}}">
      @endforeach
    </datalist>

    <datalist id="suggestion2">
      @foreach ($shipdata2 as $opt)
      <option value="{{$opt->contact_name}}">
      @endforeach
    </datalist>
    <datalist id="suggestion3">
      @foreach ($shipdata3 as $opt)
      <option value="{{$opt->telephone}}">
      @endforeach
    </datalist>

    <datalist id="suggestion4">
      @foreach ($shipdata4 as $opt)
      <option value="{{$opt->handphone}}">
      @endforeach
    </datalist>
    <datalist id="suggestion5">
      @foreach ($shipdata5 as $opt)
      <option value="{{$opt->fax}}">
      @endforeach
    </datalist>

    <datalist id="suggestion6">
      @foreach ($shipdata6 as $opt)
      <option value="{{$opt->email}}">
      @endforeach
    </datalist>
@endsection
