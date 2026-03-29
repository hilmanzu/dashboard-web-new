<?php

namespace Database\Seeders;

use App\Models\Survey;
use App\Models\SurveyCustomer;
use App\Models\SurveyCustomerDetail;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionDetail;
use App\Models\SurveyQuestionList;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DefaultSurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $request = new Request();
        $request->setMethod('POST');

        $surveyInput = $this->infrastructureUtilSurveyData();
        $request->request->add($surveyInput);

        $this->saveToDB($request);
        
        $request = new Request();
        $request->setMethod('POST');

        $surveyInput = $this->lngRegastificationSurveyData();
        $request->request->add($surveyInput);
        $this->saveToDB($request);
    }
    

    private function saveToDB($request)
    {
        try {
            DB::beginTransaction();
            $surveyModel = new Survey();
            $surveyModel->name = $request->survey['name'];
            $surveyModel->description = '';
            $surveyModel->status = 1;
            $surveyModel->save();
            
            $surveyId = $surveyModel->id;
           
            foreach ($request->survey_customer as $row) {
                $surveyCustomerModel = new SurveyCustomer();
                $surveyCustomerModel->survey_id = $surveyId;
                $surveyCustomerModel->user_id = $row['user_id'];
                $surveyCustomerModel->save();
            }

            foreach ($request->survey_customer_detail as $row) {
                $surveyCustomerDetailModel = new SurveyCustomerDetail();
                $surveyCustomerDetailModel->survey_id = $surveyId;
                $surveyCustomerDetailModel->order = $row['order'];
                $surveyCustomerDetailModel->type = $row['type'];
                $surveyCustomerDetailModel->text = $row['text'];
                $surveyCustomerDetailModel->placeholder = $row['placeholder'];
                $surveyCustomerDetailModel->is_prefilled = $row['is_prefilled'];

                $surveyCustomerDetailModel->save();
            }


            foreach ($request->survey_questions as $question) {
                $surveyQuestionModel = new SurveyQuestion();
                $surveyQuestionModel->survey_id = $surveyId;
                $surveyQuestionModel->name = $question['name'];
                $surveyQuestionModel->order = $question['order'];
                $surveyQuestionModel->save();

                $surveyQuestionId = $surveyQuestionModel->id;

                foreach ($question['question_details'] as $questionDetail) {
                    $surveyQuestionDetailModel = new SurveyQuestionDetail();
                    $surveyQuestionDetailModel->survey_question_id = $surveyQuestionId;
                    $surveyQuestionDetailModel->name = $questionDetail['name'];
                    $surveyQuestionDetailModel->order = $questionDetail['order'];

                    $surveyQuestionDetailModel->save();
                    $surveyQuestionDetailId = $surveyQuestionDetailModel->id;

                    foreach ($questionDetail['question_lists'] as $questionList) {
                        $surveyQuestionList = new SurveyQuestionList();
                        $surveyQuestionList->survey_question_detail_id = $surveyQuestionDetailId;
                        $surveyQuestionList->order = $questionList['order'];
                        $surveyQuestionList->text = $questionList['text'];
                        $surveyQuestionList->type = $questionList['type'];
                        $surveyQuestionList->save();
                    }
                }
            }

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }

    private function infrastructureUtilSurveyData()
    {
        $surveyInput = [];
        $surveyInput['survey'] = [];
        $surveyInput['survey']['name'] = "Infrastructure Utilization";
       
        $surveyInput['survey_customer'] = [];
        $surveyInput['survey_customer'][0]['user_id'] = 1;

        $surveyInput['survey_customer_detail'] = [];
        $surveyInput['survey_customer_detail'][0]['order'] = 1;
        $surveyInput['survey_customer_detail'][0]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][0]['text'] = "Company Name";

        $surveyInput['survey_customer_detail'][0]['placeholder'] = "Isi dengan Nama Perusahaan - Divisi/Area";
        $surveyInput['survey_customer_detail'][0]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][1]['order'] = 2;
        $surveyInput['survey_customer_detail'][1]['type'] = SurveyCustomerDetail::TYPE_PARAGPAPH;
        $surveyInput['survey_customer_detail'][1]['text'] = "Address";

        $surveyInput['survey_customer_detail'][1]['placeholder'] = "Isi dengan Alamat Perusahaan";
        $surveyInput['survey_customer_detail'][1]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][2]['order'] = 3;
        $surveyInput['survey_customer_detail'][2]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][2]['text'] = "Phone Number";

        $surveyInput['survey_customer_detail'][2]['placeholder'] = "Isi dengan No. Telp Responden";
        $surveyInput['survey_customer_detail'][2]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][3]['order'] = 4;
        $surveyInput['survey_customer_detail'][3]['type'] = SurveyCustomerDetail::TYPE_DATETIME;
        $surveyInput['survey_customer_detail'][3]['text'] = "Assessment Date";

        $surveyInput['survey_customer_detail'][3]['placeholder'] = "Isi dengan tanggal pengisian survey";
        $surveyInput['survey_customer_detail'][3]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][4]['order'] = 5;
        $surveyInput['survey_customer_detail'][4]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][4]['text'] = "Assessment Period";

        $surveyInput['survey_customer_detail'][4]['placeholder'] = "Isi dengan periode asesmen";
        $surveyInput['survey_customer_detail'][4]['is_prefilled'] = true;

        $surveyInput['survey_customer_detail'][5]['order'] = 6;
        $surveyInput['survey_customer_detail'][5]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][5]['text'] = "Business Category";

        $surveyInput['survey_customer_detail'][5]['placeholder'] = "Isi dengan kategori bisnis perusahaan";
        $surveyInput['survey_customer_detail'][5]['is_prefilled'] = false;

        //-------------------------------------------------------------------------------
        //------------------------------- SERVICE PERFORMANCE ---------------------------
        //-------------------------------------------------------------------------------

        $surveyInput['survey_questions'] = [];
        $surveyInput['survey_questions'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['name'] = "Service Performance";
        $surveyInput['survey_questions'][0]['question_details'] = [];

        // SECTION : Access

        $surveyInput['survey_questions'][0]['question_details'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][0]['name'] = "Access";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['text'] = "Ease of Coordination";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['text'] = "Ease for achieve any information";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['type'] = 1;

        // SECTION : Competency
        $surveyInput['survey_questions'][0]['question_details'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['name'] = "Competency";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['text'] = "Support vessel capability in assist LNG Carrier during STS Operation";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['text'] = "Regasification of LNG with Customer capacity required";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][2]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][2]['text'] = "STS Operation between LNG Carrier and FSRU Lampung";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][2]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][3]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][3]['text'] = "Timeliness in accordance with a predetermined schedule";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][3]['type'] = 1;

        // SECTION : Courtesy
        $surveyInput['survey_questions'][0]['question_details'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][2]['name'] = "Courtesy";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['text'] = "Attitude and friendliness in communicating";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['text'] = "Fluency in the implementation of coordination meeting";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['type'] = 1;

        // SECTION : Reliability
        $surveyInput['survey_questions'][0]['question_details'][3]['order'] = 4;
        $surveyInput['survey_questions'][0]['question_details'][3]['name'] = "Reliability";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['text'] = "Accuracy of custody measuring instrument of LNG in delivery point";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['text'] = "Accuracy of custody measuring instrument of gas in delivery point";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['text'] = "BOG management during storaging of LNG";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['order'] = 4;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['text'] = "Billing accuracy of Gas/LNG usage";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][4]['order'] = 5;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][4]['text'] = "Equipments reliability to deliver gas/LNG";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][4]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][5]['order'] = 6;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][5]['text'] = "Regasification up to maximum capacity";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][5]['type'] = 1;

        // SECTION : Responsiveness
        $surveyInput['survey_questions'][0]['question_details'][4]['order'] = 5;
        $surveyInput['survey_questions'][0]['question_details'][4]['name'] = "Responsiveness";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['text'] = "Attitudes responsive to Customer needs";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['text'] = "Response to Customer's complaint  (if any)";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['type'] = 1;

        // SECTION : Security / Safety
        $surveyInput['survey_questions'][0]['question_details'][5]['order'] = 6;
        $surveyInput['survey_questions'][0]['question_details'][5]['name'] = "Security / Safety";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['text'] = "Safety of using Gas / LNG during the delivery period";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['text'] = "Sense of safety while in the area of operation of PGN LNG";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['text'] = "Sense of security during a visit to the PGN LNG office throughout the area";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['type'] = 1;

        // SECTION : Tangible
        $surveyInput['survey_questions'][0]['question_details'][6]['order'] = 7;
        $surveyInput['survey_questions'][0]['question_details'][6]['name'] = "Tangible";
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['text'] = "Appearance of Representative";
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['type'] = 1;


        //-------------------------------------------------------------------------------
        //------------------------------- PRODUCT PERFORMANCE ---------------------------
        //-------------------------------------------------------------------------------

        $surveyInput['survey_questions'][1]['order'] = 2;
        $surveyInput['survey_questions'][1]['name'] = "Product Performance";
        $surveyInput['survey_questions'][1]['question_details'] = [];

         // SECTION : Responsiveness
         $surveyInput['survey_questions'][1]['question_details'][0]['order'] = 1;
         $surveyInput['survey_questions'][1]['question_details'][0]['name'] = "Quality";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'] = [];
 
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['order'] = 1;
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['text'] = "Gas/LNG quality";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['type'] = 1;
 
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['order'] = 2;
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['text'] = "Compliance of Gas / LNG delivery request with realization of distribution";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['type'] = 1;

         return $surveyInput;
    }

    private function lngRegastificationSurveyData()
    {
        $surveyInput = [];
        $surveyInput['survey'] = [];
        $surveyInput['survey']['name'] = "LNG Regasification";
       
        $surveyInput['survey_customer'] = [];
        $surveyInput['survey_customer'][0]['user_id'] = 1;

        $surveyInput['survey_customer_detail'] = [];
        $surveyInput['survey_customer_detail'][0]['order'] = 1;
        $surveyInput['survey_customer_detail'][0]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][0]['text'] = "Company Name";

        $surveyInput['survey_customer_detail'][0]['placeholder'] = "Isi dengan Nama Perusahaan - Divisi/Area";
        $surveyInput['survey_customer_detail'][0]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][1]['order'] = 2;
        $surveyInput['survey_customer_detail'][1]['type'] = SurveyCustomerDetail::TYPE_PARAGPAPH;
        $surveyInput['survey_customer_detail'][1]['text'] = "Address";

        $surveyInput['survey_customer_detail'][1]['placeholder'] = "Isi dengan Alamat Perusahaan";
        $surveyInput['survey_customer_detail'][1]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][2]['order'] = 3;
        $surveyInput['survey_customer_detail'][2]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][2]['text'] = "Phone Number";

        $surveyInput['survey_customer_detail'][2]['placeholder'] = "Isi dengan No. Telp Responden";
        $surveyInput['survey_customer_detail'][2]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][3]['order'] = 4;
        $surveyInput['survey_customer_detail'][3]['type'] = SurveyCustomerDetail::TYPE_DATETIME;
        $surveyInput['survey_customer_detail'][3]['text'] = "Assessment Date";

        $surveyInput['survey_customer_detail'][3]['placeholder'] = "Isi dengan tanggal pengisian survey";
        $surveyInput['survey_customer_detail'][3]['is_prefilled'] = false;

        $surveyInput['survey_customer_detail'][4]['order'] = 5;
        $surveyInput['survey_customer_detail'][4]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][4]['text'] = "Assessment Period";

        $surveyInput['survey_customer_detail'][4]['placeholder'] = "Isi dengan periode asesmen";
        $surveyInput['survey_customer_detail'][4]['is_prefilled'] = true;

        $surveyInput['survey_customer_detail'][5]['order'] = 6;
        $surveyInput['survey_customer_detail'][5]['type'] = SurveyCustomerDetail::TYPE_SHORT_ANSWER;
        $surveyInput['survey_customer_detail'][5]['text'] = "Business Category";

        $surveyInput['survey_customer_detail'][5]['placeholder'] = "Isi dengan kategori bisnis perusahaan";
        $surveyInput['survey_customer_detail'][5]['is_prefilled'] = false;

        //-------------------------------------------------------------------------------
        //------------------------------- SERVICE PERFORMANCE ---------------------------
        //-------------------------------------------------------------------------------

        $surveyInput['survey_questions'] = [];
        $surveyInput['survey_questions'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['name'] = "Service Performance";
        $surveyInput['survey_questions'][0]['question_details'] = [];

        // SECTION : Access

        $surveyInput['survey_questions'][0]['question_details'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][0]['name'] = "Access";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['text'] = "Ease of Coordination";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['text'] = "Ease for achieve any information";
        $surveyInput['survey_questions'][0]['question_details'][0]['question_lists'][1]['type'] = 1;

        // SECTION : Competency
        $surveyInput['survey_questions'][0]['question_details'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['name'] = "Competency";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['text'] = "Ability in the delivery of gas/LNG";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['text'] = "Information delivery regarding markets condition of gas/LNG";
        $surveyInput['survey_questions'][0]['question_details'][1]['question_lists'][1]['type'] = 1;

        // SECTION : Courtesy
        $surveyInput['survey_questions'][0]['question_details'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][2]['name'] = "Courtesy";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['text'] = "Attitude and friendliness in communicating";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['text'] = "Fluency in the implementation of coordination meeting";
        $surveyInput['survey_questions'][0]['question_details'][2]['question_lists'][1]['type'] = 1;

        // SECTION : Reliability
        $surveyInput['survey_questions'][0]['question_details'][3]['order'] = 4;
        $surveyInput['survey_questions'][0]['question_details'][3]['name'] = "Reliability";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['text'] = "Accuracy of custody measuring instrument of gas/LNG";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['text'] = "Billing accuracy of Gas/LNG usage";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][1]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['text'] = "Supply gas/LNG continuity";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][2]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['order'] = 4;
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['text'] = "Equipments reliability to deliver gas/LNG";
        $surveyInput['survey_questions'][0]['question_details'][3]['question_lists'][3]['type'] = 1;


        // SECTION : Responsiveness
        $surveyInput['survey_questions'][0]['question_details'][4]['order'] = 5;
        $surveyInput['survey_questions'][0]['question_details'][4]['name'] = "Responsiveness";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['text'] = "Attitudes responsive to Customer needs";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['text'] = "Response to Customer's complaint  (if any)";
        $surveyInput['survey_questions'][0]['question_details'][4]['question_lists'][1]['type'] = 1;

        // SECTION : Security / Safety
        $surveyInput['survey_questions'][0]['question_details'][5]['order'] = 6;
        $surveyInput['survey_questions'][0]['question_details'][5]['name'] = "Security / Safety";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['text'] = "Safety of using Gas / LNG during the delivery period";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][0]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['order'] = 2;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['text'] = "Sense of safety while in the area of operation of PGN LNG";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][1]['type'] = 1;

        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['order'] = 3;
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['text'] = "Sense of security during a visit to the PGN LNG office throughout the area";
        $surveyInput['survey_questions'][0]['question_details'][5]['question_lists'][2]['type'] = 1;

        // SECTION : Tangible
        $surveyInput['survey_questions'][0]['question_details'][6]['order'] = 7;
        $surveyInput['survey_questions'][0]['question_details'][6]['name'] = "Tangible";
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'] = [];

        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['order'] = 1;
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['text'] = "Appearance of Representative";
        $surveyInput['survey_questions'][0]['question_details'][6]['question_lists'][0]['type'] = 1;


        //-------------------------------------------------------------------------------
        //------------------------------- PRODUCT PERFORMANCE ---------------------------
        //-------------------------------------------------------------------------------

        $surveyInput['survey_questions'][1]['order'] = 2;
        $surveyInput['survey_questions'][1]['name'] = "Product Performance";
        $surveyInput['survey_questions'][1]['question_details'] = [];

         // SECTION : Responsiveness
         $surveyInput['survey_questions'][1]['question_details'][0]['order'] = 1;
         $surveyInput['survey_questions'][1]['question_details'][0]['name'] = "Quality";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'] = [];
 
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['order'] = 1;
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['text'] = "Gas/LNG quality";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][0]['type'] = 1;
 
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['order'] = 2;
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['text'] = "Compliance of Gas / LNG delivery request with realization of distribution";
         $surveyInput['survey_questions'][1]['question_details'][0]['question_lists'][1]['type'] = 1;

         return $surveyInput;
    }
}
