  @extends('include/admin-header', ['activePage' => 'laytimeDemurrage'])
  @section('container')
      <div class="layout-page">
          @include('include.flash-message')
          <div class="content-wrapper">
              <div class="col">
                  <div class="d-flex justify-content-between align-items-center p-4 mb-1" style="background-color: white">
                      <h5>Detail Laytime Demurrage</h5>
                      <button id="btnclose" type="button" class="btn-close"></button>
                  </div>
                  <div class="mb-3">
                      <div class="d-flex justify-content-center align-items-center "
                          style="background-color: white;padding-top: 20px;">
                          <ul class="nav nav-tabs card-header-tabs" role="tablist">
                              <li class="nav-item">
                                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general-information"
                                      role="tab" aria-selected="true">
                                      Informasi Kargo
                                  </button>
                              </li>
                              <li class="nav-item">
                                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sts-information"
                                      role="tab" aria-selected="false">
                                      Informasi STS
                                  </button>
                              </li>
                              <li class="nav-item">
                                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#additional-information"
                                      role="tab" aria-selected="false">
                                      Informasi Tambahan
                                  </button>
                              </li>
                              {{-- @if ($laytimeDemurrage->laytimeFormula) --}}
                              <li class="nav-item">
                                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#actual-time-information"
                                      role="tab" aria-selected="false">
                                      Informasi Waktu Aktual
                                  </button>
                              </li>
                              {{-- @endif --}}
                          </ul>
                      </div>

                      <div class="tab-content" style="margin: 0px 20%">
                          <!-- Personal Info -->
                          <div class="tab-pane fade active show" id="general-information" role="tabpanel">
                              {{-- col 2 --}}
                              <div class="col-md-12 my-3">
                                  <div class="accordion" id="lngSupplyProjection">
                                      <div class="card accordion-item">
                                          <h2 class="accordion-header" id="headingLNGSupplyProjection">
                                              <button class="accordion-button collapsed" type="button"
                                                  data-bs-toggle="collapse" data-bs-target="#collapseLNGSupplyProjection"
                                                  aria-expanded="true" aria-controls="collapseLNGSupplyProjection">
                                                  Informasi Kargo
                                              </button>
                                          </h2>
                                          <div id="collapseLNGSupplyProjection" class="accordion-collapse collapse"
                                              aria-labelledby="headingLNGSupplyProjection"
                                              data-bs-parent="#lngSupplyProjection">
                                              <div class="accordion-body">
                                                  <div class="row g-3">
                                                      <div class="col-md-6">
                                                          <label>Nomor Kargo</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ old('cargo_number') ?? ($laytimeDemurrage->cargo_number ?? '') }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Pemilik Kargo</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ old('cargo_owner') ?? ($laytimeDemurrage->cargo_owner ?? '') }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Sumber LNG</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ old('lng_carrier') ?? ($laytimeDemurrage->lng_carrier ?? '') }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Kapal</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>{{ old('shipName') ?? ($laytimeDemurrage->ship_name ?? '') }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Tanggal Kegiatan STS</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3">{{ $laytimeDemurrage->sts_start_time }} -
                                                              {{ $laytimeDemurrage->sts_end_time }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Kondisi Tank</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->tank_condition }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Volume Gross(m3)</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3" id="volume-gross"></label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Net Energy (MMBTU)</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3" id="net-energy"></label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Dokumen</label>
                                                      </div>
                                                      <div class="col-md 6">
                                                          @if (!is_null($laytimeDemurrage->files))
                                                              <ul class="list-group">
                                                                  @foreach ($laytimeDemurrage->files as $item)
                                                                      <li class="list-group-item list-group-files d-flex align-items-center justify-content-between"
                                                                          data-id={{ $item->id }}>
                                                                          {{ $item->filename }}
                                                                          <div
                                                                              class="align-items-center justify-content-center">
                                                                              <a href="{{ asset('storage/laytime-demurage/' . $item->filename) }}"
                                                                                  target="_blank">
                                                                                  <i class="ti ti-download"></i>
                                                                              </a>
                                                                          </div>
                                                                      </li>
                                                                  @endforeach
                                                              </ul>
                                                          @endif
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="tab-content" style="margin: 0px 20%">
                          <div class="tab-pane fade" id="sts-information" role="tabpanel">
                              <div class="col-md-12">
                                  <div class="accordion" id="shipInformation">
                                      <div class="card accordion-item">
                                          <h2 class="accordion-header" id="headingShipInformation">
                                              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                  data-bs-target="#collapseShipInformation" aria-expanded="true"
                                                  aria-controls="collapseShipInformation">
                                                  Informasi STS
                                              </button>
                                          </h2>
                                          <div id="collapseShipInformation" class="accordion-collapse collapse show"
                                              aria-labelledby="headingShipInformation" data-bs-parent="#shipInformation">
                                              <div class="accordion-body">
                                                  <div class="row g-3">
                                                      <div class="col-md-6">
                                                          <label>Vessel Arrived</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->scheduled_sts }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>N.O.R Tendered</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->nor_tendered }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Pilot on Board</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->pilot_on_board }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Fist Line</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3">{{ $laytimeDemurrage->fist_line }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>All Fast</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3">{{ $laytimeDemurrage->all_fast }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Surveyor on Board</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->surveyor_on_board }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>N.O.R Accepted</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->nor_accepted }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commanced Connection of Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->command_connection_of_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Connection of Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_connection_of_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commenced Connection of Liquid Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_connection_of_liquid_hose }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Completed Connection of Liquid Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_connection_of_liquid_hose }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Opening Custody Transfer Inspection</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->opening_custody_transfer_inspection }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commenced Cool Down STS Hoses</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_cool_down_sts_hoses }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Completed Cool Down STS Hoses</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_cooldown_sts_hose }}</label>
                                                      </div>

                                                      <div class="col-md-6">
                                                          <label>Commenced FSRU Tank Cooldown</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_fsru_tank_cooldown }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed FSRU Tank Cooldown (Tank #2, #3, #4)</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_fsru_tank_cooldown_others }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commenced Discharge of Cargo</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_discharge_of_cargo }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Maximum Rate</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->maximum_rate }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Rate Down</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label class="ml-3">{{ $laytimeDemurrage->rate_down }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Discharge of Cargo</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_discharge_of_cargo }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commenced Disconnection of Liquid Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_disconnection_of_liquid_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Disconnection of Vapor hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_disconnection_of_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Commenced Disconnection of Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->commenced_disconnection_of_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Disconnection of Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_disconnection_of_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Closing Custody Transfer Inspection</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->closing_custody_transfer_inspection }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Document on Board</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->document_on_board }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Closing Meeting at Ship's Side</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->closing_meeting_at_ship_side }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Surveyor Left Vessel</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->surveyor_left_vessel }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Vessel Sailed</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->vessel_sailed }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>E.T.A Next Port (TLNG)</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->eta_next_port_tlng }}</label>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="tab-content" style="margin: 0px 20%">
                          <div class="tab-pane fade" id="additional-information" role="tabpanel">
                              <div class="col-md-12">
                                  <div class="accordion" id="additionalInformation">
                                      <div class="card accordion-item">
                                          <h2 class="accordion-header" id="headingAdditionalInformation">
                                              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                  data-bs-target="#collapseAdditionalInformation" aria-expanded="true"
                                                  aria-controls="collapseAdditionalInformation">
                                                  Informasi Tambahan
                                              </button>
                                          </h2>
                                          <div id="collapseAdditionalInformation" class="accordion-collapse collapse show"
                                              aria-labelledby="headingAdditionalInformation"
                                              data-bs-parent="#additionalInformation">
                                              <div class="accordion-body">
                                                  <div class="row g-3">
                                                      <div class="col-md-6">
                                                          <label>Start Purging Vapor Line</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_purging_vapor_line }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Purging Vapor Line</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_purging_vapor_line }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Start Purging Liquid Line</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_purging_liquid_line }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Purging Liquid Line</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_purging_liquid_line }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>LNGC Resume Dual Burning</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->lngc_resume_dual_burning }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Start Warm ESD Test</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_warm_esd_test }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Warm ESD Test</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_warm_esd_test }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Start Cold ESD Test</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_cold_esd_test }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Cold ESD Test</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_cold_esd_test }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Start Purging Liquid Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_purging_liquid_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Purging Liquid Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_purging_liquid_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Start Purging Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->start_purging_vapor_hose }}</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label>Completed Purging Vapor Hose</label>
                                                      </div>
                                                      <div class="col-md-6">
                                                          <label
                                                              class="ml-3">{{ $laytimeDemurrage->completed_purging_vapor_hose }}</label>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      {{-- @if ($laytimeDemurrage->laytimeFormula) --}}
                      <div class="tab-content" style="margin: 0px 20%">
                          <div class="tab-pane fade" id="actual-time-information" role="tabpanel">
                              <div class="col-md-12">
                                  <div class="accordion" id="actualTimeInformation">
                                      <div class="card accordion-item">
                                          <h2 class="accordion-header" id="headingActualTimeInformation">
                                              <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                  data-bs-target="#collapseActualTimeInformation" aria-expanded="true"
                                                  aria-controls="collapseActualTimeInformation">
                                                  Informasi Waktu Aktual
                                              </button>
                                          </h2>
                                          <div id="collapseActualTimeInformation" class="accordion-collapse collapse show"
                                              aria-labelledby="headingActualTimeInformation"
                                              data-bs-parent="#actualTimeInformation">
                                              <div class="accordion-body">
                                                  <div class="row g-3">
                                                      <table class="table">
                                                          <thead class="table-light">
                                                              <tr>
                                                                  <th>DESKRIPSI</th>
                                                                  <th>WAKTU AKTUAL (HH:MM)</th>
                                                                  <th>WAKTU AKTUAL (HOURS)</th>
                                                              </tr>
                                                          </thead>
                                                          <tbody class="table-border-bottom-0">
                                                              @foreach ($laytimeDemurrage->getInformasiOperasional() as $key => $value)
                                                                  <tr>
                                                                      <td>{{ $key }}</td>
                                                                      <td>{{ $value['Actual Time']['HH'] }}:{{ $value['Actual Time']['MM'] }}
                                                                      </td>
                                                                      <td>{{ $value['Actual Time']['Decimal Hours'] }}
                                                                      </td>
                                                                  </tr>
                                                              @endforeach
                                                              @foreach ($demurrageCalculated as $key => $value)
                                                                  @if ($key === 'Laytime Realized' || $key === 'Demurrage')
                                                                      @continue
                                                                  @endif

                                                                  <tr>
                                                                      <td>{{ $key }}</td>
                                                                      <td>{{ $value['Actual Time']['HH'] }}:{{ $value['Actual Time']['MM'] }}
                                                                      </td>
                                                                      <td>{{ $value['Actual Time']['Decimal Hours'] }}
                                                                      </td>
                                                                  </tr>
                                                              @endforeach
                                                          </tbody>
                                                      </table>
                                                      <table class="table my-3">
                                                          <thead class="table-light">
                                                              <tr>
                                                                  <th>DESKRIPSI</th>
                                                                  <th>WAKTU AKTUAL (HH:MM)</th>
                                                                  <th>WAKTU AKTUAL (HOURS)</th>
                                                              </tr>
                                                          </thead>
                                                          <tbody class="table-border-bottom-0">
                                                              <tr>
                                                                  <td>Realisasi Laytime</td>
                                                                  <td>{{ $demurrageCalculated['Laytime Realized']['Actual Time']['HH'] }}:{{ $demurrageCalculated['Laytime Realized']['Actual Time']['MM'] }}
                                                                  </td>
                                                                  <td>{{ $demurrageCalculated['Laytime Realized']['Actual Time']['Decimal Hours'] }}
                                                                  </td>
                                                                  <input id="realizationTimeHours" type="hidden"
                                                                      value="{{ $demurrageCalculated['Laytime Realized']['Actual Time']['Decimal Hours'] }}" /><input
                                                                      id="laytimeDemurrageId" type="hidden"
                                                                      name="laytimeDemurrageId"
                                                                      value="{{ $laytimeDemurrage->id }}" /></td>
                                                              </tr>
                                                              <tr>
                                                                  <td>Allowed Laytime</td>
                                                                  <td></td>
                                                                  <td>{{ $laytimeDemurrage->allowed_time }}</td>
                                                              </tr>
                                                              <tr>
                                                                  <td>Demurrage</td>
                                                                  <td></td>
                                                                  <td>
                                                                      @if (isset($demurrageCalculated['Demurrage']))
                                                                          {{ $demurrageCalculated['Demurrage'] == true ? 'Demurrage' : 'Tidak' }}
                                                                      @else
                                                                          {{ $laytimeDemurrage->is_demurrage == true ? 'Demurrage' : 'Tidak' }}
                                                                      @endif
                                                                  </td>
                                                              </tr>
                                                          </tbody>
                                                      </table>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      {{-- @endif --}}
                  </div>
              </div>
          </div>
          <footer class="text-center text-white" style="background-color: white">
              <div class="d-flex justify-content-end text-center p-3">
                  @if (!is_null($laytimeDemurrage->is_demurrage))
                      <a href="{{ route('laytimeDemurrage.download', $laytimeDemurrage->id) }}"
                          class="btn btn-secondary">
                          Download
                      </a>
                  @endif
                  @if (auth()->user()->userInfo->type != 2)
                      <a href="{{ route('laytimeDemurrage.edit', $laytimeDemurrage->id) }}" class="btn btn-info mx-2">
                          Edit
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                              class="bi bi-pencil" viewBox="0 0 20 20" style="margin-left: 8px">
                              <path
                                  d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                          </svg>
                      </a>
                  @endif
              </div>
          </footer>
      </div>
      <!--/ Content -->
  @endsection

  @section('javascript')
      <script type="text/javascript">
          $("#btnclose").click(function() {
              window.location = `/laytime-demurrage/`
          });

          $("#volume-gross").html(new Intl.NumberFormat("id-ID").format({{ $laytimeDemurrage->gross_volume }}));
          $("#net-energy").html(new Intl.NumberFormat("id-ID").format({{ $laytimeDemurrage->net_energy }}));
      </script>
  @endsection
