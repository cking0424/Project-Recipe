<?php 
    require_once '../includes/config.php';
    require_once '../includes/signup/signup_view-inc.php';
    require_once '../includes/login/login_view-inc.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>

    <!--STYLESHEETS-->
    <link href="../Styling/LogInPage.css" rel="stylesheet">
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
</head>
<body>
    <header>

        <div class="TopNav">
            <div><img src="../Images/logo.png" width="50%"></div>
            <div><h1 class="sofia">DinnerSlots</h1></div>
            <div href="N/A">
                <a class="huninn" id="NavHome" href="Home.php"><span class="stretch">Home</span></a>
            </div>
            <div>
                <a class="huninn" id="Ben" href="Recommended.html"><span class="stretch">Chinese</span></a>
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
    <div class="login_check">
        <?php output_username() ?>
    </div>
    <div class="forms">
        <div class="innerform">
            <div>
                <div>
                    <h3 class="sofia">Login</h3>
                </div>

                <div>
                    <form id="LogInForm" action="../includes/login/login-inc.php" method="post">

                        <div>
                            <input class="huninn" type="text" name="username" placeholder="Username" >
                        </div>

                        <div>
                            <input class="huninn" type="password" name="pwd" placeholder="Password" >
                        </div>

                        <div id="LogInButton">
                            <button class="huninn">Login</button>
                        </div>

                    </form>
                </div>

                <div>
                    <?php
                    check_login_errors();
                    ?>
                </div>
            </div>
        </div>
    
        <div class="innerform">
            <div>
                <h3 class="sofia">Signup</h3>
            </div>
            
            <div>
                <form action="../includes/Signup/signup-inc.php" method="post">

                    <div>
                        <?php check_signup_data(); ?>
                    </div>
    
                    <div>
                        <button class="huninn">Signup</button>
                    </div>

                </form>
            </div>
        <div>
                <?php 
                check_signup_errors();
                ?>
            </div>
        </div>

        <div class="innerform">
            <div>
                <h3 class="sofia">Logout</h3>

                <form action="../includes/login/logout-inc.php" method="post">
                    <div id="LogOutButton">
                        <button class="huninn" id="logout">Logout</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</body>
</html>
