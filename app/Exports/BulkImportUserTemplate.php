<?php

namespace App\Exports;

use App\Models\UserInfo;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BulkImportUserTemplate implements FromQuery, WithHeadings
{
  use Exportable;

  private $header = [];

  public function __construct(int $type)
  {
    switch ($type) {
      case UserInfo::TYPE_INTERNAL:
        $this->header = [
          'Nama Depan',
          'Nama Belakang',
          'Nomor Telepon',
          'Alamat',
          'Jabatan',
          'Divisi',
          'Departemen',
          'Email Pengguna',
          'Password',
        ];
        break;
      case UserInfo::TYPE_EXTERNAL:
        $this->header = [
          'Nama Depan',
          'Nama Belakang',
          'Nomor Telepon',
          'Alamat',
          'Perusahaan',
          'Divisi',
          'Departemen',
          'Telepon Perusahaan',
          'Email Perusahaan',
          'Email Pengguna',
          'Password',
        ];
        break;
    }
  }

  public function query()
  {
    return new Collection();
  }

  public function headings(): array
  {
    return $this->header;
  }

  public static function getHeaders(int $type)
  {
    $header = [];
    switch ($type) {
      case UserInfo::TYPE_INTERNAL:
        $header = [
          'Nama Depan',
          'Nama Belakang',
          'Nomor Telepon',
          'Alamat',
          'Jabatan',
          'Divisi',
          'Departemen',
          'Email Pengguna',
          'Password',
        ];
        break;
      case UserInfo::TYPE_EXTERNAL:
        $header = [
          'Nama Depan',
          'Nama Belakang',
          'Nomor Telepon',
          'Alamat',
          'Perusahaan',
          'Divisi',
          'Departemen',
          'Telepon Perusahaan',
          'Email Perusahaan',
          'Email Pengguna',
          'Password',
        ];
        break;
    }

    return $header;
  }
}
