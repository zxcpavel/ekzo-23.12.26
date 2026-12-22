<?php
/**
 * Предметная область: фитнес-клуб.
 */

/**
 * Сколько дней осталось до окончания абонемента.
 * 0 - заканчивается сегодня (ещё действует), отрицательное - истёк, null - даты нет.
 */
function days_left(?string $endDate, ?string $today = null): ?int
{
    if ($endDate === null) {
        return null;
    }
    $from = new DateTimeImmutable($today ?? date('Y-m-d'));
    return (int)$from->diff(new DateTimeImmutable($endDate))->format('%r%a');
}

/** Дополняет строку клиента расчётными полями (используется как callback) */
function with_days_left(array $client): array
{
    $client['days_left'] = days_left($client['active_end']);
    $client['is_active'] = $client['days_left'] !== null;
    return $client;
}
