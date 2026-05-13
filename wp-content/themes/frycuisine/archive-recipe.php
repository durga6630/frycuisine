<?php get_header(); ?>

<main class="flex-grow flex flex-col">
    <section class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24 bg-surface-container-lowest">
        <div class="text-center mb-16">
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface uppercase tracking-widest inline-block relative">
                <?php post_type_archive_title(); ?>
                <span class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-primary-container rounded-full"></span>
            </h1>
            <?php
            $current_term = get_queried_object();
            if ($current_term instanceof WP_Term):
            ?>
            <p class="font-body text-body-lg text-on-surface-variant mt-8"><?php echo esc_html($current_term->description); ?></p>
            <?php endif; ?>
        </div>

        <?php if (have_posts()): ?>
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
            <?php while (have_posts()): the_post(); ?>
                <?php get_template_part('template-parts/recipe-card'); ?>
            <?php endwhile; ?>
        </div>

        <div class="mt-16 text-center">
            <?php
            echo paginate_links([
                'total'     => $wp_query->max_num_pages,
                'current'   => max(1, get_query_var('paged')),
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
            <p class="font-body text-body-lg text-on-surface-variant"><?php _e('No recipes found.', 'frycuisine'); ?></p>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
