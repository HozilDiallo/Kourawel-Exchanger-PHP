<?php

namespace Models;

class User
{
    public static function findByEmail(string $email): ?array
    {
        return \Database::fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function findById(int $id): ?array
    {
        return \Database::fetch('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByIds(array $ids): array
    {
        if (empty($ids)) return [];
        $phs = implode(',', array_fill(0, count($ids), '?'));
        return \Database::fetchAll("SELECT id, name, surname, email, country, role FROM users WHERE id IN ($phs)", $ids);
    }

    public static function create(array $data): int
    {
        return \Database::insert('users', $data);
    }

    public static function update(int $id, array $data): int
    {
        return \Database::update('users', $data, 'id = ?', [$id]);
    }

    public static function allUsers(): array
    {
        return \Database::fetchAll('SELECT id, name, surname, email, country, role, is_active, created_at FROM users ORDER BY created_at DESC');
    }
}
