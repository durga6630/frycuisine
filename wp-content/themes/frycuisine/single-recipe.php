<?php get_header(); ?>

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pb-24">
    <?php while (have_posts()): the_post();
        $prep_time  = get_field('prep_time');
        $cook_time  = get_field('cook_time');
        $difficulty = get_field('difficulty');
        $servings   = get_field('servings');
        $ingredients = get_field('ingredients');
        $chef_notes = get_field('chef_notes');
        $terms = get_the_terms(get_the_ID(), 'recipe_category');
    ?>

    <section class="relative mt-8 rounded-lg md:rounded-lg overflow-hidden h-[512px] md:h-[665px]">
        <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('full', ['class' => 'absolute inset-0 w-full h-full object-cover']); ?>
        <?php else: ?>
            <div class="absolute inset-0 w-full h-full bg-surface-variant"></div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-background via-background/40 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-full p-8 md:p-16">
            <?php if ($terms && !is_wp_error($terms)): ?>
            <div class="flex gap-2 mb-4">
                <?php foreach ($terms as $term): ?>
                <span class="bg-surface-container-high text-on-surface-variant px-4 py-1 rounded-full font-body text-label-md uppercase tracking-wider text-xs"><?php echo esc_html($term->name); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-background mb-4"><?php the_title(); ?></h1>
            <div class="flex flex-wrap gap-6 text-on-surface-variant font-body text-body-md mt-6">
                <?php if ($prep_time): ?>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">schedule</span>
                    <span>Prep: <?php echo esc_html($prep_time); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($cook_time): ?>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">oven_gen</span>
                    <span>Cook: <?php echo esc_html($cook_time); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($difficulty): ?>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">speed</span>
                    <span><?php echo esc_html(ucfirst($difficulty)); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($servings): ?>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">restaurant</span>
                    <span>Serves <?php echo esc_html($servings); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-16">
        <aside class="lg:col-span-4 order-2 lg:order-1">
            <div class="bg-surface-container rounded-lg p-8 border border-outline-variant/10 sticky top-32">
                <h2 class="font-display text-headline-md text-primary-container mb-6 border-b border-surface-variant pb-4"><?php _e('Ingredients', 'frycuisine'); ?></h2>
                <?php if ($ingredients && is_array($ingredients)): ?>
                <ul class="space-y-4 font-body text-body-md text-on-surface">
                    <?php foreach ($ingredients as $item): ?>
                    <li class="flex items-start gap-3 border-b border-outline-variant/5 py-2">
                        <input class="mt-1 w-5 h-5 rounded border-surface-variant bg-surface-container-low text-primary-container focus:ring-primary-container cursor-pointer" type="checkbox"/>
                        <span><?php echo esc_html($item['ingredient']); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <p class="font-body text-body-md text-on-surface-variant"><?php _e('No ingredients listed.', 'frycuisine'); ?></p>
                <?php endif; ?>
            </div>
        </aside>

        <div class="lg:col-span-8 order-1 lg:order-2">
            <div class="font-body text-body-lg text-on-surface-variant mb-12 leading-relaxed">
                <?php the_excerpt(); ?>
            </div>

            <h2 class="font-display text-headline-md text-primary-container mb-8"><?php _e('Preparation', 'frycuisine'); ?></h2>
            <div class="space-y-12 font-body text-body-md text-on-surface-variant leading-relaxed">
                <?php the_content(); ?>
            </div>

            <?php if ($chef_notes): ?>
            <div class="mt-16 bg-surface-container-high/50 backdrop-blur-md p-8 rounded-lg relative overflow-hidden border border-outline-variant/10">
                <div class="absolute top-0 right-0 p-4 opacity-20">
                    <span class="material-symbols-outlined text-8xl">restaurant_menu</span>
                </div>
                <h3 class="font-display text-headline-md text-primary-fixed mb-4 relative z-10 flex items-center gap-2">
                    <span class="material-symbols-outlined">lightbulb</span>
                    <?php _e("Chef's Notes", 'frycuisine'); ?>
                </h3>
                <p class="font-body text-body-md text-on-surface-variant relative z-10 italic"><?php echo esc_html($chef_notes); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
