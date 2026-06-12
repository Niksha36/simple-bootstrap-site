<?php
$serverName = '127.0.0.1';
$userName = 'root';
$password = '123';
$dbName = 'web_lab_3';

$link = mysqli_connect($serverName, $userName, $password);

if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($link, $sql)) {
    die('Не удалось создать БД: ' . mysqli_error($link));
}

mysqli_close($link);

$link = mysqli_connect($serverName, $userName, $password, $dbName);

if (!$link) {
    die('Ошибка подключения к БД: ' . mysqli_connect_error());
}

mysqli_set_charset($link, 'utf8mb4');

$sql = "CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pass VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
)";
if (!mysqli_query($link, $sql)) {
    die('Не удалось создать таблицу users: ' . mysqli_error($link));
}

$sql = "CREATE TABLE IF NOT EXISTS posts(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    main_text TEXT NOT NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($link, $sql)) {
    die('Не удалось создать таблицу posts: ' . mysqli_error($link));
}

$sql = "INSERT INTO users (username, email, pass, role)
        SELECT 'admin', 'admin@ad.min', 'admin', 'admin'
        WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='admin')";
mysqli_query($link, $sql);

$sql = "INSERT INTO posts (title, main_text, image)
        SELECT 'Первый пост', 'Это первый пост, который был создан при подключении базы данных к сайту.', 'img/post-1.jpg'
        WHERE NOT EXISTS (SELECT 1 FROM posts)";
mysqli_query($link, $sql);
?>
