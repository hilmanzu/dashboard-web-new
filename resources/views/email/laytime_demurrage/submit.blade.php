@extends('email.layout.email')
@section('content')
<p style='font-weight: bold'>Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
<p>
  Berikut diinformasikan bahwa untuk kegiatan <span style="color: #00A6BA; font-weight: bold">STS {{$companyName}}</span>
  @if ($isDemurrage == 1)
    <span style="font-weight: bold">melebihi waktu allowed laytime yang telah disepakati (Demurrage)</span> 
  @else
    <span style="color: #00A6BA; font-weight: bold">tidak melebihi waktu allowed laytime yang telah disepakati (Tidak Demurrage)</span> 
  @endif
dimana realisasi laytime adalah <span style="color: #00A6BA; font-weight: bold">{{$realization_time}} jam</span> dengan allowed laytime
  <span style='color: #00A6BA; font-weight: bold'>{{$allowed_time}} jam</span>. Perlu adanya tindak lanjut akan hal tersebut. Detail perhitungan dilihat dengan membuka <span style="font-weight: bold">Aplikasi Digitalisasi Sistem Komersial (TBC) di tautan : </span>

</p>
<p class="highlight" style="color: #00A6BA; font-weight: bold">
  [<a href="{{$module_link}}">Link Modul Laytime dan Demurrage</a>]
</p>
<p>
  Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
</p>
<p style='font-weight: bold'>PT PGN LNG Indonesia,</p>
@endsection