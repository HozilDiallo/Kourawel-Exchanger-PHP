<?php

namespace Models;

class ExchangeRate
{
    public static function all(): array
    {
        return \Database::fetchAll('SELECT * FROM exchange_rates ORDER BY currency_code');
    }

    public static function findByCurrency(string $code): ?array
    {
        return \Database::fetch('SELECT * FROM exchange_rates WHERE currency_code = ?', [strtoupper($code)]);
    }

    public static function upsert(string $currencyCode, float $rateToUsd, ?string $source = null): void
    {
        $existing = self::findByCurrency($currencyCode);
        if ($existing) {
            \Database::update('exchange_rates', [
                'rate_to_usd' => $rateToUsd,
                'source'      => $source,
            ], 'currency_code = ?', [$currencyCode]);
        } else {
            \Database::insert('exchange_rates', [
                'currency_code' => strtoupper($currencyCode),
                'rate_to_usd'   => $rateToUsd,
                'source'        => $source,
            ]);
        }
    }

    public static function delete(string $currencyCode): int
    {
        return \Database::delete('exchange_rates', 'currency_code = ?', [strtoupper($currencyCode)]);
    }
}
