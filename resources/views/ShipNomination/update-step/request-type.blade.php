@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
      <h5>Edit Ship Nomination</h5>
    </div>

    <?php if (isset($shipNomination) && $shipNomination->lng_supply_projection_id != null) : ?>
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
    <?php else : ?>
      <div class="d-flex row mt-2 justify-content-around mx-2">
        <div style="height: 12px;width: 14%;background-color: #00CFE8;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
        <div style="height: 12px;width: 14%;background-color: #A8AAAE;border-radius: 12px"></div>
      </div>
    <?php endif; ?>

    <div class="d-flex justify-content-center align-item-center" style="margin: 15%;height: 100%;">
      <div class="card">
        <div class="col-12 p-4">
          <!-- Account Details -->
          <div id="account-details" class="content">
            <div class="content-header mb-3">
              <h5 class="mb-0">Request Type</h5>
            </div>
            <hr />
            <form action="{{ route('shipNomination.updateRequestType', $shipNomination->id)}}" method="post" id="updateRequestType" enctype="multipart/form-data" class="needs-validation" novalidate>
              {{ method_field('PUT') }}
              @csrf
              <div class="row g-3">
                <div class="col-sm-12">
                  <label class="d-block form-label">Request Type*</label>
                  <div class="form-check mb-2 custom">
                    <input type="radio" id="basic-default-radio-male" name="requestType" class="form-check-input" value="new_vessel_compatibility_study" {{($shipNomination->request_type == "new_vessel_compatibility_study") ? "checked" : ""}} required/>
                    <label class="form-check-label" for="basic-default-radio-male">New Vessel-Compatibility</label>
                  </div>
                  <div class="form-check custom">
                    <input type="radio" id="basic-default-radio-female" name="requestType" class="form-check-input" value="registered_approved_vessel_safety_screening" {{($shipNomination->request_type == "registered_approved_vessel_safety_screening") ? "checked" : ""}} required/>
                    <label class="form-check-label" for="basic-default-radio-female">Registered/Approved Vessel-Safety Screening</label>
                  </div>
                </div>
                <div class="col-sm-12">
                  <label class="form-label" for="clientName">Company Name*</label>
                  <input type="text" id="clientName" class="form-control" name="clientName" placeholder="Input Company Name" value="{{ Auth::user()->company->name }}" disabled/>
                  <div class="invalid-feedback">Please enter your company name.</div>
                </div>
                <div class="col-sm-12">
                  <label class="form-label" for="clientContact">Company Contact*</label>
                  <input type="text" id="clientContact" class="form-control" name="clientContact" placeholder="Input Company Contact" value="{{ Auth::user()->company->phone }}" required/>
                  <div class="invalid-feedback">Please enter your company contact.</div>
                </div>
                @if ($shipNomination->lng_supply_projection_id)
                  <div class="col-12 d-flex justify-content-between">
                    <a href="{{ route('shipNomination.edit', $shipNomination->id) }}" class="btn btn-secondary btn-prev">
                      <i class="ti ti-arrow-left me-sm-1"></i>
                      <span class="align-middle d-sm-inline-block d-none">Previous</span>
                    </a>
                    <button class="btn btn-primary btn-next" type="submit">
                      <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
                      <i class="ti ti-arrow-right"></i>
                    </button>
                  </div>
                @else
                  <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary btn-next" type="submit">
                      <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
                      <i class="ti ti-arrow-right"></i>
                    </button>
                  </div>
                @endif
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection