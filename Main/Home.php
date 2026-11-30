<?php
require_once '../includes/config.php';
require_once '../includes/login/login_view-inc.php';

?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--STYLESHEETS-->
<link href="../Styling/Home.css" rel="Stylesheet">
<link href="../Styling/topnav.css" rel="Stylesheet">
<link href="../Styling/Fonts.css" rel="Stylesheet">
<!--END STYLESHEETS-->

<!--FONTS-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Huninn&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">
<!--END FONTS-->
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
                <a class="huninn" id="Sydney" href="Contact_Page.html"><span class="stretch">American</span></a>
            </div>
            <div>
                <a class="huninn" id="Sign" href="Signup.php"><span class="stretch2">Signup/Login</span></a>
            </div>
        </div>
                
       
         <div class ="tab">
            

        </div>
    </header>
    <br>

    <div class="Information">
        <div>
            <img id="InfoFoodImg" src="../Images/pho.png" alt="Delicious Looking Food" width=100%>
        </div>
        <div id="Nested-Info">
            <div><h1 class="cherrybomb">About the Website</h1></div>
            <div><p class="huninn" id="FirstP">
                A simple website with the purpose of bailing you out when you have no idea what to eat! If you've ever struggled
                to figure out what kind of meal you'd like to cook then this website was made for you, simply click on one of the
                tabs and you'll get three completely randomized courses.
            </p></div>
        </div>
        <div>
            <img id="LargeLogo" src="../Images/logo.png" alt="bigpicture" width=100%>
        </div>
        <div>
            <img id="FoodImg2" src="../Images/bahnmi.png" alt="More delicious food" width=100%>
        </div>
        <div id="Nested-Info">
            <div><h1 class="cherrybomb">How Does It Work</h1></div>
            <div><p class="huninn" id="SecondP">
                It's quite simple, there is a curated database that we select dishes from depending on which cuisine you'd like to indulge in. From there 3
                random courses are chosen, 1 for a main course, 1 for a side, and 1 drink. From there it shows you everything you'd need to know, the name, 
                a simple description, and a link to the dish's recipe.
            </p></div>
        </div>
    </div>
    </div>
    <div class="rand_website"> 
        <form class="rand_web" action="../includes/main/random_website-inc.php" method="post">
                <button class="huninn" id="Randomizer">Randomize Cuisine!</button><br>
            </form>
    </div>

    
</body>
