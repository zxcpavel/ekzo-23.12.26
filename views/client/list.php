<h2><?= $onlyActive ? 'Активные клиенты' : 'Все клиенты' ?></h2>
<p class="actions">
    <a href="/client/list" class="btn btn-gray">Все</a>
    <a href="/client/list?active=1" class="btn">Только активные</a>
    <a href="/client/create" class="btn btn-success">Добавить клиента</a>
</p>
<?php if ($recent): ?>
    <p class="recent">Недавно просмотрено:
        <?php foreach ($recent as $rid => $rtitle): ?>
            <a href="/client/show/<?= e($rid) ?>"><?= e($rtitle) ?></a>
        <?php endforeach; ?>
    </p>
<?php endif; ?>
<?php if (!$clients): ?>
    <p>Клиенты не найдены.</p>
<?php else: ?>
    <table>
        <thead><tr><th>Клиент</th><th>Телефон</th><th>Абонементов</th><th>Действует до</th><th>Осталось дней</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($clients as $c): ?>
            <tr>
                <td><a href="/client/show/<?= e($c['id']) ?>"><?= e($c['full_name']) ?></a></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= e($c['memberships_count']) ?></td>
                <td><?= e($c['active_end'] ?? '—') ?></td>
                <td>
                    <?php if ($c['is_active']): ?>
                        <span class="badge <?= $c['days_left'] <= 7 ? 'b-orange' : 'b-green' ?>"><?= e($c['days_left']) ?></span>
                    <?php else: ?>
                        <span class="badge">не активен</span>
                    <?php endif; ?>
                </td>
                <td><a href="/client/edit/<?= e($c['id']) ?>" class="btn btn-small">Изменить</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
