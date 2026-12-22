<?php
class ClientController extends Controller
{
    private Client $clients;

    public function __construct()
    {
        $this->clients = new Client();
    }

    /** GET /client/list[?active=1] - список клиентов с фильтром активных */
    public function list(): void
    {
        $onlyActive = ($_GET['active'] ?? '') === '1';
        $clients = process_rows($this->clients->getAll(), 'with_days_left');
        if ($onlyActive) {
            $clients = filter_rows($clients, fn(array $c): bool => $c['is_active']);
        }
        $this->render('client/list', [
            'title' => 'Клиенты', 'clients' => $clients,
            'onlyActive' => $onlyActive, 'recent' => recent_viewed(),
        ]);
    }

    /** GET /client/show/{id} */
    public function show(string $id): void
    {
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        remember_viewed((int)$client['id'], $client['full_name']);
        $this->render('client/show', [
            'title' => $client['full_name'],
            'client' => with_days_left($client),
            'memberships' => (new Membership())->getByClient((int)$client['id']),
        ]);
    }

    public function create(): void
    {
        $this->form('Новый клиент', '/client/create', ['full_name' => '', 'phone' => '']);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        [$data, $errors] = $this->validate();
        if ($errors) {
            $this->form('Новый клиент', '/client/create', $data, $errors);
            return;
        }
        $id = $this->clients->create($data);
        flash_set('success', 'Клиент добавлен.');
        $this->redirect('/client/show/' . $id);
    }

    public function edit(string $id): void
    {
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        $this->form('Редактирование клиента', '/client/edit/' . $client['id'], $client);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $client = $this->clients->getById((int)$id);
        if (!$client) {
            $this->notFound();
            return;
        }
        [$data, $errors] = $this->validate();
        if ($errors) {
            $this->form('Редактирование клиента', '/client/edit/' . $client['id'], $data, $errors);
            return;
        }
        $this->clients->update((int)$client['id'], $data);
        flash_set('success', 'Данные клиента обновлены.');
        $this->redirect('/client/show/' . $client['id']);
    }

    private function form(string $title, string $action, array $values, array $errors = []): void
    {
        $this->render('client/form', compact('title', 'action', 'values', 'errors'));
    }

    /** @return array{0: array, 1: array} */
    private function validate(): array
    {
        $data = ['full_name' => $this->post('full_name'), 'phone' => $this->post('phone')];
        $errors = [];
        if ($data['full_name'] === '' || text_length($data['full_name']) > 150) {
            $errors['full_name'] = 'ФИО обязательно (до 150 символов).';
        }
        if (!preg_match('/^[0-9+()\-\s]{5,20}$/', $data['phone'])) {
            $errors['phone'] = 'Введите телефон (цифры, +, пробелы, скобки, дефис).';
        }
        return [$data, $errors];
    }
}
