<?php

namespace Models;

class Transaction
{
    public static function create(array $data): int
    {
        return \Database::insert('transactions', $data);
    }

    public static function findById(int $id): ?array
    {
        return \Database::fetch('SELECT * FROM transactions WHERE id = ?', [$id]);
    }

    public static function findByUserId(int $userId): array
    {
        return \Database::fetchAll(
            'SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );
    }

    public static function findByStatus(string $status): array
    {
        return \Database::fetchAll(
            'SELECT t.*, u.name as sender_name, u.surname as sender_surname
             FROM transactions t
             JOIN users u ON t.user_id = u.id
             WHERE t.status = ?
             ORDER BY t.created_at DESC',
            [$status]
        );
    }

    public static function findByStatuses(array $statuses): array
    {
        $phs = implode(',', array_fill(0, count($statuses), '?'));
        return \Database::fetchAll(
            "SELECT t.*, u.name as sender_name, u.surname as sender_surname
             FROM transactions t
             JOIN users u ON t.user_id = u.id
             WHERE t.status IN ($phs)
             ORDER BY t.created_at DESC",
            $statuses
        );
    }

    public static function findByAgentCountry(string $countryCode, ?array $statuses = null): array
    {
        $sql = 'SELECT t.*, u.name as sender_name, u.surname as sender_surname
                FROM transactions t
                JOIN users u ON t.user_id = u.id
                WHERE (t.user_country_code = ? OR t.recipient_country_code = ?)';
        $params = [$countryCode, $countryCode];

        if ($statuses) {
            $phs = implode(',', array_fill(0, count($statuses), '?'));
            $sql .= " AND t.status IN ($phs)";
            $params = array_merge($params, $statuses);
        }

        $sql .= ' ORDER BY t.created_at DESC';
        return \Database::fetchAll($sql, $params);
    }

    public static function updateStatus(int $id, string $status, ?int $agentId = null, ?string $agentType = null): int
    {
        $data = ['status' => $status, 'updated_at' => null]; // updated_at handled by ON UPDATE
        if ($agentType === 'agent_a' && $agentId) {
            $data['agent_a_id'] = $agentId;
            if ($status === 'confirmed') {
                $data['processed_by_payment_api_at'] = date('Y-m-d H:i:s');
            }
        }
        if ($agentType === 'agent_b' && $agentId) {
            $data['agent_b_id'] = $agentId;
            if ($status === 'completed') {
                $data['confirmed_by_agent_b_at'] = date('Y-m-d H:i:s');
            }
        }
        return \Database::update('transactions', $data, 'id = ?', [$id]);
    }

    public static function countByStatus(): array
    {
        return \Database::fetchAll(
            'SELECT status, COUNT(*) as count FROM transactions GROUP BY status'
        );
    }

    public static function countByCountryAndStatus(string $countryCode): array
    {
        return \Database::fetchAll(
            'SELECT status, COUNT(*) as count FROM transactions
             WHERE user_country_code = ? OR recipient_country_code = ?
             GROUP BY status',
            [$countryCode, $countryCode]
        );
    }

    public static function all(): array
    {
        return \Database::fetchAll(
            'SELECT t.*, u.name as sender_name, u.surname as sender_surname
             FROM transactions t
             JOIN users u ON t.user_id = u.id
             ORDER BY t.created_at DESC'
        );
    }
}
