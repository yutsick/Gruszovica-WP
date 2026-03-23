<?php

/**

 * Layout: Мапа комплексу

 */



$title = get_sub_field('map_title');

$map_image_desktop = get_sub_field('map_image_desktop');

$map_image_mobile = get_sub_field('map_image_mobile');

$decoration = get_sub_field('map_decoration');

$legend_categories = get_sub_field('map_legend_categories');

?>



<section class="py-16  bg-green-darkest relative overflow-hidden" id="map">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">


        <?php if($title): ?>

            <h2 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">

                <?php echo esc_html($title); ?>

            </h2>

        <?php endif; ?>

        <div class="">
            <div class="p-6 hidden md:block rounded-3xl overflow-hidden" style="
                background: url(<?php echo $map_image_desktop['url']; ?>) no-repeat center center;
                background-size: cover;
            ">
      

                <div class="md:ml-auto w-fit inset-0 md:inset-auto bg-green-darkest/95 md:bg-green-dark/60 md:rounded-3xl p-6 md:p-8 z-40 overflow-y-auto md:overflow-visible translate-y-full md:translate-y-0 transition-transform duration-300" >

                    <?php if($legend_categories): ?>

                        <div class="space-y-8">

                            <?php foreach($legend_categories as $category): ?>

                                <div class="legend-category">

                                    <!-- Category Title -->

                                    <h3 class="text-xl md:text-2xl text-white font-geologica font-semibold mb-4">

                                        <?php echo esc_html($category['category_title']); ?>

                                    </h3>



                                    <!-- Category Items -->

                                    <?php if($category['items']): ?>

                                        <ul class="space-y-3">

                                            <?php foreach($category['items'] as $item): ?>

                                                <li class="flex items-center gap-3 text-gold hover:text-gold-light transition-colors duration-200 cursor-pointer group"

                                                    data-map-item="<?php echo sanitize_title($item['text']); ?>">

                                                    <?php if($item['icon']): ?>

                                                        <img src="<?php echo esc_url($item['icon']['url']); ?>" 

                                                            alt="" 

                                                            class="w-6 h-6 flex-shrink-0 opacity-90 group-hover:opacity-100 transition-opacity">

                                                    <?php endif; ?>

                                                    <span class="text-base">

                                                        <?php echo esc_html($item['text']); ?>

                                                    </span>

                                                </li>

                                            <?php endforeach; ?>

                                        </ul>

                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>



                    <!-- Mobile Close hint -->

                    <div class="md:hidden mt-8 text-center">

                        <p class="text-sm text-gold/60">Натисніть кнопку для закриття</p>

                    </div>

                </div>
            </div>

            <div class="md:hidden ">
                <div class="map-legend  fixed  inset-0  bg-green-darkest/95   p-6  z-40 overflow-y-auto  translate-y-full  transition-transform duration-300" id="map-legend">

                    <?php if($legend_categories): ?>

                        <div class="space-y-8">

                            <?php foreach($legend_categories as $category): ?>

                                <div class="legend-category">

                                    <!-- Category Title -->

                                    <h3 class="text-xl md:text-2xl text-white font-geologica font-semibold mb-4">

                                        <?php echo esc_html($category['category_title']); ?>

                                    </h3>



                                    <!-- Category Items -->

                                    <?php if($category['items']): ?>

                                        <ul class="space-y-3">

                                            <?php foreach($category['items'] as $item): ?>

                                                <li class="flex items-center gap-3 text-gold hover:text-gold-light transition-colors duration-200 cursor-pointer group"

                                                    data-map-item="<?php echo sanitize_title($item['text']); ?>">

                                                    <?php if($item['icon']): ?>

                                                        <img src="<?php echo esc_url($item['icon']['url']); ?>" 

                                                            alt="" 

                                                            class="w-6 h-6 flex-shrink-0 opacity-90 group-hover:opacity-100 transition-opacity">

                                                    <?php endif; ?>

                                                    <span class="text-base md:text-lg">

                                                        <?php echo esc_html($item['text']); ?>

                                                    </span>

                                                </li>

                                            <?php endforeach; ?>

                                        </ul>

                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>



                    <!-- Mobile Close hint -->

                    <div class="md:hidden mt-8 text-center">

                        <p class="text-sm text-gold/60">Натисніть кнопку для закриття</p>

                    </div>

                </div>
                <div class="rounded-2xl overflow-hidden">

                    <img src="<?php echo $map_image_mobile['url']; ?>" alt="">

                </div>
                <button class=" absolute bottom-8 left-1/2 -translate-x-1/2 z-50 w-16 h-16 bg-gold rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform duration-300"

                        id="map-legend-toggle"

                        aria-label="Toggle map legend">

                    <svg class="w-8 h-8 text-green-darkest map-legend-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>

                    </svg>

                    <svg class="w-8 h-8 text-green-darkest map-legend-close hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>

                    </svg>

                </button>
            </div>





        </div>



    </div>

</section>



<script>

    /**

 * Complex Map - Legend Toggle (Mobile)

 */



document.addEventListener('DOMContentLoaded', function() {

    const toggleBtn = document.getElementById('map-legend-toggle');

    const legend = document.getElementById('map-legend');

    const iconInfo = document.querySelector('.map-legend-icon');

    const iconClose = document.querySelector('.map-legend-close');

    

    if (toggleBtn && legend) {

        toggleBtn.addEventListener('click', function() {

            const isOpen = legend.classList.contains('legend-open');

            

            if (isOpen) {

                // Close

                legend.classList.remove('legend-open');

                legend.classList.add('translate-y-full');

                iconInfo.classList.remove('hidden');

                iconClose.classList.add('hidden');
                 iconClose.closest('button').classList.remove('fixed');

                document.body.style.overflow = '';

            } else {

                // Open

                legend.classList.add('legend-open');

                legend.classList.remove('translate-y-full');

                iconInfo.classList.add('hidden');

                iconClose.classList.remove('hidden');
                iconClose.closest('button').classList.add('fixed');

                document.body.style.overflow = 'hidden';

            }

        });

    }



    // Close legend when clicking outside (mobile)

    if (legend) {

        legend.addEventListener('click', function(e) {

            if (e.target === legend && window.innerWidth < 768) {

                toggleBtn.click();

            }

        });

    }



    // Reset on window resize

    window.addEventListener('resize', function() {

        if (window.innerWidth >= 768 && legend) {

            legend.classList.remove('legend-open', 'translate-y-full');

            document.body.style.overflow = '';

            if (iconInfo && iconClose) {

                iconInfo.classList.remove('hidden');

                iconClose.classList.add('hidden');

            }

        }

    });



    /**

     * TODO: Map item hover/click interactions

     * This will be implemented later with actual map markers

     */

    const mapItems = document.querySelectorAll('[data-map-item]');

    

    mapItems.forEach(item => {

        item.addEventListener('mouseenter', function() {

            const itemId = this.dataset.mapItem;

            // TODO: Highlight corresponding marker on map

            console.log('Hover on:', itemId);

        });



        item.addEventListener('mouseleave', function() {

            // TODO: Remove highlight from map marker

        });

    });

});

</script>