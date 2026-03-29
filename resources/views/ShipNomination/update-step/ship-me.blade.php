@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <!-- Ajax Sourced Server-side -->
    <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
      <h5>Edit Ship Nomination</h5>
    </div>
    <?php if (isset($shipNomination) && $shipNomination->lng_supply_projection_id != null) : ?>
      <div class="d-flex row mt-2 justify-content-around mx-2">
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      </div>
    <?php else : ?>
      <div class="d-flex row mt-2 justify-content-around mx-2">
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
      </div>
    <?php endif; ?>
    <div class="d-flex justify-content-center align-item-center" style="margin-bottom: 15%; margin-left:  15%;margin-right:  15%; margin-top: 5% ;height: 100%;">
      <div class="card">
        <div class="col-12 p-4">
          <!-- Account Details -->
          <div id="account-details" class="content">
            <div class="content-header mb-3">
              <h5 class="mb-0">Ship Technical Management Information</h5>
            </div>
            <hr />
            <form action="{{ route('shipNomination.updateShipME', $shipNomination->id)}}" method="post" id="storeShipMEInformation" enctype="multipart/form-data">
              {{ method_field('PUT') }}
              @csrf
              <div class="row g-3">
                <div class="col-sm-12">
                  <label class="d-block form-label">Ship Technical Management*</label>
                  <input type="text" id="shipMEName" class="form-control" name="shipMEName" placeholder="Input ship technical management" value="{{ old('name') ?? $shipNomination->shipManagementEngineer->name ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Ship Technical Management.</div>
                  <input type="hidden" id="shipMEId" class="form-control" name="shipMEId" placeholder="Input Ship Operator ID" value="{{ old('id') ?? $shipNomination->shipManagementEngineer->id ?? '' }}" />
                  <input type="hidden" class="form-control" name="shipNominationId" value="{{$shipNomination->id}}" />
                </div>
                <div class="col-sm-12">
                  <label class="form-label" for="shipMEContactName">Name*</label>
                  <input type="text" id="shipMEContactName" class="form-control" name="shipMEContactName" placeholder="Input Name" value="{{ old('contact_name') ?? $shipNomination->shipManagementEngineer->contact_name ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Name.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipMETelephone">Phone Number*</label>
                  <input type="text" id="shipMETelephone" class="form-control" name="shipMETelephone" placeholder="Input phone number" value="{{ old('telephone') ?? $shipNomination->shipManagementEngineer->telephone ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Phone Number.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipMEHandphone">Handphone Number*</label>
                  <input type="text" id="shipMEHandphone" class="form-control" name="shipMEHandphone" placeholder="Input handphone number" value="{{ old('handphone') ?? $shipNomination->shipManagementEngineer->handphone ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Handphone Number.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipMEFax">Fax</label>
                  <input type="text" id="shipMEFax" class="form-control" name="shipMEFax" placeholder="Input fax" value="{{ old('fax') ?? $shipNomination->shipManagementEngineer->fax ?? '' }}"/>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipMEEmail">Email*</label>
                  <input type="email" id="shipMEEmail" class="form-control" name="shipMEEmail" placeholder="Input handphone number" value="{{ old('email') ?? $shipNomination->shipManagementEngineer->email ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Email.</div>
                </div>
                <div class="col-12 d-flex justify-content-between">
                  <a href="{{ route('shipNomination.editShipOperator', $shipNomination->id) }}" class="btn btn-secondary btn-prev">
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
