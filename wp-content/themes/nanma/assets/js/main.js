document.addEventListener('DOMContentLoaded', () => {

    function whenScrollReady(fn) {
        requestAnimationFrame(() => requestAnimationFrame(fn));
    }

    function isInView(el) {
        return el.getBoundingClientRect().top < window.innerHeight;
    }

    (function () {
        'use strict';

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('visible');

                    if (entry.target.classList.contains('stats-glass')) {
                        startCounters();
                    }

                    observer.unobserve(entry.target);
                });
            }, {
            threshold: 0.15,
            rootMargin: '0px 0px -60px 0px',
        }
        );

        let countersStarted = false;

        function startCounters() {
            if (countersStarted) return;
            countersStarted = true;

            document.querySelectorAll('.stat-value[data-target]').forEach((el) => {
                const target = parseFloat(el.dataset.target);
                const prefix = el.dataset.prefix || '+';
                const suffix = el.dataset.suffix || '';
                const decimals = String(target).includes('.') ? 1 : 0;
                const duration = 1400;
                const step = 16;
                const increment = target / (duration / step);

                let current = 0;

                const timer = setInterval(() => {
                    current = Math.min(current + increment, target);
                    el.textContent = prefix + current.toFixed(decimals) + suffix;

                    if (current >= target) clearInterval(timer);
                }, step);
            });
        }

        whenScrollReady(() => {
            document.querySelectorAll('.anim-el').forEach((el) => {
                if (isInView(el)) {
                    el.classList.add('visible');
                    if (el.classList.contains('stats-glass')) startCounters();
                } else {
                    observer.observe(el);
                }
            });
        });

        const wrapper = document.querySelector('.image-wrapper');

        if (wrapper && window.matchMedia('(min-width: 1024px)').matches) {
            wrapper.addEventListener('mouseenter', () => {
                wrapper.style.transition = 'transform 0.1s ease';
            });

            wrapper.addEventListener('mousemove', (e) => {
                const rect = wrapper.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
                const y = ((e.clientY - rect.top) / rect.height - 0.5) * 8;
                wrapper.style.transform = `perspective(800px) rotateY(${x}deg) rotateX(${-y}deg)`;
            });

            wrapper.addEventListener('mouseleave', () => {
                wrapper.style.transition = 'transform 0.6s ease';
                wrapper.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg)';
            });
        }

    })();


    //Services section
    (function () {
        'use strict';

        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                });
            },
            {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px',
            }
        );

        const cardObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    cardObserver.unobserve(entry.target);
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px',
            }
        );

        whenScrollReady(() => {
            document.querySelectorAll('.services-section .anim-el').forEach((el) => {
                if (isInView(el)) el.classList.add('visible');
                else revealObserver.observe(el);
            });

            document.querySelectorAll('.svc-card').forEach((card) => {
                if (isInView(card)) card.classList.add('visible');
                else cardObserver.observe(card);
            });
        });

        if (window.matchMedia('(min-width: 1024px) and (hover: hover)').matches) {
            document.querySelectorAll('.svc-card').forEach((card) => {
                card.addEventListener('mouseenter', () => {
                    card.style.transition =
                        'opacity 0.75s ease, transform 0.12s ease, box-shadow 0.3s ease';
                });

                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = ((e.clientX - rect.left) / rect.width - 0.5) * 6;
                    const y = ((e.clientY - rect.top) / rect.height - 0.5) * 6;

                    card.style.transform = `
              perspective(600px)
              rotateY(${x}deg)
              rotateX(${-y}deg)
              translateY(-3px)
            `;
                    card.style.boxShadow = `
              ${-x * 2}px ${y * 2}px 30px rgba(0,0,0,0.08),
              0 8px 24px rgba(0,0,0,0.06)
            `;
                    card.style.zIndex = '2';
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transition =
                        'opacity 0.75s ease, transform 0.5s ease, box-shadow 0.4s ease';
                    card.style.transform = 'perspective(600px) rotateY(0deg) rotateX(0deg) translateY(0)';
                    card.style.boxShadow = 'none';
                    card.style.zIndex = '';
                });
            });
        }

    })();

    // Contact section
    (function () {
        'use strict';

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -50px 0px' }
        );

        const section = document.querySelector('.contact-section');
        if (!section) return;

        whenScrollReady(() => {
            section.querySelectorAll('.anim-el').forEach((el) => {
                if (isInView(el)) el.classList.add('visible');
                else observer.observe(el);
            });

            section.querySelectorAll('.contact-detail-item').forEach((el) => {
                if (isInView(el)) el.classList.add('visible');
                else observer.observe(el);
            });
        });

        document.addEventListener('wpcf7mailsent', function (e) {
            showBanner('success', '✓  Your message has been sent! We\'ll be in touch within 24 hours.');
            resetSubmitBtn(e.detail.contactFormId);
        }, false);

        document.addEventListener('wpcf7mailfailed', function (e) {
            showBanner('error', '✕  Something went wrong. Please try again or email us directly.');
            resetSubmitBtn(e.detail.contactFormId);
        }, false);

        document.addEventListener('wpcf7invalid', function (e) {
            showBanner('error', '✕  Please fill in all required fields correctly.');
            resetSubmitBtn(e.detail.contactFormId);
        }, false);

        document.addEventListener('wpcf7submit', function (e) {
            setSubmitLoading(e.detail.contactFormId, true);
        }, false);

        function showBanner(type, message) {
            const wrap = section.querySelector('.contact-form-wrap');
            if (!wrap) return;

            const existing = wrap.querySelector('.cf7-response-banner');
            if (existing) existing.remove();

            const banner = document.createElement('div');
            banner.className = `cf7-response-banner cf7-response-banner--${type}`;
            banner.textContent = message;

            const form = wrap.querySelector('.wpcf7');
            wrap.insertBefore(banner, form);

            requestAnimationFrame(() => {
                requestAnimationFrame(() => banner.classList.add('is-visible'));
            });

            if (type === 'success') {
                setTimeout(() => {
                    banner.classList.remove('is-visible');
                    setTimeout(() => banner.remove(), 400);
                }, 6000);
            }
        }

        function setSubmitLoading(formId, isLoading) {
            const btn = getSubmitBtn(formId);
            if (!btn) return;

            if (isLoading) {
                btn.dataset.originalText = btn.value || btn.textContent;
                if (btn.tagName === 'INPUT') {
                    btn.value = 'Sending…';
                } else {
                    btn.querySelector('span') && (btn.querySelector('span').textContent = 'Sending…');
                }
                btn.style.opacity = '0.7';
                btn.style.pointerEvents = 'none';
            }
        }

        function resetSubmitBtn(formId) {
            const btn = getSubmitBtn(formId);
            if (!btn) return;

            const original = btn.dataset.originalText || 'Send Message';
            if (btn.tagName === 'INPUT') {
                btn.value = original;
            } else {
                btn.querySelector('span') && (btn.querySelector('span').textContent = original);
            }
            btn.style.opacity = '';
            btn.style.pointerEvents = '';
        }

        function getSubmitBtn(formId) {
            const form = document.querySelector(`.wpcf7[data-id="${formId}"]`);
            return form ? form.querySelector('input[type="submit"], .wpcf7-submit, .btn-submit') : null;
        }

        section.querySelectorAll('input, textarea, select').forEach((field) => {
            function update() {
                const label = field.closest('p, .cf7-field')?.querySelector('label');
                if (!label) return;
                if (field.value.length > 0 || field === document.activeElement) {
                    label.style.color = 'rgba(255,255,255,0.7)';
                } else {
                    label.style.color = '';
                }
            }

            field.addEventListener('input', update);
            field.addEventListener('focus', update);
            field.addEventListener('blur', update);
            update();
        });

        if (window.matchMedia('(min-width: 1024px) and (hover: hover)').matches) {
            section.querySelectorAll('.contact-detail-item').forEach((item) => {
                item.addEventListener('mouseenter', () => {
                    item.style.transition = [
                        'background 0.3s ease',
                        'border-color 0.3s ease',
                        'transform 0.12s ease',
                        'opacity 0.7s ease',
                    ].join(', ');
                });

                item.addEventListener('mousemove', (e) => {
                    const rect = item.getBoundingClientRect();
                    const y = ((e.clientY - rect.top) / rect.height - 0.5) * 4;
                    item.style.transform = `perspective(400px) rotateX(${-y}deg) translateX(4px)`;
                });

                item.addEventListener('mouseleave', () => {
                    item.style.transition = [
                        'background 0.3s ease',
                        'border-color 0.3s ease',
                        'transform 0.45s ease',
                        'opacity 0.7s ease',
                    ].join(', ');
                    item.style.transform = '';
                });
            });
        }

    })();

    // 404
    (function () {
        'use strict';

        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas ? canvas.getContext('2d') : null;
        let particles = [];
        let raf;

        const PRIMARY = { r: 235, g: 64, b: 65 };
        const BLUE = { r: 26, g: 42, b: 108 };
        const WHITE = { r: 255, g: 255, b: 255 };
        const PALETTE = [PRIMARY, BLUE, WHITE];

        function resize() {
            if (!canvas) return;
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        function rand(min, max) {
            return Math.random() * (max - min) + min;
        }

        function createParticle() {
            const col = PALETTE[Math.floor(Math.random() * PALETTE.length)];
            return {
                x: rand(0, canvas.width),
                y: rand(0, canvas.height),
                r: rand(0.8, 2.2),
                vx: rand(-0.18, 0.18),
                vy: rand(-0.25, -0.08),
                alpha: rand(0.15, 0.55),
                dAlpha: rand(0.002, 0.006) * (Math.random() > 0.5 ? 1 : -1),
                col,
            };
        }

        function initParticles(count = 70) {
            particles = Array.from({ length: count }, createParticle);
        }

        function drawParticle(p) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${p.col.r},${p.col.g},${p.col.b},${p.alpha})`;
            ctx.fill();
        }

        function updateParticle(p) {
            p.x += p.vx;
            p.y += p.vy;
            p.alpha += p.dAlpha;

            if (p.alpha <= 0.05 || p.alpha >= 0.6) p.dAlpha *= -1;
            if (p.y < -10) { p.y = canvas.height + 10; p.x = rand(0, canvas.width); }
            if (p.x < -10) p.x = canvas.width + 10;
            if (p.x > canvas.width + 10) p.x = -10;
        }

        function loop() {
            if (!ctx) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => { updateParticle(p); drawParticle(p); });
            raf = requestAnimationFrame(loop);
        }

        if (ctx) {
            resize();
            initParticles();
            loop();
            window.addEventListener('resize', resize, { passive: true });
        }

        const glowA = document.querySelector('.err-glow-a');
        const glowB = document.querySelector('.err-glow-b');
        const glowC = document.querySelector('.err-glow-c');
        const content = document.querySelector('.err-content');

        let mouseX = 0, mouseY = 0;
        let curX = 0, curY = 0;

        window.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
            mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
        }, { passive: true });

        function parallaxTick() {
            curX += (mouseX - curX) * 0.04;
            curY += (mouseY - curY) * 0.04;

            if (glowA) glowA.style.transform = `translate(${curX * -18}px, ${curY * -12}px) scale(1)`;
            if (glowB) glowB.style.transform = `translate(${curX * 14}px,  ${curY * 10}px)  scale(1)`;
            if (glowC) glowC.style.transform = `translate(${curX * 8}px,   ${curY * 6}px)   translate(-50%,-50%)`;
            if (content) content.style.transform = `translate(${curX * 4}px, ${curY * 3}px)`;

            requestAnimationFrame(parallaxTick);
        }

        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            parallaxTick();
        }

        const searchInput = document.getElementById('errSearch');
        const searchBtn = document.getElementById('errSearchBtn');

        function doSearch() {
            const q = searchInput ? searchInput.value.trim() : '';
            if (!q) {
                if (searchInput) {
                    searchInput.style.animation = 'none';
                    searchInput.offsetHeight;
                    searchInput.style.animation = 'err-shake 0.4s ease';
                }
                return;
            }
            window.location.href = `/?s=${encodeURIComponent(q)}`;
        }

        if (searchBtn) searchBtn.addEventListener('click', doSearch);
        if (searchInput) {
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') doSearch();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (document.activeElement.tagName === 'INPUT') return;
            if (e.key === 'h' || e.key === 'H') window.location.href = '/';
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) cancelAnimationFrame(raf);
            else loop();
        });

    })();

});