@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
      <h5>Edit Ship Nomination</h5>
    </div>
    <div class="d-flex row mt-2 justify-content-around mx-2">
      <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
      <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
    </div>
    <div class="container-xxl flex-grow-1 container-p-y">
      <!-- Ajax Sourced Server-side -->
      <div class="card">
        <div class="col-12 mb-4">
          <div class="content-header mb-3">
            <h5 class="my-3 mx-4">Supply Projection</h5>
          </div>
          <hr />
          <div class="row mx-3">
            <div class="col-md-6 mb-2">
              <label>Cargo Number</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->cargo_number}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>Remaining Time</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">-</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>ETD</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->est_departure}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>ETA</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->est_arrival}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>Cargo Owner</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->cargo_owner}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>LNG Source</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->lng_source}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>LNG Carrier</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->lng_carrier}}</label>
            </div>
            <div class="col-md-6 mb-2">
              <label>Terminal</label>
            </div>
            <div class="col-md-6 mb-2">
              <label class="ml-3">{{$shipNomination->LNGSupplyProjection->terminal}}</label>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer my-3">
        <div class="row">
          <div class="col-md-12 text-end">
            <button type="button" class="btn btn-primary" id="next">Next</button>
          </div>
        </div>
      </div>
      <form action="{{ route('shipNomination.updateLNGSupplyProjection', $shipNomination->id)}}" method="post" id="storeSupplyProjection" enctype="multipart/form-data">
      {{ method_field('PUT') }}
        @csrf
        <input type="hidden" id="LNGId" class="form-control" name="LNGId" />
      </form>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
  $(document).ready(function() {
    $(function() {
      $('#next').click(function() {
        let LNGIdRadio = document.getElementsByName('lngIdRadio');
        let LNGIdSelected = ''

        for (let i = 0; i < LNGIdRadio.length; i++) {
          if (LNGIdRadio[i].checked) {
            LNGIdSelected = LNGIdRadio[i].value
            break;
          }
        }

        const form = document.getElementById('storeSupplyProjection')
        let lngId = document.getElementById('LNGId')
        lngId.value = LNGIdSelected

        form.submit()
      });
    });
  });
</script>
@endsection