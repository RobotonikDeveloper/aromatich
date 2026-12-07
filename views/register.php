<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
        require_once __DIR__ . "/../views/elements/Head.php";

        $head = new Head('Регистрация');
        $head->render();
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <main class="coffee-bg">
        <form action="/actions/register.php" method="post">
            <h2>Регистрация</h2>
            <label for="email">Эл. почта:</label>
            <input type="email" name="mail" required>
            <label for="password">Пароль:</label>
            <input type="password" name="pass" required>
            <label for="fio">ФИО:</label>
            <input type="text" name="fio" required>
            <button type="submit" class="btn">Отправить</button>
            <a href="login.php">Есть аккаунт?</a>
        </form>
    </main>
</body>
</html>