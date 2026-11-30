<?php 
    require_once '../includes/config.php';
    require_once '../includes/dbh-inc.php';
    require_once '../includes/main/randh_model-inc.php';
    require_once '../includes/main/randh_contr-inc.php';
    require_once '../includes/login/login_view-inc.php';
    require_once '../includes/main/fav_model-inc.php';
    require_once '../includes/main/fav_contr-inc.php';
    require_once '../includes/main/fav_view-inc.php';
    
    $stored = $_SESSION['stored_rand_data'] ?? null;
    if ($stored && (
        ($stored['mainTable'] ?? '')  !== 'max_main' ||
        ($stored['sideTable'] ?? '')  !== 'max_side' ||
        ($stored['drinkTable'] ?? '') !== 'max_drink'
    )) {
        unset($_SESSION['stored_rand_data']);
}

    fullRandomizer($pdo, "max_main", "max_side", "max_drink", "vietnameseFood.php");

    $mainCourse = htmlspecialchars($_SESSION['stored_rand_data']['mainCourse']);
    $mainDesc = htmlspecialchars($_SESSION['stored_rand_data']['mainDesc']);
    $mainLink = htmlspecialchars($_SESSION['stored_rand_data']['mainLink']);
    $mainPic = htmlspecialchars($_SESSION['stored_rand_data']['mainPic']);


    $side = htmlspecialchars($_SESSION['stored_rand_data']['side']);
    $sideDesc = htmlspecialchars($_SESSION['stored_rand_data']['sideDesc']);
    $sideLink = htmlspecialchars($_SESSION['stored_rand_data']['sideLink']);
    $sidePic = htmlspecialchars($_SESSION['stored_rand_data']['sidePic']);


    $drink = htmlspecialchars($_SESSION['stored_rand_data']['drink']);
    $drinkDesc = htmlspecialchars($_SESSION['stored_rand_data']['drinkDesc']);
    $drinkLink = htmlspecialchars($_SESSION['stored_rand_data']['drinkLink']);
    $drinkPic = htmlspecialchars($_SESSION['stored_rand_data']['drinkPic']);


    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        get_user_fav_table($pdo, $user_id);
    }

?>

<!DOCTYPE html>
<head>
    <html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--STYLESHEETS-->
    <link href="../Styling/VietnameseFood.css" rel="stylesheet">
    <link href="../Styling/topnav.css" rel="Stylesheet">
    <link href="../Styling/Fonts.css" rel="Stylesheet">
    <!--END STYLESHEETS-->
    <script type="text/javascript" src="../JavaScript/VietnameseFood.js" defer></script>

    <!--FONTS-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Huninn&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">
    <!--END FONTS-->

</head>

<body>
    <?php output_username() ?>
    <header>

        <div class="TopNav">
            <div><img src="../Images/logo.png" width="50%"></div>
            <div><h1 class="sofia">DinnerSlots</h1></div>
            <div href="N/A">
                <a class="huninn" id="NavHome" href="Home.php"><span class="stretch">Home</span></a>
            </div>
            <div>
                <a class="huninn" id="Ben" href="chinese.php"><span class="stretch">Chinese</span></a>
            </div>
            <div>
                <a class="huninn" id="Chand" href="Mediterranean.php"><span class="stretch2">Mediterranean</span></a>
            </div>
            <div>
                <a class="huninn" id="Max" href="vietnameseFood.php"><span class="stretch">Vietnamese</span></a>
            </div>
            <div>
                <a class="huninn" id="Sydney" href="American.php"><span class="stretch">American</span></a>
            </div>
            <div>
                <a class="huninn" id="Sign" href="Signup.php"><span class="stretch2">Signup/Login</span></a>
            </div>
        </div>
                
    </header>
    <br>
    <div>
        <h1 class="sofia">Vietnamese Cuisine</h1>
    </div>
    <div class="CardContainer">
        <div class="card">
            <div class="Image">
                <img id="Image" src="<?= $mainPic?>" alt="<?= $mainCourse?>" style="width: 100%;">
            </div>

            <?php 
            if (isset($_SESSION['user_id'])) {
                is_already_favorited($pdo, $_SESSION['user_id'], $_SESSION['stored_rand_data']['mainID'], "max_main");
            }
            ?>
            <form class="Favorite" action="../includes/main/fav-inc.php" method="post">
                    <input type="hidden" name="header" value="../../Main/vietnameseFood.php?favorite=success">
                    <input type="hidden" name="fav" value="main">
                    <button id="<?php render_fav_already()?>"><?php render_fav_already(); unset_favorite_already();?></button><br>
            </form>
            
            <div class="container">
                <h4 class="chewy"><b><?= $mainCourse?></b></h4>
                <a class="huninn" href="<?= $mainLink ?>">Recipe</a>
                <p class="huninn"><?= $mainDesc?></p>
                
            </div>
        </div>

        <div class="card">
            <div class="Image">
                <img id="Image" src="<?= $sidePic?>" alt="<?= $side?>" style="width: 100%;">
            </div>

            <?php 
            if (isset($_SESSION['user_id'])) {
                is_already_favorited($pdo, $_SESSION['user_id'], $_SESSION['stored_rand_data']['sideID'], "max_side");
            }
            ?>
            <form class="Favorite" action="../includes/main/fav-inc.php" method="post">
                    <input type="hidden" name="header" value="../../Main/vietnameseFood.php?favorite=success">
                    <input type="hidden" name="fav" value="side">
                    <button id="<?php render_fav_already()?>"><?php render_fav_already(); unset_favorite_already();?></button><br>
            </form>

            <div class="container">
                <h4 class="chewy"><b><?= $side?></b></h4>
                <a class="huninn" href="<?= $sideLink ?>">Recipe</a>
                <p class="huninn"><?= $sideDesc?></p>
                
            </div>
        </div>
        
        <div class="card">
            <div class="Image">
                <img id="Image" src="<?= $drinkPic?>" alt="<?= $drink?>" style="width: 100%">
            </div>
            
            <?php 
            if (isset($_SESSION['user_id'])) {
                is_already_favorited($pdo, $_SESSION['user_id'], $_SESSION['stored_rand_data']['drinkID'], "max_drink");
            }
            ?>
            <form class="Favorite" action="../includes/main/fav-inc.php" method="post">
                    <input type="hidden" name="header" value="../../Main/vietnameseFood.php?favorite=success">
                    <input type="hidden" name="fav" value="drink">
                    <button id="<?php render_fav_already()?>" name="Favorite_Side" value="Side"><?php render_fav_already(); unset_favorite_already();?></button><br>
            </form>

            <div class="container">
                <h4 class="chewy"><b><?= $drink?></b></h4>
                <a class="huninn" href="<?= $drinkLink ?>">Recipe</a>
                <p class="huninn"><?= $drinkDesc?></p>
            </div>
        </div>

        <div class="Control_Buttons">
            <form class="randomizer" action="vietnameseFood.php" method="post">
                <button class="huninn" id="Randomizer">Randomize All</button><br>
            </form>
            <br>
            <?php check_favorite_errors(); ?>
        </div>
    </div>

    <h1 id="FavoriteHeader" class="sofia" id="HeaderSelect">Favorites</h1>

    <div class="results">
        <?php render_favorites($pdo) ?>
    </div>

    <footer class="VietFooter">
        <p class="huninn">SnapGredients &middot; Vietnamese recipes link to their original sources.</p>
    </footer>
    
</body>
