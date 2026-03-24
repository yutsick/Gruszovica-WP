<?php

/**

 * Layout: Будиночки (Інвестиційні пропозиції)

 * Template: layout-houses.php

 */



$houses = get_sub_field('houses');

?>



<section class="py-18  overflow-hidden bg-green-darkest" id="houses">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">

        <div class="text-center text-[#D2873C] text-[24px] md:text-[42px] font-semibold">Інвестиційна пропозиція</div>
        <div class="w-fit mx-auto bg-[#25583F] rounded-[10px] px-6 py-4 text-[15px] text-[#EED0A0] mt-6 mb-10">1 черга 15 будинків</div>

        <?php if($houses): ?>

            <div class="grid gap-8 relative z-10">
                <div class="absolute hidden md:block -top-[15%] -right-20 -z-1">
                    <img src="<?= get_template_directory_uri();?>/assets/images/alen.png" alt="">
                </div>

                <?php foreach($houses as $index => $house): ?>

                    <div class="bg-[#25583F] rounded-3xl p-6 md:p-8 grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

                            <!-- Right Column - Gallery -->

                        <div class="flex flex-col gap-4 ">

                            <?php if($house['images']): ?>

                                <!-- Головне зображення -->

                                <div class="rounded-2xl overflow-hidden aspect-video lg:aspect-[16/10]">

                                    <img src="<?php echo esc_url($house['images'][0]['sizes']['large']); ?>" 

                                         alt="<?php echo esc_attr($house['title']); ?>"

                                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-105 main-image-<?php echo $index; ?>"

                                         data-house-index="<?php echo $index; ?>">

                                </div>



                                <!-- Мініатюри -->

                                <div class="flex gap-3 flex-wrap justify-center md:justify-start">

                                    <?php foreach($house['images'] as $img_index => $image): ?>

                                        <button class="w-20 h-20 rounded-lg overflow-hidden border-2 transition-all duration-300 hover:border-gold hover:scale-105 <?php echo $img_index === 0 ? 'border-gold' : 'border-transparent'; ?> thumb-item-<?php echo $index; ?>"

                                                data-house-index="<?php echo $index; ?>"

                                                data-image-index="<?php echo $img_index; ?>"

                                                data-image-url="<?php echo esc_url($image['sizes']['large']); ?>"

                                                onclick="switchImage(<?php echo $index; ?>, <?php echo $img_index; ?>, '<?php echo esc_url($image['sizes']['large']); ?>')">

                                            <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" 

                                                 alt="<?php echo esc_attr($house['title']); ?> <?php echo $img_index + 1; ?>"

                                                 class="w-full h-full object-cover">

                                        </button>

                                    <?php endforeach; ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- Left Column - Info -->

                        <div class="flex flex-col ">

                            <!-- Заголовок -->

                            <div class="mb-6 flex md:block gap-4 items-center justify-between">

                                <h2 class="text-[24px]] md:text-4xl lg:text-[42px] leading-tight text-[#D2873C] font-geologica font-semibold md:mb-2">

                                    <?php echo esc_html($house['title']); ?>

                                </h2>

                                <div class="text-2xl md:text-3xl w-[70px] md:w-fit text-[#FFFCF6] font-geologica">

                                    <?php echo esc_html($house['area']); ?> м<sup>2</sup>

                                </div>

                            </div>



                            <!-- Опис -->

                            <div class="mb-6">

                                <p class="text-base text-[#FFFCF6] leading-relaxed">

                                    <?php echo esc_html($house['description']); ?>

                                </p>

                            </div>



                            <!-- Ціна -->

                            <div class="mb-8">

                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 font-semibold">

                                    <span class="md:text-[21px] text-[19px] text-[#EED0A0]">

                                        $ <?php echo esc_html($house['price_per_meter']); ?>/м<sup>2</sup>

                                    </span>

                                    <span class="md:text-[21px] text-[19px] text-[#EED0A0] ">

                                        повна вартість 

                                        <span class="text-[#D2873C] font-semibold">

                                            $<?php echo number_format($house['total_price'], 0, ' ', ' '); ?>

                                        </span>

                                    </span>

                                </div>

                            </div>



                            <!-- Статистика -->

                            <div class="flex flex-col gap-4">

                                <div class="flex  sm:flex-row sm:justify-between items-center gap-2">

                                    <div class="w-1/2 text-sm text-[#EED0A0] ">

                                        Прогнозована завантаженість

                                    </div>

                                    <div class="text-center w-1/2 bg-green-darkest/60 rounded-xl px-4 py-3  text-[21px] text-white font-semibold">

                                        <?php echo esc_html($house['occupancy']); ?>%

                                    </div>

                                </div>



                                <div class=" flex  sm:flex-row sm:justify-between items-center gap-2">

                                    <div class="w-1/2 text-sm text-[#EED0A0]">

                                        Дохід в рік

                                    </div>

                                    <div class="text-center w-1/2 bg-green-darkest/60 rounded-xl px-4 py-3 text-[21px] text-white font-semibold whitespace-nowrap">

                                        від $<?php echo number_format($house['income_year'], 0, ' ', ' '); ?>

                                    </div>

                                </div>



                                <div class="flex  sm:flex-row sm:justify-between items-center gap-2">

                                    <div class="w-1/2 text-sm text-[#EED0A0]">

                                        Дохід на ваш рахунок в місяць

                                    </div>

                                    <div class="text-center w-1/2 bg-green-darkest/60 rounded-xl px-4 py-3  text-[21px] text-white font-semibold">

                                        від $<?php echo esc_html($house['income_month']); ?>

                                    </div>

                                </div>



                                <div class=" flex  sm:flex-row sm:justify-between items-center gap-2">

                                    <div class="w-1/2 text-sm text-[#EED0A0]">

                                        Дохідність

                                    </div>

                                    <div class="text-center w-1/2 bg-green-darkest/60 rounded-xl px-4 py-3  text-[21px] text-white font-semibold">

                                        <?php echo esc_html($house['profitability']); ?>%

                                    </div>

                                </div>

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

 * Houses Gallery Image Switcher

 */



function switchImage(houseIndex, imageIndex, imageUrl) {

    // Знайти головне зображення

    const mainImage = document.querySelector(`.main-image-${houseIndex}`);

    

    // Знайти всі мініатюри цього будиночка

    const thumbs = document.querySelectorAll(`.thumb-item-${houseIndex}`);

    

    if (mainImage) {

        // Змінити головне зображення

        mainImage.src = imageUrl;

        

        // Оновити active клас на мініатюрах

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

}



// Ініціалізація при завантаженні

document.addEventListener('DOMContentLoaded', function() {

    console.log('Houses gallery initialized');

});

</script>