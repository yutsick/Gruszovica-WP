<?php
/**
 * Layout: Будівельна готовність (Timeline)
 */

$title = get_sub_field('readiness_title');
$stages = get_sub_field('readiness_stages');
?>

<section class="py-16  bg-green-darkest relative overflow-hidden" id="readiness">
    <!-- Декор - гілка сосни -->
    <div class="absolute top-8 right-8 md:top-16 md:right-16 w-32 h-32 md:w-48 md:h-48 pointer-events-none z-10">
        <?php 
        $decoration = get_sub_field('readiness_decoration');
        if($decoration): ?>
            <img src="<?php echo esc_url($decoration['url']); ?>" alt="" class="w-full h-full object-contain">
        <?php endif; ?>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-[1400px]">
        
        <!-- Заголовок -->
        <?php if($title): ?>
            <h2 class="text-3xl md:text-4xl lg:text-[42px] leading-tight text-gold font-geologica font-semibold mb-12 md:mb-20 text-center">
                <?php echo esc_html($title); ?>
            </h2>
        <?php endif; ?>

        <?php if($stages): ?>
            <!-- Timeline Container -->
            <div class="relative">
                <!-- Desktop & Tablet - Horizontal Scroll -->
                <div class="readiness-timeline  overflow-x-scroll scrollbar-hide" id="readiness-timeline">
                    <div class=" inline-flex md:flex items-end gap-0 min-w-max md:min-w-0 md:w-full pb-8">
                        
                        <?php 
                        $last_completed = -1;
                        foreach($stages as $index => $stage):
                            if($stage['is_completed']) {
                                $last_completed = $index;
                            }
                        endforeach;

                        foreach($stages as $index => $stage): 
                            $is_completed = $stage['is_completed'];
                            $is_last = $index === count($stages) - 1;
                        ?>
                            <div class="readiness-stage flex flex-col items-center relative <?php echo !$is_last ? 'flex-1' : ''; ?>"
     data-stage-index="<?php echo $index; ?>"
     data-is-completed="<?php echo $is_completed ? 'true' : 'false'; ?>">

    <!-- Іконка -->
    <div class="mb-6 md:mb-8">
        <?php if($stage['icon']): ?>
            <img src="<?php echo esc_url($stage['icon']['url']); ?>"
                 alt="<?php echo esc_attr($stage['title']); ?>"
                 class="w-16 h-16 md:w-20 md:h-20 object-contain <?php echo $is_completed ? 'opacity-100' : 'opacity-50'; ?>">
        <?php endif; ?>
    </div>

    <!-- Назва етапу -->
    <div class="text-center mb-6 md:mb-8 px-2 w-32 md:w-40">
        <h3 class="text-sm md:text-base text-gold font-medium leading-tight">
            <?php echo esc_html($stage['title']); ?>
        </h3>
    </div>

   <!-- Circle + Line -->
<div class="relative flex items-center w-full">
    <!-- Connecting Line — full width of the stage, centered on circle -->
    <?php if(!$is_last): ?>
        <div class="absolute top-1/2 left-1/2 w-full h-1 -translate-y-1/2 <?php echo $is_completed ? 'bg-green' : 'bg-green-dark'; ?> hidden md:block"></div>
    <?php endif; ?>
    <?php if($index > 0): ?>
        <div class="absolute top-1/2 right-1/2 w-full h-1 -translate-y-1/2 <?php echo $stages[$index - 1]['is_completed'] ? 'bg-green' : 'bg-green-dark'; ?> hidden md:block"></div>
    <?php endif; ?>

    <!-- Circle -->
    <div class="mx-auto relative z-10">
        <div class="w-16 h-16 md:w-20 md:h-20 rounded-full flex items-center justify-center <?php echo $is_completed ? 'bg-green' : 'bg-green-dark'; ?>">
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center <?php echo $is_completed ? 'bg-gold' : 'bg-green'; ?>">
                <?php if($is_completed): ?>
                    <svg class="w-6 h-6 md:w-8 md:h-8 text-green-darkest" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- Mobile Scroll Indicator -->
                <div class="md:hidden text-center mt-6">
                    <p class="text-sm text-gold/60">← Прокрутіть для перегляду всіх етапів →</p>
                </div>
            </div>

            <!-- JavaScript data attribute для останнього завершеного етапу -->
            <script>
                var lastCompletedStage = <?php echo $last_completed; ?>;
            </script>
        <?php endif; ?>

    </div>
</section>

<script>
    /**
 * Construction Readiness Timeline
 * Auto-scroll to last completed stage on mobile
 */

document.addEventListener('DOMContentLoaded', function() {
    const timeline = document.getElementById('readiness-timeline');
    
    if (timeline && typeof lastCompletedStage !== 'undefined' && lastCompletedStage >= 0) {
        // Check if mobile
        if (window.innerWidth < 768) {
            // Find the last completed stage
            const stages = timeline.querySelectorAll('.readiness-stage');
            const lastCompleted = stages[lastCompletedStage];
            
            if (lastCompleted) {
                // Wait a bit for render, then scroll
                setTimeout(() => {
                    const stageOffset = lastCompleted.offsetLeft;
                    const containerWidth = timeline.offsetWidth;
                    const stageWidth = lastCompleted.offsetWidth;
                    
                    // Center the last completed stage
                    const scrollPosition = stageOffset - (containerWidth / 2) + (stageWidth / 2);
                    
                    timeline.scrollTo({
                        left: scrollPosition,
                        behavior: 'smooth'
                    });
                }, 300);
            }
        }
    }
});

// Re-check on window resize
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        // Re-trigger scroll logic if needed
        const timeline = document.getElementById('readiness-timeline');
        if (timeline && window.innerWidth < 768 && typeof lastCompletedStage !== 'undefined') {
            const stages = timeline.querySelectorAll('.readiness-stage');
            const lastCompleted = stages[lastCompletedStage];
            if (lastCompleted) {
                const stageOffset = lastCompleted.offsetLeft;
                const containerWidth = timeline.offsetWidth;
                const stageWidth = lastCompleted.offsetWidth;
                const scrollPosition = stageOffset - (containerWidth / 2) + (stageWidth / 2);
                timeline.scrollLeft = scrollPosition;
            }
        }
    }, 250);
});

/// Drag-to-scroll for timeline (mouse + touch)
const timeline = document.getElementById('readiness-timeline');
    if (timeline) {
        let isDown = false;
        let startX;
        let scrollLeft;

        // Mouse events
        timeline.style.cursor = 'grab';

        timeline.addEventListener('mousedown', (e) => {
            isDown = true;
            timeline.style.cursor = 'grabbing';
            startX = e.pageX - timeline.offsetLeft;
            scrollLeft = timeline.scrollLeft;
        });

        timeline.addEventListener('mouseleave', () => {
            isDown = false;
            timeline.style.cursor = 'grab';
        });

        timeline.addEventListener('mouseup', () => {
            isDown = false;
            timeline.style.cursor = 'grab';
        });

        timeline.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - timeline.offsetLeft;
            const walk = (x - startX) * 2;
            timeline.scrollLeft = scrollLeft - walk;
        });

        // Touch events
        timeline.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - timeline.offsetLeft;
            scrollLeft = timeline.scrollLeft;
        }, { passive: true });

        timeline.addEventListener('touchend', () => {
            isDown = false;
        });

        timeline.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            const x = e.touches[0].pageX - timeline.offsetLeft;
            const walk = (x - startX) * 2;
            timeline.scrollLeft = scrollLeft - walk;
        }, { passive: true });
    }
</script>