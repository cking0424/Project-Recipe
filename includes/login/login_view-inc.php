<?php

declare(strict_types=1);

function output_username() {
    if (isset($_SESSION["user_id"])) {
        echo '<p class="login_status">You are logged in as ' . $_SESSION["user_username"] . '</p>';
    } else {
        echo '<p class="login_status huninn">You are not logged in</p>';
    }
}

function check_login_errors() {
    if (isset($_SESSION["errors_login"])) {
        $errors = $_SESSION["errors_login"];

        if (count($errors) == 2) {
            echo '<p class="form-error huninn">' . $errors['empty_input'] . '</p>';
        } else {
            echo '<p class="form-error huninn">' . $errors['login_incorrect'] . '</p>';
        }

        unset($_SESSION['errors_login']);
    } else if (isset($_GET["login"]) && $_GET["login"] === "success") {

        echo '<p class="form-success huninn">Login success!</p>';
    } else {
        echo '<p>&#8203</p>';
    }
}

