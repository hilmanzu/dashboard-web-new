  @extends('layouts/auth-master')
  @section('container')
      <style>
          /* Ensure that the demo table scrolls */
          th,
          td {
              white-space: nowrap;
          }

          div.dataTables_wrapper {
              margin: 0 auto;
          }

          .deleteSurveyResponse {
              position: absolute;
              background: red;
              color: white;
              top: -10px;
              right: -10px;
              border-radius: 10px;
          }

          .bg-hitam {
              background-color: rgb(0, 0, 0) !important;
              color: white !important;
          }
      </style>
      <div class="d-flex w-100">
          @include('include.flash-message')
          <div class="pt-lg-1 w-100">
              <div class="card mb-3">
                  <div class="d-flex justify-content-between m-2 align-items-center">
                      <div class="d-flex m-3 align-items-center justify-content-center ">
                          <p style="color: #4B465C; font-weight: 600">Detail Survey Kepuasan Pelanggan Tahun
                              {{ $year }}</p>
                      </div>
                      <div class="d-flex m-3 align-items-center">
                          <button id="btnclose" type="button" class="btn-close"></button>
                      </div>
                  </div>
              </div>
              <div class="card m-4">
                  <div class="d-flex justify-content-between m-2 align-items-center">
                      <div class="d-flex m-3 align-items-center justify-content-center ">
                          <select class="form-select form-select-sm" id="semester-select"
                              aria-label=".form-select-sm example" style="border-color: gray">
                              <option {{ $semester == 1 ? 'selected' : '' }} value="1">Semester 1</option>
                              <option {{ $semester == 2 ? 'selected' : '' }} value="2">Semester 2</option>
                          </select>
                          <select class="form-select form-select-sm" id="company-select"
                              aria-label=".form-select-sm example" style="border-color: gray; margin-left: 24px">
                              <option value="all">Semua Perusahaan</option>
                              @foreach ($masterCompanies as $masterCompany)
                                  <option {{ $masterCompany->id == $company ? 'selected' : '' }}
                                      value="{{ $masterCompany->id }}">{{ $masterCompany->name }}</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="d-flex m-3 align-items-center">
                          <button id="exportSurveySummary" type="button" class="btn btn-secondary"
                              style="height: 38px;max-width: 222px;">
                              Export<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                          </button>
                      </div>
                  </div>
              </div>

              <div id="top-area" style="overflow:auto;">
                  <div class="d-flex flex-row justify-content-between mt-3 mt-4">
                      <div class=" card d-flex flex-row px-4 pt-4 mx-4" style="width: 100%;min-width:33%">
                          <img src="{{ url('images/surveyKepuasan/Target.png') }}" alt="profile Pic"
                              style="height: 64px; object-fit: contain">
                          <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                              <p style="font-size: 15px; font-weight: 600">Survey Kepuasan Pelanggan</p>
                              <p style="font-size: 26px; font-weight: 600">{{ $data['dashboard']['averageScore'] }}</p>
                          </div>
                      </div>

                      @foreach ($data['detail'] as $detailDash)
                          <div class=" card d-flex flex-row px-4 pt-4 mx-4" style="width: 100%;min-width:33%">
                              <div>
                                  <button class="deleteSurveyResponse" data-survey-name="{{ $detailDash['surveyName'] }}">
                                      <i class="ti ti-trash"></i>
                                  </button>
                              </div>
                              <img src="{{ url('images/surveyKepuasan/NilaiKeseluruhan.png') }}" alt="profile Pic"
                                  style="height: 64px; object-fit: contain">
                              <div class="flex-column  justify-content-center " style="margin-left: 24px; margin-top: -4px">
                                  <p style="font-size: 15px; font-weight: 600">{{ $detailDash['surveyName'] }}</p>
                                  <p style="font-size: 26px; font-weight: 600">{{ $detailDash['summary'] }}</p>
                              </div>
                          </div>
                      @endforeach
                  </div>
              </div>
              <div class="card mt-4 p-4 m-4">
                  <div class="d-flex align-items-center " style="background-color: white;">
                      <ul class="nav nav-tabs card-header-tabs" role="tablist">
                          @foreach ($data['detail'] as $key => $row)
                              <li class="nav-item">
                                  <button data-name="{{ $row['surveyName'] }}"
                                      class="tabButton nav-link {{ $key == 0 ? 'active' : '' }}" data-bs-toggle="tab"
                                      data-bs-target="#tab-{{ $key }}" role="tab" aria-selected="true">
                                      {{ $row['surveyName'] }}
                                  </button>
                              </li>
                          @endforeach
                      </ul>
                  </div>
                  <div class="tab-content">
                      @foreach ($data['detail'] as $key => $detail)
                          <div class="tab-pane fade {{ $key == 0 ? 'active show' : '' }}" id="tab-{{ $key }}"
                              role="tabpanel">
                              <div class="card-datatable rounded mt-4"
                                  style="background-color: white; width: 100%; height: 100% ; min-height: 25vh">
                                  <table id="tableResult-{{ $key }}" class="table table-striped">
                                      <thead>
                                          <tr>
                                              <th class="bg-hitam text-center">KRITERIA</th>
                                              @foreach ($detail['breakdownAnswer'] as $key => $breakdown)
                                                  <th class="bg-hitam text-center">{!! $key !!}</th>
                                              @endforeach
                                          </tr>
                                      </thead>
                                      <tbody>
                                          <tr>
                                              <td class="text-center">Average</td>
                                              @foreach ($detail['breakdownAnswer'] as $key => $breakdown)
                                                  @if ($key == strtolower('target'))
                                                      @if ((int) $breakdown['average'])
                                                          <td class="text-center">
                                                              <span
                                                                  style="background:rgba(40, 199, 111, 0.16);; color: green"
                                                                  class="badge">Tercapai</span>
                                                          </td>
                                                      @else
                                                          <td class="text-center">
                                                              <span style="background:rgba(234, 84, 85, 0.16); color: red"
                                                                  class="badge">Tidak Tercapai</span>
                                                          </td>
                                                      @endif
                                                  @else
                                                      <td class="text-center">
                                                          {{ isset($breakdown['average']) ? $breakdown['average'] : '' }}
                                                      </td>
                                                  @endif
                                              @endforeach
                                          </tr>
                                          @foreach ($detail['results'] as $keyResult => $result)
                                              <tr>
                                                  <td class="text-center">{{ $result['criteria'] }}</td>
                                                  @php($total = 0)
                                                  @foreach ($detail['breakdownAnswer'] as $key => $breakdown)
                                                      @if ($key == strtolower('target'))
                                                          @if ($breakdown[$result['criteria']] === null)
                                                              <td></td>
                                                          @elseif((int) $breakdown[$result['criteria']])
                                                              <td class="text-center">
                                                                  <span
                                                                      style="background:rgba(40, 199, 111, 0.16);; color: green"
                                                                      class="badge">Tercapai</span>
                                                              </td>
                                                          @else
                                                              <td class="text-center">
                                                                  <span
                                                                      style="background:rgba(234, 84, 85, 0.16); color: red"
                                                                      class="badge">Tidak Tercapai</span>
                                                              </td>
                                                          @endif
                                                      @else
                                                          {{-- <td>{{isset($breakdown[$result['criteria']]) ? $breakdown[$result['criteria']] : ''}}</td> --}}
                                                          <td class="text-center">
                                                              @if (isset($breakdown[$result['criteria']]) && $key != strtolower('FORM'))
                                                                  {!! $breakdown[$result['criteria']] !!}
                                                              @endif
                                                          </td>
                                                      @endif
                                                  @endforeach
                                              </tr>
                                          @endforeach
                                          <tr>
                                              <td class="text-center">DELETE</td>
                                              @foreach ($detail['breakdownAnswer'] as $key => $breakdown)
                                                  <td class="text-center">{!! $breakdown['delete'] ?? '' !!}</td>
                                              @endforeach
                                          </tr>
                                      </tbody>
                                  </table>
                              </div>
                          </div>
                      @endforeach
                  </div>
              </div>
          </div>
      </div>

      <div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content" style="margin-top: 20%">
                  <div class="modal-header">
                      <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form id="deleteForm" action="{{ route('survey.deleteSurveyResponsesByName') }}" method="post"
                      enctype="multipart/form-data">
                      @csrf
                      <input type="hidden" id="inputSurveyResponseName" name="survey_name" />
                      <div class="modal-body">
                          <p>Apakah Anda yakin ingin menghapus hasil isian survey ini?
                              <br>
                              <span id="surveyResponseName" class="text-center">

                              </span>
                          </p>

                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                          <button type="submit" id="confirmDeleteResponseSurvey" class="btn btn-danger">Iya,
                              Hapus</button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
  @endsection

  @section('javascript')
      <script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
      </script>
      <script type="text/javascript">
          var table = [];
          var year = '{{ $year }}'
          var semester = '{{ $semester }}'
          var surveyName = null;
          var countTabs = {{ count($data['detail']) }}
          var surveyResponseName;
          var filterCompany = '{{ $company }}';

          $("#btnclose").click(function() {
              window.location = `/survey/`
          });

          $(".deleteSurveyResponse").click(function() {
              surveyResponseName = $(this).data('survey-name')
              $("#surveyResponseName").html("<b>" + surveyResponseName + "</b>")
              $("#inputSurveyResponseName").val(surveyResponseName)
              $("#modalDelete").modal('show')
          });

          $("#semester-select").change(function() {
              window.location = `/survey/detail/${year}/?semester=${this.value}&company=${filterCompany}`
          });

          $("#company-select").change(function() {
              window.location = `/survey/detail/${year}/?semester=${semester}&company=${this.value}`
          });

          $(".tabButton").click(function() {
              surveyName = $(this).data('name');

              // redraw the table to avoid column bugs
              for (var i = 0; i < countTabs; i++) {
                  table[i].draw()
              }

          });

          $("#exportSurveySummary").click(function() {
              if (surveyName == null) {
                  surveyName = $(".tabButton").eq(0).data('name');
              }

              window.location = `/survey/download-summary/?year=${year}&semester=${semester}&surveyName=${surveyName}`
          });

          $(document).ready(function() {
              var config = {
                  ordering: false,
                  searching: false,
                  paging: false,
                  footer: false,
                  scrollX: true,
                  scrollY: '500px',
                  scrollCollapse: true,
                  fixedColumns: {
                      left: 1,
                      right: 2
                  }
              }

              for (var i = 0; i < countTabs; i++) {
                  table[i] = $('#tableResult-' + i).DataTable(config)
              }
          });
      </script>
  @endsection
