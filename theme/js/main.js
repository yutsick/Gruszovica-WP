document.querySelectorAll('.tab-buttons').forEach(group => {
    const buttons = group.querySelectorAll('button');
    // if (!buttons) return;

    const mq = window.matchMedia('(min-width: 768px)');

    function apply() {
        if (mq.matches) {
            let max = 0;
            buttons.forEach(btn => {
                btn.style.width = 'auto';
                if (btn.offsetWidth > max) max = btn.offsetWidth;
            });
            buttons.forEach(btn => btn.style.width = max + 'px');
        } else {
            buttons.forEach(btn => btn.style.width = '');
        }
    }

    apply();
    mq.addEventListener('change', apply);
});