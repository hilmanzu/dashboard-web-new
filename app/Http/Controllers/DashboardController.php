<?php

namespace App\Http\Controllers;

use App\Http\Helper\OnedriveRest;
use Illuminate\Support\Facades\Log;
use App\Models\Survey;
use App\Models\SurveyConfig;
use App\Models\SurveyResponse;
use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\LNGSupplyProjection;
use App\Models\LNGNomination;

use App\Models\ProcessFSRU;
use App\Models\ProcessORF;
use App\Models\Keluhan;
use App\Models\LaytimeDemurrage;
use App\Models\Administration;
use App\Models\MasterSheet;
use DateTime;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
  private $komersial_divisi_id = '4';

  public function index()
  {
    $year = date('Y');

    $user = User::find(Auth::id());
    $data['user'] = $user;
    $data['notifications'] = auth()->user()->notifications;
    $data['surveySummary'] = [];
    $data['surveySummary']['semester_1'] = SurveyResponse::getSummary($year, 1);
    $data['surveySummary']['semester_2'] = SurveyResponse::getSummary($year, 2);
    $data['surveySummary']['total'] = ($data['surveySummary']['semester_1'] + $data['surveySummary']['semester_2']) / 2;

    if ($data['surveySummary']['semester_1'] === 0) {
      $data['surveySummary']['total'] = $data['surveySummary']['semester_2'];
    }

    if ($data['surveySummary']['semester_2'] === 0) {
      $data['surveySummary']['total'] = $data['surveySummary']['semester_1'];
    }

    $data['targetScore'] = SurveyConfig::where('year', $year)->value('target_value');

    $user = User::with(['userInfo'])->find(Auth::id());
    if (isset($user->userInfo) && !$user->isAdmin()) {
      if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
        $decoded = json_decode($user->userInfo->external_attributes, false);
        $data['division'] = $decoded->division;
        $data['duty'] = $decoded->duty;
        $data['department'] = $decoded->department;
        $data['type'] = 'Eksternal';
      } else {
        $data['division'] = $user->userInfo->division ? $user->userInfo->division->name : "";
        $data['duty'] = $user->userInfo->duty->name;
        $data['department'] = $user->userInfo->department ? $user->userInfo->department->name : "";
        $data['type'] = 'Internal';
      }
    } else {
      $data['department'] = '-';
      $data['division'] = '-';
      $data['duty'] = '-';
      $data['type'] = '-';
    }

    $lng_first_year = LaytimeDemurrage::selectRaw("YEAR(closing_custody_transfer_inspection) as year")->orderBy("closing_custody_transfer_inspection", 'asc')->whereNotNull('closing_custody_transfer_inspection')->first();
    $bog_first_year = ProcessFSRU::selectRaw("YEAR(Date) as year")->orderBy("Date", 'asc')->first();
    $energy_first_year = ProcessORF::selectRaw("YEAR(Date) as year")->orderBy("Date", 'asc')->first();
    $survey_first_year = SurveyResponse::selectRaw("YEAR(created_at) as year")->orderBy("created_at", 'asc')->first();


    $data['lng_first_year'] =  !is_null($lng_first_year) ?  $lng_first_year->year : date('Y');
    $data['bog_first_year'] =  !is_null($bog_first_year) ?  $bog_first_year->year : date('Y');
    $data['energy_first_year'] =  !is_null($energy_first_year) ?  $energy_first_year->year : date('Y');
    $data['survey_first_year'] =  !is_null($survey_first_year) ?  $survey_first_year->year : date('Y');
    $data['dashboardAccess'] = Auth::user()->dashboardAccess()->pluck('access_name')->toArray();

    $latestMasterSheet = MasterSheet::getLatestEntry();
    $data['tanks'] = $latestMasterSheet->tanks ?? [];
    $data['date'] = Carbon::parse($latestMasterSheet->date ?? now())->format('d F Y');

    $data['remaining_inventory_pgn_m3'] = number_format($latestMasterSheet->tankInventory->pgn_m3 ?? 0, 2);
    $data['remaining_inventory_pgn_mmbtu'] = number_format($latestMasterSheet->tankInventory->pgn_mmbtu ?? 0, 2);
    $data['remaining_inventory_pln_m3'] = number_format($latestMasterSheet->tankInventory->pln_m3 ?? 0, 2);
    $data['remaining_inventory_pln_mmbtu'] = number_format($latestMasterSheet->tankInventory->pln_mmbtu ?? 0, 2);


    // $data['keluhan_aktif'] = Keluhan::selectRaw("COUNT(id) as total_data")->where('status', '!=', '3')->first()->total_data;
    // $data['keluhan_done'] = Keluhan::selectRaw("COUNT(id) as total_data")->where('status', '3')->first()->total_data;

    // dd($data);
    return view('dashboard.index', $data);
  }

  public function updateYear(Request $request)
  {
    $year = $request->input('year');

    // Update the data based on the selected year
    $data['surveySummary']['semester_1'] = SurveyResponse::getSummary($year, 1);
    $data['surveySummary']['semester_2'] = SurveyResponse::getSummary($year, 2);
    $data['surveySummary']['total'] = ($data['surveySummary']['semester_1'] + $data['surveySummary']['semester_2']) / 2;

    if ($data['surveySummary']['semester_1'] === 0) {
      $data['surveySummary']['total'] = $data['surveySummary']['semester_2'];
    }

    if ($data['surveySummary']['semester_2'] === 0) {
      $data['surveySummary']['total'] = $data['surveySummary']['semester_1'];
    }

    $data['targetScore'] = SurveyConfig::where('year', $year)->value('target_value');

    return response()->json(['success' => true, 'data' => $data]);
  }

  function get_keluhan_data()
  {
    $keluhan_open = Keluhan::where('status', '<', 3);
    $keluhan_closed = Keluhan::where('status', 3);

    if (Auth::user()->userInfo->type == '2') {
      $keluhan_open = $keluhan_open->where('company_id', Auth::user()->company_id);
      $keluhan_closed = $keluhan_closed->where('company_id', Auth::user()->company_id);
    } else {
      if (Auth::user()->userInfo->division_id != '4' && !Auth::user()->isDirekturUtama()) {
        $keluhan_open = $keluhan_open->where('divisi_terkait_id', Auth::user()->userInfo->division_id);
        $keluhan_closed = $keluhan_closed->where('divisi_terkait_id', Auth::user()->userInfo->division_id);
      }
    }

    return response()->json(["open" => $keluhan_open->count(), "closed" => $keluhan_closed->count()]);
  }

  function get_lng_projection()
  {
    $data = array();

    $laytimeData = LaytimeDemurrage::select('ship_nomination_id');
    $laytimeDataYearly =  LaytimeDemurrage::select('ship_nomination_id')->whereRaw('YEAR(closing_custody_transfer_inspection) = YEAR(CURRENT_DATE())');

    if (Auth::user()->userInfo->type == 2) {
      $laytimeData = $laytimeData->where('company_id', Auth::user()->company_id);
      $laytimeDataYearly = $laytimeData->where('company_id', Auth::user()->company_id);
    }

    $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();
    $shipNominationYearlyIds = $laytimeDataYearly->pluck('ship_nomination_id')->toArray();


    $query_all_data = LNGSupplyProjection::selectRaw("SUM(realization) as realization")->where('administration_status', 'completed')->whereIn('ship_nomination_id', $shipNominationIds);
    $query_current_year = LNGSupplyProjection::selectRaw("SUM(realization) as realization")->where('administration_status', 'completed')->whereIn('ship_nomination_id', $shipNominationYearlyIds);

    if (Auth::user()->userInfo->type == 2) {
      $query_current_year = $query_current_year->where('company_id', Auth::user()->company_id);
      $query_all_data = $query_all_data->where('company_id', Auth::user()->company_id);
    }


    $data['current_year'] = number_format($query_current_year->first()->realization, 2, ',', '.');
    $data['all_data'] = number_format($query_all_data->first()->realization, 2, ',', '.');
    return response()->json($data);
  }

  // function get_lng_projection_chart(Request $request)
  // {
  //   $year = $request->year;
  //   $company = $request->company;
  //   $dataChart = array();
  //   $inputData = array(); // Array to store inputted data

  //   $isCurrentYear = $year ===  date('Y');
  //   $monthLength = $isCurrentYear ? date('n') : 12;

  //   for ($i = 1; $i <= $monthLength; $i++) {
  //     $dt = array();
  //     $maketime = mktime(0, 0, 0, $i, 1, $year);

  //     if ($company !== 'total') {
  //       $laytimeData = LaytimeDemurrage::select('ship_nomination_id')->whereRaw('MONTH(closing_custody_transfer_inspection) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(closing_custody_transfer_inspection) = YEAR("' . date('Y-m-d', $maketime) . '")')->whereNotNull('closing_custody_transfer_inspection')->where('cargo_owner', 'LIKE', '%' . $company . '%');
  //     } else {
  //       $laytimeData = LaytimeDemurrage::select('ship_nomination_id')->whereRaw('MONTH(closing_custody_transfer_inspection) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(closing_custody_transfer_inspection) = YEAR("' . date('Y-m-d', $maketime) . '")')->whereNotNull('closing_custody_transfer_inspection');
  //     }
  //     if (Auth::user()->userInfo->type == 2) {
  //       $laytimeData = $laytimeData->where('company_id', Auth::user()->company_id);
  //     }


  //     $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();

  //     if ($company !== 'total') {
  //       $y_data = LNGSupplyProjection::selectRaw("SUM(realization) as total_lng, MIN(realization) as min_lng, MAX(realization) as max_lng, COUNT(realization) as count_realization")->whereIn('ship_nomination_id', $shipNominationIds)->where('administration_status', 'completed')->where('cargo_owner', 'LIKE', '%' . $company . '%');
  //       $z_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")->whereIn('ship_nomination_id', $shipNominationIds)->where('administration_status', 'completed')->where('cargo_owner', 'LIKE', '%' . $company . '%');
  //     } else {
  //       $y_data = LNGSupplyProjection::selectRaw("SUM(realization) as total_lng, MIN(realization) as min_lng, MAX(realization) as max_lng, COUNT(realization) as count_realization")->whereIn('ship_nomination_id', $shipNominationIds)->where('administration_status', 'completed');
  //       $z_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")->whereIn('ship_nomination_id', $shipNominationIds)->where('administration_status', 'completed');
  //     }

  //     if (Auth::user()->userInfo->type == 2) {
  //       $y_data = $y_data->where('company_id', Auth::user()->company_id);
  //     }
  //     $dt['x'] = Date('M', $maketime);
  //     $dt['y'] = !is_null($y_data->first()->total_lng) ? (float) $y_data->first()->total_lng : 0;
  //     $dt['max'] = !is_null($y_data->first()->max_lng) ? (float) $y_data->first()->max_lng : 0;
  //     $dt['min'] = !is_null($y_data->first()->min_lng) ? (float) $y_data->first()->min_lng : 0;
  //     $dt['totsts'] = !is_null($z_data->first()->total_lng) ? (float) $z_data->first()->total_lng : 0;;
  //     $dt['mean'] = $dt['y'] == 0 ? 0 : $dt['y'] /  $y_data->first()->count_realization;
  //     // $dt['fillColor'] = '#242745';
  //     $dt['value'] = $dt['y'];
  //     array_push($dataChart, $dt);
  //     //store average by input
  //     array_push($inputData, $dt['y']);
  //   }

  //   // Calculate the ongoing day of the year
  //   if ($year == Carbon::now()->year) {
  //     $currentDayOfYear = Carbon::now()->dayOfYear;
  //   } else {
  //     $currentDayOfYear = $year;
  //     $startDate = Carbon::createFromDate($year, 1, 1); // January 1st of the given year
  //     $endDate = Carbon::createFromDate($year, 12, 31); // December 31st of the given year
  //     $currentDayOfYear = $startDate->diffInDays($endDate) + 1;
  //   }

  //   //calculate total and average
  //   $totalLngForYear = collect($dataChart)->sum('y');
  //   $averagests = collect($dataChart)->sum('y') / $currentDayOfYear;
  //   $averagLngForYear = round($averagests, 2);

  //   // Calculate average by sts
  //   $sts = collect($dataChart)->sum('totsts');
  //   $averageLngForInput = $sts > 0 ? $totalLngForYear / $sts : null;

  //   //STD Cargo
  //   $totalStdCargo = round($totalLngForYear / 130000, 2);

  //   //for comparing to current year
  //   $startDateComparison = Carbon::createFromDate(date('Y'), 1, 1); // January 1st of the given year
  //   $endDateComparison = Carbon::createFromDate(date('Y'), date('n'), date('j') - 1); // December 31st of the given year
  //   $currentDayOfYearComparison = $startDateComparison->diffInDays($endDateComparison) + 1;
  //   $currentMonth = date('n');

  //   $dataChartToCurrentMonth = array_filter($dataChart, function ($item) use ($currentMonth) {
  //     return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
  //   });

  //   //calculate total and average for comparin gto current year
  //   $totalLngForYearToCurrentMonth = collect($dataChartToCurrentMonth)->sum('y');
  //   $averagestsToCurrentMonth = collect($dataChartToCurrentMonth)->sum('y') / $currentDayOfYearComparison;
  //   $averagLngForYearToCurrentMonth = round($averagestsToCurrentMonth, 2);

  //   // Calculate average by sts for comparin gto current year
  //   $stsToCurrentMonth = collect($dataChartToCurrentMonth)->sum('totsts');
  //   $averageLngForInputToCurrentMonth = $stsToCurrentMonth > 0 ? $totalLngForYearToCurrentMonth / $stsToCurrentMonth : null;

  //   //STD Cargo
  //   $totalStdCargoToCurrentMonth = round($totalLngForYearToCurrentMonth / 130000, 2);

  //   // Total STS
  //   $stsToCurrentMonth = collect($dataChartToCurrentMonth)->sum('totsts');


  //   return response()->json([
  //     'data' => $dataChart,
  //     'std_cargo' => $totalStdCargo,
  //     'total_sts' => $sts,
  //     'total_lng_for_year' => $totalLngForYear,
  //     'average_lng_for_year' => $averagLngForYear,
  //     'average_lng_input' => $averageLngForInput,
  //     'data_to_current_month' => array_values($dataChartToCurrentMonth),
  //     'std_cargo_to_current_month' => $totalStdCargoToCurrentMonth,
  //     'total_sts_to_current_month' => $stsToCurrentMonth,
  //     'total_lng_for_year_to_current_month' => $totalLngForYearToCurrentMonth,
  //     'average_lng_for_year_to_current_month' => $averagLngForYearToCurrentMonth,
  //     'average_lng_input_to_current_month' => $averageLngForInputToCurrentMonth,
  //   ]);
  // }

  function get_lng_projection_chart(Request $request)
  {
    $year = $request->year;
    $company = $request->company;

    if ($company === 'all') {
      // Hitung masing-masing PGN dan PLN
      $companies = ['PGN', 'PLN'];
      $results = [];

      foreach ($companies as $comp) {
        $newRequest = clone $request;
        $newRequest->merge(['company' => $comp]);
        $results[strtolower($comp)] = $this->get_lng_projection_chart($newRequest)->getData(true);
      }

      return response()->json($results);
    }

    $dataChart = [];
    $inputData = [];

    $isCurrentYear = $year === date('Y');
    $monthLength = $isCurrentYear ? date('n') : 12;

    for ($i = 1; $i <= $monthLength; $i++) {
      $dt = [];
      $maketime = mktime(0, 0, 0, $i, 1, $year);

      if ($company !== 'total') {
        $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
          ->whereRaw('MONTH(sts_end_time) = MONTH(?) AND YEAR(sts_end_time) = YEAR(?)', [date('Y-m-d', $maketime), date('Y-m-d', $maketime)])
          ->whereNotNull('sts_end_time')
          ->where('cargo_owner', 'LIKE', '%' . $company . '%');
      } else {
        $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
          ->whereRaw('MONTH(sts_end_time) = MONTH(?) AND YEAR(sts_end_time) = YEAR(?)', [date('Y-m-d', $maketime), date('Y-m-d', $maketime)])
          ->whereNotNull('sts_end_time');
      }
      // if ($company !== 'total') {
      //   $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
      //     ->whereRaw('MONTH(closing_custody_transfer_inspection) = MONTH(?) AND YEAR(closing_custody_transfer_inspection) = YEAR(?)', [date('Y-m-d', $maketime), date('Y-m-d', $maketime)])
      //     ->whereNotNull('closing_custody_transfer_inspection')
      //     ->where('cargo_owner', 'LIKE', '%' . $company . '%');
      // } else {
      //   $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
      //     ->whereRaw('MONTH(closing_custody_transfer_inspection) = MONTH(?) AND YEAR(closing_custody_transfer_inspection) = YEAR(?)', [date('Y-m-d', $maketime), date('Y-m-d', $maketime)])
      //     ->whereNotNull('closing_custody_transfer_inspection');
      // }

      if (Auth::user()->userInfo->type == 2) {
        $laytimeData = $laytimeData->where('company_id', Auth::user()->company_id);
      }

      $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();

      if ($company !== 'total') {
        $y_data = LNGSupplyProjection::selectRaw("SUM(realization) as total_lng, MIN(realization) as min_lng, MAX(realization) as max_lng, COUNT(realization) as count_realization")
          ->whereIn('ship_nomination_id', $shipNominationIds)
          ->where('administration_status', 'completed')
          ->where('cargo_owner', 'LIKE', '%' . $company . '%');

        $z_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")
          ->whereIn('ship_nomination_id', $shipNominationIds)
          ->where('administration_status', 'completed')
          ->where('cargo_owner', 'LIKE', '%' . $company . '%');
      } else {
        $y_data = LNGSupplyProjection::selectRaw("SUM(realization) as total_lng, MIN(realization) as min_lng, MAX(realization) as max_lng, COUNT(realization) as count_realization")
          ->whereIn('ship_nomination_id', $shipNominationIds)
          ->where('administration_status', 'completed');

        $z_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")
          ->whereIn('ship_nomination_id', $shipNominationIds)
          ->where('administration_status', 'completed');
      }

      if (Auth::user()->userInfo->type == 2) {
        $y_data = $y_data->where('company_id', Auth::user()->company_id);
      }

      $y_result = $y_data->first();
      $z_result = $z_data->first();

      $dt['x'] = date('M', $maketime);
      $dt['y'] = $y_result && $y_result->total_lng !== null ? (float) $y_result->total_lng : 0;
      $dt['max'] = $y_result && $y_result->max_lng !== null ? (float) $y_result->max_lng : 0;
      $dt['min'] = $y_result && $y_result->min_lng !== null ? (float) $y_result->min_lng : 0;
      $dt['totsts'] = $z_result && $z_result->total_lng !== null ? (float) $z_result->total_lng : 0;
      $dt['mean'] = ($dt['y'] == 0 || $y_result->count_realization == 0) ? 0 : $dt['y'] / $y_result->count_realization;
      $dt['value'] = $dt['y'];

      $dataChart[] = $dt;
      $inputData[] = $dt['y'];
    }

    // Perhitungan hari dalam tahun
    if ($year == Carbon::now()->year) {
      $currentDayOfYear = Carbon::now()->dayOfYear;
    } else {
      $startDate = Carbon::createFromDate($year, 1, 1);
      $endDate = Carbon::createFromDate($year, 12, 31);
      $currentDayOfYear = $startDate->diffInDays($endDate) + 1;
    }

    // Total dan rata-rata
    $totalLngForYear = collect($dataChart)->sum('y');
    $averagests = $totalLngForYear / $currentDayOfYear;
    $averagLngForYear = round($averagests, 2);

    $sts = collect($dataChart)->sum('totsts');
    $averageLngForInput = $sts > 0 ? $totalLngForYear / $sts : null;

    $totalStdCargo = round($totalLngForYear / 130000, 2);

    // Untuk perbandingan dengan tahun berjalan
    $startDateComparison = Carbon::createFromDate(date('Y'), 1, 1);
    $endDateComparison = Carbon::createFromDate(date('Y'), date('n'), date('j') - 1);
    $currentDayOfYearComparison = $startDateComparison->diffInDays($endDateComparison) + 1;
    $currentMonth = date('n');

    $dataChartToCurrentMonth = array_filter($dataChart, function ($item) use ($currentMonth) {
      return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
    });

    $totalLngForYearToCurrentMonth = collect($dataChartToCurrentMonth)->sum('y');
    $averagestsToCurrentMonth = $totalLngForYearToCurrentMonth / $currentDayOfYearComparison;
    $averagLngForYearToCurrentMonth = round($averagestsToCurrentMonth, 2);

    $stsToCurrentMonth = collect($dataChartToCurrentMonth)->sum('totsts');
    $averageLngForInputToCurrentMonth = $stsToCurrentMonth > 0 ? $totalLngForYearToCurrentMonth / $stsToCurrentMonth : null;

    $totalStdCargoToCurrentMonth = round($totalLngForYearToCurrentMonth / 130000, 2);

    return response()->json([
      'data' => $dataChart,
      'std_cargo' => $totalStdCargo,
      'total_sts' => $sts,
      'total_lng_for_year' => $totalLngForYear,
      'average_lng_for_year' => $averagLngForYear,
      'average_lng_input' => $averageLngForInput,
      'data_to_current_month' => array_values($dataChartToCurrentMonth),
      'std_cargo_to_current_month' => $totalStdCargoToCurrentMonth,
      'total_sts_to_current_month' => $stsToCurrentMonth,
      'total_lng_for_year_to_current_month' => $totalLngForYearToCurrentMonth,
      'average_lng_for_year_to_current_month' => $averagLngForYearToCurrentMonth,
      'average_lng_input_to_current_month' => $averageLngForInputToCurrentMonth,
    ]);
  }

  function get_sts_chart(Request $request)
  {
    $year = $request->year;
    $endyear = $year;
    $startYear = $year - 10;

    $dataChart = array();
    for ($year = $startYear; $year <= $endyear; $year++) {
      $dt = array();

      $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
        ->whereYear('closing_custody_transfer_inspection', $year)
        ->whereNotNull('closing_custody_transfer_inspection');

      if (Auth::user()->userInfo->type == 2) {
        $laytimeData = $laytimeData->where('company_id', Auth::user()->company_id);
      }

      $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();

      $y_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")
        ->whereIn('ship_nomination_id', $shipNominationIds)
        ->where('administration_status', 'completed');

      if (Auth::user()->userInfo->type == 2) {
        $y_data = $y_data->where('company_id', Auth::user()->company_id);
      }

      $dt['x'] = $year;
      $dt['y'] = !is_null($y_data->first()->total_lng) ? (float)$y_data->first()->total_lng : 0;
      $dt['fillColor'] = '#00CFE8';
      array_push($dataChart, $dt);
    }

    return response()->json($dataChart);
  }

