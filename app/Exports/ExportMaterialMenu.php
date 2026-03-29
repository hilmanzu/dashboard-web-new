<?php

namespace App\Exports;

use App\Models\MaterialMenu;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class ExportMaterialMenu implements FromCollection, WithHeadings
{
  public $isExternal;
  public $userId;

  public $companyId;

  public function __construct($isExternal = false, $userId = null, $companyId = null)
  {
    $this->isExternal = $isExternal;
    $this->userId = $userId;
    $this->companyId = $companyId;
  }

  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    if ($this->isExternal) {
      $materials = '';
    } else {
      $materials = MaterialMenu::orderBy('material_name', 'DESC')->get();
    }

    $exportedData = [];
    $idx = 1;
    foreach ($materials as $material) {
      array_push($exportedData, [
        "id" => $idx,
        "Material" => $material->material_name,
        "Kategori" => $material->category,
        "Merk" => $material->brand,
        "Satuan" => $material->unit,
        "Vendor" => $material->vendor,
        "Spesifikasi Material" => $material->material_specification,
        "Kode Material" => $material->material_code,
        "Harga Material" => $material->currency . '' . $material->material_price,
        "Tanggal Kuotasi" => $material->quotation_date,
        "Link Dokumen" => $material->document,

      ]);
      $idx++;
    }

    return new Collection($exportedData);
  }

  public function headings(): array
  {
    return [
      'NO',
      'MATERIAL',
      'KATEGORI',
      'MERK',
      'SATUAN',
      'VENDOR',
      'SPESIFIKASI MATERIAL',
      'KODE MATERIAL',
      'HARGA MATERIAL',
      'TANGGAL KUOTASI',
      'LINK DOKUMEN',
    ];
  }
}
