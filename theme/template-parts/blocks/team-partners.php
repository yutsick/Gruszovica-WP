<?php

/**

 * Layout: Команда та партнери

 */



$title = get_sub_field('team_title');

$members = get_sub_field('team_members');

$decoration = get_sub_field('team_decoration');

?>



<section class="py-16  bg-green-darkest relative overflow-hidden" id="team">

    <!-- Decoration - Pears -->

    <?php if($decoration): ?>

        <div class="absolute bottom-0 right-0 w-40 h-48 md:w-56 md:h-64 lg:w-72 lg:h-80 z-10 pointer-events-none">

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



        <?php if($members): ?>

            <!-- Desktop Grid -->

            <div class="hidden md:grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">

                <?php foreach($members as $member): ?>

                    <?php get_template_part('template-parts/components/team-card', null, array('member' => $member)); ?>

                <?php endforeach; ?>

            </div>



            <!-- Mobile Slider -->

            <div class="md:hidden team-slider-wrapper">

                <div class="swiper team-swiper">

                    <div class="swiper-wrapper">

                        <?php foreach($members as $member): ?>

                            <div class="swiper-slide">

                                <?php get_template_part('template-parts/components/team-card', null, array('member' => $member)); ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>



                <!-- Pagination -->

                <div class="swiper-pagination team-pagination mt-8"></div>

            </div>

        <?php endif; ?>



    </div>

</section>

<script>

    /**

 * Team & Partners Slider (Mobile)

 */



document.addEventListener('DOMContentLoaded', function() {

    const teamSlider = document.querySelector('.team-swiper');

    

    if (teamSlider && typeof Swiper !== 'undefined') {

        new Swiper('.team-swiper', {

            slidesPerView: 1,

            spaceBetween: 20,

            // Pagination

            pagination: {

                el: '.team-pagination',

                clickable: true,

                dynamicBullets: true,

            },

            // Speed

            speed: 600,

            // Loop

            loop: false,

            // Grab cursor

            grabCursor: true,

            // Effect

            effect: 'slide',

            

            // Auto height

            autoHeight: true,

        });

    }

});

</script>

<style>
        .team-pagination.swiper-pagination-bullets {
        position: relative !important;
        bottom: 0 !important;
        margin-top: 40px !important;
    }

    /* Неактивний буліт (Жовтий з прозорістю) */
    .team-pagination .swiper-pagination-bullet {
        background: #D4A373 !important; /* Твій gold колір */
        opacity: 0.5;

    }

</style>