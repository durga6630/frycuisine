<!DOCTYPE html>
<html lang="<?php bloginfo('language'); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-background text-on-background font-body text-body-md antialiased min-h-screen flex flex-col'); ?>>
<?php wp_body_open(); ?>

<header class="bg-background border-b border-outline-variant docked full-width top-0 z-50">
    <div class="flex flex-col items-center w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-4">
        <div class="flex items-center justify-between w-full mb-4">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 no-underline">
                <span class="material-symbols-outlined text-primary-container text-3xl">restaurant_menu</span>
                <span class="font-display text-display-lg-mobile md:text-display-lg text-on-surface tracking-tighter">
                    <?php bloginfo('name'); ?>
                </span>
            </a>
            <div class="flex items-center gap-4">
                <div class="flex items-center bg-surface-variant/30 rounded-full px-4 py-2 border border-outline-variant/50 w-48 md:w-72">
                    <span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
                    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="w-full">
                        <input class="bg-transparent border-none outline-none text-on-surface placeholder-on-surface-variant/50 w-full font-label text-label-lg focus:ring-0 p-0" type="text" name="s" placeholder="Search recipes..." value="<?php echo get_search_query(); ?>"/>
                    </form>
                </div>
                <button id="theme-toggle" class="flex items-center justify-center w-10 h-10 rounded-full border border-outline-variant text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/20 transition-all" aria-label="Toggle theme">
                    <span class="material-symbols-outlined">dark_mode</span>
                </button>
            </div>
        </div>
        <nav class="hidden md:flex items-center gap-6 lg:gap-8 w-full justify-center overflow-x-auto pb-2 scrollbar-hide">
            <a class="<?php echo is_front_page() ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/20 transition-colors'; ?> font-label text-label-lg whitespace-nowrap px-2 py-1 rounded" href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <?php
            $menu_items = ['Trending food', 'Recipes', 'World cuisine', 'Street food', 'Diet & healthy', 'Food blog', 'About', 'Contact'];
            $menu_slugs = ['trending-food', 'recipes', 'world-cuisine', 'street-food', 'diet-healthy', 'food-blog', 'about', 'contact'];
            foreach ($menu_items as $i => $label):
                $url = ($menu_slugs[$i] === 'recipes') ? get_post_type_archive_link('recipe') : '#';
                $url = ($menu_slugs[$i] === 'about') ? home_url('/about') : $url;
                $url = ($menu_slugs[$i] === 'contact') ? home_url('/contact') : $url;
            ?>
            <a class="text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/20 transition-colors font-label text-label-lg whitespace-nowrap px-2 py-1 rounded" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<script>
(function() {
  const stored = localStorage.getItem('frycuisine-theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const theme = stored || (prefersDark ? 'dark' : 'light');
  document.documentElement.classList.toggle('dark', theme === 'dark');
})();
document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('theme-toggle');
  if (!btn) return;
  btn.addEventListener('click', function() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('frycuisine-theme', isDark ? 'dark' : 'light');
    btn.querySelector('.material-symbols-outlined').textContent = isDark ? 'dark_mode' : 'light_mode';
  });
});
</script>
