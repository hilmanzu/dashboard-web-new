<?php

namespace App\Exports;

use App\Models\Administration;
use App\Models\WorkReferenceDocument;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDAK implements FromCollection, WithHeadings
{
  private $user;

  public function __construct($user)
  {
    $this->user = $user;
  }

  public function collection()
  {
    $data = ($this->user->userInfo->type == 1 && !$this->user->isDirekturUtama())
      ? WorkReferenceDocument::where('division_id', $this->user->userInfo->division_id ?? 1)->get()
      : WorkReferenceDocument::withCount('revisions')->get();

    $exportData = [];
    $count = 1;

    foreach ($data as $key => $datum) {
      // $startDate = $datum->start_date;
      // $endDate = $datum->end_date;
      // array_push($exportData, [
      //   "id" => $count,
      //   "contract_name" => $datum->contract_name,
      //   "mitra_name" => $datum->mitra_name,
      //   "category_name" => $datum->category_name,
      //   "start_date" => $startDate,
      //   "end_date" => $endDate,
      //   "adendum" => $datum->addendums_count . ' Adendum',
      //   "status" => $this->getStatus($endDate),
      // ]);

      $exportData[] = [
        'NO' => $count,
        'NAMA DOKUMEN' => $datum->wrd_name,
        'NOMOR DOKUMEN' => $datum->document_number,
        'TIPE DOKUMEN' => $datum->document_type,
        'STATUS' => $datum->status_text,
        'TANGGAL BERLAKU' => $datum->start_date,
        'TANGGAL BERAKHIR' => $datum->end_date,
        'REVISI' => $datum->revisions_count > 1 ? $datum->revisions_count . ' Revisi' : 'Tidak ada revisi',
      ];

      $count++;
    }
    return new Collection($exportData);
  }

  public function headings(): array
  {
    return [
      'NO',
      'NAMA DOKUMEN',
      'NOMOR DOKUMEN',
      'TIPE DOKUMEN',
      'STATUS',
      'TANGGAL BERLAKU',
      'TANGGAL BERAKHIR',
      'REVISI',
    ];
  }
}
