<?php

namespace App\Rules;

use App\Imports\MasterSheetImport;
use Illuminate\Contracts\Validation\Rule;

class IsValidExcelColumn implements Rule
{
  /**
   * Create a new rule instance.
   *
   * @return void
   */
  public function __construct()
  {
    //
  }

  /**
   * Determine if the validation rule passes.
   *
   * @param  string  $attribute
   * @param  mixed  $value
   * @return bool
   */
  public function passes($attribute, $value)
  {
    return MasterSheetImport::excelColumnToNumber($value) >= 0 && MasterSheetImport::excelColumnToNumber($value) <= 16383;
  }

  /**
   * Get the validation error message.
   *
   * @return string
   */
  public function message()
  {
    return 'The :attribute is not a valid Excel column.';
  }
}
