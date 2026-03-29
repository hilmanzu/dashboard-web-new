<?php

namespace App\Exports;

use App\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;
use Maatwebsite\Excel\Events\AfterSheet;
use \Maatwebsite\Excel\Sheet;

class SurveyResponse implements FromView, WithEvents
{
    public $data;
    public $requestData;

    public function __construct($data = "", $requestData = "")
    {
        $this->data = $data;
        $this->requestData = $requestData;
    }

    public function view(): View
    {
        
        // dd($this->data->surveyResponseQuestionList);
        return view('exports.survey_and_response', [
            'surveyResponse' => $this->data,
            'requestData' => $this->requestData,
        ]);
    }

    public function registerEvents(): array
    {
        Sheet::macro('styleCells', function (Sheet $sheet, string $cellRange, array $style) {
            $sheet->getDelegate()->getStyle($cellRange)->applyFromArray($style);
        });

        $surveyResponse = $this->data;

        return [
            AfterSheet::class    => function(AfterSheet $event) use ($surveyResponse) {
                $customerDetailLength = count($surveyResponse->surveyResponseCustomerDetail) + 7;
                $customerCellEnd = 'J'.strval($customerDetailLength);
                
                $event->sheet->styleCells(
                    'A7:'.$customerCellEnd,
                    [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => '00000000'],
                            ],
                        ]
                    ]
                );

                $questionsLength = count($surveyResponse->survey->surveyQuestion);
                $questionsDetailLength = 0;
                $questionsListLength = 0;
                $notesLength = 4;
                $buffer = 8;

                foreach ($surveyResponse->survey->surveyQuestion as $row) {
                    $questionsDetailLength = $questionsDetailLength + count($row->surveyQuestionDetail);

                    foreach ($row->surveyQuestionDetail as $detail) {
                        $questionsListLength = $questionsDetailLength + count($detail->surveyQuestionList);
                    }
                }
                
                $totalLength = $customerDetailLength + $buffer + $questionsLength + $questionsDetailLength + $questionsListLength + $notesLength;
               
                $customerCellStart = 'A'.strval($customerDetailLength + 2);
                $customerCellEnd = 'J'.strval($customerDetailLength + $totalLength);

                // dd($customerCellStart.':'.$customerCellEnd);

                $event->sheet->styleCells(
                    $customerCellStart.':'.$customerCellEnd,
                    [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => '00000000'],
                            ],
                        ]
                    ]
                );
            },
        ];


    }
}