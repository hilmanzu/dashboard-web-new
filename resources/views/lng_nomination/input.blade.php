@extends('include/admin-header', ['activePage' => 'lngNomination'])
@section('container')
		<div class="layout-page">
				<!-- Content wrapper -->
				<div class="content-wrapper">
						<div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
								<h3>Input Nominasi</h3>
						</div>
						<div class="d-flex justify-content-center align-item-center my-2" style="margin: 10%;height: 100%;">
								<!-- Ajax Sourced Server-side -->
								<form action="{{ route('lngNomination.updateGhv', $lngNomination->id) }}" method="post" id="storeLngNomination" enctype="multipart/form-data" class="w-100">
										{{ method_field('PUT') }}
										@csrf
										<div class="card mb-4">
												<div class="card-header">
														<h3 class="card-title">Rangkuman Informasi</h4>
												</div>
												<div class="card-body">
														<div class="container-fluid p-0">
																<div class="row">
																		<div class="col-md-6">
																				<table class="table">
																						<tr>
																								<td>Nama Klien</td>
																								<td>:</td>
																								<td>{{ $lngNomination->user->name }}</td>
																						</tr>
																						<tr>
																								<td>Nomination Date</td>
																								<td>:</td>
																								<td>{{ date('d F Y H:i', strtotime($lngNomination->nomination_date)) }}</td>
																						</tr>
																						<tr>
																								<td>Effective Date & Time</td>
																								<td>:</td>
																								<td>{{ date('d F Y H:i', strtotime($lngNomination->days[0]->operation_date)) }}</td>
																						</tr>
																						<tr>
																								<td>Status</td>
																								<td>:</td>
																								<td>
																										<label class="ml-3">
																												@if ($lngNomination->status == 'info')
																														@if (auth()->user()->userInfo->type != 2)
																																<span class='badge bg-secondary' style='width:150px'>Info</span>
																														@else
																																<span class='badge bg-secondary' style='width:150px'>Submitted</span>
																														@endif
																												@elseif ($lngNomination->status == 'nominated')
																														<span class='badge bg-warning' style='width:150px'>Nomination Accepted</span>
																												@elseif ($lngNomination->status == 'progress')
																														<span class='badge bg-primary' style='width:150px'>On Progress</span>
																												@elseif ($lngNomination->status == 'done')
																														<span class='badge bg-success' style='width:150px'>Done</span>
																												@elseif ($lngNomination->status == 'revision')
																														<span class='badge bg-danger' style='width:150px'>Revised</span>
																												@endif
																										</label>
																								</td>
																						</tr>
																				</table>
																		</div>
																		<div class="col-md-6">
																				<table class="table">
																						<tr>
																								<td>TUA Nominasi (BBTUD)</td>
																								<td>:</td>
																								<td>{{ number_format($lngNomination->tua_bbtud, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>PGN Nominasi (BBTUD)</td>
																								<td>:</td>
																								<td>{{ number_format($lngNomination->pgn_bbtud, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>Total (BBTUD)</td>
																								<td>:</td>
																								<td>{{ number_format($lngNomination->total_bbtud, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>Ketersediaan PLI (BBTUD)</td>
																								<td>:</td>
																								<td>{{ number_format($lngNomination->confirmation_bbtud, 2, ',', '.') }}</td>
																						</tr>
																				</table>
																		</div>
																</div>
														</div>
												</div>
										</div>
										<div class="card mb-3">
												<div class="card-header">
														<h4>Detail Permintaan Nominasi</h4>
												</div>
												<div class="card-body">
														<input type="hidden" class="form-control" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" autocomplete="off" required value="{{ $lngNomination->nomination_date }}" />
														<input type="hidden" id="days[0][operation_day]" name="days[0][operation_day]" autocomplete="off" value="1" />
														<input type="hidden" id="days[0][operation_date]" name="days[0][operation_date]" value="{{ $lngNomination->days[0]->operation_date }}" />
														<div class="row mx-1">
																<table class="table">
																		<thead class="table-light">
																				<tr>
																						<th>NO.</th>
																						<th>WAKTU</th>
																						<th>TUA NOMINASI</th>
																						<th>PGN NOMINASI</th>
																						<th>TOTAL BBTUD</th>
																						<th>KETERSEDIAAN PLI</th>
																						<th>REVISI</th>
																				</tr>
																		</thead>
																		<tbody class="table-border-bottom-1">
																				@for ($i = 0; $i < 24; $i++)
																						<tr>
																								<td>{{ $i + 1 }}.</td>
																								@if ($i < 9)
																										<td>0{{ $i }}:00 - 0{{ $i + 1 }}:00</td>
																								@elseif ($i == 9)
																										<td>0{{ $i }}:00 - {{ $i + 1 }}:00</td>
																								@else
																										<td>{{ $i }}:00 - {{ $i + 1 }}:00
																								@endif
																								<td>
																										<input type="hidden" class="form-control id 0" id="{{ $i }}" name="days[0][details][{{ $i }}][id]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->id }}" readonly />
																										<input type="hidden" class="form-control tua 0" id="{{ $i }}" name="days[0][details][{{ $i }}][tua]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->tua }}" readonly />
																										{{ $lngNomination->days[0]->details[$i]->tua }}
																								</td>
																								<td>
																										<input type="hidden" class="form-control pgn 0" id="{{ $i }}" name="days[0][details][{{ $i }}][pgn]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->pgn }}" readonly />
																										{{ $lngNomination->days[0]->details[$i]->pgn }}
																								</td>
																								<td>
																										<input type="hidden" class="form-control bbtud 0" id="{{ $i }}" name="days[0][details][{{ $i }}][total]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" readonly value="{{ $lngNomination->days[0]->details[$i]->total }}" />
																										{{ $lngNomination->days[0]->details[$i]->total }}
																								</td>
																								<td>
																										@if ($lngNomination->days[0]->details[$i]->total == 0)
																												<input type="hidden"id="{{ $i }}" name="days[0][details][{{ $i }}][pli_availability]" data-days="0" data-hours="{{$i}}" value="{{ $lngNomination->days[0]->details[$i]->pli_availability }}" />
																												{{ $lngNomination->days[0]->details[$i]->pli_availability }}
																										@else
																												<input type="number" step="any" class="form-control pli 0" id="{{ $i }}" name="days[0][details][{{ $i }}][pli_availability]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->pli_availability }}" />
																										@endif
																								</td>
																								<td>
																										@if ($lngNomination->days[0]->details[$i]->total != 0)
																												<input class="form-check-input" type="checkbox" id="defaultCheck1" name="days[0][details][{{ $i }}][is_revision]" data-days="0" data-hours="{{$i}}" />
																										@else
																												<input class="form-check-input" type="hidden" id="defaultCheck1" name="days[0][details][{{ $i }}][is_revision]" data-days="0" data-hours="{{$i}}" />
																										@endif
																								</td>
																						</tr>
																				@endfor
																		</tbody>
																</table>
														</div>
												</div>
										</div>
						</div>
				</div>
				<div class="modal fade" id="ghvModal" tabindex="-1" aria-hidden="true">
						<div class="modal-dialog">
								<div class="modal-content" style="margin-top: 20%">
										<div class="modal-header">
												<h2 class="modal-title">Perhitungan Konversi</h2>
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
												<div class="col-sm-12">
														<label class="form-label" for="ghv">GHV*</label>
														<input type="number" step="any" id="ghv" class="form-control" name="ghv" placeholder="0.00" autocomplete="off" />
														<div class="invalid-feedback">Please Fill GHV.</div>
												</div>
										</div>
										<div class="modal-footer">
												<button type="button" class="btn btn-link" data-bs-dismiss="modal">Batalkan</button>
												<button id="nextship" type="button" class="btn btn-primary" onClick="submitStoreLngNomination()">Terapkan</button>
										</div>
								</div>
						</div>
				</div>
				<div class="modal fade" id="revisionModal" tabindex="-1" aria-hidden="true">
						<div class="modal-dialog">
								<div class="modal-content" style="margin-top: 20%">
										<div class="modal-header">
												<h2 class="modal-title">Konfirmasi</h2>
												<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
												<div class="col-sm-12">
														<p>Apakah Anda yakin akan mengirimkan revisi kepada pelanggan?</p>
												</div>
										</div>
										<div class="modal-footer">
												<button type="button" class="btn btn-link" data-bs-dismiss="modal">Batalkan</button>
												<input id="isRevisionFlow" name="isRevisionFlow" value="" type="hidden" />
												<button id="nextship" type="button" class="btn btn-primary" onClick="sendRevision()">Iya, Kirim Revisi</button>
										</div>
								</div>
						</div>
				</div>
				<footer class="text-center text-white" style="background-color: white">
						<div class="d-flex justify-content-end text-center p-3">
								<!-- <button id="autopopulate" type="button" class="btn btn-primary" id="next">Auto Populate</button> -->
								<button type="button" class="btn btn-primary" id="submitForm" onClick="submitInput()">Lanjut</button>
						</div>
				</footer>
		</div>
		</form>
@endsection

@section('javascript')
		<script type="text/javascript">
				function submitInput() {
						let hasRevision = false

						for (let i = 0; i < 1; i++) {
								for (let j = 0; j < 24; j++) {
										const checkboxName = `days[${i}][details][${j}][is_revision]`
										const isChecked = document.getElementsByName(checkboxName)[0].checked

										if (isChecked) {
												hasRevision = true
												break
										}
								}
								if (hasRevision) {
										break
								}
						}

						if (hasRevision) {
                if(validate()){
								  $('#revisionModal').modal('show');
                }
						} else {
                if(validate()){
								  $('#ghvModal').modal('show');
                }
						}
				}

				$('#autopopulate').click(function() {
						const numDays = 1;
						const numHours = 24;

						for (let i = 0; i < numDays; i++) {
								for (let j = 0; j < numHours; j++) {
										const pliName = `days[${i}][details][${j}][pli_availability]`
										const pliRandom = Math.floor(Math.random() * 10) + 1

										let pliElements = document.getElementsByName(pliName)

										pliElements[0].value = pliRandom
								}
						}
				});

        function validate(){
          $(".pli").each(function(){
            let days = $(this).data('days');
            let hours = $(this).data('hours');

            if($(this).val() == 0 && $(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val() != 0){
                alert(`Ketersediaan PLI kolom nomor ${hours + 1} tidak boleh 0`);
                return false;
            } else if((parseFloat($(this).val()) < parseFloat($(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val())) && $(`.form-check-input[data-days="${days}"][data-hours="${hours}"]`).prop('checked') == false) {
              alert(`Ketersediaan PLI kolom nomor ${hours + 1} (${$(this).val()}) kurang dari total BBTUD (${$(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val()}), mohon ceklis revisi`);
            } else if((parseFloat($(this).val()) > parseFloat($(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val())) && $(`.form-check-input[data-days="${days}"][data-hours="${hours}"]`).prop('checked') == false) {
              alert(`Ketersediaan PLI kolom nomor ${hours + 1} (${$(this).val()}) lebih dari total BBTUD (${$(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val()}), disarankan cek kembali ketersediaan PLI`);
            }

          })

          return true;
        }

				function sendRevision() {
						const test = $('#isRevisionFlow').val(true);
						$("#storeLngNomination").submit()
				}

				function submitStoreLngNomination() {
						$("#storeLngNomination").submit()
				}
		</script>
@endsection
