<?php
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$name = trim($_POST['name'] ?? '');
$price_per_meter = trim($_POST['price_per_meter'] ?? '');
$area = trim($_POST['area'] ?? '');
$height = trim($_POST['height'] ?? '');
$rooms = trim($_POST['rooms'] ?? '');
$garage  = isset($_POST['garage']) ? 1 : 0;
$description = trim($_POST['description'] ?? '');
$main_image = $_FILES['main_image'] ?? '';

if (strlen($name) < 3 || strlen($name) > 255) {
    exit("The length of the name should be between 3 and 255 characters");
}
if (!is_numeric($price_per_meter)) {
    exit("Price per meter should be a number");
}
if (!is_numeric($height)) {
    exit("Height should be a number");
}
if (!is_numeric($rooms)) {
    exit("The number of rooms should be a number");
}
if (strlen($main_image['name']) < 3 || strlen($main_image['name']) > 512) {
    exit("The length of the image should be between 3 and 512 characters");
}


$price_per_meter = (float)$price_per_meter;
$area = (float)$area;
$height = (float)$height;
$rooms = (int)$rooms;

$tmp = $main_image['tmp_name'];
$image_name = uniqid() . "_" . basename($main_image['name']);
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    exit("Invalid image type");
}
if ($main_image['error'] !== UPLOAD_ERR_OK) {
    exit("Image upload failed");
}
if (!move_uploaded_file($tmp, "../images/houses/" . $image_name)) {
    exit("Upload failed (move_uploaded_file returned false)");
}


$conn->beginTransaction();

$sql1 = "INSERT INTO images (path) VALUES (:path);";
$stmt = $conn->prepare($sql1);
$stmt->bindParam(":path", $image_name, PDO::PARAM_STR);
try {
    $stmt->execute();
} catch (PDOException $e) {
    $conn->rollBack();
    exit("Failed to upload the image");
}

$image_id = $conn->lastInsertId();


$sql2 = "INSERT INTO houses (name, price_per_meter, area, height, rooms, garage, description, main_image_id) VALUES (:name, :price_per_meter, :area, :height, :rooms, :garage, :description, :main_image_id);";
$stmt = $conn->prepare($sql2);
$stmt->bindParam(":name", $name, PDO::PARAM_STR);
$stmt->bindParam(":price_per_meter", $price_per_meter);
$stmt->bindParam(":area", $area);
$stmt->bindParam(":height", $height);
$stmt->bindParam(":rooms", $rooms, PDO::PARAM_INT);
$stmt->bindParam(":garage", $garage, PDO::PARAM_BOOL);
$stmt->bindParam(":description", $description, PDO::PARAM_STR);
$stmt->bindParam(":main_image_id", $image_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $e) {
    $conn->rollBack();
    exit("Failed to add the house");
}

$house_id = $conn->lastInsertId();

$sql3 = "UPDATE images SET house_id = :house_id WHERE id = :image_id;";
$stmt = $conn->prepare($sql3);
$stmt->bindParam(":house_id", $house_id, PDO::PARAM_INT);
$stmt->bindParam(":image_id", $image_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $e) {
    $conn->rollBack();
    exit("Failed to update the image");
}
$conn->commit();
header("Location: ../admin/admin_panel.php");
exit();