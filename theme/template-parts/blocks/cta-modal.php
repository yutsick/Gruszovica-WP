<?php
/**
 * Block: Gruszovica Character
 * ACF fields hardcoded for now
 */

$title       = 'Особливий характер<br>GRUSZOVICA';
$subtitle    = 'Еко-локація в Карпатах з власною дистилярнею';
$cta_text    = 'Дізнатися більше';
$bg_image    = get_template_directory_uri() . '/assets/images/cta-bg.png';

$modal_description = 'Це унікальна еко-локація в Карпатах, де поєднуються природа гір, ремісниче виробництво та гастрономічна культура. Простір створений для тих, хто шукає автентичний відпочинок у горах, тишу, чисте повітря та справжні локальні смаки. Центральною ідеєю проєкту є власна дистилярня та культура виробництва грушовиці за традиційними технологіями.';

$slides = [
    [
        'image' => get_template_directory_uri() . '/assets/images/cta-modal-1.png',
        'title' => 'Власна дистилярня',
        'text'  => 'На території комплексу працює власна дистилярня, де грушовиця виробляється методом подвійної та потрійної перегонки у мідних аламбіках. Для створення складного смаку використовується купаж кількох сортів груш, що забезпечує чистий аромат і тривалий післясмак. Це приклад ремісничого алкоголю преміального рівня, створеного в Карпатах.',
    ],
    [
        'image' => get_template_directory_uri() . '/assets/images/cta-modal-2.png',
        'title' => 'Персональна грушка біля кожного будиночку',
        'text'  => 'Біля кожного будинку росте власне грушеве дерево, щеплене на дикій лісовій грушці. Такий підхід дозволяє зберегти природну стійкість дерев та підкреслити зв\'язок проєкту з локальною екосистемою. Грушевий сад є невід\'ємною частиною концепції еко-відпочинку в Карпатах. ',
    ],
    [
        'image' => get_template_directory_uri() . '/assets/images/cta-modal-3.png',
        'title' => 'Спік-ізі бар «Стодола Мольфара»',
        'text'  => 'На території локації працює камерний спік-ізі бар «Стодола Мольфара» — простір для дегустації грушовиці та знайомства з різними стилями й витримками напою. Атмосфера бару поєднує карпатську автентику, вогонь, дерево та культуру повільного споживання. ',
    ],
];

$block_id = 'gruszovica-' . uniqid();
?>

