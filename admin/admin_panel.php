<?php
session_start();
include_once("../base_url.php");
include_once("../db.php");

$isLoggedIn = isset($_SESSION['user_login']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
if (!$isLoggedIn || !$isAdmin) {
    header("Location: ../index.php");
    exit();
}

$sql1 = "SELECT * FROM houses";
$stmt = $conn->prepare($sql1);
try {
    $stmt->execute();
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database error");
}
$houses = $stmt->fetchAll();


$sql2 = "SELECT * FROM images";
$stmt = $conn->prepare($sql2);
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
    <title>Admin panel - Wooden houses</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/general.css?version=<?= filemtime('../styles/general.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/header.css?version=<?= filemtime('../styles/header.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/navigation_style.css?version=<?= filemtime('../styles/navigation_style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/form.css?version=<?= filemtime('../styles/form.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('../styles/footer.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/admin_panel.css?version=<?= filemtime('../styles/admin_panel.css'); ?>">
    <script src="<?php echo $base_url; ?>scripts/admin_update_house.js" defer></script>
</head>

<body>
    <header>
        <h1>Admin panel</h1>
        <div class="navigation_position">
            <?php include('../navigation.php') ?>
        </div>
    </header>
    <main class="main">
        <section class="add_house admin_section">
            <h2 class="add_house_title admin_subtitle">Add house</h2>
            <form action="add_house.php" method="post" class="form form_auto_height" enctype="multipart/form-data">
                <div class="form_input_section">
                    <label for="add_house_name" class="form_label">Name:</label>
                    <input id="add_house_name" type="text" name="name" placeholder="Name" required minlength="3" maxlength="255" class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_price_per_meter" class="form_label">Price per meter:</label>
                    <input id="add_house_price_per_meter" type="text" name="price_per_meter" required placeholder="Price per meter" class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_area" class="form_label">Area:</label>
                    <input id="add_house_area" type="text" name="area" placeholder="Area" required class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_height" class="form_label">Height:</label>
                    <input id="add_house_height" type="text" name="height" placeholder="Height" required class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_rooms" class="form_label">Rooms:</label>
                    <input id="add_house_rooms" type="number" name="rooms" placeholder="Rooms" required class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_garage" class="form_label">Garage:</label>
                    <input id="add_house_garage" type="checkbox" name="garage" class="form_input">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_description" class="form_label">Description:</label>
                    <textarea name="description" id="add_house_description" placeholder="Description" required class="form_input"></textarea>
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_house_main_image" class="form_label">Main image:</label>
                    <input id="add_house_main_image" type="file" name="main_image" accept="image/*" class="form_input" required>
                </div>
                <br>
                <input type="submit" value="Add" class="form_button">
            </form>
        </section>
        <section class="add_image admin_section">
            <h2 class="add_image_title admin_subtitle">Add image</h2>
            <form action="add_image_for_house.php" method="post" class="form form_auto_height" enctype="multipart/form-data">
                <div class="form_input_section">
                    <label for="add_image_project" class="form_label">Project:</label>
                    <select id="add_image_project" name="project_id" class="form_input">
                        <?php foreach ($houses as $house) { ?>
                            <option value="<?php echo htmlspecialchars($house['id']); ?>"><?php echo htmlspecialchars($house['name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <br>
                <div class="form_input_section">
                    <label for="add_image_image" class="form_label">Image:</label>
                    <input id="add_image_image" type="file" name="image" accept="image/*" class="form_input" required>
                </div>
                <br>
                <input type="submit" value="Add" class="form_button">
            </form>
        </section>
        <section class="update_house admin_section">
            <h2 class="update_house_title admin_subtitle">Update house</h2>
            <form action="update_house.php" method="post" class="form form_auto_height" enctype="multipart/form-data">
                <div class="form_input_section">
                    <label for="update_project" class="form_label">Project:</label>
                    <select id="update_project" name="project_id" class="form_input">
                        <?php foreach ($houses as $house) { ?>
                            <option value="<?php echo htmlspecialchars($house['id']); ?>"><?php echo htmlspecialchars($house['name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_name" class="form_label">Name:</label>
                    <input id="update_name" type="text" name="name" placeholder="Name" required minlength="3" maxlength="255" class="form_input" value="<?php echo htmlspecialchars($houses[0]['name']); ?>">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_price" class="form_label">Price per meter:</label>
                    <input id="update_price" type="text" name="price_per_meter" required placeholder="Price per meter" class="form_input" value="<?php echo htmlspecialchars($houses[0]['price_per_meter']); ?>">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_area" class="form_label">Area:</label>
                    <input id="update_area" type="text" name="area" placeholder="Area" required class="form_input" value="<?php echo htmlspecialchars($houses[0]['area']); ?>">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_height" class="form_label">Height:</label>
                    <input id="update_height" type="text" name="height" placeholder="Height" required class="form_input" value="<?php echo htmlspecialchars($houses[0]['height']); ?>">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_rooms" class="form_label">Rooms:</label>
                    <input id="update_rooms" type="number" name="rooms" placeholder="Rooms" required class="form_input" value="<?php echo htmlspecialchars($houses[0]['rooms']); ?>">
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_garage" class="form_label">Garage:</label>
                    <input id="update_garage" type="checkbox" name="garage" class="form_input" <?php if($houses[0]['garage'] == 1) { ?> checked <?php } ?>>
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_description" class="form_label">Description:</label>
                    <textarea name="description" id="update_description" placeholder="Description" required class="form_input"><?php echo htmlspecialchars($houses[0]['description']); ?></textarea>
                </div>
                <br>
                <div class="form_input_section">
                    <label for="update_main_image" class="form_label">Main image:</label>
                    <input id="update_main_image" type="file" name="main_image" accept="image/*" class="form_input">
                </div>
                <br>
                <input type="submit" value="Update" class="form_button">
            </form>
            <script>
                const houses = <?php echo json_encode($houses); ?>;
            </script>
        </section>
        <section class="delete_house admin_section">
            <h2 class="delete_house_title admin_subtitle">Delete house</h2>
            <form action="delete_house.php" method="post" class="form form_auto_height" enctype="multipart/form-data">
                <div class="form_input_section">
                    <label for="delete_house_project" class="form_label">Project:</label>
                    <select id="delete_house_project" name="project_id" class="form_input">
                        <?php foreach ($houses as $house) { ?>
                            <option value="<?php echo htmlspecialchars($house['id']); ?>"><?php echo htmlspecialchars($house['name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <br>
                <input type="submit" value="Delete" class="form_button">
            </form>
        </section>
    </main>
    <?php include('../footer.php') ?>
</body>

</html>