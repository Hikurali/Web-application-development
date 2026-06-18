CREATE DATABASE IF NOT EXISTS friends
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE friends;

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS friends (
    id INT AUTO_INCREMENT PRIMARY KEY,
    family VARCHAR(100) NOT NULL,
    name VARCHAR(100) NOT NULL,
    patronymic VARCHAR(100) DEFAULT '',
    gender VARCHAR(20) DEFAULT '',
    birthday DATE NULL,
    phone VARCHAR(40) DEFAULT '',
    address VARCHAR(255) DEFAULT '',
    email VARCHAR(120) DEFAULT '',
    note TEXT
);

DELETE FROM friends
WHERE email IN (
    'ivanov@mail.ru',
    'petrova@mail.ru',
    'smirnov@mail.ru',
    'kuznetsova@mail.ru',
    'popov@mail.ru',
    'vasileva@mail.ru',
    'sokolov@mail.ru',
    'mihailova@mail.ru',
    'novikov@mail.ru',
    'fedorova@mail.ru',
    'morozov@mail.ru',
    'volkova@mail.ru',
    'alekseev@mail.ru',
    'lebedeva@mail.ru',
    'semenov@mail.ru',
    'egorova@mail.ru',
    'pavlov@mail.ru',
    'kozlova@mail.ru',
    'stepanov@mail.ru',
    'nikolaeva@mail.ru',
    'orlov@mail.ru',
    'andreeva@mail.ru',
    'makarov@mail.ru',
    'zaitseva@mail.ru'
);

INSERT INTO friends (family, name, patronymic, gender, birthday, phone, address, email, note)
SELECT seed.family, seed.name, seed.patronymic, seed.gender, seed.birthday, seed.phone, seed.address, seed.email, seed.note
FROM (
    SELECT 'Иванов' AS family, 'Иван' AS name, 'Иванович' AS patronymic, 'Мужской' AS gender, '2001-04-12' AS birthday, '+7 900 111-22-33' AS phone, 'Москва' AS address, 'ivanov@mail.ru' AS email, 'Одногруппник' AS note
    UNION ALL SELECT 'Петрова', 'Анна', 'Сергеевна', 'Женский', '2002-09-03', '+7 900 444-55-66', 'Тверь', 'petrova@mail.ru', 'Староста группы'
    UNION ALL SELECT 'Смирнов', 'Алексей', 'Олегович', 'Мужской', '2000-12-18', '+7 901 222-13-45', 'Москва', 'smirnov@mail.ru', 'Друг из школы'
    UNION ALL SELECT 'Кузнецова', 'Мария', 'Павловна', 'Женский', '2003-01-27', '+7 902 333-24-56', 'Санкт-Петербург', 'kuznetsova@mail.ru', 'Соседка'
    UNION ALL SELECT 'Попов', 'Дмитрий', 'Андреевич', 'Мужской', '1999-07-08', '+7 903 444-35-67', 'Казань', 'popov@mail.ru', 'Коллега'
    UNION ALL SELECT 'Васильева', 'Екатерина', 'Игоревна', 'Женский', '2001-11-21', '+7 904 555-46-78', 'Нижний Новгород', 'vasileva@mail.ru', 'Подруга'
    UNION ALL SELECT 'Соколов', 'Максим', 'Денисович', 'Мужской', '2002-05-14', '+7 905 666-57-89', 'Самара', 'sokolov@mail.ru', 'Футбольная команда'
    UNION ALL SELECT 'Михайлова', 'Ольга', 'Викторовна', 'Женский', '2000-02-05', '+7 906 777-68-90', 'Екатеринбург', 'mihailova@mail.ru', 'Кружок английского'
    UNION ALL SELECT 'Новиков', 'Никита', 'Романович', 'Мужской', '2003-10-30', '+7 907 888-79-01', 'Пермь', 'novikov@mail.ru', 'Проектная группа'
    UNION ALL SELECT 'Федорова', 'Дарья', 'Алексеевна', 'Женский', '1998-06-17', '+7 908 999-80-12', 'Воронеж', 'fedorova@mail.ru', 'Знакомая'
    UNION ALL SELECT 'Морозов', 'Артем', 'Сергеевич', 'Мужской', '2001-08-25', '+7 909 100-91-23', 'Краснодар', 'morozov@mail.ru', 'Баскетбольная секция'
    UNION ALL SELECT 'Волкова', 'Полина', 'Дмитриевна', 'Женский', '2002-03-09', '+7 910 211-02-34', 'Ярославль', 'volkova@mail.ru', 'Одногруппница'
    UNION ALL SELECT 'Алексеев', 'Кирилл', 'Максимович', 'Мужской', '1999-09-19', '+7 911 322-13-45', 'Тула', 'alekseev@mail.ru', 'Стажировка'
    UNION ALL SELECT 'Лебедева', 'Софья', 'Николаевна', 'Женский', '2001-12-01', '+7 912 433-24-56', 'Рязань', 'lebedeva@mail.ru', 'Волонтерский центр'
    UNION ALL SELECT 'Семенов', 'Павел', 'Ильич', 'Мужской', '2000-04-04', '+7 913 544-35-67', 'Уфа', 'semenov@mail.ru', 'Сосед по общежитию'
    UNION ALL SELECT 'Егорова', 'Алина', 'Олеговна', 'Женский', '2003-07-16', '+7 914 655-46-78', 'Омск', 'egorova@mail.ru', 'Музыкальная школа'
    UNION ALL SELECT 'Павлов', 'Роман', 'Петрович', 'Мужской', '2002-11-11', '+7 915 766-57-89', 'Саратов', 'pavlov@mail.ru', 'Знакомый'
    UNION ALL SELECT 'Козлова', 'Виктория', 'Андреевна', 'Женский', '1998-01-23', '+7 916 877-68-90', 'Калуга', 'kozlova@mail.ru', 'Рабочий контакт'
    UNION ALL SELECT 'Степанов', 'Илья', 'Владимирович', 'Мужской', '2001-05-29', '+7 917 988-79-01', 'Киров', 'stepanov@mail.ru', 'Туристический клуб'
    UNION ALL SELECT 'Николаева', 'Вероника', 'Михайловна', 'Женский', '2000-10-06', '+7 918 099-80-12', 'Сочи', 'nikolaeva@mail.ru', 'Подготовительные курсы'
    UNION ALL SELECT 'Орлов', 'Матвей', 'Евгеньевич', 'Мужской', '2003-02-20', '+7 919 120-91-23', 'Владимир', 'orlov@mail.ru', 'IT-клуб'
    UNION ALL SELECT 'Андреева', 'Ксения', 'Артемовна', 'Женский', '1999-08-02', '+7 920 231-02-34', 'Иваново', 'andreeva@mail.ru', 'Школьная подруга'
    UNION ALL SELECT 'Макаров', 'Глеб', 'Константинович', 'Мужской', '2002-06-13', '+7 921 342-13-45', 'Липецк', 'makarov@mail.ru', 'Знакомый по конференции'
    UNION ALL SELECT 'Зайцева', 'Елена', 'Юрьевна', 'Женский', '2001-09-24', '+7 922 453-24-56', 'Псков', 'zaitseva@mail.ru', 'Семинар'
) AS seed;
