<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <title>Document</title>
    <link rel="stylesheet" href="/assets/style.css">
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