@extends('layouts/auth-master')
@section('container')
    <div class="d-flex w-100 h-100 flex-column">
        <!-- Content wrapper -->
        <div class="pt-lg-1 w-100">
            {{-- header --}}
            <div class="card">
                <div class="d-flex justify-content-between m-2 align-items-center">
                    <div class="d-flex m-3 align-items-center justify-content-center ">
                        <p style="color: #4B465C; font-weight: 600">Detail Form Keluhan</p>
                    </div>
                    <div class="d-flex m-3 align-items-center">
                        <a href="{{route('keluhan.index')}}" id="btnclose" type="button" class="btn-close"></a>
                    </div>
                </div>
            </div>
            @if((Auth::user()->userInfo->type == 2 && $keluhan->status == 3) || ((Auth::user()->userInfo->type == 3 || Auth::user()->userInfo->type == 1)  && $keluhan->status > 1))
              <div class="card mb-3">
                <div class="d-flex justify-content-center align-items-center m-1">
                  <ul class="nav nav-tabs" id="tabDbOperation" role="tablist">
                    <li class="nav-item" role="presentation">
                      <button class="nav-link active" id="keluhan-tab" data-bs-toggle="tab" data-bs-target="#keluhan" type="button" role="tab" aria-controls="keluhan" aria-selected="true">Keluhan Pelanggan</button>
                    </li>
                    <li class="nav-item" role="presentation">
                      <button class="nav-link" id="penanganan-tab" data-bs-toggle="tab" data-bs-target="#penanganan" type="button" role="tab" aria-controls="penanganan" aria-selected="false">Penanganan Keluhan</button>
                    </li>
                  </ul>
                </div>
              </div>
            @endif

            <div class="tab-content p-0" id="contentTabDbOperation">
              <div class="tab-pane fade show active" id="keluhan" role="tabpanel" aria-labelledby="keluhan-tab">
                <div class="card" style=" margin: 0% 30%;margin-top: 24px; max-height: 70vh; overflow-y: auto">
                    <div class="col-12 p-4">
                      @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                      @endif
                      <!-- Account Details -->
                      <div id="account-details" class="content">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex m-3 align-items-center justify-content-center ">
                                <h5 class="mb-0">Keluhan Pelanggan</h5>
                            </div>
                        </div>
                        <hr />
                        <div class="container-fluid">
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Nomor Keluhan</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->no_keluhan}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Identitas Pelapor</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->identitas_pelapor}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Nama Perusahaan</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->nama_perusahaan}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Status</p>
                            </div>
                            <div class="col-12 col-md-8">
                              @switch($keluhan->status)
                                @case(0)
                                  <span class="badge bg-label-secondary">{{Auth::user()->userInfo->type == 2 ? "Submited" : "Info"}}</span>
                                  @break
                                @case(3)
                                  <span class="badge bg-label-success">Selesai</span>
                                  @break
                                @default
                                  <span class="badge bg-label-primary">Proses ({{date_diff(date_create($keluhan->penyelesaian), date_create($keluhan->created_at))->format('%a Hari lagi')}}) </span>
                                  @break
                              @endswitch
                            </div>
                          </div>
                          <hr>
                          <?php $additional_external = json_decode($keluhan->additional_info); ?>
                          @if(!is_null($additional_external))
                            @foreach ($additional_external as $key => $item)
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
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Email</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->email}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Hari / Tanggal Pelaporan</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{date('d F Y H:i', strtotime($keluhan->created_at))}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Nama Produk/Layanan yang dikeluhkan</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->produk_keluhan}}</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-12 col-md-4">
                              <p>Rincian Keluhan</p>
                            </div>
                            <div class="col-12 col-md-8">
                              <p>{{$keluhan->rincian}}</p>
                            </div>
                          </div>
                          <hr>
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
                        </div>
                      </div>
                    </div>
                    <!-- /Default Icons Wizard -->
                </div>
                @if((Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->type == 3) && $keluhan->status == 0)
                  <div class="modal fade" id="tanganikeluhan" tabindex="-1" aria-hidden="true">
                    <form id="form-tangani-keluhan" method="post" action="{{route('keluhan.tangani_keluhan', ['id' => $keluhan->id])}}">
                      @csrf
                      <div class="modal-dialog">
                          <div class="modal-content" style="margin-top: 20%">
                            <div class="modal-header">
                                <h3 class="modal-title">Tangani Keluhan</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="container">
                                  <div class="row">
                                    <div class="col-12">
                                      <div class="form-group mb-3">
                                        <label>Tanggal Penerimaan</label>
                                        <input type="text" disabled class="form-control" value="{{date('d F Y', strtotime($keluhan->created_at))}}" />
                                      </div>
                                      <div class="form-group mb-3">
                                        <label>Penanggung Jawab</label>
                                        <input type="text" disabled class="form-control" value="Divisi {{$keluhan->penanggung_jawab->name}}" />
                                      </div>
                                      <div class="form-group mb-3">
                                        <label>Divisi Terkait</label>
                                        <select class="form-control" name="divisi_terkait">
                                          @foreach ($divisi as $item)
                                            <option value="{{$item->id}}">
                                              {{$item->name}}
                                              ({{$item->userInfo->duty ? $item->userInfo->duty->name : ""}} {{$item->userInfo->division ? "Divisi ".$item->userInfo->division->name : ""}} {{$item->userInfo->department ? "Departemen ".$item->userInfo->department->name : ""}})
                                            </option>
                                          @endforeach
                                        </select>
                                      </div>
                                      <div class="form-group mb-3">
                                        <label>Durasi Penyelesaian</label>
                                        <select class="form-control" name="durasi_penyelesaian">
                                          @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{$i}}">{{$i}} Hari</option>
                                          @endfor
                                        </select>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info btn-sm">Proses</button>
                            </div>
                          </div>
                      </div>
                    </form>
                  </div>
                @endif
              </div>
              @if((Auth::user()->userInfo->type == 2 && $keluhan->status == 3) || ((Auth::user()->userInfo->type == 3 || Auth::user()->userInfo->type == 1)  && $keluhan->status > 1))
                <div class="tab-pane fade" id="penanganan" role="tabpanel" aria-labelledby="penanganan-tab">
                  <div class="card" style=" margin: 0% 30%;margin-top: 24px; max-height: 70vh; overflow-y: auto">
                      <div class="col-12 p-4">
                        @if ($errors->any())
                          <div class="alert alert-danger">
                              <ul>
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                          </div>
                        @endif
                        <!-- Account Details -->
                        <div id="account-details" class="content">
                          <div class="d-flex justify-content-between align-items-center">
                              <div class="d-flex m-3 align-items-center justify-content-center ">
                                  <h5 class="mb-0">Penanganan Keluhan</h5>
                              </div>
                          </div>
                          <hr />
                          <div class="container-fluid">
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Nama Perusahaan</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>{{$keluhan->nama_perusahaan}}</p>
                              </div>
                            </div>
                            <hr>
                            @if(!is_null($additional_external))
                              @foreach ($additional_external as $key => $item)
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
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Email</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>{{$keluhan->email}}</p>
                              </div>
                            </div>
                            <hr>
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Diterima Oleh</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>Divisi {{$keluhan->penanggung_jawab->name}}</p>
                              </div>
                            </div>
                            <hr>
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Tanggal Penerimaan</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>{{date('d F Y H:i', strtotime($keluhan->tanggal_penerimaan))}}</p>
                              </div>
                            </div>
                            <hr>
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Penanggung Jawab</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>Divisi {{$keluhan->divisi_terkait ? $keluhan->divisi_terkait->name : "-"}}</p>
                              </div>
                            </div>
                            <hr>
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Tindakan Perbaikan</p>
                              </div>
                              <div class="col-12 col-md-8">
                                <p>{{$keluhan->tindakan_perbaikan}}</p>
                              </div>
                            </div>
                            <hr>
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
                            <div class="row">
                              <div class="col-12 col-md-4">
                                <p>Dokumen</p>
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
                          </div>
                        </div>
                      </div>
                      <!-- /Default Icons Wizard -->
                  </div>
                </div>
              @endif
            </div>



        </div>

        <div class="card" style="position: absolute;bottom:0; left: 0; right: 0;">
            <div class="d-flex justify-content-between m-2 align-items-center">
                <a href="{{route('keluhan.index')}}" class="btn btn-secondary mx-2" id="back">
                    <i class="ti ti-arrow-left"></i>
                    Kembali
                </a>
                <div>
                  <a href="{{route('keluhan.download', ["id" => $keluhan->id])}}" class="btn btn-secondary mx-2" >
                      Download
                      <i class="ti ti-download"></i>
                  </a>
                  @if((Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->type == 3) && $keluhan->status == 0)
                    <button type="button" class="btn btn-info mx-2" style="background-color: #00CFE8" data-bs-toggle="modal" data-bs-target="#tanganikeluhan">
                        Tangani Keluhan
                        <i class="ti ti-clipboard-text"></i>
                    </button>
                  @elseif((Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->type == 3) && $keluhan->status == 2 && $keluhan->is_revised == 0)
                    <button type="submit" class="btn btn-danger mx-2" id="btn-revisi">
                        Revisi
                        <i class="ti ti-clipboard-x"></i>
                    </button>
                    <form method="post" action="{{route('keluhan.tangani_keluhan', ["id" => $keluhan->id])}}" class="d-inline-flex">
                      @csrf
                      <button type="submit" class="btn btn-info mx-2" style="background-color: #00CFE8">
                        Selesaikan
                        <i class="ti ti-clipboard-check"></i>
                      </button>
                    </form>
                  @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
  @if((Auth::user()->userInfo->division_id == 4 || Auth::user()->userInfo->type == 3) && $keluhan->status == 2)
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
      $("#btn-revisi").on('click', function(){
        Swal.fire({
          input: 'textarea',
          inputLabel: 'Alasan Revisi',
          inputPlaceholder: 'Jelaskan mengapa penanganan keluhan ini di revisi',
          inputAttributes: {
            'aria-label': 'Jelaskan mengapa penanganan keluhan ini di revisi'
          },
          showCancelButton: true,
          cancelButtonText: "Batal",
          confirmButtonText: "Kirim",
        }).then(data => {
          if(data.isConfirmed){
            $.ajax({
              url: `{{route('keluhan.set_revisi_keluhan', ["id" => $keluhan->id])}}`,
              type: 'post',
              data: {
                "_token": `{{csrf_token()}}`,
                "alasan": data.value
              },
              success: function(){
                Swal.fire('Berhasil', 'Revisi keluhan berhasil dikirim', 'success')
                .then(() => {
                  return location.href = `{{route('keluhan.index')}}`
                })
              },
              error: function(){

              }
            })
          }
        })
      })
    </script>
  @endif
@endsection
