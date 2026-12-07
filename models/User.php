<?php
require_once __DIR__ . "/../config/db.php";

function getUsers(): array {
    global $pdo;

    $sql = "SELECT * FROM user";
    return $pdo->query($sql)->fetchAll();
}

function getUserById(int $id): array|false {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM user WHERE id = ?");
    $stmt->execute([$id]);

    return $stmt->fetch();
}

function getUserByEmail(string $email): array|false {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);

    return $stmt->fetch();
}

function createUser(string $email, string $password, string $fio): bool {
    global $pdo;

    if (getUserByEmail($email)) {
        return false;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (email, password, fio)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        $email,
        $passwordHash,
        $fio
    ]);
}

function deleteUser(string $email): bool {
    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM user WHERE email = ?");
    return $stmt->execute([$email]) && $stmt->rowCount() > 0;
}

function loginUser(string $email, string $password): array|false {
    $user = getUserByEmail($email);

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password'])) {
        return false;
    }

    session_start();
    $_SESSION['user'] = $user;

    return $user;
}