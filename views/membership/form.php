<h2><?= e($title) ?></h2>
<form method="post" action="/membership/create" class="card-form">
    <?= csrf_field() ?>
    <label for="client_id">Клиент</label>
    <select name="client_id" id="client_id">
        <?php foreach ($clients as $c): ?>
            <option value="<?= e($c['id']) ?>" <?= (string)$values['client_id'] === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['full_name']) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="title">Тип абонемента</label>
    <select name="title" id="title">
        <?php foreach (Membership::TYPES as $type): ?>
            <option <?= $values['title'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="price">Цена, руб.</label>
    <input type="number" name="price" id="price" min="0" step="0.01" required value="<?= e($values['price']) ?>">
    <label for="start_date">Дата начала</label>
    <input type="date" name="start_date" id="start_date" required value="<?= e($values['start_date']) ?>">
    <label for="end_date">Дата окончания</label>
    <input type="date" name="end_date" id="end_date" required value="<?= e($values['end_date']) ?>">
    <?php foreach ($errors as $error): ?><p class="field-error"><?= e($error) ?></p><?php endforeach; ?>

    <div class="form-actions">
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="/client/list" class="btn btn-gray">Отмена</a>
    </div>
</form>
