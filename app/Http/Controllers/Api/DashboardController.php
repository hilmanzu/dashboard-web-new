<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

    /**
     * Get the authenticated user via API guard.
     */
    private function authUser()
    {
        return Auth::guard('api')->user();
    }

    /**
     * Dashboard index - user info, survey summary, dashboard access
     */
    public function index()
    {
        $year = date('Y');
        $month = date('m');
        if ($month < 7) {
            $year = (int)$year - 1;
            $semester = 2;
        } else {
            $semester = 1;
        }

        $user = $this->authUser();
        $data = [];
        $data['user'] = $user;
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

        // Target score for current year
        $data['targetScore'] = SurveyConfig::where('year', $year)->value('target_value') ?? 0;

        if (isset($user->userInfo) && !$user->isAdmin()) {
            if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
                $decoded = json_decode($user->userInfo->external_attributes, false);
                $data['division'] = $decoded->division ?? '-';
                $data['duty'] = $decoded->duty ?? '-';
                $data['department'] = $decoded->department ?? '-';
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

        $data['lng_first_year'] = !is_null($lng_first_year) ? $lng_first_year->year : date('Y');
        $data['bog_first_year'] = !is_null($bog_first_year) ? $bog_first_year->year : date('Y');
        $data['energy_first_year'] = !is_null($energy_first_year) ? $energy_first_year->year : date('Y');
        $data['dashboardAccess'] = $user->dashboardAccess()->pluck('access_name')->toArray();
        $data['isAdmin'] = $user->isAdmin();

        return response()->json($data);
    }

    /**
     * Update survey data for a given year (AJAX)
     */
    public function updateSurveyYear(Request $request)
    {
        $year = $request->input('year');

        $data['surveySummary']['semester_1'] = SurveyResponse::getSummary($year, 1);
        $data['surveySummary']['semester_2'] = SurveyResponse::getSummary($year, 2);
        $data['surveySummary']['total'] = ($data['surveySummary']['semester_1'] + $data['surveySummary']['semester_2']) / 2;

        if ($data['surveySummary']['semester_1'] === 0) {
            $data['surveySummary']['total'] = $data['surveySummary']['semester_2'];
        }

        if ($data['surveySummary']['semester_2'] === 0) {
            $data['surveySummary']['total'] = $data['surveySummary']['semester_1'];
        }

        $data['targetScore'] = SurveyConfig::where('year', $year)->value('target_value') ?? 0;

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Get keluhan (complaints) counts
     */
    public function getKeluhanData()
    {
        $user = $this->authUser();
        $keluhan_open = Keluhan::where('status', '<', 3);
        $keluhan_closed = Keluhan::where('status', 3);

        if ($user->userInfo->type == '2') {
            $keluhan_open = $keluhan_open->where('company_id', $user->company_id);
            $keluhan_closed = $keluhan_closed->where('company_id', $user->company_id);
        } else {
            if ($user->userInfo->division_id != '4' && !$user->isDirekturUtama()) {
                $keluhan_open = $keluhan_open->where('divisi_terkait_id', $user->userInfo->division_id);
                $keluhan_closed = $keluhan_closed->where('divisi_terkait_id', $user->userInfo->division_id);
            }
        }

        return response()->json(["open" => $keluhan_open->count(), "closed" => $keluhan_closed->count()]);
    }

    /**
     * Get LNG projection summary
     */
    public function getLngProjection()
    {
        $user = $this->authUser();
        $data = array();

        $laytimeData = LaytimeDemurrage::select('ship_nomination_id')->whereNotNull('closing_custody_transfer_inspection');
        $laytimeDataYearly = LaytimeDemurrage::select('ship_nomination_id')->whereNotNull('closing_custody_transfer_inspection')->whereRaw('YEAR(closing_custody_transfer_inspection) = YEAR(CURRENT_DATE())');

        if ($user->userInfo->type == 2) {
            $laytimeData = $laytimeData->where('company_id', $user->company_id);
            $laytimeDataYearly = $laytimeDataYearly->where('company_id', $user->company_id);
        }

        $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();
        $shipNominationYearlyIds = $laytimeDataYearly->pluck('ship_nomination_id')->toArray();

        $query_all_data = LNGSupplyProjection::selectRaw("SUM(realization) as realization")->where('administration_status', 'completed')->whereIn('ship_nomination_id', $shipNominationIds);
        $query_current_year = LNGSupplyProjection::selectRaw("SUM(realization) as realization")->where('administration_status', 'completed')->whereIn('ship_nomination_id', $shipNominationYearlyIds);

        if ($user->userInfo->type == 2) {
            $query_current_year = $query_current_year->where('company_id', $user->company_id);
            $query_all_data = $query_all_data->where('company_id', $user->company_id);
        }

        $currentYearFirst = $query_current_year->first();
        $allDataFirst = $query_all_data->first();

        $data['current_year'] = number_format($currentYearFirst ? $currentYearFirst->realization : 0, 2, ',', '.');
        $data['all_data'] = number_format($allDataFirst ? $allDataFirst->realization : 0, 2, ',', '.');
        return response()->json($data);
    }

    /**
     * Get LNG projection chart data — enhanced with company filter and summary stats
     */
    public function getLngProjectionChart(Request $request)
    {
        $user = $this->authUser();
        $year = $request->year ?? date('Y');
        $company = $request->company ?? 'total';

        if ($company === 'all') {
            $companies = ['PGN', 'PLN'];
            $results = [];

            foreach ($companies as $comp) {
                $newRequest = clone $request;
                $newRequest->merge(['company' => $comp]);
                $results[strtolower($comp)] = $this->getLngProjectionChart($newRequest)->getData(true);
            }

            return response()->json($results);
        }

        $dataChart = [];

        $isCurrentYear = $year == date('Y');
        $monthLength = $isCurrentYear ? (int)date('n') : 12;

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

            if ($user->userInfo->type == 2) {
                $laytimeData = $laytimeData->where('company_id', $user->company_id);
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

            if ($user->userInfo->type == 2) {
                $y_data = $y_data->where('company_id', $user->company_id);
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
        }

        // Calculate summary stats
        if ($year == Carbon::now()->year) {
            $currentDayOfYear = Carbon::now()->dayOfYear;
        } else {
            $startDate = Carbon::createFromDate($year, 1, 1);
            $endDate = Carbon::createFromDate($year, 12, 31);
            $currentDayOfYear = $startDate->diffInDays($endDate) + 1;
        }

        $totalLngForYear = collect($dataChart)->sum('y');
        $sts = collect($dataChart)->sum('totsts');
        $totalStdCargo = round($totalLngForYear / 130000, 2);

        // For comparison with current year
        $currentMonth = (int)date('n');
        $dataChartToCurrentMonth = array_filter($dataChart, function ($item) use ($currentMonth) {
            return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
        });

        $totalLngForYearToCurrentMonth = collect($dataChartToCurrentMonth)->sum('y');
        $stsToCurrentMonth = collect($dataChartToCurrentMonth)->sum('totsts');
        $totalStdCargoToCurrentMonth = round($totalLngForYearToCurrentMonth / 130000, 2);

        return response()->json([
            'data' => $dataChart,
            'std_cargo' => $totalStdCargo,
            'total_sts' => $sts,
            'total_lng_for_year' => $totalLngForYear,
            'data_to_current_month' => array_values($dataChartToCurrentMonth),
            'std_cargo_to_current_month' => $totalStdCargoToCurrentMonth,
            'total_sts_to_current_month' => $stsToCurrentMonth,
            'total_lng_for_year_to_current_month' => $totalLngForYearToCurrentMonth,
        ]);
    }

    /**
     * Get STS chart data — yearly range (10 years back)
     */
    public function getStsChart(Request $request)
    {
        $user = $this->authUser();
        $year = $request->year ?? date('Y');
        $endyear = $year;
        $startYear = $year - 10;

        $dataChart = array();
        for ($y = $startYear; $y <= $endyear; $y++) {
            $dt = array();

            $laytimeData = LaytimeDemurrage::select('ship_nomination_id')
                ->whereYear('closing_custody_transfer_inspection', $y)
                ->whereNotNull('closing_custody_transfer_inspection');

            if ($user->userInfo->type == 2) {
                $laytimeData = $laytimeData->where('company_id', $user->company_id);
            }

            $shipNominationIds = $laytimeData->pluck('ship_nomination_id')->toArray();

            $y_data = LNGSupplyProjection::selectRaw("COUNT(id) as total_lng")
                ->whereIn('ship_nomination_id', $shipNominationIds)
                ->where('administration_status', 'completed');

            if ($user->userInfo->type == 2) {
                $y_data = $y_data->where('company_id', $user->company_id);
            }

            $dt['x'] = $y;
            $dt['y'] = !is_null($y_data->first()->total_lng) ? (float)$y_data->first()->total_lng : 0;
            $dt['fillColor'] = '#00CFE8';
            array_push($dataChart, $dt);
        }

        return response()->json($dataChart);
    }

    /**
     * Get BOG chart data — enhanced with type (fsru/tua) and company params
     */
    public function getBogChart(Request $request)
    {
        $type = $request->type ?? 'fsru';

        if ($type === 'fsru') {
            return $this->getBogChartFsru($request);
        } elseif ($type === 'tua') {
            return $this->getBogChartTua($request);
        }

        return response()->json(['message' => 'Invalid type parameter'], 400);
    }

    private function getBogChartFsru(Request $request)
    {
        try {
            DB::connection('mysql_simom')->getPdo();
            $year = $request->year ?? date('Y');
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
                    $bog_monthly_val = (($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100;
                    $dt['y'] = number_format((($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100, 5, '.', ',');
                } else {
                    $bog_monthly_val = 0;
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
            return response()->json(['message' => 'Cannot connect to SIMOM database', 'error' => $e->getMessage()], 500);
        }
    }

    private function getBogChartTua(Request $request)
    {
        try {
            $year = $request->year ?? date('Y');
            $company = strtolower($request->company ?? 'total');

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
            return response()->json(['message' => 'Error fetching BOG TUA data', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get energy chart data — enhanced with company filter and PGN/PLN breakdown
     */
    public function getEnergyChart(Request $request)
    {
        try {
            DB::connection('mysql_simom')->getPdo();
            $year = $request->year ?? date('Y');
            $company = $request->company ?? 'total';
            $dataChart = array();
            $averageEnergyPerDayChart = array();
            $inputData = array();
            $dataChartPgn = [];
            $dataChartPln = [];

            $isCurrentYear = $year == date('Y');
            $monthLength = $isCurrentYear ? (int)date('n') : 12;

            if ($company === 'pgn' || $company === 'pln') {
                $column = $company === 'pgn' ? 'pgn_mmbtu' : 'pln_mmbtu';

                for ($i = 1; $i <= $monthLength; $i++) {
                    $dt = array();
                    $maketime = mktime(0, 0, 0, $i, 1, $year);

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
                    $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
                    $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
                    $dt['min'] = number_format($min_monthly_energy_data, 2, ',', '.');
                    $dt['max'] = number_format($max_monthly_energy_data, 2, ',', '.');
                    $dt['value'] = $dt['y'];
                    array_push($dataChart, $dt);

                    $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

                    $averageEnergyPerDayChart[] = [
                        'x' => date('M', $maketime),
                        'y' => round($averageEnergyPerDay, 2),
                        'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'min' => 0,
                        'max' => 0,
                        'value' => number_format($averageEnergyPerDay)
                    ];

                    array_push($inputData, $y);
                }
            } elseif ($company === 'all' || $company === 'total') {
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
                    $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
                    $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
                    $dt['min'] = number_format($min_monthly_energy_data * 1000, 2, ',', '.');
                    $dt['max'] = number_format($max_monthly_energy_data * 1000, 2, ',', '.');
                    $dt['value'] = $dt['y'];
                    array_push($dataChart, $dt);

                    $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

                    $averageEnergyPerDayChart[] = [
                        'x' => date('M', $maketime),
                        'y' => round($averageEnergyPerDay, 2),
                        'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'min' => 0,
                        'max' => 0,
                        'value' => number_format($averageEnergyPerDay)
                    ];

                    array_push($inputData, $y);
                }
            } else {
                // company = 'all' -> PGN & PLN separate
                $columnTotal = 'total_mmbtu';
                for ($i = 1; $i <= $monthLength; $i++) {
                    $maketime = mktime(0, 0, 0, $i, 1, $year);

                    foreach (['pgn_mmbtu' => &$dataChartPgn, 'pln_mmbtu' => &$dataChartPln] as $col => &$targetArray) {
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

                    // Also compute total for the main chart
                    $total_monthly_energy_data = DB::table('master_sheet')
                        ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
                        ->selectRaw('COUNT(send_out.' . $columnTotal . ') as mean_eg')
                        ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
                        ->first()->mean_eg;

                    $min_monthly_energy_data = DB::table('master_sheet')
                        ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
                        ->selectRaw('MIN(send_out.' . $columnTotal . ') as min_eg')
                        ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
                        ->first()->min_eg;

                    $max_monthly_energy_data = DB::table('master_sheet')
                        ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
                        ->selectRaw('MAX(send_out.' . $columnTotal . ') as max_eg')
                        ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
                        ->first()->max_eg;

                    $y_data = DB::table('master_sheet')
                        ->join('send_out', 'master_sheet.send_out_id', '=', 'send_out.id')
                        ->selectRaw('SUM(send_out.' . $columnTotal . ') as monthly_eg')
                        ->whereRaw('MONTH(master_sheet.date) = MONTH("' . date('Y-m-d', $maketime) . '") AND YEAR(master_sheet.date) = YEAR("' . date('Y-m-d', $maketime) . '")')
                        ->first()->monthly_eg;

                    $y = !is_null($y_data) ? (float) $y_data : 0.00;

                    $dt = [];
                    $dt['x'] = Date('M', $maketime);
                    $dt['y'] = round($y);
                    $dt['values'] = $y != 0 ? number_format($y, 2, ',', '.') : 0;
                    $dt['mean'] = $y != 0 ? number_format($y / ($total_monthly_energy_data * 1000), 2, ',', '.') : 0;
                    $dt['min'] = number_format($min_monthly_energy_data, 2, ',', '.');
                    $dt['max'] = number_format($max_monthly_energy_data, 2, ',', '.');
                    $dt['value'] = $dt['y'];
                    array_push($dataChart, $dt);

                    $averageEnergyPerDay = $total_monthly_energy_data > 0 ? ($y / $total_monthly_energy_data) / 1000 : 0;

                    $averageEnergyPerDayChart[] = [
                        'x' => date('M', $maketime),
                        'y' => round($averageEnergyPerDay, 2),
                        'values' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'mean' => $averageEnergyPerDay != 0 ? number_format($averageEnergyPerDay, 2, ',', '.') : 0,
                        'min' => 0,
                        'max' => 0,
                        'value' => number_format($averageEnergyPerDay)
                    ];

                    array_push($inputData, $y);
                }
            }

            // Calculate summary stats
            if ($year == Carbon::now()->year) {
                $currentDayOfYear = Carbon::yesterday()->dayOfYear;
            } else {
                $startDate = Carbon::createFromDate($year, 1, 1);
                $endDate = Carbon::createFromDate($year, 12, 31);
                $currentDayOfYear = $startDate->diffInDays($endDate) + 1;
            }

            $totalEnergyForYear = round(collect($dataChart)->sum('y') / 1000, 2);
            $roundAverageEnergyForYear = round($totalEnergyForYear / $currentDayOfYear, 2);

            $maxutil = 240 * $currentDayOfYear;
            $averageEnergyForInput = round(($totalEnergyForYear / $maxutil) * 100, 2);

            $currentMonth = (int)date('n');
            $startDateComparison = Carbon::createFromDate(date('Y'), 1, 1);
            $endDateComparison = Carbon::createFromDate(date('Y'), date('n'), date('j') - 1);
            $currentDayOfYearComparison = $startDateComparison->diffInDays($endDateComparison) + 1;

            $dataChartToCurrentMonth = array_filter($dataChart, function ($item) use ($currentMonth) {
                return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
            });
            $avarageDataChartToCurrentMonth = array_filter($averageEnergyPerDayChart, function ($item) use ($currentMonth) {
                return date('n', strtotime($item['x'] . ' 1 ' . date('Y'))) <= $currentMonth;
            });

            $totalEnergyForYearToCurrentMonth = round(collect($dataChartToCurrentMonth)->sum('y') / 1000, 2);
            $roundAverageEnergyForYearToCurrentMonth = round($totalEnergyForYearToCurrentMonth / $currentDayOfYearComparison, 2);
            $averageEnergyForInputToCurrentMonth = round(($totalEnergyForYearToCurrentMonth / (240 * $currentDayOfYearComparison)) * 100, 2);

            // Company breakdown
            $totalEnergyForYearPgn = 0;
            $totalEnergyForYearPln = 0;
            $averageEnergyForYearPgn = 0;
            $averageEnergyForYearPln = 0;
            $averageEnergyInputPgn = 0;
            $averageEnergyInputPln = 0;

            if ($company === 'all') {
                $totalEnergyForYearPgn = round(collect($dataChartPgn)->sum('y') / 1000, 2);
                $totalEnergyForYearPln = round(collect($dataChartPln)->sum('y') / 1000, 2);
                $averageEnergyForYearPgn = round($totalEnergyForYearPgn / $currentDayOfYear, 2);
                $averageEnergyForYearPln = round($totalEnergyForYearPln / $currentDayOfYear, 2);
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
            return response()->json(['message' => 'Cannot connect to SIMOM database', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get BOG daily/monthly data
     */
    public function getDataBog()
    {
        try {
            DB::connection('mysql_simom')->getPdo();

            $data = array();
            $bog_daily = ProcessFSRU::select("Date", "Total_NG_Consumption", "LNG_GHV", "LNG_Density")->orderBy('Date', 'desc')->first();

            if ($bog_daily) {
                $total_ng = is_null($bog_daily->Total_NG_Consumption) ? 0 : $bog_daily->Total_NG_Consumption;
                $lng_ghv = is_null($bog_daily->LNG_GHV) ? 0 : $bog_daily->LNG_GHV;
                $lng_density = is_null($bog_daily->LNG_Density) ? 0 : $bog_daily->LNG_Density;
                $bog_date = $bog_daily->Date;
            } else {
                $total_ng = 0;
                $lng_ghv = 0;
                $lng_density = 0;
                $bog_date = null;
            }

            if ($total_ng != 0 && $lng_ghv != 0 && $lng_density != 0) {
                $bog_daily_val = (($total_ng / $lng_ghv / $lng_density) / 170000) * 100;
            } else {
                $bog_daily_val = 0;
            }

            $bog_count_monthly = ProcessFSRU::selectRaw("COUNT(Total_NG_Consumption) as total_ng, COUNT(LNG_GHV) as total_ghv, COUNT(LNG_Density) as total_density")->whereRaw('MONTH(Date) = MONTH(CURRENT_DATE()) AND YEAR(Date) = YEAR(CURRENT_DATE())')->first();
            $bog_monthly = ProcessFSRU::selectRaw("SUM(Total_NG_Consumption) as total_ng, SUM(LNG_GHV) as total_ghv, SUM(LNG_Density) as total_density")->whereRaw('MONTH(Date) = MONTH(CURRENT_DATE()) AND YEAR(Date) = YEAR(CURRENT_DATE())')->first();

            $total_ng_monthly = (is_null($bog_monthly->total_ng) || $bog_count_monthly->total_ng == 0) ? 0 : $bog_monthly->total_ng / $bog_count_monthly->total_ng;
            $lng_ghv_monthly = (is_null($bog_monthly->total_ghv) || $bog_count_monthly->total_ghv == 0) ? 0 : $bog_monthly->total_ghv / $bog_count_monthly->total_ghv;
            $lng_density_monthly = (is_null($bog_monthly->total_density) || $bog_count_monthly->total_density == 0) ? 0 : $bog_monthly->total_density / $bog_count_monthly->total_density;

            if ($total_ng_monthly != 0 && $lng_ghv_monthly != 0 && $lng_density_monthly != 0) {
                $bog_monthly_val = (($total_ng_monthly / $lng_ghv_monthly / $lng_density_monthly) / 170000) * 100;
            } else {
                $bog_monthly_val = 0;
            }

            $data['bog_daily'] = $bog_daily_val == 0 ? 0 : number_format($bog_daily_val, 3, ',', '.');
            $data['bog_date'] = $bog_date;
            $data['bog_monthly'] = $bog_monthly_val == 0 ? 0 : number_format($bog_monthly_val, 3, ',', '.');
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Cannot connect to SIMOM database', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get energy delivery summary — enhanced with yesterday data
     */
    public function getEnergyDelivery()
    {
        try {
            DB::connection('mysql_simom')->getPdo();

            $data = array();
            $currentYear = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->whereRaw('Year(Date) = Year(CURRENT_DATE())')->first();
            $allData = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->first();
            $dataYesterday = ProcessORF::selectRaw("SUM(Energy_Delivery) as eg")->whereRaw('DATE(Date) = CURDATE() - INTERVAL 1 DAY')->first();

            $data['current_year'] = $currentYear ? $currentYear->eg : 0;
            $data['all_data'] = $allData ? $allData->eg : 0;
            $data['data_yesterday'] = $dataYesterday ? $dataYesterday->eg : 0;

            $data['current_year'] = !is_null($data['current_year']) ? (float) $data['current_year'] : 0;
            $data['all_data'] = !is_null($data['all_data']) ? (float) $data['all_data'] : 0;
            $data['data_yesterday'] = !is_null($data['data_yesterday']) ? (float) $data['data_yesterday'] : 0;

            $data['current_year'] = number_format((float) $data['current_year'] * 1000, 2, ',', '.');
            $data['all_data'] = number_format((float) $data['all_data'] * 1000, 2, ',', '.');
            $data['data_yesterday'] = number_format((float) $data['data_yesterday'] * 1000, 2, ',', '.');
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Cannot connect to SIMOM database', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Send-out chart — cumulative PGN/PLN data
     */
    public function getSendOutChart(Request $request)
    {
        $yearNow = $request->year ?? date('Y');
        $yearComparison = $request->yearComparison ?? null;

        $data = MasterSheet::getCumulativeEachMontOnYear($yearNow);
        $dataComparison = $yearComparison !== null ? MasterSheet::getCumulativeEachMontOnYear($yearComparison) : null;

        $years = [];
        $years[] = $yearNow;
        if ($yearComparison !== null) {
            $years[] = $yearComparison;
        }

        $types = ["PGN", "PLN"];

        $dataChart = [
            "seriesData" => [],
            "categories" => [],
        ];

        foreach (array_keys($data) as $key) {
            $month = DateTime::createFromFormat('!m', $key)->format('F');
            array_push($dataChart['categories'], $month);
        }

        foreach ($years as $year) {
            foreach ($types as $partner) {
                $dt = array();
                $seriesName = $partner;
                $transposedData = ($year === $yearNow) ? $this->transpose($data) : $this->transpose($dataComparison);

                $dt['name'] = ($yearComparison === null) ? $seriesName : $seriesName . " " . $year;
                $dt['data'] = array_values($transposedData[$partner]);
                $dt['group'] = "Tahun " . $year;

                array_push($dataChart["seriesData"], $dt);
            }
        }

        return response()->json($dataChart);
    }

    /**
     * Helper: transpose array
     */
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

    /**
     * LNG Supply Projection Report (DataTables)
     */
    public function lngProjectionReport(Request $request)
    {
        $user = $this->authUser();
        $isExternal = $user->userInfo->type == 2;

        $allRecords = LNGSupplyProjection::orderBy('est_arrival', 'asc')->get();

        $stsCounters = [];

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
        }

        $viewData = DataTables::of($data->get())
            ->addColumn('kode_sts', function ($data) use ($allRecords, &$stsCounters) {
                $cargoOwner = $data->cargo_owner;
                if (!isset($stsCounters[$cargoOwner])) {
                    $stsCounters[$cargoOwner] = 0;
                }
                return $cargoOwner;
            })
            ->addColumn('sts_ke', function ($data) use ($allRecords) {
                $cargoOwner = $data->cargo_owner;
                $sameOwnerRecords = $allRecords->where('cargo_owner', $cargoOwner)->values();
                $index = $sameOwnerRecords->search(function ($item) use ($data) {
                    return $item->id === $data->id;
                });
                return $index !== false ? $index + 1 : '-';
            })
            ->addColumn('time_left', function ($data) {
                $endDate = date_create($data->est_departure);
                $now = date_create(date('Y-m-d'));
                $diff = date_diff($now, $endDate);

                if ($diff->format('%R') == "-") {
                    return "-";
                } else {
                    return $diff->format("%d Days Left");
                }
            })
            ->addColumn('raw_status', function ($data) use ($isExternal) {
                $adminView = "";

                if ($data->administration_status == "info") {
                    $adminView = "Info";
                } else if ($data->administration_status == "nominated") {
                    $adminView = $isExternal ? "SSCS (Progress)" : "Nominated";
                } else if ($data->administration_status == "sscs_in_progress") {
                    $adminView = "SSCS (Progress)";
                } else if ($data->administration_status == "sscs_completed") {
                    $adminView = "SSCS (Completed)";
                } else if ($data->administration_status == "completed") {
                    $adminView = "Completed";
                } else if ($data->administration_status == "cancelled") {
                    $adminView = "Cancelled";
                }

                return $adminView;
            })
            ->addColumn('cargo_owner_format', function ($data) {
                $isExternal = $data->users->userInfo->type == 2;
                $authAccess = $isExternal ? 'External' : 'Internal';
                return $data->cargo_owner . ' - ' . $data->cargo_number . ' (' . $authAccess . ')';
            })
            ->make(true);
        return $viewData;
    }

    /**
     * Laytime Report (DataTables)
     */
    public function laytimeReport(Request $request)
    {
        $user = $this->authUser();
        $isExternal = $user->userInfo->type == 2;
        $query = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection', 'shipNomination.ship']);

        if ($request->has('demurrageStatus')) {
            $query->where('is_demurrage', $request->demurrageStatus);
        }

        if ($isExternal) {
            $query->where('company_id', $user->company->id);
        }

        $viewData = datatables()->eloquent($query)
            ->addColumn('kode_sts', function ($data) {
                return $data->cargo_owner ?? '-';
            })
            ->addColumn('sts_ke', function ($data) {
                return '-';
            })
            ->addColumn('demurrage', function ($data) {
                if (is_null($data->is_demurrage)) {
                    return "Belum Input";
                } else if ($data->is_demurrage == true) {
                    return "Demurrage";
                } else if ($data->is_demurrage == false) {
                    return "Tidak";
                }
            })
            ->editColumn('ship_name', function ($data) {
                return $data->ship_name ?? optional(optional($data->shipNomination)->ship)->name ?? '-';
            })
            ->editColumn('gross_volume', function ($data) {
                return $data->gross_volume ?? optional(optional($data->shipNomination)->LNGSupplyProjection)->lng_nominated ?? 0;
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
                if (is_null($data->sts_start_time) || is_null($data->sts_end_time)) {
                    return '-';
                }
                $start = \Carbon\Carbon::parse($data->sts_start_time);
                $end = \Carbon\Carbon::parse($data->sts_end_time);
                $diff = $start->diff($end);
                return $diff->format('%d Hari %h Jam %i Menit');
            })
            ->make(true);

        return $viewData;
    }

    /**
     * LNG Nomination Report (DataTables)
     */
    public function lngNominationReport(Request $request)
    {
        $user = $this->authUser();
        $isExternal = $user->userInfo->type == 2;

        $query = LNGNomination::with('user', 'days');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($isExternal) {
            $query->where('company_id', $user->company->id);
        }

        return DataTables::eloquent($query)
            ->addColumn('client_name', function ($data) {
                $isExternal = optional(optional($data->user)->userInfo)->type == 2;
                $authAccess = $isExternal ? 'External' : 'Internal';
                $userName = optional($data->user)->name ?? '-';
                return $userName . ' (' . $authAccess . ')';
            })
            ->addColumn('raw_status', function ($data) use ($isExternal) {
                if ($data->status == "info") {
                    return $isExternal ? "Submitted" : "Info";
                } else if ($data->status == "revision") {
                    return "Revised";
                } else if ($data->status == "nominated") {
                    return "Nomination Accepted";
                } else if ($data->status == "progress") {
                    return "On Progress";
                } else if ($data->status == "done") {
                    return "Done";
                }
                return "";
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
                return $item->days[0]->operation_date ?? '-';
            })
            ->make(true);
    }

    /**
     * Keluhan Report (DataTables)
     */
    public function keluhanReport(Request $request)
    {
        $user = $this->authUser();
        $userInfo = $user->userInfo;

        if ($userInfo->type == 1 && $userInfo->division_id != $this->komersial_divisi_id && !$user->isDirekturUtama()) {
            $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('divisi_terkait_id', $userInfo->division_id);
        } else if ($userInfo->type == 2) {
            $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('company_id', $user->company_id);
        } else {
            $query = Keluhan::with('penanggung_jawab', 'divisi_terkait');
        }

        if ($request->input('divisi')) {
            $query->where('divisi_terkait_id', $request->input('divisi'));
        }

        if ($request->input('status')) {
            switch ($request->input('status')) {
                case 'info':
                    $query->where('status', 0);
                    break;
                case 'closed':
                    $query->where('status', 3);
                    break;
                default:
                    $query->where(function ($q) {
                        $q->where('status', 1)->orWhere('status', 2);
                    });
                    break;
            }
        }

        return DataTables::eloquent($query)
            ->editColumn('status', function ($item) use ($userInfo) {
                if ($item->status == 0) {
                    return $userInfo->type == 2 ? "Submitted" : "Info";
                } else if ($item->status == 1) {
                    if (!$item->penyelesaian) return "-";
                    $penyelesaian = date_create($item->penyelesaian);
                    $now = date_create(date('Y-m-d'));
                    $diff = date_diff($now, $penyelesaian);
                    return "Proses (" . $diff->format("%d") . " hari lagi)";
                } else if ($item->status == 2) {
                    if (!$item->penyelesaian) return "-";
                    $penyelesaian = date_create($item->penyelesaian);
                    $now = date_create(date('Y-m-d'));
                    $diff = date_diff($now, $penyelesaian);
                    if ($userInfo->type == 2) {
                        return "Proses (" . $diff->format("%d") . " hari lagi)";
                    } else {
                        return $item->is_revised == 0
                            ? "Validasi (" . $diff->format("%d") . " hari lagi)"
                            : "Revisi (" . $diff->format("%d") . " hari lagi)";
                    }
                } else {
                    return "Selesai";
                }
            })
            ->make(true);
    }

    /**
     * Administrasi Kontrak Report (DataTables)
     */
    public function administrasiKontrakReport(Request $request)
    {
        $user = $this->authUser();
        if (!$user || !$user->userInfo) {
            return response()->json(['error' => 'User info not found'], 403);
        }
        $divisionId = $user->userInfo->division_id ?? 1;

        if ($user->userInfo->type == 1 && !$user->isDirekturUtama()) {
            $data = Administration::where('division_id', $divisionId)->withCount('addendums')->get();
        } else {
            $data = Administration::withCount('addendums')->get();
        }

        $viewData = datatables()->of($data)
            ->editColumn('status', function ($data) {
                if (empty($data->end_date)) {
                    return "No Date";
                }
                $endDate = date_create($data->end_date);
                if (!$endDate) {
                    return "Invalid Date";
                }
                $now = date_create(date('Y-m-d'));
                $diff = date_diff($now, $endDate);
                if ($diff === false) {
                    return "Error";
                }

                if ($diff->format('%R') == "-") {
                    return "Expired";
                }

                $date = '';
                if ($diff->format('%y') > 0) {
                    $date .= $diff->format('%y') . " Tahun ";
                }
                if ($diff->format('%m') > 0) {
                    $date .= $diff->format('%m') . " Bulan ";
                }
                if (($diff->format('%a') > 0 && $diff->format('%y') == 0) || ($diff->format('%a') > 0 && $diff->format('%y') > 0 && $diff->format('%m') == 0)) {
                    $date .= $diff->format('%d') . " Hari ";
                }

                $warning = $diff->format('%a') <= 30 ? ' (Warning)' : '';
                return trim($date) . $warning;
            })
            ->make(true);

        return $viewData;
    }
}
