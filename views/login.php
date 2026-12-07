<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
        require_once __DIR__ . "/../views/elements/Head.php";

        $head = new Head('Авторизация');
        $head->render();
    ?>
    <script src="/assets/jquery-4.1.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("form").on("submit", function(event) {
                event.preventDefault();

                $.post("/actions/login.php", $(this).serialize(), function(data) {

                    if (data.success) {
                        window.location.href = "/views/index.php";
                    } else {
                        $("#error").text(data.message);
                    }

                }, "json");
            });
        });
    </script>
</head>
<body>
    <main class="coffee-bg">
        <form method="post">
            <h2>Авторизация</h2>
            <label for="email">Эл. почта:</label>
            <input type="email" id="mail" name="mail" required>
            <label for="password">Пароль:</label>
            <input type="password" id="pass" name="pass" required>
            <p id="error"></p>
            <button type="submit" class="btn">Отправить</button>
        </form>
    </main>
</body>
</html>