<?php
/**
 * HERO BLOCK
 * Flexible Content layout: hero
 */

$slides = get_sub_field('hero_slider');
?>

<section class="bg-green-darkest relative overflow-hidden p-4 md:px-6 md:pt-12 md:pb-0">
<div class="relative overflow-hidden rounded-[32px] min-h-[530px] md:h-[660px]">

	<!-- Background Swiper -->
	<div class="absolute inset-0 z-0">
		<?php if ($slides): ?>
			<div class="swiper hero-bg-swiper w-full h-full">
				<div class="swiper-wrapper">
					<?php foreach ($slides as $slide): ?>
						<div class="swiper-slide">
							<img src="<?php echo esc_url($slide['url']); ?>"
								 alt="<?php echo esc_attr($slide['alt']); ?>"
								 class="w-full h-full object-cover">
						</div>
					<?php endforeach; ?>
				</div>
				<!-- Pagination dots -->
				<div class="hero-bg-pagination absolute bottom-6 justify-center flex gap-2 z-10"></div>
			</div>
		<?php endif; ?>
		<div class="absolute inset-0 bg-black/40 z-10 pointer-events-none"></div>
	</div>

	<div class="max-w-7xl mx-auto flex justify-between items-stretch md:items-end min-h-[530px] md:h-[660px] relative z-20">
		<div class="md:h-full relative pt-10 pb-4 md:pb-20 flex flex-col md:justify-between z-10 px-4 text-white">

			<!-- Calculator trigger -->
			<button type="button"
					data-open-calculator
					class="text-[15px] md:text-[18px] inline-flex items-center gap-3 px-6 py-3 rounded-[10px]
						bg-green border border-gold
						text-white font-semibold md:mb-10 mb-4 cursor-pointer w-fit">
				<span>
					<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-calc.png" alt="">
				</span>
				Калькулятор інвестора
			</button>

			<div class="">
				<h1 class="md:max-w-xl  md:text-[32px] leading-[1.2]">
					<?php echo esc_html(get_sub_field('hero_title')); ?>
					<br>
					<span class="text-gold-light">
						<?php echo esc_html(get_sub_field('hero_highlight')); ?>
					</span>
				</h1>

				<?php if ($payback = get_sub_field('hero_payback')): ?>
					<div class="flex justify-center md:justify-start">
						<div class="mt-4 inline-flex items-center gap-4
									bg-gold text-white
									px-3 md:px-6 py-1 md:py-2 rounded-[10px] text-[18px] md:text-[32px] md:font-normal">
							<span>
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-graph.png" alt="" class="md:h-10 h-4">
							</span>
							<?php echo esc_html($payback); ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="md:mt-5 md:text-start text-center font-bold md:text-[32px] text-[24px] mt-2 leading-[26px] text-gold-light md:text-white md:font-normal">
					Ваш гарантований дохід щомісяця від<br class="md:hidden">
					<span class="mt-2 mt:ml-1 font-semibold text-[32px] text-white"> $633</span>
				</div>

				<div class="mt-12 hidden md:flex flex-col lg:flex-row gap-6 ">
					<?php if ($cta1 = get_sub_field('hero_cta_primary')): ?>
						<a href="<?php echo esc_url($cta1['url']); ?>"
						   class="text-[18px] px-8 py-4 rounded-[10px] bg-green
								text-white font-semibold text-center getInvestOffer">
							<?php echo esc_html($cta1['title']); ?>
						</a>
					<?php endif; ?>

					<?php if ($cta2 = get_sub_field('hero_cta_secondary')): ?>
						<a href="<?php echo esc_url($cta2['url']); ?>"
						   class="text-[18px] px-8 py-4 rounded-[10px] border border-gold-light
								text-gold-light font-semibold text-center">
							<?php echo esc_html($cta2['title']); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

		</div>

		<!-- Location card -->
		<?php if ($location = get_sub_field('hero_location_text')): ?>
			<div class="hidden lg:block bg-gold/20 rounded-[24px] px-6 py-5 text-white max-w-sm z-10 mb-20">
				<div class="flex items-center gap-3">
					<span>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-pin.png" alt="">
					</span>
					<div class="flex-1">
						<?php echo wp_kses_post($location); ?>
					</div>
				</div>
				<div class="mt-4">
					<a href="https://maps.app.goo.gl/wh6hqCNtr3bBqs9B9" target="_blank"
					   class="w-full px-8 py-3 flex items-center gap-2 text-[17px] font-semibold rounded-[10px] border border-gold-light
								text-gold-light font-bold justify-center">
						<span><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-map.png" alt=""></span>
						<span>GRUSZOVICA на карті</span>
					</a>
				</div>
			</div>
		<?php endif; ?>
	</div>

