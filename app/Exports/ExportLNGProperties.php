<?php

namespace App\Exports;

use App\Models\LNGProperties;
use Carbon\Carbon;
use App\Models\MasterSheet;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExportLNGProperties implements FromCollection, WithHeadings, WithTitle, WithEvents
{
  public $isExternal;
  public $userId;

  public function __construct($isExternal = false, $userId = null)
  {
    $this->isExternal = $isExternal;
    $this->userId = $userId;
  }
  public function title(): string
  {
    return 'LNG Properties';
  }
  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    if ($this->isExternal) {
      $lngproperties = '';
    } else {
      $lngproperties = LNGProperties::all();
    }

    $exportedData = [];
    foreach ($lngproperties as $lngproperty) {
      array_push(
        $exportedData,
        [
          "Tanggal Mulai" => Carbon::parse($lngproperty->start_date)->format('Y-m-d'),
          "Tanggal Selesai" => Carbon::parse($lngproperty->end_date)->format('Y-m-d'),
          "Publisher" => $lngproperty->publisher,
          "LNG Source" => $lngproperty->lng_source,
          "Mix Properties Caloric Value (MMBTU/M3)" => $lngproperty->mix_properties_caloric_value,
        ]
      );
    }

    return new Collection($exportedData);
  }

  public function headings(): array
  {
    return [
      [
        'TANGGAL MULAI',
        'TANGGAL SELESAI',
        'PUBLISHER',
        'LNG SOURCE',
        'MIX PROPERTIES CALORIC VALUE (MMBTU/M3)',
      ]
    ];
  }

  public function registerEvents(): array
  {
    return [
      AfterSheet::class => function (AfterSheet $event) {
        $sheet = $event->sheet;

        $sheet->getStyle('A1:E1')->applyFromArray([
          'font' => ['bold' => true],
          'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
            'wrapText' => true
          ],
          'borders' => [
            'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['argb' => '000000'],
            ],
          ],
        ]);
      }
    ];
  }
}
