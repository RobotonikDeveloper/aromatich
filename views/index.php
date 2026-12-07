<?php
    session_start();
    $user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="/assets/java.svg" alt="" width="40px" height="40px">
            <h1>Ароматыч</h1>
        </div>
        <nav>
            <a href="" class="btn">Главная</a>
            <a href="" class="btn">Меню</a>
            <a href="" class="btn">Акции</a>
            <a href="" class="btn">О кофейне</a>
            <a href="" class="btn">Отзывы</a>
            <a href="" class="btn">Контакты</a>
        </nav>
        <?php if ($user): ?>
            <div class="log-reg">
                <p>Привет, <?= $user['email'] ?></p>
                <a href="/actions/logout.php" class="btn">Выйти</a>
            </div>
        <?php else: ?>
            <div class="log-reg">
                <a href="login.php" class="btn">Войти</a>
                <a href="register.php" class="btn">Регистрация</a>
            </div>
        <?php endif; ?>
    </header>
    <main>

    </main>
    <footer>
        <p>&copy; Ароматыч</p>
    </footer>
</body>
</html>