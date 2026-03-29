<?php

namespace App\Http\Helper;

use alhimik1986\PhpExcelTemplator\PhpExcelTemplator;
use App\Models\LNGNomination;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LNGNominationReport
{

    /**
     * export the LNG Nomination Resource filtered by logged-in user
     */
    public static function exportData($nominations)
    {
        // comment this section for not using user
        $user = Auth::user();
        $nominations = LNGNomination::query();

        if($user->userInfo->type == 2){
           $nominations = $nominations->where('company_id', $user->company->id)->get();
        }else{
           $nominations = $nominations->get();
        }

        // for testing
        // $nominations = LNGNomination::orderBy('created_at', 'desc')->get();
        $templateFile = public_path('template/lng_nomination_export_template.xlsx');
        $fileName = "LNG_dan_Gas_Ex-LNG_Nomination_".date('d-m-Y').".xlsx";
        $payload = array();
        foreach ($nominations as $nomination) {
            $payload['[client_name]'][] = $nomination->company->name;
            $payload['[time_to_receive_nomination]'][] = date('m/d/Y H:i', strtotime($nomination->nomination_date)) ?? '-';
            $payload['[distribution_date]'][] = date('m/d/Y H:i', strtotime($nomination->days[0]->operation_date)) ?? '-';
            $payload['[tua_bbtud]'][] = $nomination->tua_bbtud_formated();
            $payload['[pgn_bbtud]'][] = $nomination->pgn_bbtud_formatted();
            $payload['[total_bbtud]'][] = $nomination->total_bbtud_formatted();
            $payload['[confirmation_bbtud]'][] = $nomination->confirmation_formatted();
            $payload['[ghv]'][] = $nomination->ghv_formatted();
            $payload['[tua_mmscfd]'][] = $nomination->tua_mmscfd_formatted();
            $payload['[pgn_mmscfd]'][] = $nomination->pgn_mmscfd_formatted();
            $payload['[total_mmscfd]'][] = $nomination->total_mmscfd_formatted();
            $payload['[availability_mmscfd]'][] = $nomination->availability_ghv_formatted();
            $payload['[total_revision]'][] = $nomination->total_revision == 0 ? '-' : $nomination->total_revision;
            if ($user->isAdmin()) {
                $payload['[status]'][] = LNGNomination::internalStatus($nomination->status);
            } else {
                $payload['[status]'][] = LNGNomination::externalStatus($nomination->status);
            }
        }
        PhpExcelTemplator::outputToFile($templateFile, $fileName, $payload);
    }

    public static function downloadSelectedReport($nomination, $group)
    {
        $status = $nomination->status;
        $nomination_date = date_format(date_create($nomination->nomination_date), 'F d,Y');
        $nomination_date_file = date_format(date_create($nomination->nomination_date), 'Y-m-d');
        $effective_date = date_format(date_create($nomination->days[0]->operation_date), 'F d,Y');
        $effective_time = date_format(date_create($nomination->days[0]->operation_date), 'H:i');
        $received_time = date_format(date_create($nomination->received_date), 'H:i');
        $params = [
            '{nomination_date}' => $nomination_date,
            '{effective_date}' => $effective_date,
            '{time_receivied_hour}' => $received_time,
            '{effective_date_hour}' => $effective_time,
        ];

        foreach ([1] as $day) {
            for ($i = 0; $i < 24; $i++) {
                $start = $i > 9 ? $i : '0' . $i;
                $end = ($i + 1) > 9 ? $i + 1 : '0' . ($i + 1);
                $index = "0" . $day . "_" . $start . "_" . $end . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = 0;
                $params[$indexPgn] = 0;
                $params[$indexTotal] = 0;
                $params[$indexPLI] = 0;
            }
        }

        foreach ($nomination->days as $day) {
            $day_formatted = date_format(date_create($day->operation_date), 'd F Y');
            $field = '{day_' . $day->operation_day . '}';
            $params[$field] = $day_formatted;
            foreach ($day->details as $detail) {
                $start_hour = explode(':', $detail->start_time,)[0];
                $end_hour = explode(':', $detail->end_time)[0];
                $index = "0" . $day->operation_day . "_" . $start_hour . "_" . $end_hour . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = $status == "nominated" ? $detail->tua_mmscfd : $detail->tua;
                $params[$indexPgn] = $status == "nominated" ? $detail->pgn_mmscfd : $detail->pgn;
                $params[$indexTotal] = $status == "nominated" ? $detail->total_mmscfd : $detail->total;
                $params[$indexPLI] = $status == "nominated" ? $detail->availability_mmscfd : $detail->pli_availability;
            }
        }

        $suffix = $status . "_" . $group;
        if ($group === "external") {
            $suffix = $group;
        }

        $template_name = "lng_nomination_download_" . $suffix . ".xlsx";
        $template_file = public_path('template/' . $template_name);
        $fileName = "LNG_NOMINATION_{$nomination_date_file}.xlsx";
        PhpExcelTemplator::outputToFile($template_file, $fileName, $params);
    }

    public static function attachSelectedReport($nomination, $group)
    {
        $status = $nomination->status;
        $nomination_date = date_format(date_create($nomination->nomination_date), 'F d,Y');
        $nomination_date_file = date_format(date_create($nomination->nomination_date), 'Y-m-d');
        $effective_date = date_format(date_create($nomination->days[0]->operation_date), 'F d,Y');
        $effective_time = date_format(date_create($nomination->days[0]->operation_date), 'H:i');
        $received_time = date_format(date_create($nomination->received_date), 'H:i');
        $params = [
            '{nomination_date}' => $nomination_date,
            '{effective_date}' => $effective_date,
            '{time_receivied_hour}' => $received_time,
            '{effective_date_hour}' => $effective_time,
            '{ghv}' => $nomination->ghv,
        ];

        foreach ([1] as $day) {
            for ($i = 0; $i < 24; $i++) {
                $start = $i > 9 ? $i : '0' . $i;
                $end = ($i + 1) > 9 ? $i + 1 : '0' . ($i + 1);
                $index = "0" . $day . "_" . $start . "_" . $end . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = 0;
                $params[$indexPgn] = 0;
                $params[$indexTotal] = 0;
                $params[$indexPLI] = 0;
            }
        }

        foreach ($nomination->days as $day) {
            $day_formatted = date_format(date_create($day->operation_date), 'd F Y');
            $field = '{day_' . $day->operation_day . '}';
            $params[$field] = $day_formatted;
            foreach ($day->details as $detail) {
                $start_hour = explode(':', $detail->start_time,)[0];
                $end_hour = explode(':', $detail->end_time)[0];
                $index = "0" . $day->operation_day . "_" . $start_hour . "_" . $end_hour . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = $status == "nominated" ? $detail->tua_mmscfd : $detail->tua;
                $params[$indexPgn] = $status == "nominated" ? $detail->pgn_mmscfd : $detail->pgn;
                $params[$indexTotal] = $status == "nominated" ? $detail->total_mmscfd : $detail->total;
                $params[$indexPLI] = $status == "nominated" ? $detail->availability_mmscfd : $detail->pli_availability;
            }
        }

        $suffix = $status . "_" . $group;
        if ($group === "external") {
            $suffix = $group;
        }

        $template_name = "lng_nomination_download_" . $suffix . ".xlsx";
        $template_file = public_path('template/' . $template_name);
        $fileName = storage_path("LNG_NOMINATION_{$nomination_date_file}.xlsx");

        if (Storage::exists($fileName)) {
            Storage::delete($fileName);
        }
        PhpExcelTemplator::saveToFile($template_file, $fileName, $params);
        return $fileName;
    }

     public static function downloadReport($nomination, $group)
    {
        $status = $nomination->status;
        $nomination_date = date_format(date_create($nomination->nomination_date), 'F d,Y');
        $nomination_date_file = date_format(date_create($nomination->nomination_date), 'Y-m-d');
        $effective_date = date_format(date_create($nomination->days[0]->operation_date), 'F d,Y');
        $effective_time = date_format(date_create($nomination->days[0]->operation_date), 'H:i');
        $received_time = date_format(date_create($nomination->received_date), 'H:i');
        $params = [
            '{nomination_date}' => $nomination_date,
            '{effective_date}' => $effective_date,
            '{time_receivied_hour}' => $received_time,
            '{effective_date_hour}' => $effective_time,
            '{ghv}' => $nomination->ghv,
        ];

        foreach ([1] as $day) {
            for ($i = 0; $i < 24; $i++) {
                $start = $i > 9 ? $i : '0' . $i;
                $end = ($i + 1) > 9 ? $i + 1 : '0' . ($i + 1);
                $index = "0" . $day . "_" . $start . "_" . $end . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = 0;
                $params[$indexPgn] = 0;
                $params[$indexTotal] = 0;
                $params[$indexPLI] = 0;
            }
        }

        foreach ($nomination->days as $day) {
            $day_formatted = date_format(date_create($day->operation_date), 'd F Y');
            $field = '{day_' . $day->operation_day . '}';
            $params[$field] = $day_formatted;
            foreach ($day->details as $detail) {
                $start_hour = explode(':', $detail->start_time,)[0];
                $end_hour = explode(':', $detail->end_time)[0];
                $index = "0" . $day->operation_day . "_" . $start_hour . "_" . $end_hour . "_";
                $indexTua = "{" . $index . "tua}";
                $indexPgn = "{" . $index . "pgn}";
                $indexTotal = "{" . $index . "total}";
                $indexPLI = "{" . $index . "pli}";
                $params[$indexTua] = $status == "nominated" ? $detail->tua_mmscfd : $detail->tua;
                $params[$indexPgn] = $status == "nominated" ? $detail->pgn_mmscfd : $detail->pgn;
                $params[$indexTotal] = $status == "nominated" ? $detail->total_mmscfd : $detail->total;
                $params[$indexPLI] = $status == "nominated" ? $detail->availability_mmscfd : $detail->pli_availability;
            }
        }

        $suffix = $status . "_" . $group;
        if ($group === "external") {
            $suffix = $group;
        }

        $template_name = "lng_nomination_download_" . $suffix . ".xlsx";
        $template_file = public_path('template/' . $template_name);
        $fileName = storage_path("LNG_NOMINATION_{$nomination_date_file}.xlsx");
        PhpExcelTemplator::outputToFile($template_file, $fileName, $params);
        // return $fileName;
    }
}
