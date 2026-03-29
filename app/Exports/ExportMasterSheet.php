<?php

namespace App\Exports;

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

class ExportMasterSheet implements FromCollection, WithHeadings, WithEvents, WithTitle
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
    return 'Mastersheet';
  }
  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    if ($this->isExternal) {
      $mastersheets = '';
    } else {
      $mastersheets = MasterSheet::with([
        'tankInventory',
        'linepack',
        'sendOut',
        'bog',
        'uag'
      ])->orderBy('date', 'desc')->get();
    }

    $exportedData = [];
    foreach ($mastersheets as $mastersheet) {
      array_push(
        $exportedData,
        [
          "Tanggal" => Carbon::parse($mastersheet->date)->format('Y-m-d'),

          "Tank Inventory Total (M3)" => $mastersheet->tankInventory->total_m3,
          "Tank Inventory Total (MMBTU)" => $mastersheet->tankInventory->total_mmbtu,
          "Tank Inventory Liquid M3 CT1" => $mastersheet->tankInventory->liquid_m3_ct1,
          "Tank Inventory Liquid M3 CT2" => $mastersheet->tankInventory->liquid_m3_ct2,
          "Tank Inventory Liquid M3 CT3" => $mastersheet->tankInventory->liquid_m3_ct3,
          "Tank Inventory Liquid M3 CT4" => $mastersheet->tankInventory->liquid_m3_ct4,
          "Tank Inventory PGN (M3)" => $mastersheet->tankInventory->pgn_m3,
          "Tank Inventory PGN (MMBTU)" => $mastersheet->tankInventory->pgn_mmbtu,
          "Tank Inventory PLN (M3)" => $mastersheet->tankInventory->pln_m3,
          "Tank Inventory PLN (MMBTU)" => $mastersheet->tankInventory->pln_mmbtu,

          "Linepack Total (MMBTU)" => $mastersheet->linepack->total_mmbtu,
          "Linepack PGN (MMBTU)" => $mastersheet->linepack->pgn_mmbtu,
          "Linepack PLN (MMBTU)" => $mastersheet->linepack->pln_mmbtu,

          "Sendout Total (MMBTU)" => $mastersheet->sendOut->total_mmbtu,
          "Sendout Total (M3)" => $mastersheet->sendOut->total_m3,
          "Sendout PGN (MMBTU)" => $mastersheet->sendOut->pgn_mmbtu,
          "Sendout PGN (M3)" => $mastersheet->sendOut->pgn_m3,
          "Sendout PLN (MMBTU)" => $mastersheet->sendOut->pln_mmbtu,
          "Sendout PLN (M3)" => $mastersheet->sendOut->pln_m3,

          "BOG Total (MMBTU)" => $mastersheet->bog->total_mmbtu,
          "BOG Total (M3)" => $mastersheet->bog->total_m3,
          "BOG Total Percentage" => $mastersheet->bog->total_percentage,
          "BOG PGN (MMBTU)" => $mastersheet->bog->pgn_mmbtu,
          "BOG PGN (M3)" => $mastersheet->bog->pgn_m3,
          "BOG PGN Percentage" => $mastersheet->bog->pgn_percentage,
          "BOG PLN (MMBTU)" => $mastersheet->bog->pln_mmbtu,
          "BOG PLN (M3)" => $mastersheet->bog->pln_m3,
          "BOG PLN Percentage" => $mastersheet->bog->pln_percentage,

          "UAG Linepack Discrepancy (MMBTU)" => $mastersheet->uag->mmbtu,
        ]
      );
    }

    return new Collection($exportedData);
  }

  public function headings(): array
  {
    return [
      [
        'TANGGAL',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'TANK INVENTORY',
        'LINEPACK',
        'LINEPACK',
        'LINEPACK',
        'SEND OUT',
        'SEND OUT',
        'SEND OUT',
        'SEND OUT',
        'SEND OUT',
        'SEND OUT',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'BOG',
        'UAG'
      ],
      [
        '',
        // Tank Inventory
        'TOTAL (M3)',
        'TOTAL (MMBTU)',
        'LIQUID (M3) CT1',
        'LIQUID (M3) CT2',
        'LIQUID (M3) CT3',
        'LIQUID (M3) CT4',
        'PGN (M3)',
        'PGN (MMBTU)',
        'PLN (M3)',
        'PLN (MMBTU)',

        // Linepack
        'TOTAL (MMBTU)',
        'PGN (MMBTU)',
        'PLN (MMBTU)',

        // Sendout
        'TOTAL (MMBTU)',
        'TOTAL (M3)',
        'PGN (MMBTU)',
        'PGN (M3)',
        'PLN (MMBTU)',
        'PLN (M3)',

        // BOG
        'TOTAL (MMBTU)',
        'TOTAL (M3)',
        'TOTAL (%)',
        'PGN (MMBTU)',
        'PGN (M3)',
        'PGN (%)',
        'PLN (MMBTU)',
        'PLN (M3)',
        'PLN (%)',

        // UAG
        'LINEPACK DISCREPANCY (MMBTU)'
      ]
    ];
  }

  public function registerEvents(): array
  {
    return [
      AfterSheet::class => function (AfterSheet $event) {
        $sheet = $event->sheet;
        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:K1');
        $sheet->mergeCells('L1:N1');
        $sheet->mergeCells('O1:T1');
        $sheet->mergeCells('U1:AC1');

        $sheet->getStyle('A1:AD2')->applyFromArray([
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
