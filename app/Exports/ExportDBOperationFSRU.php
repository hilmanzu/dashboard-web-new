<?php

namespace App\Exports;

use App\Models\ProcessFSRU;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDBOperationFSRU implements FromCollection, WithHeadings
{
    public $start_date;
    public $end_date;

    public function __construct($start_date, $end_date)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return ProcessFSRU::whereBetween('Date', [$this->start_date, $this->end_date])
                            ->select(
                              'Date',
                              'LNG_Inventory',
                              'MDO_Stock',
                              'BOG',
                              'P_FSRU',
                              'T_FSRU',
                              'L1',
                              'L2',
                              'L3',
                              'L4',
                              'T1',
                              'T2',
                              'T3',
                              'T4',
                              'P1',
                              'P2',
                              'P3',
                              'P4',
                              'Cargo_Aktivities',
                              'Note_FSRU',
                              'Operator'
                            )
                            ->get();
    }

    public function headings(): array
    {
        return [
          "Date",
          "LNG Inventory (㎥)",
          "MDO Stock (Ton)",
          "BOG (Ton)",
          "Pressure FSRU (PSI)",
          "Temp. FSRU (⁰C)",
          "Level Tank 1 (meter)",
          "Level Tank 2 (meter)",
          "Level Tank 3 (meter)",
          "Level Tank 4 (meter)",
          "Temperature Tank 1 (⁰C)",
          "Temperature Tank 2 (⁰C)",
          "Temperature Tank 3 (⁰C)",
          "Temperature Tank 4 (⁰C)",
          "Pressure Tank 1 (kpa)",
          "Pressure Tank 2 (kpa)",
          "Pressure Tank 3 (kpa)",
          "Pressure Tank 4 (kpa)",
          "Cargo Aktivities",
          "Note",
          "Operator",
        ];
    }
}
