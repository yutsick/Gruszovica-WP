<?php

/**

 * Layout: Заходи та конференц-сервіс (Tabs)

 */



$title = get_sub_field('spa_title');

$subtitle = get_sub_field('spa_subtitle');

$tabs = get_sub_field('spa_tabs');

$stats = get_sub_field('stats');

?>



<section class="py-16  bg-green-darkest" id="wellness">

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

                    <div class="spa-tabs-gallery">

                        <?php foreach($tabs as $index => $tab): ?>

                            <div class="spa-gallery-item <?php echo $index === 0 ? 'active' : 'hidden'; ?>" 

                                 data-gallery="<?php echo $index; ?>">

                                <?php if($tab['images']): ?>

                                    <!-- Main Image -->

                                    <div class="rounded-2xl overflow-hidden aspect-[4/3] mb-4">

                                        <img src="<?php echo esc_url($tab['images'][0]['sizes']['large']); ?>" 

                                             alt="<?php echo esc_attr($tab['tab_title']); ?>"

                                             class="w-full h-full object-cover spa-main-image-<?php echo $index; ?>">

                                    </div>



                                    <!-- Thumbnails -->

                                    <div class="flex gap-3 flex-wrap justify-center md:justify-start">

                                        <?php foreach($tab['images'] as $img_index => $image): ?>

                                            <button class="w-16 h-16 md:w-20 md:h-20 rounded-lg overflow-hidden border-2 transition-all duration-300 hover:border-gold hover:scale-105 <?php echo $img_index === 0 ? 'border-gold' : 'border-transparent'; ?> spa-thumb-<?php echo $index; ?>"

                                                    onclick="switchSpaImage(<?php echo $index; ?>, <?php echo $img_index; ?>, '<?php echo esc_url($image['sizes']['large']); ?>')">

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



                <!-- Right - Content -->

                <div class="order-1 lg:order-2">

                    <!-- Subtitle -->

                    <?php if($subtitle): ?>

                        <p class="text-base md:text-lg text-white mb-6">

                            <?php echo esc_html($subtitle); ?>

                        </p>

                    <?php endif; ?>



                    <!-- Tab Buttons -->

                    <div class="tab-buttons flex flex-wrap gap-3 md:gap-4 mb-8">

                        <?php foreach($tabs as $index => $tab): ?>

                            <button class="w-full justify-center md:justify-start spa-tab-btn px-6 py-3 rounded-[10px] border-2 transition-all duration-300 flex items-center gap-2 text-base md:text-lg font-medium <?php echo $index === 0 ? 'bg-green text-gold border-gold' : 'bg-transparent text-gold border-gold hover:bg-green'; ?>"

                                    data-spa-tab="<?php echo $index; ?>"

                                    onclick="switchSpaTab(<?php echo $index; ?>)">

                                <?php if($tab['icon']): ?>

                                    <img src="<?php echo esc_url($tab['icon']['url']); ?>" alt="" class="w-5 h-5">

                                <?php endif; ?>

                                <?php echo esc_html($tab['tab_title']); ?>

                            </button>

                        <?php endforeach; ?>

                    </div>



                    <!-- Tab Content -->

                    <div class="spa-tabs-content">

                        <?php foreach($tabs as $index => $tab): ?>

                            <div class="spa-tab-content <?php echo $index === 0 ? 'active' : 'hidden'; ?>" 

                                 data-spa-content="<?php echo $index; ?>">

                                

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



            </div>

        <?php endif; ?>



    </div>

</section>



<script>

    /**

 * SPA & Wellness Tabs

 */

function switchSpaTab(tabIndex) {
    // Кнопки
    document.querySelectorAll('.spa-tab-btn').forEach((btn, index) => {
        btn.classList.toggle('bg-green', index === tabIndex);
        btn.classList.toggle('bg-transparent', index !== tabIndex);
    });

    // Контент
    document.querySelectorAll('.spa-tab-content').forEach((content, index) => {
        content.classList.toggle('hidden', index !== tabIndex);
        content.classList.toggle('active', index === tabIndex);
    });

    // Галерея 
    document.querySelectorAll('.spa-gallery-item').forEach((gallery, index) => {
        gallery.classList.toggle('hidden', index !== tabIndex);
        gallery.classList.toggle('active', index === tabIndex);
    });
}



function switchSpaImage(tabIndex, imageIndex, imageUrl) {

    // Update main image

    const mainImage = document.querySelector(`.spa-main-image-${tabIndex}`);

    if (mainImage) {

        mainImage.src = imageUrl;

    }



    // Update thumbnail borders

    const thumbs = document.querySelectorAll(`.spa-thumb-${tabIndex}`);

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