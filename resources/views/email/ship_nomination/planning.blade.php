@extends('email.layout.email')
@section('content')
    <p class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
    <p>
        Berikut disampaikan Ship Nomination untuk rencana Kargo <span class="highlight">{{$client_name}}</span> pada ETA
        {{$day}} dengan menggunakan {{$ship}}. Untuk melihat form tersebut, silahkan membuka <span class="app_name"> Aplikasi
        Digitalisasi Sistem Komersial (TBC) </span> di tautan <span class="highlight">
            [<a href="{{$module_link}}">{{$module_link}}</a>]
        </span>

    </p>
    <p>
        Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
    </p>
    <p class="highlight">
        [<a href="{{$module_link}}">[Link Module Ship Nomination]</a>]
    </p>
    <p>
        Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
    </p>

    <p class="regard">
        <span class="other_highlight">Divisi Komersial</span><br/>
        PT PGN LNG Indonesia,</p>
@endsection
