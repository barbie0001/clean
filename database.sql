-- =====================================================
-- БАЗА ДАННЫХ "МОЙ НЕ САМ"
-- =====================================================

CREATE DATABASE cleaning3;
USE cleaning3;

-- =====================================================
-- ТАБЛИЦА ПОЛЬЗОВАТЕЛЕЙ (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
-- =====================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fio VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

-- =====================================================
-- ТАБЛИЦА ЗАЯВОК (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
-- =====================================================
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    other TEXT,
    date DATE NOT NULL,
    time TIME NOT NULL,
    pay ENUM('cash','card') NOT NULL,
    status ENUM('new','work','done','cancel') DEFAULT 'new',
    reason TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =====================================================
-- АДМИНИСТРАТОР (логин: adminka, пароль: password)
-- =====================================================
INSERT INTO users (fio,phone,email,login,pass,role) VALUES 
('Admin','+7(999)-999-99-99','admin@mail.com','adminka',MD5('password'),'admin');