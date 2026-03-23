<?php

/**

 * Layout: Ресторани, кав'ярні, дистилярня

 */



$title = get_sub_field('restaurants_title');

$items = get_sub_field('restaurants_items');

?>



<section class="py-16 m bg-green-darkest relative overflow-hidden" id="restaurants">

    <!-- Декоративні елементи - орнамент -->

    <div class="absolute top-0 right-0 w-48 h-48 opacity-30 pointer-events-none">

        <!-- Орнамент SVG -->

    </div>

    <div class="absolute bottom-0 left-0 w-48 h-48 opacity-30 pointer-events-none">

        <!-- Орнамент SVG -->

    </div>



    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">

        

        <!-- Заголовок -->

        <?php if($title): ?>

            <h2 class="text-3xl md:text-4xl lg:text-[42px] leading-tight text-gold font-geologica font-semibold mb-12 md:mb-16 text-center">

                <?php echo esc_html($title); ?>

            </h2>

        <?php endif; ?>



        <?php if($items): ?>

            <!-- Grid -->

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 items-stretch">

    <?php foreach($items as $index => $item): ?>
        <div class="restaurant-card group">
            <div class="grid  gap-0 rounded-2xl overflow-hidden bg-green-dark h-full">

                <!-- Left - Image -->
                <div class="relative">
                    <?php if($item['images']): ?>
                        <img src="<?php echo esc_url($item['images'][0]['sizes']['large']); ?>"
                             alt="<?php echo esc_attr($item['title']); ?>"
                             class="w-full h-[230px] md:h-[320px] object-cover restaurant-main-image-<?php echo $index; ?>">

                        <div class="absolute bottom-4 left-4 flex gap-2">
                            <?php foreach($item['images'] as $img_index => $image): ?>
                                <button class="md:w-20 md:h-20 cursor-pointer w-12 h-12 rounded-lg overflow-hidden border-2 transition-all duration-300 hover:border-gold bg-white/10 backdrop-blur-sm <?php echo $img_index === 0 ? 'border-gold' : 'border-white/30'; ?> restaurant-thumb-<?php echo $index; ?>"
                                        onclick="switchRestaurantImage(<?php echo $index; ?>, <?php echo $img_index; ?>, '<?php echo esc_url($image['sizes']['large']); ?>')">
                                    <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" alt="" class="w-full h-full object-cover">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right - Content -->
                <div class="p-6 md:p-8 bg-green flex flex-col justify-between">
                    <div class="mb-4">
                        <h3 class="text-2xl md:text-3xl text-gold font-geologica font-semibold leading-tight">
                            <?php echo esc_html($item['title']); ?>
                        </h3>
                    </div>

                    <div class="mb-6 flex-grow">
                        <p class="text-sm md:text-base text-white leading-relaxed">
                            <?php echo esc_html($item['description']); ?>
                        </p>
                    </div>

                    <?php if($item['features']): ?>
                        <div class="space-y-3">
                            <?php foreach($item['features'] as $feature): ?>
                                <div class="flex items-start gap-3">
                                    <?php if($feature['icon']): ?>
                                        <img src="<?php echo esc_url($feature['icon']['url']); ?>" alt="" class="w-5 h-5 flex-shrink-0 mt-0.5">
                                    <?php endif; ?>
                                    <span class="text-sm md:text-base text-gold"><?php echo esc_html($feature['text']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    <?php endforeach; ?>

</div>

        <?php endif; ?>



    </div>

</section>



<script>

    /**

 * Restaurants Gallery Switcher

 */

function switchRestaurantImage(itemIndex, imageIndex, imageUrl) {

    // Update main image

    const mainImage = document.querySelector(`.restaurant-main-image-${itemIndex}`);

    if (mainImage) {

        mainImage.src = imageUrl;

    }



    // Update thumbnail borders

    const thumbs = document.querySelectorAll(`.restaurant-thumb-${itemIndex}`);

    thumbs.forEach((thumb, index) => {

        if (index === imageIndex) {

            thumb.classList.add('border-gold');

            thumb.classList.remove('border-white/30');

        } else {

            thumb.classList.remove('border-gold');

            thumb.classList.add('border-white/30');

        }

    });

}

</script>