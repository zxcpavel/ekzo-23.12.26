<?php
/** REST API (JSON): GET + токен в заголовке Authorization: Bearer <токен> */
class ApiController extends Controller
{
    /** GET /api/clients[?active=1] */
    public function clients(): void
    {
        if (!$this->authorizeApi()) {
            return;
        }
        $rows = process_rows((new Client())->getAll(), 'with_days_left');
        if (($_GET['active'] ?? '') === '1') {
            $rows = filter_rows($rows, fn(array $r): bool => $r['is_active']);
        }
        $data = process_rows($rows, fn(array $r): array => $this->format($r));
        $this->json(['count' => count($data), 'data' => array_values($data)]);
    }

    /** GET /api/clients/{id} */
    public function client(string $id): void
    {
        if (!$this->authorizeApi()) {
            return;
        }
        $client = (new Client())->getById((int)$id);
        if (!$client) {
            $this->json(['error' => 'Client not found'], 404);
            return;
        }
        $this->json(['data' => $this->format(with_days_left($client))]);
    }

    private function format(array $r): array
    {
        return [
            'id'         => (int)$r['id'],
            'full_name'  => $r['full_name'],
            'phone'      => $r['phone'],
            'is_active'  => $r['is_active'],
            'active_end' => $r['active_end'],
            'days_left'  => $r['days_left'],
        ];
    }
}
