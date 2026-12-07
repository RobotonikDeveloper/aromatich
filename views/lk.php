<?php
    require_once __DIR__ . "/../views/elements/Head.php";
    require_once __DIR__ . "/../models/User.php";

    session_start();

    $requestedId = $_GET['id'];
    $user = $_SESSION['user'] ?? null;

    if (!$user || $requestedId != $user['id'] & $user['role'] != 2) {
        header("Location: /views/index.php");
        return;
    }

    if ($requestedId != $user['id']) {
        $user = getUserById($requestedId);
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
        $head = new Head('Личный кабинет');
        $head->render();
    ?>
</head>
<body>
    <main class="coffee-bg">
        <div class="profile">
            <h1>ФИО: <?= $user['fio'] ?></h1>
            <h2>Эл. почта: <?= $user['email'] ?></h2>
            <a href="/views/index.php" class="btn">На главную</a>
            <?php 
                if ($_SESSION['user']['role'] == 2 & $_SESSION['user']['id'] != $requestedId):
            ?>
            <a href="" class="btn btn-danger">Удалить</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>