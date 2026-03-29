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
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        </div>
        <div class="d-flex justify-content-center align-item-center" style="margin-bottom: 15%; margin-left:  15%;margin-right:  15%; margin-top: 5% ;height: 100%;">
            <div class="card">
                <div class="col-12 p-4">
                    <div id="account-details" class="content">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Ship Owner Information</h5>
                        </div>
                        <hr />
                        <form action="{{ route('shipNomination.storeShipOwnerInformation') }}" method="post" id="storeShipOwnerInformation" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label">Ship Owner*</label>
                                    <input type="text" list="suggestion1" id="shipOwnerName" class="form-control" name="shipOwnerName" placeholder="Input Ship Owner" required autocomplete="off" />
                                    <input type="hidden" class="form-control" name="shipId" value="{{$shipNomination->ship->id}}" />
                                    <input type="hidden" class="form-control" name="shipNominationId" value="{{$shipNomination->id}}" />
                                    <div class="invalid-feedback">Please Fill Ship Owner.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="shipOwnerContactName">Name*</label>
                                    <input type="text" list="suggestion2" id="shipOwnerContactName" class="form-control" name="shipOwnerContactName" placeholder="Input Name" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Name.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="shipOwnerTelephone">Phone Number*</label>
                                    <input type="number" list="suggestion3"id="shipOwnerTelephone" class="form-control" name="shipOwnerTelephone" placeholder="Input phone number" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Phone Number.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="shipOwnerHandphone">Handphone Number*</label>
                                    <input type="number" list="suggestion4" id="shipOwnerHandphone" class="form-control" name="shipOwnerHandphone" placeholder="Input handphone number" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Handphone Number.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="shipOwnerFax">Fax</label>
                                    <input type="number" list="suggestion5" id="shipOwnerFax" class="form-control" name="shipOwnerFax" placeholder="Input fax" autocomplete="off" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="shipOwnerEmail">Email*</label>
                                    <input type="email" list="suggestion6" id="shipOwnerEmail" class="form-control" name="shipOwnerEmail" placeholder="Input email" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Email.</div>
                                </div>
                                <div class="col-12 d-flex justify-content-between">
                                    @php
                                        $shipNominationId = substr(url()->current(), strrpos(url()->current(), '/') + 1);
                                    @endphp
                                    <a href="{{ route('shipNomination.editShip', $shipNominationId) }}" class="btn btn-secondary btn-prev">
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
