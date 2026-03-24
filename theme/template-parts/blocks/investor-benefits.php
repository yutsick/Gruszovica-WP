<?php
/**
 * Layout: Переваги для інвестора
 */

$title = get_sub_field('benefits_title');
$items = get_sub_field('benefits_items');
$background_image = get_sub_field('benefits_bg_image');
$button_primary = get_sub_field('benefits_button_primary');
$button_secondary = get_sub_field('benefits_button_secondary');
?>

<section class="py-16  bg-green-darkest" id="benefits">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Main Container with border and background -->
        <div class="relative rounded-3xl border-2 border-gold overflow-hidden">
            
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-green opacity-90 z-0"></div>
            
            <!-- Decorative Pattern (ornament) -->
            <div class="absolute top-0 right-0 w-1/3 h-full opacity-20 z-0 pointer-events-none">
                <svg class="w-full h-full" viewBox="0 0 400 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Repeating ornament pattern -->
                    <pattern id="ornament" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
                        <path d="M50 20 L60 30 L50 40 L40 30 Z M30 50 L40 60 L30 70 L20 60 Z M70 50 L80 60 L70 70 L60 60 Z M50 80 L60 90 L50 100 L40 90 Z" 
                              fill="#D2873C" opacity="0.3"/>
                    </pattern>
                    <rect width="400" height="800" fill="url(#ornament)"/>
                </svg>
            </div>

            <!-- Bottom Left Stone Image -->
            <?php if($background_image): ?>
                <div class="absolute bottom-0 left-0 w-48 h-32 md:w-64 md:h-40 lg:w-80 lg:h-48 z-0 opacity-80">
                    <img src="<?php echo esc_url($background_image['url']); ?>" 
                         alt=""
                         class="w-full h-full object-cover object-top">
                </div>
            <?php endif; ?>

            <!-- Content -->
            <div class="relative z-10 px-6 md:px-12 lg:px-16 py-12 md:py-16 lg:py-20">
                
                <!-- Title -->
                <?php if($title): ?>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">
                        <?php echo esc_html($title); ?>
                    </h2>
                <?php endif; ?>

                <!-- Benefits Grid -->
                <?php if($items): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 mb-12 md:mb-16">
                        
                        <?php foreach($items as $item): ?>
                            <div class="benefit-item">
                                <!-- Icon -->
                                <?php if($item['icon']): ?>
                                    <div class="mb-4">
                                        <img src="<?php echo esc_url($item['icon']['url']); ?>" 
                                             alt=""
                                             class="w-12 h-12 md:w-14 md:h-14 object-contain">
                                    </div>
                                <?php endif; ?>

                                <!-- Title -->
                                <?php if($item['title']): ?>
                                    <h3 class="text-xl md:text-2xl text-gold font-geologica font-semibold mb-3 leading-tight">
                                        <?php echo esc_html($item['title']); ?>
                                    </h3>
                                <?php endif; ?>

                                <!-- Description -->
                                <?php if($item['description']): ?>
                                    <p class="text-sm md:text-base text-white leading-relaxed">
                                        <?php echo esc_html($item['description']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6">
                    <?php if($button_primary): ?>
                        <a href="<?php echo esc_url($button_primary['url']); ?>" 
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-gold text-white rounded-[10px] font-medium text-base md:text-lg hover:bg-gold-dark transition-all duration-300 shadow-lg hover:shadow-xl"
                           <?php if($button_primary['target']): ?>target="<?php echo esc_attr($button_primary['target']); ?>"<?php endif; ?>>
                            <?php echo esc_html($button_primary['title']); ?>
                        </a>
                    <?php endif; ?>

                    <?php if($button_secondary): ?>
                        <a href="<?php echo esc_url($button_secondary['url']); ?>" 
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-transparent border-2 border-gold text-gold rounded-[10px] font-medium text-base md:text-lg hover:bg-gold hover:text-green transition-all duration-300"
                           <?php if($button_secondary['target']): ?>target="<?php echo esc_attr($button_secondary['target']); ?>"<?php endif; ?>>
                            <!-- Calculator Icon -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <?php echo esc_html($button_secondary['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>

            </div>

        </div>

    </div>
</section>