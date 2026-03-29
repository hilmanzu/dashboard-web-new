<?php

namespace App\Exports;

use App\Models\ShipNomination;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;
use App\Models\User;

class ExportShipNomination implements FromCollection, WithHeadings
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
            $shipNominations = ShipNomination::with(['ship'])->where('created_by', $this->userId)->get();
        } else {
            $shipNominations = ShipNomination::with(['ship'])->get();
        }

        // $isExternalText = $this->isExternal == true ? '- External' : ' - Internal';


        $exportedData = [];
        foreach ($shipNominations as $shipNomination) {
            $isExternalText = User::find($shipNomination->created_by)->userInfo->type == 2 ? '- External' : ' - Internal';

            if ($shipNomination->request_type == "new_vessel_compatibility_study") {
                $requestType = "New Vessel-Compatibility Study";
            } else if ($shipNomination->request_type == "registered_approved_vessel_safety_screening") {
                $requestType = "Registered/Approved Vessel-Safety Screening";
            } else {
                $requestType = "Belum Diisi";
            }
            
            $rawStatus = "";
            if ($shipNomination->status == "info") {
                $rawStatus = "Info";
            } else if ($shipNomination->status == "nominated") {
                $rawStatus = "Nominated";
            } else if ($shipNomination->status == "sscs_in_progress") {
                $rawStatus = "SSCS (Progress)";
            } else if ($shipNomination->status == "sscs_completed") {
                $rawStatus = "SSCS (Completed)";
            } else if ($shipNomination->status == "completed") {
                $rawStatus = "Completed";
            } else if ($shipNomination->status == "cancelled") {
                $rawStatus = "Cancelled";
            }

            array_push($exportedData, [
                "id" => $shipNomination->id,
                "client_name" => isset($shipNomination->client) ? $shipNomination->client->name . $isExternalText : 'Belum diisi',
                "ship_name" => $shipNomination->ship->name ?? 'Belum diisi',
                "type" => $requestType,
                "approver" => !is_null($shipNomination->approvedBy)? $shipNomination->approvedBy->name : "",
                "created_at" => $shipNomination->created_at,
                "status" => $rawStatus
            ]);
        }

        return new Collection($exportedData);
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'CLIENT NAME',
            'SHIP NAME',
            'TYPE',
            'APPROVER',
            'DATE',
            'STATUS'
        ];
    }
}
