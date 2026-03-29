@extends('include/admin-header', ['activePage' => 'survey'])
@section('container')
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Edit Survey Kepuasan'])
        @include('include.flash-message')
        <div class="m-4 pt-lg-1">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <p style="width: 120px" class="my-2">Periode :</p>
                        <select id="filter-year" class="form-select form-select-sm" aria-label=".form-select-sm example"
                            style="border-color: gray">
                            @foreach ($dropdownYears as $row)
                                <option {{ $currentYear == $row ? 'selected' : '' }}>{{ $row }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        {{-- post to survey.notify --}}
                        <form action="{{ route('survey.notify') }}" method="post" style="margin-right: 16px">
                            @csrf
                            <button type="submit" class="btn btn-info" style="height: 38px;max-width: 222px;">
                                Kirim Notifikasi Survey Manual
                            </button>
                        </form>
                        <button id="tambah" type="button" class="btn btn-info" style="height: 38px;max-width: 222px;">
                            Tambah Survey<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-row justify-content-between mt-3 w-100 ">
                <div class=" card d-flex flex-row px-4 pt-4" style="width: 49%">
                    <img src="{{ url('images/surveyKepuasan/Target.png') }}" alt="profile Pic"
                        style="height: 64px; object-fit: contain">
                    <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                        <p style="font-size: 15px; font-weight: 600">Target Capaian</p>
                        <p style="font-size: 26px; font-weight: 600">{{ $targetScore }}</p>
                    </div>
                </div>
                <div class=" card d-flex flex-row px-4 pt-4" style="width: 49%">
                    <img src="{{ url('images/surveyKepuasan/NilaiKeseluruhan.png') }}" alt="profile Pic"
                        style="height: 64px; object-fit: contain">
                    <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                        <p style="font-size: 15px; font-weight: 600">Nilai Keseluruhan</p>
                        <p style="font-size: 26px; font-weight: 600">{{ $averageScore }}</p>
                    </div>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-datatable rounded mt-4"
                    style="background-color: white; width: 100%; height: 100% ; min-height: 80vh">
                    <table id="editsurvey" class="table table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA SURVEY</th>
                                <th>PELANGGAN</th>
                                <th>UPDATE TERAKHIR</th>
                                <th>TINDAKAN</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                                foreach($detail as $key=>$value){
                            ?>

                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $value->name }}</td>
                                <td>
                                    <?php
                                    // Mengakses properti surveyCustomer dari objek $value
                                    $pelangganSurveyNames = $value->surveyCustomer->pluck('user.name')->implode(', ');
                                    echo $pelangganSurveyNames;
                                    ?>
                                </td>
                                <td>{{ $value->updated_at }}</td>
                                <td style="width: 160px">
                                    <div class='flex-row'>
                                        <button class='view btn btn-default editSurvey'
                                            id="{{ $value->id }}"style="width: 24px">
                                            <i class='ti ti-pencil'></i>
                                        </button>
                                        <button class='view btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'
                                            style="width: 24px">
                                            <span class="ti ti-menu"></span>
                                        </button>
                                        <ul class='dropdown-menu'>
                                            <li><a class='dropdown-item deleteSurvey'
                                                    data-id="{{ $value->id }}">Hapus</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            }
                             ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title">Konfirmasi Hapus</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <input type="hidden" id="deleteId" />
                        {{-- menu --}}
                        <p>Apakah Anda yakin ingin menghapus survey ini?</p>
                        {{-- end menu  --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                        <button id="deleteSurveyBtn" type="button" class="btn btn-primary" data-bs-dismiss="modal"
                            style="background-color: #EA5455; border-color: white">Iya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Ajax Sourced Server-side -->
    <!--/ Content -->
@endsection

@section('javascript')
    <script type="text/javascript">
        var dataTable
        $("#tambah").click(function() {
            window.location = `/survey/create`
        });
        $(document).on('click', '.detail', function() {
            const id = $(this).attr('id')
            window.location = `/survey/detail/${id}`
        })

        $(document).on('click', '.deleteSurvey', function() {
            $("#deleteId").val($(this).data('id'))
            $("#deleteModal").modal('show')
        })

        $(document).on('click', '#deleteSurveyBtn', function() {
            const id = $("#deleteId").val()
            window.location = `/survey/delete/${id}`
        })

        $(document).on('click', '.editSurvey', function() {
            const id = $(this).attr('id')
            window.location = `/survey/editSurvey/${id}`
        })

        $(document).on('change', '#filter-year', function() {
            const year = this.value
            window.location = `/survey/edit/?year=${year}`
        })

        // $('#editsurvey').DataTable()
        $(document).ready(function() {
            $('#editsurvey').DataTable()
        });
    </script>
@endsection
