@extends('email.layout.email')
@section('content')
    <div class="content">
        <div class="content-text">
            <p class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</p>
            <p>
                Terdapat 1 dokumen dengan Judul Dokumen <span class="highlight">{{$doc_name}}</span> yang akan berakhir
                pada
                <span class="highlight">{{$remaining_time}}</span>.
                Untuk melihat dokumen tersebut, silahkan membuka Aplikasi Digitalisasi Sistem Komersial (TBC) di tautan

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
