<?php

namespace App\Enums;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use DateInterval;
use DateTime;

class MasterSheetMapping
{
  const REMARK = 69;
  const DATE = 1;
  const TANK_INVENTORY_TOTAL_M3 = 2;
  const TANK_INVENTORY_TOTAL_MMBTU = 3;
  const TANK_INVENTORY_LIQUID_CT1 = 4;
  const TANK_INVENTORY_LIQUID_CT2 = 5;
  const TANK_INVENTORY_LIQUID_CT3 = 6;
  const TANK_INVENTORY_LIQUID_CT4 = 7;
  const TANK_INVENTORY_PGN_M3 = 8;
  const TANK_INVENTORY_PGN_MMBTU = 9;
  const TANK_INVENTORY_PLN_M3 = 10;
  const TANK_INVENTORY_PLN_MMBTU = 11;
  const LINEPACK_TOTAL_MMBTU = 12;
  const LINEPACK_PGN_MMBTU = 13;
  const LINEPACK_PLN_MMBTU = 14;
  const SEND_OUT_TOTAL_M3 = 15;
  const SEND_OUT_TOTAL_MMBTU = 16;
  const SEND_OUT_PGN_M3 = 17;
  const SEND_OUT_PGN_MMBTU = 18;
  const SEND_OUT_PLN_M3 = 19;
  const SEND_OUT_PLN_MMBTU = 20;
  const BOG_TOTAL_M3 = 21;
  const BOG_TOTAL_MMBTU = 22;
  const BOG_TOTAL_PERCENTAGE = 23;
  const BOG_PGN_M3 = 24;
  const BOG_PGN_MMBTU = 25;
  const BOG_PGN_PERCENTAGE = 26;
  const BOG_PLN_M3 = 27;
  const BOG_PLN_MMBTU = 28;
  const BOG_PLN_PERCENTAGE = 29;
  const UAG_MMBTU = 30;

  const LNG_PROPERTIES_START_DATE = 31;
  const LNG_PROPERTIES_END_DATE = 32;
  const LNG_PROPERTIES_PUBLISHER = 33;
  const LNG_PROPERTIES_LNG_SOURCE = 34;
  const LNG_PROPERTIES_MIX_PROPERTIES_CALORIC_VALUE = 35;

  const MASTERSHEET = 100;
  const TANK_INVENTORY = 101;
  const LINEPACK = 102;
  const SEND_OUT = 103;
  const BOG = 104;
  const UAG = 105;
  const LNG_PROPERTIES = 106;

  const SHEET_MASTERSHEET = 200;
  const SHEET_LNG_PROPERTIES = 201;

  const ONEDRIVE = 300;

