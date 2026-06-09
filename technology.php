<?php
session_start();
include_once("base_url.php");
$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/technology.css?version=<?= filemtime('styles/technology.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('styles/footer.css'); ?>">
    <title>Technology - Wooden houses</title>
</head>

<body>
    <header>
        <h1>Technology</h1>
        <div class="navigation_position">
            <?php include('navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="background_image"></div>
        <section class="hero">
            <div class="hero_content">
                <h2 class="title">Technology</h2>
            </div>
        </section>
        <article class="technology">
            <div class="technology_description">
                <h2 class="technology_title">The best technology</h2>
                <h3 class="technology_subtitle">Your wooden house – airtight and solid</h3>
                <p class="technology_paragraph">The technology used to build our homes is considered one
                    of the best on the market. <b>The post-and-plank method</b> (vertical posts and horizontal planks)
                    ensures structural rigidity and exceptional airtightness. It is characterized by deep
                    carpentry joints carved into the wood, eliminating the need for nails or gap fillers.
                    We use only wooden tenons and pegs, known as tebles, for joining elements.
                </p>
                <p class="technology_paragraph">The planks are connected using a <b>“tongue-and-false-groove”</b> system,
                    which ensures precise fitting and an even distribution of loads across the joints.
                    The corner joints are made using a <b>“dovetail”</b> connection.
                </p>
                <p class="technology_paragraph">The technological solutions we use allow for fast project
                    completion while ensuring the durability and solidity of the wooden houses we build.
                    However, it should be remembered that the methods we use for joining logs require precision
                    and many years of experience.
                </p>
            </div>
            <img src="<?php echo $base_url; ?>images/technology.png" alt="Technology image" class="technology_image">
        </article>

    </main>
    <?php include('footer.php') ?>
</body>

</html>