<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExportAllSheet implements WithMultipleSheets
{
    protected $isExternal;
    protected $userId;

    public function __construct($isExternal = false, $userId = null)
    {
        $this->isExternal = $isExternal;
        $this->userId = $userId;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Sheet 1: Master Sheet
        $sheets[] = new ExportMasterSheet($this->isExternal, $this->userId);

        // Sheet 2: misalnya sheet lain
        $sheets[] = new ExportLNGProperties($this->isExternal, $this->userId);

        return $sheets;
    }
}
