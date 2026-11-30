<?php
require_once '../includes/config.php';
require_once '../includes/dbh-inc.php';
require_once '../includes/main/randh_model-inc.php';
require_once '../includes/main/randh_contr-inc.php';
require_once '../includes/login/login_view-inc.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Course key => table name. This whitelist is the only place table names
   come from, so nothing user-supplied is ever put into a query. */
const MED_TABLES = [
    'main'  => 'chand_main',
    'side'  => 'chand_side',
    'drink' => 'chand_drink',
];
const MED_LABELS = [
    'main'  => 'Main',
    'side'  => 'Side',
    'drink' => 'Drink',
];

function med_e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* fullRandomizer() already runs htmlspecialchars() on everything it stores in
   the session, so decode here; med_card() escapes once on output. Without
   this, names like Za'atar Salmon would show as Za&#039;atar Salmon. */
function med_plain($value): string
{
    return htmlspecialchars_decode((string) $value, ENT_QUOTES);
}

/* This user's saved Mediterranean dishes: [list for display, lookup set]. */
function med_load_favorites(PDO $pdo, $userId): array
{
    $favorites = [];
    $favSet = [];
    if (!$userId) {
        return [$favorites, $favSet];
    }
    foreach (MED_TABLES as $course => $table) {
        $stmt = $pdo->prepare(
            "SELECT d.id, d.food_name, d.description, d.image, d.link
             FROM favorites f
             JOIN `$table` d ON d.id = f.dish_id
             WHERE f.user_id = :uid AND f.courseType = :ct
             ORDER BY f.created_at DESC"
        );
        $stmt->execute([':uid' => $userId, ':ct' => $table]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $favorites[] = [
                'course' => $course,
                'id'     => $row['id'],
                'name'   => $row['food_name'],
                'desc'   => $row['description'],
                'link'   => $row['link'],
                'pic'    => $row['image'],
            ];
            $favSet[$course . ':' . $row['id']] = true;
        }
    }
    return [$favorites, $favSet];
}

/* One dish card. $isFav decides whether the button adds or removes. */
function med_card(array $dish, string $course, bool $isFav, bool $loggedIn): void
{
    ?>
    <article class="DishCard">
        <div class="CardImage">
            <img src="<?= med_e($dish['pic']) ?>" alt="<?= med_e($dish['name']) ?>" loading="lazy">
        </div>
        <div class="CardTitle">
            <span class="Category"><?= med_e(MED_LABELS[$course]) ?></span>
            <h2 class="chewy"><?= med_e($dish['name']) ?></h2>
        </div>
        <div class="CardText">
            <p class="huninn"><?= med_e($dish['desc']) ?></p>
        </div>
        <div class="CardActions">
            <a class="RecipeLink huninn" href="<?= med_e($dish['link']) ?>" target="_blank" rel="noopener">Recipe</a>
            <form method="post" action="Mediterranean.php" class="FavForm"
                  data-course="<?= med_e($course) ?>" data-dish="<?= (int) $dish['id'] ?>">
                <input type="hidden" name="csrf" value="<?= med_e($_SESSION['med_csrf']) ?>">
                <input type="hidden" name="course" value="<?= med_e($course) ?>">
                <input type="hidden" name="dish_id" value="<?= (int) $dish['id'] ?>">
                <input type="hidden" name="fav_action" value="<?= $isFav ? 'remove' : 'add' ?>">
                <button type="submit" class="FavButton huninn<?= $isFav ? ' is-favorited' : '' ?>"
                        <?= $loggedIn ? '' : 'title="Log in to save favorites"' ?>>
                    <?= $isFav ? '&#9829; Remove' : '&#9825; Favorite' ?>
                </button>
            </form>
        </div>
    </article>
    <?php
}

/* The inside of the "My Favorites" section, returned as a string so the page
   and the JavaScript (via JSON) share exactly the same markup. */
