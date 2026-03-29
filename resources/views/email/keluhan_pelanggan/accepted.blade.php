@extends('email.layout.email')
@section('content')
    <p class="greeting">Yth Bapak/Ibu {{$receiver}},</p>
    <p>
        Terdapat 1 Keluhan Pelanggan dari Perusahaan <span class="highlight">{{$nama_perusahaan}}</span> untuk dapat ditindaklanjuti oleh {{$user_divisi_terkait}} dalam <span class="highlight">Jangka Waktu {{$jangka_waktu}} Hari lagi</span>.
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
