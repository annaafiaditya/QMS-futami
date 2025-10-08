document.addEventListener('DOMContentLoaded', function () {
    // allow opt-out of background motion by setting `data-bg-motion="off"` on <html>
    const bgMotionOff = document.documentElement && document.documentElement.dataset && document.documentElement.dataset.bgMotion === 'off';
    if (bgMotionOff) {
        const bg = document.querySelector('.bg-animated');
        if (bg) bg.style.display = 'none';
    }

    const flashes = document.querySelectorAll('.js-flash');
    flashes.forEach(f => {
        // entrance
        f.classList.add('animate-fade-in-up');
        // auto-dismiss after 4 seconds
        setTimeout(() => {
            f.style.transition = 'opacity 240ms ease, transform 240ms ease';
            f.style.opacity = '0';
            f.style.transform = 'translateY(-6px)';
            setTimeout(() => f.remove(), 260);
        }, 4000);
    });
});
