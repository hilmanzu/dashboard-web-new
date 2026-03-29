<?php

namespace App\Exports;

use App\Models\ProcessFSRU;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDBOperationBOG implements FromCollection, WithHeadings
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
        $fsru = ProcessFSRU::whereBetween('Date', [$this->start_date, $this->end_date])
                            ->select(
                              'Date',
                              'LNG_Density',
                              'LNG_GHV',
                              'Vapour_Density',
                              'Vapour_GHV',
                              'Total_NG_Consumption'
                            )
                            ->get();
        $return_data = [];
        foreach ($fsru as $idx => $value) {
          $total_bog = 0;
          $allowed_bog = 170000 * (0.15 / 100);
          $total_ng = is_null($value->Total_NG_Consumption) ? 0 : $value->Total_NG_Consumption;
          $lng_ghv = is_null($value->LNG_GHV) ? 0 : $value->LNG_GHV;
          $lng_density = is_null($value->LNG_Density) ? 0 : $value->LNG_Density;

          if($total_ng != 0 && $lng_ghv != 0 && $lng_density != 0){
            $total_bog = $total_ng / $lng_ghv / $lng_density; 
          }

          array_push($return_data, [
            "Date" => $value->Date,
            "LNG_Density" => $value->LNG_Density,
            "LNG_GHV" => $value->LNG_GHV,
            "Vapour_Density" => $value->Vapour_Density,
            "Vapour_GHV" => $value->Vapour_GHV,
            "Total_NG_Consumption" => $value->Total_NG_Consumption,
            "total_bog" => $total_bog,
            "allowed_bog" => $allowed_bog,
            "bog_percentage" => $total_bog != 0 ? ($total_bog / 170000) * 100 : 0,
          ]);
        }

        return new Collection($return_data);
    }

    public function headings(): array
    {
        return [
          "Date",
          "LNG Density (kg/m³)",
          "LNG GHV (MMBtu/kg)",
          "Vapour Density (kg/m³)",
          "Vapour GHV (MMBtu/m³)",
          "Total LNG Consumption(MMBtu)",
          "Total BOG (㎥)",
          "Allowed BOG (㎥)",
          "BOG Percentage (%)"
        ];
    }
}
