<?php get_header(); ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24">
    <?php while (have_posts()): the_post(); ?>
    <article>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface mb-8"><?php the_title(); ?></h1>
        <div class="font-body text-body-lg text-on-surface-variant leading-relaxed max-w-3xl">
            <?php the_content(); ?>
        </div>
    </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
