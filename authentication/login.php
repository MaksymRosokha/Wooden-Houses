<?php
session_start();
require_once("../db.php");

if($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)){
    http_response_code(405);
    exit("Method should be POST");
}

$login = trim($_POST['login'] ?? '');
$password = trim($_POST['password'] ?? '');

if (strlen($login) < 3 || strlen($login) > 64) {
    exit("Login is incorrect");
}
if (strlen($password) < 8 || strlen($password) > 128) {
    exit("Password is incorrect");
}

$sql = "SELECT * FROM users WHERE login = :login LIMIT 1;";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":login", $login, PDO::PARAM_STR);

try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit("Login or password incorrect");
}

if (password_verify($password, $user['password'])){
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_login'] = $user['login'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['is_admin'] = $user['is_admin'];
    header("Location: ../index.php");
    exit();
} else {
    exit("Login or password incorrect");
}