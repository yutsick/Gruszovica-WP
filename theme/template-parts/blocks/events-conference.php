<?php

/**

 * Layout: Заходи та конференц-сервіс (Tabs)

 */



$title = get_sub_field('events_title');

$subtitle = get_sub_field('events_subtitle');

$tabs = get_sub_field('events_tabs');

$stats = get_sub_field('stats');

?>



<section class="py-16  bg-green-darkest">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">

        

        <!-- Заголовок -->

        <div class="mb-8 md:mb-12 text-center lg:text-left">

            <h2 class="text-3xl md:text-4xl lg:text-[42px] leading-tight text-gold font-geologica font-semibold">

                <?php echo esc_html($title); ?>

            </h2>

        </div>



        <?php if($tabs): ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">

                

                <!-- Left - Gallery -->

              
                <div class="order-2 lg:order-1">

                    <!-- Subtitle -->

                    <?php if($subtitle): ?>

                        <p class="text-base md:text-lg text-white mb-6">

                            <?php echo esc_html($subtitle); ?>

                        </p>

                    <?php endif; ?>



                    <!-- Tab Buttons -->

                    <div class="flex flex-wrap gap-3 md:gap-4 mb-8">

                        <?php foreach($tabs as $index => $tab): ?>

                            <button class="md:w-fit w-full events-tab-btn px-6 py-3 rounded-full border-2 transition-all duration-300 flex justify-center md:justify-start items-center gap-2 text-base md:text-lg font-medium <?php echo $index === 0 ? 'bg-green text-gold border-gold' : 'bg-transparent text-gold border-gold hover:bg-green'; ?>"

                                    data-events-tab="<?php echo $index; ?>"

                                    onclick="switchEventsTab(<?php echo $index; ?>)">

                                <?php if($tab['icon']): ?>

                                    <img src="<?php echo esc_url($tab['icon']['url']); ?>" alt="" class="w-5 h-5">

                                <?php endif; ?>

                                <?php echo esc_html($tab['tab_title']); ?>

                            </button>

                        <?php endforeach; ?>

                    </div>



                    <!-- Tab Content -->

                    <div class="events-tabs-content">

                        <?php foreach($tabs as $index => $tab): ?>

                            <div class="events-tab-content <?php echo $index === 0 ? 'active' : 'hidden'; ?>" 

                                 data-events-content="<?php echo $index; ?>">

                                

                                <!-- Description -->

                                <div class="mb-8">

                                    <p class="text-base md:text-lg text-white leading-relaxed">

                                        <?php echo esc_html($tab['description']); ?>

                                    </p>

                                </div>



                           


                            </div>

                        <?php endforeach; ?>

                             <!-- Stats -->

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                                    <?php if($stats): ?>

                                        <?php foreach($stats as $stat): ?>

                                            <div class="flex items-start gap-3">

                                                <?php if($stat['icon']): ?>

                                                    <img src="<?php echo esc_url($stat['icon']['url']); ?>" 

                                                         alt="" 

                                                         class="w-8 h-8 flex-shrink-0">

                                                <?php endif; ?>

                                                <div>

                                                    <div class="text-sm text-white/80 mb-1">

                                                        <?php echo esc_html($stat['label']); ?>

                                                    </div>

                                                    <div class="text-xl md:text-2xl text-gold font-semibold font-geologica">

                                                        <?php echo esc_html($stat['value']); ?>

                                                    </div>

                                                </div>

                                            </div>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </div>


                    </div>

                </div>


                <!-- Right - Content -->

                <div class="order-1 lg:order-2">

                    <div class="events-tabs-gallery">

                        <?php foreach($tabs as $index => $tab): ?>

                            <div class="events-gallery-item <?php echo $index === 0 ? 'active' : 'hidden'; ?>" 

                                 data-gallery="<?php echo $index; ?>">

                                <?php if($tab['images']): ?>

                                    <!-- Main Image -->

                                    <div class="rounded-2xl overflow-hidden w-full h-auto mb-4">

                                        <img src="<?php echo esc_url($tab['images'][0]['sizes']['large']); ?>" 

                                             alt="<?php echo esc_attr($tab['tab_title']); ?>"

                                             class="w-full h-full object-cover events-main-image-<?php echo $index; ?>">

                                    </div>



                                    <!-- Thumbnails -->

                                    <div class="flex gap-3 flex-wrap justify-center md:justify-start">

                                        <?php foreach($tab['images'] as $img_index => $image): ?>

                                            <button class="w-16 h-16 md:w-20 md:h-20 rounded-lg overflow-hidden border-2 transition-all duration-300 hover:border-gold hover:scale-105 <?php echo $img_index === 0 ? 'border-gold' : 'border-transparent'; ?> events-thumb-<?php echo $index; ?>"

                                                    onclick="switchEventsImage(<?php echo $index; ?>, <?php echo $img_index; ?>, '<?php echo esc_url($image['sizes']['large']); ?>')">

                                                <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" 

                                                     alt=""

                                                     class="w-full h-full object-cover">

                                            </button>

                                        <?php endforeach; ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

                



            </div>

        <?php endif; ?>



    </div>

</section>



<script>

    /**

 * SPA & Wellness Tabs

 */







/**

 * Events & Conference Tabs

 */

function switchEventsTab(tabIndex) {

    // Update tab buttons

    const tabButtons = document.querySelectorAll('.events-tab-btn');

    tabButtons.forEach((btn, index) => {

        if (index === tabIndex) {

            btn.classList.add('bg-green', 'text-gold', 'border-gold');

            btn.classList.remove('bg-transparent');

        } else {

            btn.classList.remove('bg-green', 'text-gold');

            btn.classList.add('bg-transparent', 'text-gold', 'border-gold');

        }

    });



    // Update content

    const tabContents = document.querySelectorAll('.events-tab-content');

    tabContents.forEach((content, index) => {

        if (index === tabIndex) {

            content.classList.remove('hidden');

            content.classList.add('active');

        } else {

            content.classList.add('hidden');

            content.classList.remove('active');

        }

    });



    // Update gallery

    const galleries = document.querySelectorAll('.events-gallery-item');

    galleries.forEach((gallery, index) => {

        if (index === tabIndex) {

            gallery.classList.remove('hidden');

            gallery.classList.add('active');

        } else {

            gallery.classList.add('hidden');

            gallery.classList.remove('active');

        }

    });

}



function switchEventsImage(tabIndex, imageIndex, imageUrl) {

    // Update main image

    const mainImage = document.querySelector(`.events-main-image-${tabIndex}`);

    if (mainImage) {

        mainImage.src = imageUrl;

    }



    // Update thumbnail borders

    const thumbs = document.querySelectorAll(`.events-thumb-${tabIndex}`);

    thumbs.forEach((thumb, index) => {

        if (index === imageIndex) {

            thumb.classList.add('border-gold');

            thumb.classList.remove('border-transparent');

        } else {

            thumb.classList.remove('border-gold');

            thumb.classList.add('border-transparent');

        }

    });

}

</script>