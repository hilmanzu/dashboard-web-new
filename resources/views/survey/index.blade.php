@extends('include/admin-header', ['activePage' => 'survey'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Survey Kepuasan Pelanggan'])
        @include('include.flash-message')

        <style>
            .btn-atur {
                color: white;
                background-color: rgb(36, 39, 69);

            }

            .btn-atur:hover {
                background-color: rgb(52, 56, 100);
                color: white;

            }
        </style>

        <div class="m-4 pt-lg-1">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                  <div class="d-flex m-3 align-items-center justify-content-center ">
                    <p style="width: 120px" class="my-2">Periode :</p>
                    <select id="filter-year" class="form-select form-select-sm" aria-label=".form-select-sm example"
                        style="border-color: gray">
                        @foreach($dropdownYears as $row)
                            <option {{ $currentYear == $row ? "selected" : "" }}>{{$row}}</option>
                        @endforeach
                    </select>
                </div>

                    <div class="d-flex m-3 align-items-center">
                        <button type="button" class="btn btn-atur mx-2" data-bs-toggle="modal" data-bs-target="#targtcapaian"
                            style="border: none; height: 38px;max-width: 222px">
                            Atur Capaian<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                        <button id="editsurvey" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Edit Survey<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            {{-- <div class="d-flex flex-row justify-content-between mt-3 w-100 ">
                <div class=" card d-flex flex-row px-4 pt-4" style="width: 49%">
                    <img src="{{ url('images/surveyKepuasan/Target.png') }}" alt="profile Pic"
                        style="height: 64px; object-fit: contain">
                    <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                        <p style="font-size: 15px; font-weight: 600">Target Capaian</p>
                        <p style="font-size: 26px; font-weight: 600">{{$targetScore}}</p>
                    </div>
                </div>
                <div class=" card d-flex flex-row px-4 pt-4" style="width: 49%">
                    <img src="{{ url('images/surveyKepuasan/NilaiKeseluruhan.png') }}" alt="profile Pic"
                        style="height: 64px; object-fit: contain">
                    <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                        <p style="font-size: 15px; font-weight: 600">Nilai Keseluruhan</p>
                        <p style="font-size: 26px; font-weight: 600">{{$averageScore}}</p>
                    </div>
                </div>
            </div> --}}
            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="survey" class="table">
                        <thead>
                            <tr>
                                <th>TAHUN</th>
                                <th>NILAI SEMESTER 1</th>
                                <th>NILAI SEMESTER 2</th>
                                <th>NILAI KESELURUHAN</th>
                                <th>TARGET CAPAIAN</th>
                                <th>KRITERIA</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <!-- Modal Atur Capaian--->
        <div class="modal fade" id="targtcapaian" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title">Atur Capaian Tahun</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>


                    {{-- <input type="hidden" name="year" value="{{$currentYear}}"/> --}}
                    <form class="needs-validation" method="POST" action="{{ route('survey.setTarget') }}">
                        @csrf
                        <div class="modal-body">

                            <div>
                                <p>Periode</p>
                                <select name="year" class="form-select form-control" aria-label="example"
                                    style="margin-top: -0.5rem;" required>
                                    @foreach ($dropdownYears as $row)
                                        <option {{ $currentYear == $row ? 'selected' : '' }}>{{ $row }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div style="margin-top: 1rem;">
                                <p>Target Capaian</p>
                                <input type="number" min="1" max="5" step=".01" name="target_value"
                                    class="form-control" id="bs-validation-name"
                                    value="{{ $targetScore !== 'Undefined' ? $targetScore : '' }}" required
                                    style="margin-top: -0.5rem;" />
                            </div>
                            <div class="invalid-feedback">Please fill form</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button id="savetargtcapaian" type="submit" class="btn btn-primary"
                                style="background-color: #00CFE8; border-color: white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--End Modal Filter Ship Nomination- -->
    </div>
    <!--/ Ajax Sourced Server-side -->
    <!--/ Content -->
@endsection

@section('javascript')
    <script type="text/javascript">
        var dataTable;
        dataTable = $('#survey').DataTable({
            searching: true,
            paging: false,
            footer: false,
            processing: true,
            serverSide: true,
            scrollY:'500px',
            ajax: "{!! route('survey.index') !!}",
            columns: [{
                    data: 'year',
                    name: 'year',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'semester_1',
                    name: 'semester_1',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'semester_2',
                    name: 'semester_2',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'summary_all',
                    name: 'summary_all',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'target',
                    name: 'target',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'criteria',
                    name: 'criteria',
                    defaultContent: 'Belum diisi'
                },
                {
                    data: 'action',
                    name: 'action'
                }

            ],
            order: [
                [0, 'desc']
            ]
        })
        dataTable.on('preXhr.dt', function (e, settings, data) {
            data.year = document.getElementById('filter-year').value;
        })

        $("#editsurvey").click(function() {
            window.location = `/survey/edit`
        });
        $(document).on('click', '.view', function() {
            const year = $(this).attr('year')
            window.location = `/survey/detail/${year}`
        })

        $("#filter-year").change(function() {
            const year = this.value
            window.location = `/survey/?year=${year}`
        })

        dataTable.draw();
    </script>
@endsection
