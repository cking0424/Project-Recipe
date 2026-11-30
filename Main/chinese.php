<?php
    require_once '../includes/config.php';
    require_once '../includes/dbh-inc.php';
    require_once '../includes/main/randh_model-inc.php';
    require_once '../includes/main/randh_contr-inc.php';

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
    <link href="../Styling/website.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="../Styling/chinese.css" rel="stylesheet">
</head>
<body>
    <header>

          <div class="TopNav">
            <div><img src="wow"></div>
            <div><h1>DinnerSlots</h1></div>
            <div>
                <a id="NavHome" href="Website Recipe Transcriber.php">Home</a>
            </div>
            <div>
                <a id="Ben" href="chinese.php">Chinese</a>
            </div>
            <div>
                <a id="Chand" href="myrecipe.html">Mediterranean</a>
            </div>
            <div>
                <a id="Max" href="vietnameseFood.php">Vietnamese</a>
            </div>
            <div>
                <a id="Sydney" href="Contact_Page.html">American</a>
            </div>
        </div>

    </header>
    <br>

    <main>
    <h1>Recommended Dinner</h1>
    <p>Try one of these chinese food ideas</p>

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
        <button id="generate">Generate</button>
    </form>
    </main>
</body>
</html>
