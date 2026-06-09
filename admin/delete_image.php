<?php
require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    http_response_code(405);
    exit("Method should be POST");
}

$image_id = trim($_POST['image_id'] ?? '');
if (!is_numeric($image_id)) {
    exit("Image id should be a number");
}

$conn->beginTransaction();

$sql = "SELECT * FROM images WHERE id = :id LIMIT 1;";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $image_id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $ex) {
    exit("Internal server error");
}
$image = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$image) {
    exit("There aren't an image with this id");
}


$file = "../images/houses/" . $image['path'];



try {
    $sql = "DELETE FROM images WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $image_id, PDO::PARAM_INT);
    $stmt->execute();

    if (file_exists($file)) {
        if (!unlink($file)) {
            exit("Failed to delete file from server");
        }
    }

    $conn->commit();
} catch (PDOException $e) {

    $conn->rollBack();
    exit("Internal server error");
}


header("Location: ../projects.php");
exit();
