<?php

namespace App\Exports;

use App\Models\LNGSupplyProjection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DownloadLNGSupplyProjection implements FromView
{
    public $id;

    public function __construct($id = "")
    {
        $this->id = $id;
    }

    public function view(): View
    {
        return view('download.lng-supply-projection', [
            'LNGSupplyProjection' => LNGSupplyProjection::where('id', $this->id)->first()
        ]);
    }
}
