<?php
/**
 * Layout: Всесезонний простір (Slider)
 */

$title = get_sub_field('seasons_title');
$subtitle = get_sub_field('seasons_subtitle');
$slides = get_sub_field('seasons_slides');
?>

<section class="py-16  bg-green-darkest relative overflow-hidden" id="seasons">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Header -->
        <div class="text-center mb-12 md:mb-16">
            <?php if($title): ?>
                <h2 class="text-3xl md:text-4xl lg:text-5xl leading-tight text-gold font-geologica font-semibold mb-4 md:mb-6">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>

            <?php if($subtitle): ?>
                <p class="text-base md:text-lg lg:text-xl text-white max-w-4xl mx-auto">
                    <?php echo esc_html($subtitle); ?>
                </p>
            <?php endif; ?>
        </div>

        <?php if($slides): ?>
            <!-- Swiper Container -->
            <div class="seasons-slider-wrapper relative">
                <div class="swiper seasons-swiper">
                    <div class="swiper-wrapper">
                        
                        <?php foreach($slides as $slide): ?>
                            <div class="swiper-slide">
                                <div class="slide-card group">
                                    <!-- Image -->
                                    <?php if($slide['image']): ?>
                                        <div class="slide-image relative overflow-hidden rounded-3xl mb-4 aspect-[4/3]">
                                            <img src="<?php echo esc_url($slide['image']['sizes']['large']); ?>" 
                                                 alt="<?php echo esc_attr($slide['title']); ?>"
                                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                            
                                            <!-- Overlay on hover -->
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Title -->
                                    <?php if($slide['title']): ?>
                                        <h3 class="text-xl md:text-2xl text-white font-geologica font-medium leading-tight">
                                            <?php echo esc_html($slide['title']); ?>
                                        </h3>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- Navigation Arrows (Optional - можна прибрати) -->
                <div class="swiper-button-prev seasons-prev hidden md:flex"></div>
                <div class="swiper-button-next seasons-next hidden md:flex"></div>

                <!-- Pagination (Optional) -->
                <div class="swiper-pagination seasons-pagination mt-8"></div>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
    /**
 * Seasons Slider (Swiper)
 */

document.addEventListener('DOMContentLoaded', function() {
    const seasonsSlider = document.querySelector('.seasons-swiper');
    
    if (seasonsSlider && typeof Swiper !== 'undefined') {
        new Swiper('.seasons-swiper', {
            // Autoplay
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            
            // Speed
            speed: 800,
            
            // Loop
            loop: true,
            
            // Slides per view
            slidesPerView: 1,
            spaceBetween: 20,
            
            // Responsive breakpoints
            breakpoints: {
                // Mobile landscape & Tablet
                640: {
                    slidesPerView: 2,
                    spaceBetween: 24,
                },
                // Tablet landscape
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                // Desktop
                1280: {
                    slidesPerView: 3.5,
                    spaceBetween: 32,
                },
            },
            
            // Navigation arrows
            navigation: {
                nextEl: '.seasons-next',
                prevEl: '.seasons-prev',
            },
            
            // Pagination
            pagination: {
                el: '.seasons-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            
            // Grab cursor
            grabCursor: true,
            
            // Centered slides (optional)
            centeredSlides: false,
            
            // Free mode (optional - smooth scrolling)
            freeMode: false,
        });
    }
});
</script>

<style>
    /* Контейнер для стрілок, щоб вони були поверх слайдера */
    .seasons-slider-wrapper {
        position: relative;
    }

    /* Кнопки: білі, по центру КАРТИНКИ (40% висоти блоку, бо знизу ще заголовок) */
    .seasons-prev, 
    .seasons-next {
        color: #fff !important;
        top: 40% !important; 
        transform: translateY(-100%) !important;
        margin-top: 0 !important;
        width: 50px !important;
        height: 50px !important;
        background: rgba(255,255,255, 0.1); /* Легкий фон для видимості */
        border-radius: 50%;
        backdrop-filter: blur(4px);
        transition: all 0.3s ease;
    }

    .seasons-prev:hover, 
    .seasons-next:hover {
        background: rgba(255,255,255, 0.3);
    }

    /* Робимо стрілки меншими (стандартні завеликі) */
    .seasons-prev:after, 
    .seasons-next:after {
        font-size: 20px !important;
    }

    /* Зміщуємо їх трохи до країв, щоб не закривали контент */
    .seasons-prev { left: 10px !important; }
    .seasons-next { right: 10px !important; }

    /* ПАГІНАЦІЯ (Буліти) */
    /* Жовті (gold), активний — темніший */
    .seasons-pagination.swiper-pagination-bullets {
        position: relative !important;
        bottom: 0 !important;
        margin-top: 40px !important;
    }

    /* Неактивний буліт (Жовтий з прозорістю) */
    .seasons-pagination .swiper-pagination-bullet {
        background: #D4A373 !important; /* Твій gold колір */
        opacity: 0.5;
        width: 10px;
        height: 10px;
    }

    /* Активний буліт (Темно-жовтий / Насичений) */
    .seasons-pagination .swiper-pagination-bullet-active {
        background: #B08968 !important; /* Темніший відтінок */
        opacity: 1;
        transform: scale(1.2);
    }
</style>