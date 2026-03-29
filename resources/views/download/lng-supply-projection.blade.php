<table>
  <tr>
    <td>No. Kargo</td>
    <td>{{$LNGSupplyProjection->cargo_number}}</td>
  </tr>
  <tr>
    <td>Waktu Tersisa</td>
    <td>3 Hari</td>
  </tr>
  <tr>
    <td>Perkiraan Waktu Keberangkatan</td>
    <td>{{$LNGSupplyProjection->est_departure}}</td>
  </tr>
  <tr>
    <td>Perkiraan Waktu Kedatangan</td>
    <td>{{$LNGSupplyProjection->est_arrival}}</td>
  </tr>
  <tr>
    <td>Pemilik Kargo</td>
    <td>{{$LNGSupplyProjection->cargo_owner}}</td>
  </tr>
  <tr>
    <td>Sumber LNG</td>
    <td>{{$LNGSupplyProjection->lng_source}}</td>
  </tr>
  <tr>
    <td>Pengangkut LNG</td>
    <td>{{$LNGSupplyProjection->lng_carrier}}</td>
  </tr>
  <tr>
    <td>Terminal</td>
    <td>{{$LNGSupplyProjection->terminal}}</td>
  </tr>
  <tr>
    <td>Nominasi LNG</td>
    <td>{{$LNGSupplyProjection->lng_nominated}}</td>
  </tr>
  <tr>
    <td>Realisasi Pasokan</td>
    <td>{{$LNGSupplyProjection->realization}}</td>
  </tr>
  <tr>
    <td>Status Administrasi</td>
    <td>{{$LNGSupplyProjection->administration_status}}</td>
  </tr>
  <tr>
    <td>Status Operasional</td>
    <td>{{$LNGSupplyProjection->operational_status}}</td>
  </tr>
</table>