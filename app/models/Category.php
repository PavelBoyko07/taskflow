<?php
declare(strict_types=1);

final class Category
{
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT c.*, COUNT(t.id) AS task_count
             FROM categories c
             LEFT JOIN tasks t
                 ON t.category_id = c.id
                 AND t.user_id = c.user_id
             WHERE c.user_id = :uid
             GROUP BY c.id
             ORDER BY c.name ASC'
        );

        $stmt->execute(['uid' => $userId]);

        return $stmt->fetchAll();
    }

    public static function findForUser(
        int $id,
        int $userId
    ): ?array {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM categories
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'id' => $id,
            'uid' => $userId
        ]);

        return $stmt->fetch() ?: null;
    }

    public static function exists(
        int $userId,
        string $name,
        int $excludeId = 0
    ): bool {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM categories
             WHERE user_id = :uid
             AND name = :name
             AND id <> :id'
        );

        $stmt->execute([
            'uid' => $userId,
            'name' => $name,
            'id' => $excludeId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function create(
        int $userId,
        string $name,
        string $color
    ): int {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (user_id, name, color)
             VALUES (:uid, :name, :color)'
        );

        $stmt->execute([
            'uid' => $userId,
            'name' => $name,
            'color' => $color
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(
        int $id,
        int $userId,
        string $name,
        string $color
    ): void {
        $stmt = Database::connection()->prepare(
            'UPDATE categories
             SET name = :name, color = :color
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'name' => $name,
            'color' => $color,
            'id' => $id,
            'uid' => $userId
        ]);
    }

    public static function delete(
        int $id,
        int $userId
    ): void {
        $stmt = Database::connection()->prepare(
            'DELETE FROM categories
             WHERE id = :id AND user_id = :uid'
        );

        $stmt->execute([
            'id' => $id,
            'uid' => $userId
        ]);
    }

    public static function createDefaults(int $userId): void
    {
        $defaults = [
            'Учёба' => '#7664d8',
            'Работа' => '#6495ed',
            'Личное' => '#2da77b',
            'Покупки' => '#e6a14b',
            'Здоровье' => '#df626f',
            'Другое' => '#9292a5'
        ];

        $stmt = Database::connection()->prepare(
            'INSERT INTO categories (user_id, name, color)
             VALUES (:uid, :name, :color)
             ON DUPLICATE KEY UPDATE id = id'
        );

        foreach ($defaults as $name => $color) {
            $stmt->execute([
                'uid' => $userId,
                'name' => $name,
                'color' => $color
            ]);
        }
    }
}