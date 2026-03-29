<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Row;

// $rows = Excel::toArray(new TestImports(), $filePath);

class MasterSheetImport implements WithCalculatedFormulas, WithMultipleSheets
{
  public function sheets(): array
  {
    return [
      "Mastersheet" => $this,
      "LNG PROPERTIES" => $this,
    ];
  }

  public static function excelColumnToNumber(string $column): int
  {
    if (!preg_match('/^[A-Z]+$/', $column)) {
      return -1;
    }

    $column = strtoupper($column);
    $length = strlen($column);
    $number = 0;
    for ($i = 0; $i < $length; $i++) {
      $number += (ord($column[$i]) - 64) * pow(26, $length - $i - 1);
    }
    return $number - 1;
  }

  public static function numberToExcelColumn($number): string
  {
    $number++;
    $column = '';
    while ($number > 0) {
      $mod = ($number - 1) % 26;
      $column = chr(65 + $mod) . $column;
      $number = ($number - $mod - 1) / 26;
    }
    return $column;
  }

  public static function excelRowToNumber($row): int
  {
    return $row - 1;
  }

  public static function numberToExcelRow($number): int
  {
    return $number + 1;
  }

  public static function transpose($array_one)
  {
    $array_two = [];
    foreach ($array_one as $key => $item) {
      foreach ($item as $subkey => $subitem) {
        $array_two[$subkey][$key] = $subitem;
      }
    }
    return $array_two;
  }

  public static function getRange(int $startRow, string $startColumn, int $endRow, string $endColumn, array $sheetArray)
  {
    $startRowNumber = self::excelRowToNumber($startRow);
    $endRowNumber = self::excelRowToNumber($endRow);
    $startColumnNumber = self::excelColumnToNumber($startColumn);
    $endColumnNumber = self::excelColumnToNumber($endColumn);

    $result = [];

    for ($i = $startRowNumber; $i <= $endRowNumber; $i++) {
      $row = [];
      for ($j = $startColumnNumber; $j <= $endColumnNumber; $j++) {
        $row[] = $sheetArray[$i][$j];
      }
      $result[] = $row;
    }

    return self::transpose($result);
  }

  public static function getRowRangeWithValue($value, array $sheetArray, string $column, int $rowStart = 1)
  {
    $columnNumber = self::excelColumnToNumber($column);
    $rowStartNumber = self::excelRowToNumber($rowStart);

    $culledArray = array_slice($sheetArray, $rowStartNumber, null, true);

    $transposedArray = self::transpose($culledArray);

    $rowNumbers = array_filter($transposedArray[$columnNumber], function ($val, $key) use ($value) {
      return in_array($val, $value);
    }, ARRAY_FILTER_USE_BOTH);


    return $rowNumbers;
  }

  public static function getRowRangeWithValues(array $values, array $sheetArray, string $column, int $rowStart = 1)
  {
    $columnNumber = self::excelColumnToNumber($column);
    $rowStartNumber = self::excelRowToNumber($rowStart);

    $culledArray = array_slice($sheetArray, $rowStartNumber, null, true);

    $transposedArray = self::transpose($culledArray);

    $rowNumbers = array_filter($transposedArray[$columnNumber], function ($value, $key) use ($values) {
      return in_array($value, $values);
    }, ARRAY_FILTER_USE_BOTH);

    $rowNumbers = array_keys($rowNumbers);


    return $rowNumbers;
  }

  public static function getRowRangeWhereNotEqualAndNull(array $sheetArray, string $column, $value, int $rowStart = 1)
  {
    $columnNumber = self::excelColumnToNumber($column);
    $rowStartNumber = self::excelRowToNumber($rowStart);

    $culledArray = array_slice($sheetArray, $rowStartNumber, null, true);

    $transposedArray = self::transpose($culledArray);

    $rowNumbers = array_filter($transposedArray[$columnNumber], function ($val, $key) use ($value) {
      return $val != $value && !is_null($val);
    }, ARRAY_FILTER_USE_BOTH);

    $rowNumbers = array_keys($rowNumbers);

    return $rowNumbers;
  }

  public static function getRowRangeWhereNotNull(array $sheetArray, string $column, int $rowStart = 1)
  {
    $columnNumber = self::excelColumnToNumber($column);
    $rowStartNumber = self::excelRowToNumber($rowStart);

    $culledArray = array_slice($sheetArray, $rowStartNumber, null, true);

    $transposedArray = self::transpose($culledArray);

    $rowNumbers = array_filter($transposedArray[$columnNumber], function ($value, $key) {
      return !is_null($value);
    }, ARRAY_FILTER_USE_BOTH);


    $rowNumbers = array_keys($rowNumbers);

    return $rowNumbers;
  }

  public static function getRangeValues(array $columns, array $rowNumbers, array $sheetArray)
  {
    $result = [];

    foreach ($rowNumbers as $rowNumber) {
      $row = [];
      foreach ($columns as $key => $value) {
        $row[$key] = $sheetArray[$rowNumber][self::excelColumnToNumber($value)];
      }
      $result[] = $row;
    }

    return $result;
  }
}
