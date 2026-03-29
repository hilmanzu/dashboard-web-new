<?php

namespace App\Exports;

use App\Models\ProcessORF;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDBOperationORF implements FromCollection, WithHeadings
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
        return ProcessORF::whereBetween('Date', [$this->start_date, $this->end_date])->get();
    }

    public function headings(): array
    {
        return [
          "Date",
          "Pressure Upstream (PSI)",
          "Temperature Upstream (⁰F)",
          "Pressure Downstream (PSI)",
          "Temperature Downstream (⁰F)",
          "Nomination (BBTU)",
          "Volume Delivery (MMSCF)",
          "Energy Delivery (BBTU)",
          "GHV (BTU/SCF)",
          "Dewpoint (⁰F)",
          "Allocation",
          "Note",
          "Operator"
        ];
    }
}
