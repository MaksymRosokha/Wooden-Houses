<?php
session_start();
include_once("db.php");
include_once("base_url.php");

$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;

$sql = "SELECT houses.id, houses.name, houses.price_per_meter, houses.area, images.path FROM houses LEFT JOIN images ON houses.main_image_id = images.id;";
$stmt = $conn->prepare($sql);
try {
    $stmt->execute();
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database error");
}
$houses = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/projects.css?version=<?= filemtime('styles/projects.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('styles/footer.css'); ?>">
    <title>Projests - Wooden houses</title>
</head>

<body>
    <header>
        <h1>Projects</h1>
        <div class="navigation_position">
            <?php include('navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="background_image"></div>
        <section class="hero">
            <div class="hero_content">
                <h2 class="title">Projects</h2>
            </div>
        </section>
        <section class="projects">
            <?php foreach ($houses as $house) { ?>
                <a href="project.php?id=<?php echo $house['id']; ?>" class="projects_project project">
                    <img src="<?php echo $base_url; ?>images/houses/<?php echo htmlspecialchars($house['path']); ?>" alt="Project image" class="project_image">
                    <p class="project_name"><?php echo htmlspecialchars($house['name']); ?></p>
                    <div class="project_characteristics">
                        <p class="project_area"><?php echo htmlspecialchars($house['area']); ?> m²</p>
                        <p class="project_price"><?php echo htmlspecialchars($house['price_per_meter']); ?> zł/m²</p>
                    </div>
                </a>
            <?php } ?>
        </section>

    </main>
    <?php include('footer.php') ?>
</body>

</html>