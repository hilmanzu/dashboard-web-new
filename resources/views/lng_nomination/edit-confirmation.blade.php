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
          <div style="height: 12px;width: 50%;background-color: #00CFE8;border-radius: 12px"></div>
        </div>
        <div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
            <!-- Ajax Sourced Server-side -->
            <div class="card w-75">
                <div class="card-header">
                  <h3 class="card-title">Konfirmasi Nominasi</h3>
                </div>
                <div class="card-body">
                  <div class="container-fluid">
                    <div class="row">
                      <div class="col-12 p-2 col-md-4">Nomination Date</div>
                      <div class="col-12 p-2 col-md-8">{{date('d F Y H:i', strtotime($LNGNomination->nomination_date))}}</div>
                    </div>
                    <div class="row">
                      <div class="col-12 p-2 col-md-4">Effective Date & Time</div>
                      <div class="col-12 p-2 col-md-8">{{date('d F Y H:i', strtotime($LNGNomination->days[0]->operation_date))}}</div>
                    </div>
                    <div class="row">
                      <div class="col-12 p-2 col-md-4">Receipt Point</div>
                      <div class="col-12 p-2 col-md-8 border-top border  border-dark bg-secondary text-dark text-center">
                        <strong>ORF Lampung</strong>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 p-2 col-md-4"></div>
                      <div class="col-12 p-2 col-md-2 border-bottom border-start border-dark bg-secondary text-dark text-center">
                        TUA Nomination
                      </div>
                      <div class="col-12 p-2 col-md-2 border-bottom border-dark bg-secondary text-dark text-center">
                        PGN Nomination
                      </div>
                      <div class="col-12 p-2 col-md-2 border-bottom border-dark bg-secondary text-dark text-center">
                        Total Nomination
                      </div>
                      <div class="col-12 p-2 col-md-2 border-bottom border-end border-dark bg-secondary text-dark text-center">
                        PLI Availability
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 p-2 col-md-4">Nominated Quantity</div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-start border-dark ">
                        {{number_format($LNGNomination->tua_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-dark">
                        {{number_format($LNGNomination->pgn_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-dark">
                        {{number_format($LNGNomination->total_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-end border-dark ">
                        {{number_format($LNGNomination->availability_mmscfd, 2, ',', '.')}}
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 p-2 col-md-4">Total Nomination</div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-start border-dark ">
                        {{number_format($LNGNomination->tua_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-dark">
                        {{number_format($LNGNomination->pgn_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-dark">
                        {{number_format($LNGNomination->total_bbtud, 2, ',', '.')}}
                      </div>
                      <div class="col-12 p-2 col-md-2 text-center border-bottom border-end border-dark ">
                        {{number_format($LNGNomination->availability_mmscfd, 2, ',', '.')}}
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="text-center text-white" style="background-color: white">
      <form action="{{ route('lngNomination.updateConfirmation', $LNGNomination->id) }}" method="post" id="storeSupplyProjection" enctype="multipart/form-data">
        {{ method_field('PUT') }}
        @csrf
        <input type="hidden" name="isEditFlow" value="true">
        <input type="hidden" id="LNGId" class="form-control" name="LNGNominationId" value="{{$LNGNomination->id}}" />
        <div class="d-flex justify-content-end text-center p-3">
          <button type="submit" class="btn btn-primary" id="next">Kirimkan</button>
        </div>
      </form>
    </footer>
</div>
@endsection