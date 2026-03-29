@extends('include/admin-header', ['activePage' => 'survey'])
@section('container')
    <style>
        .active {
            color: #00CFE8 !important;
            box-shadow: 0 -2px 0 #00CFE8 inset !important;
        }

        .nav-link:hover {
            color: #00CFE8 !important;
        }

        .hidden {
            display: none !important;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Survey Kepuasan Pelanggan'])
        @include('include.flash-message')

        <div class="m-4 pt-lg-1">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <button type="button" id="export_answered" class="btn btn-success hidden"
                            style="height: 38px;max-width: 222px">
                            Export <p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                    class="fas fa-download"></i></p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <ul class="nav nav-tabs mx-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="new-tab" data-bs-toggle="tab" data-bs-target="#new-survey-tab"
                            type="button" role="tab" aria-controls="new-survey-tab" aria-selected="true">
                            Survey Baru
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="answered-tab" data-bs-toggle="tab" data-bs-target="#new-answered-tab"
                            type="button" role="tab" aria-controls="new-answered-tab" aria-selected="true">
                            Survey Terisi
                        </button>
                    </li>
                </ul>
            </div>

            <div id="div-new-survey" class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="survey" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>KATEGORI</th>
                                {{-- <th>PERIODE</th>
                                <th>TAHUN</th> --}}
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div id="div-answered-survey" class="card mt-4 hidden">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="surveyAnswered" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>KATEGORI</th>
                                <th>WAKTU PENGISIAN</th>
                                {{-- <th>PERIODE</th>
                                <th>TAHUN</th> --}}
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--/ Ajax Sourced Server-side -->
    <!--/ Content -->
@endsection

@section('javascript')
    <script type="text/javascript">
        var dataTableNewSurvey;
        var dataTableAnsweredSurvey;

        $(document).on('click', '.viewDetailSurvey', function() {
            const surveyId = $(this).attr('surveyId')
            window.location = `/survey/response-answer/${surveyId}`
        })

        $(document).on('click', '.downloadSurvey', function() {
            const surveyResponseId = $(this).attr('surveyResponseId')
            window.location = `/survey/generate-answered-survey/${surveyResponseId}`
        })

        $(document).on('click', '.deleteSurvey', function() {
            const surveyResponseId = $(this).attr('surveyResponseId')
            const surveyName = $(this).attr('surveyName')
            if (confirm("Hapus Survey '" + surveyName + "' ")) {
                window.location = `/survey/response/delete-survey/${surveyResponseId}`
            }

        })

        $("#new-tab").click(function() {
            $("#div-answered-survey").addClass("hidden")
            $("#div-new-survey").removeClass("hidden")
            $("#export_answered").addClass('hidden')
        })

        $("#answered-tab").click(function() {
            $("#div-answered-survey").removeClass("hidden")
            $("#div-new-survey").addClass("hidden")
            $("#export_answered").removeClass('hidden')
        })

        $('#export_answered').click(function() {
            window.location = `/survey/response/export-answered-list`
        })

        $(document).ready(function() {
            dataTableNewSurvey = $('#survey').DataTable({
                searching: false,
                paging: false,
                footer: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{!! route('survey.responseIndex') !!}",
                    data: {
                        date: `{{ request()->query('date') ? request()->query('date') : date('Y-m-d', strtotime('now')) }}`
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'name',
                        name: 'name',
                        defaultContent: '-'
                    },
                    // {
                    //     data: 'semester',
                    //     name: 'semester',
                    //     defaultContent: '-'
                    // },
                    // {
                    //     data: 'year',
                    //     name: 'year',
                    //     defaultContent: '-'
                    // },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ]
            })

            dataTableAnsweredSurvey = $('#surveyAnswered').DataTable({
                searching: false,
                footer: true,
                processing: true,
                serverSide: true,
                ajax: "{!! route('survey.responseAnsweredIndex') !!}",
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'name',
                        name: 'name',
                        defaultContent: '-'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                        defaultContent: '-'
                    },
                    // {
                    //     data: 'semester',
                    //     name: 'semester',
                    //     defaultContent: '-'
                    // },
                    // {
                    //     data: 'year',
                    //     name: 'year',
                    //     defaultContent: '-'
                    // },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ]
            })
        });
    </script>
@endsection
