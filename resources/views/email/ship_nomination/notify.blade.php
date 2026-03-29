@extends('email.layout.email')
@section('content')
    <div class="content">
        <div class="content-text">
            <p class="greeting">Yth Bapak/Ibu <span class="highlight"> {{$client_name}},</span></p>
            <p>
                Terdapat adanya rencana pengapalan ke <span class="highlight">{{$terminal}}</span> dengan Kargo milik
                <span class="higlight">{{$client_name}}</span> pada <span style="font-weight: 700"> Tanggal </span>
                <span class="highlight">{{$day}}}</span>,bersama ini kami sampaikan untuk dapat melakukan pengisian Form
                Ship Nomination tersebut melalui
                <span style="font-weight: 700"> Aplikasi Digitalisasi Sistem Komersial (TBC) </span> di tautan:

            </p>
            <p class="highlight">
                [<a href="{{$module_link}}">{{$module_link}}</a>]
            </p>
            <p style="font-weight: 700;font-style: italic">
                Sesuai dengan SOP, nominasi diharapkan diterima selambat - lambatnya 30 hari sebelum tanggal penyandaran
                LNG Carrier
            </p>
            <p>
                Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
            </p>
            <p class="regard">PT PGN LNG Indonesia,</p>

        </div>
    </div>
@endsection
