
<?php
/**
 * Popup: Форма-запит на пропозицію 

 */
?>

<!-- MODAL: Investment Offer -->


<div id="investOfferModal" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/60 overflow-y-auto py-4 hidden">
  <div class="relative rounded-[32px] w-full max-w-[620px] mx-4 p-10 my-auto bg-green-darkest text-white overflow-hidden">

    <button type="button" data-close-invest
            class="absolute top-6 right-6 text-[32px] leading-none opacity-60 hover:opacity-100 z-20 cursor-pointer">×</button>

    <!-- Form view -->
    <div id="investFormView">
      <h2 class="text-4xl font-bold mb-4 text-gold ">Отримати пропозицію</h2>
      <p class="text-base leading-relaxed mb-8 opacity-80">
        Залиште свої дані та з вами зв'яжуться наші експерти з інвестицій!
      </p>

      <?php echo do_shortcode('[contact-form-7 id="4458d21" title="Invest Offer" html_class="invest-offer-form"]'); ?>
    </div>

    <!-- Success view -->
    <div id="investSuccessView" class="hidden text-center py-10">
      <h2 class="text-4xl font-bold mb-4 text-gold italic">Дякуємо!</h2>
      <p class="text-base opacity-80">Очікуйте на дзвінок найближчим часом.</p>
    </div>

    <!-- Pine branch decoration -->
    <img src="<?= get_template_directory_uri(); ?>/assets/images/pine-branch.png" alt=""
         class="absolute bottom-0 right-0 w-40 pointer-events-none opacity-60 z-0" aria-hidden="true">
  </div>
</div>

<style>
  .invest-offer-form .wpcf7-form-control-wrap { display: block; margin-bottom: 1.5rem; }
  .invest-offer-form label,
  .invest-offer-form .form-label { display: block; font-size: 1rem; font-weight: 600; margin-bottom: 0.25rem; }
  .invest-offer-form input[type="text"],
  .invest-offer-form input[type="email"],
  .invest-offer-form input[type="tel"] {
    width: 100%;
    background: transparent;
    border: none;
    border-bottom: 2px solid #C8843A;
    padding: 0.75rem 0;
    font-size: 1rem;
    color: white;
    outline: none;
  }
  .invest-offer-form input::placeholder { color: rgba(255,255,255,0.4); }
  .invest-offer-form input:focus { border-bottom-color: #e8a84c; }

  .invest-offer-form .wpcf7-acceptance { margin-top: 0.5rem; font-size: 0.875rem; opacity: 0.8; }
  .invest-offer-form .wpcf7-acceptance a { text-decoration: underline; }
  .invest-offer-form .wpcf7-acceptance input[type="checkbox"] {
    width: 1.25rem; height: 1.25rem; margin-right: 0.5rem; vertical-align: middle;
    accent-color: #C8843A;
  }

  .invest-offer-form .wpcf7-submit,
  .invest-offer-form input[type="submit"] {
    display: block;
    width: 100%;
    margin-top: 1.5rem;
    padding: 1rem 2rem;
    border-radius: 9999px;
    background: #1C3B2A;
    border: 2px solid #C8843A;
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
  }
  .invest-offer-form .wpcf7-submit:hover { background: #2a5a3f; }

  .invest-offer-form .wpcf7-response-output { display: none !important; }
  .invest-offer-form .wpcf7-spinner { display: none !important; }
  .invest-offer-form .wpcf7-not-valid-tip { color: #f87171; font-size: 0.8rem; margin-top: 0.25rem; }
</style>

<script>
(function(){
  const modal = document.getElementById('investOfferModal');
  const formView = document.getElementById('investFormView');
  const successView = document.getElementById('investSuccessView');
  if (!modal) return;

  // Open
  const investOfferBtn = document.querySelectorAll('.getInvestOffer');
    investOfferBtn?.forEach(item => item.addEventListener('click', function(e){
        e.preventDefault();
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    })
    );

  // Close
  function closeModal(){
    modal.classList.add('hidden');
    document.body.style.overflow = '';
    // Reset after animation
    setTimeout(function(){
      formView.classList.remove('hidden');
      successView.classList.add('hidden');
    }, 300);
  }

  modal.querySelector('[data-close-invest]').addEventListener('click', closeModal);
  modal.addEventListener('click', function(e){
    if (e.target === modal) closeModal();
  });

  // CF7 success → switch to thank-you
  document.addEventListener('wpcf7mailsent', function(e){
    if (!modal.contains(e.target)) return;
    formView.classList.add('hidden');
    successView.classList.remove('hidden');
  });
})();
</script>
