<?php
    require_once '../includes/config.php';
    require_once '../includes/dbh-inc.php';
    require_once '../includes/main/randh_model-inc.php';
    require_once '../includes/main/randh_contr-inc.php';
    require_once '../includes/login/login_view-inc.php';

    if (isset($_SESSION['stored_rand_data'])
        && $_SESSION['stored_rand_data']['mainTable'] !== 'ben_appetizer') {
        unset($_SESSION['stored_rand_data']);
    }

    // Generate button is pressed (POST) or when nothing is saved yet.
    fullRandomizer($pdo, "ben_appetizer", "ben_entree", "ben_dessert", "chinese.php");

    $dish = $_SESSION['stored_rand_data'];

    // "https://thewoksoflife.com/mango-pudding/" -> "thewoksoflife.com"
    function source_name(string $link): string {
        $host = parse_url(htmlspecialchars_decode($link), PHP_URL_HOST);
        return $host ? htmlspecialchars(preg_replace('/^www\./', '', $host)) : 'recipe';
    }

    $cards = [
        ['id' => 'card-Appetizer', 'label' => 'Appetizer',
         'name' => $dish['mainCourse'], 'desc' => $dish['mainDesc'],
         'link' => $dish['mainLink'],   'pic'  => $dish['mainPic']],
        ['id' => 'card-Entree', 'label' => 'Entree',
         'name' => $dish['side'],     'desc' => $dish['sideDesc'],
         'link' => $dish['sideLink'], 'pic'  => $dish['sidePic']],
        ['id' => 'card-Dessert', 'label' => 'Dessert',
         'name' => $dish['drink'],     'desc' => $dish['drinkDesc'],
         'link' => $dish['drinkLink'], 'pic'  => $dish['drinkPic']],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Recipes | Recipe Transcriber</title>
    <link href="../Styling/topnav.css" rel="stylesheet">
    <link href="../Styling/Fonts.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Huninn&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Sofia" rel="stylesheet">
    <link href="../Styling/chinese.css" rel="stylesheet">
</head>
<body>
    <?php output_username() ?>
    <header>
        <nav class="TopNav" aria-label="Main navigation">
            <div><img src="../Images/logo.png" width="50%"></div>
            <div><h1 class="sofia">DinnerSlots</h1></div>
            <div>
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
                <a class="huninn" id="Sydney" href="myrecipe.html"><span class="stretch">American</span></a>
            </div>
            <div>
                <a class="huninn" id="Sign" href="Signup.php"><span class="stretch2">Signup/Login</span></a>
            </div>
        </nav>
    </header>
    <br>

    <main>
    <h1 class="sofia">Recommended Dinner</h1>
    <p class="huninn">Try one of these chinese food ideas</p>

    <section class="Information RecipeGrid" aria-label="Recommended recipe ideas">
        <?php foreach ($cards as $card): ?>
        <article class="RecipeCard" id="<?= $card['id'] ?>">
            <div class="CardImage"<?= $card['pic'] === '' ? ' style="height: 240px;"' : '' ?>>
                <?php if ($card['pic'] !== ''): ?>
                <img src="<?= $card['pic'] ?>" alt="<?= $card['name'] ?>">
                <?php endif; ?>
                <a class="PhotoSource" href="<?= $card['link'] ?>" target="_blank" rel="noopener">Source: <?= source_name($card['link']) ?></a>
            </div>
            <div class="CardTitle"><span class="Category"><?= $card['label'] ?></span><h2><?= $card['name'] ?></h2></div>
            <div class="CardText"><p><?= $card['desc'] ?></p></div>
        </article>
        <?php endforeach; ?>
    </section>

    <!-- Submitting back to this page makes fullRandomizer() pick new dishes -->
    <form action="chinese.php" method="post">
        <button id="generate" class="huninn">Generate</button>
    </form>
    </main>
</body>
</html>