</div>

	<div class="mt-6 mb-4 md:hidden flex flex-col lg:flex-row gap-6 text-[15px] md:text-[18px]">
		<?php if ($cta1 = get_sub_field('hero_cta_primary')): ?>
			<a href="<?php echo esc_url($cta1['url']); ?>"
			   class="px-8 py-4 rounded-[10px] bg-green
					text-white font-semibold text-center getInvestOffer">
				<?php echo esc_html($cta1['title']); ?>
			</a>
		<?php endif; ?>

		<?php if ($cta2 = get_sub_field('hero_cta_secondary')): ?>
			<a href="<?php echo esc_url($cta2['url']); ?>"
			   class="px-8 py-4 rounded-[10px] border border-gold-light
					text-gold-light font-semibold text-center">
				<?php echo esc_html($cta2['title']); ?>
			</a>
		<?php endif; ?>
	</div>

<?php get_template_part('template-parts/components/modal-investment-offer'); ?>

<!-- MODAL: Investment Calculator -->
<div data-calculator-modal="" class="fixed inset-0 z-[999] items-start justify-center bg-black/60 flex overflow-y-auto py-4 hidden">
  <div class="relative rounded-[32px] w-full max-w-[720px] mx-4 p-10 my-auto" style="background:#EFE8D3; color:#1C3B2A;">
    <button type="button" data-close-calculator
            class="absolute top-6 right-6 text-3xl leading-none opacity-60 hover:opacity-100">×</button>
    <h2 class="text-4xl font-bold mb-6">Калькулятор дохідності</h2>
    <p class="text-base leading-relaxed mb-10">
      Середня загрузка готелів в цьому районі становить 72%.
      Ви можете побачити, як буде змінюватись Ваш прибуток
      в залежності від заселеності номера протягом року.
    </p>
    <h3 class="text-xl font-bold mb-6">Середня заселеність номеру:</h3>
    <div class="mb-10">
      <div class="relative flex items-center justify-between mb-2">
        <span class="bg-[#1C3B2A] text-white text-sm font-semibold px-3 py-1 rounded-md">55%</span>
        <div id="calc-bubble"
             class="absolute -translate-x-1/2 bg-[#C8843A] text-white text-sm font-bold px-3 py-1 rounded-md"
             style="left:35%">72%</div>
        <span class="bg-[#1C3B2A] text-white text-sm font-semibold px-3 py-1 rounded-md">85%</span>
      </div>
      <div class="range-wrapper" style="position:relative; display:flex; align-items:center;">
        <div id="calc-pulse" style="position:absolute; width:18px; height:18px; border-radius:50%; pointer-events:none; top:50%; transform:translateY(-50%);"></div>
        <input id="calc-range" type="range" min="55" max="85" value="72"
               class="w-full h-2 rounded-full appearance-none cursor-pointer"
               style="accent-color:#C8843A;">
      </div>
      <div class="flex justify-between text-xs mt-1 opacity-60 px-0.5">
        <span>55</span><span>60</span><span>65</span><span>70</span>
        <span>75</span><span>80</span><span>85</span>
      </div>
    </div>
    <div class="rounded-[24px] px-8 py-6 text-white" style="background:#1C3B2A;">
      <div class="flex flex-col md:flex-row justify-between gap-6">
        <div>
          <p class="text-[17px] text-gold-light font-semibold">Очікуваний річний чистий прибуток</p>
          <p id="calc-profit" class="text-4xl font-bold mt-2">від: $7,800</p>
        </div>
        <div class="hidden md:block h-full border-r-2 border-gold-light"></div>
        <div>
          <p class="text-[17px] text-gold-light font-semibold">Очікуваний чистий прибуток в місяць</p>
          <p id="calc-profit-month" class="text-4xl font-bold mt-2">від: $7,800</p>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  #calc-range::-webkit-slider-thumb {width:28px; height:28px; border-radius:50%; background:#C8843A; cursor:pointer; margin-top: -5px;}
  #calc-range::-moz-range-thumb    {width:22px; height:22px; border-radius:50%; background:#C8843A; cursor:pointer; border:none;}
  #calc-range::-webkit-slider-runnable-track { height:8px; border-radius:4px; background: linear-gradient(to right, #C8843A var(--pct,35%), #a09070 var(--pct,35%)); }

  .range-wrapper { position: relative; display: flex; align-items: center; }
  .range-wrapper::after {
    content: '';
    position: absolute;
    width: 18px; height: 18px; border-radius: 50%;
    pointer-events: none;
    left: calc(var(--pct, 56.67%) * (100% - 18px) / 100% + 9px - 9px);
    top: 50%; transform: translateY(-50%);
    animation: pulse-thumb 2s ease-in-out infinite;
  }
  @keyframes pulse-thumb {
    0%, 100% { box-shadow: 0 0 0 0 rgba(200, 132, 58, 0.5); }
    50% { box-shadow: 0 0 0 14px rgba(200, 132, 58, 0); }
  }

  /* Hero Swiper pagination */
  .hero-bg-pagination .swiper-pagination-bullet {
    width: 10px;
    height: 10px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 50%;
    opacity: 1;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  .hero-bg-pagination .swiper-pagination-bullet-active {
    background: #fff;
    transform: scale(1.3);
  }
</style>

</section>

<script>
// Hero Background Swiper
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.hero-bg-swiper', {
        slidesPerView: 1,
        loop: true,
        speed: 800,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true,
        },
        pagination: {
            el: '.hero-bg-pagination',
            clickable: true,
        },
    });
});

