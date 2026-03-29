<?php

namespace App\Exports;

use App\Models\LNGSupplyProjection;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;
use App\Models\User;

class ExportLNGSupplyProjection implements FromCollection, WithHeadings
{
    public $isExternal;
    public $userId;

    public function __construct($isExternal = false, $userId = null)
    {
        $this->isExternal = $isExternal;
        $this->userId = $userId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->isExternal) {
            $lngSuppylProjection = LNGSupplyProjection::where('created_by', $this->userId)->get();
        } else {
            $lngSuppylProjection = LNGSupplyProjection::all();
        }

        $exportedData = [];
        foreach ($lngSuppylProjection as $idx => $supplyProjection) {
            $toDate = Carbon::parse($supplyProjection->est_departure);
            $today = Carbon::now();
            $daysLeft = $toDate->diffInDays($today);
            $isExternalText = User::find($supplyProjection->created_by)->userInfo->type == 2 ? '- External' : ' - Internal';


            array_push($exportedData, [
                "No" => $idx + 1,
                "cargo_owner" => $supplyProjection->cargo_owner . ' - ' . $supplyProjection->cargo_number . $isExternalText,
                "etd" => $supplyProjection->est_departure,
                "eta" => $supplyProjection->est_arrival,
                "lng_source" => $supplyProjection->lng_source,
                "lng_carrier" => $supplyProjection->lng_carrier,
                "terminal" => $supplyProjection->terminal,
                "lng_nominated" => $supplyProjection->lng_nominated,
                "realization" => $supplyProjection->realization,
                "time_left" => $daysLeft . ' hari',
                "administration_status" => $supplyProjection->administration_status,
                "operational_status" => $supplyProjection->operational_status
            ]);
        }

        return new Collection($exportedData);
    }

    public function headings(): array
    {
        return [
            'ID',
            'PEMILIK KARGO',
            'ETD',
            'ETA',
            'SUMBER LNG',
            'PENGANGKUT LNG',
            'TERMINAL',
            'RENCANA',
            'REALISASI',
            'WAKTU TERSISA',
            'STATUS ADMINISTRASI',
            'STATUS OPERASIONAL'
        ];
    }
}
