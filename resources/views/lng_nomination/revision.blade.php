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
      <form action="{{ route('lngNomination.updateRevision', $lngNomination->id ) }}" method="post" id="storeLngNomination" enctype="multipart/form-data" class="w-100">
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
        <div class="card">
          <div class="row m-3">
            <div class="col-md-6">
              <div class="form-group">
                <div class="input-group input-group-merge">
                  <input type="hidden" class="form-control" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" autocomplete="off" required value="{{$lngNomination->nomination_date}}"/>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="card mb-3">
                <div class="card-header">
                  <h3 class="card-title">Detail Permintaan Nominasi</h3>
                </div>
                <div class="card-body">
                  <div class="container-fluid">
                    <div class="col-md-4 my-2 mx-1">
                        <div class="form-group">
                          <div class="input-group input-group-merge">
                            <input type="hidden" id="days[0][operation_day]" name="days[0][operation_day]" autocomplete="off" value="1" />
                            <input type="hidden" id="days[0][operation_date]" name="days[0][operation_date]" autocomplete="off" value="{{$lngNomination->days[0]->operation_date}}" />
                          </div>
                        </div>
                      </div>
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
                              <tr>
                                <td>{{$i+1}}.</td>
                                @if ($i < 9) <td>0{{$i}}:00 - 0{{$i+1}}:00</td>
                                @elseif ($i == 9)
                                <td>0{{$i}}:00 - {{$i+1}}:00</td>
                                @else
                                <td>{{$i}}:00 - {{$i+1}}:00</td>
                                  @endif
                                <td>
                                  <input type="hidden" class="form-control id 0" id="{{$i}}" name="days[0][details][{{$i}}][id]" placeholder="0.00" autocomplete="off" value="{{$lngNomination->days[0]->details[$i]->id}}" readonly />

                                  <input type="number" class="form-control tua 0" step="any" id="{{$i}}" name="days[0][details][{{$i}}][tua]" placeholder="0.00" autocomplete="off" data-days="0" data-hours="{{$i}}" value="{{$lngNomination->days[0]->details[$i]->tua}}" />

                                  @if ($lngNomination->days[0]->details[$i]->is_revision)
                                  <span style="font-size: 11px;" class="text-danger days[0][details][{{$i}}][is_revision]">
                                    Revisi Nominasi
                                  </span>
                                  @endif
                                </td>
                                <td>
                                  <input type="number" class="form-control pgn 0" step="any" id="{{$i}}" name="days[0][details][{{$i}}][pgn]" placeholder="0.00" autocomplete="off" data-days="0" data-hours="{{$i}}"  value="{{$lngNomination->days[0]->details[$i]->pgn}}" />
                                </td>
                                <td class="text-center">
                                  <input type="hidden" class="bbtud 0" id="{{ $i }}" name="days[0][details][{{ $i }}][total]" data-days="0" data-hours="{{$i}}" value="{{$lngNomination->days[0]->details[$i]->total}}" />
                                  <span class="bbtud-text" data-days="0" data-hours="{{$i}}">{{$lngNomination->days[0]->details[$i]->total}}</span>
                                  <input type="hidden" class="pli 0" id="{{$i}}" name="days[0][details][{{$i}}][pli_availability]" placeholder="0.00" autocomplete="off" data-days="0" data-hours="{{$i}}" value="{{$lngNomination->days[0]->details[$i]->pli_availability}}" />
                                </td>
                                <td class="text-center">
                                  {{$lngNomination->days[0]->details[$i]->pli_availability}}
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
  </div>isEdited
  <input id="isRevisionFlow" name="isRevisionFlow" value="true" type="hidden" />
  <input id="isEdited" name="isEdited" value="true" type="hidden" />
  <footer class="text-center text-white" style="background-color: white">
    <div class="d-flex justify-content-end text-center p-3">
      <button type="submit" class="btn btn-primary" id="submitForm" >Lanjut</button>
    </div>
    </form>
  </footer>
</div>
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