  const sheets = [
    self::SHEET_MASTERSHEET => [
      "sheet" => "Mastersheet",
      "tables" =>
      [
        self::MASTERSHEET => [
          "label" => "Master Sheet",
          "table" => "master_sheet",
          "parent" => true,
          "parentId" => self::DATE,
          "columns" => [
            self::REMARK => [
              "isVisible" => false,
              "label" => "Remark",
            ],
            self::DATE => [
              "column" => "date",
              "type" => "date",
              "cast" => "datesince1900",
              "label" => "Tanggal",
            ],
          ],
        ],
        self::TANK_INVENTORY => [
          "label" => "Tank Inventory",
          "table" => "tank_inventory",
          "parent" => false,
          "columns" => [
            self::TANK_INVENTORY_TOTAL_M3 => [
              "column" => "total_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (M3)",
            ],
            self::TANK_INVENTORY_TOTAL_MMBTU => [
              "column" => "total_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (MMBTU)",
            ],
            self::TANK_INVENTORY_LIQUID_CT1 => [
              "column" => "liquid_m3_ct1",
              "type" => "number",
              "cast" => "float",
              "label" => "Liquid (M3) CT1",
            ],
            self::TANK_INVENTORY_LIQUID_CT2 => [
              "column" => "liquid_m3_ct2",
              "type" => "number",
              "cast" => "float",
              "label" => "Liquid (M3) CT2",
            ],
            self::TANK_INVENTORY_LIQUID_CT3 => [
              "column" => "liquid_m3_ct3",
              "type" => "number",
              "cast" => "float",
              "label" => "Liquid (M3) CT3",
            ],
            self::TANK_INVENTORY_LIQUID_CT4 => [
              "column" => "liquid_m3_ct4",
              "type" => "number",
              "cast" => "float",
              "label" => "Liquid (M3) CT4",
            ],
            self::TANK_INVENTORY_PGN_M3 => [
              "column" => "pgn_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (M3)",
            ],
            self::TANK_INVENTORY_PGN_MMBTU => [
              "column" => "pgn_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (MMBTU)",
            ],
            self::TANK_INVENTORY_PLN_M3 => [
              "column" => "pln_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (M3)",
            ],
            self::TANK_INVENTORY_PLN_MMBTU => [
              "column" => "pln_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (MMBTU)",
            ],
          ],
        ],
        self::LINEPACK => [
          "label" => "Linepack",
          "table" => "linepack",
          "parent" => false,
          "columns" => [
            self::LINEPACK_TOTAL_MMBTU => [
              "column" => "total_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (MMBTU)",
            ],
            self::LINEPACK_PGN_MMBTU => [
              "column" => "pgn_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (MMBTU)",
            ],
            self::LINEPACK_PLN_MMBTU => [
              "column" => "pln_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (MMBTU)",
            ],
          ],
        ],
        self::SEND_OUT => [
          "label" => "Send Out",
          "table" => "send_out",
          "parent" => false,
          "columns" => [
            self::SEND_OUT_TOTAL_M3 => [
              "column" => "total_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (M3)",
            ],
            self::SEND_OUT_TOTAL_MMBTU => [
              "column" => "total_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (MMBTU)",
            ],
            self::SEND_OUT_PGN_M3 => [
              "column" => "pgn_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (M3)",
            ],
            self::SEND_OUT_PGN_MMBTU => [
              "column" => "pgn_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (MMBTU)",
            ],
            self::SEND_OUT_PLN_M3 => [
              "column" => "pln_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (M3)",
            ],
            self::SEND_OUT_PLN_MMBTU => [
              "column" => "pln_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (MMBTU)",
            ],
          ],
        ],
        self::BOG => [
          "label" => "BOG",
          "table" => "bog",
          "parent" => false,
          "columns" => [
            self::BOG_TOTAL_M3 => [
              "column" => "total_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (M3)",
            ],
            self::BOG_TOTAL_MMBTU => [
              "column" => "total_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "Total (MMBTU)",
            ],
            self::BOG_TOTAL_PERCENTAGE => [
              "column" => "total_percentage",
              "type" => "percentage",
              "cast" => "float",
              "label" => "Total (%)",
            ],
            self::BOG_PGN_M3 => [
              "column" => "pgn_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (M3)",
            ],
            self::BOG_PGN_MMBTU => [
              "column" => "pgn_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PGN (MMBTU)",
            ],
            self::BOG_PGN_PERCENTAGE => [
              "column" => "pgn_percentage",
              "type" => "percentage",
              "cast" => "float",
              "label" => "PGN (%)",
            ],
            self::BOG_PLN_M3 => [
              "column" => "pln_m3",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (M3)",
            ],
            self::BOG_PLN_MMBTU => [
              "column" => "pln_mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "PLN (MMBTU)",
            ],
            self::BOG_PLN_PERCENTAGE => [
              "column" => "pln_percentage",
              "type" => "percentage",
              "cast" => "float",
              "label" => "PLN (%)",
            ],
          ],
        ],
        self::UAG => [
          "label" => "UAG",
          "table" => "uag",
          "parent" => false,
          "columns" => [
            self::UAG_MMBTU => [
              "column" => "mmbtu",
              "type" => "number",
              "cast" => "float",
              "label" => "Linepack Discrepancy (MMBTU)",
            ],
          ],
        ],
      ]
    ],
    self::SHEET_LNG_PROPERTIES => [
      "sheet" => "LNG PROPERTIES",
      "tables" => [
        self::LNG_PROPERTIES => [
          "label" => "LNG Properties",
          "table" => "lng_properties",
          "parent" => true,
          "columns" => [
            self::LNG_PROPERTIES_START_DATE => [
              "column" => "start_date",
              "type" => "date",
              "cast" => "startDate",
              "label" => "Tanggal Mulai",
            ],
            self::LNG_PROPERTIES_END_DATE => [
              "column" => "end_date",
              "type" => "date",
              "cast" => "endDate",
              "label" => "Tanggal Selesai",
            ],
            self::LNG_PROPERTIES_PUBLISHER => [
              "column" => "publisher",
              "type" => "string",
              "cast" => "string",
              "label" => "Publisher",
            ],
            self::LNG_PROPERTIES_LNG_SOURCE => [
              "column" => "lng_source",
              "type" => "string",
              "cast" => "string",
              "label" => "LNG Source",
            ],
            self::LNG_PROPERTIES_MIX_PROPERTIES_CALORIC_VALUE => [
              "column" => "mix_properties_caloric_value",
              "type" => "number",
              "cast" => "float",
              "label" => "Mix Properties Caloric Value (MMBTU/M3)",
            ]
          ],
        ],
      ]
    ]
  ];

