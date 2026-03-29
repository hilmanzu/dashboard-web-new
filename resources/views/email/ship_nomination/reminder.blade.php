@extends('email.layout.email')
@section('content')
<p class="greeting">Yth Bapak/Ibu Pekerja {{$companyName}},</p>
<p>
    Terdapat adanya rencana pengapalan ke {{$terminal}} dengan kargo milik {{$cargoOwner}} pada <b>Tanggal</b> {{$etd}}, bersama ini kami sampaikan untuk dapat melakukan pengisian Form Ship Nomination tersebut melalui <b>Aplikasi Digitalisasi Sistem Komersial (TBC)</b> di tautan
</p>
<p class="highlight">
    [<a href="{{$moduleLink}}">{{$moduleLink}}</a>]
</p>
<p>
    <b>Sesuai dengan SOP, nominasi diharapkan diterima selambatnya 30 hari sebelum tanggal penyandaran LNG Carrier.</b>
</p>
<p>
    Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
</p>
<p class="regard">PT PGN LNG Indonesia,</p>
@endsection