// Modal
document.addEventListener('click', e => {
    const open = e.target.closest('[data-open-calculator]');
    const close = e.target.closest('[data-close-calculator]');
    const modal = document.querySelector('[data-calculator-modal]');
    if (!modal) return;
    if (open) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
    if (close || e.target === modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
});

// Calculator
(function(){
  const range = document.getElementById('calc-range');
  const bubble = document.getElementById('calc-bubble');
  const profit = document.getElementById('calc-profit');
  const profitMonth = document.getElementById('calc-profit-month');
  const wrapper = document.querySelector('.range-wrapper');

  function getProfit(v){ return v<=69?'$7,600':v<=79?'$7,800':'$8,100'; }
  function getProfitMonth(v){ return v<=69?'$630':v<=79?'$650':'$675'; }

  function update(){
    const v = +range.value;
    const pct = (v-55)/(85-55)*100;
    range.style.setProperty('--pct', pct+'%');
    bubble.style.left = pct+'%';
    bubble.textContent = v+'%';
    profit.textContent = 'від: '+getProfit(v);
    profitMonth.textContent = 'від: '+getProfitMonth(v);
    wrapper.style.setProperty('--pct', pct+'%');
    const trackWidth = range.offsetWidth - 18;
    document.getElementById('calc-pulse').style.left = (pct/100*trackWidth)+'px';
  }

  range.addEventListener('input', update);
  update();

  document.querySelector('[data-close-calculator]')
    .addEventListener('click', () => document.querySelector('[data-calculator-modal]').classList.replace('flex','hidden'));
})();
</script>