function med_favorites_html(array $favorites, $userId): string
{
    ob_start();
    if (!$userId) {
        echo '<p class="EmptyNote huninn"><a href="Signup.php">Log in</a> to save your favorite dishes.</p>';
    } elseif (!$favorites) {
        echo '<p class="EmptyNote huninn">No favorites yet. Tap &#9825; Favorite on a dish to save it here.</p>';
    } else {
        echo '<div class="FavGrid">';
        foreach ($favorites as $fav) {
            med_card($fav, $fav['course'], true, true);
        }
        echo '</div>';
    }
    return (string) ob_get_clean();
}

$userId = $_SESSION['user_id'] ?? null;

/* CSRF token: every favorite form carries it and the handler checks it. */
if (empty($_SESSION['med_csrf'])) {
    $_SESSION['med_csrf'] = bin2hex(random_bytes(32));
}

/* ---------- Add / remove a favorite (runs before the randomizer so the
   current meal is not re-rolled). Answers JSON to the JavaScript (fetch)
   and falls back to a redirect for plain form posts. ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fav_action'])) {
    $isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    $course = is_string($_POST['course'] ?? null) ? $_POST['course'] : '';
    $action = is_string($_POST['fav_action'] ?? null) ? $_POST['fav_action'] : '';
    $token  = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    $dishId = filter_var($_POST['dish_id'] ?? null, FILTER_VALIDATE_INT);

    $result = ['error', 'Something went wrong. Please try again.'];

    if (!hash_equals($_SESSION['med_csrf'], $token)) {
        $result = ['error', 'Your session expired. Please refresh the page and try again.'];
    } elseif (!$userId) {
        $result = ['error', 'Please log in to save favorites.'];
    } elseif (isset(MED_TABLES[$course]) && $dishId && in_array($action, ['add', 'remove'], true)) {
        $table = MED_TABLES[$course];
        try {
            $check = $pdo->prepare("SELECT id FROM `$table` WHERE id = :id");
            $check->execute([':id' => $dishId]);

            if (!$check->fetch()) {
                $result = ['error', 'That dish could not be found.'];
            } elseif ($action === 'add') {
                $exists = $pdo->prepare(
                    "SELECT id FROM favorites WHERE user_id = :u AND dish_id = :d AND courseType = :c"
                );
                $exists->execute([':u' => $userId, ':d' => $dishId, ':c' => $table]);

                if ($exists->fetch()) {
                    $result = ['error', 'That dish is already in your favorites.'];
                } else {
                    $who = $pdo->prepare("SELECT username FROM users WHERE id = :u");
                    $who->execute([':u' => $userId]);
                    $username = $who->fetchColumn();

                    $insert = $pdo->prepare(
                        "INSERT INTO favorites (username, dish_id, courseType, user_id)
                         VALUES (:n, :d, :c, :u)"
                    );
                    $insert->execute([':n' => $username, ':d' => $dishId, ':c' => $table, ':u' => $userId]);
                    $result = ['success', 'Added to your favorites!'];
                }
            } else {
                $delete = $pdo->prepare(
                    "DELETE FROM favorites WHERE user_id = :u AND dish_id = :d AND courseType = :c"
                );
                $delete->execute([':u' => $userId, ':d' => $dishId, ':c' => $table]);
                $result = ['success', 'Removed from your favorites.'];
            }
        } catch (PDOException $e) {
            $result = ['error', 'Could not update favorites right now.'];
        }
    }

    if ($isAjax) {
        try {
            [$favorites, $favSet] = med_load_favorites($pdo, $userId);
        } catch (PDOException $e) {
            $favorites = [];
            $favSet = [];
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok'            => $result[0] === 'success',
            'type'          => $result[0],
            'message'       => $result[1],
            'course'        => $course,
            'dishId'        => $dishId,
            'isFav'         => isset($favSet[$course . ':' . $dishId]),
            'count'         => count($favorites),
            'favoritesHtml' => med_favorites_html($favorites, $userId),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $_SESSION['med_flash'] = $result;
    header('Location: Mediterranean.php');
    exit;
}

/* ---------- Pick today's meal ---------- */
/* The session remembers the last meal picked on ANY cuisine page. If it came
   from another cuisine (e.g. Vietnamese), drop it so a Mediterranean meal is
   picked instead. */
