<?php

namespace App\Imports;

use App\Models\MaterialMenu;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class MaterialMenuImports implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     *
     */
    public function model(array $row)
    {
       // Check if the 'material_name' column is null
       if (is_null($row['material_name'])) {
        // Skip this row if 'material_name' is null
        return null;
    }
      return new MaterialMenu([
        //dd($row),
        'material_name' => $row['material_name'],
        'category' => $row['kategori'],
        'material_specification' => $row['material_specification'] ?? null,
        'brand' => $row['brand'] ?? null,
        'vendor' => $row['vendor'] ?? null,
        'material_code' => $row['material_code'] ?? null,
        'unit' => $row['unit'] ?? null,
        'currency' => $row['currency'],
        'material_price' => $row['material_price'],
        'quotation_date' => Carbon::parse($row['quotation_date'])->format('Y-m-d'),
        'document' => $row['document'] ?? null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }
}
