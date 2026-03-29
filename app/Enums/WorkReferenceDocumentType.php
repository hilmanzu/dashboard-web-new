<?php

namespace App\Enums;

class WorkReferenceDocumentType
{
  const PEDOMAN = 1;
  const PROSES_BISNIS = 2;
  const PROSEDUR_OPERASI = 3;
  const INSTRUKSI_KERJA = 4;
  const AUDIT_INTERNAL = 5;
  const AUDIT_EKSTERNAL = 6;
  const PTKP = 7;
  const STANDARD_SPEC = 8;
  const PERATURAN = 9;
  const MANUAL_BOOK = 10;

  const name_map = [
    self::PEDOMAN => 'Pedoman',
    self::PROSES_BISNIS => 'Proses Bisnis',
    self::PROSEDUR_OPERASI => 'Prosedur Operasi',
    self::INSTRUKSI_KERJA => 'Instruksi Kerja',
    self::AUDIT_INTERNAL => 'Audit Internal',
    self::AUDIT_EKSTERNAL => 'Audit Eksternal',
    self::PTKP => 'PTKP',
    self::STANDARD_SPEC => 'Standard / Spec',
    self::PERATURAN => 'Peraturan',
    self::MANUAL_BOOK => 'Manual Book',
  ];

  private int $value;

  public function __construct(int $value)
  {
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

  public static function from(int $value): self
  {
    if (!array_key_exists($value, self::name_map)) {
      throw new \InvalidArgumentException("Invalid value for WorkReferenceDocumentType: $value");
    }

    return new self($value);
  }

  public static function fromName(string $value): self
  {
    $key = array_search($value, self::name_map);
    if ($key === false) {
      throw new \InvalidArgumentException("Invalid value for WorkReferenceDocumentType: $value");
    }

    return new self($key);
  }
}
