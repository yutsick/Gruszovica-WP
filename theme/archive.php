<?php
/**
 * Template Name: Блог (Новини)
 * Archive template for blog posts
 */

get_header();

// Pagination
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

// Query
$blog_query = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'paged' => $paged,
    'orderby' => 'date',
    'order' => 'DESC',
));
?>

<!-- CTA Social Block -->
<section class="py-12 md:py-16 bg-green relative overflow-hidden">
    <!-- Decorative pattern -->
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,...'); background-size: 100px;"></div>
    </div>

    <!-- Pine decoration right -->
    <div class="absolute top-0 right-0 w-48 h-48 md:w-64 md:h-64 pointer-events-none opacity-50">
        <!-- Pine branch image here -->
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px] relative z-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <!-- Text -->
            <div>
                <h2 class="text-2xl md:text-3xl lg:text-4xl text-gold font-geologica font-semibold mb-2">
                    Слідкуйте за зростанням GRUSZOVICA в соцмережах:
                </h2>
            </div>

            <!-- Social Links -->
            <div class="flex items-center gap-4">
                <a href="https://facebook.com/..." target="_blank" rel="noopener noreferrer" 
                   class="w-16 h-16 bg-gold rounded-lg flex items-center justify-center hover:bg-gold-light transition-all duration-300 hover:scale-110">
                    <svg class="w-8 h-8 text-green-darkest" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>

                <a href="https://instagram.com/..." target="_blank" rel="noopener noreferrer"
                   class="w-16 h-16 bg-gold rounded-lg flex items-center justify-center hover:bg-gold-light transition-all duration-300 hover:scale-110">
                    <svg class="w-8 h-8 text-green-darkest" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- News Section -->
<section class="py-16 md:py-24 lg:py-32 bg-black">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Title -->
        <h1 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">
            Новини
        </h1>

        <?php if($blog_query->have_posts()): ?>
            <!-- Posts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mb-12 md:mb-16">
                
                <?php while($blog_query->have_posts()): $blog_query->the_post(); ?>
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
                            <h3 class="text-xl md:text-2xl text-white font-geologica font-medium leading-tight group-hover:text-gold transition-colors duration-300 mb-3">
                                <?php the_title(); ?>
                            </h3>

                            <!-- Date -->
                            <div class="text-sm text-gold/60">
                                <?php echo get_the_date('d.m.Y'); ?>
                            </div>

                        </a>
                    </article>
                <?php endwhile; ?>

            </div>

            <!-- Pagination -->
            <?php
            $total_pages = $blog_query->max_num_pages;
            if ($total_pages > 1):
            ?>
                <nav class="flex items-center justify-center gap-2" aria-label="Pagination">
                    
                    <!-- Previous -->
                    <?php if($paged > 1): ?>
                        <a href="<?php echo get_pagenum_link($paged - 1); ?>" 
                           class="w-10 h-10 flex items-center justify-center rounded-lg border border-gold text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php
                    for ($i = 1; $i <= $total_pages; $i++):
                        if ($i == $paged):
                    ?>
                        <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-gold text-white font-semibold">
                            <?php echo $i; ?>
                        </span>
                    <?php else: ?>
                        <a href="<?php echo get_pagenum_link($i); ?>" 
                           class="w-10 h-10 flex items-center justify-center rounded-lg border border-gold text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <?php echo $i; ?>
                        </a>
                    <?php
                        endif;
                    endfor;
                    ?>

                    <!-- Next -->
                    <?php if($paged < $total_pages): ?>
                        <a href="<?php echo get_pagenum_link($paged + 1); ?>" 
                           class="w-10 h-10 flex items-center justify-center rounded-lg border border-gold text-gold hover:bg-gold hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    <?php endif; ?>

                </nav>
            <?php endif; ?>

        <?php else: ?>
            <p class="text-center text-white text-lg">Новин поки що немає.</p>
        <?php endif; wp_reset_postdata(); ?>

    </div>
</section>

<?php get_footer(); ?>