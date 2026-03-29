@extends('email.layout.email')
@section('content')
    <div class="content">
        <div class="content-text">
            <p class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
            <p>
                Terdapat 1 Keluhan Pelanggan dari Perusahaan <span class="highlight">{{$client_name}}</span> untuk dapat
                ditindaklanjuti dalam <span class="highlight">
                    Jangka waktu {{ $day }} Hari.
                </span> Untuk melihat keluhan tersebut, silahkan membuka
                Aplikasi Digitalisasi Sistem Komersial (TBC) di tautan.

            </p>
            <p class="highlight">
                [<a href="{{$module_link}}">{{$module_link}}</a>]
            </p>
            <p>
                Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
            </p>
            <p class="regard">PT PGN LNG Indonesia,</p>

        </div>
    </div>
@endsection
