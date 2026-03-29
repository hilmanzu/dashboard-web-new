@extends('include/admin-header', ['activePage' => 'survey', 'showSideMenu' => false ])
@section('container')
    <style>
        .required {
            color: #DB4437;
        }

        .step {
            height: 12px;
            width: 100%;
            background-color: #A8AAAE;
            border-radius: 12px;
        }

        .step-active {
            background-color: #00CFE8 !important;
        }

        .hidden {
            display: none !important;
        }
    </style>

<div class="layout-page">
    <form autocomplete="off" class="needs-validation" action="{{ route('survey.performResponseConfirmation', ['id' => $surveyResponse->id]) }}" method="post" id="storeSupplyProjection" enctype="multipart/form-data"
        novalidate>
        @csrf
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div class="d-flex row mt-2 justify-content-around mx-5">
                <div class="py-4 px-4 row" style="background-color: white;border-bottom-width: 1">
                    <div class="col-6">
                        <h5>Isi Survey - {{$surveyResponse->survey_name}}</h5>
                    </div>
                    <div class="col-6 float-end text-end">
                        <button id="btnclose" type="button" class="btn-close"></button>
                    </div>
                </div>

                <div class="justify-content-around col-6"> 
                    <div id="step-progress-1" class="step step-active"></div>
                </div>
                <div class="col-6"> 
                    <div id="step-progress-2" class="step step-active"></div>
                </div>

            <div class="d-flex justify-content-center align-item-center m-5" style="height: 100%;">
                <div class="card" style="width:100%">
                    <div class="col-12 p-4">
                        <div class="content-header mb-5">
                            <h5 id="title-form" class="mb-0">Konfirmasi Survey</h5>
                        </div>
                        <!-- STEP 4 -->
                        <div class="row">
                            {{-- <input type="hidden" name="response[notes]" value="{{$customerDetail->id}}" /> --}}
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea autocomplete="false" class="form-control" id="notes" name="notes"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="accessor_name" class="form-label">Nama Penandatangan <span class="required">*</span></label>
                                    <input autocomplete="false" type="text" class="form-control" id="accessor_name" name="accessor_name" required />
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="accessor_duty" class="form-label">Jabatan Penandatangan <span class="required">*</span></label>
                                    <input autocomplete="false" type="text" class="form-control" id="accessor_duty" name="accessor_duty" required />
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="signature_type" class="form-label">Tipe Tandatangan <span class="required">*</span></label>
                                    <br />
                                    <div class="form-check form-check-info form-check-inline">
                                      <input class="form-check-input" type="radio" name="signature_type" id="type1" value="1" checked required>
                                      <label class="form-check-label" for="type1">
                                        Digital
                                      </label>
                                    </div>
                                    <div class="form-check form-check-info form-check-inline">
                                      <input class="form-check-input" type="radio" name="signature_type" id="type2" value="2" required>
                                      <label class="form-check-label" for="type2">
                                        Basah
                                      </label>
                                    </div>
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>
                            <div class="col-12" id="div-digital-signature">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Tanda Tangan <span class="required">*</span></label>
                                    <input required type="file" class="form-control hidden" id="signatureImage" name="signature_image" accept=".jpg,.jpeg,.png">

                                    <br>
                                    <button type="button" class="btn btn-outline-info" id="digitalSignatureAction">
                                        <span> Upload Tandatangan </span>
                                        <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-upload"></i></p>
                                    </button>

                                    <br>
                                    <img    
                                        style="background:lightgrey; border-radius:5px" 
                                        id="img_signature" class="mt-2 signatureEvent d-none" 
                                        width="150px" height="150px" 
                                    />
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>

                            <div class="col-12 hidden" id="div-wet-signature">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Tanda Tangan <span class="required">*</span></label>
                                    <input type="file" class="form-control hidden" id="signatureDocument" name="signature_document" accept=".pdf">

                                    <br>
                                    <button type="button" class="btn btn-outline-info" id="wetSignatureAction">
                                        <span> Download dan Upload Dokumen </span>
                                        <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-upload"></i></p>
                                    </button>

                                    <br>
                                    <span id="signature_document_url" class="d-none"></span>
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>

                            <div class="col-12" id="div-agreement" style="border: lightgrey 1px solid;border-radius:5px">
                                <div class="my-3">
                                    <label for="agreement" class="form-label"></label>
                                    <input name="agreement" type="checkbox" required>
                                        <span>We are highly appreciated it if you not received any gifts from PGN LNG Indonesia personnel to obtain the objectivity of this customer satisfaction survey result. </span>
                                    <div class="invalid-feedback">Harus diisi.</div>
                                </div>
                            </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <footer class="text-center text-white" style="background-color: white">
            <div class="d-flex justify-content-between m-2 align-items-center">
                <div class="d-flex m-3 align-items-center justify-content-center ">
                    <button type="button" id="btnStepPrev" class="btn btn-secondary hidden" style="height: 38px;max-width: 222px">
                        Kembali  <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-arrow-left"></i></p>
                    </button>
                </div>
                <div class="d-flex m-3 align-items-center">
                    <button type="submit" id="btnStepNext" class="btn btn-info" style="height: 38px;max-width: 222px">
                        Kirimkan  <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-arrow-right"></i></p>
                    </button>
                </div>
            </div>
      </footer>
    </form>

    <div class="modal fade" id="documentUploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h5 class="modal-title">Tandatangan Basah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="timeline">
                        <li class="timeline-item">
                            <span class="timeline-point timeline-point-success timeline-point-indicator"></span>
                            <div class="timeline-event">
                                <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                    <h6>Download dan Cetak Form Survey</h6>
                                </div>
                                <p>
                                    Pertama Anda diminta untuk men-download dan mencetak form survey yang sudah diisi secara lengkap.
                                </p>
                                
                                <button type="button" class="btn btn-outline-info" id="downloadSurvey">
                                    <span> Download Survey </span>
                                    <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-download"></i></p>
                                </button>
                            </div>
                        </li>
                        <li class="timeline-item">
                            <span id="secondTimeline" class="timeline-point timeline-point-secondary timeline-point-indicator"></span>
                            <div class="timeline-event">
                                <div class="d-flex justify-content-between flex-sm-row flex-column mb-sm-0 mb-1">
                                    <h6>Upload Form Survey yang Sudah di Tangatangan Basah</h6>
                                </div>
                                <p>
                                    Selanjutnya Anda diminta untuk upload form survey yang sudah di tandatangan basah.
                                </p>
                                
                                <button type="button" class="btn btn-outline-info" id="uploadSurvey">
                                    <span> Upload Survey </span>
                                    <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-upload"></i></p>
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="modalCancelButton">Batalkan</button>
                    <button type="button" class="btn btn-info" id="modalSaveButton">Simpan</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('javascript')
  <script type="text/javascript">
    var signatureType = 1; //default
    var surveyResponseId = '{{$surveyResponse->id}}'
    $(function() {
        $('input[type=radio][name=signature_type]').change(function() {
            signatureType = this.value
            if (signatureType == 1) {
                $("#signatureImage").prop('required', 'required');
                $("#signatureDocument").removeAttr('required');
                $("#div-digital-signature").removeClass("hidden")
                $("#div-wet-signature").addClass("hidden")

            } else {
                $("#signatureImage").removeAttr('required');
                $("#signatureDocument").prop('required', 'required');
                $("#div-digital-signature").addClass("hidden")
                $("#div-wet-signature").removeClass("hidden")
            }
        });

        $("#digitalSignatureAction").click(function(){
            $("#signatureImage").trigger('click');
        });

        $("#wetSignatureAction").click(function(){
            var accessor_name = $('#accessor_name').val()
            var accessor_duty = $('#accessor_duty').val()

            if (accessor_name == "") {
            alert("Tolong Isi Nama Penandatangan")
            } else if(accessor_duty == "") {
                alert("Tolong Isi Jabatan Penandatangan")
            } else {
                $('#documentUploadModal').modal('show');
            }
        });

        $("#downloadSurvey").click(function(){
            var notes = $('#notes').val()
            var accessor_name = $('#accessor_name').val()
            var accessor_duty = $('#accessor_duty').val()
            setSurveyLastTimeline()        
            window.location = `/survey/download-response-survey/${surveyResponseId}?notes=${notes}&accessor_name=${accessor_name}&accessor_duty=${accessor_duty}`
        });

        $("#uploadSurvey").click(function(){
            $("#signatureDocument").trigger('click');
        });

        $("#modalCancelButton").click(function(){
            $('#signatureImage').val(null);
            $('#signatureDocument').val(null);
            $('#documentUploadModal').modal('hide');
        });

        $("#modalSaveButton").click(function(){
            $('#documentUploadModal').modal('hide');
        });

        function setSurveyLastTimeline() {
           $("#secondTimeline").removeClass('timeline-point-secondary')
           $("#secondTimeline").addClass('timeline-point-success')
        }


        $("#signatureImage").change(function(){
            var input = this;
            var url = $(this).val();
            var ext = url.substring(url.lastIndexOf('.') + 1).toLowerCase();
            if (input.files && input.files[0]&& (ext == "png" || ext == "jpeg" || ext == "jpg")) 
            {
                var reader = new FileReader();

                reader.onload = function (e) {
                $('#img_signature').attr('src', e.target.result)
                $('#img_signature').removeClass('d-none')
                }
            reader.readAsDataURL(input.files[0]);
            }
        })

        $("#signatureDocument").change(function(){
            $('#signature_document_url').html(this.files[0].name)
            $('#signature_document_url').removeClass('d-none')
        })
    });
  </script>
@endsection