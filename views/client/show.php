<h2><?= e($client['full_name']) ?></h2>
<p>Телефон: <?= e($client['phone']) ?></p>
<p>Статус: <?= $client['is_active'] ? 'активен, осталось дней: ' . e($client['days_left']) : 'нет действующего абонемента' ?></p>
<h3>Абонементы</h3>
<table>
    <thead><tr><th>Тип</th><th>Цена</th><th>Начало</th><th>Окончание</th></tr></thead>
    <tbody>
    <?php foreach ($memberships as $m): ?>
        <tr><td><?= e($m['title']) ?></td><td><?= e($m['price']) ?></td><td><?= e($m['start_date']) ?></td><td><?= e($m['end_date']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="actions">
    <a href="/membership/create?client_id=<?= e($client['id']) ?>" class="btn btn-success">Оформить абонемент</a>
    <a href="/client/edit/<?= e($client['id']) ?>" class="btn">Изменить</a>
    <a href="/client/list" class="btn btn-gray">К списку</a>
</p>
