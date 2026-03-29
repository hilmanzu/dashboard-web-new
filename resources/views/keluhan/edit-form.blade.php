@extends('layouts/auth-master')
@section('container')
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
		<link rel="stylesheet" href=" {{ asset('vendor/libs/toastr/toastr.css') }}" />
		<div class="d-flex w-100 h-100 flex-column">
				<!-- Content wrapper -->
				<div class="pt-lg-1 w-100">
						{{-- header --}}
						<div class="card mb-3">
								<div class="d-flex justify-content-between m-2 align-items-center">
										<div class="d-flex m-3 align-items-center justify-content-center ">
												<p style="color: #4B465C; font-weight: 600">{{request()->route('type') == "internal" ? "Form Penanganan Penanganan" : "Edit Form Keluhan"}}</p>
										</div>
										<div class="d-flex m-3 align-items-center">
                        <a href="{{route('keluhan.index')}}" id="btnclose" type="button" class="btn-close"></a>
										</div>
								</div>
						</div>
						<!-- Ajax Sourced Server-side -->
						<div class="card" style=" margin: 0% 30%;margin-top: 24px;">
								<div class="col-12 p-4">
										<!-- Account Details -->
										<div id="account-details" class="content">
												<div class="d-flex justify-content-between align-items-center">
														<div class="d-flex m-3 align-items-center justify-content-center ">
																<h5 class="mb-0">{{request()->route('type') == "internal" ? "Form Penanganan Keluhan" : "Form Keluhan Pelanggan"}}</h5>
														</div>
														<div class="d-flex m-3 align-items-center">
																<button id="btnadd" type="button" class="btn-link addMore" style="border-width: 0">+
																		Tambah Pertanyaan
																</button>
														</div>
												</div>
												<hr />
												<form id="formkeluhanpelanggan" multiple="multiple" method="post" class="needs-validation" novalidate style="max-height: 50vh; overflow-y: auto">
														@csrf

														{{-- new phase --}}
														@foreach ($keluhan as $index => $value)
                              <?php $id = time().$index.rand(111,999) ?>
                              <div class="form-group fieldGroup" data-id="{{$id}}">
                                  <div class="d-flex flex-row g-3 my-2" style="width: 100%">
                                      <div class="col-sm-1 align-items-center justify-content-center d-flex">
                                          <i class="handle ti ti-grip-vertical"></i>
                                      </div>
                                      <div class="col-sm-6">
                                          <label class="form-label" for="question">Masukan Pertanyaan*</label>
                                          <input type="text" id="question" class="form-control" name="question[]" placeholder="Masukan Pertanyaan" required value="{{$value->question}}"/>
                                          <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                      </div>
                                      <div class="col-sm-4">
                                          <label class="form-label" for="answer">Tipe Jawaban*</label>
                                          <select class="form-select form-select-m" title="Jawaban Singkat" name="input_type[]">
                                              <option value="1" {{$value->type == "1" ? "selected" : ""}}>Jawaban Singkat</option>
                                              <option value="2" {{$value->type == "2" ? "selected" : ""}}>Paragraf</option>
                                              <option value="3" {{$value->type == "3" ? "selected" : ""}}>Tanggal dan Waktu</option>
                                          </select>
                                          <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                                      </div>
                                      <div class="col-sm-1 align-items-center justify-content-center d-flex">
                                          <button id="remove" type="button" class="btn-close" style="margin-top: 32px" data-bs-toggle="modal" data-bs-target="#delete-{{$id}}"></button>
                                      </div>
                                  </div>
                                  <div class="modal fade" id="delete-{{$id}}" tabindex="-1" aria-hidden="true">
                                      <div class="modal-dialog">
                                          <div class="modal-content" style="margin-top: 20%">
                                              <div class="modal-header">
                                                  <h4 class="modal-title">Konfirmasi Hapus</h4>
                                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <p>Apakah Anda yakin ingin menghapus pertanyaan ini?</p>
                                              </div>
                                              <div class="modal-footer">
                                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                                                  <button type="button" class="btn btn-primary remove" data-bs-dismiss="modal" style="background-color: #EA5455; border-color: white" data-id="{{$id}}">Iya, Hapus</button>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
														@endforeach
												</form>
										</div>
								</div>
								<!-- /Default Icons Wizard -->
						</div>
				</div>
				{{-- delete --}}
				<div class="card" style="position: absolute;bottom:0; left: 0; right: 0;">
						<div class="d-flex justify-content-between m-2 align-items-center">
								<a href="{{route('keluhan.index')}}" class="btn btn-secondary mx-2" id="back">
                    <i class="ti ti-arrow-left"></i>
                    Kembali
                </a>
								<button type="submit" form="formkeluhanpelanggan" class="btn btn-info mx-2" style="background-color: #00CFE8">
										Simpan
										<i class="ti ti-device-floppy"></i>
								</button>
						</div>
				</div>
		</div>
