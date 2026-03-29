<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'survey_responses';   

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function surveyResponseConfirmation()
    {
        return $this->hasOne(SurveyResponseConfirmation::class);
    }

    public function surveyResponseCustomerDetail()
    {
        return $this->hasMany(SurveyResponseCustomerDetail::class);
    }
    
    public function surveyResponseQuestion()
    {
        return $this->hasMany(SurveyResponseQuestion::class);
    }

    public static function getSummary($year,  $semester = null, $surveyName = null)
    {
        $query = SurveyResponse::where('year', $year);
        
        if ($semester != null) {
            $query->where('semester', $semester);
        }

        if ($surveyName != null) {
            $query->where('survey_name', $surveyName);
        }

        $responses = $query->get();
        $score = 0;
        $questionCount = 0;
        $mean = 0;
        
        foreach ($responses as $resp) {
            foreach($resp->surveyResponseQuestion as $rsq) {
                foreach($rsq->surveyResponseQuestionDetail as $rsqd) {
                    foreach($rsqd->surveyResponseQuestionList as $rsql) {
                        $questionCount++;
                        $score = $score + $rsql->value;
                    }
                }
            }
        }
        if ($questionCount > 0) {
            $mean = round($score / $questionCount, 2);
        }
       
        return $mean;
    }

    public static function getBreakdownAnswered($year, $semester, $surveyName)
    {
       
       
        $surveyResponseUsers = SurveyResponse::select('user_id')->distinct()->get();
        $totalBreakdown = [];

	foreach ($surveyResponseUsers as $user) {
            $userData = [];
            $surveyResponse = SurveyResponse::where('user_id', $user->user_id)
                                            ->where('survey_name', $surveyName)
                                            ->where('year', $year)
                                            ->where('semester', $semester)
                                            ->get();
            
            foreach ($surveyResponse as $keyR => $response) {
                $totalScore = 0;
                $countQuestion = 0;
                $average = 0;
                foreach($response->surveyResponseQuestion as $keyRQ => $responseQuestion) {
                    foreach($responseQuestion->surveyResponseQuestionDetail as $keyRQD => $responseQuestionDetail) {
                        foreach($responseQuestionDetail->surveyResponseQuestionList as $keyRQL => $responseQuestionList) {
                        //    $criteria = ($keyRQD+1).".".($keyRQL+1);
                           $criteria = strtoupper(range('A', 'Z')[$keyRQ+1]).'.'.($keyRQD+1).'.'.($keyRQL+1);
                           $userData[$criteria] = $responseQuestionList->value;
                           $totalScore = $totalScore + $responseQuestionList->value;
                           $countQuestion++;
                        }
                    }
                }
                ksort($userData);
               
                $average = round($totalScore / $countQuestion, 2);
                $userData['average'] = $average;
                $userData['FORM'] = "<a href='/survey/generate-answered-survey/".$response->id."' > Download </a>";
                $key = $response->user->userInfo->getExternalAttributes()->department.'-'.($keyR+1);
                $totalBreakdown[$key] = $userData;
            }
            // dd($surveyResponse->toArray());
            // dd($totalBreakdown);
            
        }

        $tempObject = [];
        foreach($totalBreakdown as $keyBreakdown => $rowBreakdown) {
            foreach($rowBreakdown as $key => $row) {
                if (!isset( $tempObject[$key])) {
                    $tempObject[$key] = 0;
                } 
                
                
                if ($key == 'FORM') {
                    $tempObject[$key] = null;
                } else {
                    $tempObject[$key] = $tempObject[$key] + $row;
                }
            }
        }
        
        foreach($tempObject as $key => $row) {
            if ($key == 'FORM') {
                $tempObject[$key] = null;
            }else {
                $tempObject[$key] = round($tempObject[$key] / count($totalBreakdown), 2); 
            }
        }
        $totalBreakdown['total'] = $tempObject;


        $tempObject = [];
        $surveyConf = SurveyConfig::where('year', $year)->first();
        $targetScore = !is_null($surveyConf) ? $surveyConf->target_value : 0;

        foreach($totalBreakdown['total']  as $keyBreakdown => $rowBreakdown) {
            // foreach($rowBreakdown as $key => $row) {
                if (!isset( $tempObject[$keyBreakdown])) {
                    $tempObject[$keyBreakdown] = 0;
                } 
                $tempObject[$keyBreakdown] = $rowBreakdown;
            // }
        }
        // dd($tempObject);
        foreach($tempObject as $key => $row) {
            if ((float)$tempObject[$key] > (float)$targetScore) {
                $tempObject[$key] = true;
            } else {
                $tempObject[$key] = false;
            }

            if ($key == 'FORM') {
                $tempObject[$key] = null;
            }
        }
        $totalBreakdown['target'] = $tempObject;


        // dd($surveyName, $totalBreakdown, $targetScore);
        
        return $totalBreakdown;

    }

}
