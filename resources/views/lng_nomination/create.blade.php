@extends('include/admin-header', ['activePage' => 'lngNomination'])
@section('container')
		<div class="layout-page">
				<!-- Content wrapper -->
				<div class="content-wrapper">
						<div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
								<h5>Tambah Nominasi</h5>
						</div>
						<div class="d-flex row mt-2 justify-content-around mx-2">
								<div style="height: 12px;width: 50%;background-color: #00CFE8;border-radius: 12px"></div>
								<div style="height: 12px;width: 50%;background-color: #A8AAAE;border-radius: 12px"></div>
						</div>
						<div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
								<!-- Ajax Sourced Server-side -->
								<form action="{{ route('lngNomination.store') }}" method="post" id="storeLng" enctype="multipart/form-data">
										@csrf
										<div class="card">
												<div class="row m-3">
														<div class="col-md-6">
																<div class="form-group">
																		<label class="form-label" for="nomination_date"> Nomination Date*</label>
																		<div class="input-group input-group-merge bg-secondary text-dark">
																				<input type="text" class="form-control bg-secondary text-dark" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" value="{{date('Y-m-d H:i')}}" required readonly />
																				<span class="input-group-text bg-secondary text-dark"><i class="ti ti-calendar"></i></span>
																		</div>
																</div>
														</div>
												</div>
                        <div class="row m-3">
														<div class="col-md-6">
																<div class="form-group">
                                    <input type="hidden" id="days[0][operation_day]" name="days[0][operation_day]" value="1" autocomplete="off" required />
																		<label class="form-label" for="operation_date"> Effective Date & Time*</label>
																		<div class="input-group input-group-merge">
																				<input type="text" class="form-control flatpickr" placeholder="YYYY-MM-DD" id="days[0][operation_date]" name="days[0][operation_date]" value="{{date('Y-m-d H:i')}}" autocomplete="off" required />
																				<span class="input-group-text"><i class="ti ti-calendar"></i></span>
																		</div>
																</div>
														</div>
												</div>
												<div class="row">
														<div class="col">
																<div class="card mb-3">
																		<div class="card-body">
																				<div class="row mx-1">
																						<table class="table">
																								<thead class="table-light">
																										<tr>
																												<th>NO.</th>
																												<th>WAKTU</th>
																												<th>TUA NOMINASI</th>
																												<th>PGN NOMINASI</th>
																												<th>TOTAL BBTUD</th>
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
																																<input type="number" step="any" class="form-control tua 0" id="{{ $i }}" name="days[0][details][{{ $i }}][tua]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="0" />
																														</td>
																														<td>
																																<input type="number" step="any" class="form-control pgn 0" id="{{ $i }}" name="days[0][details][{{ $i }}][pgn]" data-days="0" data-hours="{{$i}}" placeholder="0.00" autocomplete="off" value="0" />
																														</td>
																														<td class="text-center">
																																<input type="hidden" class="bbtud 0" id="{{ $i }}" name="days[0][details][{{ $i }}][total]" data-days="0" data-hours="{{$i}}" value="0" />
																																<span class="bbtud-text" data-days="0" data-hours="{{$i}}">0</span>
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
										</div>
						</div>
				</div>
				<input id="isRevisionFlow" name="isRevisionFlow" value=false type="hidden" />
				<footer class="text-center text-white" style="background-color: white">
						<div class="d-flex justify-content-end text-center p-3">
								<!-- <button id="autopopulate" type="button" class="btn btn-primary" id="next">Auto Populate</button> -->
								<button type="submit" class="btn btn-primary" id="next">Lanjut</button>
						</div>
						</form>
				</footer>
		</div>
@endsection

@section('javascript')
		<script type="text/javascript">
				$(document).ready(function() {
            moment.locale('id');

            const picker = $(".flatpickr").flatpickr({
                enableTime: true,
                dateFormat: "Y-m-d 00:00",
                minDate: moment().format('YYYY-MM-DD HH:mm')
            });
             

						$('#autopopulate').click(function() {
								const numDays = 1;
								const numHours = 24;

								for (let i = 0; i < numDays; i++) {
										for (let j = 0; j < numHours; j++) {
												const tuaRandom = Math.floor(Math.random() * 10) + 1
												const pgnRandom = Math.floor(Math.random() * 10) + 1
												const bbtudRandom = tuaRandom + pgnRandom

                        const tua = $(`.tua[data-days="${i}"][data-hours="${j}"]`).val(tuaRandom);
                        const pgn = $(`.pgn[data-days="${i}"][data-hours="${j}"]`).val(pgnRandom);
                        $(`.bbtud[data-days="${i}"][data-hours="${j}"]`).val(bbtudRandom);
                        $(`.bbtud-text[data-days="${i}"][data-hours="${j}"]`).html(bbtudRandom);
										}
								}
						});

            $('.tua').keyup(function() {
                const days = $(this).data('days');
                const hours = $(this).data('hours');
                calculate(days, hours);
            });

            $('.pgn').keyup(function() {
                const days = $(this).data('days');
                const hours = $(this).data('hours');
                calculate(days, hours);
            });

            function calculate(days, hours){

              let tua = parseFloat($(`.tua[data-days="${days}"][data-hours="${hours}"]`).val());
              let pgn = parseFloat($(`.pgn[data-days="${days}"][data-hours="${hours}"]`).val());

              tua = isNaN(tua) ? 0 : tua;
              pgn = isNaN(pgn) ? 0 : pgn;


              const bbtud = tua + pgn;

              

              $(`.bbtud[data-days="${days}"][data-hours="${hours}"]`).val(bbtud);
              $(`.bbtud-text[data-days="${days}"][data-hours="${hours}"]`).html(bbtud);
            }
				});
		</script>
@endsection
