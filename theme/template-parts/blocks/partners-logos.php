<?php
/**
 * Layout: Партнери (Логотипи)
 */

$title = get_sub_field('partners_title');
$logos = get_sub_field('partners_logos');
$decoration_top = get_sub_field('partners_decoration_top'); // груші
$decoration_bottom = get_sub_field('partners_decoration_bottom'); // коза
?>

<section class="py-16  bg-green-darkest relative overflow-hidden" id="partners">
    <!-- Decoration - Pears (top right) -->
    <?php if($decoration_top): ?>
        <div class="absolute top-0 right-0 w-40 h-48 md:w-56 md:h-64 lg:w-72 lg:h-80 z-10 pointer-events-none">
            <img src="<?php echo esc_url($decoration_top['url']); ?>" 
                 alt=""
                 class="w-full h-full object-contain">
        </div>
    <?php endif; ?>

    <!-- Decoration - Deer (bottom left, mobile only) -->
    <?php if($decoration_bottom): ?>
        <div class="md:hidden absolute bottom-0 left-0 w-48 h-64 z-10 pointer-events-none">
            <img src="<?php echo esc_url($decoration_bottom['url']); ?>" 
                 alt=""
                 class="w-full h-full object-contain">
        </div>
    <?php endif; ?>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Title (Optional) -->
        <?php if($title): ?>
            <h2 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">
                <?php echo esc_html($title); ?>
            </h2>
        <?php endif; ?>

        <?php if($logos): ?>
            <!-- Desktop - Horizontal Scroll -->
            <div class="hidden md:flex items-center justify-center gap-4 lg:gap-6 flex-wrap">
                <?php foreach($logos as $logo): ?>
                    <div class="partner-logo-card flex-shrink-0">
                        <div class="w-48 lg:w-56 h-32 lg:h-36 bg-green rounded-3xl flex items-center justify-center p-6 hover:bg-green-light transition-all duration-300 hover:scale-105">
                            <?php if($logo['logo']): ?>
                                <img src="<?php echo esc_url($logo['logo']['url']); ?>" 
                                     alt="<?php echo esc_attr($logo['logo']['alt']); ?>"
                                     class="max-w-full max-h-full object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Mobile - 2 Column Grid -->
            <div class="md:hidden grid grid-cols-2 gap-4">
                <?php foreach($logos as $logo): ?>
                    <div class="partner-logo-card">
                        <div class="w-full aspect-[3/2] bg-green rounded-2xl flex items-center justify-center p-4 hover:bg-green-light transition-all duration-300">
                            <?php if($logo['logo']): ?>
                                <img src="<?php echo esc_url($logo['logo']['url']); ?>" 
                                     alt="<?php echo esc_attr($logo['logo']['alt']); ?>"
                                     class="max-w-full max-h-full object-contain">
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>