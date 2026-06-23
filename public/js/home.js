document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            requestAnimationFrame(() => {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('hero-typewriter');
    if (!el) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fullText = el.textContent.replace(/\s+/g, ' ').trim();

    if (prefersReducedMotion) {
        el.textContent = fullText;
        return;
    }

    el.style.minHeight = el.offsetHeight + 'px';

    el.textContent = '';
    el.classList.add('typing');

    const speed = 25;
    let i = 0;

    function typeNextChar() {
        if (i < fullText.length) {
            el.textContent += fullText.charAt(i);
            i++;
            setTimeout(typeNextChar, speed);
        } else {
            el.classList.remove('typing');
        }
    }

    setTimeout(typeNextChar, 700);
});

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sections = document.querySelectorAll('.home-section');

    if (!sections.length) return;

    if (prefersReducedMotion) {
        sections.forEach((section) => section.classList.add('in-view'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    sections.forEach((section) => observer.observe(section));
});

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const statNumbers = document.querySelectorAll('.stat-number');

    function animateCount(el) {
        const target = parseInt(el.dataset.count, 10) || 0;
        const suffix = el.dataset.suffix || '';

        if (prefersReducedMotion) {
            el.textContent = target + suffix;
            return;
        }

        const duration = 1200;
        const start = performance.now();

        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            el.textContent = Math.round(progress * target) + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        }

        requestAnimationFrame(tick);
    }

    if (statNumbers.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach((el) => observer.observe(el));
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function setupMarquee(marquee) {
        const track = marquee.querySelector('.category-track');
        if (!track) return;

        const directionSign = marquee.dataset.direction === 'right' ? 1 : -1;
        const speed = 0.6;

        let halfWidth = track.scrollWidth / 2;
        let offset = directionSign === 1 ? -halfWidth : 0;
        let dragging = false;
        let hovering = false;
        let startX = 0;
        let startOffset = 0;

        function wrap() {
            if (halfWidth <= 0) return;
            while (offset <= -halfWidth) offset += halfWidth;
            while (offset > 0) offset -= halfWidth;
        }

        function apply() {
            track.style.transform = `translateX(${offset}px)`;
        }

        function step() {
            if (!dragging && !hovering && !prefersReducedMotion) {
                offset += speed * directionSign;
                wrap();
                apply();
            }
            requestAnimationFrame(step);
        }

        function dragStart(clientX) {
            dragging = true;
            startX = clientX;
            startOffset = offset;
            marquee.classList.add('dragging');
        }

        function dragMove(clientX) {
            if (!dragging) return;
            offset = startOffset + (clientX - startX);
            wrap();
            apply();
        }

        function dragEnd() {
            dragging = false;
            marquee.classList.remove('dragging');
        }

        marquee.addEventListener('mousedown', (e) => {
            e.preventDefault();
            dragStart(e.clientX);
        });
        window.addEventListener('mousemove', (e) => dragMove(e.clientX));
        window.addEventListener('mouseup', dragEnd);

        marquee.addEventListener('touchstart', (e) => dragStart(e.touches[0].clientX), { passive: true });
        marquee.addEventListener('touchmove', (e) => dragMove(e.touches[0].clientX), { passive: true });
        marquee.addEventListener('touchend', dragEnd);

        marquee.addEventListener('mouseenter', () => { hovering = true; });
        marquee.addEventListener('mouseleave', () => { hovering = false; });

        window.addEventListener('resize', () => {
            halfWidth = track.scrollWidth / 2;
        });

        apply();
        requestAnimationFrame(step);
    }

    document.querySelectorAll('.category-marquee').forEach(setupMarquee);
});

document.addEventListener('DOMContentLoaded', () => {
    const scroller = document.querySelector('.team-scroller');
    const slides = document.querySelectorAll('.team-slide');

    if (!scroller || !slides.length) return;

    function updateActiveSlide() {
        const rect = scroller.getBoundingClientRect();
        const scrollableHeight = scroller.offsetHeight - window.innerHeight;

        if (scrollableHeight <= 0) {
            slides.forEach((slide, i) => slide.classList.toggle('active', i === 0));
            return;
        }

        const progress = Math.min(Math.max(-rect.top / scrollableHeight, 0), 1);
        const index = Math.min(Math.floor(progress * slides.length), slides.length - 1);

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
    }

    window.addEventListener('scroll', updateActiveSlide, { passive: true });
    window.addEventListener('resize', updateActiveSlide);
    updateActiveSlide();
});
