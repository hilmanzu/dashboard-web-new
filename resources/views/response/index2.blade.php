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
                        <button type="button" id="export_answered" class="btn btn-success"
                            style="height: 38px;max-width: 222px">
                            Export Survey Terisi<p class="my-1" style="font-size: 14px;margin-left: 8px"><i
                                    class="fas fa-download"></i></p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100%; min-height: 80vh">
                    <table id="unifiedSurveyTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>KATEGORI</th>
                                <th>PERIODE</th>
                                <th>TAHUN</th>
                                <th>STATUS</th>
                                <th>WAKTU PENGISIAN</th>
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

        $(document).on('click', '.confirmSurvey', function() {
            const surveyResponseId = $(this).attr('surveyResponseId')
            window.location = `/survey/response-confirmation/${surveyResponseId}`
        })

        $(document).on('click', '.deleteSurvey', function() {
            const surveyResponseId = $(this).attr('surveyResponseId')
            const surveyName = $(this).attr('surveyName')
            if (confirm("Hapus Survey '" + surveyName + "' ")) {
                window.location = `/survey/response/delete-survey/${surveyResponseId}`
            }

        })


        $('#export_answered').click(function() {
            window.location = `/survey/response/export-answered-list`
        })

        $(document).ready(function() {
            const dataTableUnified = $('#unifiedSurveyTable').DataTable({
                searching: false,
                paging: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{!! route('survey.responseIndex') !!}",
                    data: {
                        date: `{{ request()->query('date') ? request()->query('date') : date('Y-m-d') }}`
                    },
                    error: function(xhr, error, thrown) {
                        console.error('AJAX error:', xhr.responseText);
                        alert('Terjadi kesalahan saat memuat data: ' + xhr.status);
                    }
                },
                columns: [{
                        data: null,
                        sortable: false,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        data: 'kategori',
                        name: 'kategori',
                        defaultContent: '-'
                    },
                    {
                        data: 'periode',
                        name: 'periode',
                        defaultContent: '-'
                    },
                    {
                        data: 'tahun',
                        name: 'tahun',
                        defaultContent: '-'
                    },
                    {
                        data: 'status',
                        name: 'status',
                    },
                    {
                        data: 'waktu_pengisian',
                        name: 'waktu_pengisian',
                        defaultContent: '-'
                    },
                    {
                        data: 'tindakan',
                        name: 'tindakan'
                    }
                ]
            });
        });
    </script>
@endsection
