<?php

namespace App\Exports;

use App\Models\LaytimeDemurrage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class ExportLaytimeDemurrage implements FromCollection, WithHeadings
{
    public $isExternal;
    public $userId;

    public $companyId;

    public function __construct($isExternal = false, $userId = null, $companyId = null)
    {
        $this->isExternal = $isExternal;
        $this->userId = $userId;
        $this->companyId = $companyId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->isExternal) {
		$laytimeDemurrages = LaytimeDemurrage::where('company_id', $this->companyId)
			->orderBy('id', 'DESC')
			->get();
        } else {
            $laytimeDemurrages = LaytimeDemurrage::orderBy('sts_end_time', 'DESC')->get();
        }

	$exportedData = [];
	$idx = 1;
        foreach ($laytimeDemurrages as $laytimeDemurrage) {
            array_push($exportedData, [
                "id" => $idx,
                "sts_start_time" => $laytimeDemurrage->sts_start_time,
                "sts_end_time"=>$laytimeDemurrage->sts_end_time,
                "cargo_owner" => $laytimeDemurrage->cargo_owner,
                "lng_carrier" => $laytimeDemurrage->lng_carrier,
                "ship_name" => $laytimeDemurrage->ship_name,
                "sts_date" => $laytimeDemurrage->sts_start_time . ' - ' . $laytimeDemurrage->sts_end_time,
                "tank_condition" => $laytimeDemurrage->tank_condition,
                "gross_volume" => $laytimeDemurrage->gross_volume,
                "net_energy" => $laytimeDemurrage->net_energy,
                "allowed_time" => $laytimeDemurrage->allowed_time,
                "demurrage" => $laytimeDemurrage->is_demurrage == true ? 'Demurrage' : 'Tidak',
	    ]);
	    $idx++;
        }

        return new Collection($exportedData);
    }

    public function headings(): array
    {
        return [
            'NO',
            'ETD',
            'ETA',
            'PEMILIK KARGO',
            'SUMBER KARGO',
            'KAPAL',
            'TANGGAL KEGIATAN',
            'KONDISI TANGKI',
            'GROSS VOLUME',
            'NET ENERGY (MMBTU)',
            'IZINKAN LAYTIME',
            'DEMURRAGE',
        ];
    }
}
