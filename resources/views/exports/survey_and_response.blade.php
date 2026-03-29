 
<!-- LOGO -->

<table>
    <tr>
        <td></td>
        <td>
            <img style="height:100px;width:100px" src="images/Logo.jpg"/>
        </td>
    </tr>
</table>


 <!-- TITLE -->
 <table>
    <tr>
        <td colspan="10" style="font-weight:bold; text-align: center; vertical-align: middle;">Customer Satisfaction Evaluation Form</td>
    </tr>
    <tr>
        <td colspan="10" style="font-weight:bold; text-align: center; vertical-align: middle;">{{$surveyResponse->survey->name}}</td>
    </tr>
    <tr>
        <td colspan="10" style="font-weight:bold; text-align: center; vertical-align: middle;">PT PGN LNG Indonesia</td>
    </tr>
 </table>
 
 <!-- CUSTOMER -->
 <table>
    <thead>
    <tr>
        <th colspan="10" style="font-weight:bold">A. CUSTOMER DATA</th>
    </tr>
    </thead>
    <tbody>
        @foreach($surveyResponse->surveyResponseCustomerDetail as $key => $row)
            <tr>
                <td style="width:30px">{{$key+1}}</td>
                <td style="width:150px">{{$row->surveyCustomerDetail->text}}</td>
                @if($row->surveyCustomerDetail->type == 2)
                    <td style="font-size:7pt" colspan="8">{{$row->value}}</td>
                @else
                    <td colspan="8">{{$row->value}}</td>
                @endif
               
            </tr>
        @endforeach
    </tbody>
</table>

<!-- QUESTION  -->
@foreach($surveyResponse->survey->surveyQuestion as $keyQuestion => $question)
    <table>
        <tbody>
            <tr>
                <td colspan="10" style="font-weight:bold">{{strtoupper(range('A', 'Z')[$keyQuestion+1])}}.{{strtoupper($question->name)}}</td>
            </tr>
            <tr>
                <td colspan="10">Please fill Tick Sign (✔︎) in tde box provided according to your choice</td>
            </tr>
            <tr>
                <td rowspan="2" style="text-align: center; vertical-align: middle;">No</td>
                <td rowspan="2" colspan="4" style="text-align: center; vertical-align: middle;">ASSESSMENT CRITERIA</td>
                <td colspan="5" style="text-align: center; vertical-align: middle;">LEVEL OF SATISFACTION</td>
            </tr>
            <tr>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">1 (Unsatisfied)</td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">2 (Less Satisfied)</td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">3 (Quite Satisfied)</td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">4 (Satisfied)</td>
                <td style="font-size:7pt;width:75px;text-align: center; vertical-align: middle;">5 (Very Satisfied)</td>
            </tr>

            @foreach($question->surveyQuestionDetail as $keyQuestionDetail => $questionDetail)
                <!-- QUESTION DETAIL -->
                <tr>
                    <td colspan="10">{{strtoupper($questionDetail->name)}}</td>
                </tr>
                @foreach($questionDetail->surveyQuestionList as $keyQuestionList => $questionList)
                {{-- @foreach($surveyResponse->surveyResponseQuestionList as $keyQuestionList => $questionList) --}}
                    @php ($answerValue = $questionList->surveyQuestionDetail->surveyQuestion->survey->surveyResponse->surveyResponseQuestionList()->where('survey_question_list_id', $questionList->id)->first()->value)
                    <tr>
                        <td>{{$keyQuestionDetail+1}}.{{$keyQuestionList+1}}</td>
                        <td style="width:250px;font-size:9pt" colspan="4">{{$questionList->text}}</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">@if(intval($answerValue) == 1) ✔︎ @endif</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">@if(intval($answerValue) == 2) ✔︎ @endif</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">@if(intval($answerValue) == 3) ✔︎ @endif</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">@if(intval($answerValue) == 4) ✔︎ @endif</td>
                        <td style="font-size:9pt;text-align: center; vertical-align: middle;">@if(intval($answerValue) == 5) ✔︎ @endif</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endforeach

<table>
    <tr>
        <td colspan="10"> Your Note </td>
    </tr>
    <tr>
        <td rowspan="3" colspan="10" style="vertical-align: top;text-align: left;font-size:9pt;font-style:italic"> 
            {{$requestData['notes']}}
        </td>
    </tr>
    <tr><td></td></tr>
    <tr><td></td></tr>
    <tr>
        <td colspan="10" style="font-size: 7pt;"> Note : we are highly appreciated it if you not received any gifts from PGN LNG Indonesia personnel to obtain the objectivity of this customer satisfaction survey result </td>
    </tr>

    <tr><td></td></tr>
    <tr>
        <td></td>
        <td>Accessor</td>
    </tr>
    <tr><td></td></tr>
    @if(isset($requestData['signature_image']))
        <tr
        ><td></td>
            <td>
                <img 
                width="100px"
                height="50px"
                src="storage/survey/{{$requestData['signature_image']}}"
                /> 
            </td>
        </tr>
    @else
        <tr><td></td></tr>
    @endif
    <tr><td></td></tr>
    <tr><td></td></tr>
    <tr>
        <td></td>
        <td>Name : &nbsp; &nbsp; &nbsp; {{$requestData['accessor_name']}}</td>
    </tr>
    <tr>
        <td></td>
        <td>Position : &nbsp; &nbsp; {{$requestData['accessor_duty']}}</td>
    </tr>
</table>