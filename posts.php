<?php
require_once('db.php');

if (!isset($_COOKIE['User'])) {
    header('Location: login.php');
    exit();
}

$post = null;
$posts = [];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM posts WHERE id=$id";
    $res = mysqli_query($link, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $post = mysqli_fetch_array($res);
    }
} else {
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
    <title>Посты</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand bg-white">
    <div class="container">
        <a class="navbar-brand" href="index.php">Мой сайт</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Главная</a>
            <a class="nav-link" href="profile.php">Профиль</a>
            <a class="nav-link active" href="posts.php">Посты</a>
            <a class="nav-link" href="logout.php">Выход</a>
        </div>
    </div>
</nav>

<main class="container">
    <h1 class="page-title">Страница постов</h1>

    <?php if ($post) { ?>
        <div class="main-card post-card">
            <h2><?php echo $post['title']; ?></h2>
            <p class="text-muted">Дата создания: <?php echo $post['created_at']; ?></p>
            <p><?php echo $post['main_text']; ?></p>
            <?php if ($post['image']) { ?>
                <img src="<?php echo $post['image']; ?>" class="img-fluid rounded post-image" alt="Фото">
            <?php } ?>
            <div class="mt-3">
                <a href="posts.php" class="btn btn-outline-primary">К списку постов</a>
            </div>
        </div>
    <?php } else { ?>
        <?php if (count($posts) > 0) { ?>
            <?php foreach ($posts as $item) { ?>
                <div class="main-card post-card">
                    <h3><?php echo $item['title']; ?></h3>
                    <p><?php echo substr($item['main_text'], 0, 150); ?>...</p>
                    <a href="posts.php?id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">Открыть пост</a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="main-card">Постов пока нет.</div>
        <?php } ?>
    <?php } ?>
</main>

<footer class="container text-center">
    Шурло Никита, <span class="year"></span>
</footer>

<script src="js/main.js"></script>
</body>
</html>
