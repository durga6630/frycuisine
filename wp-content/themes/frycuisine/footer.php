<footer class="bg-surface-dim relative overflow-hidden mt-auto">
    <div class="bg-surface-container-low w-full py-16 px-margin-mobile md:px-margin-desktop relative z-10">
        <div class="max-w-container-max mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 lg:gap-8">
            <div class="lg:col-span-1 flex flex-col items-center lg:items-start text-center lg:text-left">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-primary-container text-4xl">restaurant_menu</span>
                    <span class="font-display text-display-md text-on-surface tracking-tighter"><?php bloginfo('name'); ?></span>
                </div>
            </div>
            <div class="lg:col-span-4 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <h4 class="font-display text-headline-md text-on-surface mb-6">Explore</h4>
                    <ul class="space-y-4 font-body text-body-md">
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Trending Food</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>World Cuisine</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Diet Food</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="<?php echo esc_url(get_post_type_archive_link('recipe')); ?>"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Recipes</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-display text-headline-md text-on-surface mb-6">Categories</h4>
                    <ul class="space-y-4 font-body text-body-md">
                        <?php
                        $cats = get_terms(['taxonomy' => 'recipe_category', 'hide_empty' => false]);
                        if (!empty($cats) && !is_wp_error($cats)):
                            foreach (array_slice($cats, 0, 5) as $cat): ?>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="<?php echo esc_url(get_term_link($cat)); ?>"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span><?php echo esc_html($cat->name); ?></a></li>
                            <?php endforeach;
                        else: ?>
                        <li><span class="text-on-surface-variant flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Indian Food</span></li>
                        <li><span class="text-on-surface-variant flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Street Food</span></li>
                        <li><span class="text-on-surface-variant flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Healthy Food</span></li>
                        <li><span class="text-on-surface-variant flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Desserts</span></li>
                        <li><span class="text-on-surface-variant flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Snacks</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div>
                    <h4 class="font-display text-headline-md text-on-surface mb-6">Company</h4>
                    <ul class="space-y-4 font-body text-body-md">
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>About</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Blog</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Contact</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Privacy Policy</a></li>
                        <li><a class="text-on-surface-variant hover:text-primary transition-all flex items-center gap-2" href="#"><span class="w-1.5 h-1.5 rounded-full bg-primary-container inline-block"></span>Disclaimer</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-display text-headline-md text-on-surface mb-6">Follow us</h4>
                    <div class="flex gap-4 items-center">
                        <a class="w-10 h-10 rounded-full border border-on-surface flex items-center justify-center text-on-surface hover:bg-primary-container hover:text-on-primary-container hover:border-primary-container transition-all" href="#"><span class="material-symbols-outlined">play_arrow</span></a>
                        <a class="w-10 h-10 rounded-full border border-on-surface flex items-center justify-center text-on-surface hover:bg-primary-container hover:text-on-primary-container hover:border-primary-container transition-all" href="#"><span class="material-symbols-outlined">bookmark</span></a>
                        <a class="w-10 h-10 rounded-full border border-on-surface flex items-center justify-center text-on-surface hover:bg-primary-container hover:text-on-primary-container hover:border-primary-container transition-all" href="#"><span class="material-symbols-outlined">thumb_up</span></a>
                        <a class="w-10 h-10 rounded-full border border-on-surface flex items-center justify-center text-on-surface hover:bg-primary-container hover:text-on-primary-container hover:border-primary-container transition-all" href="#"><span class="material-symbols-outlined">photo_camera</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-16 pt-8 border-t border-outline-variant/30 text-center font-body text-body-md text-on-surface-variant">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
