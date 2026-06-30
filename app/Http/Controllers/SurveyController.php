<?php

namespace App\Http\Controllers;

use App\Events\SatisfactoryCustomerSurveySubmitEvent;
use App\Exports\DownloadSurveyResponseList;
use App\Exports\DownloadSurveySummary;
use App\Exports\SurveyResponse as ExportsSurveyResponse;
use App\Mail\Survey\SurveyReminder;
use App\Models\Company;
use App\Models\Survey;
use App\Models\SurveyConfig;
use App\Models\SurveyCustomer;
use App\Models\SurveyCustomerDetail;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionDetail;
use App\Models\SurveyQuestionList;
use App\Models\SurveyResponse;
use App\Models\SurveyResponseConfirmation;
use App\Models\SurveyResponseCustomerDetail;
use App\Models\SurveyResponseQuestion;
use App\Models\SurveyResponseQuestionDetail;
use App\Models\SurveyResponseQuestionList;
use App\Models\User;
use App\Models\UserInfo;
use App\Notifications\Survey\SurveyReminderNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class SurveyController extends Controller
{
  public function index(Request $request)
  {
    if ((int) Auth::user()->userInfo->type == 2) {
      return redirect()->route('survey.responseIndex');
    }

    $year = $request->has('year') ? $request->year : null;

    $targetScore = SurveyConfig::where('year', $year)->first();
    $averageScore = SurveyResponse::getSummary($year);

    $viewData = [];
    $viewData['currentYear'] = $year ?? date('Y');
    $viewData['targetScore'] = ($targetScore !== null) ? number_format((float) $targetScore->target_value, 2, '.', '') : "Undefined";
    $viewData['averageScore'] = number_format((float) $averageScore, 2, '.', '');
    $viewData['dropdownYears'] = [];

    for ($i = (int) date('Y'); $i >= (int) date('Y') - 10; $i--) {
      $viewData['dropdownYears'][] = $i;
    }

    $viewData['data'] = $this->getTableData($viewData);
    //dd($viewData);
    if ($request->ajax()) {
      return DataTables()
        ::of($viewData['data'])
        ->addColumn('criteria', function ($data) {
          $badge = $data['criteria'];
          return $badge;
        })
        ->addColumn('action', function ($data) {
          $button = "<div class='d-flex flex-row'}}><button class='view btn btn-default' year='" . $data['year'] . "' ><i class='ti ti-eye'></i></button> </div>";
          return $button;
        })
        ->rawColumns(['criteria', 'action'])
        ->make(true);
    }

    return view('survey.index', $viewData);
  }


  // public function detail(Request $request, $year)
  // {
  //   $month = date('m');
  //   if ($month < 7) {
  //     $semester = 2;
  //   } else {
  //     $semester = 1;
  //   }

  //   if ($request->has('semester')) {
  //     $semester = $request->semester;
  //   }

  //   if ($request->has('company')) {
  //     $company = $request->company;
  //   } else {
  //     $company = 'all';
  //   }

  //   $viewData['year'] = $year;
  //   $viewData['semester'] = $semester;
  //   $viewData['company'] = $company;

  //   $viewData['masterCompanies'] = Company::get();




  //   $surveyNames = SurveyResponse::select('survey_name')
  //     ->where('year', $year)
  //     ->where('semester', $semester);

  //   if ($company != "all") {
  //     $selectedSurveyNames = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($qSurvey) use ($company) {
  //       $qSurvey->whereHas('user', function ($qUser) use ($company) {
  //         $qUser->whereHas('company', function ($qCompany) use ($company) {
  //           $qCompany->where('id', $company);
  //         });
  //       });
  //     })->pluck('name');

  //     // dd($selectedSurveyNames);
  //     $surveyNames = $surveyNames->whereIn('survey_name', $selectedSurveyNames);
  //   }


  //   $surveyNames = $surveyNames->distinct()->pluck('survey_name');
  //   $targetScore = SurveyConfig::where('year', $year)->first();

  //   $data = array();
  //   $data['dashboard'] = [];
  //   $data['dashboard']['averageScore'] = SurveyResponse::getSummary($year, $semester);
  //   $data['dashboard']['targetScore'] = ($targetScore !== null) ? number_format((float)$targetScore->target_value, 1, '.', '') : "Undefined";
  //   $data['dashboard']['targetScoreNative'] = ($targetScore !== null) ? $targetScore->target_value : 0;
  //   $data['detail'] = [];

  //   foreach ($surveyNames as $surveyName) {
  //     $surveyResponse = SurveyResponse::with('surveyResponseQuestion')
  //       ->with('surveyResponseQuestion.surveyResponseQuestionDetail')
  //       ->with('surveyResponseQuestion.surveyResponseQuestionDetail.surveyResponseQuestionList')
  //       ->where('survey_name', $surveyName)
  //       ->where('year', $year)
  //       ->where('semester', $semester)
  //       // ->orderBy("count(survey_response_questions)", 'ASC')
  //       ->get();

  //     $surveyResponse = $surveyResponse->toArray();

  //     usort($surveyResponse, function ($a, $b) {
  //       return ($a > $b) ? -1 : 1;
  //     });
  //     // dd($surveyResponse);

  //     foreach ($surveyResponse as $keyR => $response) {
  //       $temp = array();
  //       $temp['surveyName'] = $surveyName;
  //       $temp['summary'] = SurveyResponse::getSummary($year, $semester, $surveyName);
  //       $temp['results'] = [];
  //       $temp['breakdownAnswer'] = SurveyResponse::getBreakdownAnswered($year, $semester, $surveyName);

  //       foreach ($response['survey_response_question'] as $keyRQ => $responseQuestion) {
  //         foreach ($responseQuestion['survey_response_question_detail'] as $keyRQD => $responseQuestionDetail) {
  //           foreach ($responseQuestionDetail['survey_response_question_list'] as $keyRQL => $responseQuestionList) {
  //             $resultDetail = array();
  //             $resultDetail['criteria'] = strtoupper(range('A', 'Z')[$keyRQ + 1]) . '.' . ($keyRQD + 1) . '.' . ($keyRQL + 1);
  //             $temp['results'][] = $resultDetail;
  //           }
  //         }
  //       }
  //       // dd($surveyResponse);

  //       $resultDetail = array();
  //       $resultDetail['criteria'] = "FORM";
  //       $temp['results'][] = $resultDetail;

  //       $data['detail'][] = $temp;

  //       break; // use break for now to prevent duplicate records of same survey name
  //     }
  //     // dd($data);
  //   }

  //   $viewData['data'] = $data;
  //   $viewData['surveyNames'] = $surveyNames;

  //   // dump($viewData);

  //   return view('survey.detail', $viewData);
  // }

  public function detail(Request $request, $year)
  {
    $month = date('m');
    if ($month < 7) {
      $semester = 1;
    } else {
      $semester = 2;
    }

    if ($request->has('semester')) {
      $semester = $request->semester;
    }

    if ($request->has('company')) {
      $company = $request->company;
    } else {
      $company = 'all';
    }

    $viewData['year'] = $year;
    $viewData['semester'] = $semester;
    $viewData['company'] = $company;

    $viewData['masterCompanies'] = Company::get();




    $surveyNames = SurveyResponse::select('survey_name')
      ->where('year', $year)
      ->where('semester', $semester);

    if ($company != "all") {
      $selectedSurveyNames = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($qSurvey) use ($company) {
        $qSurvey->whereHas('user', function ($qUser) use ($company) {
          $qUser->whereHas('company', function ($qCompany) use ($company) {
            $qCompany->where('id', $company);
          });
        });
      })->pluck('name');

      // dd($selectedSurveyNames);
      $surveyNames = $surveyNames->whereIn('survey_name', $selectedSurveyNames);
    }


    $surveyNames = $surveyNames->distinct()->pluck('survey_name');
    $targetScore = SurveyConfig::where('year', $year)->first();

    $data = array();
    $data['dashboard'] = [];
    //$data['dashboard']['averageScore'] = SurveyResponse::getSummary($year, $semester);
    $data['dashboard']['targetScore'] = ($targetScore !== null) ? number_format((float)$targetScore->target_value, 1, '.', '') : "Undefined";
    $data['dashboard']['targetScoreNative'] = ($targetScore !== null) ? $targetScore->target_value : 0;
    $data['detail'] = [];
    $surveySummaries = [];

    foreach ($surveyNames as $surveyName) {
      $summary = SurveyResponse::getSummary($year, $semester, $surveyName);
      $surveySummaries[] = $summary;

      $surveyResponse = SurveyResponse::with('surveyResponseQuestion')
        ->with('surveyResponseQuestion.surveyResponseQuestionDetail')
        ->with('surveyResponseQuestion.surveyResponseQuestionDetail.surveyResponseQuestionList')
        ->where('survey_name', $surveyName)
        ->where('year', $year)
        ->where('semester', $semester)
        // ->orderBy("count(survey_response_questions)", 'ASC')
        ->get();

      $surveyResponse = $surveyResponse->toArray();

      usort($surveyResponse, function ($a, $b) {
        return ($a > $b) ? -1 : 1;
      });
      // dd($surveyResponse);

      foreach ($surveyResponse as $keyR => $response) {
        $temp = array();
        $temp['surveyName'] = $surveyName;
        $temp['summary'] = SurveyResponse::getSummary($year, $semester, $surveyName);
        $temp['results'] = [];
        $temp['breakdownAnswer'] = SurveyResponse::getBreakdownAnswered($year, $semester, $surveyName);

        foreach ($response['survey_response_question'] as $keyRQ => $responseQuestion) {
          foreach ($responseQuestion['survey_response_question_detail'] as $keyRQD => $responseQuestionDetail) {
            foreach ($responseQuestionDetail['survey_response_question_list'] as $keyRQL => $responseQuestionList) {
              $resultDetail = array();
              $resultDetail['criteria'] = strtoupper(range('A', 'Z')[$keyRQ + 1]) . '.' . ($keyRQD + 1) . '.' . ($keyRQL + 1);
              $temp['results'][] = $resultDetail;
            }
          }
        }
        // dd($surveyResponse);

        $resultDetail = array();
        $resultDetail['criteria'] = "FORM";
        $temp['results'][] = $resultDetail;

        $data['detail'][] = $temp;

        break; // use break for now to prevent duplicate records of same survey name
      }
      // dd($data);
    }

    $data['dashboard']['averageScore'] = count($surveySummaries) > 0
      ? number_format(array_sum($surveySummaries) / count($surveySummaries), 2)
      : 0;

    $viewData['data'] = $data;
    $viewData['surveyNames'] = $surveyNames;

    return view('survey.detail', $viewData);
  }

  public function downloadSurveySummary(Request $request)
  {
    $viewData['year'] = $request->year;
    $viewData['semester'] = $request->semester;
    $viewData['surveyName'] = $request->surveyName;

    $surveyResponse = SurveyResponse::where('survey_name', $request->surveyName)
      ->where('year', $request->year)
      ->where('semester', $request->semester)->get();

    foreach ($surveyResponse as $keyR => $response) {
      $temp = array();
      $temp['results'] = [];
      $temp['breakdownAnswer'] = SurveyResponse::getBreakdownAnswered($request->year, $request->semester, $request->surveyName);
      foreach ($response->surveyResponseQuestion as $keyRQ => $responseQuestion) {
        foreach ($responseQuestion->surveyResponseQuestionDetail as $keyRQD => $responseQuestionDetail) {
          foreach ($responseQuestionDetail->surveyResponseQuestionList as $keyRQL => $responseQuestionList) {
            $resultDetail = array();
            $resultDetail['criteria'] = strtoupper(range('A', 'Z')[$keyRQ + 1]) . '.' . ($keyRQD + 1) . '.' . ($keyRQL + 1);
            $temp['results'][] = $resultDetail;
          }
        }
      }
    }

    // dd($temp);
    $viewData['data'] = $temp;
    return Excel::download(
      new DownloadSurveySummary($viewData),
      'survey-summary_' . $request->year . '-' . $request->semester . '-' . $request->surveyName . '.xlsx'
    );
    // return view('download.survey_all_summary', $viewData);
  }

  public function create()
  {
    $userExternals = UserInfo::where('type', UserInfo::TYPE_EXTERNAL)
      ->get()
      ->all();
    $surveyCustomerDetailChoice = SurveyCustomerDetail::getTypes();

    $viewData = [];
    $viewData['user_external'] = $userExternals;
    $viewData['survey_customer_detail_choice'] = $surveyCustomerDetailChoice;

    return view('survey.create', $viewData);
  }
  public function performCreate(Request $request)
  {
    try {
      DB::beginTransaction();
      $surveyModel = new Survey();
      $surveyModel->name = $request->survey['name'];
      $surveyModel->description = '';
      $surveyModel->status = 1;
      $surveyModel->save();

      $surveyId = $surveyModel->id;

      foreach ($request->survey_customer as $key => $row) {
        $surveyCustomerModel = new SurveyCustomer();
        $surveyCustomerModel->survey_id = $surveyId;
        $surveyCustomerModel->user_id = $row['user_id'];

        $surveyCustomerModel->save();
      }

      foreach ($request->survey_customer_detail as $key => $row) {
        $surveyCustomerDetailModel = new SurveyCustomerDetail();
        $surveyCustomerDetailModel->survey_id = $surveyId;
        $surveyCustomerDetailModel->order = $key + 1;
        $surveyCustomerDetailModel->type = $row['type'];
        $surveyCustomerDetailModel->text = $row['text'];

        $surveyCustomerDetailModel->save();
      }

      foreach ($request->survey_questions as $key => $question) {
        $surveyQuestionModel = new SurveyQuestion();
        $surveyQuestionModel->survey_id = $surveyId;
        $surveyQuestionModel->name = $question['name'];
        $surveyQuestionModel->order =  $key + 1;
        $surveyQuestionModel->save();

        $surveyQuestionId = $surveyQuestionModel->id;

        foreach ($question['question_details'] as $key => $questionDetail) {
          $surveyQuestionDetailModel = new SurveyQuestionDetail();
          $surveyQuestionDetailModel->survey_question_id = $surveyQuestionId;
          $surveyQuestionDetailModel->name = $questionDetail['name'];
          $surveyQuestionDetailModel->order =  $key + 1;

          $surveyQuestionDetailModel->save();
          $surveyQuestionDetailId = $surveyQuestionDetailModel->id;

          foreach ($questionDetail['question_lists'] as $key => $questionList) {
            $surveyQuestionList = new SurveyQuestionList();
            $surveyQuestionList->survey_question_detail_id = $surveyQuestionDetailId;
            $surveyQuestionList->order = $key + 1;
            $surveyQuestionList->text = $questionList['text'];
            $surveyQuestionList->type = $questionList['type'];

            $surveyQuestionList->save();
          }
        }
      }

      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json(['error' => true, 'message' => 'Gagal insert survey']);
    }

    // return redirect()->intended();
    return response()->json(['error' => false, 'message' => 'Sukses Insert']);
  }

  public function edit(Request $request)
  {
    $year = date('Y');
    $month = date('m');
    if ($month < 7) {
      $year = (int)$year - 1;
      $semester = 2;
    } else {
      $semester = 1;
    }

    if ($request->has('year')) {
      $year = $request->year;
    }

    $targetScore = SurveyConfig::where('year', $year)->first();
    $averageScore = SurveyResponse::getSummary($year);

    $viewData = [];
    $viewData['currentYear'] = $year;
    $viewData['targetScore'] = ($targetScore !== null) ? number_format((float)$targetScore->target_value, 2, '.', '') : "Undefined";
    $viewData['averageScore'] = number_format((float)$averageScore, 2, '.', '');
    $viewData['dropdownYears'] = [];

    for ($i = ((int)date('Y') - 5); $i <= ((int)date('Y') + 5); $i++) {
      $viewData['dropdownYears'][] = $i;
    }

    $viewData['detail'] = Survey::get()->all();
    return view('survey.edit', $viewData);
  }

  public function editSurvey(Request $request, $surveyId)
  {
    $userExternals = UserInfo::where('type', UserInfo::TYPE_EXTERNAL)->get()->all();
    $surveyCustomerDetailChoice = SurveyCustomerDetail::getTypes();

    $survey =  Survey::findOrFail($surveyId);
    $viewData = [];
    $viewData['user_external'] = $userExternals;
    $viewData['detail'] = $survey;
    $viewData['survey_customer_detail_choice'] = $surveyCustomerDetailChoice;

    return view('survey.editSurvey', $viewData);
  }

  public function performEdit($id, Request $request)
  {
    try {
      DB::beginTransaction();

      $surveyModel = Survey::findOrFail($id);
      $surveyModel->name = $request->survey['name'];
      $surveyModel->description = '';
      $surveyModel->status = 1;
      $surveyModel->save();

      $surveyId = $surveyModel->id;

      $surveyCustomerModel = $surveyModel->surveyCustomer();

      $surveyCustomerModel->each(function ($model) use ($surveyId, $request) {
        $model->delete();
      });

      $surveyCustomerDetailModel = SurveyCustomerDetail::where('survey_id', $surveyId);

      $surveyCustomerDetailModel->each(function ($model) {
        $model->delete();
      });

      $surveyQuestionModel = SurveyQuestion::where('survey_id', $surveyId);
      $surveyQuestionModel->each(function ($model) {
        $model->surveyQuestionDetail()->each(
          function ($detail) {
            $detail->surveyQuestionList()->each(
              function ($list) {
                $list->delete();
              }
            );
            $detail->delete();
          }
        );
        $model->delete();
      });

      foreach ($request->survey_customer as $row) {
        $surveyCustomerModel = new SurveyCustomer();
        $surveyCustomerModel->survey_id = $surveyId;
        $surveyCustomerModel->user_id = $row['user_id'];

        $surveyCustomerModel->save();
      }

      foreach ($request->survey_customer_detail as $key => $row) {
        $surveyCustomerDetailModel = new SurveyCustomerDetail();
        $surveyCustomerDetailModel->survey_id = $surveyId;
        $surveyCustomerDetailModel->order = $key + 1;
        $surveyCustomerDetailModel->type = $row['type'];
        $surveyCustomerDetailModel->text = $row['text'];
        $surveyCustomerDetailModel = $this->handleDefaultSurveyCustomerDetailModel($surveyCustomerDetailModel, $request->survey['name']);

        $surveyCustomerDetailModel->save();
      }

      foreach ($request->survey_questions as $keyQuestion => $question) {
        $surveyQuestionModel = new SurveyQuestion();
        $surveyQuestionModel->survey_id = $surveyId;
        $surveyQuestionModel->name = $question['name'];
        $surveyQuestionModel->order = $keyQuestion + 1;
        $surveyQuestionModel->save();

        $surveyQuestionId = $surveyQuestionModel->id;

        foreach ($question['question_details'] as $keyQuestionDetail => $questionDetail) {
          $surveyQuestionDetailModel = new SurveyQuestionDetail();
          $surveyQuestionDetailModel->survey_question_id = $surveyQuestionId;
          $surveyQuestionDetailModel->name = $questionDetail['name'];
          $surveyQuestionDetailModel->order = $keyQuestionDetail + 1;

          $surveyQuestionDetailModel->save();
          $surveyQuestionDetailId = $surveyQuestionDetailModel->id;

          foreach ($questionDetail['question_lists'] as $keyQuestionList => $questionList) {
            $surveyQuestionList = new SurveyQuestionList();
            $surveyQuestionList->survey_question_detail_id = $surveyQuestionDetailId;
            $surveyQuestionList->order = $keyQuestionList + 1;
            $surveyQuestionList->text = $questionList['text'];
            $surveyQuestionList->type = $questionList['type'];

            $surveyQuestionList->save();
          }
        }
      }

      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json(['error' => true, 'message' => 'Gagal update survey']);
    }

    // return redirect()->intended();
    return response()->json(['error' => false, 'message' => 'Sukses update']);
  }

  public function delete($id)
  {
    $survey = Survey::findOrFail($id);
    $survey->delete();

    return redirect()->route('survey.edit');
  }

  //counting the date
  public function responseIndex(Request $request)
  {
    $year = $request->date ? date('Y', strtotime($request->date)) : date('Y', strtotime('now'));
    $now = $request->date ? $request->date : date('Y-m-d', strtotime('now'));

    $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
    $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

    if ($now >= date('Y-m-d', strtotime($year . "-06-15")) && $now <= date('Y-m-d', strtotime($year . "-07-31"))) {
      $semester = 1;
      $survey = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($query) {
        $query->where('user_id', Auth::id());
      })->get();
    } else if ($now >= date('Y-m-d', strtotime($semester2startyear . "-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear . "-01-31"))) {
      $semester = 2;
      $survey = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($query) {
        $query->where('user_id', Auth::id());
      })->get();
    } else {
      $semester = 0;
      $survey = Survey::whereRaw('1 = 0')->get();
    }

    if ($request->ajax()) {
      return DataTables()
        ::of($survey)
        // ->addColumn('semester', function ($data) use ($semester) {
        //     return "Semester ".$semester;
        // })
        // ->addColumn('year', function ($data) use ($year, $now) {
        //     return date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        //  })
        ->addColumn('action', function ($data) {
          $button = "<div class='d-flex flex-row'}}><button class='viewDetailSurvey btn btn-default' surveyId='" . $data->id . "' ><i class='ti ti-edit'></i></button> </div>";
          return $button;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    $viewData = [];
    $viewData['surveys'] = Survey::get()->all();

    return view('response.index', $viewData);
  }

  public function responseAnsweredIndex(Request $request)
  {
    $referenced = 'surveyResponseConfirmation';
    $surveyResponse = SurveyResponse::with($referenced)->whereHas($referenced);
    $surveyResponse->where('user_id', Auth::id())->orderBy('created_at', 'desc');

    if ($request->ajax()) {
      return DataTables()
        ::of($surveyResponse)
        ->addColumn('name', function ($data) {
          return $data->survey_name;
        })
        // Waktu pengisian ssuai Assessment Date
        ->addColumn('created_date', function ($data) {
          $assessmentDate = $data->surveyResponseCustomerDetail
            ->firstWhere('survey_customer_detail_text', 'Assessment Date')->value;
          $date = \DateTime::createFromFormat('Y-m-d', $assessmentDate);
          return $date ? $date->format('d M Y') : date_format($data->created_at, "d M Y");
        })
        // ->addColumn('created_date', function ($data) {
        //   return date_format($data->created_at, "d M Y");
        // })
        // ->addColumn('semester', function ($data) {
        //     return "Semester " . $data->semester;
        // })
        // ->addColumn('year', function ($data) {
        //     return $data->year;
        // })
        ->addColumn('action', function ($data) {
          $button = "<div class='d-flex flex-row'}}>
                        <button class='downloadSurvey btn btn-default' surveyResponseId='" . $data->id . "' ><i class='ti ti-download'></i></button>
                        <button class='deleteSurvey btn btn-default' surveyResponseId='" . $data->id . "' surveyName='" . $data->survey_name . "' ><i class='ti ti-trash'></i></button>
                        </div>";
          return $button;
        })
        ->rawColumns(['action'])
        ->make(true);
    }
  }

  public function exportResponseAnsweredList()
  {
    $referenced = 'surveyResponseConfirmation';
    $surveyResponse = SurveyResponse::with($referenced)->whereHas($referenced);
    $surveyResponse->where('user_id', Auth::id())->orderBy('created_at', 'desc');
    $fileName = "Survey List.xlsx";
    return Excel::download(new DownloadSurveyResponseList($surveyResponse->get()), $fileName);
  }

  public function responseAnswer(Request $request, $id)
  {
    $year = $request->date ? date('Y', strtotime($request->date)) : date('Y', strtotime('now'));
    $now = $request->date ? $request->date : date('Y-m-d', strtotime('now'));

    $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
    $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

    if ($now >= date('Y-m-d', strtotime($year . "-06-15")) && $now <= date('Y-m-d', strtotime($year . "-07-10"))) {
      $semester = 1;
    } else if ($now >= date('Y-m-d', strtotime($semester2startyear . "-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear . "-01-10"))) {
      $year = $semester2startyear;
      $semester = 2;
    } else {
      abort(404);
    }

    $survey = Survey::findOrFail($id);

    // check if latest survey already input or not
    $responseAnswerModel = SurveyResponse::where('user_id', Auth::id())
      ->where('survey_name', $survey->name)
      ->where('year', $year)
      ->where('semester', $semester)
      ->orderBy('created_at', 'desc');

    // if already input , check again if already confirmed or not
    if ($responseAnswerModel->exists()) {
      $responseConfirmationModel = SurveyResponseConfirmation::where('survey_response_id', $responseAnswerModel->first()->id);
      if (!$responseConfirmationModel->exists()) {
        return redirect()->route('survey.responseConfirmation', ['id' => $responseAnswerModel->first()->id]);
      }
    }

    $viewData = [];
    $viewData['survey'] = $survey;
    $viewData['semesterInfo'] = $semester;
    $viewData['yearInfo'] = $year;

    return view('response.answer', $viewData);
  }

  //PerformResponseAnswer v1 cannot insert year by request
  /*public function performResponseAnswer(Request $request, $surveyId)
    {
        $year = $request->date ? date('Y', strtotime($request->date)) : date('Y', strtotime('now'));
        $now = $request->date ? $request->date : date('Y-m-d', strtotime('now'));

        $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

        if($now >= date('Y-m-d', strtotime($year."-06-15")) && $now <= date('Y-m-d', strtotime($year."-07-10"))){
            $semester = 1;
        }else if($now >= date('Y-m-d', strtotime($semester2startyear."-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear."-01-10"))){
            $year = $semester2startyear;
            $semester = 2;
        }else{
            abort(404);
        }

        try {
            DB::beginTransaction();

            // dd($request->all());
            $surveyResponseModel = new SurveyResponse();
            $surveyModel = Survey::findOrFail($surveyId);

            $surveyResponseModel->user_id = Auth::user()->id;
            $surveyResponseModel->year = $year;
            $surveyResponseModel->semester = $semester;
            $surveyResponseModel->survey_name = $surveyModel->name;
            $surveyResponseModel->survey_description = $surveyModel->description;
            $surveyResponseModel->survey_status = $surveyModel->status;

            $surveyResponseModel->save();

            $surveyResponseId = $surveyResponseModel->id;

            foreach ($request->response_customer_detail as $row) {
                $surveyResponseCustomerDetailModel = new SurveyResponseCustomerDetail();
                $surveyCustomerDetailModel = SurveyCustomerDetail::findOrFail($row['survey_customer_detail_id']);

                $surveyResponseCustomerDetailModel->survey_response_id = $surveyResponseId;
                $surveyResponseCustomerDetailModel->value = $row['value'];
                $surveyResponseCustomerDetailModel->survey_customer_detail_order = $surveyCustomerDetailModel->order;
                $surveyResponseCustomerDetailModel->survey_customer_detail_type = $surveyCustomerDetailModel->type;
                $surveyResponseCustomerDetailModel->survey_customer_detail_text = $surveyCustomerDetailModel->text;

                $surveyResponseCustomerDetailModel->save();
            }

            $tempSR = [];
            $tempSR['id'] = '';

            $tempSRQ = [];
            $tempSRQ['id'] = '';
            $tempSRQ['name'] = '';
            $tempSRQ['order'] = '';

            $tempSRQD = [];
            $tempSRQD['id'] = '';
            $tempSRQD['name'] = '';
            $tempSRQD['order'] = '';
            $tempSRQD['sqd_id'] = '';

            foreach ($request->response_question_list as $row) {

                $surveyResponseQuestionListModel = new SurveyResponseQuestionList();
                $surveyResponseQuestionModel = new SurveyResponseQuestion();
                $surveyResponseQuestionDetailModel = new SurveyResponseQuestionDetail();

                $surveyQuestionListModel = SurveyQuestionList::findOrFail($row['survey_question_list_id']);

                if (
                    $tempSRQ['name'] != $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name
                    ||
                    $tempSRQ['order'] != $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order
                ) {
                    $tempSRQ['name'] = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name;
                    $tempSRQ['order'] = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order;

                    $surveyResponseQuestionModel->survey_response_id = $surveyResponseId;
                    $surveyResponseQuestionModel->survey_question_name = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name;
                    $surveyResponseQuestionModel->survey_question_order = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order;
                    $surveyResponseQuestionModel->save();
                    $tempSRQ['id'] = $surveyResponseQuestionModel->id;
                }


                if (
                    $tempSRQD['name'] != $surveyQuestionListModel->surveyQuestionDetail->name
                    ||
                    $tempSRQD['order'] != $surveyQuestionListModel->surveyQuestionDetail->order
                    ||
                    $tempSRQD['sqd_id'] != $surveyQuestionListModel->surveyQuestionDetail->id
                ) {
                    $tempSRQD['name'] = $surveyQuestionListModel->surveyQuestionDetail->name;
                    $tempSRQD['order'] = $surveyQuestionListModel->surveyQuestionDetail->order;
                    $tempSRQD['sqd_id'] = $surveyQuestionListModel->surveyQuestionDetail->id;

                    $surveyResponseQuestionDetailModel->survey_response_question_id = $tempSRQ['id'];
                    $surveyResponseQuestionDetailModel->survey_question_detail_name = $surveyQuestionListModel->surveyQuestionDetail->name;
                    $surveyResponseQuestionDetailModel->survey_question_detail_order = $surveyQuestionListModel->surveyQuestionDetail->order;
                    $surveyResponseQuestionDetailModel->save();
                    $tempSRQD['id'] = $surveyResponseQuestionDetailModel->id;
                }


                $surveyResponseQuestionListModel->survey_response_question_detail_id = $tempSRQD['id'];
                $surveyResponseQuestionListModel->survey_question_lists_order = $surveyQuestionListModel->order;
                $surveyResponseQuestionListModel->survey_question_lists_type = $surveyQuestionListModel->type;
                $surveyResponseQuestionListModel->survey_question_lists_text = $surveyQuestionListModel->text;
                $surveyResponseQuestionListModel->value = $row['value'];

                // echo '<pre>';
                // print_r($tempSRQ);
                // print_r($surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->toArray());
                // print_r($tempSRQD);
                // print_r($surveyQuestionListModel->surveyQuestionDetail->toArray());
                // echo '</pre>';
                // echo '---------------';
                // exit;

                $surveyResponseQuestionListModel->save();
            }


            DB::commit();
            return redirect()->route('survey.responseConfirmation', ['id' => $surveyResponseId]);
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()
                ->back()
                ->with(['title' => 'Gagal', 'error' => 'Gagal insert response']);
        }
    }
*/

  public function deleteSurveyResponse(Request $request, $surveyResponseId)
  {
    $surveyResponse = SurveyResponse::findOrFail($surveyResponseId);

    $signatureImagePath = null;
    $signatureDocumentPath = null;

    if ($surveyResponse->surveyResponseConfirmation) {
      $signatureImagePath = $surveyResponse->surveyResponseConfirmation->signature_image_path;
      $signatureDocumentPath = $surveyResponse->surveyResponseConfirmation->signature_document_path;
    }

    if ($surveyResponse->delete()) {
      if ($signatureImagePath != null) {
        Storage::delete('public/survey/' . $signatureImagePath);
      }

      if ($signatureDocumentPath != null) {
        Storage::delete('public/survey/' . $signatureDocumentPath);
      }

      if ((int) Auth::user()->userInfo->type == 1) {
        return redirect()
          ->route('survey.index')
          ->with(['title' => 'Sukses', 'success' => "Sukses delete survey"]);
      }

      return redirect()
        ->route('survey.responseIndex')
        ->with(['title' => 'Sukses', 'success' => "Sukses delete survey"]);
    }

    return redirect()
      ->back()
      ->with(['title' => 'Gagal', 'error' => 'Gagal delete survey']);
  }

  public function deleteSurveyResponsesByName(Request $request)
  {
    try {
      // dd($request->survey_name);
      $surveyResponses = SurveyResponse::where('survey_name', $request->survey_name)->get();
      foreach ($surveyResponses as $surveyResponse) {
        $signatureImagePath = $surveyResponse->surveyResponseConfirmation->signature_image_path;
        $signatureDocumentPath = $surveyResponse->surveyResponseConfirmation->signature_image_path;
        $surveyResponse->delete();
        if ($signatureImagePath != null) {
          Storage::delete('public/survey/' . $signatureImagePath);
        }

        if ($signatureDocumentPath != null) {
          Storage::delete('public/survey/' . $signatureDocumentPath);
        }
      }

      return redirect()
        ->back()
        ->with(['title' => 'Sukses', 'success' => "Sukses delete response survey"]);
    } catch (Exception $ex) {
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal delete survey']);
    }
  }

  public function responseConfirmation($id)
  {
    $surveyResponse = SurveyResponse::findOrFail($id);
    $viewData = [];
    // $viewData['survey'] = Survey::findOrFail($surveyResponse->survey_id);
    $viewData['surveyResponse'] = $surveyResponse;

    return view('response.confirm', $viewData);
  }

  public function performResponseConfirmation(Request $request, $id)
  {
    // dd($request->all());
    $model = new SurveyResponseConfirmation();
    $model->survey_response_id = $id;
    $model->notes = '';
    if ($request->notes != null) {
      $model->notes = $request->notes;
    }

    $model->signature_type = $request->signature_type;
    $model->accessor_name = $request->accessor_name;
    $model->accessor_duty = $request->accessor_duty;

    if ($model->signature_type == SurveyResponseConfirmation::SIGNATURE_TYPE_DIGITAL) {
      $extension = pathinfo($request->file('signature_image')->getClientOriginalName(), PATHINFO_EXTENSION);
      $model->signature_image_path = time() . '.' . $extension;
      Storage::putFileAs('', $request->file('signature_image'), 'public/survey/' . $model->signature_image_path);
    } else {
      $extension = pathinfo($request->file('signature_document')->getClientOriginalName(), PATHINFO_EXTENSION);
      $model->signature_document_path = time() . '.' . $extension;
      Storage::putFileAs('', $request->file('signature_document'), 'public/survey/' . $model->signature_document_path);
    }

    if ($model->save()) {
      SatisfactoryCustomerSurveySubmitEvent::dispatch($model->surveyResponse);
      return redirect()
        ->route('survey.responseIndex')
        ->with(['title' => 'Sukses', 'success' => "Sukses isi survey"]);
    } else {
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal insert survey']);
    }
  }

  public function downloadFormSurvey(Request $request, $surveyResponseId)
  {
    $year = date('Y');
    $month = date('m');
    if ($month < 7) {
      $year = (int)$year - 1;
      $semester = 2;
    } else {
      $semester = 1;
    }

    $userId = Auth::id();
    $userName = Auth::user()->name;
    $surveyResponse = SurveyResponse::findOrfail($surveyResponseId);
    $fileName = $surveyResponse->survey_name . '-' . $userName;
    $pdf = PDF::loadView(
      'exports.survey_pdf',
      ['surveyResponse' => $surveyResponse, 'requestData' => $request->all()],
      [],
      [
        'title' => $fileName,
      ]
    );
    return $pdf->download($fileName . '.pdf');
  }

  public function generateFormSurvey(Request $request, $surveyResponseId)
  {
    $surveyResponse = SurveyResponse::findOrFail($surveyResponseId);

    if ($surveyResponse->surveyResponseConfirmation === null) {
      return redirect()->back()->with(['title' => 'Gagal', 'error' => 'Survei belum dikonfirmasi']);
    }

    $userId = Auth::id();
    $userName = Auth::user()->name;

    $fileName = $surveyResponse->survey_name . '-' . $userName;
    if ($surveyResponse->surveyResponseConfirmation->signature_type == SurveyResponseConfirmation::SIGNATURE_TYPE_DIGITAL) {
      $additionalData = [
        'notes' => $surveyResponse->surveyResponseConfirmation->notes,
        'accessor_name' => $surveyResponse->surveyResponseConfirmation->accessor_name,
        'accessor_duty' => $surveyResponse->surveyResponseConfirmation->accessor_duty,
        'signature_image' => $surveyResponse->surveyResponseConfirmation->signature_image_path,
      ];
	$imageFullPath = storage_path('app/public/survey/' . $additionalData['signature_image']);
      $type = pathinfo($imageFullPath, PATHINFO_EXTENSION);
      $data = file_get_contents($imageFullPath);
      $base64Image = 'data:image/' . $type . ';base64,' . base64_encode($data);

      $imageFullPath = storage_path('app/public/survey/' . $additionalData['signature_image']);
      $type = pathinfo($imageFullPath, PATHINFO_EXTENSION);
      $data = file_get_contents($imageFullPath);
      $base64Image = 'data:image/' . $type . ';base64,' . base64_encode($data);

      $pdf = PDF::loadView(
        'exports.survey_pdf',
        ['surveyResponse' => $surveyResponse, 'requestData' => $additionalData, 'base64Image' => $base64Image],
        [],
        [
          'title' => $fileName,
        ]
      );

      return $pdf->download($fileName . '.pdf');
      // return view('exports.survey_pdf', [
      //   'surveyResponse' => $surveyResponse,
      //   'requestData' => $additionalData,
      // ]);
    } else {
      $file = storage_path('app/public/survey/' . $surveyResponse->surveyResponseConfirmation->signature_document_path);
      $fileName = $fileName . '.pdf';
      $headers = array('Content-Type: application/pdf',);
      return Response::download($file, $fileName, $headers);
    }
  }

  public function setTargetScore(Request $request)
  {
    $request->validate([
      'target_value' => 'required',
      'year' => 'required',
    ]);
    // Check if a record with the specified year already exists
    $existingRecord = SurveyConfig::where('year', $request->year)->first();

    if ($existingRecord) {
      // Update the existing record
      $existingRecord->update(['target_value' => $request->target_value]);
    } else {
      // Create a new record
      $newSurveyConfig = new SurveyConfig();
      $newSurveyConfig->target_value = $request->target_value;
      $newSurveyConfig->year = $request->year;
      $newSurveyConfig->save();
    }

    return redirect()->route('survey.index');
  }

  private function getTableData($viewData)
  {
    $curYear = $viewData['currentYear'];
    $summary = [];
    // Loop through the years
    for ($year = $curYear - 10; $year <= $curYear; $year++) {
      $temp = [];

      $temp['year'] = $year;
      $temp['semester_1'] = SurveyResponse::getSummary($year, 1);
      $temp['semester_2'] = SurveyResponse::getSummary($year, 2);
      // $temp['summary_all'] = SurveyResponse::getSummary($year);

      if ($temp['semester_1'] > 0 && $temp['semester_2'] > 0) {
        $temp['summary_all'] = round(($temp['semester_1'] + $temp['semester_2']) / 2, 2);
      } elseif ($temp['semester_1'] > 0) {
        $temp['summary_all'] = round($temp['semester_1'], 2);
      } elseif ($temp['semester_2'] > 0) {
        $temp['summary_all'] = round($temp['semester_2'], 2);
      } else {
        $temp['summary_all'] = 0;
      }

      $temp['target'] = SurveyConfig::where('year', $year)->value('target_value');

      if ($temp['summary_all'] > $temp['target']) {
        $badge = '<span style="background:rgba(40, 199, 111, 0.16); color: green" class="badge">Tercapai</span>';
      } else {
        $badge = '<span style="background:rgba(234, 84, 85, 0.16); color: red" class="badge">Tidak Tercapai</span>';
      }

      $temp['criteria'] = $badge;

      $summary[] = $temp;
    }

    return $summary;
  }


  private function handleDefaultSurveyCustomerDetailModel($surveyCustomerDetailModel, $surveyName)
  {
    if ($surveyName == "LNG Regasification" || $surveyName == "Infrastructure Utilization") {
      if ($surveyCustomerDetailModel->text == "Company Name" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_SHORT_ANSWER) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan Nama Perusahaan - Divisi/Area";
        $surveyCustomerDetailModel->is_prefilled = false;
      }

      if ($surveyCustomerDetailModel->text == "Address" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_PARAGPAPH) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan Alamat Perusahaan";
        $surveyCustomerDetailModel->is_prefilled = false;
      }

      if ($surveyCustomerDetailModel->text == "Phone Number" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_SHORT_ANSWER) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan No. Telp Responden";
        $surveyCustomerDetailModel->is_prefilled = false;
      }

      if ($surveyCustomerDetailModel->text == "Assessment Date" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_DATETIME) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan tanggal pengisian survey";
        $surveyCustomerDetailModel->is_prefilled = false;
      }

      if ($surveyCustomerDetailModel->text == "Assessment Period" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_SHORT_ANSWER) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan periode asesmen";
        $surveyCustomerDetailModel->is_prefilled = true;
      }

      if ($surveyCustomerDetailModel->text == "Business Category" && $surveyCustomerDetailModel->type == SurveyCustomerDetail::TYPE_SHORT_ANSWER) {
        $surveyCustomerDetailModel->placeholder = "Isi dengan kategori bisnis perusahaan";
        $surveyCustomerDetailModel->is_prefilled = false;
      }
    }

    return $surveyCustomerDetailModel;
  }

  //Fill semester and year by not using time method
  public function performResponseAnswer(Request $request, $surveyId)
  {
    // check semester and year
    $user_id = Auth::user()->id;
    $request_year = $request->input('year');
    $request_semester = $request->input('semester');
    $surveyName = $request->input('survey_name');

    $data = SurveyResponse::where('user_id', $user_id)
      ->where('year', $request_year)
      ->where('semester', $request_semester)
      ->where('survey_name', $surveyName)
      ->get();

    if (!$data->isEmpty()) {
      // return redirect()->route('survey.responseIndex')->with(['title' => 'Gagal', 'error' => "Survey Semester $request_semester Tahun $request_year sudah diisi, Silahkan pilih semester dan tahun yang lain"]);
      return redirect()->back()->with(['title' => 'Gagal', 'error' => "Survey Semester $request_semester Tahun $request_year sudah diisi, Silahkan pilih semester dan tahun yang lain"]);
    }

    try {
      DB::beginTransaction();

      //dd($request->all());
      $surveyResponseModel = new SurveyResponse();
      $surveyModel = Survey::findOrFail($surveyId);

      $surveyResponseModel->user_id = Auth::user()->id;
      $surveyResponseModel->year = $request->input('year');
      $surveyResponseModel->semester = $request->input('semester');
      $surveyResponseModel->survey_name = $surveyModel->name;
      $surveyResponseModel->survey_description = $surveyModel->description;
      $surveyResponseModel->survey_status = $surveyModel->status;

      $surveyResponseModel->save();

      $surveyResponseId = $surveyResponseModel->id;

      foreach ($request->response_customer_detail as $row) {
        $surveyResponseCustomerDetailModel = new SurveyResponseCustomerDetail();
        $surveyCustomerDetailModel = SurveyCustomerDetail::findOrFail($row['survey_customer_detail_id']);

        $surveyResponseCustomerDetailModel->survey_response_id = $surveyResponseId;
        $surveyResponseCustomerDetailModel->value = $row['value'];
        $surveyResponseCustomerDetailModel->survey_customer_detail_order = $surveyCustomerDetailModel->order;
        $surveyResponseCustomerDetailModel->survey_customer_detail_type = $surveyCustomerDetailModel->type;
        $surveyResponseCustomerDetailModel->survey_customer_detail_text = $surveyCustomerDetailModel->text;

        $surveyResponseCustomerDetailModel->save();
      }

      $tempSR = [];
      $tempSR['id'] = '';

      $tempSRQ = [];
      $tempSRQ['id'] = '';
      $tempSRQ['name'] = '';
      $tempSRQ['order'] = '';

      $tempSRQD = [];
      $tempSRQD['id'] = '';
      $tempSRQD['name'] = '';
      $tempSRQD['order'] = '';
      $tempSRQD['sqd_id'] = '';

      foreach ($request->response_question_list as $row) {

        $surveyResponseQuestionListModel = new SurveyResponseQuestionList();
        $surveyResponseQuestionModel = new SurveyResponseQuestion();
        $surveyResponseQuestionDetailModel = new SurveyResponseQuestionDetail();

        $surveyQuestionListModel = SurveyQuestionList::findOrFail($row['survey_question_list_id']);

        if (
          $tempSRQ['name'] != $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name
          ||
          $tempSRQ['order'] != $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order
        ) {
          $tempSRQ['name'] = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name;
          $tempSRQ['order'] = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order;

          $surveyResponseQuestionModel->survey_response_id = $surveyResponseId;
          $surveyResponseQuestionModel->survey_question_name = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->name;
          $surveyResponseQuestionModel->survey_question_order = $surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->order;
          $surveyResponseQuestionModel->save();
          $tempSRQ['id'] = $surveyResponseQuestionModel->id;
        }


        if (
          $tempSRQD['name'] != $surveyQuestionListModel->surveyQuestionDetail->name
          ||
          $tempSRQD['order'] != $surveyQuestionListModel->surveyQuestionDetail->order
          ||
          $tempSRQD['sqd_id'] != $surveyQuestionListModel->surveyQuestionDetail->id
        ) {
          $tempSRQD['name'] = $surveyQuestionListModel->surveyQuestionDetail->name;
          $tempSRQD['order'] = $surveyQuestionListModel->surveyQuestionDetail->order;
          $tempSRQD['sqd_id'] = $surveyQuestionListModel->surveyQuestionDetail->id;

          $surveyResponseQuestionDetailModel->survey_response_question_id = $tempSRQ['id'];
          $surveyResponseQuestionDetailModel->survey_question_detail_name = $surveyQuestionListModel->surveyQuestionDetail->name;
          $surveyResponseQuestionDetailModel->survey_question_detail_order = $surveyQuestionListModel->surveyQuestionDetail->order;
          $surveyResponseQuestionDetailModel->save();
          $tempSRQD['id'] = $surveyResponseQuestionDetailModel->id;
        }


        $surveyResponseQuestionListModel->survey_response_question_detail_id = $tempSRQD['id'];
        $surveyResponseQuestionListModel->survey_question_lists_order = $surveyQuestionListModel->order;
        $surveyResponseQuestionListModel->survey_question_lists_type = $surveyQuestionListModel->type;
        $surveyResponseQuestionListModel->survey_question_lists_text = $surveyQuestionListModel->text;
        $surveyResponseQuestionListModel->value = $row['value'];

        // echo '<pre>';
        // print_r($tempSRQ);
        // print_r($surveyQuestionListModel->surveyQuestionDetail->surveyQuestion->toArray());
        // print_r($tempSRQD);
        // print_r($surveyQuestionListModel->surveyQuestionDetail->toArray());
        // echo '</pre>';
        // echo '---------------';
        // exit;

        $surveyResponseQuestionListModel->save();
      }


      DB::commit();
      return redirect()->route('survey.responseConfirmation', ['id' => $surveyResponseId]);
    } catch (\Throwable $th) {
      //dd($th);
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal insert response']);
    }
  }

  public function internalresponseAnswer(Request $request, $id)
  {

    $now = $request->date ?? date('Y-m-d');
    $yearNow = date('Y', strtotime($now));

    $semester = 0;

    $year = $yearNow;

    if ($now >= "$yearNow-06-01" && $now <= "$yearNow-11-30") {
      $semester = 1;
    } elseif ($now >= "$yearNow-12-01" && $now <= "$yearNow-12-31") {
      $semester = 2;
    } elseif ($now >= "$yearNow-01-01" && $now <= "$yearNow-05-31") {
      $semester = 2;
      $year = $yearNow - 1; // Tahun survey tetap tahun sebelumnya
    }

    $survey = Survey::findOrFail($id);

    // check if latest survey already input or not
    $responseAnswerModel = SurveyResponse::where('user_id', Auth::id())
      ->where('survey_name', $survey->name)
      ->where('year', $year)
      ->where('semester', $semester)
      ->orderBy('created_at', 'desc');

    // if already input , check again if already confirmed or not
    if ($responseAnswerModel->exists()) {
      $responseConfirmationModel = SurveyResponseConfirmation::where('survey_response_id', $responseAnswerModel->first()->id);
      if (!$responseConfirmationModel->exists()) {
        return redirect()->route('survey.responseConfirmation', ['id' => $responseAnswerModel->first()->id]);
      }
    }

    $viewData = [];
    $viewData['survey'] = $survey;
    $viewData['semesterInfo'] = $semester;
    $viewData['yearInfo'] = $year;

    return view('response.internal-answer', $viewData);
  }

  public function internalresponseIndex(Request $request)
  {
    $year = $request->date ? date('Y', strtotime($request->date)) : date('Y', strtotime('now'));
    $now = $request->date ? $request->date : date('Y-m-d', strtotime('now'));

    $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
    $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

    if ($now >= date('Y-m-d', strtotime($year . "-06-15")) && $now <= date('Y-m-d', strtotime($year . "-12-15"))) {
      $semester = 1;
      $survey = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($query) {
        $query->where('user_id', Auth::id());
      })->get();
    } else if ($now >= date('Y-m-d', strtotime($semester2startyear . "-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear . "-06-14"))) {
      $semester = 2;
      $survey = Survey::with('surveyCustomer')->whereHas('surveyCustomer', function ($query) {
        $query->where('user_id', Auth::id());
      })->get();
    } else {
      $semester = 0;
      $survey = Survey::whereRaw('1 = 0')->get();
    }



    if ($request->ajax()) {
      return DataTables()
        ::of($survey)
        // ->addColumn('semester', function ($data) use ($semester) {
        //     return "Semester " . $semester;
        // })
        // ->addColumn('year', function ($data) use ($year, $now) {
        //     return date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        // })
        ->addColumn('action', function ($data) {
          $button = "<div class='d-flex flex-row'}}><button class='viewDetailSurvey btn btn-default' surveyId='" . $data->id . "' ><i class='ti ti-edit'></i></button> </div>";
          return $button;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    $viewData = [];
    $viewData['surveys'] = Survey::get()->all();

    return view('response.index2', $viewData);
  }

  public function notify()
  {
    // get all surveys
    $surveys = Survey::with('surveyCustomer')->get();

    $sent = 0;
    $failed = 0;

    // for each survey, notify SurveyReminder event for each user assigned to that survey
    foreach ($surveys as $survey) {
      foreach ($survey->surveyCustomer as $surveyCustomer) {
        $user = User::find($surveyCustomer->user_id);

        // Skip missing users or users without a deliverable email address.
        if ($user === null || empty($user->email)) {
          $failed++;
          continue;
        }

        try {
          $user->notify(new SurveyReminderNotification($survey));
          $sent++;
        } catch (\Throwable $e) {
          // A single delivery failure (e.g. the mail provider throttling with
          // "550 5.4.6 Unusual sending activity detected") must not abort the
          // whole batch or surface a raw 500 page to the operator.
          $failed++;
          Log::error('Failed to send survey reminder notification', [
            'user_id' => $user->id,
            'survey_id' => $survey->id,
            'error' => $e->getMessage(),
          ]);
        }
      }
    }

    if ($failed > 0) {
      return redirect()->route('survey.index')->with([
        'title' => 'Sebagian notifikasi gagal terkirim',
        'error' => "Notifikasi terkirim: {$sent}, gagal: {$failed}. Penyedia email mungkin sedang membatasi pengiriman, silakan coba lagi nanti.",
      ]);
    }

    return redirect()->route('survey.index')->with([
      'title' => 'Berhasil',
      'success' => "Notifikasi survey berhasil dikirim ke {$sent} penerima.",
    ]);
  }

  public function unifiedSurveyIndex(Request $request)
  {
    $userId = Auth::id();
    $now = $request->date ?? date('Y-m-d');
    $yearNow = date('Y', strtotime($now));

    $semester = 0;

    $year = $yearNow;

    if ($now >= "$yearNow-06-01" && $now <= "$yearNow-11-30") {
      $semester = 1;
    } elseif ($now >= "$yearNow-12-01" && $now <= "$yearNow-12-31") {
      $semester = 2;
    } elseif ($now >= "$yearNow-01-01" && $now <= "$yearNow-05-31") {
      $semester = 2;
      $year = $yearNow - 1;
    }

    $filled_survey = SurveyResponse::where('user_id', $userId)
      ->where('year', $year)
      ->where('semester', $semester)
      ->pluck('survey_name')
      ->toArray();

    $newSurveys = Survey::with('surveyCustomer')
      ->whereHas('surveyCustomer', fn($q) => $q->where('user_id', $userId))
      ->whereNotIn('name', $filled_survey)
      ->get()
      ->map(function ($survey) use ($semester, $year) {
        return [
          'kategori' => $survey->name,
          'periode' => "Semester $semester",
          'tahun' => $year,
          'status' => "<span style='background:rgba(234, 84, 85, 0.16); color: red' class='badge'>Belum Diisi</span>",
          'waktu_pengisian' => null,
          'tindakan' => "<button class='viewDetailSurvey btn btn-primary' surveyId='{$survey->id}'>Isi Survey</button>"
        ];
      });

    $referenced = 'surveyResponseConfirmation';

    $unconfirmedSurveys = SurveyResponse::with($referenced)
      ->whereDoesntHave($referenced)
      ->where('user_id', $userId)
      ->orderBy('created_at', 'desc')
      ->get()
      ->map(function ($ans_survey) {
        return [
          'kategori' => $ans_survey->survey_name,
          'periode' => "Semester {$ans_survey->semester}",
          'tahun' => $ans_survey->year,
          'status' => "<span style='background:rgba(255, 159, 67, 0.16); color: #ff9f43' class='badge'>Belum Dikonfirmasi</span>",
          'waktu_pengisian' => $ans_survey->created_at->format('d M Y'),
          'tindakan' => "<div class='d-flex gap-1'>
                                <button class='confirmSurvey btn btn-default' surveyResponseId='{$ans_survey->id}' surveyName='{$ans_survey->survey_name}'><i class='ti ti-edit'></i></button>
                                <button class='deleteSurvey btn btn-default' surveyResponseId='{$ans_survey->id}' surveyName='{$ans_survey->survey_name}'><i class='ti ti-trash'></i></button>
                            </div>"
        ];
      });

    $answeredSurveys = SurveyResponse::with($referenced)
      ->whereHas($referenced)
      ->where('user_id', $userId)
      ->orderBy('created_at', 'desc')
      ->get()
      ->map(function ($ans_survey) {
        return [
          'kategori' => $ans_survey->survey_name,
          'periode' => "Semester {$ans_survey->semester}",
          'tahun' => $ans_survey->year,
          'status' => "<span style='background:rgba(40, 199, 111, 0.16); color: green' class='badge'>Sudah Diisi</span>",
          'waktu_pengisian' => $ans_survey->created_at->format('d M Y'),
          'tindakan' => "<div class='d-flex gap-1'>
                                <button class='downloadSurvey btn btn-default' surveyResponseId='{$ans_survey->id}'><i class='ti ti-download'></i></button>
                                <button class='deleteSurvey btn btn-default' surveyResponseId='{$ans_survey->id}' surveyName='{$ans_survey->survey_name}'><i class='ti ti-trash'></i></button>
                            </div>"
        ];
      });

    $result = $newSurveys->concat($answeredSurveys)->concat($unconfirmedSurveys);

    if ($request->ajax()) {
      return DataTables::collection($result)
        ->rawColumns(['tindakan', 'status'])
        ->make(true);
    }

    $viewData = [
      'surveys' => Survey::with('surveyCustomer')
        ->whereHas('surveyCustomer', function ($q) use ($userId) {
          $q->where('user_id', $userId);
        })
        ->get(),
    ];

    return view('response.index2', $viewData);
  }
}
