@extends('include/admin-header', ['activePage' => 'lngNomination'])
@section('container')
		<div class="layout-page">
				<!-- Content wrapper -->
				<div class="content-wrapper">
						<div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
								<h3>Input Nominasi</h3>
						</div>
						<div class="d-flex justify-content-center align-item-center my-2" style="margin: 10%;height: 100%;">
								<form action="{{ route('lngNomination.update', $lngNomination->id) }}" method="post" id="storeLngNomination" enctype="multipart/form-data" class="w-100">
										<!-- Ajax Sourced Server-side -->
										{{ method_field('PUT') }}
										@csrf
										<input type="hidden" id="ghv" class="form-control" name="ghv" value="{{ $lngNomination->ghv }}" autocomplete="off" />
										<input type="hidden" id="isNominated" class="form-control" name="isNominated" value="true" autocomplete="off" />
										<input type="hidden" id="ghv" class="form-control" name="isRevisionFlow" value=false autocomplete="off" />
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
                                              <td>GHV</td>
                                              <td>:</td>
                                              <td style="text-align: right">{{number_format($lngNomination->ghv, 2, ',', '.')}}</td>
                                            </tr>
																						<tr>
																								<td>TUA Nominasi (MMSCFD)</td>
																								<td>:</td>
																								<td style="text-align: right">{{ number_format($lngNomination->tua_mmscfd, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>PGN Nominasi (MMSCFD)</td>
																								<td>:</td>
																								<td style="text-align: right">{{ number_format($lngNomination->pgn_mmscfd, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>Total (MMSCFD)</td>
																								<td>:</td>
																								<td style="text-align: right">{{ number_format($lngNomination->total_mmscfd, 2, ',', '.') }}</td>
																						</tr>
																						<tr>
																								<td>Ketersediaan PLI (MMSCFD)</td>
																								<td>:</td>
																								<td style="text-align: right">{{ number_format($lngNomination->availability_mmscfd, 2, ',', '.') }}</td>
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
														<input type="hidden" id="nomination_date" name="nomination_date" required value="{{ $lngNomination->nomination_date }}" />
														<input type="hidden" id="days[0][operation_day]" name="days[0][operation_day]" value="1" />
														<input type="hidden" id="days[0][operation_date]" name="days[0][operation_date]" value="{{ $lngNomination->days[0]->operation_date }}" />
												</div>
												<div class="card-body">
														<div class="container-fluid">
																<div class="row mx-1">
																		<table class="table">
																				<thead class="table-light">
																						<tr>
																								<th>NO.</th>
																								<th>WAKTU</th>
																								<th>TUA NOMINASI (MMSCFD)</th>
																								<th>PGN NOMINASI (MMSCFD)</th>
																								<th>TOTAL (MMSCFD)</th>
																								<th>KETERSEDIAAN PLI (MMSCFD)</th>
																						</tr>
																				</thead>
																				<tbody class="table-border-bottom-1">
																						@for ($i = 0; $i < 24; $i++)
																								<tr>
																										<td>{{ $i + 1 }}.</td>
																										@if ($i < 9)
																												<td style="white-space: nowrap">0{{ $i }}:00 - 0{{ $i + 1 }}:00</td>
																										@elseif ($i == 9)
																												<td style="white-space: nowrap">0{{ $i }}:00 - {{ $i + 1 }}:00</td>
																										@else
																												<td style="white-space: nowrap">{{ $i }}:00 - {{ $i + 1 }}:00
																										@endif
																										<td>
																												<input type="hidden" class="form-control id 0" id="{{ $i }}" name="days[0][details][{{ $i }}][id]" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->id }}" readonly />
																												<input type="hidden" class="form-control tua 0" id="{{ $i }}" name="days[0][details][{{ $i }}][tua]" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->tua }}" readonly />
																												{{ number_format($lngNomination->days[0]->details[$i]->tua_mmscfd, 2, ',', '.') }}
																										</td>
																										<td>
																												<input type="hidden" class="form-control pgn 0" id="{{ $i }}" name="days[0][details][{{ $i }}][pgn]" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->pgn }}" readonly />
																												{{ number_format($lngNomination->days[0]->details[$i]->pgn_mmscfd, 2, ',', '.') }}
																										</td>
																										<td>
																												<input type="hidden" class="form-control bbtud 0" id="{{ $i }}" name="days[0][details][{{ $i }}][total]" placeholder="0.00" autocomplete="off" readonly value="{{ $lngNomination->days[0]->details[$i]->total }}" />
																												{{ number_format($lngNomination->days[0]->details[$i]->total_mmscfd, 2, ',', '.') }}
																										</td>
																										<td>
																												<input type="hidden" class="form-control pli 0" id="{{ $i }}" name="days[0][details][{{ $i }}][pli_availability]" placeholder="0.00" autocomplete="off" value="{{ $lngNomination->days[0]->details[$i]->pli_availability }}" />
																												{{ number_format($lngNomination->days[0]->details[$i]->availability_mmscfd, 2, ',', '.') }}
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
				<footer class="text-center text-white" style="background-color: white">
						<div class="d-flex justify-content-end text-center p-3">
								<!-- <button id="autopopulate" type="button" class="btn btn-primary" id="next">Auto Populate</button> -->
								<button type="submit" class="btn btn-primary" id="submitForm">Kirimkan</button>
						</div>
				</footer>
		</div>
		</form>
@endsection

@section('javascript')
		<script type="text/javascript">
				$(document).ready(function() {
						$('#nomination_date').change(function() {
								console.log("this nomination date", this.value)
						});

						$('#autopopulate').click(function() {
								const numDays = 7;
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

						$(function() {
								$('.pli').keyup(function() {
										const name = this.name
										const days = name.substring(5, 6)
										const hours = name.substring(17, 18)

										// let tuaValue = this.value
										// let pgnValue = document.getElementsByName(`days[${days}][details][${hours}][pgn]`)[0].value

										// let bbtudValue = parseInt(tuaValue) + parseInt(pgnValue)

										// let totalName = document.getElementsByName(`days[${days}][details][${hours}][total]`)
										// totalName[0].value = bbtudValue
								});

								$('.pgn').keyup(function() {
										const name = this.name
										const days = name.substring(5, 6)
										const hours = name.substring(17, 18)

										let pgnValue = this.value
										let tuaValue = document.getElementsByName(`days[${days}][details][${hours}][tua]`)[0].value

										let bbtudValue = parseInt(tuaValue) + parseInt(pgnValue)

										let bbtud = document.getElementsByName(`days[${days}][details][${hours}][bbtud]`)
										bbtud[0].value = bbtudValue
								});
						});
				});
		</script>
@endsection
