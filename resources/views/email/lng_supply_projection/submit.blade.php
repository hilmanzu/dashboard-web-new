@extends('email.layout.email')
@section('content')
<p class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
<p>
    Telah menerima 1 Proyeksi Pasokan dan Kebutuhan dari <span class="highlight">{{$client_name}}</span> Untuk
    melihat
    Rencana Proyeksi Pasokan dan Kebutuhan LNG tersebut, silahkan membuka <b>Aplikasi Digitalisasi Sistem Komersial (TBC)</b> di tautan
</p>
<p class="highlight">
    [<a href="{{$module_link}}">{{$module_link}}</a>]
</p>
<p>
    Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
</p>
<p class="regard">PT PGN LNG Indonesia,</p>
@endsection