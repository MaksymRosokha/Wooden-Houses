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
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/index.css?version=<?= filemtime('styles/index.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles/footer.css?version=<?= filemtime('styles/footer.css'); ?>">
    <script src="<?php echo $base_url; ?>scripts/trees.js" defer></script>
    <title>Wooden houses</title>
</head>

<body>
    <header>
        <h1>Wooden houses</h1>
        <div class="navigation_position">
            <?php include('navigation.php') ?>
        </div>
    </header>
    <main>
        <div class="background_image"></div>
        <section class="hero">
            <div class="hero_content">
                <h2 class="title">Wooden Houses</h2>
                <h3 class="owner">Maksym Rosokha</h3>
            </div>

            <section class="achievements">
                <div class="achievements_block">
                    <p class="achievements_text_number">30</p>
                    <p class="achievements_text_discription">years of experience</p>
                </div>
                <div class="achievements_block">
                    <p class="achievements_text_number">15</p>
                    <p class="achievements_text_discription">years a master carpenter</p>
                </div>
                <div class="achievements_block">
                    <p class="achievements_text_number">100%</p>
                    <p class="achievements_text_discription">the highest quality wood</p>
                </div>
            </section>
        </section>
        <article class="value">
            <h3 class="value_title">Wooden houses — are they worth it?</h3>
            <div class="value_container">
                <img class="value_image" src="<?php echo $base_url; ?>images/index_value.jpg" alt="Wooden house">
                <p class="value_text casual_text">Wooden houses combine beauty, durability, and ecological values.
                    Why is it worth investing in them? First of all, their construction is
                    more cost-effective than projects built using conventional methods.
                    A shorter construction time means you can enjoy your dream home much sooner.
                    <br>
                    <br>
                    A log house is a natural, eco-friendly, and above all durable choice.
                    Wood is an excellent insulating material, and the indoor microclimate has a
                    positive effect on your health and overall well-being.
                </p>
            </div>
        </article>
        <section class="advantages">
            <h3 class="advantages_title">Key advantages of wooden houses</h3>
            <div class="advantages_container">
                <div class="advantage_block advantage_block_colored">
                    <p class="advantage_text">natural and eco-friendly material</p>
                </div>
                <div class="advantage_block">
                    <p class="advantage_text">exceptional insulation properties</p>
                </div>
                <div class="advantage_block advantage_block_colored">
                    <p class="advantage_text">comfortable temperature</p>
                </div>
                <div class="advantage_block">
                    <p class="advantage_text">excellent acoustics</p>
                </div>
                <div class="advantage_block advantage_block_colored">
                    <p class="advantage_text">energy efficiency</p>
                </div>
                <div class="advantage_block">
                    <p class="advantage_text">a healthy microclimate</p>
                </div>
                <div class="advantage_block advantage_block_colored">
                    <p class="advantage_text">high durability</p>
                </div>
                <div class="advantage_block">
                    <p class="advantage_text">lower investment costs</p>
                </div>
                <div class="advantage_block advantage_block_colored">
                    <p class="advantage_text">timeless beauty</p>
                </div>
            </div>
        </section>
        <section class="guarantee">
            <p class="guarantee_text"><b>30-year guarantee</b> on the construction of the house</p>
        </section>
        <article class="adaption">
            <h3 class="adaption_title">A wooden house adapted to your needs</h3>
            <div class="adaption_container">
                <p class="adaption_text casual_text">We build wooden houses in line with your vision.
                    We carefully review all the assumptions of your project, provide advice,
                    clarify any doubts, and agree on the details of our cooperation.
                    Once we receive the green light, we proceed with the work according
                    to the agreed schedule. The completed house can be delivered in a shell open,
                    shell closed, or developer standard.
                    <br>
                    <br>
                    Our wooden houses are made from pine, spruce, or larch timber.
                    Our wood suppliers are sawmills we have been cooperating with for years.
                    The timber we use is kiln-dried in professional industrial drying chambers
                    and then treated with protective impregnation before the house assembly.
                    Thanks to this process, the wood is resistant to moisture and free from
                    substances that attract pests.
                </p>
                <img class="adaption_image" src="<?php echo $base_url; ?>images/index_adaption.jpg" alt="Wooden house">
            </div>
        </article>
        <article class="construction">
            <h3 class="construction_title">Wooden house construction — comprehensive collaboration</h3>
            <div class="construction_container">
                <img class="construction_image" src="<?php echo $base_url; ?>images/index_construction.jpg" alt="Wooden house">
                <p class="construction_text casual_text">We focus on providing a comprehensive service
                    and a smooth building experience. We are happy to support our clients with
                    expert advice throughout the planning and design stages. We work closely with
                    an architectural office that can prepare a custom-designed project tailored to
                    your needs, along with all the documentation required to obtain a building permit.
                    <br>
                    <br>
                    Once we have established the vision for your new log home or timber-frame house,
                    we begin selecting materials that meet the specific requirements of the project.
                    We make every effort to ensure that our homes are built only from carefully selected
                    materials with excellent technical properties. For this reason, we use winter-harvested
                    timber, which is kiln-dried in professional industrial drying facilities and treated
                    with protective impregnation after processing and before assembly. This ensures that
                    the material has been properly prepared and that the finished wooden house will
                    provide durability and longevity for generations.
                    <br>
                    <br>
                    We understand that building a home is one of the most important decisions in life.
                    That is why we emphasize transparency, reliability, and open communication at every
                    stage of the project. Our goal is not only to hand over the keys to your dream home
                    but also to ensure that the entire construction process is clear, straightforward,
                    and free from unnecessary stress.
                </p>
            </div>
        </article>
        
        <canvas id="scene"></canvas>
    </main>
    <?php include('footer.php') ?>
</body>

</html>