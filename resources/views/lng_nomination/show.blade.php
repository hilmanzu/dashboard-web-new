@extends('include/admin-header', ['activePage' => 'lngNomination'])
@section('container')
<div class="layout-page">
  @include('include.flash-message')
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
      <h3>Detail Nominasi</h3>
    </div>
    <div class="d-flex justify-content-center align-item-center my-2" style="margin: 10%;height: 100%;">
      <!-- Ajax Sourced Server-side -->
      <form action="{{ route('lngNomination.update', $lngNomination->id ) }}" method="post" id="storeLngNomination" enctype="multipart/form-data" class="w-100">
        {{ method_field('PUT') }}
        @csrf
        @if(!is_null($lngNomination->ghv ) && ($lngNomination->ghv > 0))
          <div class="card mb-3">
            <div class="d-flex justify-content-center align-items-center m-1">
              <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="BBTUD-tab" data-bs-toggle="tab" data-bs-target="#BBTUD" type="button" role="tab" aria-controls="BBTUD" aria-selected="true">BBTUD</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="MMSCFD-tab" data-bs-toggle="tab" data-bs-target="#MMSCFD" type="button" role="tab" aria-controls="MMSCFD" aria-selected="false">MMSCFD</button>
                </li>
              </ul>
            </div>
          </div>
        @endif
        <div class="tab-content p-0" id="contentTabDbOperation">
          <div class="tab-pane fade show active" id="BBTUD" role="tabpanel" aria-labelledby="BBTUD-tab">
            <div class="card mb-4">
              <div class="card-header">
                  <h3 class="card-title">Rangkuman Informasi</h4>
              </div>
              <div class="card-body">
                  <div class="container-fluid p-0">
                      <div class="row">
                        
                      </div>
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
                                      <td style="text-align: right">{{number_format($lngNomination->tua_bbtud, 2, ',', '.')}}</td>
                                  </tr>
                                  <tr>
                                      <td>PGN Nominasi (BBTUD)</td>
                                      <td>:</td>
                                      <td style="text-align: right">{{number_format($lngNomination->pgn_bbtud, 2, ',', '.')}}</td>
                                  </tr>
                                  <tr>
                                      <td>Total (BBTUD)</td>
                                      <td>:</td>
                                      <td style="text-align: right">{{number_format($lngNomination->total_bbtud, 2, ',', '.')}}</td>
                                  </tr>
                                  <tr>
                                      <td>Ketersediaan PLI (BBTUD)</td>
                                      <td>:</td>
                                      <td style="text-align: right">{{number_format($lngNomination->confirmation_bbtud, 2, ',', '.')}}</td>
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
                <input type="hidden" class="form-control" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" autocomplete="off" required value="{{$lngNomination->nomination_date}}"/>
              </div>
              <div class="card-body">
                <div class="container-fluid">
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
                          </tr>
                        </thead>
                        <tbody class="table-border-bottom-1">
                          @for ($i = 0; $i < 24; $i++) 
                            <tr class="{{$lngNomination->days[0]->details[$i]->is_revision ? "table-danger" : ""}}">
                              <td>{{$i+1}}.</td>
                              @if ($i < 9) <td>0{{$i}}:00 - 0{{$i+1}}:00</td>
                              @elseif ($i == 9)
                              <td>0{{$i}}:00 - {{$i+1}}:00</td>
                              @else
                              <td>{{$i}}:00 - {{$i+1}}:00
                                @endif
                              <td>
                                {{number_format($lngNomination->days[0]->details[$i]->tua, 2, ',', '.')}}
                              </td>
                              <td>
                                {{number_format($lngNomination->days[0]->details[$i]->pgn, 2, ',', '.')}}
                              </td>
                              <td>
                                {{number_format($lngNomination->days[0]->details[$i]->total, 2, ',', '.')}}
                              </td>
                              <td>
                                {{number_format($lngNomination->days[0]->details[$i]->pli_availability, 2, ',', '.')}}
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
          @if(!is_null($lngNomination->ghv ) && ($lngNomination->ghv > 0))
            <div class="tab-pane fade" id="MMSCFD" role="tabpanel" aria-labelledby="MMSCFD-tab">
              <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Rangkuman Informasi</h4>
                </div>
                <div class="card-body">
                    <div class="container-fluid p-0">
                        <div class="row">
                          
                        </div>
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
                                        <td style="text-align: right">{{number_format($lngNomination->tua_mmscfd, 2, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>PGN Nominasi (MMSCFD)</td>
                                        <td>:</td>
                                        <td style="text-align: right">{{number_format($lngNomination->pgn_mmscfd, 2, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Total (MMSCFD)</td>
                                        <td>:</td>
                                        <td style="text-align: right">{{number_format($lngNomination->total_mmscfd, 2, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Ketersediaan PLI (MMSCFD)</td>
                                        <td>:</td>
                                        <td style="text-align: right">{{number_format($lngNomination->availability_mmscfd, 2, ',', '.') }}</td>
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
                  <input type="hidden" class="form-control" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" autocomplete="off" required value="{{$lngNomination->nomination_date}}"/>
                </div>
                <div class="card-body">
                  <div class="container-fluid">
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
                            </tr>
                          </thead>
                          <tbody class="table-border-bottom-1">
                            @for ($i = 0; $i < 24; $i++) 
                              <tr class="{{$lngNomination->days[0]->details[$i]->is_revision ? "table-danger" : ""}}">
                                <td>{{$i+1}}.</td>
                                @if ($i < 9) <td>0{{$i}}:00 - 0{{$i+1}}:00</td>
                                @elseif ($i == 9)
                                <td>0{{$i}}:00 - {{$i+1}}:00</td>
                                @else
                                <td>{{$i}}:00 - {{$i+1}}:00
                                  @endif
                                <td>
                                  {{number_format($lngNomination->days[0]->details[$i]->tua_mmscfd, 2, ',', '.')}}
                                </td>
                                <td>
                                  {{number_format($lngNomination->days[0]->details[$i]->pgn_mmscfd, 2, ',', '.')}}
                                </td>
                                <td>
                                  {{number_format($lngNomination->days[0]->details[$i]->total_mmscfd, 2, ',', '.')}}
                                </td>
                                <td>
                                  {{number_format($lngNomination->days[0]->details[$i]->availability_mmscfd, 2, ',', '.')}}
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
          @endif
        </div>
    </div>
  </div>
  <footer class="text-center text-white" style="background-color: white">
    <div class="d-flex justify-content-end text-center p-3">
      <a class="btn btn-default mx-2" id="submitForm" href="/lng-nomination/download/{{$lngNomination->id}}">Download</a>
      @if ($lngNomination->status != "progress" && $lngNomination->status != "done")
        @if(Auth::user()->id == $lngNomination->created_by || Auth::user()->userInfo->type != 2)
          <a href="{{ route('lngNomination.edit', $lngNomination->id ) }}" type="button" class="btn btn-info" id="submitForm">Edit</a>
        @endif
      @endif
    </div>
    </form>
  </footer>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
  $(document).ready(function() {
  });
</script>
@endsection