<?php get_header(); ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24">
    <?php if (have_posts()): ?>
    <div class="space-y-12">
        <?php while (have_posts()): the_post(); ?>
        <article class="bg-surface-container rounded-lg overflow-hidden border border-outline-variant/10">
            <?php if (has_post_thumbnail()): ?>
            <div class="aspect-video overflow-hidden">
                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
            </div>
            <?php endif; ?>
            <div class="p-8">
                <h2 class="font-display text-headline-lg text-on-surface mb-4">
                    <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors"><?php the_title(); ?></a>
                </h2>
                <div class="font-body text-body-md text-on-surface-variant mb-6">
                    <?php the_excerpt(); ?>
                </div>
                <a class="font-body text-label-lg text-primary hover:text-primary-container transition-colors uppercase tracking-widest" href="<?php the_permalink(); ?>"><?php _e('Read More', 'frycuisine'); ?></a>
            </div>
        </article>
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
        <h2 class="font-display text-headline-lg text-on-surface mb-4"><?php _e('Nothing Found', 'frycuisine'); ?></h2>
        <p class="font-body text-body-lg text-on-surface-variant"><?php _e('No content available yet.', 'frycuisine'); ?></p>
    </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
