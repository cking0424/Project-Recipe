<?php

declare(strict_types=1);

function render_favorites(object $pdo) {

if (isset($_SESSION['user_id'])) {
    $length = count($_SESSION['user_favorites']);
    

    for ($i = 0; $i < $length; $i++) {

        $dish_id = $_SESSION['user_favorites'][$i]['dish_id'];
        $tableName = $_SESSION['user_favorites'][$i]['courseType'];

        $result = get_favorite_dish($pdo, $dish_id, $tableName);

        echo '<div>
            <div class="container">
                <h4 class="chewy"><b>' . $result['food_name'] . '</b></h4>
                <a class="huninn" href="' . $result['link'] . '">Link</a>

                <form class="huninn" class="Remove" action="../includes/main/rem-inc.php" method="post">
                    <input type="hidden" name="rem" value="' . $result['id'] . '">
                    <button class="huninn" id="Remove" name="Remove_Item" value="' . $tableName . '">Remove</button><br>
                </form>
                <p class="huninn">' . $result['description'] . '</p>
            </div>
        </div>';


    }
}
    

    

}

#DO NOT USE OBSOLETE FUNCTION
function render_fav_table(object $pdo) {

    $length = count($_SESSION['user_favorites']);
    

    for ($i = 0; $i < $length; $i++) {
        echo '<br>';
        echo 'loop: ' . $i;
        echo '<br>';

        echo $dish_id = $_SESSION['user_favorites'][$i]['dish_id'];
        echo $tableName = $_SESSION['user_favorites'][$i]['courseType'];

        echo gettype($dish_id);
        echo gettype($tableName);

        $result = get_favorite_dish($pdo, $dish_id, $tableName);
        
        echo $result['food_name'];
        echo '<br>';
        echo "Success";


    }

    
}

function check_favorite_errors() {
    if (isset($_SESSION["errors_favorite"])) {
        $errors = $_SESSION["errors_favorite"];

        foreach ($errors as $error) {
            echo '<p class="favorite-error huninn">' . $error . '</p>';
        }

        unset($_SESSION['errors_favorite']);
    } else if (isset($_GET["favorite"]) && $_GET["favorite"] === "success") {
        echo '<p class="favorite-success huninn">&#10084 Favorited!</p>';
    } else if (isset($_GET["remove"]) && $_GET["remove"] === "success") {
        echo '<p class="favorite-error huninn">Favorite Removed!</p>';
    } else {
        echo '<p>&#8203</p>';
    }
}



function render_fav_already() {
    if (isset($_SESSION['already_favorited'])) {
        echo $_SESSION['already_favorited'];
    } else {
        echo 'Favorite';
    }

}
