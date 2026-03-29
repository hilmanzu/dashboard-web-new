@extends('email.layout.email')
@section('content')
    <p class="greeting">Yth Bapak/Ibu {{$receiver}},</p>
    <p>
        1 Keluhan Pelanggan dari Perusahaan <span class="highlight">{{$nama_perusahaan}}</span> telah ditindaklanjuti oleh <span class="highlight">Divisi {{$division}}</span>.
        Untuk melihat keluhan tersebut, silahkan membuka Aplikasi Digitalisasi Sistem Komersial (TBC) di tautan.
    </p>
    <p class="highlight">
        [<a href="{{$keluhan_url}}">{{$keluhan_url}}</a>]
    </p>
    <p>
        Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
    </p>
    <p class="regard">PT PGN LNG Indonesia,</p>
@endsection
