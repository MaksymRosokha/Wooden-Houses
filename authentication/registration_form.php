<?php
include_once("../base_url.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - Wooden houses</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('../styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('../styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('../styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/form.css?version=<?= filemtime('../styles/form.css'); ?>">
     <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('../styles/footer.css'); ?>">
</head>

<body>
    <header>
        <h1>Registration</h1>
        <div class="navigation_position">
            <?php include('../navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="form_container">
            <form action="registration.php" method="post" class="form">
                <div class="form_input_section">
                    <label for="login" class="form_label">Login:</label>
                    <input id="login" class="form_input" type="text" name="login" placeholder="Login" required minlength="3" maxlength="64">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="email" class="form_label">Email:</label>
                    <input id="email" class="form_input" type="email" name="email" placeholder="Email" required minlength="3" maxlength="256">
                </div>
                <br>
                <div class="form_input_section">
                    <label class="form_label" for="password">Password:</label>
                    <input id="password" class="form_input" type="password" name="password" placeholder="Password" required minlength="8" maxlength="128">
                </div>
                <br>
                <input type="submit" class="form_button" value="Regisrt">
            </form>
        </div>
    </main>
    <?php include('../footer.php') ?>
</body>

</html>