/* =============================================================
   Triton Crown Landing Page — JavaScript
   Unified Architectural Choreography + Interactive Modules
   ============================================================= */

(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ── Helper: Smooth caption cross-transition when switching slider items ────
    function animateCaptionSwap(elements) {
        if (prefersReducedMotion || typeof window.gsap === 'undefined') return;
        elements.forEach(function (el) {
            if (!el) return;
            window.gsap.fromTo(
                el,
                { opacity: 0.25, y: 8 },
                { opacity: 1, y: 0, duration: 0.42, ease: 'power2.out', overwrite: 'auto', clearProps: 'transform' }
            );
        });
    }

    // ── Helper: Attach horizontal touch swipe gesture on mobile sliders ───────
    function attachSwipeHandler(el, onPrev, onNext) {
        if (!el) return;
        var startX = 0;
        var startY = 0;
        el.addEventListener('touchstart', function (e) {
            if (e.touches.length === 1) {
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            }
        }, { passive: true });

        el.addEventListener('touchend', function (e) {
            if (e.changedTouches.length !== 1) return;
            var dx = e.changedTouches[0].clientX - startX;
            var dy = e.changedTouches[0].clientY - startY;
            if (Math.abs(dx) > 42 && Math.abs(dx) > Math.abs(dy) * 1.25) {
                if (dx < 0 && onNext) onNext();
                if (dx > 0 && onPrev) onPrev();
            }
        }, { passive: true });
    }

    // ── Helper: Live Count-Up animation preserving exact formatting ───────────
    function animateCounter(el, duration) {
        if (!el || prefersReducedMotion || typeof window.gsap === 'undefined') return;
        var firstNode = el.firstChild;
        if (!firstNode || firstNode.nodeType !== 3) return;

        var raw = firstNode.nodeValue || '';
        var m = raw.match(/^(.*?)(\d+(?:[.,]\d+)?)(.*)$/);
        if (!m) return;

        var prefix = m[1];
        var numStr = m[2];
        var suffix = m[3];

        // Determine number style: leading zero ('02', '04'), comma decimal ('1,2'), thousands dot ('1.200')
        var hasLeadingZero = numStr.length > 1 && numStr.charAt(0) === '0' && numStr.indexOf(',') === -1 && numStr.indexOf('.') === -1;
        var hasCommaDecimal = numStr.indexOf(',') !== -1;
        var hasDotThousands = /^\d{1,3}(\.\d{3})+$/.test(numStr);

        var targetVal;
        if (hasCommaDecimal) {
            targetVal = parseFloat(numStr.replace(',', '.'));
        } else if (hasDotThousands) {
            targetVal = parseInt(numStr.replace(/\./g, ''), 10);
        } else {
            targetVal = parseInt(numStr, 10);
        }

        if (isNaN(targetVal) || targetVal <= 0) return;

        var decimals = hasCommaDecimal ? (numStr.split(',')[1] || '').length : 0;
        var padLen = hasLeadingZero ? numStr.length : 0;
        var counter = { val: 0 };

        window.gsap.to(counter, {
            val: targetVal,
            duration: duration || 1.35,
            ease: 'power2.out',
            onUpdate: function () {
                var formatted;
                if (hasCommaDecimal) {
                    formatted = counter.val.toFixed(decimals).replace('.', ',');
                } else if (hasDotThousands) {
                    formatted = Math.round(counter.val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                } else {
                    formatted = String(Math.round(counter.val));
                    while (formatted.length < padLen) {
                        formatted = '0' + formatted;
                    }
                }
                firstNode.nodeValue = prefix + formatted + suffix;
            },
            onComplete: function () {
                firstNode.nodeValue = raw;
            }
        });
    }

    // ── Sticky Navbar Scrolled State, Scroll Progress Bar & Active Section Spy ─
    function initNavbarAndProgress() {
        var navbar = document.querySelector('.s1-navbar');
        var progressBar = document.getElementById('ldp-scroll-progress');
        var navLinks = Array.prototype.slice.call(document.querySelectorAll('.s1-navbar__menu a[href^="#"]'));
        var targets = navLinks.map(function (link) {
            var id = link.getAttribute('href').slice(1);
            var el = document.getElementById(id);
            if (!el && id === 'location') el = document.getElementById('vi-tri');
            return { link: link, el: el };
        }).filter(function (item) { return !!item.el; });

        var ticking = false;

        function updateOnScroll() {
            ticking = false;
            var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
            var docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);

            if (navbar) {
                navbar.classList.toggle('is-scrolled', scrollY > 36);
            }

            if (progressBar) {
                var ratio = Math.min(1, Math.max(0, scrollY / docHeight));
                progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }

            if (targets.length) {
                var probeY = Math.max(120, window.innerHeight * 0.34);
                var activeItem = targets[0];
                var bestTop = -Infinity;
                targets.forEach(function (item) {
                    var rect = item.el.getBoundingClientRect();
                    if (rect.top <= probeY && rect.top > bestTop) {
                        bestTop = rect.top;
                        activeItem = item;
                    }
                });
                targets.forEach(function (item) {
                    item.link.classList.toggle('is-active', item === activeItem);
                });
            }
        }

        function requestTick() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateOnScroll);
            }
        }

        window.addEventListener('scroll', requestTick, { passive: true });
        window.addEventListener('resize', requestTick, { passive: true });
        updateOnScroll();
    }

    // ── Scroll Reveal Fallback (used ONLY when GSAP/ScrollTrigger unavailable) ─
    function initScrollRevealFallback() {
        var elements = document.querySelectorAll('.js-reveal');
        if (!elements.length) return;

        if (prefersReducedMotion || typeof window.IntersectionObserver === 'undefined') {
            elements.forEach(function (el) {
                el.classList.add('is-revealed');
            });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        elements.forEach(function (el) {
            observer.observe(el);
        });
    }

    // ── Helper for GSAP: hand off element from CSS .js-reveal to GSAP cleanly ─
    function claimForGsap(nodeOrList) {
        var list = [];
        if (!nodeOrList) return list;
        if (nodeOrList.nodeType) {
            list = [nodeOrList];
        } else {
            list = Array.prototype.slice.call(nodeOrList);
        }
        list.forEach(function (el) {
            if (!el) return;
            el.classList.remove('js-reveal', 'is-revealed');
            el.classList.add('is-gsap-entering');
        });
        return list;
    }

    function releaseHoverTransitions(list) {
        if (!list || !list.length) return;
        list.forEach(function (el) {
            if (!el) return;
            el.classList.remove('is-gsap-entering');
            window.gsap.set(el, { clearProps: 'transform,opacity,clipPath' });
        });
    }

    function createWaveParallax(leftWave, rightWave, triggerEl, priority) {
        if (prefersReducedMotion || window.innerWidth <= 768) return;
        if (leftWave) {
            window.gsap.fromTo(
                leftWave,
                { y: -22 },
                {
                    y: 24,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: triggerEl,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.75,
                        refreshPriority: priority
                    }
                }
            );
        }
        if (rightWave) {
            window.gsap.fromTo(
                rightWave,
                { y: 24, scaleX: -1, scaleY: -1 },
                {
                    y: -22,
                    scaleX: -1,
                    scaleY: -1,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: triggerEl,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.75,
                        refreshPriority: priority
                    }
                }
            );
        }
    }

    // ── GSAP Choreography ABOVE Section 6 (S1..S5 & Lead Forms 1-2) ───────────
    function initMotionAboveMap() {
        var gsap = window.gsap;
        var priority = 2;

        // ── SECTION 1: HERO OPENING CHOREOGRAPHY & SUBTLE PARALLAX ────────────
        var s1 = document.getElementById('overview');
        if (s1) {
            var s1BgImg = s1.querySelector('.s1-hero__bg img');
            var s1Brand = s1.querySelector('.s1-hero__brand');
            var s1Sub1 = s1.querySelector('.s1-hero__subtitle-1');
            var s1Sub2 = s1.querySelector('.s1-hero__subtitle-2');
            var s1Badge = s1.querySelector('.s1-hero__badge');
            var s1CardsWrap = s1.querySelector('.hero-cards-wrapper');
            var s1Cards = s1.querySelectorAll('.hero-cards-wrapper .stat-card');
            var s1Counters = s1.querySelectorAll('.hero-cards-wrapper .metric-number');

            if (s1CardsWrap) {
                s1CardsWrap.classList.remove('js-reveal', 'is-revealed');
            }

            var claimedHero = claimForGsap([s1Brand, s1Sub1, s1Sub2, s1Badge].concat(Array.prototype.slice.call(s1Cards)));

            var heroTl = gsap.timeline({
                delay: 0.06,
                onComplete: function () {
                    releaseHoverTransitions(claimedHero);
                    if (s1Badge) gsap.set(s1Badge, { clearProps: 'clipPath,opacity' });
                }
            });

            if (s1BgImg) {
                heroTl.fromTo(s1BgImg, { scale: 1.08 }, { scale: 1.015, duration: 2.2, ease: 'power2.out' }, 0);
            }
            if (s1Brand) {
                heroTl.fromTo(s1Brand, { opacity: 0, y: -18, scale: 0.96 }, { opacity: 1, y: 0, scale: 1, duration: 0.95, ease: 'power3.out' }, 0.05);
            }
            if (s1Sub1) {
                heroTl.fromTo(s1Sub1, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0.22);
            }
            if (s1Sub2) {
                heroTl.fromTo(s1Sub2, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0.34);
            }
            if (s1Badge) {
                heroTl.fromTo(
                    s1Badge,
                    { opacity: 0, clipPath: 'inset(0 45% 0 45% round 9999px)' },
                    { opacity: 1, clipPath: 'inset(0 0% 0 0% round 9999px)', duration: 0.8, ease: 'power3.out' },
                    0.48
                );
            }
            if (s1Cards.length) {
                heroTl.fromTo(
                    s1Cards,
                    { opacity: 0, y: 30, scale: 0.96 },
                    {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.78,
                        stagger: 0.08,
                        ease: 'power3.out',
                        onStart: function () {
                            s1Counters.forEach(function (numEl) { animateCounter(numEl, 1.3); });
                        }
                    },
                    0.54
                );
            }

            // Gentle scroll depth parallax on Hero background
            if (s1BgImg && window.innerWidth > 768) {
                gsap.fromTo(
                    s1BgImg,
                    { yPercent: 0 },
                    {
                        yPercent: 9,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: s1,
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.6,
                            refreshPriority: priority
                        }
                    }
                );
            }
        }

        // ── SECTION 2: 2 TÒA THÁP HỒ BÁN NGUYỆT ─────────────────────────────
        var s2 = document.getElementById('section-towers');
        if (s2) {
            var s2Headings = s2.querySelector('.s2-headings');
            var s2Sub = s2.querySelector('.s2-subtitle');
            var s2Title = s2.querySelector('.s2-title');
            var s2CtaWrap = s2.querySelector('.s2-cta');
            var s2Btns = s2.querySelectorAll('.s2-btn');
            var s2BldgReveal = s2.querySelector('.s2-building__reveal');
            var s2BldgImg = s2.querySelector('.s2-building__img');
            var s2TowerB = s2.querySelector('.s2-tower--b');
            var s2TowerA = s2.querySelector('.s2-tower--a');

            if (s2Headings) s2Headings.classList.remove('js-reveal', 'is-revealed');
            if (s2CtaWrap) s2CtaWrap.classList.remove('js-reveal', 'is-revealed');

            var claimedS2 = claimForGsap([s2Sub, s2Title, s2TowerB, s2TowerA].concat(Array.prototype.slice.call(s2Btns)));
            var s2Start = [s2Sub, s2Title].filter(Boolean);

            var s2Tl = gsap.timeline({
                scrollTrigger: { trigger: s2, start: 'top 78%', once: true, refreshPriority: priority },
                onComplete: function () { releaseHoverTransitions(claimedS2); }
            });

            if (s2Start.length) {
                s2Tl.fromTo(s2Start, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, stagger: 0.11, ease: 'power3.out' }, 0);
            }
            if (s2Btns.length) {
                s2Tl.fromTo(s2Btns, { opacity: 0, y: 20, scale: 0.96 }, { opacity: 1, y: 0, scale: 1, duration: 0.7, stagger: 0.1, ease: 'power3.out' }, 0.18);
            }
            var s2SideX = window.innerWidth > 768 ? 24 : 0;
            var s2SideY = window.innerWidth > 768 ? 0 : 22;
            if (s2TowerB) {
                s2Tl.fromTo(s2TowerB, { opacity: 0, x: -s2SideX, y: s2SideY }, { opacity: 1, x: 0, y: 0, duration: 0.85, ease: 'power3.out' }, 0.28);
            }
            if (s2TowerA) {
                s2Tl.fromTo(s2TowerA, { opacity: 0, x: s2SideX, y: s2SideY }, { opacity: 1, x: 0, y: 0, duration: 0.85, ease: 'power3.out' }, 0.28);
            }

            // Tòa nhà Section 2 đi dần từ dưới lên theo đúng nhịp scroll của người dùng
            if (s2BldgReveal) {
                claimForGsap(s2BldgReveal);
                var s2BldgTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: s2,
                        start: 'top 95%',
                        end: function () { return window.innerWidth <= 768 ? 'top 28%' : 'top 12%'; },
                        scrub: 0.65,
                        invalidateOnRefresh: true,
                        refreshPriority: priority
                    }
                });
                s2BldgTl
                    .fromTo(s2BldgReveal, { yPercent: 44, scale: 0.96, opacity: 0.15 }, { yPercent: 28, scale: 0.975, opacity: 1, duration: 0.35, ease: 'none' })
                    .to(s2BldgReveal, { yPercent: 0, scale: 1, opacity: 1, duration: 0.65, ease: 'power1.out' });
            }

            createWaveParallax(s2.querySelector('.s2-wave--left'), s2.querySelector('.s2-wave--right'), s2, priority);
        }

        // ── SECTION 3: TÀI SẢN TRUYỀN ĐỜI BÊN HỒ BÁN NGUYỆT ──────────────────
        var s3 = document.getElementById('heritage');
        if (s3) {
            var s3TitleWrap = s3.querySelector('.heritage-title');
            var s3Lines = s3.querySelectorAll('.heritage-title__line');
            if (s3TitleWrap) s3TitleWrap.classList.remove('js-reveal', 'is-revealed');
            var claimedS3 = claimForGsap(s3Lines);

            if (s3Lines.length) {
                gsap.timeline({
                    scrollTrigger: {
                        trigger: s3,
                        start: 'top 74%',
                        toggleActions: 'play none none reverse',
                        onEnter: function () { claimForGsap(s3Lines); },
                        onLeaveBack: function () { claimForGsap(s3Lines); },
                        refreshPriority: priority
                    },
                    onComplete: function () { releaseHoverTransitions(claimedS3); }
                }).fromTo(
                    s3Lines,
                    {
                        opacity: 0,
                        x: -36,
                        y: 24,
                        clipPath: 'inset(-20% -5% 105% -5%)'
                    },
                    {
                        opacity: 1,
                        x: 0,
                        y: 0,
                        clipPath: 'inset(-20% -5% -20% -5%)',
                        duration: 0.95,
                        stagger: 0.16,
                        ease: 'power3.out'
                    }
                );
            }

            if (s3TitleWrap && window.innerWidth > 768) {
                gsap.fromTo(
                    s3TitleWrap,
                    { y: -14 },
                    {
                        y: 16,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: s3,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 0.6,
                            refreshPriority: priority
                        }
                    }
                );
            }
        }

        // ── SECTION 4: CHỈ 297 CĂN HỘ TINH TUYỂN ──────────────────────────────
        var s4 = document.getElementById('location');
        if (s4) {
            var s4Header = s4.querySelector('.s4-header');
            var s4TitleLines = s4.querySelectorAll('.s4-title__line1, .s4-title__line2');
            var s4Stats = s4.querySelectorAll('.s4-stat');
            var s4SpecsWrap = s4.querySelector('.s4-specs');
            var s4SpecDividers = s4.querySelectorAll('.s4-specs__divider');
            var s4SpecRows = s4.querySelectorAll('.s4-specs__row');
            var s4BldgWrap = s4.querySelector('.s4-building');
            var s4BldgReveal = s4.querySelector('.s4-building__reveal');
            var s4CountTargets = s4.querySelectorAll('.s4-stat__num--1, .s4-stat__num--2');

            if (s4Header) s4Header.classList.remove('js-reveal', 'is-revealed');
            if (s4SpecsWrap) s4SpecsWrap.classList.remove('js-reveal', 'is-revealed');

            var claimedS4 = claimForGsap(
                Array.prototype.slice.call(s4TitleLines)
                    .concat(Array.prototype.slice.call(s4Stats))
                    .concat(Array.prototype.slice.call(s4SpecRows))
                    .concat(Array.prototype.slice.call(s4SpecDividers))
            );

            var s4Tl = gsap.timeline({
                scrollTrigger: { trigger: s4, start: 'top 78%', once: true, refreshPriority: priority },
                onComplete: function () { releaseHoverTransitions(claimedS4); }
            });

            if (s4TitleLines.length) {
                s4Tl.fromTo(s4TitleLines, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, stagger: 0.12, ease: 'power3.out' }, 0);
            }
            if (s4Stats.length) {
                s4Tl.fromTo(
                    s4Stats,
                    { opacity: 0, y: 26 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        stagger: 0.11,
                        ease: 'power3.out',
                        onStart: function () {
                            s4CountTargets.forEach(function (el) { animateCounter(el, 1.3); });
                        }
                    },
                    0.16
                );
            }
            if (s4SpecRows.length) {
                s4Tl.fromTo(s4SpecRows, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.7, stagger: 0.07, ease: 'power3.out' }, 0.25);
            }
            if (s4SpecDividers.length) {
                s4Tl.fromTo(
                    s4SpecDividers,
                    { scaleX: 0, transformOrigin: 'left center' },
                    { scaleX: 1, duration: 0.75, stagger: 0.08, ease: 'power2.out' },
                    0.28
                );
            }

            // Tòa nhà Section 4 đi dần từ dưới lên theo đúng nhịp scroll của người dùng
            if (s4BldgReveal && s4BldgWrap) {
                claimForGsap(s4BldgReveal);
                var s4BldgTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: s4BldgWrap,
                        start: 'top 98%',
                        end: function () { return window.innerWidth <= 768 ? 'top 48%' : 'top 22%'; },
                        scrub: 0.65,
                        invalidateOnRefresh: true,
                        refreshPriority: priority
                    }
                });
                s4BldgTl
                    .fromTo(s4BldgReveal, { yPercent: 44, scale: 0.96, opacity: 0.15 }, { yPercent: 28, scale: 0.975, opacity: 1, duration: 0.35, ease: 'none' })
                    .to(s4BldgReveal, { yPercent: 0, scale: 1, opacity: 1, duration: 0.65, ease: 'power1.out' });
            }

            createWaveParallax(s4.querySelector('.s4-wave--left'), s4.querySelector('.s4-wave--right'), s4, priority);
        }

        // ── SECTION 5: 4 CHỈ SỐ QUY MÔ & 4 LÝ DO NÊN SỞ HỮU ──────────────────
        var s5 = document.getElementById('amenities');
        if (s5) {
            var s5Kpis = s5.querySelectorAll('.s5-kpi');
            var s5KpiNums = s5.querySelectorAll('.s5-kpi__num');
            var s5Left = s5.querySelector('.s5-left');
            var s5MiniSpecs = s5.querySelectorAll('.s5-minispec');
            var s5Big4 = s5.querySelector('.s5-headline__big4');
            var s5HeadlineRows = s5.querySelectorAll('.s5-headline__row1, .s5-headline__row2, .s5-headline__row3, .s5-headline__row4');
            var s5CtaBtn = s5.querySelector('.s5-cta-btn');
            var s5Slider = s5.querySelector('.s5-slider');
            var s5Viewport = s5.querySelector('.s5-slider__viewport');
            var s5Caption = s5.querySelector('.s5-slider__caption');
            var s5Nav = s5.querySelector('.s5-slider__nav');

            if (s5Left) s5Left.classList.remove('js-reveal', 'is-revealed');
            if (s5Slider) s5Slider.classList.remove('js-reveal', 'is-revealed');

            var claimedS5 = claimForGsap(
                Array.prototype.slice.call(s5Kpis)
                    .concat(Array.prototype.slice.call(s5MiniSpecs))
                    .concat([s5Big4, s5CtaBtn, s5Viewport, s5Caption, s5Nav])
                    .concat(Array.prototype.slice.call(s5HeadlineRows))
            );

            var s5Tl = gsap.timeline({
                scrollTrigger: { trigger: s5, start: 'top 78%', once: true, refreshPriority: priority },
                onComplete: function () {
                    releaseHoverTransitions(claimedS5);
                    if (s5Viewport) gsap.set(s5Viewport, { clearProps: 'clipPath,opacity' });
                }
            });

            if (s5Kpis.length) {
                s5Tl.fromTo(
                    s5Kpis,
                    { opacity: 0, y: 26 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.78,
                        stagger: 0.09,
                        ease: 'power3.out',
                        onStart: function () {
                            s5KpiNums.forEach(function (el) { animateCounter(el, 1.35); });
                        }
                    },
                    0
                );
            }
            if (s5MiniSpecs.length) {
                s5Tl.fromTo(s5MiniSpecs, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.7, stagger: 0.08, ease: 'power3.out' }, 0.16);
            }
            if (s5Big4) {
                s5Tl.fromTo(s5Big4, { opacity: 0, scale: 0.88, y: 20 }, { opacity: 1, scale: 1, y: 0, duration: 0.95, ease: 'power3.out' }, 0.2);
            }
            if (s5HeadlineRows.length) {
                s5Tl.fromTo(s5HeadlineRows, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, stagger: 0.07, ease: 'power3.out' }, 0.26);
            }
            if (s5CtaBtn) {
                s5Tl.fromTo(s5CtaBtn, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, 0.42);
            }
            if (s5Viewport) {
                s5Tl.fromTo(
                    s5Viewport,
                    { opacity: 0, clipPath: 'inset(0 100% 0 0)' },
                    { opacity: 1, clipPath: 'inset(0 0% 0 0)', duration: 0.95, ease: 'power3.out' },
                    0.22
                );
            }
            if (s5Caption) {
                s5Tl.fromTo(s5Caption, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }, 0.45);
            }
            if (s5Nav) {
                s5Tl.fromTo(s5Nav, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.65, ease: 'power3.out' }, 0.52);
            }
        }
    }

    // ── GSAP Choreography BELOW Section 6 (Lead Forms, S7..S14) ──────────────
    function initMotionBelowMap() {
        var gsap = window.gsap;

        // ── ALL 4 REUSABLE LEAD FORMS ('.s5-lead') ────────────────────────────
        document.querySelectorAll('.s5-lead').forEach(function (leadSec) {
            var isAboveMap = leadSec.id === 'section-lead-form' || leadSec.id === 'section-lead-form-2';
            var priority = isAboveMap ? 2 : -2;

            var container = leadSec.querySelector('.s5-lead__container');
            var badge = leadSec.querySelector('.s5-lead__badge');
            var title = leadSec.querySelector('.s5-lead__title');
            var subtitle = leadSec.querySelector('.s5-lead__subtitle');
            var fields = leadSec.querySelectorAll('.s5-lead__field');
            var submit = leadSec.querySelector('.s5-lead__submit');
            var disclaimer = leadSec.querySelector('.s5-lead__disclaimer');

            if (container) container.classList.remove('js-reveal', 'is-revealed');

            var claimedLead = claimForGsap([badge, title, subtitle, submit, disclaimer].concat(Array.prototype.slice.call(fields)));

            var leadTl = gsap.timeline({
                scrollTrigger: { trigger: leadSec, start: 'top 82%', once: true, refreshPriority: priority },
                onComplete: function () {
                    releaseHoverTransitions(claimedLead);
                    if (badge) gsap.set(badge, { clearProps: 'clipPath,opacity' });
                    if (submit) gsap.set(submit, { clearProps: 'clipPath,opacity' });
                }
            });

            if (badge) {
                leadTl.fromTo(
                    badge,
                    { opacity: 0, clipPath: 'inset(0 45% 0 45% round 9999px)' },
                    { opacity: 1, clipPath: 'inset(0 0% 0 0% round 9999px)', duration: 0.72, ease: 'power3.out' },
                    0
                );
            }
            if (title) {
                leadTl.fromTo(title, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, 0.1);
            }
            if (subtitle) {
                leadTl.fromTo(subtitle, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.65, ease: 'power3.out' }, 0.18);
            }
            if (fields.length) {
                leadTl.fromTo(fields, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.68, stagger: 0.08, ease: 'power3.out' }, 0.24);
            }
            if (submit) {
                leadTl.fromTo(
                    submit,
                    { opacity: 0, clipPath: 'inset(0 45% 0 45% round 9999px)' },
                    { opacity: 1, clipPath: 'inset(0 0% 0 0% round 9999px)', duration: 0.7, ease: 'power3.out' },
                    0.4
                );
            }
            if (disclaimer) {
                leadTl.fromTo(disclaimer, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power2.out' }, 0.48);
            }

            createWaveParallax(leadSec.querySelector('.s5-lead__wave--left'), leadSec.querySelector('.s5-lead__wave--right'), leadSec, priority);
        });

        var belowPriority = -2;

        // ── SECTION 7: ĐỐI TÁC QUỐC TẾ ────────────────────────────────────────
        var s7 = document.getElementById('section-international-partners');
        if (s7) {
            var s7Header = s7.querySelector('.s7-partners__header');
            var s7TitleLines = s7.querySelectorAll('.s7-partners__title-line');
            var s7Dev = s7.querySelector('.s7-partners__developer');
            var s7Partners = s7.querySelectorAll('.s7-partner');
            var s7LogoBoxes = s7.querySelectorAll('.s7-partner__logo-box');
            var s7CapSpans = s7.querySelectorAll('.s7-partner__caption span');
            var s7PartnerAnchor = s7.querySelector('.s7-partner--handel .s7-partner__logo-box') || s7.querySelector('.s7-partners__grid');

            if (s7Header) s7Header.classList.remove('js-reveal', 'is-revealed');
            s7Partners.forEach(function (p) { p.classList.remove('js-reveal', 'is-revealed'); });

            var claimedS7Head = claimForGsap(s7TitleLines);
            var claimedS7Dev = claimForGsap(s7Dev);
            var claimedS7Partners = claimForGsap(
                Array.prototype.slice.call(s7LogoBoxes)
                    .concat(Array.prototype.slice.call(s7CapSpans))
            );

            if (s7TitleLines.length) {
                gsap.timeline({
                    scrollTrigger: {
                        trigger: s7Header || s7,
                        start: 'top 86%',
                        toggleActions: 'play none none reverse',
                        refreshPriority: belowPriority
                    },
                    onComplete: function () { releaseHoverTransitions(claimedS7Head); }
                }).fromTo(
                    s7TitleLines,
                    { opacity: 0, y: 34 },
                    { opacity: 1, y: 0, duration: 0.85, stagger: 0.14, ease: 'power3.out' }
                );
            }

            if (s7Dev) {
                gsap.timeline({
                    scrollTrigger: {
                        trigger: s7Dev,
                        start: 'top 84%',
                        toggleActions: 'play none none reverse',
                        refreshPriority: belowPriority
                    },
                    onComplete: function () { releaseHoverTransitions(claimedS7Dev); }
                }).fromTo(
                    s7Dev,
                    { opacity: 0, y: 34, scale: 0.88 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.9, ease: 'power3.out' }
                );
            }

            if (s7LogoBoxes.length || s7CapSpans.length) {
                var s7PartnersTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: s7PartnerAnchor || s7,
                        start: 'top 88%',
                        toggleActions: 'play none none reverse',
                        onEnter: function () { claimForGsap(claimedS7Partners); },
                        onLeaveBack: function () { claimForGsap(claimedS7Partners); },
                        refreshPriority: belowPriority
                    },
                    onComplete: function () { releaseHoverTransitions(claimedS7Partners); }
                });
                if (s7LogoBoxes.length) {
                    s7PartnersTl.fromTo(
                        s7LogoBoxes,
                        { opacity: 0, y: 44, scale: 0.86 },
                        { opacity: 1, y: 0, scale: 1, duration: 0.85, stagger: 0.11, ease: 'power3.out' },
                        0
                    );
                }
                if (s7CapSpans.length) {
                    s7PartnersTl.fromTo(
                        s7CapSpans,
                        { opacity: 0, y: 18 },
                        { opacity: 1, y: 0, duration: 0.72, stagger: 0.055, ease: 'power2.out' },
                        0.16
                    );
                }
            }

            createWaveParallax(s7.querySelector('.s7-partners__wave--left'), s7.querySelector('.s7-partners__wave--right'), s7, belowPriority);
        }

        // ── SECTION 8: ĐỐI TÁC TƯ VẤN & BẢO CHỨNG EDGE ──────────────────────
        var s8 = document.getElementById('section-consulting-partners');
        if (s8) {
            var s8Header = s8.querySelector('.s8-consultants__header');
            var s8TitleLines = s8.querySelectorAll('.s8-consultants__title-line');
            var s8Items = s8.querySelectorAll('.s8-consultant');
            var s8Logos = s8.querySelectorAll('.s8-consultant__logo-box');
            var s8CapSpans = s8.querySelectorAll('.s8-consultant__caption span');
            var s8Diamonds = s8.querySelectorAll('.s8-consultants__diamond');
            var s8Edge = s8.querySelector('.s8-consultants__edge');

            if (s8Header) s8Header.classList.remove('js-reveal', 'is-revealed');
            s8Items.forEach(function (c) { c.classList.remove('js-reveal', 'is-revealed'); });

            var claimedS8 = claimForGsap(
                Array.prototype.slice.call(s8TitleLines)
                    .concat(Array.prototype.slice.call(s8Logos))
                    .concat(Array.prototype.slice.call(s8CapSpans))
                    .concat(Array.prototype.slice.call(s8Diamonds))
                    .concat([s8Edge])
            );

            var s8Tl = gsap.timeline({
                scrollTrigger: { trigger: s8, start: 'top 78%', once: true, refreshPriority: belowPriority },
                onComplete: function () {
                    releaseHoverTransitions(claimedS8);
                    s8Diamonds.forEach(function (d) { gsap.set(d, { clearProps: 'transform,opacity' }); });
                }
            });

            if (s8TitleLines.length) {
                s8Tl.fromTo(s8TitleLines, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.85, stagger: 0.11, ease: 'power3.out' }, 0);
            }
            if (s8Logos.length) {
                s8Tl.fromTo(s8Logos, { opacity: 0, y: 20, scale: 0.94 }, { opacity: 1, y: 0, scale: 1, duration: 0.72, stagger: 0.08, ease: 'power3.out' }, 0.2);
            }
            if (s8CapSpans.length) {
                s8Tl.fromTo(s8CapSpans, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.65, stagger: 0.035, ease: 'power2.out' }, 0.28);
            }
            if (s8Diamonds.length) {
                s8Tl.fromTo(s8Diamonds, { opacity: 0, scale: 0, rotation: 45 }, { opacity: 1, scale: 1, rotation: 45, duration: 0.5, stagger: 0.08, ease: 'back.out(1.7)' }, 0.34);
            }
            if (s8Edge) {
                s8Tl.fromTo(s8Edge, { opacity: 0, y: 22 }, { opacity: 1, y: 0, duration: 0.82, ease: 'power3.out' }, 0.44);
            }
        }

        // ── SECTION 9: ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU ──────────────────────
        var s9 = document.getElementById('products');
        if (s9) {
            var s9Header = s9.querySelector('.s9-products__header');
            var s9Cards = s9.querySelectorAll('.s9-card');
            var claimedS9 = claimForGsap([s9Header].concat(Array.prototype.slice.call(s9Cards)));

            var s9Tl = gsap.timeline({
                scrollTrigger: { trigger: s9, start: 'top 78%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS9); }
            });

            if (s9Header) {
                s9Tl.fromTo(s9Header, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0);
            }
            if (s9Cards.length) {
                s9Tl.fromTo(
                    s9Cards,
                    { opacity: 0, y: 38 },
                    { opacity: 1, y: 0, duration: 0.9, stagger: 0.12, ease: 'power3.out' },
                    0.16
                );
            }
        }

        // ── SECTION 10: MẶT BẰNG TỔNG THỂ & QUY MÔ MỘT BIỂU TƯỢNG ────────────
        var s10 = document.getElementById('section-master-plan');
        if (s10) {
            var s10MapPanel = s10.querySelector('.s10-masterplan__map-panel');
            var s10MapImg = s10.querySelector('.s10-masterplan__map-img');
            var s10MapTitle = s10.querySelector('.s10-masterplan__map-title');
            var s10Info = s10.querySelector('.s10-info');
            var s10InfoHead = s10.querySelector('.s10-info__header');
            var s10Kpis = s10.querySelectorAll('.s10-kpi');
            var s10KpiNums = s10.querySelectorAll('.s10-kpi__num');
            var s10Dividers = s10.querySelectorAll('.s10-info__divider');
            var s10Blocks = s10.querySelectorAll('.s10-info__general, .s10-tower, .s10-info__note');

            if (s10MapPanel) s10MapPanel.classList.remove('js-reveal', 'is-revealed');
            if (s10Info) s10Info.classList.remove('js-reveal', 'is-revealed');

            var claimedS10 = claimForGsap(
                [s10MapImg, s10MapTitle, s10InfoHead]
                    .concat(Array.prototype.slice.call(s10Kpis))
                    .concat(Array.prototype.slice.call(s10Dividers))
                    .concat(Array.prototype.slice.call(s10Blocks))
            );

            var s10Tl = gsap.timeline({
                scrollTrigger: { trigger: s10, start: 'top 76%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS10); }
            });

            if (s10MapImg) {
                s10Tl.fromTo(s10MapImg, { opacity: 0, scale: 0.96 }, { opacity: 1, scale: 1, duration: 1.05, ease: 'power3.out' }, 0);
            }
            if (s10MapTitle) {
                s10Tl.fromTo(s10MapTitle, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0.08);
            }
            if (s10InfoHead) {
                s10Tl.fromTo(s10InfoHead, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.78, ease: 'power3.out' }, 0.14);
            }
            if (s10Kpis.length) {
                s10Tl.fromTo(
                    s10Kpis,
                    { opacity: 0, y: 22 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.75,
                        stagger: 0.08,
                        ease: 'power3.out',
                        onStart: function () {
                            s10KpiNums.forEach(function (el) { animateCounter(el, 1.3); });
                        }
                    },
                    0.22
                );
            }
            if (s10Dividers.length) {
                s10Tl.fromTo(
                    s10Dividers,
                    { scaleX: 0, transformOrigin: 'left center' },
                    { scaleX: 1, duration: 0.7, stagger: 0.1, ease: 'power2.out' },
                    0.32
                );
            }
            if (s10Blocks.length) {
                s10Tl.fromTo(s10Blocks, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.78, stagger: 0.1, ease: 'power3.out' }, 0.36);
            }
        }

        // ── SECTION 11: ĐẶC QUYỀN TÔN VINH VỊ THẾ — RESORT LIVING ─────────────
        var s11 = document.getElementById('section-resort-amenities');
        if (s11) {
            var s11Header = s11.querySelector('.s11-resort__header');
            var s11TitleLines = s11.querySelectorAll('.s11-resort__title-line');
            var s11Caption = s11.querySelector('.s11-resort__caption-wrap');
            var s11Controls = s11.querySelector('.s11-resort__controls');
            var s11Thumbs = s11.querySelectorAll('.s11-resort__thumb');
            var s11ActiveBg = s11.querySelector('.s11-resort__bg-item.is-active');

            if (s11Header) s11Header.classList.remove('js-reveal', 'is-revealed');
            if (s11Controls) s11Controls.classList.remove('js-reveal', 'is-revealed');

            var claimedS11 = claimForGsap(
                Array.prototype.slice.call(s11TitleLines)
                    .concat([s11Caption])
                    .concat(Array.prototype.slice.call(s11Thumbs))
            );

            var s11Tl = gsap.timeline({
                scrollTrigger: { trigger: s11, start: 'top 76%', once: true, refreshPriority: belowPriority },
                onComplete: function () {
                    releaseHoverTransitions(claimedS11);
                    if (s11ActiveBg) gsap.set(s11ActiveBg, { clearProps: 'transform' });
                }
            });

            if (s11ActiveBg) {
                s11Tl.fromTo(s11ActiveBg, { scale: 1.07 }, { scale: 1, duration: 1.25, ease: 'power2.out' }, 0);
            }
            if (s11TitleLines.length) {
                s11Tl.fromTo(s11TitleLines, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, stagger: 0.12, ease: 'power3.out' }, 0.08);
            }
            if (s11Caption) {
                s11Tl.fromTo(s11Caption, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.78, ease: 'power3.out' }, 0.24);
            }
            if (s11Thumbs.length) {
                s11Tl.fromTo(
                    s11Thumbs,
                    { opacity: 0, y: 22, scale: 0.95 },
                    {
                        opacity: function (i, target) { return target.classList.contains('is-active') ? 1 : 0.72; },
                        y: 0,
                        scale: 1,
                        duration: 0.72,
                        stagger: 0.08,
                        ease: 'power3.out'
                    },
                    0.28
                );
            }
        }

        // ── SECTION 12: BÀN GIAO TIÊU CHUẨN LUXURY CHÂU ÂU ────────────────────
        var s12 = document.getElementById('section-luxury-handover');
        if (s12) {
            var s12Header = s12.querySelector('.s12-handover__header');
            var s12MainFrame = s12.querySelector('.s12-handover__main-frame');
            var s12PreviewFrame = s12.querySelector('.s12-handover__preview-frame');
            var s12Nav = s12.querySelector('.s12-handover__nav');
            var s12Caption = s12.querySelector('.s12-handover__caption');

            var claimedS12 = claimForGsap([s12Header, s12MainFrame, s12PreviewFrame, s12Nav, s12Caption]);

            var s12Tl = gsap.timeline({
                scrollTrigger: { trigger: s12, start: 'top 76%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS12); }
            });

            if (s12Header) {
                s12Tl.fromTo(s12Header, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0);
            }
            if (s12MainFrame) {
                s12Tl.fromTo(s12MainFrame, { opacity: 0, y: 34, scale: 0.97 }, { opacity: 1, y: 0, scale: 1, duration: 0.95, ease: 'power3.out' }, 0.14);
            }
            if (s12PreviewFrame) {
                s12Tl.fromTo(s12PreviewFrame, { opacity: 0, x: 28, scale: 0.97 }, { opacity: 1, x: 0, scale: 1, duration: 0.9, ease: 'power3.out' }, 0.24);
            }
            if (s12Nav) {
                s12Tl.fromTo(s12Nav, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.68, ease: 'power3.out' }, 0.34);
            }
            if (s12Caption) {
                s12Tl.fromTo(s12Caption, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }, 0.4);
            }
        }

        // ── SECTION 13: THƯ VIỆN HÌNH ẢNH & VIDEO ────────────────────────────
        var s13 = document.getElementById('gallery');
        if (s13) {
            var s13Header = s13.querySelector('.s13-gallery__header');
            var s13PanelImg = s13.querySelector('.s13-gallery__panel[data-gallery-panel="images"]');
            var s13Items = s13.querySelectorAll('.s13-gallery__panel[data-gallery-panel="images"] .s13-gallery__item');

            if (s13PanelImg) s13PanelImg.classList.remove('js-reveal', 'is-revealed');
            var claimedS13 = claimForGsap([s13Header].concat(Array.prototype.slice.call(s13Items)));

            var s13Tl = gsap.timeline({
                scrollTrigger: { trigger: s13, start: 'top 76%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS13); }
            });

            if (s13Header) {
                s13Tl.fromTo(s13Header, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0);
            }
            if (s13Items.length) {
                s13Tl.fromTo(
                    s13Items,
                    { opacity: 0, y: 26, scale: 0.96 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.68, stagger: { amount: 0.48, from: 'start' }, ease: 'power3.out' },
                    0.16
                );
            }
        }

        // ── SECTION 14: FOOTER & LIÊN HỆ ─────────────────────────────────────
        var s14 = document.getElementById('section-footer');
        if (s14) {
            var s14Left = s14.querySelector('.s14-footer__left');
            var s14Right = s14.querySelector('.s14-footer__right');
            var s14Divider = s14.querySelector('.s14-footer__divider');
            var s14Disclaimer = s14.querySelector('.s14-footer__disclaimer');
            var s14Socials = s14.querySelectorAll('.s14-footer__social-btn');

            var claimedS14 = claimForGsap([s14Left, s14Right, s14Divider, s14Disclaimer].concat(Array.prototype.slice.call(s14Socials)));

            var s14Tl = gsap.timeline({
                scrollTrigger: { trigger: s14, start: 'top 90%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS14); }
            });

            if (s14Left) {
                s14Tl.fromTo(s14Left, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0);
            }
            if (s14Right) {
                s14Tl.fromTo(s14Right, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0.12);
            }
            if (s14Socials.length) {
                s14Tl.fromTo(s14Socials, { opacity: 0, y: 14, scale: 0.9 }, { opacity: 1, y: 0, scale: 1, duration: 0.55, stagger: 0.06, ease: 'back.out(1.4)' }, 0.28);
            }
            if (s14Divider) {
                s14Tl.fromTo(s14Divider, { scaleX: 0, transformOrigin: 'left center' }, { scaleX: 1, duration: 0.8, ease: 'power2.out' }, 0.34);
            }
            if (s14Disclaimer) {
                s14Tl.fromTo(s14Disclaimer, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.65, ease: 'power2.out' }, 0.42);
            }

            createWaveParallax(s14.querySelector('.s14-footer__wave--left'), s14.querySelector('.s14-footer__wave--right'), s14, belowPriority);
        }
    }

    // ── Smooth Scroll for in-page anchors ──────────────────────────────────────
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var rawHref = this.getAttribute('href');
                if (rawHref === '#popup-bao-gia' || this.hasAttribute('data-open-quote-popup')) return;
                var targetId = rawHref.slice(1);
                if (!targetId) return;
                var target = document.getElementById(targetId);
                if (!target && targetId === 'location') {
                    target = document.getElementById('vi-tri');
                }
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                    var navMenu = document.getElementById('s1-nav-menu');
                    var navToggle = document.getElementById('s1-nav-toggle');
                    if (navMenu && navMenu.classList.contains('is-open')) {
                        navMenu.classList.remove('is-open');
                        if (navToggle) navToggle.classList.remove('is-active');
                    }
                }
            });
        });
    }

    // ── Mobile Navigation Toggle ───────────────────────────────────────────────
    function initMobileNav() {
        var toggle = document.getElementById('s1-nav-toggle');
        var menu = document.getElementById('s1-nav-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function () {
            toggle.classList.toggle('is-active');
            menu.classList.toggle('is-open');
        });
    }

    // ── Section 5: 4 Reasons Carousel / Slider ─────────────────────────────────
    function initReasonsSlider() {
        var viewport = document.querySelector('.s5-slider__viewport');
        var track = document.getElementById('s5-slider-track');
        var numEl = document.getElementById('s5-slider-num');
        var descEl = document.getElementById('s5-slider-desc');
        var prevBtn = document.getElementById('s5-slider-prev');
        var nextBtn = document.getElementById('s5-slider-next');
        if (!track || !prevBtn || !nextBtn) return;

        var slides = Array.prototype.slice.call(track.querySelectorAll('.s5-slider__slide'));
        var total = slides.length;
        if (!total) return;
        var current = 0;

        function updateSlider(index) {
            current = (index + total) % total;
            var slideEl = slides[current];
            var slideWidth = slideEl.getBoundingClientRect().width;
            var trackStyle = window.getComputedStyle(track);
            var gap = parseFloat(trackStyle.columnGap || trackStyle.gap || 0) || 0;
            var offset = current * (slideWidth + gap);
            track.style.transform = 'translate3d(' + (-offset) + 'px, 0, 0)';

            slides.forEach(function (s, i) {
                s.classList.toggle('is-active', i === current);
            });

            if (numEl && descEl) {
                numEl.textContent = slideEl.getAttribute('data-num') || ('0' + (current + 1));
                descEl.textContent = slideEl.getAttribute('data-desc') || '';
                animateCaptionSwap([numEl, descEl]);
            }
        }

        prevBtn.addEventListener('click', function () {
            updateSlider(current - 1);
        });

        nextBtn.addEventListener('click', function () {
            updateSlider(current + 1);
        });

        attachSwipeHandler(
            viewport,
            function () { updateSlider(current - 1); },
            function () { updateSlider(current + 1); }
        );

        window.addEventListener('resize', function () {
            updateSlider(current);
        });
    }

    // ── Section 6: 3D Location Map GSAP ScrollTrigger & Mobile Touch Zoom ──────
    function initLocationScrollReveal() {
        var section = document.getElementById('vi-tri');
        if (!section) return;

        var svgEl = section.querySelector('#tc-location-svg');
        var mapImg = section.querySelector('#tc-location-map');
        var circleEl = section.querySelector('#tc-location-circle');
        var circleRing = section.querySelector('#tc-location-circle-ring');
        var pinGroup = section.querySelector('#tc-location-pin');
        var mapWrap = section.querySelector('.tc-location__map-wrap');
        var mapBox = section.querySelector('.tc-location__map-box');
        var mapCanvas = section.querySelector('.tc-location__map-canvas');
        var title = section.querySelector('.tc-location__title');
        var ctaWrap = section.querySelector('.tc-location__cta');

        var roadTranVanTra = section.querySelector('#tc-road-tranvantra');
        var roadLutherKing = section.querySelector('#tc-road-lutherking');
        var roadNguyenKhacVien = section.querySelector('#tc-road-nguyenkhacvien');
        var roadPhamThieu = section.querySelector('#tc-road-phamthieu');

        var swapMapHref = function (isMobile) {
            if (!mapImg) return;
            var desktopHref = mapImg.getAttribute('data-desktop-href');
            var mobileHref = mapImg.getAttribute('data-mobile-href');
            var nextHref = isMobile && mobileHref ? mobileHref : desktopHref;
            if (nextHref) {
                mapImg.setAttribute('href', nextHref);
                mapImg.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', nextHref);
                mapImg.setAttribute('preserveAspectRatio', isMobile && mobileHref ? 'xMidYMid slice' : 'xMidYMid meet');
            }
        };

        swapMapHref(window.matchMedia('(max-width: 991px)').matches);

        if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
            if (circleEl) circleEl.setAttribute('r', '1650');
            return;
        }

        window.gsap.registerPlugin(window.ScrollTrigger);
        var gsap = window.gsap;
        var ScrollTrigger = window.ScrollTrigger;

        ScrollTrigger.matchMedia({
            '(min-width: 992px)': function () {
                swapMapHref(false);
                if (svgEl) {
                    svgEl.setAttribute('viewBox', '0 374 2560 1066');
                    svgEl.setAttribute('preserveAspectRatio', 'none');
                }
                if (circleEl) gsap.set(circleEl, { attr: { cx: 1280, cy: 907, r: 0 } });
                if (circleRing) gsap.set(circleRing, { attr: { cx: 1280, cy: 907, r: 0 }, opacity: 0 });
                if (mapImg) gsap.set(mapImg, { opacity: 0 });
                if (pinGroup) gsap.set(pinGroup, { opacity: 0, y: 35 });
                if (title) gsap.set(title, { opacity: 0, y: 28 });
                if (ctaWrap) gsap.set(ctaWrap, { opacity: 0, y: 24 });
                if (roadTranVanTra) gsap.set(roadTranVanTra, { opacity: 0, y: 30 });
                if (roadLutherKing) gsap.set(roadLutherKing, { opacity: 0, y: 30 });
                if (roadNguyenKhacVien) gsap.set(roadNguyenKhacVien, { opacity: 0, y: 30 });
                if (roadPhamThieu) gsap.set(roadPhamThieu, { opacity: 0, y: 30 });

                var tl = gsap.timeline();

                // GIAI ĐOẠN 1 (0.0s -> 3.0s): Hình tròn bung ra từ tâm
                if (mapImg) {
                    tl.to(mapImg, { opacity: 1, duration: 0.3 }, 0);
                }
                if (circleEl) {
                    tl.fromTo(circleEl,
                        { attr: { r: 0 } },
                        { attr: { r: 1650 }, duration: 3.0, ease: 'power1.inOut' },
                        0
                    );
                }
                if (circleRing) {
                    tl.fromTo(circleRing,
                        { attr: { r: 0 }, opacity: 0.95 },
                        { attr: { r: 1650 }, opacity: 0, duration: 3.0, ease: 'power1.inOut' },
                        0
                    );
                }

                // GIAI ĐOẠN 2 (3.0s -> 4.0s): Tiêu đề & 2 nút CTA xuất hiện
                if (title) {
                    tl.fromTo(title,
                        { opacity: 0, y: 28 },
                        { opacity: 1, y: 0, duration: 0.75, ease: 'power2.out' },
                        3.0
                    );
                }
                if (ctaWrap) {
                    tl.fromTo(ctaWrap,
                        { opacity: 0, y: 24 },
                        { opacity: 1, y: 0, duration: 0.75, ease: 'power2.out' },
                        3.2
                    );
                }

                // GIAI ĐOẠN 3 (4.0s -> 5.0s): Mô hình 3D Triton Crown xuất hiện tại ô đất trung tâm
                if (pinGroup) {
                    tl.fromTo(pinGroup,
                        { opacity: 0, y: 35 },
                        { opacity: 1, y: 0, duration: 0.9, ease: 'power2.out' },
                        4.0
                    );
                }

                // GIAI ĐOẠN 4 (5.0s -> 6.0s): 4 Tuyến đường lần lượt mọc lên
                if (roadTranVanTra) {
                    tl.fromTo(roadTranVanTra,
                        { opacity: 0, y: 30 },
                        { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' },
                        5.0
                    );
                }
                if (roadLutherKing) {
                    tl.fromTo(roadLutherKing,
                        { opacity: 0, y: 30 },
                        { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' },
                        5.2
                    );
                }
                if (roadNguyenKhacVien) {
                    tl.fromTo(roadNguyenKhacVien,
                        { opacity: 0, y: 30 },
                        { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' },
                        5.4
                    );
                }
                if (roadPhamThieu) {
                    tl.fromTo(roadPhamThieu,
                        { opacity: 0, y: 30 },
                        { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' },
                        5.6
                    );
                }

                // GIAI ĐOẠN 5 (6.0s -> 6.4s): Đệm hoàn tất trước khi thoát ghim
                tl.to({}, { duration: 0.4 }, 6.0);

                var st = ScrollTrigger.create({
                    trigger: section,
                    start: 'top top',
                    end: '+=180%',
                    pin: true,
                    pinSpacing: true,
                    anticipatePin: 1,
                    invalidateOnRefresh: true,
                    scrub: 0.8,
                    animation: tl
                });

                return function () {
                    if (st) st.kill();
                    tl.kill();
                    if (circleEl) gsap.set(circleEl, { clearProps: 'all' });
                    if (circleRing) gsap.set(circleRing, { clearProps: 'all' });
                    if (mapImg) gsap.set(mapImg, { clearProps: 'all' });
                    if (pinGroup) gsap.set(pinGroup, { clearProps: 'all' });
                    if (title) gsap.set(title, { clearProps: 'all' });
                    if (ctaWrap) gsap.set(ctaWrap, { clearProps: 'all' });
                    if (roadTranVanTra) gsap.set(roadTranVanTra, { clearProps: 'all' });
                    if (roadLutherKing) gsap.set(roadLutherKing, { clearProps: 'all' });
                    if (roadNguyenKhacVien) gsap.set(roadNguyenKhacVien, { clearProps: 'all' });
                    if (roadPhamThieu) gsap.set(roadPhamThieu, { clearProps: 'all' });
                };
            },

            '(max-width: 991px)': function () {
                swapMapHref(true);
                if (svgEl) {
                    svgEl.setAttribute('viewBox', '0 0 2560 1440');
                    svgEl.setAttribute('preserveAspectRatio', 'xMidYMid slice');
                }
                if (circleEl) gsap.set(circleEl, { attr: { cx: 1280, cy: 720, r: 0 } });
                if (circleRing) gsap.set(circleRing, { attr: { cx: 1280, cy: 720, r: 0 }, opacity: 0 });
                var SVG_W = 2560;
                var SVG_H = 1440;
                var currentScale = 0.44;
                var currentX = 0;
                var currentY = 0;
                var hasUserScrolled = false;

                var hintEl = (mapBox || section).querySelector('.tc-location__map-hint');
                var toastEl = (mapBox || section).querySelector('.tc-location__map-two-finger-toast');
                var btnZoomIn = (mapBox || section).querySelector('.tc-location__zoom-btn--in');
                var btnZoomOut = (mapBox || section).querySelector('.tc-location__zoom-btn--out');
                var btnReset = (mapBox || section).querySelector('.tc-location__zoom-btn--reset');
                var toastTimer = null;

                var hideHint = function () {
                    if (hintEl && !hintEl.classList.contains('is-hidden')) {
                        hintEl.classList.add('is-hidden');
                    }
                };

                var showToast = function () {
                    if (!toastEl) return;
                    toastEl.classList.add('is-visible');
                    clearTimeout(toastTimer);
                    toastTimer = setTimeout(function () {
                        if (toastEl) toastEl.classList.remove('is-visible');
                    }, 1600);
                };

                var clampAndApply = function (isAnimated) {
                    if (!mapCanvas || !mapWrap) return;
                    var wrapW = mapWrap.clientWidth || 390;
                    var wrapH = mapWrap.clientHeight || 480;
                    var renderedW = SVG_W * currentScale;
                    var renderedH = SVG_H * currentScale;

                    if (renderedW > wrapW) {
                        currentX = Math.min(0, Math.max(wrapW - renderedW, currentX));
                    } else {
                        currentX = (wrapW - renderedW) / 2;
                    }

                    if (renderedH > wrapH) {
                        currentY = Math.min(0, Math.max(wrapH - renderedH, currentY));
                    } else {
                        currentY = (wrapH - renderedH) / 2;
                    }

                    if (isAnimated) {
                        mapCanvas.style.transition = 'transform 0.32s cubic-bezier(0.25, 1, 0.5, 1)';
                        setTimeout(function () {
                            if (mapCanvas) mapCanvas.style.transition = '';
                        }, 330);
                    } else {
                        mapCanvas.style.transition = '';
                    }

                    mapCanvas.style.transform = 'translate3d(' + currentX.toFixed(2) + 'px, ' + currentY.toFixed(2) + 'px, 0) scale(' + currentScale.toFixed(4) + ')';
                };

                var centerOnFocus = function (scale, isAnimated) {
                    if (!mapWrap) return;
                    var wrapW = mapWrap.clientWidth || 390;
                    var wrapH = mapWrap.clientHeight || 480;

                    var minScale = Math.max(0.15, wrapW / SVG_W);
                    var maxScale = 0.85;
                    var defaultScale = Math.max(0.42, wrapW / 910);

                    currentScale = scale || defaultScale;
                    currentScale = Math.min(maxScale, Math.max(minScale, currentScale));

                    currentX = (wrapW / 2) - (1360 * currentScale);
                    currentY = (wrapH / 2) - (860 * currentScale);

                    clampAndApply(isAnimated);
                };

                centerOnFocus(null, false);
                setTimeout(function () { centerOnFocus(null, false); }, 80);
                setTimeout(function () { centerOnFocus(null, false); }, 250);
                setTimeout(function () { centerOnFocus(null, false); }, 600);

                var touchMode = 'none';
                var startDist = 0;
                var startScale = 1;
                var startMidX = 0, startMidY = 0;
                var startPanX = 0, startPanY = 0;
                var singleTouchStartX = 0, singleTouchStartY = 0;

                var getTouchDist = function (t1, t2) {
                    return Math.hypot(t1.clientX - t2.clientX, t1.clientY - t2.clientY);
                };

                var getTouchMid = function (t1, t2, rect) {
                    return {
                        x: ((t1.clientX + t2.clientX) / 2) - rect.left,
                        y: ((t1.clientY + t2.clientY) / 2) - rect.top
                    };
                };

                var onTouchStart = function (e) {
                    if (e.touches.length === 2) {
                        touchMode = 'pinch';
                        hasUserScrolled = true;
                        hideHint();
                        if (toastEl) toastEl.classList.remove('is-visible');

                        var rect = mapWrap.getBoundingClientRect();
                        startDist = getTouchDist(e.touches[0], e.touches[1]);
                        var mid = getTouchMid(e.touches[0], e.touches[1], rect);
                        startMidX = mid.x;
                        startMidY = mid.y;
                        startScale = currentScale;
                        startPanX = currentX;
                        startPanY = currentY;

                        if (e.cancelable) e.preventDefault();
                    } else if (e.touches.length === 1) {
                        touchMode = 'single';
                        singleTouchStartX = e.touches[0].clientX;
                        singleTouchStartY = e.touches[0].clientY;
                    }
                };

                var onTouchMove = function (e) {
                    if (touchMode === 'pinch' && e.touches.length === 2) {
                        if (e.cancelable) e.preventDefault();

                        var rect = mapWrap.getBoundingClientRect();
                        var newDist = getTouchDist(e.touches[0], e.touches[1]);
                        var newMid = getTouchMid(e.touches[0], e.touches[1], rect);

                        var wrapW = mapWrap.clientWidth || 390;
                        var minS = Math.max(0.15, wrapW / SVG_W);
                        var maxS = 0.85;

                        var scaleRatio = newDist / (startDist || 1);
                        var newScale = Math.min(maxS, Math.max(minS, startScale * scaleRatio));

                        var factor = newScale / startScale;
                        var dx = newMid.x - startMidX;
                        var dy = newMid.y - startMidY;

                        currentX = startMidX - ((startMidX - startPanX) * factor) + dx;
                        currentY = startMidY - ((startMidY - startPanY) * factor) + dy;
                        currentScale = newScale;

                        clampAndApply(false);
                    } else if (touchMode === 'single' && e.touches.length === 1) {
                        var diffX = Math.abs(e.touches[0].clientX - singleTouchStartX);
                        var diffY = Math.abs(e.touches[0].clientY - singleTouchStartY);
                        if (diffX > 30 && diffX > diffY * 1.5) {
                            showToast();
                        }
                    }
                };

                var onTouchEnd = function (e) {
                    if (e.touches.length < 2 && touchMode === 'pinch') {
                        touchMode = 'none';
                    }
                    if (e.touches.length === 0) {
                        touchMode = 'none';
                    }
                };

                if (mapWrap) {
                    mapWrap.addEventListener('touchstart', onTouchStart, { passive: false });
                    mapWrap.addEventListener('touchmove', onTouchMove, { passive: false });
                    mapWrap.addEventListener('touchend', onTouchEnd, { passive: true });
                    mapWrap.addEventListener('touchcancel', onTouchEnd, { passive: true });
                }

                var zoomByFactor = function (factor) {
                    hasUserScrolled = true;
                    hideHint();
                    var wrapW = mapWrap.clientWidth || 390;
                    var centerX = wrapW / 2;
                    var centerY = (mapWrap.clientHeight || 480) / 2;

                    var minS = Math.max(0.15, wrapW / SVG_W);
                    var maxS = 0.85;
                    var newScale = Math.min(maxS, Math.max(minS, currentScale * factor));
                    var f = newScale / currentScale;

                    currentX = centerX - ((centerX - currentX) * f);
                    currentY = centerY - ((centerY - currentY) * f);
                    currentScale = newScale;

                    clampAndApply(true);
                };

                if (btnZoomIn) btnZoomIn.addEventListener('click', function (e) { e.stopPropagation(); zoomByFactor(1.25); });
                if (btnZoomOut) btnZoomOut.addEventListener('click', function (e) { e.stopPropagation(); zoomByFactor(0.8); });
                if (btnReset) btnReset.addEventListener('click', function (e) { e.stopPropagation(); centerOnFocus(null, true); });

                if (circleEl) gsap.set(circleEl, { attr: { r: 0 } });
                if (circleRing) gsap.set(circleRing, { attr: { r: 0 }, opacity: 0 });
                if (mapImg) gsap.set(mapImg, { opacity: 0 });
                if (pinGroup) gsap.set(pinGroup, { opacity: 0, y: 25 });
                if (roadTranVanTra) gsap.set(roadTranVanTra, { opacity: 0, y: 20 });
                if (roadLutherKing) gsap.set(roadLutherKing, { opacity: 0, y: 20 });
                if (roadNguyenKhacVien) gsap.set(roadNguyenKhacVien, { opacity: 0, y: 20 });
                if (roadPhamThieu) gsap.set(roadPhamThieu, { opacity: 0, y: 20 });

                var mobMapTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: mapBox || mapWrap || section,
                        start: 'top 80%',
                        toggleActions: 'play reverse play reverse',
                        onEnter: function () {
                            if (!hasUserScrolled) centerOnFocus(null, true);
                        }
                    }
                });

                if (mapImg) mobMapTl.to(mapImg, { opacity: 1, duration: 0.25 }, 0);
                if (circleEl) mobMapTl.fromTo(circleEl, { attr: { r: 0 } }, { attr: { r: 1650 }, duration: 1.0, ease: 'power1.inOut' }, 0);
                if (circleRing) mobMapTl.fromTo(circleRing, { attr: { r: 0 }, opacity: 0.9 }, { attr: { r: 1650 }, opacity: 0, duration: 1.0, ease: 'power1.inOut' }, 0);
                if (pinGroup) mobMapTl.fromTo(pinGroup, { opacity: 0, y: 25 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power2.out' }, 0.6);
                if (roadTranVanTra) mobMapTl.fromTo(roadTranVanTra, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power2.out' }, 0.8);
                if (roadLutherKing) mobMapTl.fromTo(roadLutherKing, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power2.out' }, 0.95);
                if (roadNguyenKhacVien) mobMapTl.fromTo(roadNguyenKhacVien, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power2.out' }, 1.1);
                if (roadPhamThieu) mobMapTl.fromTo(roadPhamThieu, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.4, ease: 'power2.out' }, 1.25);
            }
        });
    }

    // ── Section 9: 3-Card Product Lines Interactive Accordion ──────────────────
    function initProductCardsAccordion() {
        var grid = document.getElementById('s9-products-grid');
        if (!grid) return;

        var cards = Array.prototype.slice.call(grid.querySelectorAll('.s9-card'));
        if (!cards.length) return;

        function setActiveCard(activeCard) {
            cards.forEach(function (c) {
                c.classList.toggle('is-active', c === activeCard);
            });
        }

        cards.forEach(function (card) {
            card.addEventListener('mouseenter', function () {
                if (window.innerWidth > 768) {
                    setActiveCard(card);
                }
            });

            card.addEventListener('click', function () {
                if (window.innerWidth > 768) {
                    setActiveCard(card);
                }
            });
        });

        grid.addEventListener('mouseleave', function () {
            if (window.innerWidth > 768 && cards[1]) {
                setActiveCard(cards[1]);
            }
        });
    }

    // ── Section 11: Dynamic Resort Amenities Gallery & Thumbnail Carousel ──────
    function initAmenitiesGallerySlider() {
        var section = document.getElementById('section-resort-amenities');
        var bgStage = document.getElementById('s11-bg-stage');
        var captionEl = document.getElementById('s11-active-caption');
        var track = document.getElementById('s11-thumbs-track');
        var prevBtn = document.getElementById('s11-prev-btn');
        var nextBtn = document.getElementById('s11-next-btn');
        if (!bgStage || !track) return;

        var bgItems = Array.prototype.slice.call(bgStage.querySelectorAll('.s11-resort__bg-item'));
        var thumbs = Array.prototype.slice.call(track.querySelectorAll('.s11-resort__thumb'));
        var total = thumbs.length;
        if (!total) return;

        var current = 0;

        function goToSlide(index) {
            current = (index + total) % total;

            bgItems.forEach(function (bg, i) {
                bg.classList.toggle('is-active', i === current);
            });

            thumbs.forEach(function (th, i) {
                th.classList.toggle('is-active', i === current);
            });

            if (captionEl && thumbs[current]) {
                captionEl.textContent = thumbs[current].getAttribute('data-title') || '';
                animateCaptionSwap([captionEl]);
            }

            var visibleCount = window.innerWidth <= 768 ? 2 : 3;
            if (total > visibleCount) {
                var maxOffsetIndex = Math.max(0, total - visibleCount);
                var startIdx = Math.min(maxOffsetIndex, Math.max(0, current - 1));
                var thumbW = thumbs[0].getBoundingClientRect().width;
                var trackStyle = window.getComputedStyle(track);
                var gap = parseFloat(trackStyle.columnGap || trackStyle.gap || 0) || 0;
                var offset = startIdx * (thumbW + gap);
                track.style.transform = 'translate3d(' + (-offset) + 'px, 0, 0)';
            } else {
                track.style.transform = 'translate3d(0, 0, 0)';
            }
        }

        thumbs.forEach(function (th, idx) {
            th.addEventListener('click', function () {
                goToSlide(idx);
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goToSlide(current - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goToSlide(current + 1);
            });
        }

        attachSwipeHandler(
            section,
            function () { goToSlide(current - 1); },
            function () { goToSlide(current + 1); }
        );

        window.addEventListener('resize', function () {
            goToSlide(current);
        });
    }

    // ── Section 12: Dynamic European Luxury Handover Split Slider ──────────────
    function initHandoverSlider() {
        var mainFrame = document.querySelector('.s12-handover__main-frame');
        var mainStage = document.getElementById('s12-main-stage');
        var previewStage = document.getElementById('s12-preview-stage');
        var previewFrame = document.getElementById('s12-preview-frame');
        var brandEl = document.getElementById('s12-active-brand');
        var descEl = document.getElementById('s12-active-desc');
        var prevBtn = document.getElementById('s12-prev-btn');
        var nextBtn = document.getElementById('s12-next-btn');
        var section = document.getElementById('section-luxury-handover');
        if (!mainStage || !section) return;

        var mainSlides = Array.prototype.slice.call(mainStage.querySelectorAll('.s12-handover__main-slide'));
        var previewSlides = previewStage
            ? Array.prototype.slice.call(previewStage.querySelectorAll('.s12-handover__preview-slide'))
            : [];
        var total = mainSlides.length;
        if (!total) return;

        var slidesData = [];
        try {
            slidesData = JSON.parse(section.getAttribute('data-slides') || '[]');
        } catch (err) {
            slidesData = [];
        }

        var current = 0;

        function updateHandover(index) {
            current = (index + total) % total;
            var nextIdx = total > 1 ? (current + 1) % total : 0;

            mainSlides.forEach(function (s, i) {
                s.classList.toggle('is-active', i === current);
            });

            previewSlides.forEach(function (s, i) {
                s.classList.toggle('is-active', i === nextIdx);
            });

            if (slidesData[current]) {
                if (brandEl) brandEl.textContent = slidesData[current].brand || '';
                if (descEl) descEl.textContent = slidesData[current].desc || '';
                animateCaptionSwap([brandEl, descEl]);
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                updateHandover(current - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                updateHandover(current + 1);
            });
        }

        if (previewFrame) {
            previewFrame.addEventListener('click', function () {
                updateHandover(current + 1);
            });
        }

        attachSwipeHandler(
            mainFrame,
            function () { updateHandover(current - 1); },
            function () { updateHandover(current + 1); }
        );
    }

    // ── Section 13: Gallery Tabs (Hình Ảnh / Video) & Lightbox Modal ───────────
    function initGalleryTabsAndLightbox() {
        var section = document.getElementById('gallery');
        if (!section) return;

        var tabs = Array.prototype.slice.call(section.querySelectorAll('[data-gallery-tab]'));
        var panels = Array.prototype.slice.call(section.querySelectorAll('[data-gallery-panel]'));

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var targetKey = tab.getAttribute('data-gallery-tab');
                tabs.forEach(function (t) {
                    var active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panels.forEach(function (p) {
                    var match = p.getAttribute('data-gallery-panel') === targetKey;
                    p.classList.toggle('is-active', match);
                    if (match) {
                        p.removeAttribute('hidden');
                        if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
                            var tiles = p.querySelectorAll('.s13-gallery__item');
                            if (tiles.length) {
                                window.gsap.fromTo(
                                    tiles,
                                    { opacity: 0, y: 20, scale: 0.96 },
                                    { opacity: 1, y: 0, scale: 1, duration: 0.55, stagger: { amount: 0.35, from: 'start' }, ease: 'power3.out', clearProps: 'transform,opacity' }
                                );
                            }
                        }
                    } else {
                        p.setAttribute('hidden', 'hidden');
                    }
                });
            });
        });

        var lightbox = document.getElementById('s13-lightbox');
        var lbBody = document.getElementById('s13-lightbox-body');
        var lbCaption = document.getElementById('s13-lightbox-caption');
        var lbClose = document.getElementById('s13-lightbox-close');
        var lbBackdrop = document.getElementById('s13-lightbox-backdrop');
        if (!lightbox || !lbBody) return;

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            lbBody.innerHTML = '';
            if (lbCaption) lbCaption.textContent = '';
        }

        function toYoutubeEmbed(url) {
            var m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{11})/);
            return m ? 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1' : null;
        }

        section.querySelectorAll('.s13-gallery__item.has-media').forEach(function (item) {
            item.addEventListener('click', function () {
                var videoUrl = item.getAttribute('data-video-url');
                var imgSrc = item.getAttribute('data-lightbox-src');
                var title = item.getAttribute('data-lightbox-title') || '';

                lbBody.innerHTML = '';
                if (videoUrl) {
                    var ytEmbed = toYoutubeEmbed(videoUrl);
                    if (ytEmbed) {
                        var iframe = document.createElement('iframe');
                        iframe.src = ytEmbed;
                        iframe.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
                        iframe.setAttribute('allowfullscreen', 'allowfullscreen');
                        lbBody.appendChild(iframe);
                    } else {
                        var video = document.createElement('video');
                        video.src = videoUrl;
                        video.controls = true;
                        video.autoplay = true;
                        lbBody.appendChild(video);
                    }
                } else if (imgSrc) {
                    var img = document.createElement('img');
                    img.src = imgSrc;
                    img.alt = title;
                    lbBody.appendChild(img);
                } else {
                    return;
                }

                if (lbCaption) lbCaption.textContent = title;
                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
            });
        });

        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        if (lbBackdrop) lbBackdrop.addEventListener('click', closeLightbox);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    }

    // ── Quote Registration Popup (Popup Đăng Ký Báo Giá) ───────────────────────
    function initQuotePopup() {
        var popup = document.getElementById('ldp-quote-popup');
        if (!popup) return;

        var autoOpen = popup.getAttribute('data-auto-open') !== 'false';
        var delayMs = parseInt(popup.getAttribute('data-delay-ms') || '2500', 10);
        var autoTimer = null;

        function openPopup() {
            if (autoTimer) {
                clearTimeout(autoTimer);
                autoTimer = null;
            }
            popup.classList.add('is-open');
            popup.setAttribute('aria-hidden', 'false');
        }

        function closePopup() {
            popup.classList.remove('is-open');
            popup.setAttribute('aria-hidden', 'true');
        }

        popup.querySelectorAll('[data-close-quote-popup]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                closePopup();
            });
        });

        document.querySelectorAll('[data-open-quote-popup], a[href="#popup-bao-gia"]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                openPopup();
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && popup.classList.contains('is-open')) {
                closePopup();
            }
        });

        if (window.location.hash === '#popup-bao-gia') {
            openPopup();
        } else if (autoOpen) {
            autoTimer = setTimeout(openPopup, isNaN(delayMs) ? 2500 : delayMs);
        }
    }

    // ── Lead Capture & Anti-Spam AJAX Submit ──────────────────────────────────
    function initLeadForms() {
        var forms = document.querySelectorAll('.s5-lead__form, .s14-footer__form, .ldp-quote-popup__form');
        if (!forms.length) return;

        function showLeadToast(message, isError) {
            var existing = document.getElementById('tc-lead-toast');
            if (existing) existing.remove();
            var toast = document.createElement('div');
            toast.id = 'tc-lead-toast';
            toast.setAttribute('role', 'status');
            toast.textContent = message;
            toast.style.cssText = [
                'position:fixed',
                'bottom:28px',
                'left:50%',
                'transform:translateX(-50%)',
                'z-index:99999',
                isError ? 'background:#7f1d1d' : 'background:linear-gradient(135deg,#8d1c1b,#c84c1d)',
                'color:#fff',
                'padding:12px 22px',
                'border-radius:999px',
                'font-family:var(--font-deck),sans-serif',
                'font-size:14px',
                'font-weight:500',
                'box-shadow:0 10px 30px rgba(0,0,0,0.28)',
                isError ? 'border:1px solid rgba(254,202,202,0.55)' : 'border:1px solid rgba(255,232,198,0.5)',
                'max-width:90vw',
                'text-align:center'
            ].join(';');
            document.body.appendChild(toast);
            setTimeout(function () {
                if (toast.parentNode) toast.remove();
            }, 4000);
        }

        forms.forEach(function (form) {
            var tsInput = form.querySelector('input[name="_form_ts"]');
            var tokenInput = form.querySelector('input[name="_js_token"]');
            if (tsInput && !tsInput.value) {
                tsInput.value = String(Math.floor(Date.now() / 1000));
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (typeof form.checkValidity === 'function' && !form.reportValidity()) {
                    return;
                }

                var phoneInput = form.querySelector('input[name="phone"]');
                var normalizedPhone = phoneInput ? phoneInput.value.replace(/[\s.\-()]+/g, '').trim() : '';
                if (!/^(0|\+84)(3|5|7|8|9|2)[0-9]{7,9}$/.test(normalizedPhone)) {
                    showLeadToast('Số điện thoại không hợp lệ. Vui lòng kiểm tra lại.', true);
                    if (phoneInput) phoneInput.focus();
                    return;
                }

                if (tsInput && tokenInput) {
                    var tsNum = parseInt(tsInput.value, 10) || Math.floor(Date.now() / 1000);
                    tsInput.value = String(tsNum);
                    tokenInput.value = String(tsNum ^ 7919);
                }

                var btn = form.querySelector('button[type="submit"]');
                var label = btn ? (btn.querySelector('span') || btn) : null;
                var origText = label ? label.textContent : '';
                if (btn) btn.disabled = true;
                if (label) label.textContent = 'ĐANG GỬI...';

                var endpoint = form.getAttribute('action') || '/ldp/lead-submit';
                fetch(endpoint, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(function (res) {
                        if (res.status === 419) {
                            return { error: true, message: 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.' };
                        }
                        return res.json().catch(function () {
                            return { error: !res.ok, message: res.ok ? 'Cảm ơn Quý khách! Thông tin đăng ký đã được ghi nhận.' : 'Không thể gửi yêu cầu lúc này. Vui lòng thử lại sau.' };
                        });
                    })
                    .then(function (data) {
                        var isErr = !data || data.error;
                        showLeadToast((data && data.message) || (isErr ? 'Có lỗi xảy ra, vui lòng thử lại.' : 'Cảm ơn Quý khách! Thông tin đăng ký đã được ghi nhận.'), isErr);

                        if (!isErr) {
                            form.reset();
                            if (label) label.textContent = 'ĐÃ GHI NHẬN ✓';
                            var popup = document.getElementById('ldp-quote-popup');
                            if (popup && form.closest('#ldp-quote-popup')) {
                                setTimeout(function () {
                                    popup.classList.remove('is-open');
                                    popup.setAttribute('aria-hidden', 'true');
                                }, 1000);
                            }
                            setTimeout(function () {
                                if (label) label.textContent = origText;
                                if (btn) btn.disabled = false;
                            }, 2000);
                        } else {
                            if (label) label.textContent = origText;
                            if (btn) btn.disabled = false;
                        }
                    })
                    .catch(function () {
                        showLeadToast('Kết nối tạm gián đoạn. Vui lòng thử lại sau.', true);
                        if (label) label.textContent = origText;
                        if (btn) btn.disabled = false;
                    });
            });
        });
    }

    // ── Init all in exact DOM order around pinned Section 6 ───────────────────
    document.addEventListener('DOMContentLoaded', function () {
        initNavbarAndProgress();
        initSmoothScroll();
        initMobileNav();
        initLeadForms();

        var hasGsap = !prefersReducedMotion && typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

        if (hasGsap) {
            window.gsap.registerPlugin(window.ScrollTrigger);
            document.body.classList.add('is-gsap-ready');
            initMotionAboveMap();
            initLocationScrollReveal();
            initMotionBelowMap();
        } else {
            initScrollRevealFallback();
            initLocationScrollReveal();
        }

        initReasonsSlider();
        initProductCardsAccordion();
        initAmenitiesGallerySlider();
        initHandoverSlider();
        initGalleryTabsAndLightbox();
        initQuotePopup();

        if (typeof window.ScrollTrigger !== 'undefined') {
            setTimeout(function () {
                window.ScrollTrigger.refresh();
            }, 300);
        }
    });

    window.addEventListener('load', function () {
        if (typeof window.ScrollTrigger !== 'undefined') {
            window.ScrollTrigger.refresh();
            setTimeout(function () {
                window.ScrollTrigger.refresh();
            }, 400);
        }
    });

})();
