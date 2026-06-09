<?php
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$project_id = trim($_POST['project_id'] ?? '');
$image = $_FILES['image'] ?? '';


if (!is_numeric($project_id)) {
    exit("Project id should be a number");
}
if (!isset($_FILES['image'])) {
    exit("No image uploaded");
}
if (strlen($image['name']) < 3 || strlen($image['name']) > 512) {
    exit("The length of the image should be between 3 and 512 characters");
}


$project_id = (int)$project_id;


$sql1 = "SELECT id FROM houses WHERE id = :id LIMIT 1;";
$stmt = $conn->prepare($sql1);
$stmt->bindParam(":id", $project_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
$house_id = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$house_id) {
    exit("There aren't a house with this id");
}


$tmp = $image['tmp_name'];
$image_name = uniqid() . "_" . basename($image['name']);
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    exit("Invalid image type");
}
if ($image['error'] !== UPLOAD_ERR_OK) {
    exit("Image upload failed");
}
if (!move_uploaded_file($tmp, "../images/houses/" . $image_name)) {
    exit("Upload failed (move_uploaded_file returned false)");
}


$sql2 = "INSERT INTO images (path, house_id) VALUES (:path, :house_id);";
$stmt = $conn->prepare($sql2);
$stmt->bindParam(":path", $image_name, PDO::PARAM_STR);
$stmt->bindParam(":house_id", $project_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $e) {
    exit("Failed to upload the image");
}

header("Location: ../admin/admin_panel.php");
exit();