  private int $value;

  public function __construct(int $value)
  {
    $this->value = $value;
  }

  public static function getSheets(): array
  {
    $sheets = [];

    foreach (self::sheets as $key => $value) {
      $sheets[] = ['value' => $key, 'label' => $value['sheet']];
    }

    return $sheets;
  }

  public static function getTables(int $sheet): array
  {
    $tables = [];

    foreach (self::sheets[$sheet]['tables'] as $key => $value) {
      $tables[] = ['value' => $key, 'table' => $value['table'], 'label' => $value['label'], 'parent' => $value['parent']];
    }

    return $tables;
  }

  public static function getSheetFromTable(int $table): int
  {
    foreach (self::sheets as $key => $value) {
      if (array_key_exists($table, $value['tables'])) {
        return $key;
      }
    }

    return -1;
  }

  public static function getColumn(int $column): array
  {
    $table = self::getTable($column);

    return self::sheets[self::getSheetFromTable($table)]['tables'][$table]['columns'][$column];
  }

  public static function getColumns(int $table): array
  {
    $columns = [];

    foreach (self::sheets[self::getSheetFromTable($table)]['tables'][$table]['columns'] as $key => $value) {
      if ($value['isVisible'] ?? true)
        $columns[] = ['value' => $key, 'column' => $value['column'], 'label' => $value['label'], 'type' => $value['type']];
    }

    return $columns;
  }

  public static function getDataTableHeaders(int $sheet): array
  {
    $headers = [];

    $rows = count(self::sheets[$sheet]['tables']) == 1 ? 1 : 2;

    foreach (self::sheets[$sheet]['tables'] as $key => $value) {
      $isParent = $value['parent'];

      if ($rows == 2)
        $headers[0][] = ($isParent) ? [
          'label' => $value['columns'][$value['parentId'] ?? array_key_first($value['columns'])]['label'],
          'rowspan' => 2,
          'colspan' => 1,
        ] : [
          'label' => $value['label'],
          'rowspan' => 1,
          'colspan' => count($value['columns']),
        ];

      foreach ($value['columns'] as $column) {
        if ($rows == 2 && $isParent)
          continue;

        $headers[$rows - 1][] = [
          'label' => $column['label'],
          'rowspan' => 1,
          'colspan' => 1,
        ];
      }
    }

    return $headers;
  }

  public static function getMappingFields(): array
  {
    $fields = [];

    foreach (self::sheets as $key => $value) {
      $tables = [];

      foreach ($value['tables'] as $table) {
        $columns = [];

        foreach ($table['columns'] as $key => $column) {
          $columns[] = ['value' => $key, 'label' => $column['label']];
        }

        $tables[] = ['label' => $table['label'], 'fields' => $columns];
      }

      $fields[] = ['label' => $value['sheet'], 'categories' => $tables, 'value' => $key];
    }

    return $fields;
  }

