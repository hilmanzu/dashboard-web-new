<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyConfig;
use App\Models\SurveyCustomerDetail;
use App\Models\SurveyQuestionList;
use App\Models\SurveyResponse;
use App\Models\SurveyResponseConfirmation;
use App\Models\SurveyResponseCustomerDetail;
use App\Models\SurveyResponseQuestion;
use App\Models\SurveyResponseQuestionDetail;
use App\Models\SurveyResponseQuestionList;
use App\Events\SatisfactoryCustomerSurveySubmitEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class SurveyController extends Controller
{
    /**
     * Download Survey Response PDF
     */
    public function download(Request $request, $id)
    {
        ini_set('max_execution_time', 0);
        $surveyResponse = SurveyResponse::with('surveyResponseConfirmation')->findOrFail($id);

        // Authorization check
        if ($surveyResponse->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $confirmation = $surveyResponse->surveyResponseConfirmation;
        if ($confirmation === null) {
            return response()->json(['message' => 'Survey response has not been confirmed yet'], 404);
        }

        $userName = Auth::user()->name;
        $fileName = $surveyResponse->survey_name . '-' . $userName;

        try {
            if ($confirmation->signature_type == SurveyResponseConfirmation::SIGNATURE_TYPE_DIGITAL) {
                $additionalData = [
                    'notes' => $confirmation->notes,
                    'accessor_name' => $confirmation->accessor_name,
                    'accessor_duty' => $confirmation->accessor_duty,
                    'signature_image' => $confirmation->signature_image_path,
                ];

                // Embed the signature as a base64 data URI so the PDF does not
                // depend on the public/storage symlink or mPDF's relative path
                // resolution (the previous cause of download failures).
                $base64Image = null;
                $imageFullPath = storage_path('app/public/survey/' . $confirmation->signature_image_path);
                if ($confirmation->signature_image_path && file_exists($imageFullPath)) {
                    $type = pathinfo($imageFullPath, PATHINFO_EXTENSION);
                    $base64Image = 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($imageFullPath));
                }

                $pdf = PDF::loadView(
                    'exports.survey_pdf',
                    ['surveyResponse' => $surveyResponse, 'requestData' => $additionalData, 'base64Image' => $base64Image],
                    [],
                    ['title' => $fileName]
                );
                return $pdf->download($fileName . '.pdf');
            }

            // Wet signature: stream the uploaded document from storage.
            $file = storage_path('app/public/survey/' . $confirmation->signature_document_path);
            if (!$confirmation->signature_document_path || !file_exists($file)) {
                return response()->json(['message' => 'Signature document not found'], 404);
            }

            $headers = array('Content-Type: application/pdf');
            return Response::download($file, $fileName . '.pdf', $headers);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to generate survey document',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete Survey Response
     */
    public function delete(Request $request, $id)
    {
        $surveyResponse = SurveyResponse::with('surveyResponseConfirmation')->findOrFail($id);

        // Authorization check
        if ($surveyResponse->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $signatureImagePath = $surveyResponse->surveyResponseConfirmation->signature_image_path;
        $signatureDocumentPath = $surveyResponse->surveyResponseConfirmation->signature_document_path;

        try {
            if ($surveyResponse->delete()) {
                if ($signatureImagePath != null) {
                    Storage::delete('public/survey/'.$signatureImagePath);
                }

                if ($signatureDocumentPath != null) {
                    Storage::delete('public/survey/'.$signatureDocumentPath);
                }
                
                return response()->json([
                    'message' => 'Survey response deleted successfully'
                ]);
            }

            return response()->json(['message' => 'Failed to delete survey response'], 500);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete survey response',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of new surveys (Survey Baru)
     */
    public function listNew(Request $request)
    {
        // Get all active surveys (status = 1) without date filtering
        $surveys = Survey::with(['surveyCustomer', 'surveyCustomerDetail', 'surveyQuestion.surveyQuestionDetail.surveyQuestionList'])
            ->where('status', 1)
            ->get();

        // Calculate current semester and year for display purposes
        $year = date('Y', strtotime('now'));
        $now = date('Y-m-d', strtotime('now'));
        $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

        if($now >= date('Y-m-d', strtotime($year."-06-15")) && $now <= date('Y-m-d', strtotime($year."-07-10"))){
            $semester = 1;
        } else if($now >= date('Y-m-d', strtotime($semester2startyear."-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear."-01-10"))){
            $semester = 2;
            $year = $semester2startyear;
        } else {
            $semester = 0;
        }

        // Transform data to include semester info
        $data = collect($surveys)->map(function ($survey) use ($semester, $year) {
            $survey->semester = "Semester " . ($semester > 0 ? $semester : 1);
            $survey->year = $year;
            return $survey;
        });

        return response()->json([
            'message' => 'List Survey Baru',
            'data' => $data
        ]);
    }

    /**
     * Get list of filled surveys (Survey Terisi)
     */
    public function listFilled(Request $request)
    {
        $referenced = 'surveyResponseConfirmation';
        $surveyResponse = SurveyResponse::with([$referenced, 'surveyResponseCustomerDetail', 'surveyResponseQuestion.surveyResponseQuestionDetail.surveyResponseQuestionList'])
            ->whereHas($referenced)
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'List Survey Terisi',
            'data' => $surveyResponse
        ]);
    }

    /**
     * Get survey detail for response (form data)
     */
    public function detail(Request $request, $id)
    {
        // Calculate current semester and year for display purposes
        $year = date('Y', strtotime('now'));
        $now = date('Y-m-d', strtotime('now'));

        $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

        if($now >= date('Y-m-d', strtotime($year."-06-15")) && $now <= date('Y-m-d', strtotime($year."-07-10"))){
            $semester = 1;
        }else if($now >= date('Y-m-d', strtotime($semester2startyear."-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear."-01-10"))){
            $year = $semester2startyear;
            $semester = 2;
        }else{
            $semester = 1;
        }

        $survey = Survey::with([
                'surveyQuestion' => function($q) {
                    $q->orderBy('order');
                },
                'surveyQuestion.surveyQuestionDetail' => function($q) {
                    $q->orderBy('order');
                },
                'surveyQuestion.surveyQuestionDetail.surveyQuestionList' => function($q) {
                    $q->orderBy('order');
                },
                'surveyCustomerDetail' => function($q) {
                    $q->orderBy('order');
                }
            ])->findOrFail($id);

        // check if latest survey already input or not
        $responseAnswerModel = SurveyResponse::where('user_id', Auth::id())
        ->where('survey_name', $survey->name)
        ->where('year', $year)
        ->where('semester', $semester)
        ->orderBy('created_at', 'desc');

        $alreadyFilled = false;
        $surveyResponseId = null;

        if ($responseAnswerModel->exists()) {
            $responseConfirmationModel = SurveyResponseConfirmation::where('survey_response_id', $responseAnswerModel->first()->id);
            if ($responseConfirmationModel->exists()) {
                 $alreadyFilled = true;
            }
             $surveyResponseId = $responseAnswerModel->first()->id;
        }
        
        return response()->json([
            'survey' => $survey,
            'semester' => $semester,
            'year' => $year,
            'already_filled' => $alreadyFilled,
            'survey_response_id' => $surveyResponseId
        ]);
    }

    /**
     * Submit Survey Response and Confirmation
     */
    public function store(Request $request, $id)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'response_customer_detail' => 'required|array',
            'response_customer_detail.*.survey_customer_detail_id' => 'required|exists:survey_customer_details,id',
            'response_customer_detail.*.value' => 'required',
            
            'response_question_list' => 'required|array',
            'response_question_list.*.survey_question_list_id' => 'required|exists:survey_question_lists,id',
            'response_question_list.*.value' => 'required',

            // Confirmation fields
            'signature_type' => 'required|in:1,2', // 1: Digital, 2: Document
            'accessor_name' => 'required|string',
            'accessor_duty' => 'required|string',
            'notes' => 'nullable|string',
            'signature_image' => 'required_if:signature_type,1|image|max:10240', // 10MB max
            'signature_document' => 'required_if:signature_type,2|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Calculate Year and Semester for display purposes
        $year = date('Y', strtotime('now'));
        $now = date('Y-m-d', strtotime('now'));

        $semester2startyear = date('m', strtotime($now)) == 12 ? $year : (date('m', strtotime($now)) == 1 ? (int) $year - 1 : $year);
        $semester2endyear = date('m', strtotime($now)) == 1 ? $year : (int) $year + 1;

        if($now >= date('Y-m-d', strtotime($year."-06-15")) && $now <= date('Y-m-d', strtotime($year."-07-10"))){
            $semester = 1;
        }else if($now >= date('Y-m-d', strtotime($semester2startyear."-12-15")) && $now <= date('Y-m-d', strtotime($semester2endyear."-01-10"))){
            $year = $semester2startyear;
            $semester = 2;
        }else{
            $semester = 1;
        }

        try {
            DB::beginTransaction();

            $surveyModel = Survey::findOrFail($id);

            // Check existing response
            $existingResponse = SurveyResponse::where('user_id', Auth::id())
                ->where('survey_name', $surveyModel->name)
                ->where('year', $year)
                ->where('semester', $semester)
                ->first();

            if ($existingResponse) {
                // If exists but confirmed, error
                $confirmed = SurveyResponseConfirmation::where('survey_response_id', $existingResponse->id)->exists();
                if ($confirmed) {
                     return response()->json(['message' => 'Survey already submitted and confirmed.'], 409);
                }
            }

            // 1. Save Survey Response
            $surveyResponseModel = new SurveyResponse();
            $surveyResponseModel->user_id = Auth::user()->id;
            $surveyResponseModel->year = $year;
            $surveyResponseModel->semester = $semester;
            $surveyResponseModel->survey_name = $surveyModel->name;
            $surveyResponseModel->survey_description = $surveyModel->description;
            $surveyResponseModel->survey_status = $surveyModel->status;
            $surveyResponseModel->save();

            $surveyResponseId = $surveyResponseModel->id;

            // 2. Save Customer Details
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

            // 3. Save Question Responses
            $tempSRQ = ['id' => '', 'name' => '', 'order' => ''];
            $tempSRQD = ['id' => '', 'name' => '', 'order' => '', 'sqd_id' => ''];

            // Fetch all question list IDs to sort them
            $qListIds = array_column($request->response_question_list, 'survey_question_list_id');
            $qLists = SurveyQuestionList::with('surveyQuestionDetail.surveyQuestion')
                ->whereIn('id', $qListIds)
                ->get()
                ->keyBy('id');

            // Sort request data based on DB structure
            $sortedResponseList = collect($request->response_question_list)->sortBy(function($item) use ($qLists) {
                $ql = $qLists[$item['survey_question_list_id']] ?? null;
                if (!$ql) return 0;
                
                // Safety checks
                $sqOrder = $ql->surveyQuestionDetail?->surveyQuestion?->order ?? 0;
                $sqdOrder = $ql->surveyQuestionDetail?->order ?? 0;
                $qlOrder = $ql->order ?? 0;

                return sprintf('%09d%09d%09d', 
                    $sqOrder,
                    $sqdOrder,
                    $qlOrder
                );
            });

            foreach ($sortedResponseList as $row) {
                $surveyQuestionListModel = $qLists[$row['survey_question_list_id']] ?? null;
                if (!$surveyQuestionListModel) continue;

                $surveyResponseQuestionListModel = new SurveyResponseQuestionList();
                $surveyResponseQuestionModel = new SurveyResponseQuestion();
                $surveyResponseQuestionDetailModel = new SurveyResponseQuestionDetail();

                // Handle Question Level
                if (
                    $tempSRQ['name'] != $surveyQuestionListModel->surveyQuestionDetail?->surveyQuestion?->name 
                    ||
                    $tempSRQ['order'] != $surveyQuestionListModel->surveyQuestionDetail?->surveyQuestion?->order
                ) {
                    $tempSRQ['name'] = $surveyQuestionListModel->surveyQuestionDetail?->surveyQuestion?->name;
                    $tempSRQ['order'] = $surveyQuestionListModel->surveyQuestionDetail?->surveyQuestion?->order;

                    $surveyResponseQuestionModel->survey_response_id = $surveyResponseId;
                    $surveyResponseQuestionModel->survey_question_name = $tempSRQ['name'];
                    $surveyResponseQuestionModel->survey_question_order = $tempSRQ['order'];
                    $surveyResponseQuestionModel->save();
                    $tempSRQ['id'] = $surveyResponseQuestionModel->id;
                }
                
                // Handle Detail Level
                if (
                    $tempSRQD['name'] != $surveyQuestionListModel->surveyQuestionDetail?->name 
                    ||
                    $tempSRQD['order'] != $surveyQuestionListModel->surveyQuestionDetail?->order
                    ||
                    $tempSRQD['sqd_id'] != $surveyQuestionListModel->surveyQuestionDetail?->id
                ) {
                    $tempSRQD['name'] = $surveyQuestionListModel->surveyQuestionDetail?->name;
                    $tempSRQD['order'] = $surveyQuestionListModel->surveyQuestionDetail?->order;
                    $tempSRQD['sqd_id'] = $surveyQuestionListModel->surveyQuestionDetail?->id;

                    $surveyResponseQuestionDetailModel->survey_response_question_id = $tempSRQ['id'];
                    $surveyResponseQuestionDetailModel->survey_question_detail_name = $tempSRQD['name'];
                    $surveyResponseQuestionDetailModel->survey_question_detail_order = $tempSRQD['order'];
                    $surveyResponseQuestionDetailModel->save();
                    $tempSRQD['id'] = $surveyResponseQuestionDetailModel->id;
                }
               
                $surveyResponseQuestionListModel->survey_response_question_detail_id = $tempSRQD['id'];
                $surveyResponseQuestionListModel->survey_question_lists_order = $surveyQuestionListModel->order;
                $surveyResponseQuestionListModel->survey_question_lists_type = $surveyQuestionListModel->type;
                $surveyResponseQuestionListModel->survey_question_lists_text = $surveyQuestionListModel->text;
                $surveyResponseQuestionListModel->value = $row['value'];

                $surveyResponseQuestionListModel->save();
            }

            // 4. Save Confirmation & Signature
            $confirmationModel = new SurveyResponseConfirmation();
            $confirmationModel->survey_response_id = $surveyResponseId;
            $confirmationModel->notes = $request->notes ?? '';
            $confirmationModel->signature_type = $request->signature_type;
            $confirmationModel->accessor_name = $request->accessor_name;
            $confirmationModel->accessor_duty = $request->accessor_duty;

            if ($confirmationModel->signature_type == 1) { // Digital
                $extension = $request->file('signature_image')->getClientOriginalExtension();
                $confirmationModel->signature_image_path = time().'.'.$extension;
                Storage::putFileAs('public/survey', $request->file('signature_image'), $confirmationModel->signature_image_path);
            } else { // Document
                $extension = $request->file('signature_document')->getClientOriginalExtension();
                $confirmationModel->signature_document_path = time().'.'.$extension;
                Storage::putFileAs('public/survey', $request->file('signature_document'), $confirmationModel->signature_document_path);
            }

            $confirmationModel->save();

            DB::commit();

            // 5. Dispatch Event AFTER commit so a notification/email failure can
            // never roll back an already-saved survey. Isolated in its own
            // try/catch for the same reason — the submission has succeeded.
            try {
                SatisfactoryCustomerSurveySubmitEvent::dispatch($surveyResponseModel);
            } catch (\Throwable $notifyError) {
                Log::error('Survey submit notification failed: '.$notifyError->getMessage());
            }

            return response()->json([
                'message' => 'Survey submitted successfully',
                'data' => $surveyResponseModel->load('surveyResponseConfirmation')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to submit survey',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
