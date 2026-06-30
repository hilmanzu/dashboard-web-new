@extends('layouts/auth-master')

@section('container')
    <style>
        .select2-selection--multiple {
            overflow: hidden !important;
            height: auto !important;
        }

        .hidden {
            display: none;
        }

        .step-active {
            height: 12px;
            width: 33%;
            background-color: #00CFE8;
            border-radius: 12px;
        }

        .step-inactive {
            height: 12px;
            width: 33%;
            background-color: #A8AAAE;
            border-radius: 12px;
        }
    </style>

    <div class="d-flex w-100 h-100 flex-column">
        <!-- Content wrapper -->
        <div class="pt-lg-1 w-100">
            {{-- header --}}
            <div class="card mb-3">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <p style="color: #4B465C; font-weight: 600">Edit Survey</p>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button id="btnclose" type="button" class="btn-close"></button>
                    </div>
                </div>
            </div>
            {{-- indicator --}}
            <div class="d-flex row mt-2 justify-content-around mx-2" id="step-indicator">
                <div class="step-active"></div>
                <div class="step-inactive"></div>
                <div class="step-inactive"></div>
            </div>

            <form action="{{ route('survey.performCreate') }}" method="post" id="formSurvey" class="needs-validation mb-5"
                novalidate>
                @csrf
                <!-- step 1 -->
                <div class="steps step-1">
                    <div class="row">
                        <div class="col-3"></div>
                        <div class="col-6">
                            <div class="card mt-5 mx-5 p-4">
                                <div class="content">
                                    <div class="content-header mb-3">
                                        <h5 class="mb-0">Edit Survey</h5>
                                    </div>
                                    <hr />
                                    <div class="row g-3" style="width: 100%">
                                        <div class="col-sm-12">
                                            <label class="form-label" for="surveyName">Nama Survey*</label>
                                            <input type="text" id="surveyName" value="{{ $detail['name'] }}"
                                                class="form-control" name="survey[name]"
                                                placeholder="Masukan Nama Survey" />
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                        <div class="col-sm-12">
                                            <label class="form-label" for="pelangansurvey">Pelanggan Survey*</label>
                                            <select class="surveyCustomerSelect" name="survey_customer[][user_id]"
                                                multiple="multiple">
                                                @foreach ($user_external as $userInfo)
                                                    <option
                                                        {{ $detail->surveyCustomer->contains('user_id', $userInfo->user_id) ? 'selected' : '' }}
                                                        value="{{ $userInfo->user->id }}">{{ $userInfo->user->name }} -
                                                        {{ json_decode($userInfo->external_attributes)->department }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3"></div>
                    </div>
                </div>

                <!-- step 2 -->
                <div class="steps step-2 hidden">
                    <div class="row">
                        <div class="col-2"></div>
                        <div class="col-8">
                            <div class="card mt-5 mx-5 p-4">
                                <div class="content">
                                    <div class="content-header mb-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <h5 class="mb-0">Data Pelanggan</h5>
                                            </div>
                                            <div class="col-6" style="text-align: right">
                                                <span>
                                                    <a href="#" id="addCustomerDetailQuestion">+ Tambah Pertanyaan</a>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div id="surveyCustomerDetail">
                                        <!-- row question detail -->
                                        @foreach ($detail->surveyCustomerDetail as $customerDetail)
                                            <div class="customerDetailRow">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="form-label" for="surveyName">Pertanyaan*</label>
                                                        <input type="text" value="{{ $customerDetail->text }}"
                                                            class="form-control myForm"
                                                            name="survey_customer_detail[][text]"
                                                            placeholder="Masukan Pertanyaan" />
                                                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label" for="surveyName">Tipe Jawaban</label>
                                                        <select class="form-control myForm"
                                                            name="survey_customer_detail[][type]">
                                                            <option {{ $customerDetail->type == '1' ? 'selected' : '' }}
                                                                value="1">Jawaban Singkat</option>
                                                            <option {{ $customerDetail->type == '2' ? 'selected' : '' }}
                                                                value="2">Paragraf</option>
                                                            <option {{ $customerDetail->type == '3' ? 'selected' : '' }}
                                                                value="3">Skala</option>
                                                            <option {{ $customerDetail->type == '4' ? 'selected' : '' }}
                                                                value="4">Tanggal dan Waktu</option>
                                                        </select>
                                                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                                    </div>
                                                    <div class="col-1 colRemoveCustomerInfoRow">
                                                        <label class="form-label"></label>
                                                        <button type="button"
                                                            class="btn btn-outline-danger removeCustomerInfoRow"><i
                                                                class="fas fa-x"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-2"></div>
                    </div>
                </div>

                <!-- step 3 -->
                <div class="steps step-3 hidden">
                    <div class="row">
                        <div class="col-2"></div>
                        <div class="col-8">
                            <div class="card mt-5 mx-5 px-4 pt-4">
                                <div class="content">
                                    <div class="content-header mb-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <h4 class="mb-0">Pertanyaan Survey</h4>
                                            </div>
                                            <div class="col-6" style="text-align: right">
                                                <span>
                                                    <a href="#" id="addSurveyQuestion">+ Tambah Bagian</a>
                                                </span>
                                            </div>

                                        </div>

                                    </div>
                                    <hr />
                                </div>
                            </div>
                        </div>
                        <div class="col-2"></div>
                    </div>

                    <div class="row">
                        <div class="col-2"></div>
                        <div class="col-8 mb-5" id="surveyQuestion">
                            <!-- dynamic question content -->
                            @foreach ($detail->surveyQuestion as $keyQuestion => $surveyQuestion)
                                <div class="card mt-2 mx-5 p-4 questionRow">
                                    <div class="content">
                                        <div class="row">
                                            <div style="font-size:14pt;font-weight:bold" class="questionHeading mb-2">
                                                Bagian {{ $keyQuestion + 1 }}
                                            </div>
                                            <div class="col-11">
                                                <label class="form-label">Nama Bagian*</label>
                                                <input type="text" value="{{ $surveyQuestion->name }}"
                                                    class="form-control" name="survey_questions[][name]"
                                                    placeholder="Masukan Pertanyaan" />
                                                <div class="invalid-feedback">Form ini tidak boleh kosong</div>

                                                <div class="questionDetails">
                                                    <!-- dynamic question details -->

                                                    @foreach ($surveyQuestion->surveyQuestionDetail as $keyQuestionDetail => $surveyQuestionDetail)
                                                        <div class="detailRow">
                                                            <div class="row questionDetailRow mx-1 mt-2"
                                                                style="background: #A8AAAE; border-radius:5px">
                                                                <div class="col-11 px-2 py-1"
                                                                    style="display: flex; align-items: center;">
                                                                    <input value="{{ $surveyQuestionDetail->name }}"
                                                                        type="hidden"
                                                                        name="survey_questions[][question_details][][name]"
                                                                        class="name">
                                                                    <span
                                                                        class="surveyQuestionDetailText">{{ $surveyQuestionDetail->name }}</span>
                                                                </div>

                                                                <div class="col-1">
                                                                    <div class='d-flex flex-row'>
                                                                        <button type='button' class='btn'
                                                                            data-bs-toggle='dropdown'
                                                                            aria-expanded='false'>
                                                                            <i class='ti ti-dots-vertical'></i>
                                                                        </button>
                                                                        <ul class='dropdown-menu' style="cursor: pointer">
                                                                            <li><a
                                                                                    class='dropdown-item addSurveyQuestionList'>Tambah
                                                                                    Pertanyaan</a></li>
                                                                            <li><a
                                                                                    class='dropdown-item editSurveyQuestionDetail'>Edit
                                                                                    Sub-bagian</a></li>
                                                                            <li><a
                                                                                    class='dropdown-item removeSurveyQuestionDetail'>Hapus</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="questionLists">
                                                                <!-- dynamic question lists -->
                                                                @foreach ($surveyQuestionDetail->surveyQuestionList as $keyQuestionList => $surveyQuestionList)
                                                                    <div class="row questionListRow mx-1 mt-2">
                                                                        <div class="col-6">
                                                                            <label class="form-label">Pertanyaan*</label>
                                                                            <input value="{{ $surveyQuestionList->text }}"
                                                                                type="text" class="form-control"
                                                                                name="survey_questions[][question_details][][question_lists][][text]"
                                                                                placeholder="Masukan Pertanyaan" />
                                                                            <div class="invalid-feedback">Form ini tidak
                                                                                boleh kosong</div>
                                                                        </div>
                                                                        <div class="col-5">
                                                                            <label class="form-label">Tipe Jawaban</label>
                                                                            <select class="form-control"
                                                                                name="survey_questions[][question_details][][question_lists][][type]">
                                                                                <option selected value="1">Skala
                                                                                </option>
                                                                            </select>
                                                                            <div class="invalid-feedback">Form ini tidak
                                                                                boleh kosong</div>
                                                                        </div>

                                                                        <div class="col-1 colRemoveQuestionListRow mt-1">
                                                                            <label class="form-label"></label>
                                                                            <button type="button"
                                                                                class="btn btn-outline-danger removeSurveyQuestionList"><i
                                                                                    class="fas fa-x"></i></button>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endforeach



                                                </div>
                                            </div>

                                            <div class="col-1 colQuestionRow">
                                                <label class="form-label"></label>
                                                <div class='d-flex flex-row'>
                                                    <button type='button' class='btn btn-default'
                                                        data-bs-toggle='dropdown' aria-expanded='false'>
                                                        <i class='ti ti-dots-vertical'></i>
                                                    </button>
                                                    <ul class='dropdown-menu' style="cursor: pointer">
                                                        <li><a class='dropdown-item addSurveyQuestionDetail'>Tambah Sub
                                                                Bagian</a></li>
                                                        <li><a class='dropdown-item removeSurveyQuestion'>Hapus</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-2"></div>
                    </div>

                    &nbsp;
                    <div class="margin-end" style="margin-bottom: 5.5em"></div>
                </div>

                <footer class="text-center text-white fixed-bottom" style="background-color: white">
                    <div class="d-flex justify-content-between m-1 align-items-center">
                        <div class="d-flex m-3 align-items-center justify-content-center ">
                            <button type="button" id="btnStepPrev" class="btn btn-secondary hidden"
                                style="height: 38px;max-width: 222px">
                                Kembali <p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                        class="fas fa-arrow-left"></i></p>
                            </button>
                        </div>
                        <div class="d-flex m-3 align-items-center">
                            <button type="button" id="btnStepNext" class="btn btn-info"
                                style="height: 38px;max-width: 222px">
                                Lanjut <p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                        class="fas fa-arrow-right"></i></p>
                            </button>
                        </div>
                    </div>
                </footer>

            </form>

        </div>

        <div id="partials">
            <!-- partial customer detail -->
            <div id="customerDetailRow">
                <div class="customerDetailRow hidden">
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label" for="surveyName">Pertanyaan*</label>
                            <input type="text" class="form-control myForm" name="survey_customer_detail[][text]"
                                placeholder="Masukan Pertanyaan" />
                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="surveyName">Tipe Jawaban</label>
                            <select class="form-control myForm" name="survey_customer_detail[][type]">
                                {{-- <select class="surveyCustomerDetailSelect" name="survey_customer_detail[][type]"> --}}
                                <option value="1">Jawaban Singkat</option>
                                <option value="2">Paragraf</option>
                                <option value="3">Skala</option>
                                <option value="4">Tanggal dan Waktu</option>
                            </select>
                            <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                        </div>
                        <div class="col-1 colRemoveCustomerInfoRow">
                            <label class="form-label"></label>
                            <button type="button" class="btn btn-outline-danger removeCustomerInfoRow"><i
                                    class="fas fa-x"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- partial question -->
            <div id="questionRow">
                <div class="card mt-2 mx-5 p-4 questionRow hidden">
                    <div class="content">
                        <div class="row">
                            <div style="font-size:14pt;font-weight:bold" class="questionHeading mb-2">
                                Bagian 1
                            </div>
                            <div class="col-11">
                                <label class="form-label">Nama Bagian*</label>
                                <input type="text" class="form-control" name="survey_questions[][name]"
                                    placeholder="Masukan Pertanyaan" />
                                <div class="invalid-feedback">Form ini tidak boleh kosong</div>

                                <div class="questionDetails">
                                    <!-- dynamic question details -->
                                </div>
                            </div>

                            <div class="col-1 colQuestionRow">
                                {{-- <label class="form-label"></label>
                                <button type="button" class="btn btn-outline-danger removeQuestion"><i class="fas fa-x"></i></button> --}}
                                <label class="form-label"></label>
                                <div class='d-flex flex-row'>
                                    <button type='button' class='btn btn-default' data-bs-toggle='dropdown'
                                        aria-expanded='false'>
                                        <i class='ti ti-dots-vertical'></i>
                                    </button>
                                    <ul class='dropdown-menu' style="cursor: pointer">
                                        <li><a class='dropdown-item addSurveyQuestionDetail'>Tambah Sub Bagian</a></li>
                                        {{-- <li><a class='dropdown-item edit'>Tambah Bagian</a></li> --}}
                                        <li><a class='dropdown-item removeSurveyQuestion'>Hapus</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- partial question detail-->
            <div id="questionDetailRow">
                <div class="detailRow">
                    <div class="row questionDetailRow mx-1 mt-2 hidden" style="background: #A8AAAE; border-radius:5px">
                        <div class="col-11 px-2 py-1" style="display: flex; align-items: center;">
                            <input type="hidden" name="survey_questions[][question_details][][name]" class="name">
                            <span class="surveyQuestionDetailText"></span>
                        </div>

                        <div class="col-1">
                            <div class='d-flex flex-row'>
                                <button type='button' class='btn' data-bs-toggle='dropdown' aria-expanded='false'>
                                    <i class='ti ti-dots-vertical'></i>
                                </button>
                                <ul class='dropdown-menu' style="cursor: pointer">
                                    <li><a class='dropdown-item addSurveyQuestionList'>Tambah Pertanyaan</a></li>
                                    <li><a class='dropdown-item editSurveyQuestionDetail'>Edit Sub-bagian</a></li>
                                    <li><a class='dropdown-item removeSurveyQuestionDetail'>Hapus</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="questionLists">
                        <!-- dynamic question lists -->
                    </div>
                </div>
            </div>

            <!-- partial question list-->
            <div id="questionListRow">
                <div class="row questionListRow mx-1 mt-2 hidden">
                    <div class="col-6">
                        <label class="form-label">Pertanyaan*</label>
                        <input type="text" class="form-control"
                            name="survey_questions[][question_details][][question_lists][][text]"
                            placeholder="Masukan Pertanyaan" />
                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                    </div>
                    <div class="col-5">
                        <label class="form-label">Tipe Jawaban</label>
                        {{-- <input type="text" class="form-control" name="survey_questions[][question_details][][question_lists][][type]" placeholder="Masukan Tipe" /> --}}
                        <select class="form-control"
                            name="survey_questions[][question_details][][question_lists][][type]">
                            <option value="1">Skala</option>
                        </select>
                        <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                    </div>

                    <div class="col-1 colRemoveQuestionListRow mt-1">
                        <label class="form-label"></label>
                        <button type="button" class="btn btn-outline-danger removeSurveyQuestionList"><i
                                class="fas fa-x"></i></button>
                    </div>
                </div>
            </div>

            <!-- modal add survey question detail -->
            <div class="modal fade" id="modalQuestionDetail" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Tambah Sub Bagian</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Nama Sub Bagian*</label>
                            <input type="text" id="modalInputQuestionDetail" class="form-control"
                                placeholder="Masukan nama sub-bagian" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="button" id="modalSaveQuestionDetail" class="btn btn-info">Tambahkan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal edit survey question detail -->
            <div class="modal fade" id="modalEditQuestionDetail" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Tambah Sub Bagian</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Nama Sub Bagian*</label>
                            <input type="text" id="modalEditInputQuestionDetail" class="form-control"
                                placeholder="Masukan nama sub-bagian" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="button" id="modalEditBtnQuestionDetail" class="btn btn-info">Edit</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal delete question -->
            <div class="modal fade" id="modalQuestionRemove" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Hapus Bagian</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus Bagian ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="button" id="modalQuestionRemoveConfirm" class="btn btn-danger">Iya,
                                Hapus</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal delete question detail -->
            <div class="modal fade" id="modalQuestionDetailRemove" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Hapus Sub-bagian</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus sub-bagian ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="button" id="modalQuestionDetailRemoveConfirm" class="btn btn-danger">Iya,
                                Hapus</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal delete question list -->
            <div class="modal fade" id="modalQuestionListRemove" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="margin-top: 20%">
                        <div class="modal-header">
                            <h2 class="modal-title mx-auto">Hapus Pertanyaan</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus pertanyaan ini?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="button" id="modalQuestionListRemoveConfirm" class="btn btn-danger">Iya,
                                Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('javascript')
    <script type="text/javascript" src="{{ asset('js/serializejson.js') }}"></script>
    <script>
        var rowCustomerInfoIndex = 0;
        var currentStep = 1;
        var select2;
        var currentCustomerDetailClickEventDOM, currentCustomerListClickEventDOM;
        var surveyId = "{{ $detail->id }}"
        // var rowQuestionIndex = 0;
        // var rowQuestionDetailIndex = 0;
        // var rowQuestionListIndex = 0;

        $(function() {
            checkStep()
            $('.surveyCustomerSelect').select2();
            $('.surveyCustomerDetailSelect').select2();

            $(document).on("click", "#btnStepPrev", function() {
                currentStep--
                checkStep()
            });

            $(document).on("click", "#btnStepNext", function() {
                currentStep++
                checkStep()
            });


            function checkStep() {
                $(".steps").each(function(index) {
                    $(this).addClass('hidden')
                })

                switch (currentStep) {
                    case 1:
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass('step-active')
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass(
                            'step-inactive')
                        $("#step-indicator").find('div').eq(2).removeClass('step-inactive').addClass(
                            'step-inactive')
                        break;
                    case 2:
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass('step-active')
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass('step-active')
                        $("#step-indicator").find('div').eq(2).removeClass('step-inactive').addClass(
                            'step-inactive')
                        break;
                    case 3:
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass('step-active')
                        $("#step-indicator").find('div').eq(1).removeClass('step-inactive').addClass('step-active')
                        $("#step-indicator").find('div').eq(2).removeClass('step-inactive').addClass('step-active')
                        break;
                }


                if (currentStep == 1) {
                    $("#btnStepPrev").prop('disabled', true)
                    $("#btnStepNext").prop('disabled', false)
                } else {
                    $("#btnStepPrev").prop('disabled', false)
                    $("#btnStepNext").prop('disabled', false)
                }

                if (currentStep > 3) {
                    $("#btnStepNext").prop('disabled', true)
                    var postData = $("#formSurvey").serializeJSON();
                    submitData(postData)
                    currentStep = 3
                }

                currentStepClassDiv = `.step-${currentStep}`
                $(currentStepClassDiv).removeClass('hidden')
            }

            function submitData(postData) {
                request = $.ajax({
                    url: `/survey/edit/${surveyId}`,
                    type: "post",
                    data: postData
                });

                // Callback handler that will be called on success
                request.done(function(response, textStatus, jqXHR) {
                    if (response && response.error === false) {
                        window.location = `/survey/edit?success=true`
                    } else {
                        // Re-enable the button so the user can correct and retry.
                        $("#btnStepNext").prop('disabled', false)
                        alert("error : " + ((response && response.message) ? response.message : "Gagal menyimpan survey."))
                    }
                });

                // Callback handler that will be called on failure
                request.fail(function(jqXHR, textStatus, errorThrown) {
                    // Log the error to the console
                    console.error(
                        "The following error occurred: " +
                        textStatus, errorThrown
                    );

                    $("#btnStepNext").prop('disabled', false)
                    alert("error : Please check your form.")
                });
            }


            $(document).on("click", "#addCustomerDetailQuestion", function() {
                rowCustomerInfoIndex++
                $("#customerDetailRow").children().clone().appendTo("#surveyCustomerDetail")
                $("#surveyCustomerDetail").find("div.customerDetailRow").each(function(index) {
                    $(this).removeClass("hidden")
                })
            });

            $(document).on("click", ".removeCustomerInfoRow", function() {
                rowCustomerInfoIndex--
                $(this).closest('div.customerDetailRow').remove()
            });


            $(document).on("click", "#addSurveyQuestion", function() {
                $("#questionRow").children().clone().appendTo("#surveyQuestion")
                $("#surveyQuestion").find("div.questionRow").each(function(index) {
                    $(this).removeClass("hidden")
                    $(this).find('div.questionHeading').first().html("Bagian " + (index + 1))
                })

                $("html, body").animate({
                    scrollTop: $(document).height() - $(window).height()
                });
            });

            $(document).on("click", ".addSurveyQuestionDetail", function() {
                currentCustomerDetailClickEventDOM = this
                $('#modalQuestionDetail').modal('show');
                $('#modalInputQuestionDetail').val("");
            });

            $(document).on("click", ".editSurveyQuestionDetail", function() {
                currentCustomerDetailClickEventDOM = this
                $('#modalEditQuestionDetail').modal('show');
                var currentQuestionRowDOM = $(currentCustomerDetailClickEventDOM).closest("div.questionRow")
                var findDetailRowDom = $(currentCustomerDetailClickEventDOM).closest('div.detailRow')
                // var questionDetailPartialDiv = $(currentQuestionRowDOM).find("div.questionDetails")
                var inputDom = $(findDetailRowDom).find('input')
                $('#modalEditInputQuestionDetail').val(inputDom.val());
            });

            $(document).on("click", "#modalEditBtnQuestionDetail", function() {
                if ($("#modalEditInputQuestionDetail").val() == "" || $("#modalEditInputQuestionDetail")
                    .val() == null) {
                    return;
                }

                $('#modalEditQuestionDetail').modal('hide');

                // var currentQuestionRowDOM = $(currentCustomerDetailClickEventDOM).closest("div.questionRow")
                // var questionDetailPartialDiv = $(currentQuestionRowDOM).find("div.questionDetails")
                var findDetailRowDom = $(currentCustomerDetailClickEventDOM).closest('div.detailRow')

                var inputDom = $(findDetailRowDom).find("input").first()
                var spanTextDom = $(findDetailRowDom).find("span.surveyQuestionDetailText")

                $(inputDom).val($("#modalEditInputQuestionDetail").val())
                $(spanTextDom).html($("#modalEditInputQuestionDetail").val())
            });

            $('#modalQuestionDetail').on('shown.bs.modal', function() {
                $('#modalInputQuestionDetail').focus();
            })

            $(document).on("click", ".removeSurveyQuestion", function() {
                currentCustomerDetailClickEventDOM = this
                $('#modalQuestionRemove').modal('show');
            });

            $(document).on("click", ".removeSurveyQuestionDetail", function() {
                currentCustomerDetailClickEventDOM = this
                $('#modalQuestionDetailRemove').modal('show');
            });

            $(document).on("click", ".removeSurveyQuestionList", function() {
                currentCustomerListClickEventDOM = this
                $('#modalQuestionListRemove').modal('show');
            });

            $(document).on("click", "#modalSaveQuestionDetail", function() {
                if ($("#modalInputQuestionDetail").val() == "" || $("#modalInputQuestionDetail").val() ==
                    null) {
                    return;
                }

                $('#modalQuestionDetail').modal('hide');
                var currentQuestionRowDOM = $(currentCustomerDetailClickEventDOM).closest("div.questionRow")
                var questionDetailPartialDiv = $(currentQuestionRowDOM).find("div.questionDetails")
                $("#questionDetailRow").children().clone().appendTo(questionDetailPartialDiv)

                var findDetailRowDom = $(questionDetailPartialDiv).find('div.detailRow').last()
                var inputDom = $(findDetailRowDom).find("input.name").last()
                var showDom = $(findDetailRowDom).find("div.questionDetailRow").last()
                var spanTextDom = $(findDetailRowDom).find("span.surveyQuestionDetailText").last()
                $(showDom).removeClass("hidden")
                $(inputDom).val($("#modalInputQuestionDetail").val())
                $(spanTextDom).html($("#modalInputQuestionDetail").val())

                $(questionDetailPartialDiv).find('div.questionDetailRow').each(function(index) {
                    var dom = $(this).find("input.order")
                    $(dom).val(index) // assign index
                })
            })

            $(document).on("click", "#modalQuestionRemoveConfirm", function() {
                $('#modalQuestionRemove').modal('hide');
                var currentQuestionRowDOM = $(currentCustomerDetailClickEventDOM).closest("div.questionRow")
                $(currentQuestionRowDOM).remove()

                $("#surveyQuestion").find("div.questionRow").each(function(index) {
                    $(this).find('div.questionHeading').first().html("Bagian " + (index + 1))
                })
            })

            $(document).on("click", "#modalQuestionDetailRemoveConfirm", function() {
                $('#modalQuestionDetailRemove').modal('hide');
                // var currentQuestionRowDOM = $(currentCustomerDetailClickEventDOM).closest("div.questionRow")
                // var questionDetailPartialDiv = $(currentQuestionRowDOM).find("div.questionDetails")
                var findDetailRowDom = $(currentCustomerDetailClickEventDOM).closest('div.detailRow')
                $(findDetailRowDom).remove()
            })

            $(document).on("click", "#modalQuestionListRemoveConfirm", function() {
                $('#modalQuestionListRemove').modal('hide');
                var currentQuestionRowDOM = $(currentCustomerListClickEventDOM).closest(
                    "div.questionListRow")
                // var questionDetailPartialDiv = $(currentQuestionRowDOM).find("div.questionDetails")
                $(currentQuestionRowDOM).remove()
            })

            $(document).on("click", ".addSurveyQuestionList", function() {
                var questionDetailsDOM = $(this).closest("div.detailRow")
                var questionListPartialDiv = $(questionDetailsDOM).find("div.questionLists")
                $("#questionListRow").children().clone().appendTo(questionListPartialDiv)

                $(questionListPartialDiv).find('div.questionListRow').each(function(index) {
                    $(this).removeClass("hidden")
                })
            });

            $("#btnclose").click(function() {
                window.location = `/survey/edit`
            });


        });
    </script>
@endsection
