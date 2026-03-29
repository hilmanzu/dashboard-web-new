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
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
        </div>
        <div class="d-flex justify-content-center align-item-center" style="margin-bottom: 15%; margin-left:  15%;margin-right:  15%; margin-top: 5% ;height: 100%;">
            <div class="card">
                <div class="col-12 p-4">
                    <!-- Account Details -->
                    <div id="account-details" class="content">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Ship Nomination Confirmation</h5>
                        </div>
                        <hr />
                        <form action="{{ route('shipNomination.storeConfirmation') }}" method="post" id="storeConfirmation" enctype="multipart/form-data" class="needs-validation" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12 mb-2">
                                    <label>Signature Name*</label>
                                    <input type="text" id="signatureName" class="form-control" name="signatureName" placeholder="Input signatory name" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Signature Name.</div>
                                </div>
                                <div class="col-sm-12 mb-2">
                                    <label>Signature Position*</label>
                                    <input type="text" id="signaturePosition" class="form-control" name="signaturePosition" placeholder="Input signatory position" required autocomplete="off" />
                                    <div class="invalid-feedback">Please Fill Signature Position.</div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="col-sm-12">
                                        <label class="d-block form-label">Signature Type*</label>
                                        <div class="form-check mb-2">
                                            <input type="radio" id="digital" name="signatureType" class="form-check-input" value="digital" required />
                                            <label class="form-check-label" for="digital">Digital</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" id="wet" name="signatureType" class="form-check-input" value="wet" required />
                                            <label class="form-check-label" for="wet">Wet</label>
                                        </div>
                                    </div>
                                    <input type="hidden" class="form-control" name="shipNominationId" value="{{ $shipNomination->id }}" required />
                                    <div class="invalid-feedback">Please Choose Signature Type.</div>
                                </div>
                                <div class="col-sm-6" id="digitalSignature" style="display:none">
                                    <label class="form-label">Signature*</label>
                                    <input class="form-control" type="file" name="signature" accept="image/*"/>
                                    <div class="invalid-feedback">Please Fill Signature Position.</div>
                                </div>
                                <div class="col-sm-6" id="wetSignature" style="display:none">
                                    <a class="btn btn-outline-info" type="button" id="save-before-downlod-document">
                                      <span class="align-middle d-sm-inline-block d-none me-sm-1">Download dan Upload Dokument</span>
                                      <i class="ti ti-download"></i>
                                    </a>
                                    <input style="display:none" type="file" name="wetSignatureInput" id="wetSignatureInput" />
                                    <div class="invalid-feedback">Please Fill Signature Name.</div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="additionalInformation">Additional Information</label>
                                    <textarea class="form-control" id="additionalInformation" name="additionalInformation" rows="3"></textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-between">
                                    @php
                                        $shipNominationId = substr(url()->current(), strrpos(url()->current(), '/') + 1);
                                    @endphp
                                    <a href="{{ route('shipNomination.editCargo', $shipNominationId) }}" class="btn btn-secondary btn-prev">
                                        <i class="ti ti-arrow-left me-sm-1"></i>
                                        <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Save</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="modal fade" id="downloadUploadDocument" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="margin-top: 20%">
                                    <div class="modal-header">
                                        <h3 class="modal-title">Tandatangan Basah</h3>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <p>1. Download and Print the Ship Nomination Form</p>
                                                <p>First, you are asked to wodnload and print the completed ship nomination form.</p>
                                                <a class="btn btn-outline-info" type="button" href="{{ route('shipNomination.download', ['id' => $shipNomination->id, 'type=generate'])}}">
                                                  <span class="align-middle d-sm-inline-block d-none me-sm-1">Download Ship Nomination Form</span>
                                                <i class="ti ti-download"></i>
                                                </a>
                                            </div>
                                            <div class="col-md-12 my-2">
                                                <p>2. Upload the Ship Nomination Form that has been signed wet</p>
                                                <p>Next, you are asked to upload a ship nominatino form that has been signed wet.</p>
                                                <button class="btn btn-outline-info" type="button" id="btnUploadDocument">
                                                  <span class="align-middle d-sm-inline-block d-none me-sm-1">Upload Ship Nomination Form</span>
                                                  <i class="ti ti-upload"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-link" data-bs-dismiss="modal">Batalkan</button>
                                        <button id="saveWetSignature" type="button" class="btn btn-info">Simpan</button>
                                    </div>
                                    </div>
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

@section('javascript')
<script type="text/javascript">

  $("#btnUploadDocument").on('click', function(){
    $("#wetSignatureInput").trigger('click');
  })
  
  $("#wetSignatureInput").on('change', function(){
    if($(this).get(0).files.length != 0){
      $("#btnUploadDocument").html(`
        <span class="align-middle d-sm-inline-block d-none me-sm-1">${$(this).get(0).files[0].name}</span>
      `);
      $("#save-before-downlod-document").html(`
        <span class="align-middle d-sm-inline-block d-none me-sm-1">${$(this).get(0).files[0].name}</span>
      `);
    }else{
      $("#btnUploadDocument").html(`
        <span class="align-middle d-sm-inline-block d-none me-sm-1">Upload Ship Nomination Form</span>
        <i class="ti ti-upload"></i>
      `);
      $("#save-before-downlod-document").html(`
        <span class="align-middle d-sm-inline-block d-none me-sm-1">Download dan Upload Dokument</span>
        <i class="ti ti-download"></i>
      `);
    }
  });



  $('input[type=radio][name=signatureType]').change(function() {
    if (this.value === 'digital') {
      const digitalSignature = document.getElementById("digitalSignature")
      const wetSignature = document.getElementById("wetSignature")

      digitalSignature.style.display = 'block'
      digitalSignature.required = true;
      wetSignature.style.display = 'none'
    } else if (this.value === 'wet') {
      const digitalSignature = document.getElementById("digitalSignature")
      const wetSignature = document.getElementById("wetSignature")

      digitalSignature.style.display = 'none'
      digitalSignature.required = false;
      wetSignature.style.display = 'block'
    }
  });

  $('#saveWetSignature').click(function() {
    let signature = document.getElementsByName('signature');
    let signatureInput = document.getElementById('wetSignatureInput');
    signature.value = signatureInput.value

    $('#downloadUploadDocument').modal('toggle');
  });
  
  $("#save-before-downlod-document").on('click', function(){
    $("#save-before-downlod-document").html('Harap tunggu, sedang menyimpan data.');

    $.ajax({
      url: `{{ route('shipNomination.storeConfirmation') }}`,
      data: $("#storeConfirmation").serialize(),
      type: "post",
      success: function(){
         $("#downloadUploadDocument").modal('show');
         $("#save-before-downlod-document").html(`
              <span class="align-middle d-sm-inline-block d-none me-sm-1">Download dan Upload Dokument</span>
              <i class="ti ti-download"></i>
         `);
      },
      error:function(){
        $("#save-before-downlod-document").html(`
              <span class="align-middle d-sm-inline-block d-none me-sm-1">Download dan Upload Dokument</span>
              <i class="ti ti-download"></i>
         `);
      }
    })
  });
</script>
@endsection