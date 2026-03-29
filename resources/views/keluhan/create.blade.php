@extends('layouts/auth-master')
@section('container')
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
		<link rel="stylesheet" href=" {{ asset('vendor/libs/toastr/toastr.css') }}" />
    <style>
      .form-group.required label::after {
        content:"*";
        color:red;
      }
    </style>
    <form id="formkeluhanpelanggan" method="post" class="needs-validation w-100" enctype="multipart/form-data">
      <div class="d-flex w-100 h-100 flex-column">
          <!-- Content wrapper -->
          <div class="pt-lg-1 w-100">
              {{-- header --}}
              <div class="card mb-3">
                  <div class="d-flex justify-content-between m-2 align-items-center">
                      <div class="d-flex m-3 align-items-center justify-content-center ">
                          <p style="color: #4B465C; font-weight: 600">Isi Form Keluhan</p>
                      </div>
                      <div class="d-flex m-3 align-items-center">
                        <a href="{{route('keluhan.index')}}" id="btnclose" type="button" class="btn-close"></a>
                      </div>
                  </div>
              </div>

              <div class="card" style=" margin: 0% 30%;margin-top: 24px; max-height: 70vh; overflow-y: auto">
                  <div class="col-12 p-4">
                    <!-- Account Details -->
                    <div id="account-details" class="content">
                      <div class="d-flex justify-content-between align-items-center">
                          <div class="d-flex m-3 align-items-center justify-content-center ">
                              <h5 class="mb-0">Form Keluhan Pelanggan</h5>
                          </div>
                      </div>
                      <hr />
                      @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                      @endif
                      @csrf
                      <div class="form-group mb-3 required">
                        <label for="identitas_pelapor">Identitas Pelapor</label>
                        <input type="text" class="form-control" required name="identitas_pelapor" placeholder="Masukkan Identitas Pelapor" value="{{old('identitas_pelapor', Auth::user()->name)}}"/>
                      </div>
                      <?php
                        $nama_perusahaan = is_null(Auth::user()->company) ? '' : Auth::user()->company->name;
                      ?>
                      <div class="form-group mb-3 required">
                        <label for="nama_perusahaan">Nama Perusahaan</label>
                        <input type="text" class="form-control" required name="nama_perusahaan" placeholder="Masukkan Nama Perusahaan" value="{{old('nama_perusahaan', $nama_perusahaan)}}" readonly/>
                      </div>
                      {{-- new phase --}}
                      @foreach ($keluhan as $index => $value)
                        <div class="form-group mb-3 required">
                          <label for="{{ltrim(str_replace(" ", "_", strtolower($value->question)))}}">{{$value->question}}</label>
                          @switch($value->type)
                              @case(1)
                                  <input type="text" class="form-control" required name="additional[{{ltrim(str_replace(" ", "_", strtolower($value->question)))}}]"  placeholder="Masukkan {{$value->question}}"  value="{{old('additional.'.ltrim(str_replace(" ", "_", strtolower($value->question))))}}" />
                                  @break
                              @case(2)
                                  <textarea class="form-control" required name="additional[{{ltrim(str_replace(" ", "_", strtolower($value->question)))}}]" placeholder="Masukkan {{$value->question}}" >{{old('additional.'.ltrim(str_replace(" ", "_", strtolower($value->question))))}}</textarea>
                                  @break
                              @default
                                  <input type="text" class="form-control datepicker" required name="additional[{{ltrim(str_replace(" ", "_", strtolower($value->question)))}}]"  placeholder="Masukkan {{$value->question}}"  value="{{old('additional.'.ltrim(str_replace(" ", "_", strtolower($value->question))))}}" />
                                  @break
                          @endswitch
                        </div>
                      @endforeach
                      <div class="form-group mb-3 required">
                        <label for="email">Email</label>
                        <input type="text" class="form-control" required name="email" placeholder="Masukkan Email" value="{{old('email', Auth::user()->email)}}" />
                      </div>
                      <div class="form-group mb-3 required">
                        <label for="">Nama Produk/Layanan yang dikeluhkan</label>
                        <input type="text" class="form-control" required name="produk_keluhan" placeholder="Masukkan Nama Produk/Layanan yang dikeluhkan" value="{{old('produk_keluhan')}}" />
                      </div>
                      <div class="form-group mb-3 required">
                        <label for="rincian_keluhan">Rincian Keluhan</label>
                        <textarea class="form-control" required name="rincian_keluhan" placeholder="Masukkan Rincian Keluhan">{{old('rincian_keluhan')}}</textarea>
                      </div>
                      <div class="form-group mb-3">
                        <label for="dokumen_terkait">Dokumen Terkait</label>
                        <input type="file" class="form-control" name="dokumen_terkait[]" multiple accept="application/pdf,image/png,image/jpg" />
                      </div>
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
                  <button type="submit" class="btn btn-info mx-2" style="background-color: #00CFE8">
                      Simpan
                      <i class="ti ti-device-floppy"></i>
                  </button>
              </div>
          </div>
      </div>
    </form>
@endsection
@section('javascript')
		{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
		{{-- more field --}}
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
		<script src="{{ asset('vendor/libs/toastr/toastr.js') }}"></script>
    <script type="text/javascript">
      $(".datepicker").datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
      })
    </script>
@endsection
