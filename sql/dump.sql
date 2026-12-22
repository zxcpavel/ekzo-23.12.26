-- Вариант 3. Фитнес-клуб (сущности: Клиенты, Абонементы)
-- Импортируйте этот файл в уже созданную базу данных через phpMyAdmin.

SET NAMES utf8mb4;

DROP TABLE IF EXISTS memberships;
DROP TABLE IF EXISTS clients;

CREATE TABLE clients (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(150) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE memberships (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    client_id  INT NOT NULL,
    title      VARCHAR(100) NOT NULL,
    price      DECIMAL(10,2) NOT NULL DEFAULT 0,
    start_date DATE NOT NULL,
    end_date   DATE NOT NULL,
    INDEX idx_memberships_end (end_date),
    CONSTRAINT fk_memberships_client FOREIGN KEY (client_id)
        REFERENCES clients(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO clients (full_name, phone) VALUES
('Орлова Марина',  '+7 900 111-11-11'),
('Власов Игорь',   '+7 900 222-22-22'),
('Зайцева Ольга',  '+7 900 333-33-33'),
('Крылов Денис',   '+7 900 444-44-44'),
('Мельник Софья',  '+7 900 555-55-55');

-- Даты считаются от текущего дня, поэтому пример не "протухнет"
INSERT INTO memberships (client_id, title, price, start_date, end_date) VALUES
(1, 'Месяц',   2500,  CURDATE() - INTERVAL 70 DAY,  CURDATE() - INTERVAL 40 DAY),
(1, 'Полгода', 12000, CURDATE() - INTERVAL 30 DAY,  CURDATE() + INTERVAL 150 DAY),
(2, 'Месяц',   2500,  CURDATE() - INTERVAL 25 DAY,  CURDATE() + INTERVAL 5 DAY),
(3, 'Год',     20000, CURDATE() - INTERVAL 400 DAY, CURDATE() - INTERVAL 35 DAY),
(4, '3 месяца', 6500, CURDATE() - INTERVAL 90 DAY,  CURDATE()),
(5, 'Месяц',   2500,  CURDATE() + INTERVAL 3 DAY,   CURDATE() + INTERVAL 33 DAY);
