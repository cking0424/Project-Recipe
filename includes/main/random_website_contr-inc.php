<?php

function redirect_random() {
        $random_num = rand(1,4);
        

        switch ($random_num) {
            case '1':
                header("Location: ../../Main/chinese.html");
                break;
            case '2':
                header("Location: ../../Main/Mediterranean.html");
                break;
            case '3':
                header("Location: ../../Main/myrecipe.html");
                break;
            case '4':
                header("Location: ../../Main/vietnameseFood.php");
                break;
            default:
                header("Location: ../../Main/Home.php");
                break;
        }
}