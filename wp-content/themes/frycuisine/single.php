<?php get_header(); ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24">
    <?php while (have_posts()): the_post(); ?>
    <article>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface mb-4"><?php the_title(); ?></h1>
        <div class="font-body text-body-md text-on-surface-variant mb-8">
            <?php echo get_the_date(); ?> &middot; <?php the_author(); ?>
        </div>
        <?php if (has_post_thumbnail()): ?>
        <div class="aspect-video overflow-hidden rounded-lg mb-8">
            <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']); ?>
        </div>
        <?php endif; ?>
        <div class="font-body text-body-lg text-on-surface-variant leading-relaxed max-w-3xl">
            <?php the_content(); ?>
        </div>
    </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
