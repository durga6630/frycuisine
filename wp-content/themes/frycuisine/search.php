<?php get_header(); ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24">
    <div class="text-center mb-16">
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface uppercase tracking-widest inline-block relative">
            <?php printf(__('Search: %s', 'frycuisine'), get_search_query()); ?>
            <span class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-primary-container rounded-full"></span>
        </h1>
    </div>

    <?php if (have_posts()): ?>
    <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
        <?php while (have_posts()): the_post(); ?>
            <?php if (get_post_type() === 'recipe'): ?>
                <?php get_template_part('template-parts/recipe-card'); ?>
            <?php else: ?>
            <article class="break-inside-avoid bg-surface-container rounded-lg overflow-hidden border border-outline-variant/10 p-8">
                <h3 class="font-display text-headline-md text-on-surface mb-4">
                    <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors"><?php the_title(); ?></a>
                </h3>
                <div class="font-body text-body-md text-on-surface-variant"><?php the_excerpt(); ?></div>
            </article>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>

    <div class="mt-16 text-center">
        <?php
        echo paginate_links([
            'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
            'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
            'mid_size'  => 2,
        ]);
        ?>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-6xl text-on-surface-variant mb-4">search_off</span>
        <p class="font-body text-body-lg text-on-surface-variant"><?php _e('No results found. Try a different search term.', 'frycuisine'); ?></p>
    </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
