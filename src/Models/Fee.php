<?php

namespace Models;

class Fee
{
    public static function all(): array
    {
        return \Database::fetchAll('SELECT * FROM fees ORDER BY sender_country_code, recipient_country_code');
    }

    public static function findByCorridor(string $sender, string $recipient): ?array
    {
        return \Database::fetch(
            'SELECT * FROM fees WHERE sender_country_code = ? AND recipient_country_code = ?',
            [$sender, $recipient]
        );
    }

    public static function upsert(string $sender, string $recipient, float $fee): void
    {
        $existing = self::findByCorridor($sender, $recipient);
        if ($existing) {
            \Database::update('fees', ['fee' => $fee],
                'sender_country_code = ? AND recipient_country_code = ?', [$sender, $recipient]);
        } else {
            \Database::insert('fees', [
                'sender_country_code'    => $sender,
                'recipient_country_code' => $recipient,
                'fee'                    => $fee,
            ]);
        }
    }

    public static function delete(int $id): int
    {
        return \Database::delete('fees', 'id = ?', [$id]);
    }
}
