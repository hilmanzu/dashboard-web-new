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
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      </div>
    <?php else : ?>
      <div class="d-flex row mt-2 justify-content-around mx-2">
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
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
              <h5 class="mb-0">Ship Owner Information</h5>
            </div>
            <hr />
            <form action="{{ route('shipNomination.updateShipOwner', $shipNomination->id)}}" method="post" id="storeShipOwnerInformation" enctype="multipart/form-data" class="needs-validation" novalidate>
              {{ method_field('PUT') }}
              @csrf
              <div class="row g-3">
                <div class="col-sm-12">
                  <label class="d-block form-label">Ship Owner*</label>
                  <input type="text" id="shipOwnerName" class="form-control" name="shipOwnerName" placeholder="Input Ship Owner" value="{{ old('name') ?? $shipNomination->ship->shipOwner->name ?? '' }}" required />
                  <input type="hidden" class="form-control" name="shipOwnerId" value="{{ old('id') ?? $shipNomination->ship->shipOwner->id ?? '' }}" />
                  <input type="hidden" class="form-control" name="shipNominationId" value="{{$shipNomination->id}}" />
                  <div class="invalid-feedback">Please Fill Ship Owner.</div>
                </div>
                <div class="col-sm-12">
                  <label class="form-label" for="shipOwnerContactName">Name*</label>
                  <input type="text" id="shipOwnerContactName" class="form-control" name="shipOwnerContactName" placeholder="Input Name" value="{{ old('contact_name') ?? $shipNomination->ship->shipOwner->contact_name ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Name.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipOwnerTelephone">Phone Number*</label>
                  <input type="text" id="shipOwnerTelephone" class="form-control" name="shipOwnerTelephone" placeholder="Input phone number" value="{{ old('telephone') ?? $shipNomination->ship->shipOwner->telephone ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Phone Number.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipOwnerHandphone">Handphone Number*</label>
                  <input type="text" id="shipOwnerHandphone" class="form-control" name="shipOwnerHandphone" placeholder="Input handphone number" value="{{ old('handphone') ?? $shipNomination->ship->shipOwner->handphone ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Handphone Number.</div>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipOwnerFax">Fax</label>
                  <input type="text" id="shipOwnerFax" class="form-control" name="shipOwnerFax" placeholder="Input fax" value="{{ old('fax') ?? $shipNomination->ship->shipOwner->fax ?? '' }}"/>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="shipOwnerEmail">Email*</label>
                  <input type="email" id="shipOwnerEmail" class="form-control" name="shipOwnerEmail" placeholder="Input email" value="{{ old('email') ?? $shipNomination->ship->shipOwner->email ?? '' }}" required />
                  <div class="invalid-feedback">Please Fill Email.</div>
                </div>
                <div class="col-12 d-flex justify-content-between">
                  <a href="{{ route('shipNomination.editShip', $shipNomination->id) }}" class="btn btn-secondary btn-prev">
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
