@extends('email.layout.email')
@section('content')
    <p class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
    <p>
        Telah menerima 1 Form Ship Nomination dari  <span class="highlight">{{$client_name}}</span> Untuk melihat
        form tersebut, silahkan membuka
        <span class="app_name">Aplikasi Digitalisasi Sistem Komersial (TBC)</span> di tautan.

    </p>
    <p class="highlight">
        [<a href="{{$module_link}}">[Link Module Ship Nomination]</a>]
    </p>
    <p>
        Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
    </p>
    <p class="regard">PT PGN LNG Indonesia,</p>
@endsection
