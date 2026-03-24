<!doctype html>
<html class="scroll-smooth" <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class('bg-white font-geologica scroll-smooth'); ?>>
<?php wp_body_open(); ?>

<header class="sticky top-0 z-50 w-full">

	<!-- DESKTOP HEADER -->
	<div class="hidden lg:flex items-center justify-between px-10 py-5 bg-green-dark">
		<div class="max-w-50">
		<!-- Logo -->
			<a href="#top" class="flex items-center">
				<?php
				if (has_custom_logo()) {
					the_custom_logo();
				} else {
					bloginfo('name');
				}
				?>
			</a>
		</div>
			<!-- Navigation -->
		<nav class="text-gold-light font-medium">
			<?php
			wp_nav_menu([
				'theme_location' => 'menu-1',
				'container'      => false,
				'menu_class'     => 'flex gap-8',
				'fallback_cb'    => false,
				'link_before'    => '<span class="hover:text-white transition">',
				'link_after'     => '</span>',
			]);
			?>
		</nav>

		<!-- Phone -->
		<?php $phone = get_field('phone', 'option'); ?>
		<?php if ($phone): ?>
			<a href="tel:<?= preg_replace('/\s+/', '', esc_attr($phone)); ?>"
			   class="flex items-center gap-3 px-6 py-3 rounded-[10px]
			          border border-gold
			          text-white font-semibold">
				<?= esc_html($phone); ?>
			</a>
		<?php endif; ?>
	</div>

	<!-- MOBILE HEADER -->
	<div class="flex lg:hidden items-center justify-between px-6 py-4 bg-green-darkest">
		<div class="max-w-50">
			<a href="#top" class="flex items-center">
				<?php
				if (has_custom_logo()) {
					the_custom_logo();
				} else {
					bloginfo('name');
				}
				?>
			</a>
			</div>
		<button id="mobileMenuOpen"
		        class="w-8 h-8 flex flex-col justify-center gap-[6px]">
			<span class="h-[2px] bg-gold-light"></span>
			<span class="h-[2px] bg-gold-light"></span>
			<span class="h-[2px] bg-gold-light"></span>
		</button>
	</div>

	<!-- MOBILE FULLSCREEN MENU -->
	<div id="mobileMenu"
	     class="fixed inset-0 bg-green-darkest text-gold-light
	            opacity-0 pointer-events-none transition-all duration-300
	            flex flex-col items-center justify-center overflow-y-auto">

		<button id="mobileMenuClose"
		        class="absolute top-6 right-6 text-3xl text-gold-light">
			✕
		</button>

		<div class="mb-10 mt-20 ">
	<img src="<?= get_template_directory_uri();?>/assets/images/logo-m.png" alt="" class="w-full max-w-[215px] mx-auto">
		</div>

		<nav class="text-gold-light font-medium">
			<?php
			wp_nav_menu([
				'theme_location' => 'menu-1',
				'container'      => false,
				'menu_class'     => 'flex flex-col items-center text-center gap-8',
				'fallback_cb'    => false,
				'link_before'    => '<span class="hover:text-white transition">',
				'link_after'     => '</span>',
			]);
			?>
		</nav>

		<?php if ($phone): ?>
			<a href="tel:<?= preg_replace('/\s+/', '', esc_attr($phone)); ?>"
			   class="my-12 px-8 py-4 rounded-[10px]
			          border border-gold
			          text-white font-semibold">
				<?= esc_html($phone); ?>
			</a>
		<?php endif; ?>

	</div>

</header>

<script>
document.addEventListener('DOMContentLoaded', () => {
	const menu = document.getElementById('mobileMenu');
	const open = document.getElementById('mobileMenuOpen');
	const close = document.getElementById('mobileMenuClose');

	if (open && close && menu) {
		open.onclick = () => {
			menu.classList.remove('opacity-0', 'pointer-events-none');
		};

		close.onclick = () => {
			menu.classList.add('opacity-0', 'pointer-events-none');
		};

		menu.querySelectorAll('a').forEach(link => {
			link.addEventListener('click', () => {
				menu.classList.add('opacity-0', 'pointer-events-none');
			});
		});
	}
});
</script>
