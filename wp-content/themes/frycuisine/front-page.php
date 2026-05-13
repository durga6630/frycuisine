<?php get_header(); ?>

<main class="flex-grow flex flex-col">
    <section class="relative w-full min-h-[614px] md:min-h-[819px] flex items-center justify-start bg-surface-dim overflow-hidden">
        <div class="absolute inset-0 z-0">
            <video autoplay muted loop playsinline class="w-full h-full object-cover">
                <source src="https://assets.mixkit.co/videos/4678/4678-720.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-background/60"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent"></div>
        </div>
        <div class="relative z-10 w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-32">
            <div class="max-w-2xl">
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-primary-container mb-6 drop-shadow-md">
                    <?php _e('Explore Trending, Global & Healthy Food', 'frycuisine'); ?>
                </h1>
                <p class="font-body text-body-lg text-on-surface mb-10 italic opacity-90 leading-relaxed max-w-xl">
                    <?php _e('From viral food trends and world-famous dishes to healthy diets and easy recipes — everything about food in one place.', 'frycuisine'); ?>
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo esc_url(home_url('/?s=&post_type=recipe')); ?>" class="group flex items-center justify-between gap-4 px-6 py-3 rounded-full border border-on-surface text-on-surface hover:bg-on-surface hover:text-background transition-all duration-300 font-body text-label-lg">
                        <span><?php _e('World cuisine', 'frycuisine'); ?></span>
                        <span class="material-symbols-outlined text-xl group-hover:translate-x-1 transition-transform">arrow_circle_right</span>
                    </a>
                    <a href="<?php echo esc_url(home_url('/?s=&post_type=recipe')); ?>" class="group flex items-center justify-between gap-4 px-6 py-3 rounded-full border border-on-surface text-on-surface hover:bg-on-surface hover:text-background transition-all duration-300 font-body text-label-lg">
                        <span><?php _e('Diet Food', 'frycuisine'); ?></span>
                        <span class="material-symbols-outlined text-xl group-hover:translate-x-1 transition-transform">arrow_circle_right</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24 bg-surface-container-lowest">
        <div class="text-center mb-16">
            <h2 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface uppercase tracking-widest inline-block relative">
                <?php _e('TRENDING FOOD RIGHT NOW', 'frycuisine'); ?>
                <span class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-primary-container rounded-full"></span>
            </h2>
        </div>

        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $recipe_query = new WP_Query([
            'post_type'      => 'recipe',
            'posts_per_page' => 9,
            'paged'          => $paged,
        ]);

        if ($recipe_query->have_posts()): ?>
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8">
            <?php while ($recipe_query->have_posts()): $recipe_query->the_post(); ?>
                <?php get_template_part('template-parts/recipe-card'); ?>
            <?php endwhile; ?>
        </div>

        <div class="mt-16 text-center">
            <?php
            echo paginate_links([
                'total'     => $recipe_query->max_num_pages,
                'current'   => $paged,
                'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
                'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
                'type'      => 'plain',
                'mid_size'  => 2,
            ]);
            ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16">
            <span class="material-symbols-outlined text-6xl text-on-surface-variant mb-4">restaurant</span>
            <p class="font-body text-body-lg text-on-surface-variant"><?php _e('No recipes yet. Add some recipes to get started!', 'frycuisine'); ?></p>
        </div>
        <?php endif; wp_reset_postdata(); ?>
    </section>
</main>

<?php get_footer(); ?>
