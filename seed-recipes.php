<?php
require_once '/var/www/html/wp-load.php';

$recipes = [
  [
    'title' => 'Artisan Sourdough',
    'content' => 'Mastering the perfect crust and crumb takes time, but the reward is a deeply flavorful, crusty loaf that elevates any meal.',
    'excerpt' => 'Mastering the perfect crust and crumb takes time, but the reward is a deeply flavorful, crusty loaf that elevates any meal.',
    'category' => 'Baking',
    'prep_time' => '30 mins',
    'cook_time' => '45 mins',
    'difficulty' => 'advanced',
    'servings' => 8,
    'ingredients' => ['500g bread flour', '350ml water', '100g sourdough starter', '10g salt', '1 tbsp olive oil'],
    'chef_notes' => 'For the best results, feed your starter 8-12 hours before baking. A dutch oven creates the perfect steamy environment for that bakery-style crust.',
    'date' => '2024-05-24',
  ],
  [
    'title' => 'Summer Berry Tart',
    'content' => 'A crisp buttery pastry filled with rich vanilla custard and topped with a vibrant array of fresh summer berries.',
    'excerpt' => 'A crisp buttery pastry filled with rich vanilla custard and topped with a vibrant array of fresh summer berries.',
    'category' => 'Desserts',
    'prep_time' => '45 mins',
    'cook_time' => '25 mins',
    'difficulty' => 'intermediate',
    'servings' => 8,
    'ingredients' => ['1 sheet puff pastry', '2 cups mixed berries', '1/2 cup sugar', '1 tsp vanilla extract', '1 egg wash', '2 tbsp apricot jam'],
    'chef_notes' => 'Blind bake the pastry shell for 10 minutes before adding berries to prevent a soggy bottom.',
    'date' => '2024-06-12',
  ],
  [
    'title' => 'Classic Beef Bourguignon',
    'content' => 'Slow-cooked beef stewed in red wine with pearl onions and mushrooms. A hearty, comforting classic.',
    'excerpt' => 'Slow-cooked beef stewed in red wine with pearl onions and mushrooms. A hearty, comforting classic.',
    'category' => 'French',
    'prep_time' => '30 mins',
    'cook_time' => '2 hrs 30 mins',
    'difficulty' => 'intermediate',
    'servings' => 6,
    'ingredients' => ['1.5 kg beef chuck', '2 cups red wine', '200g pearl onions', '200g mushrooms', '3 carrots', '2 tbsp tomato paste', '3 cloves garlic'],
    'chef_notes' => 'For deeper flavor, marinate the beef in wine overnight. Use a Burgundy or Pinot Noir for the best results.',
    'date' => '2024-07-05',
  ],
  [
    'title' => 'Vibrant Matcha Latte',
    'content' => 'An energizing blend of ceremonial grade matcha and frothy oat milk, perfect for a mindful morning routine.',
    'excerpt' => 'An energizing blend of ceremonial grade matcha and frothy oat milk, perfect for a mindful morning routine.',
    'category' => 'Breakfast',
    'prep_time' => '5 mins',
    'cook_time' => '5 mins',
    'difficulty' => 'easy',
    'servings' => 1,
    'ingredients' => ['2 tsp matcha powder', '60ml hot water', '200ml oat milk', '1 tsp honey'],
    'chef_notes' => 'Sift the matcha powder first to avoid clumps. Use water at 80°C (not boiling) for the best flavor.',
    'date' => '2024-08-18',
  ],
  [
    'title' => 'Rustic Tomato Galette',
    'content' => 'Heirloom tomatoes baked in a flaky, free-form crust with fresh herbs and goat cheese.',
    'excerpt' => 'Heirloom tomatoes baked in a flaky, free-form crust with fresh herbs and goat cheese.',
    'category' => 'Baking',
    'prep_time' => '25 mins',
    'cook_time' => '35 mins',
    'difficulty' => 'intermediate',
    'servings' => 6,
    'ingredients' => ['1 sheet puff pastry', '4 heirloom tomatoes', '100g goat cheese', '2 tbsp olive oil', 'Fresh thyme', 'Salt and pepper'],
    'chef_notes' => 'Salt the tomato slices and let them sit for 10 minutes to draw out excess moisture before assembling.',
    'date' => '2024-09-22',
  ],
  [
    'title' => 'Spicy Basil Noodles',
    'content' => 'Wok-tossed noodles with fiery chili, garlic, and sweet Thai basil for an unforgettable flavor explosion.',
    'excerpt' => 'Wok-tossed noodles with fiery chili, garlic, and sweet Thai basil for an unforgettable flavor explosion.',
    'category' => 'Asian',
    'prep_time' => '15 mins',
    'cook_time' => '10 mins',
    'difficulty' => 'easy',
    'servings' => 2,
    'ingredients' => ['200g rice noodles', '3 cloves garlic', '2 red chilies', '1 cup Thai basil', '2 tbsp soy sauce', '1 tbsp fish sauce'],
    'chef_notes' => 'Have all ingredients prepped and ready before you start cooking — this dish comes together in minutes over high heat.',
    'date' => '2024-10-10',
  ],
  [
    'title' => 'Lemon Ricotta Pancakes',
    'content' => 'Fluffy, zesty pancakes that melt in your mouth, served with a generous drizzle of warm maple syrup.',
    'excerpt' => 'Fluffy, zesty pancakes that melt in your mouth, served with a generous drizzle of warm maple syrup.',
    'category' => 'Breakfast',
    'prep_time' => '10 mins',
    'cook_time' => '15 mins',
    'difficulty' => 'easy',
    'servings' => 4,
    'ingredients' => ['1 cup ricotta', '2 eggs', '1 cup flour', '1 lemon (zest + juice)', '2 tbsp sugar', '1 tsp baking powder', 'Maple syrup'],
    'chef_notes' => 'Do not overmix the batter — lumps are fine and result in fluffier pancakes. Let the batter rest for 5 minutes.',
    'date' => '2024-11-03',
  ],
  [
    'title' => 'Miso Glazed Salmon',
    'content' => 'Perfectly roasted salmon fillets with a sweet and savory umami glaze, served over fluffy rice.',
    'excerpt' => 'Perfectly roasted salmon fillets with a sweet and savory umami glaze, served over fluffy rice.',
    'category' => 'Seafood',
    'prep_time' => '10 mins',
    'cook_time' => '15 mins',
    'difficulty' => 'easy',
    'servings' => 2,
    'ingredients' => ['2 salmon fillets', '3 tbsp white miso', '2 tbsp mirin', '1 tbsp soy sauce', '1 tsp sesame oil', 'Steamed rice'],
    'chef_notes' => 'Marinate for at least 30 minutes (or up to overnight) for the deepest flavor. Broil on high for a caramelized finish.',
    'date' => '2024-12-15',
  ],
  [
    'title' => 'Chocolate Lava Cake',
    'content' => 'Decadent, rich chocolate cake with a molten, gooey center that flows out with the very first bite.',
    'excerpt' => 'Decadent, rich chocolate cake with a molten, gooey center that flows out with the very first bite.',
    'category' => 'Desserts',
    'prep_time' => '15 mins',
    'cook_time' => '12 mins',
    'difficulty' => 'intermediate',
    'servings' => 4,
    'ingredients' => ['200g dark chocolate', '100g butter', '2 eggs', '2 egg yolks', '1/4 cup sugar', '2 tbsp flour'],
    'chef_notes' => 'The key is timing — pull them out when the edges are set but the center still jiggles. Serve immediately.',
    'date' => '2025-01-20',
  ],
];

foreach ($recipes as $r) {
  $pid = wp_insert_post([
    'post_type' => 'recipe',
    'post_title' => $r['title'],
    'post_content' => $r['content'],
    'post_excerpt' => $r['excerpt'],
    'post_status' => 'publish',
    'post_date' => $r['date'],
  ]);

  if (is_wp_error($pid)) { echo "Error: {$r['title']}\n"; continue; }

  update_field('prep_time', $r['prep_time'], $pid);
  update_field('cook_time', $r['cook_time'], $pid);
  update_field('difficulty', $r['difficulty'], $pid);
  update_field('servings', $r['servings'], $pid);
  update_field('chef_notes', $r['chef_notes'], $pid);

  $ing_rows = [];
  foreach ($r['ingredients'] as $ing) {
    $ing_rows[] = ['ingredient' => $ing];
  }
  update_field('ingredients', $ing_rows, $pid);

  $term = get_term_by('name', $r['category'], 'recipe_category');
  if ($term) {
    wp_set_object_terms($pid, $term->term_id, 'recipe_category');
  }

  echo "Created: {$r['title']} (ID: $pid)\n";
}

echo "Done seeding recipes!\n";
