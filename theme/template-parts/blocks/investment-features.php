<?php
/**
 * Layout: Особливості інвестування
 */

$title = get_sub_field('features_title');
$items = get_sub_field('features_items');
$decoration = get_sub_field('features_decoration');
?>

<section class="py-16  bg-green-darkest relative overflow-hidden" id="features">
    <!-- Decoration - Pear -->
    <?php if($decoration): ?>
        <div class="absolute top-0 right-0 w-40 h-48 md:w-56 md:h-64 lg:w-72 lg:h-80 z-10 pointer-events-none">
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

        <?php if($items): ?>
            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                
                <?php foreach($items as $index => $item): ?>
                    <div class="feature-card group relative overflow-hidden rounded-3xl aspect-[4/3] cursor-pointer">
                        
                        <!-- Background Image -->
                        <?php if($item['image']): ?>
                            <div class="absolute inset-0 z-0">
                                <img src="<?php echo esc_url($item['image']['sizes']['large']); ?>" 
                                     alt="<?php echo esc_attr($item['text']); ?>"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                
                                <!-- Gradient Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                        <?php endif; ?>

                        <!-- Content -->
                        <div class="relative z-10 h-full flex items-end p-6 md:p-8">
                            <?php if($item['text']): ?>
                                <h3 class="text-xl md:text-2xl text-white font-geologica font-medium leading-tight transform transition-transform duration-300 group-hover:translate-y-[-8px]">
                                    <?php echo esc_html($item['text']); ?>
                                </h3>
                            <?php endif; ?>
                        </div>

                        <!-- Hover Border Effect -->
                        <div class="absolute inset-0 border-2 border-transparent group-hover:border-gold transition-colors duration-300 rounded-3xl pointer-events-none"></div>

                    </div>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>

<script>
    /**
 * Investment Features - Optional interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    const featureCards = document.querySelectorAll('.feature-card');
    
    featureCards.forEach(card => {
        // Add click handler if needed for modal or navigation
        card.addEventListener('click', function() {
            // TODO: Open modal with more details
            // TODO: Or navigate to specific page
            console.log('Feature card clicked');
        });

        // Parallax effect on hover (optional)
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const moveX = (x - centerX) / centerX * 10;
            const moveY = (y - centerY) / centerY * 10;
            
            const img = card.querySelector('img');
            if (img) {
                img.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            }
        });

        card.addEventListener('mouseleave', function() {
            const img = card.querySelector('img');
            if (img) {
                img.style.transform = 'scale(1)';
            }
        });
    });
});
</script>