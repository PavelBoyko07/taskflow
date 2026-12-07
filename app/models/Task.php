<?php
declare(strict_types=1);

final class Task
{
    public static function allForUser(
    int $userId,
    array $filters = []
): array {
    $sql = 'SELECT t.*,
                   p.name AS priority_name,
                   c.name AS category_name,
                   c.color AS category_color
            FROM tasks t
            JOIN priorities p ON p.code = t.priority
            LEFT JOIN categories c
                ON c.id = t.category_id
                AND c.user_id = t.user_id
            WHERE t.user_id = :uid';

    $params = ['uid' => $userId];

    if (!empty($filters['status'])) {
        $sql .= ' AND t.status = :status';
        $params['status'] = $filters['status'];
    }

    if (!empty($filters['priority'])) {
        $sql .= ' AND t.priority = :priority';
        $params['priority'] = $filters['priority'];
    }

    if (($filters['category'] ?? '') === 'none') {
        $sql .= ' AND t.category_id IS NULL';
    } elseif (!empty($filters['category'])) {
        $sql .= ' AND c.id = :category';
        $params['category'] = (int) $filters['category'];
    }

    if (!empty($filters['q'])) {
        $sql .= ' AND (
            t.title LIKE :q1
            OR t.description LIKE :q2
        )';

        $params['q1'] = '%' . $filters['q'] . '%';
        $params['q2'] = '%' . $filters['q'] . '%';
    }

    $sql .= " ORDER BY
        FIELD(t.status, 'todo', 'in_progress', 'done'),
        FIELD(t.priority, 'urgent', 'high', 'medium', 'low'),
        t.deadline IS NULL,
        t.deadline ASC,
        t.created_at DESC";

    $stmt = Database::connection()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM tasks WHERE id=:id AND user_id=:uid');
        $stmt->execute(['id'=>$id,'uid'=>$userId]);
        $task = $stmt->fetch();
        return $task ?: null;
    }

    public static function create(
    int $userId,
    array $data
): int {
    $stmt = Database::connection()->prepare(
        'INSERT INTO tasks (
            user_id,
            category_id,
            title,
            description,
            priority,
            deadline,
            status
        ) VALUES (
            :uid,
            :category,
            :title,
            :description,
            :priority,
            :deadline,
            :status
        )'
    );

    $stmt->execute([
        'uid' => $userId,
        'category' => $data['category_id'] ?? null,
        'title' => $data['title'],
        'description' => $data['description'],
        'priority' => $data['priority'],
        'deadline' => $data['deadline'] ?: null,
        'status' => $data['status']
    ]);

    return (int) Database::connection()->lastInsertId();
}

    public static function update(
    int $id,
    int $userId,
    array $data
): void {
    $stmt = Database::connection()->prepare(
        'UPDATE tasks SET
            category_id = :category,
            title = :title,
            description = :description,
            priority = :priority,
            deadline = :deadline,
            status = :status,
            updated_at = NOW()
         WHERE id = :id AND user_id = :uid'
    );

    $stmt->execute([
        'category' => $data['category_id'] ?? null,
        'title' => $data['title'],
        'description' => $data['description'],
        'priority' => $data['priority'],
        'deadline' => $data['deadline'] ?: null,
        'status' => $data['status'],
        'id' => $id,
        'uid' => $userId
    ]);
}

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM tasks WHERE id=:id AND user_id=:uid');
        $stmt->execute(['id'=>$id,'uid'=>$userId]);
    }

    public static function counts(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT COUNT(*) total, SUM(status='done') done_count, SUM(status='in_progress') progress_count,
             SUM(status<>'done' AND deadline IS NOT NULL AND deadline<NOW()) overdue_count FROM tasks WHERE user_id=:uid"
        );
        $stmt->execute(['uid'=>$userId]);
        return $stmt->fetch() ?: [];
    }
public static function forCalendar(
    int $userId,
    string $start,
    string $end
): array {
    $stmt = Database::connection()->prepare(
        'SELECT id, title, priority, status, deadline
         FROM tasks
         WHERE user_id = :uid
         AND deadline >= :start
         AND deadline < :end
         ORDER BY deadline ASC'
    );

    $stmt->execute([
        'uid' => $userId,
        'start' => $start,
        'end' => $end
    ]);

    return $stmt->fetchAll();
}

    public static function attachmentsForTasks(array $taskIds, int $userId): array
    {
        $taskIds = array_values(array_unique(array_filter(array_map('intval', $taskIds))));
        if (!$taskIds) return [];

        $placeholders = implode(',', array_fill(0, count($taskIds), '?'));
        $stmt = Database::connection()->prepare(
            "SELECT a.id, a.task_id, a.original_name, a.file_size, a.uploaded_at
             FROM attachments a
             INNER JOIN tasks t ON t.id = a.task_id
             WHERE t.user_id = ? AND a.task_id IN ($placeholders)
             ORDER BY a.uploaded_at DESC"
        );
        $stmt->execute(array_merge([$userId], $taskIds));
        $result = [];
        foreach ($stmt->fetchAll() as $file) $result[(int)$file['task_id']][] = $file;
        return $result;
    }

    public static function upcomingForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT id, title, priority, deadline FROM tasks
             WHERE user_id = :uid AND status <> 'done'
             AND deadline IS NOT NULL AND deadline >= NOW()
             AND deadline <= DATE_ADD(NOW(), INTERVAL 24 HOUR)
             ORDER BY deadline ASC"
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function overdueForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT id, title, priority, deadline FROM tasks
             WHERE user_id = :uid AND status <> 'done'
             AND deadline IS NOT NULL AND deadline < NOW()
             ORDER BY deadline ASC LIMIT 20"
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

public static function updateStatus(
    int $id,
    int $userId,
    string $status
): void {
    $stmt = Database::connection()->prepare(
        'UPDATE tasks
         SET status = :status, updated_at = NOW()
         WHERE id = :id AND user_id = :uid'
    );

    $stmt->execute([
        'status' => $status,
        'id' => $id,
        'uid' => $userId
    ]);
}

}
