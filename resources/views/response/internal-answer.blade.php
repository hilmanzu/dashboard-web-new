@extends('include/admin-header', ['activePage' => 'survey', 'showSideMenu' => false])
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

        /* Ensure placeholder text stays visible (was rendering near-white) */
        .form-control::placeholder {
            color: #a8aaae !important;
            opacity: 1 !important;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <div class="layout-page">
        @include('include.flash-message')

        <form autocomplete="off" class="needs-validation"
            action="{{ route('survey.performResponseAnswer', ['surveyId' => $survey->id]) }}" method="post"
            enctype="multipart/form-data" novalidate>

            @csrf
            <input type="hidden" name="date"
                value="{{ request()->query('date') ? request()->query('date') : date('Y-m-d', strtotime('now')) }}" />
            <input type="hidden" name="survey_name" value="{{ $survey->name }}" />

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <div class="d-flex row mt-2 justify-content-around mx-5">
                    <div class="py-4 px-4 row" style="background-color: white;border-bottom-width: 1">
                        <div class="col-6">
                            <h5>Isi Survey - {{ $survey->name }}</h5>
                        </div>
                        <div class="col-6 float-end text-end">
                            <button id="btnclose" type="button" class="btn-close"></button>
                        </div>
                    </div>

                    <div class="justify-content-around col-6">
                        <div id="step-progress-1" class="step step-active"></div>
                    </div>
                    <div class="col-6">
                        <div id="step-progress-2" class="step"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-center align-item-center m-5" style="height: 100%;">
                    <div class="card" style="width:100%">
                        <div class="col-12 p-4">
                            {{-- <div class="content-header mb-3">
                            <h5 id="title-form" class="mb-0">Periode Insert Data Survey
                            </h5>
                        </div> --}}

                            @csrf

                            <!-- STEP 1 -->
                            <div class="content-header mb-3">
                                <h5 id="title-form" class="mb-0">A. Customer Data</h5>
                            </div>
                            @foreach ($survey->surveyCustomerDetail()->orderBy('order')->get() as $key => $customerDetail)
                                <input type="hidden"
                                    name="response_customer_detail[{{ $customerDetail->id }}][survey_customer_detail_id]"
                                    value="{{ $customerDetail->id }}" />
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">{{ $customerDetail->text }} <span
                                                class="required">*</span></label>

                                        @switch((int)$customerDetail->type)
                                            @case(1)
                                                <input autocomplete="false" type="text"
                                                    placeholder="{{ $customerDetail->placeholder }}" class="form-control"
                                                    id="response_customer_detail_{{ $key }}"
                                                    name="response_customer_detail[{{ $customerDetail->id }}][value]" required>
                                            @break

                                            @case(2)
                                                <textarea placeholder="{{ $customerDetail->placeholder }}" autocomplete="false" class="form-control"
                                                    id="response_customer_detail_{{ $key }}"
                                                    name="response_customer_detail[{{ $customerDetail->id }}][value]" required></textarea>
                                            @break

                                            @case(3)
                                            @break

                                            @case(4)
                                                <input autocomplete="false" type="text" class="form-control flatpickr-date"
                                                    value="{{ date('Y-m-d') }}" placeholder="YYYY-MM-DD"
                                                    id="response_customer_detail_{{ $key }}"
                                                    name="response_customer_detail[{{ $customerDetail->id }}][value]" required>
                                            @break

                                            @default
                                                <span></span>
                                        @endswitch
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="row">
                                <input class="title-value-holder" type="hidden" value="A. Customer Data" />
                                <div class="col-12">
                                    {{-- Update for insert year and semester manually --}}
                                    <label for="last_name" class="form-label">Year <span
                                            class="required">*</span></label><br>
                                    <input class="form-control mb-3" type="text" name="year"
                                        value="{{ old('year', $yearInfo) }}" placeholder="Year">
                                    <label for="last_name" class="form-label">Semester <span
                                            class="required">*</span></label><br>
                                    <select class="form-control mb-3" name="semester" id="semester">
                                        <option value="Pilih Semester" selected disabled>Pilih Semester</option>
                                        <option value="1"
                                            {{ old('semester', $semesterInfo) == '1' ? 'selected' : '' }}>Semester 1
                                        </option>
                                        <option value="2"
                                            {{ old('semester', $semesterInfo) == '2' ? 'selected' : '' }}>Semester 2
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @foreach ($survey->surveyQuestion()->orderBy('order')->get() as $keyQuestion => $surveyQuestion)
                    <div class="d-flex justify-content-center align-item-center m-5" style="height: 100%;">
                        <div class="card" style="width:100%">
                            <div class="col-12 p-4">
                                <div class="content-header mb-3">
                                    <h5 id="title-form" class="mb-0">{{ $surveyQuestion->name }}</h5>
                                </div>
                                <hr />
                                <div class="row">
                                    @foreach ($surveyQuestion->surveyQuestionDetail()->orderBy('order')->get() as $keyQuestionDetail => $surveyQuestionDetail)
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <div class="row">
                                                    <div class="col-12 py-2 mb-2"
                                                        style="background: rgba(168, 170, 174, 0.16);border-radius: 5px">
                                                        {{ $surveyQuestionDetail->name }}
                                                    </div>
                                                </div>

                                                @foreach ($surveyQuestionDetail->surveyQuestionList()->orderBy('order')->get() as $keyQuestionList => $surveyQuestionList)
                                                    <label for="surveyQuestionList{{ $surveyQuestionList->id }}"
                                                        class="form-label">{{ $surveyQuestionList->text }} <span
                                                            class="required">*</span></label>
                                                    <br>
                                                    <input type="hidden"
                                                        name="response_question_list[{{ $surveyQuestionList->id }}][survey_question_list_id]"
                                                        value="{{ $surveyQuestionList->id }}" />

                                                    @php($captionResponse = ['Unsatisfied', 'Less Satisfied', 'Quite Satisfied', 'Satisfied', 'Very Satisfied'])

                                                    <div class="row">
                                                        @foreach ($captionResponse as $key => $caption)
                                                            <div class="col-2 text-center p-4 m-2 optionResponse"
                                                                data-sqd="{{ $surveyQuestionDetail->id }}"
                                                                data-key="{{ $key + 1 }}"
                                                                style="border: lightgrey 1pt solid; border-radius: 5px;cursor: pointer;">
                                                                <span class="m-2">{{ $key + 1 }}</span>
                                                                <br>
                                                                <span class="m-2"
                                                                    style="font-size:10pt">({{ $caption }})</span>
                                                                <br>
                                                                <input
                                                                    id="input_optionResponse_{{ $surveyQuestionDetail->id }}_{{ $key + 1 }}"
                                                                    style="display: inline-block;vertical-align: top;text-align: center;"
                                                                    class="m-2" type="radio"
                                                                    name="response_question_list[{{ $surveyQuestionList->id }}][value]"
                                                                    value="{{ $key + 1 }}" required>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <footer class="text-center text-white" style="background-color: white">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <button type="button" class="btn btn-secondary hidden" data-bs-toggle="modal"
                            data-bs-target="#exportshipnomination" style="height: 38px;max-width: 222px">
                            Kembali <p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                    class="fas fa-arrow-left"></i></p>
                        </button>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button type="submit" class="btn btn-info" data-bs-toggle="modal"
                            data-bs-target="#exportshipnomination" style="height: 38px;max-width: 222px">
                            Tambahkan <p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                    class="fas fa-arrow-right"></i></p>
                        </button>
                    </div>
                </div>
            </footer>
        </form>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        $(function() {
            $('.js-example-basic-multiple').select2();
            let activeStep = 1;
            let type = 1;


            $(".optionResponse").click(function() {
                var key = $(this).data('key')
                $(this).find("input[type=radio]").filter(":checked").prop("checked", false);
                var input = $(this).find("input[type=radio]")
                $(input[0]).prop("checked", true)
            })

            $("#btnclose").click(function() {
                window.location = `/survey/response`
            });

            $('.flatpickr-date').flatpickr();
        });
    </script>
@endsection