$stored = $_SESSION['stored_rand_data'] ?? null;
if ($stored && (
    ($stored['mainTable'] ?? '')  !== 'chand_main' ||
    ($stored['sideTable'] ?? '')  !== 'chand_side' ||
    ($stored['drinkTable'] ?? '') !== 'chand_drink'
)) {
    unset($_SESSION['stored_rand_data']);
}

fullRandomizer($pdo, "chand_main", "chand_side", "chand_drink", "Mediterranean.php");
$rand = $_SESSION['stored_rand_data'];

$dishes = [
    'main' => [
        'id'   => $rand['mainID'],
        'name' => med_plain($rand['mainCourse']),
        'desc' => med_plain($rand['mainDesc']),
        'link' => med_plain($rand['mainLink']),
        'pic'  => med_plain($rand['mainPic']),
    ],
    'side' => [
        'id'   => $rand['sideID'],
        'name' => med_plain($rand['side']),
        'desc' => med_plain($rand['sideDesc']),
        'link' => med_plain($rand['sideLink']),
        'pic'  => med_plain($rand['sidePic']),
    ],
    'drink' => [
        'id'   => $rand['drinkID'],
        'name' => med_plain($rand['drink']),
        'desc' => med_plain($rand['drinkDesc']),
        'link' => med_plain($rand['drinkLink']),
        'pic'  => med_plain($rand['drinkPic']),
    ],
];

[$favorites, $favSet] = med_load_favorites($pdo, $userId);

$flash = $_SESSION['med_flash'] ?? null;
unset($_SESSION['med_flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediterranean | SnapGredients</title>

    <!--STYLESHEETS-->
    <link href="../Styling/topnav.css" rel="stylesheet">
    <link href="../Styling/Fonts.css" rel="stylesheet">
    <link href="../Styling/Mediterranean.css" rel="stylesheet">
    <!--END STYLESHEETS-->
    <script src="../JavaScript/Mediterranean.js" defer></script>

    <!--FONTS-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Huninn&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Sofia" rel="stylesheet">
    <!--END FONTS-->
</head>
<body>
    <?php output_username() ?>
    <header>
        <nav class="TopNav" aria-label="Main navigation">
            <div><img src="../Images/logo.png" width="50%"></div>
            <div><h1 class="sofia">SnapGredients</h1></div>
            <div>
                <a class="huninn" id="NavHome" href="Home.php"><span class="stretch">Home</span></a>
            </div>
            <div>
                <a class="huninn" id="Ben" href="chinese.html"><span class="stretch">Chinese</span></a>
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

    <main class="MedPage">
        <h1 class="sofia">Mediterranean</h1>
        <p class="huninn">Cuisines from Southern Europe to the Western tip of Asia.</p>

        <div id="noticeArea" role="status" aria-live="polite">
            <?php if ($flash): ?>
                <p class="Notice <?= $flash[0] === 'success' ? 'success' : 'error' ?>"><?= med_e($flash[1]) ?></p>
            <?php endif; ?>
        </div>

        <section class="CardContainer" aria-label="Your Mediterranean meal">
            <?php foreach ($dishes as $course => $dish): ?>
                <?php med_card($dish, $course, isset($favSet[$course . ':' . $dish['id']]), (bool) $userId); ?>
            <?php endforeach; ?>

            <div class="Controls">
                <form action="Mediterranean.php" method="post">
                    <button type="submit" class="PrimaryButton huninn">Randomize All</button>
                </form>
            </div>
        </section>

        <section class="Favorites" id="favorites" aria-label="Your favorite Mediterranean dishes">
            <h2 class="FavoritesHeader sofia">My Favorites<?php if ($userId): ?> (<span id="favCount"><?= count($favorites) ?></span>)<?php endif; ?></h2>
            <div id="favoritesBody">
                <?= med_favorites_html($favorites, $userId) ?>
            </div>
        </section>
    </main>

    <footer class="MedFooter">
        <p class="huninn">SnapGredients &middot; Mediterranean recipes link to their original sources.</p>
    </footer>
</body>
</html>
