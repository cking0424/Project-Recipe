<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        require_once 'random_website_contr-inc.php';

        redirect_random();

    } catch (PDOException $e) {
        die("Switch FAILED: " . $e->getMessage());
    }
} else {
    header("Location: ../../Main/Home.php");
    die();
}