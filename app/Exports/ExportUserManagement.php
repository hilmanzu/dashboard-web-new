<?php

namespace App\Exports;

use App\Models\ProcessFSRU;
use App\Models\User;
use App\Models\UserInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Database\Eloquent\Collection;

class ExportUserManagement implements FromCollection, WithHeadings
{
  public $type;

  public function __construct($type)
  {
    $this->type = $type;
  }

  /**
   * @return \Illuminate\Support\Collection
   */
  public function collection()
  {
    $type = $this->type;
    $users = User::with('userInfo', 'company')->whereHas('userInfo', function ($query) use ($type) {
      $query->where('type', $type);
    })->get();


    $exportedData = [];

    foreach ($users as $user) {
      $data = [];
      $data['name'] = $user->name;
      if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
        $decoded = json_decode($user->userInfo->external_attributes, false);
        $data['division'] = $decoded->division;
        $data['duty'] = $decoded->duty;
        $data['department'] = $decoded->department;
        $data['type'] = 'Eksternal';
      } else {
        $data['division'] = $user->userInfo->division ? $user->userInfo->division->name : '-';
        $data['duty'] = $user->userInfo->duty ? $user->userInfo->duty->name : '-';
        $data['department'] = $user->userInfo->department ? $user->userInfo->department->name : '-';
        $data['type'] = 'Internal';
      }
      $data['status'] = $user->userInfo->status == 1 ? 'Aktif' : 'Non-Aktif';
      $exportedData[] = $data;
    }

    return new Collection($exportedData);
  }



  public function headings(): array
  {
    return [
      "Nama Pengguna",
      "Divisi",
      "Departemen",
      "Jabatan",
      "Tipe",
      "Status",
    ];
  }
}
