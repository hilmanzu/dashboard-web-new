@extends('email.layout.email')
@section('content')
    <div class="content">
        <div class="content-text">
            <p class="greeting">Yth.Bapak/Ibu <span style="font-weight: 700; color:#242745"> {{$team_name}}</span>,
            </p>
            <p>
                Sehubungan akan berakhirnya <span style="font-weight: 700">Semester 1 Tahun</span> 
                <span style="font-weight:700;color:#00CFE8">{{$year}}</span>
                    , PT PGN LNG Indonesia menyampaikan Survey Kepuasan Pelanggan untuk 
                    <span style="font-weight: 700">Periode Januari – Juni </span> <span style="font-weight:700;color:#00CFE8">{{$year}}</span>. 
                    Mohon bantuan dan kerja sama Bapak/Ibu beserta Tim 
                <span style="font-weight:700;color:#00CFE8">{{$team_name}} </span> untuk mengisi Form terlampir sebagai feedback untuk PGN LNG terkait pelayanan
                dalam <span style="font-weight:700;color:#00CFE8"> {{$module}}</span> per <span style="font-weight: 700">30 Juni  <span
                        style="font-weight:700;color:#00CFE8">{{$year}}</span></span>, dan diharapkan minimal 2
                (dua) partisipan dapat
                berpartisipasi dalam mengisi survey tersebut. Form diharapkan dapat kembali pada <span
                    style="font-weight: 700"> 10 Juli <span
                    style="font-weight:700;color:#00CFE8">{{$year}}</span></span>.
            
            </p>

            <p>
                Untuk melakukan pengisian survey tersebut, silahkan membuka <span style="font-weight: 700">Aplikasi Digitalisasi Sistem Komersial (TBC)</span>
                di tautan :
            <br>
            <span style="font-weight:700;color:#00CFE8"> 
                    [<a href="{{$module_link}}">Link Modul Survey Kepuasan Pelanggan</a>]
            </span>.
            </p>
            
            <p>
                Jika ada yang perlu ditanyakan lebih lanjut, dapat menghubungi 
                <span style="font-weight: 700; color:#242745">Irene di 085719282238.</span>
            </p>

            <p><i>Your satisfaction is a key success for us because PGN LNG born to make it happen.</i></p>
            <p>Terima kasih atas perhatian dan kerjasamanya.</p>
          
            <span style="font-weight:700;color">
                <p>PT PGN LNG Indonesia</p>
            </span>

        </div>
    </div>
@endsection
