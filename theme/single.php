<?php
/**
 * Single Post Template
 */

get_header();

while (have_posts()): the_post();
?>

<!-- Single Post Hero -->
<section class="py-16 md:py-24 bg-black">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[900px]">
        
        <!-- Featured Image -->
        <?php if(has_post_thumbnail()): ?>
            <div class="rounded-3xl overflow-hidden mb-8 md:mb-12">
                <?php the_post_thumbnail('full', array('class' => 'w-full h-auto')); ?>
            </div>
        <?php endif; ?>

        <!-- Date -->
        <div class="text-gold text-sm mb-4">
            <?php echo get_the_date('d.m.Y'); ?>
        </div>

        <!-- Title -->
        <h1 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-8">
            <?php the_title(); ?>
        </h1>

    </div>
</section>

<!-- Post Content -->
<section class="py-8 md:py-16 bg-green">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[900px]">
        
        <div class="prose prose-lg prose-invert max-w-none">
            <div class="post-content text-white leading-relaxed">
                <?php the_content(); ?>
            </div>
        </div>

    </div>
</section>

<!-- Related Posts / Latest News -->
<section class="py-16 md:py-24 bg-black">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <h2 class="text-3xl md:text-4xl leading-tight text-gold font-geologica font-semibold mb-12 text-center">
            Останні новини
        </h2>

        <?php
        // Get related posts
        $related_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'orderby' => 'date',
            'order' => 'DESC',
        ));

        if($related_posts->have_posts()):
        ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <?php while($related_posts->have_posts()): $related_posts->the_post(); ?>
                    <article class="news-card group">
                        <a href="<?php the_permalink(); ?>" class="block">
                            <div class="relative overflow-hidden rounded-3xl mb-6 aspect-video">
                                <?php if(has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('large', array(
                                        'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-110'
                                    )); ?>
                                <?php endif; ?>
                            </div>
                            <h3 class="text-xl text-white font-geologica font-medium leading-tight group-hover:text-gold transition-colors duration-300">
                                <?php the_title(); ?>
                            </h3>
                            <div class="mt-3 text-sm text-gold/60">
                                <?php echo get_the_date('d.m.Y'); ?>
                            </div>
                        </a>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php
endwhile;
get_footer();
?>