<?php

namespace App\Exports;

use App\Models\Administration;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportAdministration implements FromCollection, WithHeadings
{
	public $isExternal;
	public $divisionId;

	public function __construct($isExternal = false, $divisionId = null)
	{
		$this->isExternal = $isExternal;
		$this->divisionId = $divisionId;
	}

	public function getStatus($endDate) {
		$renderEndDate = date_create($endDate);
		$now = date_create(date('Y-m-d'));

		$diff = date_diff($now, $renderEndDate);

		return $diff->format("%a hari");
	}

	public function collection()
	{
		$data = Administration::where('division_id', $this->divisionId)
			->withCount('addendums')->orderBy('id', 'desc')->get();

		$exportData = [];
		$count = 1;

		foreach ($data as $key => $datum) {
			$startDate = $datum->start_date;
			$endDate = $datum->end_date;

			array_push($exportData, [
				"id" => $count,
				"contract_name" => $datum->contract_name,
				"mitra_name" => $datum->mitra_name,
				"category_name" => $datum->category_name,
				"start_date" => $startDate,
				"end_date" => $endDate,
				"adendum" => $datum->addendums_count . ' Adendum',
				"status" => $this->getStatus($endDate),
			]);
			$count++;
		}
		return new Collection($exportData);
	}
	public function headings(): array
	{
		return [
			'NO',
			'NAMA KONTRAK',
			'NAMA MITRA',
			'KATEGORI',
			'TANGGAL MULAI',
			'TANGGAL SELESAI',
			'ADENDUM',
			'STATUS',
		];
	}
}