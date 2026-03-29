<?php

namespace App\Exports;

use App\Models\ShipNomination;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DownloadSurveyResponseList implements FromView
{
    public $data;

    public function __construct($data = null)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        $viewData = [];
        $viewData['data'] = $this->data;
        // dd($viewData);
        return view('download.survey_response_list', $viewData);
    }
}
