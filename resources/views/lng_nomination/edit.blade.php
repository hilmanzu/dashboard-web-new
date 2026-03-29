@extends('include/admin-header', ['activePage' => 'lngNomination'])
@section('container')
<div class="layout-page">
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
      <h5>Edit Nominasi</h5>
    </div>
    <div class="d-flex row mt-2 justify-content-around mx-2">
      <div style="height: 12px;width: 50%;background-color: #00CFE8;border-radius: 12px"></div>
      <div style="height: 12px;width: 50%;background-color: #A8AAAE;border-radius: 12px"></div>
    </div>
    <div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
      <!-- Ajax Sourced Server-side -->
      <form action="{{ route('lngNomination.update', $lngNomination->id) }}" method="post" id="updateLng" enctype="multipart/form-data">
        {{ method_field('PUT') }}
        @csrf
        <input type="hidden" name="isEdited" value="true" />
        <input type="hidden" id="ghv" class="form-control" name="ghv" autocomplete="off" value="{{$lngNomination->ghv}}"/>
        <input type="hidden" id="isRevisionFlow" class="form-control" name="isRevisionFlow" autocomplete="off" value="false"/>
        <input type="hidden" id="isEditFlow" class="form-control" name="isEditFlow" autocomplete="off" value="true"/>
        <div class="card">
          <div class="row m-3">
              <div class="col-md-6">
                  <div class="form-group">
                      <label class="form-label" for="nomination_date"> Nomination Date*</label>
                      <div class="input-group input-group-merge bg-secondary text-dark">
                          <input type="text" class="form-control bg-secondary text-dark" placeholder="YYYY-MM-DD" id="nomination_date" name="nomination_date" value="{{date('Y-m-d H:i', strtotime($lngNomination->nomination_date))}}" required readonly />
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
                          <input type="text" class="form-control flatpickr" placeholder="YYYY-MM-DD" id="days[0][operation_date]" name="days[0][operation_date]" value="{{date('Y-m-d H:i', strtotime($lngNomination->days[0]->operation_date))}}" autocomplete="off" required />
                          <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                      </div>
                  </div>
              </div>
          </div>
          <div class="row">
            <div class="col">
              <div class="card mb-3">
                <div class="col-md-4 my-2 mx-1">
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input type="hidden" class="form-control" placeholder="YYYY-MM-DD" id="days[0][operation_day]" name="days[0][operation_day]" autocomplete="off" value="1" />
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
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-1">
                      @for ($i = 0; $i < 24; $i++) <tr>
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
                          <td>
                            <input type="hidden" class="bbtud 0" id="{{ $i }}" name="days[0][details][{{ $i }}][total]" data-days="0" data-hours="{{$i}}" value="{{$lngNomination->days[0]->details[$i]->total}}" />
                            <span class="bbtud-text" data-days="0" data-hours="{{$i}}">{{$lngNomination->days[0]->details[$i]->total}}</span>
                            <input type="hidden" class="pli 0" id="{{$i}}" name="days[0][details][{{$i}}][pli_availability]" placeholder="0.00" autocomplete="off" data-days="0" data-hours="{{$i}}" value="{{$lngNomination->days[0]->details[$i]->pli_availability}}" />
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
  <footer class="text-center text-white" style="background-color: white">
    <div class="d-flex justify-content-end text-center p-3">
      <button type="submit" class="btn btn-primary" id="submitForm">Lanjut</button>
    </div>
    </form>
  </footer>
</div>
@endsection

@section('javascript')
<script type="text/javascript">

  moment.locale('id');

  const picker = $(".flatpickr").flatpickr({
      enableTime: true,
      dateFormat: "Y-m-d H:i",
      minDate: moment().format('YYYY-MM-DD HH:mm')
  });

  function sendRevision() {
    const test = $('#isRevisionFlow').val(true)

    $("#storeLngNomination").submit()
  }

  function submitStoreLngNomination() {
    $("#storeLngNomination").submit()
  }

  $('#nomination_date').change(function() {
    console.log("this nomination date", this.value)
  });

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
</script>
@endsection