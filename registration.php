<?php
require_once('db.php');

$message = '';

if (isset($_COOKIE['User'])) {
    header('Location: profile.php');
    exit();
}

if (isset($_POST['submit'])) {
    $login = $_POST['login'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $repeat = $_POST['passwordRepeat'];

    if (!$login || !$email || !$pass || !$repeat) {
        $message = 'Заполните все поля';
    } elseif ($pass != $repeat) {
        $message = 'Пароли не совпадают';
    } else {
        $sql = "INSERT INTO users (username, email, pass) VALUES ('$login', '$email', '$pass')";

        if (!mysqli_query($link, $sql)) {
            $message = 'Не удалось добавить пользователя';
        } else {
            header('Location: login.php?registered=1');
            exit();
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">Мой сайт</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Главная</a>
            <a class="nav-link" href="login.php">Вход</a>
            <a class="nav-link active" href="registration.php">Регистрация</a>
        </div>
    </div>
</nav>

<main class="container">
    <h1 class="page-title">Страница регистрации</h1>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="main-card">
                <?php if ($message) { ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php } ?>

                <form method="POST" action="registration.php" class="simple-form">
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" class="form-control" id="login" name="login" value="">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" class="form-control" id="password" name="password" value="">
                    </div>
                    <div class="mb-3">
                        <label for="passwordRepeat" class="form-label">Повторите пароль</label>
                        <input type="password" class="form-control" id="passwordRepeat" name="passwordRepeat" value="">
                    </div>
                    <button type="submit" name="submit" class="btn btn-success w-100">Зарегистрироваться</button>
                </form>
            </div>
        </div>
    </div>
</main>

<footer class="container text-center">
    Шурло Никита, <span class="year"></span>
</footer>

<script src="js/main.js"></script>
</body>
</html>
