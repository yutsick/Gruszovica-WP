
<div class="py-8 bg-green-darkest flex justify-center text-[15px] md:text-[17px]">

	<a href="#" class="getInvestOffer px-8 py-4 rounded-[10px] bg-gold text-white font-semibold text-center getInvestOffer" >

							Отримати ексклюзивну пропозицію						
    </a>
<?php if ($cta2 = get_sub_field('hero_cta_secondary')): ?>

    <a href="<?= esc_url($cta2['url']); ?>"

    class="px-8 py-4 rounded-[10px] border border-gold-light

            text-gold-light font-semibold text-center">

        <?= esc_html($cta2['title']); ?>

    </a>

<?php endif; ?>



</div>