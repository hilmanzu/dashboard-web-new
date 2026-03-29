<table>

  <tr><td></td></tr>
  <tr><td>{{$surveyName}}</td></tr>
  <tr><td></td></tr>

  <tr>
    <td style="text-align: center; vertical-align: middle" rowspan="4">Criteria</td>
    <td style="text-align: center; vertical-align: middle" colspan="6">Nilai</td>
  </tr>
  <tr>
    <td style="text-align: center; vertical-align: middle" colspan="6">
      &nbsp;{{$year}}
    </td>
  </tr>
  <tr>
    <td style="text-align: center; vertical-align: middle" colspan="6">Semester {{$semester == 1 ? 'I' : 'II'}}</td>
  </tr>
  <tr>
    @foreach($data['breakdownAnswer'] as $key => $breakdown)
      <td style="text-align: center; vertical-align: middle; width:200px;">{!! $key !!}</td>
    @endforeach
  </tr>
  @foreach($data['results'] as $keyResult => $result)
  <tr>
      <td>{{$result['criteria']}}</td>
      @foreach($data['breakdownAnswer'] as $key => $breakdown)
        @if($key == strtolower('target'))
          @if((int)$breakdown[$result['criteria']])
            <td style="text-align: center; vertical-align: middle; width:150px;">Tercapai</td>
          @else
            <td style="text-align: center; vertical-align: middle; width:150px;">Tidak Tercapai</td>
          @endif
        @else
          <td>{{isset($breakdown[$result['criteria']]) ? $breakdown[$result['criteria']] : ''}}</td>
        @endif
      @endforeach
  </tr>
  @endforeach
  <tr>
    <td>Score</td>
    @foreach($data['breakdownAnswer'] as $key => $breakdown)
    @if($key == strtolower('target'))
          @if((int)$breakdown['average'])
            <td style="text-align: center; vertical-align: middle; width:150px;">Tercapai</td>
          @else
            <td style="text-align: center; vertical-align: middle; width:150px;">Tidak Tercapai</td>
          @endif
        @else
          <td>{{isset($breakdown['average']) ? $breakdown['average'] : ''}}</td>
        @endif
      {{-- <td>{{isset($breakdown['average']) ? $breakdown['average'] : ''}}</td> --}}
    @endforeach
  </tr>
</table>
