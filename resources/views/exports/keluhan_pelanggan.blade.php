<style>
  table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    vertical-align: top
  }
  table.no-border,table.no-border th,table.no-border td {
    border: none;
  }
</style>
<table style="width: 100%" >
  <tr>
    <td>No. {{$keluhan->no_keluhan}}</td>
    <td style="text-align: right">No: PO-0040/0.COM/2016</td>
  </tr>
  <tr>
    <td colspan="2" style="text-align: center; height: 24px">
      FORMULIR PENANGANAN KELUHAN PELANGGAN
    </td>
  </tr>
  <tr>
    <td style="vertical-align: top; width: 50%;table-layout: fixed;" >
      <table class="no-border">
        <tr>
          <td>Nama Perusahaan</td>
          <td>:</td>
          <td>{{$keluhan->nama_perusahaan}}</td>
        </tr>
        <?php $additional = json_decode($keluhan->additional_info) ?>
        @if(!is_null($additional))
          @foreach($additional as $key => $value)
            <tr>
              <td>{{ucwords(str_replace("_", " ", $key))}}</td>
              <td>:</td>
              <td>{{$value}}</td>
            </tr>
          @endforeach
        @endif
        <tr>
          <td>Email</td>
          <td>:</td>
          <td>{{$keluhan->email}}</td>
        </tr>
      </table>
    </td>
    <td style="vertical-align: top">
      <table class="no-border">
        <tr>
          <td>Diterima Oleh</td>
          <td>:</td>
          <td>Divisi {{!is_null($keluhan->divisi_terkait_id) ? $keluhan->divisi_terkait->name : "-"}}</td>
        </tr>
        <tr>
          <td>Tanggal Penerimaan</td>
          <td>:</td>
          <td>{{date('d F Y', strtotime($keluhan->tanggal_penerimaan))}}</td>
        </tr>
        <tr>
          <td>Penanggung Jawab</td>
          <td>:</td>
          <td>Divisi {{!is_null($keluhan->penanggung_jawab_id) ? $keluhan->penanggung_jawab->name : "-"}}</td>
        </tr>
        <tr>
          <td>Tanggal Penyelesaian</td>
          <td>:</td>
          <td>{{!is_null($keluhan->penyelesaian) ? date('d F Y', strtotime($keluhan->penyelesaian)) : '-'}}</td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="height: 18px"></td>
  </tr>
  <tr>
    <td colspan="2" style="height: 260px;vertical-align: top">
      <p>Deskripsi Keluhan :</p>
      <p>{{$keluhan->rincian}}</p>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="height: 260px;vertical-align: top">
      <p>Tindakan Perbaikan :</p>
      <p>{{$keluhan->tindakan_perbaikan}}</p>
    </td>
  </tr>
  <?php $additional_internal = json_decode($keluhan->additional_info_penanganan) ?>
  @if(!is_null($additional_internal))
    @foreach($additional_internal as $key => $value)
      <tr>
        <td colspan="2">
          <p>{{ucwords(str_replace("_", " ", $key))}} :</p>
          <p>{{$value}}</p>
        </td>
      </tr>
    @endforeach
  @endif
  <tr>
    <td>
      <table class="no-border" style="margin: 0 auto;">
        <tr><td style="text-align: center">Departemen Terkait</td></tr>
        @if($keluhan->status == 2 || $keluhan->status == 3)
          <tr>
            <td style="height: 150px;vertical-align: middle;text-align: center">
              @if(!is_null($divisi_terkait))
                <img src="{{asset($ttd_divisi_terkait)}}" style="width: 25%">
              @endif
            </td>
          </tr>
        @else
          <tr>
            <td style="height: 150px;vertical-align: top"></td>
          </tr>
        @endif
          <tr>
            <td style="text-align: center">({{$divisi_terkait ? $divisi_terkait->name : "..................."}})</td>
          </tr>
      </table>
    </td>
    <td>
      <table class="no-border" style="margin: 0 auto;">
        <tr><td style="text-align: center">Penanggung Jawab</td></tr>
        @if($keluhan->status == 3)
          <tr>
            <td style="height: 150px;vertical-align: middle;text-align: center">
              <img src="{{asset($ttd_penanggung_jawab)}}" style="width: 25%">
            </td>
          </tr>
        @else
          <tr>
            <td style="height: 150px;vertical-align: top"></td>
          </tr>
        @endif
        <tr><td style="text-align: center">({{$penanggung_jawab ? $penanggung_jawab->name : "..................."}})</td></tr>
      </table>
    </td>
  </tr>
</table>
