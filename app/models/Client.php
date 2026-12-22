<?php
class Client extends Model
{
    protected string $table = 'clients';

    /** active_end - дата окончания действующего сегодня абонемента (или NULL) */
    private const SELECT = 'SELECT c.*,
            COUNT(m.id) AS memberships_count,
            MAX(CASE WHEN ? BETWEEN m.start_date AND m.end_date THEN m.end_date END) AS active_end
        FROM clients c
        LEFT JOIN memberships m ON m.client_id = c.id';

    public function getAll(): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' GROUP BY c.id ORDER BY c.full_name');
        $stmt->execute([date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE c.id = ? GROUP BY c.id');
        $stmt->execute([date('Y-m-d'), $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO clients (full_name, phone) VALUES (?, ?)');
        $stmt->execute([$d['full_name'], $d['phone']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare('UPDATE clients SET full_name = ?, phone = ? WHERE id = ?');
        return $stmt->execute([$d['full_name'], $d['phone'], $id]);
    }
}
