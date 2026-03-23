<?php
/**
 * Layout: Останні новини
 */

$title = get_sub_field('news_title');
$posts_count = get_sub_field('news_posts_count') ?: 3;
$button = get_sub_field('news_button');
$decoration = get_sub_field('news_decoration');

// Query posts
$news_query = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => $posts_count,
    'orderby' => 'date',
    'order' => 'DESC',
));
?>

<section class="py-16  bg-green-darkest relative overflow-hidden" id="news>
    <!-- Decoration - Deer (left) -->
    <?php if($decoration): ?>
        <div class="absolute top-0 left-0 w-48 h-64 md:w-64 md:h-80 lg:w-80 lg:h-96 z-10 pointer-events-none">
            <img src="<?php echo esc_url($decoration['url']); ?>" 
                 alt=""
                 class="w-full h-full object-contain">
        </div>
    <?php endif; ?>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Title -->
        <?php if($title): ?>
            <h2 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">
                <?php echo esc_html($title); ?>
            </h2>
        <?php endif; ?>

        <?php if($news_query->have_posts()): ?>
            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mb-12 md:mb-16">
                
                <?php while($news_query->have_posts()): $news_query->the_post(); ?>
                    <article class="news-card group">
                        <a href="<?php the_permalink(); ?>" class="block">
                            
                            <!-- Image -->
                            <div class="relative overflow-hidden rounded-3xl mb-6 aspect-video">
                                <?php if(has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('large', array(
                                        'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-110'
                                    )); ?>
                                <?php else: ?>
                                    <div class="w-full h-full bg-green flex items-center justify-center">
                                        <span class="text-gold text-4xl">📰</span>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Overlay on hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>

                            <!-- Title -->
                            <h3 class="text-xl md:text-2xl text-white font-geologica font-medium leading-tight group-hover:text-gold transition-colors duration-300">
                                <?php the_title(); ?>
                            </h3>

                            <!-- Date (Optional) -->
                            <div class="mt-3 text-sm text-gold/60">
                                <?php echo get_the_date('d.m.Y'); ?>
                            </div>

                        </a>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>

            </div>
        <?php endif; ?>

        <!-- Button -->
        <?php if($button): ?>
            <div class="text-center">
                <a href="<?php echo esc_url($button['url']); ?>" 
                   class="inline-flex items-center justify-center px-10 py-4 bg-transparent border-2 border-gold text-gold rounded-full font-medium text-base md:text-lg hover:bg-gold hover:text-white transition-all duration-300"
                   <?php if($button['target']): ?>target="<?php echo esc_attr($button['target']); ?>"<?php endif; ?>>
                    <?php echo esc_html($button['title']); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>