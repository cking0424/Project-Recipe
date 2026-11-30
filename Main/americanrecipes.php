<?php
    require_once '../includes/config.php';
    require_once '../includes/login/login_view-inc.php';

  
    $recipes = [
        'Mains' => [
            [
                'id' => 'cajun-steak-bites',
                'name' => 'Cajun Butter Steak Bites',
                'image' => '../Images/american/steakbites.jpg',
                'credit' => 'Garlic & Herb Steak Bites with Mashed Potatoes - Simply by Maha (TikTok)',
                'time' => '45 min',
                'serves' => '2-3',
                'ingredients' => [
                    '2 steaks (sirloin or NY strip), cut into 1-inch cubes',
                    '1 tbsp Worcestershire sauce and 1 tsp steak seasoning',
                    '1-2 tbsp avocado oil',
                    'Cajun butter: 4 tbsp softened butter, 2 tsp minced garlic, 1/2 tsp Cajun seasoning, 1 tsp parsley, 1 tsp lemon juice, 1/2 tsp Dijon mustard',
                    'Mashed potatoes: 2 large Yukon Gold potatoes, 1/2 cup heavy cream, 2 tbsp sour cream, 1/4 cup Parmesan, salt and pepper',
                    '1 bunch asparagus, a squeeze of lemon and some Parmesan',
                ],
                'steps' => [
                    'Mix all the Cajun butter ingredients in a small bowl.',
                    'Peel and cube the potatoes, boil 15-20 minutes until soft, then mash with the cream, sour cream, Parmesan, salt and pepper.',
                    'Toss the steak cubes with the Worcestershire sauce and steak seasoning.',
                    'Heat the oil in a skillet over medium-high heat. Sear the steak in a single layer 1-2 minutes per side.',
                    'Turn the heat down, add 2 tbsp of the Cajun butter, and toss for 1 more minute. Set the steak aside.',
                    'Cook the asparagus in the same pan 4-6 minutes, then add lemon and Parmesan.',
                    'Spoon the mashed potatoes into a bowl, top with the steak bites, and serve the asparagus on the side.',
                ],
            ],
            [
                'id' => 'croissant-smash-burgers',
                'name' => 'Croissant Smash Burgers',
                'image' => '../Images/american/croissantburger.jpg',
                'credit' => 'Recipe By Me (TikTok)',
                'time' => '50 min',
                'serves' => '4-6',
                'ingredients' => [
                    '1 1/2 lb ground beef (80/20)',
                    '4-6 large croissants',
                    'American or sharp cheddar cheese slices',
                    'Lettuce and sliced tomato',
                    '2 white onions, diced, plus 2 tbsp butter',
                    'Burger sauce: 1 cup mayo, 1/4 cup ketchup, 1/4 cup chopped pickles, 1 tbsp yellow mustard',
                    '1/4 cup melted butter with 1 tsp garlic powder (for the croissants)',
                ],
                'steps' => [
                    'Cook the onions in butter with a pinch of sugar and salt over medium-low heat for 20-30 minutes, until golden.',
                    'Mix the burger sauce, adding a spoonful of the onions.',
                    'Split the croissants, brush with garlic butter, and toast cut-side down in a skillet.',
                    'Roll the beef into balls, place on a very hot skillet, and smash flat. Season with salt and pepper.',
                    'Cook 2 minutes, flip, add cheese, and cook until the beef reaches 160&deg;F.',
                    'Build: sauce, lettuce, tomato, cheesy patty, onions.',
                ],
            ],
            [
                'id' => 'chicken-alfredo',
                'name' => 'Chicken Fettuccine Alfredo',
                'image' => '../Images/american/alfredo.jpg',
                'credit' => 'Homemade Chicken Fettuccine Alfredo Pasta (TikTok)',
                'time' => '35 min',
                'serves' => '4',
                'ingredients' => [
                    '12 oz fettuccine',
                    '2 chicken breasts',
                    '1 tsp paprika, 1 tsp garlic powder, 1/2 tsp onion powder, salt and pepper',
                    '1 tbsp olive oil',
                    '2 tbsp butter and 3-4 garlic cloves, minced',
                    '1 cup heavy cream',
                    '3/4-1 cup grated Parmesan',
                    '1 tsp Italian seasoning and a pinch of chili flakes',
                ],
                'steps' => [
                    'Cook the fettuccine in salted water. Save 1/2 cup pasta water, then drain.',
                    'Season the chicken and cook in olive oil 5-7 minutes per side, until it reaches 165&deg;F. Rest 5 minutes, then slice.',
                    'In the same pan, melt the butter and cook the garlic for 30 seconds.',
                    'Add the cream and simmer 2-3 minutes. Stir in the Italian seasoning, chili flakes, salt and pepper.',
                    'On low heat, stir in the Parmesan until smooth.',
                    'Toss in the pasta (add pasta water if it is too thick) and top with the chicken.',
                ],
            ],
            [
                'id' => 'hot-honey-pizza',
                'name' => 'Hot Honey Pepperoni Pizza',
                'image' => '../Images/american/hothoneypizza.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '35-45 min',
                'serves' => '1 pizza',
                'ingredients' => [
                    '1 pizza dough',
                    '6 oz tomato basil marinara',
                    '1 1/2-2 cups shredded mozzarella and 1/4 cup Parmesan',
                    '1 tsp dried oregano',
                    '3 oz sliced pepperoni',
                    '1 tsp oil for the crust',
                    '1/3 cup ricotta, hot honey and chopped parsley',
                ],
                'steps' => [
                    'Heat the oven to 425&deg;F. Stretch the dough onto a pizza pan or baking sheet.',
                    'Spread the marinara, leaving a small border. Add the mozzarella, Parmesan, oregano and pepperoni.',
                    'Brush the crust with oil and bake 20-25 minutes, until bubbly and golden.',
                    'Cool a few minutes, then add spoonfuls of ricotta, a drizzle of hot honey and parsley.',
                ],
            ],
            [
                'id' => 'grilled-cheese-tomato-soup',
                'name' => 'Grilled Cheese and Tomato Soup',
                'image' => '../Images/american/grilledcheese.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '20-30 min',
                'serves' => '1 sandwich + soup for 3-4',
                'ingredients' => [
                    'Sandwich: 2 slices sourdough, 2 tbsp softened butter, 1 minced garlic clove, 1 tsp parsley, 1 tbsp Parmesan',
                    '2 slices cheddar and 2 slices mozzarella or provolone',
                    'Soup: 1 can (28 oz) crushed tomatoes, 1 cup broth, 1/2 cup heavy cream',
                    '1 tbsp butter, 2 garlic cloves, 1/2 small onion (diced)',
                    'Salt, pepper and basil',
                ],
                'steps' => [
                    'Soup: melt the butter and cook the onion and garlic until soft.',
                    'Add the tomatoes and broth and simmer 10-15 minutes. Blend smooth, then stir in the cream and season.',
                    'Sandwich: mix the butter, garlic, parsley and Parmesan, and spread it on the outside of both bread slices.',
                    'Put the cheeses in the middle and cook over medium-low heat 3-5 minutes per side, until golden and melty.',
                    'Serve hot with the soup for dipping.',
                ],
            ],
        ],
        'Sides' => [
            [
                'id' => 'potato-wedges',
                'name' => 'Crispy Potato Wedges',
                'image' => '../Images/american/potatowedges.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '55 min',
                'serves' => '4',
                'ingredients' => [
                    '4 large russet potatoes',
                    '3 tbsp olive oil',
                    '1 tsp paprika and 1 tsp garlic powder',
                    '1/2 tsp each onion powder, salt and pepper',
                    'Optional: 1/4 cup Parmesan',
                ],
                'steps' => [
                    'Heat the oven to 425&deg;F. Wash the potatoes and cut each into 8 wedges.',
                    'Soak in cold water 15-20 minutes, then drain and dry really well.',
                    'Toss with the oil and seasonings and spread out in one layer on a baking sheet.',
                    'Bake 35-40 minutes, flipping halfway, until crispy. Add Parmesan if you like.',
                ],
            ],
            [
                'id' => 'french-fries',
                'name' => 'Crispy French Fries',
                'image' => '../Images/american/fries.jpg',
                'credit' => 'DinnerSlots simplified recipe',
                'time' => '50 min',
                'serves' => '4',
                'ingredients' => [
                    '4 russet potatoes',
                    '2 tbsp vegetable oil',
                    '1 tsp salt',
                    'Chopped parsley (optional)',
                    'Ketchup for dipping',
                ],
                'steps' => [
                    'Heat the oven to 425&deg;F. Peel (or don&#039;t) and cut the potatoes into thin sticks.',
                    'Soak in cold water 30 minutes, then dry them completely so they crisp up.',
                    'Toss with oil and spread out on a baking sheet without crowding.',
                    'Bake 25-30 minutes, flipping halfway, until golden. Toss with salt and parsley and serve with ketchup.',
                ],
            ],
            [
                'id' => 'garlic-breadsticks',
                'name' => 'Garlic Butter Breadsticks',
                'image' => '../Images/american/breadsticks.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '1 hr 35 min',
                'serves' => '12 breadsticks',
                'ingredients' => [
                    '3 cups all-purpose flour',
                    '1 cup warm water and 2 1/4 tsp instant yeast',
                    '1 tbsp sugar, 1 tsp salt, 2 tbsp olive oil',
                    '4 tbsp melted butter and 2 minced garlic cloves',
                    '1 tsp Italian seasoning; Parmesan (optional)',
                ],
                'steps' => [
                    'Mix the flour, yeast, sugar and salt, then add the warm water and oil.',
                    'Knead 8-10 minutes until smooth. Cover and let rise about 1 hour, until doubled.',
                    'Cut into 12 pieces, shape into sticks, and rest 15 minutes. Heat the oven to 400&deg;F.',
                    'Bake 12-15 minutes until golden. Brush with the garlic butter and Italian seasoning while warm.',
                ],
            ],
            [
                'id' => 'caesar-salad',
                'name' => 'Caesar Salad',
                'image' => '../Images/american/caesarsalad.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '15 min',
                'serves' => '4',
                'ingredients' => [
                    '2 romaine hearts, chopped',
                    '1 cup croutons and 1/2 cup shaved Parmesan',
                    'Dressing: 1/3 cup mayo, 1 tbsp lemon juice, 1 tsp Dijon, 1 tsp Worcestershire, 1 minced garlic clove, black pepper',
                    '2-3 tbsp water to thin the dressing',
                ],
                'steps' => [
                    'Wash, dry and chop the romaine.',
                    'Whisk the dressing ingredients together and thin with a little water.',
                    'Toss the lettuce with the dressing. Add croutons and Parmesan right before serving.',
                ],
            ],
            [
                'id' => 'baked-mac-and-cheese',
                'name' => 'Baked Mac and Cheese',
                'image' => '../Images/american/macandcheese.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '45-60 min',
                'serves' => '8',
                'ingredients' => [
                    '1 lb elbow macaroni',
                    '4 tbsp butter and 1/4 cup flour',
                    '3 cups whole milk and 1 cup heavy cream',
                    '2 cups cheddar, 2 cups Colby Jack, 1 cup mozzarella (all shredded)',
                    '1 tsp garlic powder, 1 tsp paprika, salt and pepper',
                ],
                'steps' => [
                    'Heat the oven to 350&deg;F. Boil the macaroni until just under al dente, then drain.',
                    'Melt the butter, whisk in the flour and cook 1-2 minutes.',
                    'Slowly whisk in the milk and cream until smooth, then add the seasonings.',
                    'On low heat, stir in most of the cheese until melted, then fold in the macaroni.',
                    'Pour into a greased baking dish, top with the rest of the cheese, and bake 20-25 minutes until golden and bubbly.',
                ],
            ],
        ],
        'Drinks' => [
            [
                'id' => 'strawberry-milkshake',
                'name' => 'Strawberry Milkshake',
                'image' => '../Images/american/strawberryshake.jpg',
                'credit' => 'Milkshake Irresistível de Morango - Mr. Cook (TikTok)',
                'time' => '5 min',
                'serves' => '1-2',
                'ingredients' => [
                    '1 1/2 cups strawberries (fresh or frozen)',
                    '3/4 cup milk',
                    '3-4 scoops vanilla ice cream',
                    'Whipped cream for the top',
                ],
                'steps' => [
                    'Blend the strawberries, milk and ice cream for 30-60 seconds, until smooth.',
                    'Add another scoop of ice cream if you want it thicker.',
                    'Pour into a tall glass and top with whipped cream and a strawberry.',
                ],
            ],
            [
                'id' => 'sugar-cookie-latte',
                'name' => 'Sugar Cookie Iced Latte',
                'image' => '../Images/american/sugarcookielatte.jpg',
                'credit' => 'Sugar Cookie Creamer and Cold Foam - Foodtalk (TikTok)',
                'time' => '5 min',
                'serves' => '1',
                'ingredients' => [
                    '2 tsp instant espresso',
                    '1 tsp brown sugar',
                    '1/4 cup hot water',
                    '1/2-1 tbsp vanilla syrup',
                    '1/2 tbsp softened butter and a pinch of salt',
                    '1/2-3/4 cup milk',
                    'Ice',
                    'Optional: sprinkles and vanilla cold foam',
                ],
                'steps' => [
                    'Stir the espresso and brown sugar into the hot water until dissolved.',
                    'Stir (or froth) in the vanilla syrup, salt and butter.',
                    'Fill a glass with ice and milk, then pour the espresso over the top.',
                    'Stir well. For the full look, rim the glass with frosting and sprinkles and top with vanilla cold foam.',
                ],
            ],
            [
                'id' => 'strawberry-acai-lemonade',
                'name' => 'Strawberry Açaí Lemonade',
                'image' => '../Images/american/acailemonade.jpg',
                'credit' => 'Copycat of the Starbucks Strawberry Açaí Lemonade Refresher',
                'time' => '10 min',
                'serves' => '2',
                'ingredients' => [
                    '1 cup white grape juice',
                    '1/2 cup strawberries',
                    '1-2 tsp açaí powder',
                    '1 cup lemonade',
                    '1-2 tbsp strawberry syrup',
                    '2 tbsp freeze-dried strawberries',
                    'Ice',
                ],
                'steps' => [
                    'Blend the grape juice, strawberries and açaí powder for 30-45 seconds.',
                    'Strain out the seeds, then stir in the lemonade and strawberry syrup.',
                    'Pour over ice and freeze-dried strawberries.',
                ],
            ],
            [
                'id' => 'shirley-temple',
                'name' => 'Shirley Temple',
                'image' => '../Images/american/shirleytemple.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '5 min',
                'serves' => '1',
                'ingredients' => [
                    '1 cup Sprite or 7UP',
                    '1-2 tbsp grenadine',
                    'Ice',
                    '2 maraschino cherries and a lime wedge',
                ],
                'steps' => [
                    'Fill a glass three-quarters full with ice.',
                    'Pour in the soda, then the grenadine. Stir gently or leave it layered.',
                    'Squeeze in a little lime and garnish with the cherries and lime wedge.',
                ],
            ],
            [
                'id' => 'coke-float',
                'name' => 'Coke Float',
                'image' => '../Images/american/cokefloat.jpg',
                'credit' => 'From Sydney&#039;s recipe collection',
                'time' => '5 min',
                'serves' => '1',
                'ingredients' => [
                    '1 cup chilled Coca-Cola',
                    '2 scoops vanilla ice cream',
                    'Optional: whipped cream and a maraschino cherry',
                ],
                'steps' => [
                    'Put the ice cream scoops in a tall chilled glass.',
                    'Slowly pour the Coke over the ice cream, pausing to let the foam settle.',
                    'Top with whipped cream and a cherry. Serve with a spoon and a straw.',
                ],
            ],
        ],
    ];
