<?php
/**
 * Layout: CTA Інвестор
 */

$title = get_sub_field('cta_title');
$calculator_button = get_sub_field('cta_calculator_button');
$background_image = get_sub_field('cta_background_image');
$decoration = get_sub_field('cta_decoration'); // груша
$form_shortcode = get_sub_field('cta_form_shortcode');
?>

<section class="py-16  bg-green-darkest relative overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <div class="relative rounded-3xl overflow-hidden">
            <!-- Background Image with Gradient Overlay -->
            <div class="absolute inset-0 z-0">
                <?php if($background_image): ?>
                    <img src="<?php echo esc_url($background_image['url']); ?>" 
                         alt=""
                         class="w-full h-full object-cover">
                <?php endif; ?>
                <!-- Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#E8D7B8]/95 via-[#E8D7B8]/80 to-transparent"></div>
            </div>

            <!-- Decoration - Pear -->
            <?php if($decoration): ?>
                <div class="absolute -left-8 md:-left-12 top-0 w-32 h-40 md:w-48 md:h-56 lg:w-56 lg:h-64 z-10 pointer-events-none">
                    <img src="<?php echo esc_url($decoration['url']); ?>" 
                         alt=""
                         class="w-full h-full object-contain">
                </div>
            <?php endif; ?>

            <!-- Content -->
            <div class="relative z-10 px-6 md:px-12 lg:px-16 py-12 md:py-16 lg:py-20">
                <div class="max-w-3xl">
                    
                    <!-- Title -->
                    <?php if($title): ?>
                        <h2 class="text-2xl md:text-3xl lg:text-4xl xl:text-5xl leading-tight text-[#593F1C] font-geologica font-bold mb-6 md:mb-8">
                            <?php echo esc_html($title); ?>
                        </h2>
                    <?php endif; ?>

                    <!-- Calculator Button -->
                    <?php if($calculator_button): ?>
                        <a id="modalInvest" href="<?php echo esc_url($calculator_button['url']); ?>" 
                           class="inline-flex items-center gap-3 px-8 py-4 bg-green text-white rounded-[10px] font-medium text-base md:text-lg mb-8 hover:bg-green-dark transition-all duration-300 shadow-lg hover:shadow-xl"
                           <?php if($calculator_button['target']): ?>target="<?php echo esc_attr($calculator_button['target']); ?>"<?php endif; ?>>
                            <!-- Calculator Icon -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <?php echo esc_html($calculator_button['title']); ?>
                        </a>
                    <?php endif; ?>

                    <!-- Contact Form 7 Shortcode -->
                    <?php if($form_shortcode): ?>
                        <div class="cta-form-wrapper">
                            <?php echo do_shortcode($form_shortcode); ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</section>


<script>
    

	


	const modalInvest = document.querySelector('#modalInvest');
    const openModal = document.querySelector('[data-calculator-modal]');

    modalInvest.addEventListener('click', e => {
    e.preventDefault();
    

	if (!modalInvest || !openModal) return;


		openModal.classList.remove('hidden');

		openModal.classList.add('flex');



});
</script>