<section class="gruszovica-character bg-green-darkest px-4 md:px-0" id="<?= $block_id; ?>">

    <div class="max-w-7xl mx-auto relative">

    <!-- Banner -->
        <div class="z-1 relative flex items-end md:items-center min-h-[330px] md:min-h-[120px] rounded-2xl  bg-cover bg-center overflow-hidden px-6 py-7 md:px-12 md:py-10"
            style="background-image: url('<?= esc_url($bg_image); ?>');">

            <div class=" relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between w-full gap-6">
                <div class="text-[#FFFCF6]">
                    <h2 class="text-2xl md:text-[28px] font-bold  not-only:leading-tight mb-5"><?= $title; ?></h2>
                    <p class="md:text-[21px] text-[17px]"><?= $subtitle; ?></p>
                </div>
                <button class="js-gruszovica-open shrink-0 px-8 py-3 border border-[#EED0A0] rounded-[10px] text-[#EED0A0] text-[17px] bg-transparent cursor-pointer transition-all duration-300 hover:bg-white/15 hover:border-white whitespace-nowrap"
                        data-target="<?= $block_id; ?>-modal">
                    <?= esc_html($cta_text); ?>
                </button>
            </div>
        </div>
        <div class="h-20 -mt-3" style="
        background-image: url('<?= get_template_directory_uri();?>/assets/images/pattern.png');
        background-size: contain;
        ">
            
        </div>
  

    </div>
    <!-- Modal -->
    <div class="gruszovica-modal fixed inset-0 z-[9999] flex items-center justify-center opacity-0 invisible transition-all duration-300"
         id="<?= $block_id; ?>-modal" aria-hidden="true">
        <div class="js-gruszovica-close absolute inset-0 bg-black/50"></div>
        <div class="gruszovica-modal__container relative max-w-[720px] w-full  max-h-[88vh] overflow-y-auto bg-[#EED0A0] rounded-2xl   md:px-10 md:pt-12 md:pb-8 translate-y-5 transition-transform duration-300">
            <button class="js-gruszovica-close absolute top-4 right-5 bg-transparent border-none text-3xl text-[#D2873C] cursor-pointer leading-none p-0 z-10" aria-label="Закрити">&times;</button>

            <!-- Desktop only: title + description above slider -->
            <div class="hidden md:block">
                <h2 class="text-2xl md:text-[42px] font-bold text-[#69471B] leading-tight mb-4"><?= $title; ?></h2>
                <p class="text-[15px] leading-relaxed text-[#69471B] mb-8"><?= esc_html($modal_description); ?></p>
            </div>

            <!-- Swiper -->
            <div class="swiper js-gruszovica-swiper pb-10">
                <div class="swiper-wrapper">
                    <!-- Mobile intro slide (title + description) -->
                    <div class="swiper-slide !h-auto gruszovica-intro-slide p-5 md:p-0">
                        <div class="flex flex-col justify-center min-h-[280px]">
                            <h2 class="text-[28px] font-bold text-[#69471B] leading-tight mb-4"><?= $title; ?></h2>
                            <p class="text-[15px] leading-relaxed text-[#69471B]"><?= esc_html($modal_description); ?></p>
                        </div>
                    </div>

                    <?php foreach ($slides as $slide) : ?>
                        <div class="swiper-slide !h-auto">
                            <div class="md:bg-white rounded-2xl overflow-hidden h-full flex flex-col shadow-sm">
                                <div class="w-full aspect-[4/3] overflow-hidden">
                                    <img class="w-full h-full object-cover block"
                                         src="<?= esc_url($slide['image']); ?>"
                                         alt="<?= esc_attr($slide['title']); ?>"
                                         loading="lazy">
                                </div>
                                <div class="p-5 md:p-6 flex-1">
                                    <h3 class="text-{21px} font-bold text-[#D2873C] leading-snug mb-3"><?= esc_html($slide['title']); ?></h3>
                                    <p class="text-[15px] leading-relaxed text-[#69471B]"><?= esc_html($slide['text']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
               
            </div>

            <!-- Navigation: mobile arrows + pagination -->
            <div class="flex items-center justify-between md:justify-center mt-5 p-8 md:p-0 ">
                <button class="gruszovica-btn-prev md:hidden w-10 h-10 rounded-full border-[1.5px] border-[#69471B] bg-transparent flex items-center justify-center cursor-pointer transition-colors duration-300 hover:bg-black/5 shrink-0" aria-label="Попередній">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#69471B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>

                <div class="swiper-pagination gruszovica-pagination !relative !w-auto mx-4"></div>

                <button class="gruszovica-btn-next md:hidden w-10 h-10 rounded-full border-[1.5px] border-[#69471B] bg-transparent flex items-center justify-center cursor-pointer transition-colors duration-300 hover:bg-black/5 shrink-0" aria-label="Наступний">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#69471B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>

            <!-- Desktop only: back button -->
            <div class="hidden md:block text-center mt-4">
                <button class="js-gruszovica-close inline-block px-10 py-2.5 border-[1.5px] border-[#69471B] rounded-full bg-transparent text-[15px] text-[#69471B] cursor-pointer transition-colors duration-300 hover:bg-black/5">
                    Назад
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .gruszovica-modal.is-open {
        opacity: 1;
        visibility: visible;
    }
    .gruszovica-modal.is-open .gruszovica-modal__container {
        transform: translateY(0);
    }
    .gruszovica-pagination .swiper-pagination-bullet {
        width: 10px;
        height: 10px;
        background: #FFFCF6;
        opacity: 1;
    }
    .gruszovica-pagination .swiper-pagination-bullet-active {
        background: #B8860B !important;
    }

    /* Hide intro slide on desktop */
    @media (min-width: 768px) {
        .gruszovica-intro-slide {
            display: none !important;
        }
    }

    /* Mobile arrow disabled state */
    .gruszovica-btn-prev:disabled,
    .gruszovica-btn-next:disabled {
        opacity: 0;
        pointer-events: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('<?= $block_id; ?>');
    if (!section) return;

    const modal = section.querySelector('.gruszovica-modal');
    const openBtn = section.querySelector('.js-gruszovica-open');
    const closeBtns = section.querySelectorAll('.js-gruszovica-close');
    const btnPrev = section.querySelector('.gruszovica-btn-prev');
    const btnNext = section.querySelector('.gruszovica-btn-next');
    let swiperInstance = null;

    function updateArrows() {
        if (!swiperInstance || !btnPrev || !btnNext) return;
        btnPrev.disabled = swiperInstance.isBeginning;
        btnNext.disabled = swiperInstance.isEnd;
    }

    function openModal() {
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        if (!swiperInstance) {
            swiperInstance = new Swiper(section.querySelector('.js-gruszovica-swiper'), {
                slidesPerView: 1,
                spaceBetween: 16,
                centeredSlides: true,
                pagination: {
                    el: section.querySelector('.gruszovica-pagination'),
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 1.1,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 1.3,
                        spaceBetween: 24,
                        centeredSlides: false,
                    },
                },
                on: {
                    init: updateArrows,
                    slideChange: updateArrows,
                },
            });

            btnPrev.addEventListener('click', () => swiperInstance.slidePrev());
            btnNext.addEventListener('click', () => swiperInstance.slideNext());
        } else {
            swiperInstance.update();
            updateArrows();
        }
    }

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    openBtn.addEventListener('click', openModal);
    closeBtns.forEach(btn => btn.addEventListener('click', closeModal));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
});
</script>