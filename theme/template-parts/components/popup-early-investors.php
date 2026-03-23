<?php
/**
 * Popup: Спеціальні умови для ранніх інвесторів

 */
?>
<?php $contactFormID = "0af8d09"; ?>


<!-- Popup Overlay -->
<div id="earlyInvestorPopup" 
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-500"
     style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">

  <!-- Popup Container -->
  <div id="earlyInvestorPopupInner"
       class="relative w-full max-w-[520px] max-h-[90vh] overflow-y-auto rounded-2xl shadow-2xl translate-y-8 transition-transform duration-500"
       style="background: linear-gradient(175deg, #1a3a1a 0%, #1c4a1c 40%, #1a3a1a 100%);">

    <!-- Close Button -->
    <button id="earlyInvestorClose" 
            class="absolute top-4 right-4 z-10 w-10 h-10 flex items-center justify-center text-white/60 hover:text-white transition-colors cursor-pointer"
            aria-label="Закрити">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>

    <div class="px-8 pt-10 pb-6">

      <!-- Title -->
      <h2 class="text-3xl md:text-4xl font-bold text-center leading-tight mb-8">
        <span class="text-white">Спеціальні умови </span>
        <span class="text-amber-500">для ранніх інвесторів!</span>
      </h2>

      <!-- Benefits -->
      <ul class="space-y-3 mb-8">
        <li class="flex items-start gap-3">
          <span class="flex-shrink-0 mt-0.5">
            <svg class="w-6 h-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </span>
          <span class="text-white text-lg font-medium">Капіталізація на первинному ринку до 35%</span>
        </li>
        <li class="flex items-start gap-3">
          <span class="flex-shrink-0 mt-0.5">
            <svg class="w-6 h-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </span>
          <span class="text-white text-lg font-medium">Прогнозована прибутковість 12%</span>
        </li>
        <li class="flex items-start gap-3">
          <span class="flex-shrink-0 mt-0.5">
            <svg class="w-6 h-6 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </span>
          <span class="text-white text-lg font-medium">
            Ранній вхід (на етапі проєктування)<br>
            <span class="text-amber-500">усього від $59 900</span> (тільки 9 об'єктів!)
          </span>
        </li>
      </ul>

      <!-- Subtitle -->
      <p class="text-amber-500 text-xl font-semibold text-center mb-6">
        Отримайте презентацію та розрахунок окупності
      </p>

      <!-- CF7 Form -->
      <div id="popupFormContent" class="early-investor-form">
        <?php echo do_shortcode('[contact-form-7 id="'.$contactFormID.'" title="Early Investor Popup"]'); ?>
      </div>

    </div>

    <!-- Thank You Screen (hidden by default) -->
    <div id="popupThankYou" class="hidden px-8 py-16 md:py-24 flex flex-col items-center justify-center text-center">
      <h2 class="text-3xl md:text-4xl font-bold text-amber-500 mb-4">Дякуємо!</h2>
      <p class="text-white/80 text-lg">Очікуйте на дзвінок найближчим часом.</p>
    </div>

    <!-- Bottom Image -->
    <div id="popupBottomImage" class="w-full h-32 md:h-40 bg-cover bg-center bg-no-repeat rounded-b-2xl"
         style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/popup-houses.jpg');">
    </div>

  </div>
</div>

<!-- Styles for CF7 form inside popup -->
<style>
  /* CF7 form styling inside popup */
  .early-investor-form .wpcf7-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .early-investor-form .wpcf7-form label {
    color: #d4d4d4;
    font-size: 0.875rem;
    font-weight: 500;
    display: block;
    margin-bottom: 0.25rem;
  }

  .early-investor-form .wpcf7-form input[type="text"],
  .early-investor-form .wpcf7-form input[type="email"],
  .early-investor-form .wpcf7-form input[type="tel"] {
    width: 100%;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    color: #ffffff;
    font-size: 1rem;
    padding: 0.625rem 0;
    outline: none;
    transition: border-color 0.3s;
  }

  .early-investor-form .wpcf7-form input[type="text"]:focus,
  .early-investor-form .wpcf7-form input[type="email"]:focus,
  .early-investor-form .wpcf7-form input[type="tel"]:focus {
    border-bottom-color: #f59e0b;
  }

  .early-investor-form .wpcf7-form input::placeholder {
    color: rgba(255,255,255,0.4);
  }

  /* Checkbox */
  .early-investor-form .wpcf7-form .wpcf7-acceptance {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    margin-top: 0.5rem;
  }

  .early-investor-form .wpcf7-form .wpcf7-acceptance .wpcf7-list-item-label {
    color: #a3a3a3;
    font-size: 0.8rem;
    line-height: 1.4;
  }

  .early-investor-form .wpcf7-form .wpcf7-acceptance .wpcf7-list-item-label a {
    text-decoration: underline;
    color: #a3a3a3;
  }

  .early-investor-form .wpcf7-form .wpcf7-acceptance .wpcf7-list-item-label a:hover {
    color: #ffffff;
  }

  .early-investor-form .wpcf7-form .wpcf7-acceptance input[type="checkbox"] {
    width: 1.125rem;
    height: 1.125rem;
    accent-color: #f59e0b;
    margin-top: 0.125rem;
    flex-shrink: 0;
  }

  /* Submit button */
  .early-investor-form .wpcf7-form input[type="submit"],
  .early-investor-form .wpcf7-form .wpcf7-submit {
    width: 100%;
    padding: 16px;
    background: var(--color-gold);
    color: #ffffff;
    font-size: 24px;
    font-weight: 600;

    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 0.5rem;


  }

  .early-investor-form .wpcf7-form input[type="submit"]:hover,
  .early-investor-form .wpcf7-form .wpcf7-submit:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.7);
  }

  /* CF7 response messages */
  .early-investor-form .wpcf7-response-output {
    color: #f59e0b !important;
    border-color: #f59e0b !important;
    font-size: 0.875rem;
    text-align: center;
    margin-top: 0.5rem;
  }

  .early-investor-form .wpcf7-not-valid-tip {
    color: #ef4444;
    font-size: 0.75rem;
    margin-top: 0.25rem;
  }

  /* Spinner */
  .early-investor-form .wpcf7-spinner {
    margin: 0 auto;
  }

  /* Hide body scroll when popup is open */
  body.popup-open {
    overflow: hidden;
  }

  /* Scrollbar styling inside popup */
  #earlyInvestorPopupInner::-webkit-scrollbar {
    width: 4px;
  }
  #earlyInvestorPopupInner::-webkit-scrollbar-track {
    background: transparent;
  }
  #earlyInvestorPopupInner::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 2px;
  }
