<?php
class Membership extends Model
{
    protected string $table = 'memberships';

    public const TYPES = ['Месяц', '3 месяца', 'Полгода', 'Год'];

    public function getByClient(int $clientId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM memberships WHERE client_id = ? ORDER BY end_date DESC');
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO memberships (client_id, title, price, start_date, end_date) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$d['client_id'], $d['title'], $d['price'], $d['start_date'], $d['end_date']]);
        return (int)$this->db->lastInsertId();
    }
}
