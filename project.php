<?php
session_start();
include_once("base_url.php");
include_once("db.php");

$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;

if ($_SERVER['REQUEST_METHOD'] !== 'GET' || empty($_GET) || !isset($_GET['id'])) {
    http_response_code(405);
    exit("Method should be GET");
}
$id = $_GET['id'];

$sql1 = "SELECT * FROM houses WHERE houses.id = :id";
$stmt = $conn->prepare($sql1);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database error");
}
$house = $stmt->fetch(PDO::FETCH_ASSOC);

$sql2 = "SELECT id, path FROM images WHERE house_id = :id";
$stmt = $conn->prepare($sql2);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
try {
    $stmt->execute();
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database error");
}
$images = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/project.css?version=<?= filemtime('styles/project.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('styles/footer.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/gallery.css?version=<?= filemtime('styles/gallery.css'); ?>">
    <script src="<?php echo $base_url; ?>scripts/gallery.js" defer></script>
    <title><?php echo htmlspecialchars($house['name']); ?> - Wooden houses</title>
</head>

<body>
    <header>
        <h1>Project</h1>
        <div class="navigation_position">
            <?php include('navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="background_image"></div>
        <section class="hero">
            <div class="hero_content">
                <h2 class="title"><?php echo htmlspecialchars($house['name']); ?></h2>
            </div>
        </section>
        <section class="project">
            <div class="info_row">
                <div class="info_block">
                    <p class="info_title">Price</p>
                    <p class="info_value"><?php echo htmlspecialchars($house['price_per_meter']); ?> zł/m²</p>
                </div>
                <div class="info_block">
                    <p class="info_title">Area</p>
                    <p class="info_value"><?php echo htmlspecialchars($house['area']); ?> m²</p>
                </div>
                <div class="info_block">
                    <p class="info_title">Height</p>
                    <p class="info_value"><?php echo htmlspecialchars($house['height']); ?> m</p>
                </div>
                <div class="info_block">
                    <p class="info_title">Rooms</p>
                    <p class="info_value"><?php echo htmlspecialchars($house['rooms']); ?></p>
                </div>
                <div class="info_block">
                    <p class="info_title">Garage</p>
                    <p class="info_value"><?php if (htmlspecialchars($house['garage'])) {
                                                echo "Yes";
                                            } else {
                                                echo "No";
                                            } ?></p>
                </div>
            </div>
            <div class="info_block_description">
                <p class="info_title_description">Description</p>
                <p class="info_value_description"><?php echo htmlspecialchars($house['description']); ?></p>
            </div>
            <section class="images">
                <?php
                foreach ($images as $image) { ?>
                    <img src="<?php echo $base_url . "images/houses/" . basename(htmlspecialchars($image['path'])); ?>" alt="Image" class="image"> 
                    <?php if($isLoggedIn && $isAdmin){ ?>
                            <form action="<?php echo $base_url ?>admin/delete_image.php" method="post" class="delete_image">
                                <input type="hidden" name="image_id" value="<?php echo $image['id']; ?>">
                                <input type="submit" value="Delete" class="delete_image_button">
                            </form>
                     <?php } 
                     }?>
            </section>
            <section class="lightbox">
                <span class="close_btn">&times;</span>
                <div class="lightbox_main">
                    <span class="prev_btn">&leftarrow;</span>
                    <img src="<?php echo $base_url ?>images/gallery/" alt="Chosen image" class="lightbox_image">
                    <span class="next_btn">&rightarrow;</span>
                </div>
            </section>
        </section>

    </main>
    <?php include('footer.php') ?>
</body>

</html>