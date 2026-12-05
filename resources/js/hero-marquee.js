export function initHeroMarquees() {
    document.querySelectorAll('.hero-marquee').forEach((marquee) => {
        const track = marquee.querySelector('.hero-marquee-track');
        const phones = Array.from(marquee.querySelectorAll('.iphone-frame'));
        if (!track || !phones.length) return;

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let geometry = [];
        let halfWidth = 1;
        let arcDepth = 0;
        let frameId = null;
        let visible = true;
        let hovering = false;

        const render = () => {
            const viewport = marquee.getBoundingClientRect();
            const trackLeft = track.getBoundingClientRect().left - viewport.left;

            // Use layout positions: rotated bounds would feed back into the next frame.
            geometry.forEach(({ phone, center }) => {
                const position = Math.max(-1.2, Math.min(1.2, (trackLeft + center - halfWidth) / halfWidth));
                const drop = arcDepth * position * position;
                const angle = Math.atan(2 * arcDepth * position / halfWidth) * 180 / Math.PI;
                phone.style.transform = `translate3d(0, ${drop.toFixed(2)}px, 0) rotate(${angle.toFixed(2)}deg)`;
            });
        };

        const animate = () => {
            render();
            frameId = requestAnimationFrame(animate);
        };

        const syncPlayback = () => {
            if (frameId !== null) cancelAnimationFrame(frameId);
            frameId = null;
            const paused = !visible || document.hidden || hovering || marquee.matches(':focus-within');
            track.style.animationPlayState = paused ? 'paused' : 'running';
            render();
            if (!paused && !reducedMotion.matches) {
                frameId = requestAnimationFrame(animate);
            }
        };

        const measure = () => {
            halfWidth = Math.max(1, marquee.clientWidth / 2);
            arcDepth = parseFloat(getComputedStyle(marquee).paddingBottom) - 24;
            geometry = phones.map((phone) => ({
                phone,
                center: phone.offsetLeft + phone.offsetWidth / 2,
            }));
            render();
        };

        marquee.classList.add('has-arc');
        measure();
        new ResizeObserver(measure).observe(marquee);
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            syncPlayback();
        }).observe(marquee);
        marquee.addEventListener('pointerenter', (event) => {
            hovering = event.pointerType === 'mouse';
            syncPlayback();
        });
        marquee.addEventListener('pointerleave', () => {
            hovering = false;
            syncPlayback();
        });
        marquee.addEventListener('focusin', syncPlayback);
        marquee.addEventListener('focusout', () => requestAnimationFrame(syncPlayback));
        document.addEventListener('visibilitychange', syncPlayback);
        reducedMotion.addEventListener('change', syncPlayback);
        syncPlayback();
    });
}
