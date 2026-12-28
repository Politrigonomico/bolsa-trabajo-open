<?php

namespace App\Support;

final class SpreadsheetCsv
{
    /** CSV destinado a Excel: conservar valores numéricos tipados y escapar texto activo. */
    public static function row(array $values): array
    {
        return array_map(static function ($value) {
            if (! is_string($value)) {
                return $value;
            }
            // Incluye controles, espacios Unicode y prefijos de fórmula de ancho completo.
            if (preg_match('/^[\p{Z}\p{C}]*[=+\-@＝＋－＠]|^[\t\r\n]/u', $value)) {
                return "'".$value;
            }

            return $value;
        }, $values);
    }
}
