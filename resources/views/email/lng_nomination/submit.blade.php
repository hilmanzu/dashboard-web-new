@extends('email.layout.email')
@section('content')
    <p class="greeting">Dear PT PGN LNG Indonesia,</p>
    <p>
        Please find attached file of <span class="bolder">PGN Daily Nomination {{$revision ?? ''}}</span> Form for
        <span
            class="highlight">{{$day}}</span>. For detailed information of the LNG Nomintion, please access <span
            class="bolder">Aplikasi Digitalisasi Sistem Komersial (TBCC)</span>, link acttached below.
    </p>
    <p class="highlight">
        [<a href="{{$module_link}}">{{$module_link}}</a>]
    </p>
    <p>
        Thank you for your kind attention
    </p>
    <br/>
    <br/>
    <ul style="list-style: none; padding: 0">
        <li><p class="other-highlight">{{ $user_full_name }}</p></li>
        <li>---------------------------------------</li>
        <li>Gas Planning and System Operation</li>
        <li> Gas and LNG System Management</li>
        <li><br/></li>
        <li><span class="bolder"> PT Perusahaan Gas Negara Tbk.</span></li>
        <li><span class="bolder"> Master Control Station Bojonegara</span></li>
        <li>Jl. Gunung Santri, Kp. Lelekong Ds. Teluk Terate Kec. Kramat Watu</li>
        <li> Serang - Banten</li>
        <li>Phone : 0254-5751500</li>
        <li>Mobile/Whatsapp : 0811-1607-262</li>
        <li> Mobile/Whatsapp : 0811-1607-262</li>
        <li> email 1 : PGN.Gas.Control.TSJ@pertamina.com</li>
        <li> email 2 : gas.control.tsj@gmail.com</li>
    </ul>
@endsection
