<?php

namespace App\Exports;

use App\Models\ShipNomination;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DownloadShipNomination implements FromView
{
    public $id;

    public function __construct($id = "")
    {
        $this->id = $id;
    }

    public function view(): View
    {
        return view('download.ship-nomination', [
            'shipNomination' => ShipNomination::with([
                'ship', 
                'client', 
                'shipOperator', 
                'shipOwner', 
                'shipManagementEngineer', 
                'LNGSupplyProjection', 
                'ship.shipOwner'
            ])->where('id', $this->id)->first()
        ]);
    }
}
