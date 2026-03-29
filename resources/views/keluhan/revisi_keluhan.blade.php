@extends('layouts/auth-master')
@section('container')
  <form method="post" class="w-100" action="{{route('keluhan.tangani_keluhan', ["id" => $keluhan->id])}}" enctype="multipart/form-data">
    @csrf
    <div class="d-flex w-100 h-100 flex-column">
        <!-- Content wrapper -->
        <div class="pt-lg-1 w-100">
            {{-- header --}}
            <div class="card mb-3">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <p style="color: #4B465C; font-weight: 600">Revisi Tindakan Keluhan</p>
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
                            <h5 class="mb-0">Detail Keluhan dan Tindakan Perbaikan</h5>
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
                    <div class="row">
                      <div class="col-12 col-md-4">
                        <p>Rincian Keluhan</p>
                      </div>
                      <div class="col-12 col-md-8">
                        <p>{{$keluhan->rincian}}</p>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 col-md-4">
                        <p>Dokumen</p>
                      </div>
                      <div class="col-12 col-md-8">
                        <ul class="list-group">
                          @foreach ($keluhan->uploads_external as $item)
                            <a class="list-group-item d-flex align-items-center justify-content-between" href="{{asset('storage/keluhan-pelanggan/'.$item->filename)}}" target="_blank">
                              {{$item->filename}}
                              <i class="ti ti-download"></i>
                            </a>
                          @endforeach
                        </ul>
                      </div>
                    </div>
                    <hr>
                      <div class="row">
                        <div class="col-12 col-md-4">
                          <p>Tindakan Sebelumnya</p>
                        </div>
                        <div class="col-12 col-md-8">
                          <p>{{$keluhan->tindakan_perbaikan}}</p>
                        </div>
                      </div>
                      <?php $additional_internal = json_decode($keluhan->additional_info_penanganan); ?>
                      @if(!is_null($additional_internal))
                        @foreach ($additional_internal as $key => $item)
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>{{ucwords(str_replace("_"," ", $key))}}</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$item}}</p>
                            </div>
                          </div>
                          <hr>
                        @endforeach
                      @endif
                      <div class="row mb-2">
                        <div class="col-12 col-md-4">
                          <p>Dokumen Tindakan Sebelumnya</p>
                        </div>
                        <div class="col-12 col-md-8">
                          <ul class="list-group">
                            @foreach ($keluhan->uploads_internal as $item)
                              <a class="list-group-item d-flex align-items-center justify-content-between" href="{{asset('storage/keluhan-pelanggan/'.$item->filename)}}" target="_blank">
                                {{$item->filename}}
                                <i class="ti ti-download"></i>
                              </a>
                            @endforeach
                          </ul>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-12 col-md-4">
                          <p>Alasan Revisi</p>
                        </div>
                        <div class="col-12 col-md-8">
                          <p>{{$keluhan->alasan_revisi}}</p>
                        </div>
                      </div>
                    <hr>
                    @foreach ($question as $index => $value)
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
                    <div class="row">
                      <div class="col-12 mb-3">
                        <div class="form-group">
                          <label>Tindakan Perbaikan</label>
                          <textarea name="tindakan_perbaikan" class="form-control">{{old('tindakan_perbaikan')}}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12">
                        <div class="form-group">
                          <label>Dokumen</label>
                          <input type="file" name="dokumen[]" class="form-control" multiple accept="application/pdf,image/png,image/jpg">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /Default Icons Wizard -->
            </div>
        </div>
        {{-- delete --}}
        <div class="card" style="position: absolute;bottom:0; left: 0; right: 0;">
            <div class="d-flex justify-content-between m-2 align-items-center">
                <button type="button" class="btn btn-secondary mx-2" id="back" onclick="history.back();">
                    <i class="ti ti-arrow-left"></i>
                    Kembali
                </button>
                <div>
                  <a href="{{route('keluhan.download', ["id" => $keluhan->id])}}" class="btn btn-secondary mx-2" >
                      Download
                      <i class="ti ti-download"></i>
                  </a>
                  @if((Auth::user()->userInfo->type == 3 || Auth::user()->userInfo->type == 1) && ($keluhan->status == 1 || ($keluhan->status == 2 && $keluhan->is_revised == 1)))
                    <button type="submit" class="btn btn-info mx-2" style="background-color: #00CFE8">
                        Kirimkan
                        <i class="ti ti-arrow-right"></i>
                    </button>
                  @endif
                </div>
            </div>
        </div>
    </div>
  </form>
@endsection
@section('javascript')
  <script type="text/javascript">
    $(".datepicker").datepicker({
      format: 'yyyy-mm-dd',
      autoclose: true,
    })
  </script>
@endsection
