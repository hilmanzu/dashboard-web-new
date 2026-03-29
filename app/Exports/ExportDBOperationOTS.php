<?php

namespace App\Exports;

use App\Models\ProcessOTS;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDBOperationOTS implements FromCollection, WithHeadings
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
        return ProcessOTS::whereBetween('Date', [$this->start_date, $this->end_date])->get();
    }

    public function headings(): array
    {
        return [
          "No",
          "Date",
          "Source",
          "Pressure Upstream (PSI)",
          "Temperature Upstream (⁰F)",
          "Pressure Down (PSI)",
          "Temperature Downstream (⁰F)",
          "Volume Delivery (MMSCF)",
          "Energy Delivery (BBTU)",
          "GHV (BTU/SCF)",
          "Dewpoint (⁰F)",
          "Note",
          "Operator"
        ];
    }
}
