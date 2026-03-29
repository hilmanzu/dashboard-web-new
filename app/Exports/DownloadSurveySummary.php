<?php

namespace App\Exports;

use App\Models\ShipNomination;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DownloadSurveySummary implements FromView
{
    public $data;

    public function __construct($data = null)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        // $viewData = [];
        // $viewData['data'] = $this->data;
        return view('download.survey_all_summary', $this->data);
    }
}
