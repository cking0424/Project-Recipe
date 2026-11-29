<?php

declare(strict_types=1);

function check_signup_errors() {
    if (isset($_SESSION['errors_signup'])) {
        $errors = $_SESSION['errors_signup'];

        foreach ($errors as $error) {
            echo '<p class="form-error huninn">' . $error . '</p>';
        }
        if (count($errors) == 2) {
            echo '<p>&#8203</p>';
        } else if (count($errors) == 1) {
            echo '<p>&#8203</p>';
            echo '<p>&#8203</p>';
        }

        unset($_SESSION['errors_signup']);
    } else if (isset($_GET["signup"]) && $_GET["signup"] === "success") {
        echo '<p class="form-success huninn">Signup success!</p>';
    } else {
        echo '<p>&#8203</p>';
        echo '<p>&#8203</p>';
        echo '<p>&#8203</p>';

    }
}
function check_signup_data() {
    
    
    if (isset($_SESSION["signup_data"]["username"]) && !isset($_SESSION["errors_signup"]["username_taken"])) {
        echo '<div>';
        echo '<input class="huninn" type="text" name="username" placeholder="Username" value="'.$_SESSION["signup_data"]["username"].'">';
        echo '</div>';
        
    } else {
        echo '<div>';
        echo '<input class="huninn" type="text" name="username" placeholder="Username">';
        echo '</div>';
    }
    
    echo '<div>';
    echo '<input class="huninn" type="password" name="pwd" placeholder="Password">';
    echo '</div>';

    if (isset($_SESSION["signup_data"]["email"]) && !isset($_SESSION["errors_signup"]["email_used"]) && !isset($_SESSION["errors_signup"]["invalid_email"])) {
        echo '<div>';
        echo '<input class="huninn" type="text" name="email" placeholder="E-Mail" value="'.$_SESSION["signup_data"]["email"].'">';
        echo '</div>';
        
    } else {
        echo '<div>';
        echo '<input class="huninn" type="text" name="email" placeholder="E-Mail">';
        echo '</div>';
    }
}
