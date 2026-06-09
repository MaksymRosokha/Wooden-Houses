<?php
include_once("base_url.php");
$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
?>

<nav class="navigation">
    <ul class="navigation_list">
        <li class="navigation_list_item"><a href="<?php echo $base_url; ?>index.php" class="navigation_link">Home</a></li>
        <li class="navigation_list_item"><a href="<?php echo $base_url; ?>gallery.php" class="navigation_link">Gallery</a></li>
        <li class="navigation_list_item"><a href="<?php echo $base_url; ?>technology.php" class="navigation_link">Technology</a></li>
        <li class="navigation_list_item"><a href="<?php echo $base_url; ?>projects.php" class="navigation_link">Projects</a></li>
        <?php
        if (!$isLoggedIn) { ?>
            <li class="navigation_list_item"><a href="<?php echo $base_url; ?>authentication/login_form.php" class="navigation_link">Login</a></li>
            <li class="navigation_list_item"><a href="<?php echo $base_url; ?>authentication/registration_form.php" class="navigation_link">Registration</a></li>
        <?php }
        if ($isAdmin) { ?>
            <li class="navigation_list_item"><a href="<?php echo $base_url; ?>admin/admin_panel.php" class="navigation_link">Admin</a></li>
        <?php }
        if ($isLoggedIn) { ?>
            <li class="navigation_list_item"><a href="<?php echo $base_url; ?>authentication/logout.php" class="navigation_link">Logout</a></li>
        <?php } ?>
    </ul>
</nav>