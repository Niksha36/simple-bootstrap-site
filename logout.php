<?php
if (isset($_COOKIE['User'])) {
    setcookie('User', '', time() - 7200, '/');
}

if (isset($_COOKIE['Role'])) {
    setcookie('Role', '', time() - 7200, '/');
}

header('Location: index.php');
exit();
?>
