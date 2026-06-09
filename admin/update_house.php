<?php
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$house_id = trim($_POST['project_id'] ?? '');
$name = trim($_POST['name'] ?? '');
$price_per_meter = trim($_POST['price_per_meter'] ?? '');
$area = trim($_POST['area'] ?? '');
$height = trim($_POST['height'] ?? '');
$rooms = trim($_POST['rooms'] ?? '');
$garage  = isset($_POST['garage']) ? 1 : 0;
$description = trim($_POST['description'] ?? '');
$main_image = $_FILES['main_image'] ?? null;

if (!is_numeric($house_id)) {
    exit("Project id should be a number");
}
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


$conn->beginTransaction();

$sql = "SELECT id FROM houses WHERE id = :id LIMIT 1;";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $house_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
$response = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$response) {
    $conn->rollBack();
    exit("There aren't a house with this id");
}


$price_per_meter = (float)$price_per_meter;
$area = (float)$area;
$height = (float)$height;
$rooms = (int)$rooms;
$image_id = 0;

if (!empty($main_image['name'])){
    if (strlen($main_image['name']) < 3 || strlen($main_image['name']) > 512) {
        $conn->rollBack();
        exit("The length of the image should be between 3 and 512 characters");
    }

    $tmp = $main_image['tmp_name'];
    $image_name = uniqid() . "_" . basename($main_image['name']);
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        $conn->rollBack();
        exit("Invalid image type");
    }
    if ($main_image['error'] !== UPLOAD_ERR_OK) {
        $conn->rollBack();
        exit("Image upload failed");
    }
    if (!move_uploaded_file($tmp, "../images/houses/" . $image_name)) {
        $conn->rollBack();
        exit("Upload failed (move_uploaded_file returned false)");
    }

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
} else {
    $sql1 = "SELECT main_image_id FROM houses WHERE id = :id LIMIT 1;";
    $stmt = $conn->prepare($sql1);
    $stmt->bindParam(":id", $house_id, PDO::PARAM_INT);
    try {
        $stmt->execute();
    } catch (PDOException $e) {
        $conn->rollBack();
        exit("Failed to get the image");
    }

    $image_id = $stmt->fetch(PDO::FETCH_ASSOC)['main_image_id'];
}




$sql2 = "UPDATE houses SET name = :name, price_per_meter = :price_per_meter, area = :area, height = :height, rooms = :rooms, garage = :garage, description = :description, main_image_id = :main_image_id WHERE id = :id;";
$stmt = $conn->prepare($sql2);
$stmt->bindParam(":id", $house_id, PDO::PARAM_INT);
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
    exit("Failed to update the house");
}

if (!empty($main_image['name'])){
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
}

$conn->commit();
header("Location: ../admin/admin_panel.php");
exit();
