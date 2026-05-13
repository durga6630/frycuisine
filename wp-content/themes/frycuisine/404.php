<?php get_header(); ?>

<main class="flex-grow flex flex-col items-center justify-center min-h-[60vh] px-margin-mobile md:px-margin-desktop py-24">
    <span class="material-symbols-outlined text-8xl text-on-surface-variant mb-8">search_off</span>
    <h1 class="font-display text-display-lg text-on-surface mb-4"><?php _e('Page Not Found', 'frycuisine'); ?></h1>
    <p class="font-body text-body-lg text-on-surface-variant mb-12 text-center max-w-md">
        <?php _e("Sorry, we couldn't find what you're looking for. Maybe try searching?", 'frycuisine'); ?>
    </p>
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="flex w-full max-w-md gap-4">
        <input class="flex-grow bg-surface-container border border-outline-variant rounded-lg px-4 py-3 font-body text-body-md text-on-surface placeholder-on-surface-variant focus:outline-none focus:border-primary" type="text" name="s" placeholder="<?php esc_attr_e('Search...', 'frycuisine'); ?>"/>
        <button type="submit" class="bg-primary-container text-on-primary-fixed-variant px-6 py-3 rounded-lg font-body text-label-lg uppercase hover:opacity-90 transition-opacity"><?php _e('Search', 'frycuisine'); ?></button>
    </form>
</main>

<?php get_footer(); ?>
