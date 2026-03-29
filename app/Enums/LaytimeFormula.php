<?php

namespace App\Enums;

use App\Models\LaytimeDemurrage;

class LaytimeFormula
{
  const NO_FORMULA = 0;
  const MAX = 1;
  const MIN = 2;

  const name_map = [
    self::NO_FORMULA => 'Tidak Ada',
    self::MAX => 'Terlama',
    self::MIN => 'Tercepat',
  ];

  private int $value;

  public function __construct($value)
  {
    if ($value === null) {
      $value = self::NO_FORMULA;
    }

    if (!is_int($value)) {
      $value = (int) $value;
    }

    $this->value = $value;
  }

  public function getName(): string
  {
    return self::name_map[$this->value];
  }

  public function getKey(): int
  {
    return $this->value;
  }

  public static function getOptions(): array
  {
    $options = [];

    foreach (self::name_map as $key => $value) {
      $options[] = ['value' => $key, 'label' => $value];
    }

    return $options;
  }

  public static function from($value): self
  {
    if ($value === null) {
      $value = self::NO_FORMULA;
    }

    if (!is_int($value)) {
      $value = (int) $value;
    }

    if (!array_key_exists($value, self::name_map)) {
      throw new \InvalidArgumentException("Invalid value for Demurrage Formula: $value");
    }

    return new self($value);
  }

  public static function fromName($value): self
  {
    if ($value === null) {
      $value = self::name_map[self::NO_FORMULA];
    }

    $key = array_search($value, self::name_map);
    if ($key === false) {
      throw new \InvalidArgumentException("Invalid value for Demurrage Formula: $value");
    }

    return new self($key);
  }

  public function calculate($a, $b)
  {
    switch ($this->value) {
      case self::MAX:
        return max($a, $b);
      case self::MIN:
        return min($a, $b);
      default:
        throw new \InvalidArgumentException("Invalid value for Demurrage Formula: $this->value");
    }
  }
}
