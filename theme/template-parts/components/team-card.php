<?php

/**

 * Team Member Card Component

 */



$member = $args['member'] ?? null;

if (!$member) return;

?>



<div class="team-card group h-full">

    <div class="grid md:grid-cols-2 rounded-3xl overflow-hidden bg-green-dark hover:shadow-2xl transition-all duration-300 h-full">

        

        <!-- Photo -->

        <div class=" relative overflow-hidden aspect-[3/4] sm:aspect-auto">

            <?php if($member['photo']): ?>

                <img src="<?php echo esc_url($member['photo']['sizes']['large']); ?>" 

                     alt="<?php echo esc_attr($member['name']); ?>"

                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

            <?php endif; ?>

        </div>



        <!-- Info -->

        <div class=" bg-green p-6 md:p-8 flex flex-col justify-between">

            <!-- Name & Position -->

            <div class="mb-4">

                <?php if($member['name']): ?>

                    <h3 class="text-2xl md:text-3xl text-gold font-geologica font-semibold mb-3 leading-tight">

                        <?php echo esc_html($member['name']); ?>

                    </h3>

                <?php endif; ?>



                <?php if($member['position']): ?>

                    <div class="flex items-center gap-2 mb-2">

                        <svg class="w-5 h-5 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                        <p class="text-base md:text-lg text-white font-medium uppercase">

                            <?php echo esc_html($member['position']); ?>

                        </p>

                    </div>

                <?php endif; ?>



                <?php if($member['subtitle']): ?>

                    <p class="text-sm md:text-base text-white">

                        <?php echo esc_html($member['subtitle']); ?>

                    </p>

                <?php endif; ?>

            </div>



            <!-- Description -->

            <?php if($member['description']): ?>

                <div class="text-sm md:text-base text-white leading-relaxed">

                    <?php echo wp_kses_post($member['description']); ?>

                </div>

            <?php endif; ?>

        </div>



    </div>

</div>