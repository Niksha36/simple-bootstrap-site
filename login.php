<?php
require_once('db.php');

$message = '';

if (isset($_COOKIE['User'])) {
    header('Location: profile.php');
    exit();
}

if (isset($_POST['submit'])) {
    $login = $_POST['login'];
    $pass = $_POST['password'];

    if (!$login || !$pass) {
        $message = 'Введите логин и пароль';
    } else {
        $sql = "SELECT * FROM users WHERE username='$login' AND pass='$pass'";
        $result = mysqli_query($link, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_array($result);
            setcookie('User', $user['username'], time() + 7200, '/');
            setcookie('Role', $user['role'], time() + 7200, '/');
            header('Location: profile.php');
            exit();
        } else {
            $message = 'Неправильный логин или пароль';
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Авторизация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">Мой сайт</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Главная</a>
            <a class="nav-link active" href="login.php">Вход</a>
            <a class="nav-link" href="registration.php">Регистрация</a>
        </div>
    </div>
</nav>

<main class="container">
    <h1 class="page-title">Страница авторизации</h1>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="main-card">
                <?php if (isset($_GET['registered'])) { ?>
                    <div class="alert alert-success">Пользователь создан, теперь можно войти.</div>
                <?php } ?>
                <?php if ($message) { ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php } ?>

                <form method="POST" action="login.php" class="simple-form">
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" class="form-control" id="login" name="login" placeholder="Введите логин">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary w-100">Войти</button>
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
