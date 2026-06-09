<?php
include_once("../base_url.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wooden houses</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('../styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('../styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('../styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/form.css?version=<?= filemtime('../styles/form.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('../styles/footer.css'); ?>">
</head>

<body>
    <header>
        <h1>Login</h1>
        <div class="navigation_position">
            <?php include('../navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="form_container">
            <form action="login.php" method="post" class="form">
                <div class="form_input_section">
                    <label for="login" class="form_label">Login:</label>
                    <input id="login" type="text" name="login" placeholder="Login" required minlength="3" class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="password" class="form_label">Password:</label>
                    <input id="password" type="password" name="password" placeholder="Password" required minlength="8" class="form_input">
                </div>
                <br>
                <input type="submit" value="Login" class="form_button">
            </form>
        </div>
    </main>
    <?php include('../footer.php') ?>
</body>

</html>