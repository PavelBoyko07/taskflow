<?php
declare(strict_types=1);

final class Task
{
    public static function allForUser(int $userId, array $filters = []): array
    {
        $sql = 'SELECT t.*, p.name AS priority_name FROM tasks t JOIN priorities p ON p.code=t.priority WHERE t.user_id=:uid';
        $params = ['uid'=>$userId];
        if (!empty($filters['status'])) { $sql .= ' AND t.status=:status'; $params['status']=$filters['status']; }
        if (!empty($filters['priority'])) { $sql .= ' AND t.priority=:priority'; $params['priority']=$filters['priority']; }
        if (!empty($filters['q'])) { $sql .= ' AND (t.title LIKE :q OR t.description LIKE :q)'; $params['q']='%'.$filters['q'].'%'; }
        $sql .= " ORDER BY FIELD(t.status,'todo','in_progress','done'), FIELD(t.priority,'urgent','high','medium','low'), t.deadline IS NULL, t.deadline ASC, t.created_at DESC";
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

    public static function create(int $userId, array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO tasks (user_id,title,description,priority,deadline,status) VALUES (:uid,:title,:description,:priority,:deadline,:status)'
        );
        $stmt->execute([
            'uid'=>$userId, 'title'=>$data['title'], 'description'=>$data['description'],
            'priority'=>$data['priority'], 'deadline'=>$data['deadline'] ?: null, 'status'=>$data['status']
        ]);
        return (int)Database::connection()->lastInsertId();
    }

    public static function update(int $id, int $userId, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE tasks SET title=:title, description=:description, priority=:priority, deadline=:deadline, status=:status, updated_at=NOW() WHERE id=:id AND user_id=:uid'
        );
        $stmt->execute([
            'title'=>$data['title'], 'description'=>$data['description'], 'priority'=>$data['priority'],
            'deadline'=>$data['deadline'] ?: null, 'status'=>$data['status'], 'id'=>$id, 'uid'=>$userId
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

}
