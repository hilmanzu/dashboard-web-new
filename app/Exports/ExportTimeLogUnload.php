<?php

namespace App\Exports;

use App\Models\LaytimeDemurrage;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Carbon\Carbon;
use Carbon\CarbonInterval;
class ExportTimeLogUnload implements WithColumnFormatting, FromView, ShouldAutoSize
{
	public $id; //laytime_demurrage id
	public $data;

	public function __construct($id)
	{
		$this->id = $id;
	}

	public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }

	public function view(): View
	{
		$laytimeDemurrage = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection'])->find($this->id);
		$data['laytimeDemurrage'] = $laytimeDemurrage;

		$allFast = new Carbon($laytimeDemurrage->all_fast);
		$pilotOnBoard = new Carbon($laytimeDemurrage->pilot_on_board);
		$completedDisconnectionOfLiquidHose = new Carbon($laytimeDemurrage->completed_disconnection_of_liquid_hose);
		$completedDisconnectionOfVaporHose = new Carbon($laytimeDemurrage->completed_disconnection_of_vapor_hose);
		$documentOnBoard = new Carbon($laytimeDemurrage->document_on_board);

		$berthing = $allFast->diffInMinutes($pilotOnBoard);
		$allTimeCDLH = $allFast->diffInMinutes($completedDisconnectionOfLiquidHose);
		$allTimeCDVH = $allFast->diffInMinutes($completedDisconnectionOfVaporHose);
		$allTimeDob = $allFast->diffInMinutes($documentOnBoard);

		$cascadeBerthing = CarbonInterval::minutes($berthing)->cascade();
		$cascadeAllTimeCDLH = CarbonInterval::minutes($allTimeCDLH)->cascade();
		$cascadeAllTimeCDVH = CarbonInterval::minutes($allTimeCDVH)->cascade();
		$cascadeAllTimeDOB = CarbonInterval::minutes($allTimeDob)->cascade();
		
		$allFastTimeSlowest = max($allTimeCDLH, $allTimeCDVH);
		$minTimeFormat = min($allFastTimeSlowest, $allTimeDob);
		$cascadeMinTimeFormat = CarbonInterval::minutes($minTimeFormat)->cascade();

		$data['berthingFormat'] = $cascadeBerthing->d > 0 ? $cascadeBerthing->d * 24 : $cascadeBerthing->h . ':' . ($cascadeBerthing->i <= 9 ? '0' . $cascadeBerthing->i : $cascadeBerthing->i);
		$data['allTimeCDLHFormat'] = ($cascadeAllTimeCDLH->d > 0 ? $cascadeAllTimeCDLH->d * 24 + $cascadeAllTimeCDLH->h : $cascadeAllTimeCDLH->h) . ':' . ($cascadeAllTimeCDLH->i <= 9 ? '0' . $cascadeAllTimeCDLH->i : $cascadeAllTimeCDLH->i);
		$data['allTimeCDVHFormat'] = ($cascadeAllTimeCDVH->d > 0 ? $cascadeAllTimeCDVH->d * 24 + $cascadeAllTimeCDVH->h : $cascadeAllTimeCDVH->h) . ':' . ($cascadeAllTimeCDVH->i <= 9 ? '0' . $cascadeAllTimeCDVH->i : $cascadeAllTimeCDVH->i);
		$data['allTimeDOBFormat'] = ($cascadeAllTimeDOB->d > 0 ? $cascadeAllTimeDOB->d * 24 + $cascadeAllTimeDOB->h : $cascadeAllTimeDOB->h) . ':' . ($cascadeAllTimeDOB->i <= 9 ? '0' . $cascadeAllTimeDOB->i : $cascadeAllTimeDOB->i);
		$data['minTimeFormat'] = ($cascadeMinTimeFormat->d > 0 ? $cascadeMinTimeFormat->d * 24 + $cascadeMinTimeFormat->h : $cascadeMinTimeFormat->h) . ':' . ($cascadeMinTimeFormat->i <= 9 ? '0' . $cascadeMinTimeFormat->i : $cascadeMinTimeFormat->i);

		$data['berthingHours'] = $berthing / 60;
		$data['allTimeCDLHHours'] = $allTimeCDLH / 60;
		$data['allTimeCDVHHours'] = $allTimeCDVH / 60;
		$data['allTimeDobHours'] = $allTimeDob / 60;
		
		
		$allFastSlowest =  max($data['allTimeCDLHHours'], $data['allTimeCDVHHours']);
		$data['realizationTimeHours'] = min($allFastSlowest, $data['allTimeDobHours']);

    $data['stsDate'] = date('d M Y', strtotime($laytimeDemurrage->sts_start_time)) . ' - ' . date('d M Y', strtotime($laytimeDemurrage->sts_end_time));

		return view('exports.time_log_unload', [
			'data' => $data
		]);
	}
}