?>


<head>
    <html lang="en">
    <meta charset="UTF-8">
    <title>DinnerSlots | American Recipes</title>
    <!--STYLESHEETS-->
    <link href="../Styling/AmericanFood.css" rel="stylesheet">
    <link href="../Styling/topnav.css" rel="Stylesheet">
    <link href="../Styling/Fonts.css" rel="Stylesheet">



    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Chewy&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Huninn&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">


</head>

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
                <a class="huninn" id="Sydney" href="americanFood.php"><span class="stretch">American</span></a>
            </div>
            <div>
                <a class="huninn" id="Sign" href="Signup.php"><span class="stretch2">Signup/Login</span></a>
            </div>
        </div>

    </header>

    <div class="AmericanBanner">
        <h1 class="sofia">American Recipes</h1>
        <p class="huninn">The full recipe for every dish on the American page.</p>
    </div>

    <nav class="RecipeJump huninn">
        <?php foreach ($recipes as $course => $dishes): ?>
            <span class="JumpLabel"><?= $course ?></span>
            <?php foreach ($dishes as $dish): ?>
                <a href="#<?= $dish['id'] ?>"><?= $dish['name'] ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <?php foreach ($recipes as $course => $dishes): ?>
        <h2 class="CourseHeader sofia"><?= $course ?></h2>

        <?php foreach ($dishes as $dish): ?>
            <div class="RecipeCard" id="<?= $dish['id'] ?>">
                <img class="RecipeImage" src="<?= $dish['image'] ?>" alt="<?= $dish['name'] ?>">

                <div class="RecipeBody">
                    <h2 class="chewy"><?= $dish['name'] ?></h2>
                    <p class="RecipeCredit huninn">Source: <?= $dish['credit'] ?></p>
                    <p class="RecipeStats huninn">
                        <span>Time: <?= $dish['time'] ?></span>
                        <span>Serves: <?= $dish['serves'] ?></span>
                    </p>

                    <div class="RecipeColumns">
                        <div>
                            <h3 class="huninn">Ingredients</h3>
                            <ul class="huninn">
                                <?php foreach ($dish['ingredients'] as $item): ?>
                                    <li><?= $item ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div>
                            <h3 class="huninn">Steps</h3>
                            <ol class="huninn">
                                <?php foreach ($dish['steps'] as $step): ?>
                                    <li><?= $step ?></li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <div class="BackToDiner">
        <a class="huninn" href="americanFood.php">Back to the American page</a>
    </div>

    <footer class="AmericanFooter">
        <p class="huninn">DinnerSlots &middot; American recipes &middot; <a href="americanFood.php">Back to the American page</a></p>
    </footer>

</body>
