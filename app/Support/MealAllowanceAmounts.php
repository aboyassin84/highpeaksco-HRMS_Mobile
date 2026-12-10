<?php

declare(strict_types=1);

namespace App\Support;

/**
 * بدل الإعاشة يُحسب دائماً بالدينار.
 * لموظف الدولار يكون المبلغ خارج صافي الدولار.
 */
final class MealAllowanceAmounts
{
    /**
     * @return array{lyd: float, usd: float, separate: bool}
     */
    public static function fromRow(object|array $row): array
    {
        $get = static function (string $key, mixed $default = null) use ($row): mixed {
            if (is_array($row)) {
                return $row[$key] ?? $default;
            }

            return $row->{$key} ?? $default;
        };

        $currency = (string) ($get('currency', 'LYD') ?: 'LYD');
        $meal = (float) ($get('meal_allowance', 0) ?? 0);
        $mealLyd = (float) ($get('meal_allowance_in_lyd', 0) ?? 0);
        $mealCurrency = $get('meal_currency');
        $flag = $get('meal_separate_from_net');

        $alreadyLyd = $mealCurrency === 'LYD'
            || $currency !== 'USD'
            || $mealLyd > 0
            || $flag === true
            || $flag === 1
            || $flag === '1';

        if ($alreadyLyd) {
            $lyd = $mealLyd > 0 ? $mealLyd : $meal;

            return [
                'lyd' => round($lyd, 2),
                'usd' => 0.0,
                'separate' => $currency === 'USD' && $lyd > 0,
            ];
        }

        return [
            'lyd' => 0.0,
            'usd' => round($meal, 2),
            'separate' => false,
        ];
    }
}
