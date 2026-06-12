<?php
require_once('db.php');

if (!isset($_COOKIE['User'])) {
    header('Location: login.php');
    exit();
}

$message = '';
$isAdmin = isset($_COOKIE['Role']) && $_COOKIE['Role'] == 'admin';

if ($isAdmin && isset($_POST['submit'])) {
    $title = $_POST['postTitle'];
    $main_text = $_POST['postContent'];
    $imagePath = '';

    if (!$title || !$main_text) {
        $message = 'Заполните название и текст поста';
    } else {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0775, true);
        }

        if (!empty($_FILES['file']['name'])) {
            if ((@$_FILES['file']['type'] == 'image/gif' || @$_FILES['file']['type'] == 'image/jpeg' || @$_FILES['file']['type'] == 'image/jpg' || @$_FILES['file']['type'] == 'image/png') && @$_FILES['file']['size'] < 2097152) {
                $fileName = time() . '_' . basename($_FILES['file']['name']);
                $imagePath = 'uploads/' . $fileName;
                move_uploaded_file($_FILES['file']['tmp_name'], $imagePath);
            } else {
                $message = 'Файл не загружен, можно использовать только изображения до 2 МБ';
            }
        }

        if (!$message) {
            $sql = "INSERT INTO posts (title, main_text, image) VALUES ('$title', '$main_text', '$imagePath')";
            if (mysqli_query($link, $sql)) {
                $message = 'Пост сохранён';
            } else {
                $message = 'Ошибка при сохранении поста';
            }
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Профиль</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">Мой сайт</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Главная</a>
            <a class="nav-link active" href="profile.php">Профиль</a>
            <a class="nav-link" href="posts.php">Посты</a>
            <a class="nav-link" href="logout.php">Выход</a>
        </div>
    </div>
</nav>

<main class="container">
    <h1 class="page-title">Страница профиля</h1>

    <div class="main-card">
        <div class="row">
            <div class="col-md-4">
                <img src="img/avatar.jpg" class="img-fluid rounded avatar-img" alt="Фото">
                <h3><?php echo $_COOKIE['User']; ?></h3>
                <p class="text-muted">Роль: <?php echo $_COOKIE['Role']; ?></p>
            </div>
            <div class="col-md-8">
                <h4>О себе</h4>
                <p>Я Middle Android разработчик в крупной логистической компании.</p>

                <h4>Информация</h4>
                <table class="table table-bordered">
                    <tr>
                        <th>Имя</th>
                        <td>Шурло Никита</td>
                    </tr>
                    <tr>
                        <th>Город</th>
                        <td>Владивосток</td>
                    </tr>
                    <tr>
                        <th>Интересы</th>
                        <td>Kotlin, Android, Flutter, Бег, Workout, Большой теннис</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <?php if ($isAdmin) { ?>
        <div class="main-card">
            <h2>Добавление поста</h2>
            <?php if ($message) { ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
            <?php } ?>

            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="postTitle" class="form-label">Название поста</label>
                    <input type="text" class="form-control" id="postTitle" name="postTitle" value="">
                </div>
                <div class="mb-3">
                    <label for="postContent" class="form-label">Текст поста</label>
                    <textarea class="form-control" id="postContent" name="postContent" rows="5"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">Картинка</label>
                    <input type="file" class="form-control" id="file" name="file">
                </div>
                <button type="submit" name="submit" class="btn btn-success w-100">Сохранить пост</button>
            </form>
        </div>
    <?php } ?>
</main>

<footer class="container text-center">
    Шурло Никита, <span class="year"></span>
</footer>

<script src="js/main.js"></script>
</body>
</html>
