@extends('email.layout.email')
@section('content')
    <b class="greeting" style="font-weight: bolder">Yth Bapak/Ibu {{ $recipient_name }},</b>
    <p>
        Sehubungan akan berakhirnya masa berlaku <span style="font-weight: bolder"> Dokumen Acuan Kerja </span> dengan nama
        <span style="font-weight: bolder"> {{ $wrd_name }} </span>. Mohon
        bantuan dan kerja sama Bapak/Ibu beserta Tim untuk memperbaharui <span style="font-weight: bolder"> Dokumen Acuan
            Kerja </span> yang akan berakhir pada tanggal
        <span style="font-weight: bolder">{{ \Carbon\Carbon::parse($end_date)->translatedFormat('d F Y') }}</span>.
    </p>

    <p class="highlight" style="color: #00A6BA; font-weight: bold">
        Untuk melakukan pembaharuan <span style="font-weight: bolder"> Dokumen Acuan Kerja </span>, silahkan membuka <span
            style="font-weight: bolder">Aplikasi Dashboard PGN
            LNG</span> di tautan
        [<a href="{{ $module_link }}" style="font-weight: bolder">Link Modul Dokumen Acuan Kerja</a>].

    </p>
    <p>
        Jika ada yang perlu ditanyakan lebih lanjut, dapat menghubungi <span style="font-weight: bolder">Irene di
            085719282238</span>.
    </p>
    <p>
        <i>Your satisfaction is a key success for us because PGN LNG born to make it happen.</i>
        Terima kasih atas perhatian dan kerjasamanya.
    </p>
    <p style="font-weight: bolder">PT PGN LNG Indonesia</p>
@endsection
