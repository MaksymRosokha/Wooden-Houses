<?php
session_start();
require_once('../db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$login = trim($_POST['login'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (strlen($login) < 3 || strlen($login) > 64) {
    exit("Login is incorrect");
}
if (strlen($email) < 3 || strlen($email) > 256 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Email is incorrect");
}
if (strlen($password) < 8 || strlen($password) > 128) {
    exit("Password is incorrect");
}


$sql = "SELECT id FROM users WHERE login = :login OR email = :email;";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":login", $login, PDO::PARAM_STR);
$stmt->bindParam(":email", $email, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
if ($stmt->rowCount() > 0) {
    exit("User with this data is already exists");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO users (login, email, password) VALUES (:login, :email, :password);";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":login", $login, PDO::PARAM_STR);
$stmt->bindParam(":email", $email, PDO::PARAM_STR);
$stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (Exception $ex) {
    exit("Internal server error");
}

$sql = "SELECT id FROM users WHERE login = :login";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":login", $login, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
$result = $stmt->fetch(PDO::FETCH_ASSOC);

session_regenerate_id(true);

$_SESSION['user_id'] = $result['id'];
$_SESSION['user_login'] = $login;
$_SESSION['user_email'] = $email;
$_SESSION['is_admin'] = false;

header("Location: ../index.php");
exit();
