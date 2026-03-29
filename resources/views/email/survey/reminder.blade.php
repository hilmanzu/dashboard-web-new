@extends('email.layout.email')
@section('content')
    <b class="greeting" style="font-weight: bolder">Yth Bapak/Ibu {{ $recipient_name }},</b>
    <p>
        Sehubungan akan berakhirnya <span style="font-weight: bolder">Semester {{ $current_semester }} Tahun
            {{ $current_year }}</span>, PT PGN LNG Indonesia
        menyampaikan Survey Kepuasan Pelanggan untuk <span style="font-weight: bolder">
            Periode {{ $current_semester == 1 ? 'Januari - Juni' : 'Juli - Desember' }} {{ $current_year }} </span>. Mohon
        bantuan
        dan
        kerja sama Bapak/Ibu beserta Tim <span style="font-weight: bolder">{{ $recipient_name }}</span> untuk
        mengisi Form terlampir sebagai feedback untuk PGN LNG terkait pelayanan dalam <span
            style="font-weight: bolder">{{ $survey_name }}</span> per
        <span style="font-weight: bolder">{{ $current_semester == 1 ? '30 Juni' : '31 Desember' }}
            {{ $current_year }}</span>, dan diharapkan minimal 2 (dua) partisipan dapat berpartisipasi dalam mengisi survey
        tersebut.
        Form diharapkan
        dapat kembali pada <span style="font-weight: bolder">5
            {{ $current_semester == 1 ? 'Juli ' . $current_year : 'Januari ' . ($current_year + 1) }}</span>.
    </p>

    <p class="highlight" style="color: #00A6BA; font-weight: bold">
        Untuk melakukan pengisian survey tersebut, silahkan membuka <span style="font-weight: bolder">Aplikasi Dashboard PGN
            LNG</span> di tautan
        [<a href="{{ $module_link }}" style="font-weight: bolder">Link Modul Survey Kepuasan Pelanggan</a>].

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