@endsection
@section('javascript')
		{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
		{{-- more field --}}
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>
		<script src="{{ asset('vendor/libs/toastr/toastr.js') }}"></script>

		<script>
				$(document).ready(function() {
						$('#formkeluhanpelanggan').sortable();
            addField();

						$("#formkeluhanpelanggan").on('submit', function(e) {
								e.preventDefault();
								const data = $(this).serialize();
								$.ajax({
										url: `{{ route('keluhan.edit_form', ["type" => request()->route('type')]) }}`,
										data,
										type: "post",
										success: function() {
												toastr.success("Form berhasil disimpan.", 'Berhasil!')
										},
										error: function(err) {
												if (err.responseJSON.errors) {
                          $.each(err.responseJSON.errors, function(idx, val) {
                            toastr.error(val[0], 'Error!')
                          })
												}else{
                            toastr.error("Harap periksa kembali form anda.", 'Error!')
                        }
										}
								})
						})

						//melakukan proses multiple input 
						$(".addMore").click(async function() {
								addField();
						});


						//remove fields group
						$(document).delegate(".remove", "click", function(){
              const id = $(this).data('id');
              $(`.fieldGroup[data-id="${id}"]`).remove();
            })


            function addField(){
              $('#formkeluhanpelanggan').sortable('destroy');
              const d = new Date();
              const id = d.getTime();
              var fieldHTML = `
                <div class="form-group fieldGroup" data-id="${id}">
                  <div class="d-flex flex-row g-3 my-2" style="width: 100%">
                      <div class="col-sm-1 align-items-center justify-content-center d-flex">
                          <i class="handle ti ti-grip-vertical"></i>
                      </div>
                      <div class="col-sm-6">
                          <label class="form-label" for="question">Masukan Pertanyaan*</label>
                          <input type="text" id="question" class="form-control" name="question[]" placeholder="Masukan Pertanyaan" required/>
                          <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                      </div>
                      <div class="col-sm-4">
                          <label class="form-label" for="answer">Tipe Jawaban*</label>
                          <select class="form-select form-select-m" title="Jawaban Singkat" name="input_type[]">
                              <option value="1">Jawaban Singkat</option>
                              <option value="2">Paragraf</option>
                              <option value="3">Tanggal dan Waktu</option>
                          </select>
                          <div class="invalid-feedback">Form ini tidak boleh kosong</div>
                      </div>
                      <div class="col-sm-1 align-items-center justify-content-center d-flex">
                          <button id="remove" type="button" class="btn-close" style="margin-top: 32px" data-bs-toggle="modal" data-bs-target="#delete-${id}"></button>
                      </div>
                  </div>
                  <div class="modal fade" id="delete-${id}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog">
                          <div class="modal-content" style="margin-top: 20%">
                              <div class="modal-header">
                                  <h4 class="modal-title">Konfirmasi Hapus</h4>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                  <p>Apakah Anda yakin ingin menghapus pertanyaan ini?</p>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                                  <button type="button" class="btn btn-primary remove" data-bs-dismiss="modal" style="background-color: #EA5455; border-color: white" data-id="${id}">Iya, Hapus</button>
                              </div>
                          </div>
                      </div>
                  </div>
                </div>
              `;
              $('#formkeluhanpelanggan').prepend(fieldHTML);
              $('#formkeluhanpelanggan').sortable();
            }
				});
		</script>
@endsection
