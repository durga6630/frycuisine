<article class="break-inside-avoid bg-[#f9f5ed] rounded-lg overflow-hidden shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex flex-col group relative">
    <div class="relative w-full overflow-hidden">
        <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('large', ['class' => 'w-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
        <?php else: ?>
            <div class="w-full h-64 bg-surface-variant flex items-center justify-center">
                <span class="material-symbols-outlined text-6xl text-on-surface-variant">restaurant</span>
            </div>
        <?php endif; ?>
        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 w-16 h-16 bg-surface-container-low text-on-surface flex flex-col items-center justify-center rotate-45 shadow-md border-4 border-[#f9f5ed]">
            <div class="-rotate-45 text-center leading-tight">
                <span class="block text-[10px] font-bold uppercase tracking-wider"><?php echo get_the_date('M'); ?></span>
                <span class="block text-lg font-bold"><?php echo get_the_date('d'); ?></span>
            </div>
        </div>
    </div>
    <div class="p-8 pt-12 flex flex-col flex-grow items-center text-center">
        <?php
        $terms = get_the_terms(get_the_ID(), 'recipe_category');
        if ($terms && !is_wp_error($terms)):
            $term_names = wp_list_pluck($terms, 'name');
        ?>
        <p class="font-body text-label-sm text-gray-500 mb-2 uppercase tracking-widest"><?php echo esc_html(implode(', ', array_slice($term_names, 0, 2))); ?></p>
        <?php endif; ?>
        <h3 class="font-display text-headline-md text-[#a85a3c] mb-4"><?php the_title(); ?></h3>
        <div class="font-body text-body-md text-gray-800 mb-6">
            <p><?php echo get_the_excerpt(); ?></p>
        </div>
        <a class="mt-auto font-body text-label-lg text-[#a85a3c] hover:text-primary transition-colors uppercase tracking-widest" href="<?php the_permalink(); ?>">READ MORE...</a>
    </div>
</article>