</style>

<!-- Popup Script -->
<script>
(function() {
  const POPUP_DELAY = 5000; // 5 секунд
  const COOKIE_NAME = 'earlyInvestorPopupShown';
  const COOKIE_DAYS = 1; // Не показувати повторно протягом 1 дня

  const popup = document.getElementById('earlyInvestorPopup');
  const popupInner = document.getElementById('earlyInvestorPopupInner');
  const closeBtn = document.getElementById('earlyInvestorClose');

  if (!popup || !popupInner || !closeBtn) return;

  // Check cookie
  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? match[2] : null;
  }

  function setCookie(name, value, days) {
    const d = new Date();
    // d.setTime(d.getTime() + days * 86400000); //  1 день
    d.setTime(d.getTime() + days * 3600000); // 1 година
    document.cookie = name + '=' + value + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
  }

  function openPopup() {
    popup.classList.remove('opacity-0', 'pointer-events-none');
    popup.classList.add('opacity-100', 'pointer-events-auto');
    popupInner.classList.remove('translate-y-8');
    popupInner.classList.add('translate-y-0');
    document.body.classList.add('popup-open');
    setCookie(COOKIE_NAME, '1', COOKIE_DAYS);
  }

  function closePopup() {
    popup.classList.remove('opacity-100', 'pointer-events-auto');
    popup.classList.add('opacity-0', 'pointer-events-none');
    popupInner.classList.remove('translate-y-0');
    popupInner.classList.add('translate-y-8');
    document.body.classList.remove('popup-open');
  }

  // Close handlers
  closeBtn.addEventListener('click', closePopup);
  popup.addEventListener('click', function(e) {
    if (e.target === popup) closePopup();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePopup();
  });

  // Auto-show after delay (if not shown recently)
  if (!getCookie(COOKIE_NAME)) {
    setTimeout(openPopup, POPUP_DELAY);
  }

  // Show Thank You screen on successful CF7 submission
  const formContent = document.getElementById('popupFormContent');
  const thankYou = document.getElementById('popupThankYou');
  const bottomImage = document.getElementById('popupBottomImage');
  const popupMainContent = formContent ? formContent.closest('.px-8') : null;

  document.addEventListener('wpcf7mailsent', function(e) {
    if (popup.contains(e.target)) {
      // Hide form content + bottom image, show thank you
      if (popupMainContent) popupMainContent.classList.add('hidden');
      if (bottomImage) bottomImage.classList.add('hidden');
      if (thankYou) thankYou.classList.remove('hidden');

      // Auto-close after 4 seconds
      setTimeout(closePopup, 4000);
    }
  });
})();
</script>