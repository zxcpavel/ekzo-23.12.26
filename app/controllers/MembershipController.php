<?php
class MembershipController extends Controller
{
    /** GET /membership/create[?client_id=1] */
    public function create(): void
    {
        $this->form([
            'client_id' => $_GET['client_id'] ?? '', 'title' => 'Месяц', 'price' => '2500',
            'start_date' => date('Y-m-d'), 'end_date' => date('Y-m-d', strtotime('+1 month')),
        ], []);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $data = [
            'client_id'  => (int)$this->post('client_id'),
            'title'      => $this->post('title'),
            'price'      => $this->post('price'),
            'start_date' => $this->post('start_date'),
            'end_date'   => $this->post('end_date'),
        ];
        $errors = [];
        if (!(new Client())->getById($data['client_id'])) {
            $errors['client_id'] = 'Выберите клиента.';
        }
        if (!in_array($data['title'], Membership::TYPES, true)) {
            $errors['title'] = 'Выберите тип из списка.';
        }
        if (!is_numeric($data['price']) || $data['price'] < 0 || $data['price'] > 1000000) {
            $errors['price'] = 'Цена - число от 0 до 1 000 000.';
        }
        foreach (['start_date', 'end_date'] as $field) {
            $date = DateTime::createFromFormat('!Y-m-d', $data[$field]);
            if (!$date || $date->format('Y-m-d') !== $data[$field]) {
                $errors[$field] = 'Укажите корректную дату.';
            }
        }
        if (!isset($errors['start_date']) && !isset($errors['end_date']) && $data['end_date'] < $data['start_date']) {
            $errors['end_date'] = 'Дата окончания не может быть раньше даты начала.';
        }
        if ($errors) {
            $this->form($data, $errors);
            return;
        }
        (new Membership())->create($data);
        flash_set('success', 'Абонемент оформлен.');
        $this->redirect('/client/show/' . $data['client_id']);
    }

    private function form(array $values, array $errors): void
    {
        $this->render('membership/form', [
            'title' => 'Новый абонемент', 'values' => $values, 'errors' => $errors,
            'clients' => (new Client())->getAll(),
        ]);
    }
}
