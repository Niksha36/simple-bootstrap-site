<?php
require_once('db.php');
$isAuth = isset($_COOKIE['User']);
$posts = [];

if ($isAuth) {
    $sql = "SELECT * FROM posts ORDER BY id DESC";
    $res = mysqli_query($link, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_array($res)) {
            $posts[] = $row;
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Главная страница</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">Мой сайт</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="index.php">Главная</a>
            <?php if (!$isAuth) { ?>
                <a class="nav-link" href="login.php">Вход</a>
                <a class="nav-link" href="registration.php">Регистрация</a>
            <?php } else { ?>
                <a class="nav-link" href="profile.php">Профиль</a>
                <a class="nav-link" href="posts.php">Посты</a>
            <?php } ?>
        </div>
    </div>
</nav>

<main class="container">
    <h1 class="page-title">Главная страница</h1>

    <div class="main-card">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h2>Шурло Никита</h2>
                <p>Это сайт сделан, чтобы закрыть лабораторную работу по web-разработке.</p>
                <p>Сейчас к сайту подключена серверная часть на PHP и база данных MariaDB.</p>

                <?php if (!$isAuth) { ?>
                    <a href="registration.php" class="btn btn-success">Регистрация</a>
                    <a href="login.php" class="btn btn-primary">Войти</a>
                <?php } else { ?>
                    <p class="alert alert-success mb-0">Вы вошли как <?php echo $_COOKIE['User']; ?></p>
                <?php } ?>
            </div>
            <div class="col-md-5">
                <img src="img/main-photo.jpg" class="img-fluid rounded" alt="Фото">
            </div>
        </div>
    </div>

    <?php if ($isAuth) { ?>
        <h2 class="mt-4">Посты из базы данных</h2>
        <?php if (count($posts) > 0) { ?>
            <?php foreach ($posts as $post) { ?>
                <div class="main-card post-card">
                    <h3><?php echo $post['title']; ?></h3>
                    <p><?php echo substr($post['main_text'], 0, 120); ?>...</p>
                    <a href="posts.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary">Открыть</a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="main-card">Пока нет постов.</div>
        <?php } ?>
    <?php } ?>
</main>

<footer class="container text-center">
    Шурло Никита, <span class="year"></span>
</footer>

<script src="js/main.js"></script>
</body>
</html>