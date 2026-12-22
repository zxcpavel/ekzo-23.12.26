-- Вариант 3. Фитнес-клуб
-- Сложный запрос (JOIN + GROUP BY + HAVING): сводка по активным клиентам -
-- сколько абонементов куплено, на какую сумму и сколько дней осталось.

SELECT
    c.id,
    c.full_name                  AS client,
    COUNT(m.id)                  AS memberships_total,
    SUM(m.price)                 AS paid_total,
    DATEDIFF(MAX(CASE WHEN CURDATE() BETWEEN m.start_date AND m.end_date
                      THEN m.end_date END), CURDATE()) AS days_left
FROM clients c
JOIN memberships m ON m.client_id = c.id
GROUP BY c.id, c.full_name
HAVING SUM(CURDATE() BETWEEN m.start_date AND m.end_date) > 0
ORDER BY days_left, c.full_name;
