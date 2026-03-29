@extends('email.layout.email')
@section('content')
    <p class="greeting">Dear Master,</p>
    <p>
        Here we inform you <span class="bolder">PGN Daily Nomination {{$revision ?? ''}}</span> Form for
        <span
            class="highlight">{{$day}}</span>. Details as described in attached document.
    </p>
    <p class="highlight">
        [<a href="{{$module_link}}">{{$module_link}}</a>]
    </p>
    <p>
        Thank you
    </p>
    <br/>
    <br/>
    <ul style="list-style: none; padding: 0">
        <li>Regards,</li>
        <li><p class="other-highlight">{{ $user_full_name }}</p></li>
        <li><br/></li>
        <li><span class="bolder"> Gas Control & Operation Onshore Receiving Facility
</span></li>
        <li><span class="bolder">PT. PGN LNG INDONESIA (PLI) | ORF - Lampung</span></li>
        <li>Ds. Sriminosari-Labuhan Maringgai-Lampung Timur (Station LBM)</li>
        <li> phone: +62 811.7274.440</li>

    </ul>
@endsection
