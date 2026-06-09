<?php
session_start();
include_once("base_url.php");
$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
$images_path = __DIR__ . "/images/gallery";
$images = glob($images_path . "/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/gallery.css?version=<?= filemtime('styles/gallery.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('styles/footer.css'); ?>">
    <script src="<?php echo $base_url; ?>scripts/gallery.js" defer></script>
    <title>Gallery - Wooden houses</title>
</head>

<body>
    <header>
        <h1>Gallery</h1>
        <div class="navigation_position">
            <?php include('navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="background_image"></div>
        <section class="hero">
            <div class="hero_content">
                <h2 class="title">Gallery</h2>
            </div>
        </section>
        <section class="images">
            <?php 
                for($i = 0; $i < count($images); $i++){?>
                    <img src="<?php echo $base_url . "images/gallery/" . basename($images[$i]); ?>" alt="Image" class="image"> <?php
                }
            ?>
        </section>
        <section class="lightbox">
            <span class="close_btn">&times;</span>
            <div class="lightbox_main">
                <span class="prev_btn">&leftarrow;</span>
                <img src="<?php echo $base_url ?>images/gallery/" alt="Chosen image" class="lightbox_image">
                <span class="next_btn">&rightarrow;</span>
            </div>
        </section>
       
    </main>
    <?php include('footer.php') ?>
</body>

</html>