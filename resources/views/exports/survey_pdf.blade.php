<style>
    td {
        border: 1px solid black;
    }
</style>


<img style="" src="images/Logo.jpg" />



<!-- TITLE -->

<div style="margin-bottom: 30px; text-align:center;font-weight:bold;font-size:10pt">
    <span>Customer Satisfaction Evaluation Form</span>
    <br>
    <span>{{ $surveyResponse->survey_name }}</span>
    <br>
    <span>PT PGN LNG Indonesia</span>
</div>

<!-- CUSTOMER -->
<table style="margin-bottom: 30px; font-size: 9pt">
    <tr>
        <td colspan="10" style="font-weight:bold">A. CUSTOMER DATA</td>
    </tr>
    @foreach ($surveyResponse->surveyResponseCustomerDetail as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td style="width:200px">{{ $row->survey_customer_detail_text }}</td>
            {{-- @if ($row->survey_customer_detail_text_type == 2) --}}
            {{-- <td style="font-size:7pt;width:300px" colspan="8">{{$row->value}}</td> --}}
            {{-- @else --}}
            <td style="width:300px" colspan="8">{{ $row->value }}</td>
            {{-- @endif  --}}
        </tr>
    @endforeach
</table>

<!-- QUESTION  -->
@foreach ($surveyResponse->surveyResponseQuestion as $keyQuestion => $question)
    <table style="margin-bottom: 30px; font-size: 9pt; width:100%">
        <tbody>
            <tr>
                <td colspan="10" style="font-weight:bold">
                    {{ strtoupper(range('A', 'Z')[$keyQuestion + 1]) }}.{{ strtoupper($question->survey_question_name) }}
                </td>
            </tr>
            <tr>
                <td colspan="10">Please fill Tick Sign (✔︎) in tde box provided according to your choice</td>
            </tr>
            <tr>
                <td rowspan="2" style="text-align: center; vertical-align: middle;">No</td>
                <td rowspan="2" colspan="4" style="text-align: center; vertical-align: middle;">ASSESSMENT
                    CRITERIA</td>
                <td colspan="5" style="text-align: center; vertical-align: middle;">LEVEL OF SATISFACTION</td>
            </tr>
            <tr>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">1 <br>(Unsatisfied)
                </td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">2 <br>(Less Satisfied)
                </td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">3 <br>(Quite Satisfied)
                </td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">4 <br>(Satisfied)</td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">5 <br>(Very Satisfied)
                </td>
            </tr>

            @foreach ($question->surveyResponseQuestionDetail as $keyQuestionDetail => $questionDetail)
                <!-- QUESTION DETAIL -->
                <tr>
                    <td colspan="10"><b>{{ strtoupper($questionDetail->survey_question_detail_name) }}</b></td>
                </tr>
                @foreach ($questionDetail->surveyResponseQuestionList as $keyQuestionList => $questionList)
                    @php($answerValue = $questionList->value)
                    {{-- @php($answerValue = $answerList[$questionList->id])  --}}
                    <tr>
                        <td>{{ $keyQuestionDetail + 1 }}.{{ $keyQuestionList + 1 }}</td>
                        <td style="width:250px;font-size:9pt" colspan="4">
                            {{ $questionList->survey_question_lists_text }}</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">
                            @if (intval($answerValue) == 1)
                                ✔︎
                            @endif
                        </td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">
                            @if (intval($answerValue) == 2)
                                ✔︎
                            @endif
                        </td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">
                            @if (intval($answerValue) == 3)
                                ✔︎
                            @endif
                        </td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">
                            @if (intval($answerValue) == 4)
                                ✔︎
                            @endif
                        </td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">
                            @if (intval($answerValue) == 5)
                                ✔︎
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endforeach

<table style="margin-bottom: 30px; font-size: 9pt; width:100%">
    <tr>
        <td colspan="10"> Your Note </td>
    </tr>
    <tr>
        <td colspan="10" style="vertical-align: top;text-align: left;font-size:9pt;font-style:italic; height:50px">
            {{ $requestData['notes'] }}
        </td>
    </tr>
</table>





<div>
    <span style="font-size: 7pt;"> Note : we are highly appreciated it if you not received any gifts from PGN LNG
        Indonesia personnel to obtain the objectivity of this customer satisfaction survey result </span>
    <p><span>Accessor.</span></p>

    @if(!empty($base64Image ?? null))
        <img
        width="100px"
        height="100px"
        src="{{ $base64Image }}"
    />
    @elseif(isset($requestData['signature_image']))
        <img
        width="100px"
        height="100px"
        src="storage/survey/{{$requestData['signature_image']}}"
    />
    @else
    <br>
    <br>
    <br>
    <br>
    @endif

    <br>
    <br>
    <br>
    <span>Name : {{ $requestData['accessor_name'] }} </span>
    <br>
    <span>Position : {{ $requestData['accessor_duty'] }}</span>
</div>
