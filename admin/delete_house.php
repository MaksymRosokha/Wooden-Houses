<?php
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$house_id = trim($_POST['project_id'] ?? '');
if (!is_numeric($house_id)) {
    exit("House id should be a number");
}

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
    exit("There aren't a house with this id");
}



$sql = "SELECT path FROM images WHERE house_id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $house_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($images as $image) {
    $file = "../images/houses/" . $image['path'];

    if (file_exists($file)) {
        unlink($file);
    }
}




$sql = "DELETE FROM houses WHERE id = :id;";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $house_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}


header("Location: ../admin/admin_panel.php");
exit();