function get_bog_chart(Request $request)
  {
    if ($request->type === "fsru") {
      try {
        DB::connection('mysql_simom')->getPdo();
        $year = $request->year;
        $dataChart = array();
        for ($i = 1; $i <= 12; $i++) {
          $dt = array();
          $maketime = mktime(0, 0, 0, $i, 1, $year);

          $bog_count_monthly = ProcessFSRU::selectRaw("
            COUNT(Total_NG_Consumption) as total_ng,
            COUNT(LNG_GHV) as total_ghv,
            COUNT(LNG_Density) as total_density
          ")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first();
          $bog_monthly = ProcessFSRU::selectRaw("
            SUM(Total_NG_Consumption) as total_ng,
            SUM(LNG_GHV) as total_ghv,
            SUM(LNG_Density) as total_density,
            MIN(Total_NG_Consumption) as min_ng,
            MIN(LNG_GHV) as min_ghv,
            MIN(LNG_Density) as min_density,
            MAX(Total_NG_Consumption) as max_ng,
            MAX(LNG_GHV) as max_ghv,
            MAX(LNG_Density) as max_density
          ")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first();

          $total_ng_monthly = is_null($bog_monthly->total_ng) ? 0 : $bog_monthly->total_ng / $bog_count_monthly->total_ng;
          $lng_ghv_monthly = is_null($bog_monthly->total_ghv) ? 0 : $bog_monthly->total_ghv / $bog_count_monthly->total_ghv;
          $lng_density_monthly = is_null($bog_monthly->total_density) ? 0 : $bog_monthly->total_density / $bog_count_monthly->total_density;

          $min_ng_monthly = is_null($bog_monthly->min_ng) ? 0 : $bog_monthly->min_ng;
          $min_lng_ghv_monthly = is_null($bog_monthly->min_ghv) ? 0 : $bog_monthly->min_ghv;
          $min_lng_density_monthly = is_null($bog_monthly->min_density) ? 0 : $bog_monthly->min_density;

          $max_ng_monthly = is_null($bog_monthly->max_ng) ? 0 : $bog_monthly->max_ng;
          $max_lng_ghv_monthly = is_null($bog_monthly->max_ghv) ? 0 : $bog_monthly->max_ghv;
          $max_lng_density_monthly = is_null($bog_monthly->max_density) ? 0 : $bog_monthly->max_density;


          if ($total_ng_monthly != 0 && $lng_ghv_monthly != 0 && $lng_density_monthly != 0) {
            $bog_monthly = (($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100;
            $dt['y'] = number_format((($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100, 5, '.', ',');
          } else {
            $bog_monthly = 0;
            $dt['y'] = 0;
          }

          if ($min_ng_monthly != 0 && $min_lng_ghv_monthly != 0 && $min_lng_density_monthly != 0) {
            $min_bog_monthly = (($min_ng_monthly / $min_lng_ghv_monthly / $min_lng_density_monthly) / 170000) * 100;
          } else {
            $min_bog_monthly = 0;
          }

          if ($max_ng_monthly != 0 && $max_lng_ghv_monthly != 0 && $max_lng_density_monthly != 0) {
            $max_bog_monthly = (($max_ng_monthly / $max_lng_ghv_monthly / $max_lng_density_monthly) / 170000) * 100;
          } else {
            $max_bog_monthly = 0;
          }

          $dt['x'] = Date('M', $maketime);
          $dt['fillColor'] = '#00CFE8';
          $dt['y'] = number_format($dt['y'], 5, '.', ',');
          $dt['mean'] = number_format($dt['y'], 5, ',', '.');
          $dt['min'] = $min_bog_monthly == 0 ? 0 : number_format($min_bog_monthly, 5, ',', '.');
          $dt['max'] = $max_bog_monthly == 0 ? 0 : number_format($max_bog_monthly, 5, ',', '.');
          array_push($dataChart, $dt);
        }
        return response()->json($dataChart);
      } catch (\Exception $e) {
        abort(500, $e->getMessage());
        // abort(500, 'Can\'t connect to SIMOM database');
      }
    } elseif ($request->type === "tua") {
      try {
        $year = $request->year;
        $company = strtolower($request->company);

        $result = [];

        for ($i = 1; $i <= 12; $i++) {
          $maketime = mktime(0, 0, 0, $i, 1, $year);
          $month = date('M', $maketime);

          $query = DB::table('master_sheet')
            ->join('bog', 'master_sheet.bog_id', '=', 'bog.id')
            ->whereMonth('master_sheet.date', $i)
            ->whereYear('master_sheet.date', $year);

          if ($company === 'pgnpln') {
            $data = $query->selectRaw("
                    AVG(bog.pln_percentage) as avg_pln,
                    MIN(bog.pln_percentage) as min_pln,
                    MAX(bog.pln_percentage) as max_pln,
                    AVG(bog.pgn_percentage) as avg_pgn,
                    MIN(bog.pgn_percentage) as min_pgn,
                    MAX(bog.pgn_percentage) as max_pgn
                ")->first();

            $result['pln'][] = [
              'x' => $month,
              'y' => number_format($data->avg_pln * 100 ?? 0, 5, '.', ','),
              'min' => number_format($data->min_pln * 100 ?? 0, 5, ',', '.'),
              'max' => number_format($data->max_pln * 100 ?? 0, 5, ',', '.'),
              'mean' => number_format($data->avg_pln * 100 ?? 0, 5, ',', '.')
            ];

            $result['pgn'][] = [
              'x' => $month,
              'y' => number_format($data->avg_pgn * 100 ?? 0, 5, '.', ','),
              'min' => number_format($data->min_pgn * 100 ?? 0, 5, ',', '.'),
              'max' => number_format($data->max_pgn * 100 ?? 0, 5, ',', '.'),
              'mean' => number_format($data->avg_pgn * 100 ?? 0, 5, ',', '.')
            ];
          } elseif ($company === 'total') {
            $data = $query->selectRaw("
                    AVG(bog.total_percentage) as avg_val,
                    MIN(bog.total_percentage) as min_val,
                    MAX(bog.total_percentage) as max_val")->first();

            $result[] = [
              'x' => $month,
              'y' => number_format($data->avg_val * 100 ?? 0, 5, '.', ','),
              'min' => number_format($data->min_val * 100 ?? 0, 5, ',', '.'),
              'max' => number_format($data->max_val * 100 ?? 0, 5, ',', '.'),
              'mean' => number_format($data->avg_val * 100 ?? 0, 5, ',', '.')
            ];
          } else {
            $column = $company === 'pln' ? 'pln_percentage' : 'pgn_percentage';

            $data = $query->selectRaw("
                    AVG(bog.$column) as avg_val,
                    MIN(bog.$column) as min_val,
                    MAX(bog.$column) as max_val
                ")->first();

            $result[] = [
              'x' => $month,
              'y' => number_format($data->avg_val * 100 ?? 0, 5, '.', ','),
              'min' => number_format($data->min_val * 100 ?? 0, 5, ',', '.'),
              'max' => number_format($data->max_val * 100 ?? 0, 5, ',', '.'),
              'mean' => number_format($data->avg_val * 100 ?? 0, 5, ',', '.')
            ];
          }
        }

        return response()->json($result);
      } catch (\Exception $e) {
        abort(500, $e->getMessage());
      }
    } else {
      abort(500);
    }
  }

  protected function transpose($array_one)
  {
    $array_two = [];
    foreach ($array_one as $key => $item) {
      foreach ($item as $subkey => $subitem) {
        $array_two[$subkey][$key] = $subitem;
      }
    }
    return $array_two;
  }

  public function get_send_out_chart(Request $request)
  {
    $yearNow = $request->year;
    $yearComparison = $request->yearComparison;

    $data = MasterSheet::getCumulativeEachMontOnYear($yearNow);
    $dataComparison = $yearComparison !== null ? MasterSheet::getCumulativeEachMontOnYear($yearComparison) : null;

    $years = [];

    $years[] = $yearNow;
    if ($yearComparison !== null) {
      $years[] = $yearComparison;
    }

    $types = [
      "PGN",
      "PLN"
    ];

    $dataChart = [
      "seriesData" => [],
      "categories" => [],
    ];

    // $dataChart['categories'] = array_keys($data);

    foreach (array_keys($data) as $key) {
      $month = DateTime::createFromFormat('!m', $key)->format('F');
      array_push($dataChart['categories'], $month);
    }

    foreach ($years as $year) {
      foreach ($types as $partner) {
        $dt = array();
        $seriesName = $partner;
        $transposedData = ($year === $yearNow) ? $this->transpose($data) :  $this->transpose($dataComparison);

        $dt['name'] = ($yearComparison === null) ? $seriesName : $seriesName . " " . $year;
        $dt['data'] = array_values($transposedData[$partner]);
        $dt['group'] = "Tahun " . $year;

        array_push($dataChart["seriesData"], $dt);
      }
    }

    return response()->json($dataChart);
  }

  //chart Penyaluran Gas
  function get_energy_chart(Request $request)
  {
    try {
      DB::connection('mysql_simom')->getPdo();
      $year = $request->year;
      $company = $request->company;
      $dataChart = array();
      $averageEnergyPerDayChart = array();
      $averageEnergyData = array();
      $inputData = array(); // Array to store inputted data
      $dataChartPgn = [];
      $dataChartPln = [];

      $isCurrentYear = $year ===  date('Y');
      $monthLength = $isCurrentYear ? date('n') : 12;

      if ($company === 'pgn' || $company === 'pln') {
        if ($company === 'pgn') {
          $column = 'pgn_mmbtu';
        } else {
          $column = 'pln_mmbtu';
        }

        for ($i = 1; $i <= $monthLength; $i++) {
          $dt = array();
          $maketime = mktime(0, 0, 0, $i, 1, $year);

          // $total_monthly_energy_data = ProcessORF::selectRaw("COUNT(Energy_Delivery) as mean_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->mean_eg;
          // $min_monthly_energy_data = ProcessORF::selectRaw("MIN(Energy_Delivery) as min_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->min_eg;
          // $max_monthly_energy_data = ProcessORF::selectRaw("MAX(Energy_Delivery) as max_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->max_eg;
          // $y_data = ProcessORF::selectRaw("SUM(Energy_Delivery) as monthly_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->monthly_eg;

          $total_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('COUNT(send_out.' . $column . ') as mean_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->mean_eg;


          $min_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('MIN(send_out.' . $column . ') as min_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->min_eg;

          $max_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('MAX(send_out.' . $column . ') as max_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->max_eg;

          $y_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('SUM(send_out.' . $column . ') as monthly_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->monthly_eg;

          $y = !is_null($y_data) ? (float) $y_data : 0.00;

          $dt['x'] = Date('M', $maketime);
          $dt['y'] = round($y);
          // $dt['fillColor'] = '#28C76F';
          $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
          $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
          $dt['min'] = number_format($min_monthly_energy_data, 2, ',', '.');
          $dt['max'] = number_format($max_monthly_energy_data, 2, ',', '.');
          $dt['value'] = $dt['y'];
          array_push($dataChart, $dt);

          // Calculate average energy per Day
          // $daysInMonth = date('t', $maketime);
          // if ($i == date('n') && $year == date('Y')) {
          //   $daysInMonth = date('j') - 1; // Subtract 1 day for the ongoing month
          // }

          $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

          $averageEnergyData = [
            'x' => date('M', $maketime),
            'y' => round($averageEnergyPerDay, 2),
            'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'min' => 0,
            'max' => 0,
            'value' => number_format($averageEnergyPerDay)
          ];

          array_push($averageEnergyPerDayChart, $averageEnergyData);

          // Store inputted data for additional calculation
          array_push($inputData, $y);
        }
      } else if ($company === 'total') {
        for ($i = 1; $i <= $monthLength; $i++) {
          $dt = array();
          $maketime = mktime(0, 0, 0, $i, 1, $year);

          $total_monthly_energy_data = ProcessORF::selectRaw("COUNT(Energy_Delivery) as mean_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->mean_eg;
          $min_monthly_energy_data = ProcessORF::selectRaw("MIN(Energy_Delivery) as min_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->min_eg;
          $max_monthly_energy_data = ProcessORF::selectRaw("MAX(Energy_Delivery) as max_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->max_eg;
          $y_data = ProcessORF::selectRaw("SUM(Energy_Delivery) as monthly_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->monthly_eg;

          $y = !is_null($y_data) ? (float) $y_data * 1000 : 0.00;

          $dt['x'] = Date('M', $maketime);
          $dt['y'] = round($y);
          // $dt['fillColor'] = '#28C76F';
          $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
          $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
          $dt['min'] = number_format($min_monthly_energy_data * 1000, 2, ',', '.');
          $dt['max'] = number_format($max_monthly_energy_data * 1000, 2, ',', '.');
          $dt['value'] = $dt['y'];
          array_push($dataChart, $dt);

          // Calculate average energy per Day
          // $daysInMonth = date('t', $maketime);
          // if ($i == date('n') && $year == date('Y')) {
          //   $daysInMonth = date('j') - 1; // Subtract 1 day for the ongoing month
          // }
          $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

          $averageEnergyData = [
            'x' => date('M', $maketime),
            'y' => round($averageEnergyPerDay, 2),
            'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'min' => 0,
            'max' => 0,
            'value' => number_format($averageEnergyPerDay)
          ];

          array_push($averageEnergyPerDayChart, $averageEnergyData);

          // Store inputted data for additional calculation
          array_push($inputData, $y);
        }
      } else {
        $column = 'total_mmbtu'; // Default PGN & PLN
        for ($i = 1; $i <= $monthLength; $i++) {
          $maketime = mktime(0, 0, 0, $i, 1, $year);

          foreach (['pgn_mmbtu' => &$dataChartPgn, 'pln_mmbtu' => &$dataChartPln] as $col => &$targetArray) {
            // Data per bulan
            $maketime = mktime(0, 0, 0, $i, 1, $year);

            $sum = DB::table('master_sheet')
              ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
              ->selectRaw("SUM(send_out.{$col}) as monthly_eg")
              ->whereRaw('MONTH(master_sheet.date) = ?', [$i])
              ->whereRaw('YEAR(master_sheet.date) = ?', [$year])
              ->first()->monthly_eg;

            $mean_count = DB::table('master_sheet')
              ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
              ->selectRaw("COUNT(send_out.{$col}) as mean_eg")
              ->whereRaw('MONTH(master_sheet.date) = ?', [$i])
              ->whereRaw('YEAR(master_sheet.date) = ?', [$year])
              ->first()->mean_eg;

            $min = DB::table('master_sheet')
              ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
              ->selectRaw("MIN(send_out.{$col}) as min_eg")
              ->whereRaw('MONTH(master_sheet.date) = ?', [$i])
              ->whereRaw('YEAR(master_sheet.date) = ?', [$year])
              ->first()->min_eg;

            $max = DB::table('master_sheet')
              ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
              ->selectRaw("MAX(send_out.{$col}) as max_eg")
              ->whereRaw('MONTH(master_sheet.date) = ?', [$i])
              ->whereRaw('YEAR(master_sheet.date) = ?', [$year])
              ->first()->max_eg;

            $y = !is_null($sum) ? (float) $sum : 0.00;
            $mean = $mean_count && $mean_count != 0 ? $y / ($mean_count * 1000) : 0;

            $targetArray[] = [
              'x' => Date('M', $maketime),
              'y' => round($y),
              'values' => $y != 0 ? number_format($y, 2, ',', '.') : 0,
              'mean' => number_format($mean, 2, ',', '.'),
              'min' => number_format($min, 2, ',', '.'),
              'max' => number_format($max, 2, ',', '.'),
              'value' => round($y),
            ];
          }
        }
        for ($i = 1; $i <= $monthLength; $i++) {
          $dt = array();
          $maketime = mktime(0, 0, 0, $i, 1, $year);

          // $total_monthly_energy_data = ProcessORF::selectRaw("COUNT(Energy_Delivery) as mean_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->mean_eg;
          // $min_monthly_energy_data = ProcessORF::selectRaw("MIN(Energy_Delivery) as min_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->min_eg;
          // $max_monthly_energy_data = ProcessORF::selectRaw("MAX(Energy_Delivery) as max_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->max_eg;
          // $y_data = ProcessORF::selectRaw("SUM(Energy_Delivery) as monthly_eg")->whereRaw('MONTH(Date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(Date) = YEAR("' . date('Y-m-d', $maketime) . '")')->first()->monthly_eg;

          $total_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('COUNT(send_out.' . $column . ') as mean_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->mean_eg;


          $min_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('MIN(send_out.' . $column . ') as min_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->min_eg;

          $max_monthly_energy_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('MAX(send_out.' . $column . ') as max_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->max_eg;

          $y_data = DB::table('master_sheet')
            ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
            ->selectRaw('SUM(send_out.' . $column . ') as monthly_eg')
            ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
            ->first()->monthly_eg;

          $y = !is_null($y_data) ? (float) $y_data : 0.00;

          $dt['x'] = Date('M', $maketime);
          $dt['y'] = round($y);
          // $dt['fillColor'] = '#28C76F';
          $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
          $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
          $dt['min'] = number_format($min_monthly_energy_data, 2, ',', '.');
          $dt['max'] = number_format($max_monthly_energy_data, 2, ',', '.');
          $dt['value'] = $dt['y'];
          array_push($dataChart, $dt);

          // $y = !is_null($y_data) ? (float) $y_data * 1000 : 0.00;

          // $dt['x'] = Date('M', $maketime);
          // $dt['y'] = round($y);
          // // $dt['fillColor'] = '#28C76F';
          // $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
          // $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000000), 2, ',', '.') : 0;
          // $dt['min'] = number_format($min_monthly_energy_data * 1000, 2, ',', '.');
          // $dt['max'] = number_format($max_monthly_energy_data * 1000, 2, ',', '.');
          // $dt['value'] = $dt['y'];
          // array_push($dataChart, $dt);

          // Calculate average energy per Day
          // $daysInMonth = date('t', $maketime);
          // if ($i == date('n') && $year == date('Y')) {
          //   $daysInMonth = date('j') - 1; // Subtract 1 day for the ongoing month
          // }
          $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

          $averageEnergyData = [
            'x' => date('M', $maketime),
            'y' => round($averageEnergyPerDay, 2),
            'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
            'min' => 0,
            'max' => 0,
            'value' => number_format($averageEnergyPerDay)
          ];

          array_push($averageEnergyPerDayChart, $averageEnergyData);

          // Store inputted data for additional calculation
          array_push($inputData, $y);
        }
      }

      // Calculate the ongoing day of the year
      if ($year == Carbon::now()->year) {
        $currentDayOfYear = Carbon::yesterday()->dayOfYear;
      } else {
        $currentDayOfYear = $year;
        $startDate = Carbon::createFromDate($year, 1, 1); // January 1st of the given year
        $endDate = Carbon::createFromDate($year, 12, 31); // December 31st of the given year
        $currentDayOfYear = $startDate->diffInDays($endDate) + 1;
      }

      //calculate Total and Daily average
      $totalEnergyForYear = collect($dataChart)->sum('y');
      $totalEnergyForYear = round($totalEnergyForYear / 1000, 2);
      $averageEnergyForYear = $totalEnergyForYear / $currentDayOfYear;
      $roundAverageEnergyForYear = round($averageEnergyForYear, 2);

      // utilization
      $maxutil = 240 * $currentDayOfYear;
      $util = ($totalEnergyForYear / $maxutil) * 100;
      $averageEnergyForInput = round($util, 2);

      //calculate days for comparing to current year
      $startDateComparison = Carbon::createFromDate(date('Y'), 1, 1); // January 1st of the given year
      $endDateComparison = Carbon::createFromDate(date('Y'), date('n'), date('j') - 1); // December 31st of the given year
      $currentDayOfYearComparison = $startDateComparison->diffInDays($endDateComparison) + 1;
      $currentMonth = date('n');

      //for comparing to current year
      // Filter data for comparison up to the current month
      $dataChartToCurrentMonth = array_filter($dataChart, function ($item) use ($currentMonth) {
        return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
      });
      $avarageDataChartToCurrentMonth = array_filter($averageEnergyPerDayChart, function ($item) use ($currentMonth) {
        return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
      });

      $totalEnergyForYearToCurrentMonth = round(collect($dataChartToCurrentMonth)->sum('y') / 1000, 2);
      $roundAverageEnergyForYearToCurrentMonth = round($totalEnergyForYearToCurrentMonth / $currentDayOfYearComparison, 2);
      $averageEnergyForInputToCurrentMonth = round(($totalEnergyForYearToCurrentMonth / (240 * $currentDayOfYearComparison)) * 100, 2);

      // Filter data for comparison company
      // $Note = ProcessORF::selectRaw("Note_orf")->whereRaw('Not Null');
      // dd($Note);
      $totalEnergyForYearPgn = 0;
      $totalEnergyForYearPln = 0;
      $averageEnergyForYearPgn = 0;
      $averageEnergyForYearPln = 0;
      $averageEnergyInputPgn = 0;
      $averageEnergyInputPln = 0;

      if ($company === 'all') {
        // Hitung total energi dari masing-masing perusahaan
        $totalEnergyForYearPgn = round(collect($dataChartPgn)->sum('y') / 1000, 2);
        $totalEnergyForYearPln = round(collect($dataChartPln)->sum('y') / 1000, 2);

        // Rata-rata harian
        $averageEnergyForYearPgn = round($totalEnergyForYearPgn / $currentDayOfYear, 2);
        $averageEnergyForYearPln = round($totalEnergyForYearPln / $currentDayOfYear, 2);

        // Utilization
        $averageEnergyInputPgn = round(($totalEnergyForYearPgn / $maxutil) * 100, 2);
        $averageEnergyInputPln = round(($totalEnergyForYearPln / $maxutil) * 100, 2);
      }


      return response()->json([
        'data' => $dataChart,
        'data_pgn' => $dataChartPgn,
        'data_pln' => $dataChartPln,
        'avarage_energy_per_day' => $averageEnergyPerDayChart,
        'total_energy_for_year' => $totalEnergyForYear,
        'average_energy_for_year' => $roundAverageEnergyForYear,
        'average_energy_input' => $averageEnergyForInput,
        'total_energy_for_year_pgn' => $totalEnergyForYearPgn,
        'average_energy_for_year_pgn' => $averageEnergyForYearPgn,
        'average_energy_input_pgn' => $averageEnergyInputPgn,
        'total_energy_for_year_pln' => $totalEnergyForYearPln,
        'average_energy_for_year_pln' => $averageEnergyForYearPln,
        'average_energy_input_pln' => $averageEnergyInputPln,
        'total_energy_for_year_to_current_month' => $totalEnergyForYearToCurrentMonth,
        'average_energy_for_year_to_current_month' => $roundAverageEnergyForYearToCurrentMonth,
        'average_energy_input_to_current_month' => $averageEnergyForInputToCurrentMonth,
        'data_to_current_month' => array_values($dataChartToCurrentMonth),
        'average_energy_per_day_to_current_month' => array_values($avarageDataChartToCurrentMonth)
      ]);
    } catch (\Exception $e) {

      abort(500, $e->getMessage());
      // abort(500, 'Can\'t connect to SIMOM database');
    }
  }

  function get_data_bog()
  {
    try {
      DB::connection('mysql_simom')->getPdo();



      $data = array();
      $bog_daily = ProcessFSRU::select("Date", "Total_NG_Consumption", "LNG_GHV", "LNG_Density")->orderBy('Date', 'desc')->first();

      $total_ng = ($bog_daily && !is_null($bog_daily->Total_NG_Consumption)) ? $bog_daily->Total_NG_Consumption : 0;
      $lng_ghv = ($bog_daily && !is_null($bog_daily->LNG_GHV)) ? $bog_daily->LNG_GHV : 0;
      $lng_density = ($bog_daily && !is_null($bog_daily->LNG_Density)) ? $bog_daily->LNG_Density : 0;
      $bog_date = $bog_daily ? $bog_daily->Date : date('Y-m-d H:i:s');

      if ($total_ng != 0 && $lng_ghv != 0 && $lng_density != 0) {
        $bog_daily_val = (($total_ng / $lng_ghv / $lng_density) / 170000) * 100;
      } else {
        $bog_daily_val = 0;
      }

      $bog_count_monthly = ProcessFSRU::selectRaw("COUNT(Total_NG_Consumption) as total_ng, COUNT(LNG_GHV) as total_ghv, COUNT(LNG_Density) as total_density")->whereRaw('MONTH(Date) = MONTH(CURRENT_DATE()) AND YEAR(Date) = YEAR(CURRENT_DATE())')->first();
      $bog_monthly = ProcessFSRU::selectRaw("SUM(Total_NG_Consumption) as total_ng, SUM(LNG_GHV) as total_ghv, SUM(LNG_Density) as total_density")->whereRaw('MONTH(Date) = MONTH(CURRENT_DATE()) AND YEAR(Date) = YEAR(CURRENT_DATE())')->first();

      $total_ng_monthly = ($bog_monthly && $bog_count_monthly && $bog_count_monthly->total_ng > 0 && !is_null($bog_monthly->total_ng)) ? $bog_monthly->total_ng / $bog_count_monthly->total_ng : 0;
      $lng_ghv_monthly = ($bog_monthly && $bog_count_monthly && $bog_count_monthly->total_ghv > 0 && !is_null($bog_monthly->total_ghv)) ? $bog_monthly->total_ghv / $bog_count_monthly->total_ghv : 0;
      $lng_density_monthly = ($bog_monthly && $bog_count_monthly && $bog_count_monthly->total_density > 0 && !is_null($bog_monthly->total_density)) ? $bog_monthly->total_density / $bog_count_monthly->total_density : 0;

      if ($total_ng_monthly != 0 && $lng_ghv_monthly != 0 && $lng_density_monthly != 0) {
        // $bog_monthly = number_format(($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000, 4, ',', '.');
        // $dt['y'] = number_format(($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000, 4, '.', '');

        $bog_monthly_val = (($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100;
      } else {
        $bog_monthly_val = 0;
      }


      $data['bog_daily'] = $bog_daily_val == 0 ? 0 : number_format($bog_daily_val, 3, ',', '.');
      $data['bog_date'] = $bog_date;
      $data['bog_monthly'] = $bog_monthly_val == 0 ? 0 : number_format($bog_monthly_val, 3, ',', '.');
      return response()->json($data);
    } catch (\Exception $e) {
      abort(500, 'Can\'t connect to SIMOM database');
    }
  }

  function get_energy_delivery()
  {

    try {
      DB::connection('mysql_simom')->getPdo();

      $data = array();
      $data['current_year'] = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->whereRaw('Year(Date) = Year(CURRENT_DATE())')->first();
      $data['all_data'] = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->first();
      $data['data_yesterday'] = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->whereRaw('DATE(Date) = CURDATE() - INTERVAL 1 DAY')->first();

      $data['current_year'] = ($data['current_year'] && !is_null($data['current_year']->eg)) ? (float) $data['current_year']->eg : 0;
      $data['all_data'] = ($data['all_data'] && !is_null($data['all_data']->eg)) ? (float) $data['all_data']->eg : 0;
      $data['data_yesterday'] = ($data['data_yesterday'] && !is_null($data['data_yesterday']->eg)) ? (float) $data['data_yesterday']->eg : 0;

      $data['current_year'] = number_format((float) $data['current_year'] * 1000, 2, ',', '.');
      $data['all_data'] = number_format((float) $data['all_data'] * 1000, 2, ',', '.');
      $data['data_yesterday'] = number_format((float) $data['data_yesterday'] * 1000, 2, ',', '.');
      return response()->json($data);
    } catch (\Exception $e) {
      abort(500, 'Can\'t connect to SIMOM database');
    }
  }

  function lng_projection_report(Request $request)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    $allRecords = LNGSupplyProjection::orderBy('est_arrival', 'asc')->get();

    $stsCounters = [];
    $stsGlobalCounter = 1;
    $stsMap = [];

    foreach ($allRecords as $row) {
      $year = Carbon::parse($row->est_arrival)->format('Y');

      if (!isset($stsCounters[$year])) {
        $stsCounters[$year] = 1;
      } else {
        $stsCounters[$year]++;
      }

      $kodeSts = '#' . $stsCounters[$year] . '_' . $year;

      $stsMap[$row->id] = [
        'kode_sts' => $kodeSts,
        'sts_ke' => $stsGlobalCounter++
      ];
    }

    $data = LNGSupplyProjection::with('users');

    if ($request->has('administrationStatus')) {
      $data->where('administration_status', $request->administrationStatus);
    }

    if ($request->has('operationalStatus')) {
      $data->where('operational_status', $request->operationalStatus);
    }

    if ($request->has('userType')) {
      $data->whereRelation('users', function ($users) use ($request) {
        $users->whereRelation('userInfo', function ($userInfo) use ($request) {
          $userInfo->where('type', $request->userType);
        });
      });
    }

    if ($isExternal) {
      $data->where('company_id', $user->company->id);
    } else {
      $data;
    }

    $data = $data->orderBy('est_arrival', 'asc')->get();

    foreach ($data as $row) {
      $row->kode_sts = $stsMap[$row->id]['kode_sts'] ?? '-';
      $row->sts_ke = $stsMap[$row->id]['sts_ke'] ?? '-';
    }

    $viewData = DataTables::of($data)
      ->addColumn('kode_sts', function ($data) {
        return $data->kode_sts;
      })
      ->addColumn('sts_ke', function ($data) {
        return $data->sts_ke;
      })
      ->addColumn('time_left', function ($data) {
        // $toDate = Carbon::parse($data->est_departure);
        // $fromDate = Carbon::now();
        // $days = $toDate->diffInDays($fromDate);

        // return "<p class='mt-3'>" . $days . ' Days left</p>';
        $endDate = date_create($data->est_departure);
        $now = date_create(date('Y-m-d'));

        $diff = date_diff($now, $endDate);


        if ($diff->format('%R') == "-") {
          return "<p class='mt-3'> - </p>";
        } else {
          return "<p class='mt-3'> " . $diff->format("%d Days Left") . " </p>";
        }
      })
      ->addColumn('raw_status', function ($data) use ($isExternal) {
        $adminView = "";

        if ($data->administration_status == "info") {
          $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
        } else if ($data->administration_status == "nominated") {
          if (!$isExternal) {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
          } else {
            $adminView = "<span class='badge bg-warning' style='width:150px'>SSCS (Progress)</span> <br/>";
          }
        } else if ($data->administration_status == "sscs_in_progress") {
          $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
        } else if ($data->administration_status == "sscs_completed") {
          $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
        } else if ($data->administration_status == "completed") {
          $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
        } else if ($data->administration_status == "cancelled") {
          $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
        }

        if ($data->operational_status == "unloading_process") {
          $adminView .= "<span class='badge badge-dot bg-primary me-1'></span> Unloading Process";
        } else if ($data->operational_status == "completed") {
          $adminView .= "<span class='badge badge-dot bg-success me-1'></span> Success";
        } else if ($data->operational_status == "pending") {
          $adminView .= "<span class='badge badge-dot bg-black me-1'></span> Pending";
        } else if ($data->operational_status == "cancelled") {
          $adminView .= "<span class='badge badge-dot bg-danger me-1'></span> Cancelled";
        } else if ($data->operational_status == "sail_to_terminal") {
          $adminView .= "<span class='badge badge-dot bg-warning me-1'></span> Sail To Terminal";
        } else if ($data->operational_status == null) {
          $adminView .= "<span class='badge badge-dot bg-secondary me-1'></span> Not Started";
        }

        return $adminView;
      })
      ->addColumn('cargo_owner_format', function ($data) {
        $isExternal = $data->users->userInfo->type == 2;
        $cargoOwner = $data->cargo_owner;
        $cargoNumber = $data->cargo_number;
        $authAccess = $isExternal ? 'External' : 'Internal';
        $viewData = "<p>" . $cargoOwner . ' - ' . $cargoNumber . '<br/>' . $authAccess . "</p>";

        return $viewData;
      })
      ->rawColumns(['time_left', 'raw_status', 'cargo_owner_format'])
      ->make(true);
    return $viewData;
  }

  function laytime_report(Request $request)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    $allRecords = LaytimeDemurrage::orderBy('sts_start_time', 'asc')->get();

    $stsCounters = [];
    $stsGlobalCounter = 1;
    $stsMap = [];

    foreach ($allRecords as $row) {
      $year = Carbon::parse($row->sts_start_time)->format('Y');

      if (!isset($stsCounters[$year])) {
        $stsCounters[$year] = 1;
      } else {
        $stsCounters[$year]++;
      }

      $kodeSts = '#' . $stsCounters[$year] . '_' . $year;

      $stsMap[$row->id] = [
        'kode_sts' => $kodeSts,
        'sts_ke' => $stsGlobalCounter++
      ];
    }

    $data = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection', 'shipNomination.ship']);

    if ($request->has('demurrageStatus')) {
      $data->where('is_demurrage', $request->demurrageStatus);
    }

    if ($isExternal) {
      $data->where('company_id', $user->company->id);
    } else {
      $data;
    }

    $data = $data->orderBy('sts_start_time', 'asc')->get();

    foreach ($data as $row) {
      $row->kode_sts = $stsMap[$row->id]['kode_sts'] ?? '-';
      $row->sts_ke = $stsMap[$row->id]['sts_ke'] ?? '-';
    }

    $viewData = datatables()->of($data)
      ->addColumn('kode_sts', function ($data) {
        return $data->kode_sts;
      })
      ->addColumn('sts_ke', function ($data) {
        return $data->sts_ke;
      })
      ->addColumn('demurrage', function ($data) {
        if (is_null($data->is_demurrage)) {
          return "<span class='badge bg-label-secondary'>Belum Input</span>";
        } else if ($data->is_demurrage == true) {
          return "<span class=\"badge bg-label-danger\">Demurrage</span>";
        } else if ($data->is_demurrage == false) {
          return "<span class='badge bg-label-success'>Tidak</span>";
        }
      })
      ->editColumn('ship_name', function ($data) {
        return $data->ship_name ?? $data->shipNomination->ship->name;
      })
      ->editColumn('gross_volume', function ($data) {
        return $data->gross_volume ?? $data->shipNomination->LNGSupplyProjection->lng_nominated;
      })
      ->addColumn('sts_date', function ($data) {
        if (is_null($data->sts_start_time) || is_null($data->sts_end_time)) {
          return '-';
        }
        return date('d M Y', strtotime($data->sts_start_time)) . ' - ' . date('d M Y', strtotime($data->sts_end_time));
      })
      ->addColumn('allowed_laytime', function ($data) {
        if (is_null($data->sts_start_time) || is_null($data->sts_end_time)) {
          return '-';
        }
        return date('d M Y', strtotime($data->sts_start_time)) . ' - ' . date('d M Y', strtotime($data->sts_end_time));
      })
      ->addColumn('realization_laytime', function ($data) {
        return $data->demurrage_calculated['Laytime Realized']['Actual Time']['HH'] . ':' . $data->demurrage_calculated['Laytime Realized']['Actual Time']['MM'];
      })
      ->rawColumns(['demurrage'])
      ->make(true);

    return $viewData;
  }

  function lng_nomination_report(Request $request)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    if ($request->ajax()) {
      $data = LNGNomination::with('user', 'days');

      if ($request->has('status')) {
        $data->where('status', $request->status);
      }

      if ($isExternal) {
        $data->where('company_id', $user->company->id);
      } else {
        $data;
      }

      return DataTables::of($data->get())
        ->addColumn('client_name', function ($data) {
          $isExternal = $data->user->userInfo->type == 2;
          $authAccess = $isExternal ? 'External' : 'Internal';
          $userName = $data->user->name;

          $viewData = "<p>" . $userName . '<br/>' . $authAccess . "</p>";

          return $viewData;
        })
        ->addColumn('raw_status', function ($data) use ($isExternal) {
          $adminView = "";

          if ($data->status == "info") {
            $stat = !$isExternal ? "Info" : "Submitted";
            $adminView = "<span class='badge bg-secondary' style='width:150px'>$stat</span> <br/>";
          } else if ($data->status == "revision") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Revised</span> <br/>";
          } else if ($data->status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nomination Accepted</span> <br/>";
          } else if ($data->status == "progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>On Progress</span> <br/>";
          } else if ($data->status == "done") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Done</span> <br/>";
          }

          return $adminView;
        })
        ->editColumn('tua_bbtud', function ($item) {
          return number_format($item->tua_bbtud, 2, ',', '.');
        })
        ->editColumn('pgn_bbtud', function ($item) {
          return number_format($item->pgn_bbtud, 2, ',', '.');
        })
        ->editColumn('total_bbtud', function ($item) {
          return number_format($item->total_bbtud, 2, ',', '.');
        })
        ->editColumn('confirmation_bbtud', function ($item) {
          return number_format($item->confirmation_bbtud, 2, ',', '.');
        })
        ->editColumn('tua_mmscfd', function ($item) {
          return number_format($item->tua_mmscfd, 2, ',', '.');
        })
        ->editColumn('pgn_mmscfd', function ($item) {
          return number_format($item->pgn_mmscfd, 2, ',', '.');
        })
        ->editColumn('total_mmscfd', function ($item) {
          return number_format($item->total_mmscfd, 2, ',', '.');
        })
        ->editColumn('availability_mmscfd', function ($item) {
          return number_format($item->availability_mmscfd, 2, ',', '.');
        })
        ->addColumn('effective_date', function ($item) {
          return $item->days[0]->operation_date;
        })
        ->rawColumns(['raw_status', 'client_name'])
        ->make(true);
    }
  }

  function keluhan_report(Request $request)
  {
    if (Auth::user()->userInfo->type == 1 && Auth::user()->userInfo->division_id != $this->komersial_divisi_id && !Auth::user()->isDirekturUtama()) { //internal
      $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('divisi_terkait_id', Auth::user()->userInfo->division_id);
    } else if (Auth::user()->userInfo->type == 2) {  //eksternal
      $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('company_id', Auth::user()->company_id);
    } else {
      $query = Keluhan::with('penanggung_jawab', 'divisi_terkait');
    }

    if ($request->input('divisi')) {
      $query = $query->where('divisi_terkait_id', $request->input('divisi'));
    }

    if ($request->input('status')) {
      switch ($request->input('status')) {
        case 'info':
          $query = $query->where('status', 0);
          break;
        case 'closed';
          $query = $query->where('status', 3);
          break;
        default:
          $query = $query->orwhere('status', 1)->orwhere('status', 2);
          break;
      }
    }

    return datatables()->of($query)
      ->editColumn('status', function ($item) {
        if ($item->status == 0) {
          $text = Auth::user()->userInfo->type == 2 ? "Submitted" : "Info";
          return "<span class=\"badge bg-label-secondary\">" . $text . "</span>";
        } else if ($item->status == 1) {
          $penyelesaian = date_create($item->penyelesaian);
          $now = date_create(date('Y-m-d'));
          $diff = date_diff($now, $penyelesaian);

          return "<span class=\"badge bg-label-primary\">Proses (" . $diff->format("%d") . " hari lagi)</span>";
        } else if ($item->status == 2) {
          $penyelesaian = date_create($item->penyelesaian);
          $now = date_create(date('Y-m-d'));
          $diff = date_diff($now, $penyelesaian);

          if (Auth::user()->userInfo->type == 2) {
            return "<span class=\"badge bg-label-primary\">Proses (" . $diff->format("%d") . " hari lagi)</span>";
          } else {
            if ($item->is_revised == 0) {
              return "<span class=\"badge bg-label-primary\">Validasi (" . $diff->format("%d") . " hari lagi)</span>";
            } else {
              return "<span class=\"badge bg-label-danger\">Revisi (" . $diff->format("%d") . " hari lagi)</span>";
            }
          }
        } else {
          return "<span class=\"badge bg-label-success\">Selesai</span>";
        }
      })
      ->rawColumns(['status'])
      ->make(true);
  }

  function administrasi_kontrak_report(Request $request)
  {
    $user = Auth::user();
    $divisionId = $user->userInfo->division_id ?? 1;

    if ($user->userInfo->type == 1 && !Auth::user()->isDirekturUtama()) {
      $data = Administration::where('division_id', $divisionId)->withCount('addendums')->get();
    } else {
      $data = Administration::withCount('addendums')->get();
    }

    // if ($request->has('administrationStatus')) {
    //   $data->where('status', $request->administrationStatus);
    // }

    $viewData = datatables()->of($data)
      ->editColumn('status', function ($data) {
        $endDate = date_create($data->end_date);
        $now = date_create(date('Y-m-d'));

        $diff = date_diff($now, $endDate);
        if ($diff->format('%R') == "-") {
          return "<span class=\"badge bg-label-danger\">Expired</span>";
        }

        $date = '';
        $weeks = '';
        $badge = '';

        if ($diff->format('%y') > 0) {
          $date .= "%y Tahun ";
        }

        if ($diff->format('%m') > 0) {
          $date .= "%m Bulan ";
        }

        if (($diff->format('%a') > 0 && $diff->format('%y') == 0) || ($diff->format('%a') > 0 && $diff->format('%y') > 0 && $diff->format('%m') == 0)) {
          $date .= "%d Hari ";
        }


        if ($diff->format('%a') > 30) {
          return "<span class=\"badge bg-label-success\">" . $diff->format($date) . $weeks . "</span>";
        } else {
          return "<span class=\"badge bg-label-warning\">" . $diff->format($date) . $weeks . "</span>";
        }
      })
      ->rawColumns(['status'])
      ->make(true);

    return $viewData;
  }
}