  public static function getColumnName(int $value): string
  {
    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $table) {
        if (array_key_exists($value, $table['columns'])) {
          if (isset($table['columns'][$value]["isVisible"]) && $table['columns'][$value]["isVisible"] == false)
            break;

          return $table['columns'][$value]['column'];
        }
      }
    }

    return "";
  }

  public static function getColumnLabel(int $value): string
  {
    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $table) {
        if (array_key_exists($value, $table['columns'])) {
          return $table['columns'][$value]['label'];
        }
      }
    }

    return "";
  }

  public static function getTable(int $value): int
  {
    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $keyTable => $table) {
        if (array_key_exists($value, $table['columns'])) {
          return $keyTable;
        }
      }
    }

    return -1;
  }

  public static function getTableName(int $value): string
  {
    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $table) {
        if (array_key_exists($value, $table['columns'])) {
          return $table['table'];
        }
      }
    }

    return "";
  }

  public static function getValidValues(): array
  {
    $valids = [];

    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $table) {
        foreach ($table['columns'] as $keyColumn => $column) {
          $valids[] = $keyColumn;
        }
      }
    }

    return $valids;
  }

  public static function isValidColumn(int $value): bool
  {
    foreach (self::sheets as $key => $val) {
      foreach ($val['tables'] as $table) {
        if (array_key_exists($value, $table['columns'])) {
          return true;
        }
      }
    }

    return false;
  }

  public static function isTableParent(int $table): bool
  {
    return self::sheets[self::getSheetFromTable($table)]['tables'][$table]['parent'];
  }

  public static function isPercentage($id): bool
  {
    return $id == self::BOG_TOTAL_PERCENTAGE || $id == self::BOG_PGN_PERCENTAGE || $id == self::BOG_PLN_PERCENTAGE;
  }

  public static function parseDate($dateString)
  {
    // Define the possible date formats
    $formats = [
      'd-M-y',       // e.g., 14-Jul-18
      'd F Y',       // e.g., 24 Juli 2018 (in English and Indonesian)
      'd-m-Y',       // e.g., 14-07-2018
      'd-m-y',       // e.g., 14-07-18
      'd/m/Y',       // e.g., 14/07/2018
      'd/m/y',       // e.g., 14/07/18
      'd-M-Y',       // e.g., 14-Jul-2018
    ];

    // Loop through the formats to try and parse the date
    foreach ($formats as $format) {
      try {
        return Carbon::createFromLocaleFormat($format, 'id', $dateString);
      } catch (InvalidFormatException $e) {
        continue;
      }
    }

    // Handle date ranges with different months like "27 Feb-2 Mar 2021"
    if (preg_match('/(\d{1,2}) ([A-Za-z]+)-(\d{1,2}) ([A-Za-z]+) (\d{4})/', $dateString, $matches)) {
      $startDay = $matches[1];
      $startMonth = $matches[2];
      $endDay = $matches[3];
      $endMonth = $matches[4];
      $year = $matches[5];

      $startDate = Carbon::createFromLocaleFormat('d F Y', "id", "$startDay $startMonth $year");
      $endDate = Carbon::createFromLocaleFormat('d F Y', "id", "$endDay $endMonth $year");

      return ['start' => $startDate, 'end' => $endDate];
    }

    // Handle tricky date ranges like "29-1 Juli 2024"
    if (preg_match('/(\d{1,2})-(\d{1,2}) ([A-Za-z]+) (\d{4})/', $dateString, $matches)) {
      $startDay = $matches[1];
      $endDay = $matches[2];
      $month = $matches[3];
      $year = $matches[4];

      // Determine if the start date should be in the previous month
      if ($startDay > $endDay) {
        $startDate = Carbon::createFromLocaleFormat('d F Y', "id", "$startDay $month $year")->subMonthNoOverflow();
        $endDate = Carbon::createFromLocaleFormat('d F Y', "id", "$endDay $month $year");
      } else {
        $startDate = Carbon::createFromLocaleFormat('d F Y', "id", "$startDay $month $year");
        $endDate = Carbon::createFromLocaleFormat('d F Y', "id", "$endDay $month $year");
      }

      return ['start' => $startDate, 'end' => $endDate];
    }

    if (is_int($dateString)) {
      $startDate = new DateTime('1900-01-01');
      $interval = new DateInterval('P' . ($dateString - 2) . 'D');
      $date = $startDate->add($interval);
      return ['start' => $date, 'end' => $date];
    }

    throw new InvalidFormatException("The date format is not recognized.");
  }


  public static function cast($id, $value)
  {
    $column = self::getColumn($id);

    switch ($column['cast']) {
      case 'float':
        return (float) $value;
      case 'datesince1900':
        $startDate = new DateTime('1900-01-01');
        $interval = new DateInterval('P' . ($value - 2) . 'D');
        $date = $startDate->add($interval);
        return $date;
      case 'startDate':
        $date = self::parseDate($value);

        if (is_array($date)) {
          return $date['start'];
        }

        return self::parseDate($value);
      case 'endDate':
        $date = self::parseDate($value);

        if (is_array($date)) {
          return $date['end'];
        }

        return self::parseDate($value);
      default:
        return $value;
    }
  }
}
