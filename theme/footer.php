<footer class="relative bg-green-darkest text-gold-light overflow-hidden">

	<!-- Decorative pattern (right) -->
	<div class="hidden lg:block absolute top-0 right-0 h-full w-[180px]
	            bg-[url('/wp-content/themes/your-theme/assets/pattern.svg')]
	            bg-repeat-y bg-right opacity-80 pointer-events-none"></div>

	<div class="relative z-10 max-w-7xl mx-auto px-6 py-20">

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-16 items-start">

			<!-- CONTACTS -->
			<div class="space-y-6 text-[16px] leading-[140%]">
				<h4 class="text-gold font-semibold text-[18px]">
					Контакти
				</h4>

				<div>
					<a href="tel:+380676700242" class="block hover:text-white">
						+38 067 67 00 242
					</a>
					<a href="mailto:info@grushovica.com" class="block mt-2 hover:text-white">
						info@grushovica.com
					</a>
				</div>

				<p>
					Боринська громада, с. Нижній Турів,<br>
					Самбірський р-н, Львівська область.
				</p>

				<div class="flex gap-4 pt-2">
					<a href="#" aria-label="Facebook">
						<img src="<?= get_template_directory_uri();?>/assets/images/fb.svg" class="h-6">
					</a>
					<a href="#" aria-label="Instagram">
						<img src="<?= get_template_directory_uri();?>/assets/images/instagram.svg" class="h-6">
					</a>
				</div>
			</div>

			<!-- CENTER LOGO -->
			<div class="flex flex-col items-center text-center gap-4">
				<img src="<?= get_template_directory_uri();?>/assets/images/logo-footer.png"
				     alt="Gruszovica"
				     class="h-150px">

				<!-- <div class="text-[12px] tracking-[0.3em] text-gold-light">
					EST. 2026
				</div>

				<div class="text-[36px] font-normal leading-[120%] text-white">
					GRUSZOVICA
				</div>

				<div class="text-[12px] tracking-[0.3em] uppercase">
					Eco retreat & spa resort
				</div> -->
			</div>

			<!-- FORM -->
			<div class="lg:justify-self-end w-full max-w-[420px]">
				<?php
				echo do_shortcode('[contact-form-7 id="d13ca59" title="Forma footer"]');
				?>
			</div>

		</div>

		<!-- Bottom -->
		<div class="mt-20 pt-6 border-t border-green
		            flex flex-col lg:flex-row justify-between text-[14px] gap-4">

			<a href="#" class="hover:text-white">
				Політика конфіденційності
			</a>

			<div>
				Copyright © Grushovica 2026
			</div>
		</div>

	</div>

</footer>
<style>
	.call-form {
    background: #25583F;
    border-radius: 28px;
    padding: 40px;
    box-shadow: 0 0 60px rgba(0,0,0,0.35);
    color: #EED0A0;
}

.call-form h3 {
    font-size: 28px;
    font-weight: 600;
    text-align: center;
    margin-bottom: 32px;
}

.call-form__fields {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.call-form label {
    display: flex;
    flex-direction: column;
    font-size: 16px;
}

.call-form input[type="text"],
.call-form input[type="tel"] {
    background: transparent;
    border: none;
    border-bottom: 1px solid #EED0A0;
    padding: 12px 0;
    outline: none;
    color: #FFFCF6;
    font-size: 16px;
	max-width: 100%;
}

.call-form input::placeholder { color: #EED0A080; }

.call-form__acceptance {
    flex-direction: row !important;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    line-height: 1.4;
}

.call-form input[type="submit"] {
    width: 100%;
    background: #D2873C;
    color: #FFFCF6;
    font-weight: 600;
    padding: 16px;
    border-radius: 9999px;
    border: none;
    cursor: pointer;
    transition: background 0.3s;
    font-size: 16px;
}

.call-form input[type="submit"]:hover { background: #EBA043; }
</style>
<?php wp_footer(); ?>
<?php get_template_part('./template-parts/components/popup-early-investors') ?>
</body>
</html>
