<?php

/**

 * ABOUT BLOCK

 * Flexible Content layout: about

 *

 * Очікувані поля (логічно):

 * - about_title

 * - about_text

 * - about_features (repeater)

 *   - icon

 *   - title

 *   - text

 * - about_gallery (repeater images)

 */

?>



<section class="relative bg-green-darkest text-white overflow-x-hidden px-4 md:px-6" id="about">

	<div class="max-w-7xl mx-auto">





		<!-- Decorative ornament (top mobile) -->

		<div class="lg:hidden absolute top-0 left-0 w-full h-[90px] bg-repeat-x bg-top opacity-80 pointer-events-none"
					style="background:url('<?=get_template_directory_uri();?>/assets/images/ornament-vertical.png')"></div>

		<div class="lg:hidden absolute -top-10 -right-6">
					<img class="max-w-[180px]" src="<?= get_template_directory_uri();?>/assets/images/yolka1.png" alt="">
				</div>

		<div class="relative z-10 mx-auto  py-20 ">



			<div class="flex flex-col lg:flex-row  items-start">



				<!-- LEFT: TEXT -->

				<div class="w-full lg:w-5/12">



					<h2 class="text-gold text-[24px] md:text-h2 mb-8 font-semibold">

						<?= esc_html(get_sub_field('about_title')); ?>

					</h2>

					<div class="space-y-6 text-[15px] md:text-[18px] leading-[150%]">
						<?= wp_kses_post(get_sub_field('about_text')); ?>
					</div>

					<!-- FEATURES -->

					<?php if (have_rows('about_features')): ?>
						<div class="space-y-4">
							<?php while (have_rows('about_features')): the_row(); ?>

								<div class="flex gap-4 items-start">

									<?php if ($icon = get_sub_field('icon')): ?>

										<img src="<?= esc_url($icon['url']); ?>"

											alt="<?= esc_attr($icon['alt']); ?>"

											class="w-8 h-8 mt-1">
									<?php endif; ?>

									<div>

										<h4 class="text-gold font-semibold text-[15px] md:text-h4 mb-1">
											<?= esc_html(get_sub_field('title')); ?>
										</h4>

										<p class="text-white/90 leading-[140%]">
											<?= esc_html(get_sub_field('text')); ?>
										</p>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>


	<!-- RIGHT: GALLERY -->

	<?php if (have_rows('about_gallery')): ?>



		<!-- DESKTOP GRID -->

		<?php
			$items = [];
			while (have_rows('about_gallery')): the_row();
				$items[] = ['image' => get_sub_field('image'), 'caption' => get_sub_field('caption')];
			endwhile;
			$row1 = array_slice($items, 0, 2);
			$row2 = array_slice($items, 2, 3);
			?>

		<div class="hidden lg:flex flex-col gap-6 justify-center flex-1 ml-4 ">
			
			<div class="flex gap-6 justify-center relative">
				<div class="absolute -top-20 -left-15">
					<img src="<?= get_template_directory_uri();?>/assets/images/yolka1.png" alt="">
				</div>
				<?php foreach (array_slice($items, 0, 2) as $item): ?>
					<div class="relative rounded-[24px] overflow-hidden flex-shrink-0" style="width:236px;height:285px">
						<img src="<?= esc_url($item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt']); ?>" class="w-full h-full object-cover">
						<div class="absolute inset-0 bg-black/20"></div>
						<?php if ($item['caption']): ?><div class="absolute bottom-4 left-4 right-4 text-sm text-white"><?= esc_html($item['caption']); ?></div><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="flex gap-6 justify-center">
				<?php foreach (array_slice($items, 2, 3) as $item): ?>
					<div class="relative rounded-[24px] overflow-hidden flex-shrink-0" style="width:236px;height:285px">
						<img src="<?= esc_url($item['image']['url']); ?>" alt="<?= esc_attr($item['image']['alt']); ?>" class="w-full h-full object-cover">
						<div class="absolute inset-0 bg-black/20"></div>
						<?php if ($item['caption']): ?><div class="absolute bottom-4 left-4 right-4 text-sm text-white"><?= esc_html($item['caption']); ?></div><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
				<!-- Decorative ornament (right / top) -->

		<div class="hidden lg:block absolute top-0 right-0 h-full w-[120px] bg-no-repeat bg-right opacity-80 -z-1 pointer-events-none"
		style="background:url('<?=get_template_directory_uri();?>/assets/images/ornament-vertical.png')"></div>
		</div>

	</div>



		<!-- MOBILE SWIPER -->

		<div class="lg:hidden mt-12">



			<div class="swiper aboutSwiper">

				<div class="swiper-wrapper">



					<?php while (have_rows('about_gallery')): the_row(); ?>

						<?php $image = get_sub_field('image'); ?>

						<?php if ($image): ?>

							<div class="swiper-slide">

								<div class="relative rounded-[24px] overflow-hidden">

									<img src="<?= esc_url($image['url']); ?>"

										alt="<?= esc_attr($image['alt']); ?>"

										class="w-full h-[320px] object-cover">

									<div class="absolute inset-0 bg-black/20"></div>



									<?php if ($caption = get_sub_field('caption')): ?>

										<div class="absolute bottom-8 left-4 right-4 text-sm">

											<?= esc_html($caption); ?>

										</div>

									<?php endif; ?>

								</div>

							</div>

						<?php endif; ?>

					<?php endwhile; ?>



				</div>



				<!-- pagination -->

				<div class="about swiper-pagination mt-4"></div>

			</div>



		</div>



	<?php endif; ?>





			</div>



		</div>

	</div>

</section>

<style>
	.about .swiper-pagination-bullet{
		background-color: #D9B172 !important;
		opacity: 0.5;
	}
	.about .swiper-pagination-bullet-active{
		background-color: #D9B172 !important;
		opacity: 1;
	}

	.about .swiper-slide-active{
		border: solid 2px #D2873C;
	}
</style>

<script>

document.addEventListener('DOMContentLoaded', () => {

	if (window.innerWidth < 1024) {

		new Swiper('.aboutSwiper', {

			slidesPerView: 1.6,

			spaceBetween: 16,
			draggable:true,
			centeredSlides: true,

			pagination: {

				el: '.about.swiper-pagination',

				clickable: true,

			},
			breakpoints: {
                    768: {
                        slidesPerView: 1.6,
                        spaceBetween: 20,
						centeredSlides: false,
                    },
                    1024: {
                        slidesPerView: 1.8,
                        spaceBetween: 24,
                        centeredSlides: false,
                    },
                },

		});

	}

});

</script>