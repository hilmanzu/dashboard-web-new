@extends('email.layout.email')
@section('content')

    <b class="greeting">Yth Bapak/Ibu Pekerja PT PGN LNG Indonesia,</b>
    <p>
        Terdapat {{$total_document}} dokumen dengan Judul Dokumen <span class="highlight" style="color: #00A6BA">{{$doc_name}}</span> yang akan berakhir
        pada
        <span style="color: #00A6BA; font-weight: bold" class="highlight">{{$remaining_time}} ({{$monthsFromNow}} Bulan dari sekarang)</span>.
        Untuk melihat dokumen tersebut, silahkan membuka <b>Aplikasi Digitalisasi Sistem Komersial (TBC)</b> di tautan
    </p>

    <p class="highlight" style="color: #00A6BA; font-weight: bold">
        [<a href="{{$module_link}}">Link Module Administrasi Kontrak</a>]
    </p>
    <p>
        Demikian disampaikan, atas perhatiannya diucapkan terima kasih.
    </p>
    <p style="font-weight: bolder">PT PGN LNG Indonesia,</p>

@endsection
