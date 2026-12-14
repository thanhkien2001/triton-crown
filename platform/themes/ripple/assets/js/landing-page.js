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
            var id = (link.getAttribute('href') || '').slice(1);
            if (!id) return { link: link, el: null };
            var el = document.getElementById(id);
            if (!el && id === 'location') el = document.getElementById('vi-tri');
            else if (!el && id === 'vi-tri') el = document.getElementById('location');
            else if (!el && id === 'gallery') el = document.getElementById('master-plan');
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
        }, { threshold: 0, rootMargin: '0px 0px -24px 0px' });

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
            var s1CtaWrap = s1.querySelector('.s1-hero__cta');
            var s1Btns = s1.querySelectorAll('.s1-hero__cta .s1-hero__btn');

            if (s1CtaWrap) {
                s1CtaWrap.classList.remove('js-reveal', 'is-revealed');
            }

            var claimedHero = claimForGsap([s1Brand, s1Sub1, s1Sub2, s1Badge].concat(Array.prototype.slice.call(s1Btns)));

            var heroTl = gsap.timeline({
                delay: 0.06,
                onComplete: function () {
                    releaseHoverTransitions(claimedHero);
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
                heroTl.fromTo(s1Badge, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }, 0.44);
            }
            if (s1Btns.length) {
                heroTl.fromTo(
                    s1Btns,
                    { opacity: 0, y: 20, scale: 0.96 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.72, stagger: 0.1, ease: 'power3.out' },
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
            var s2TowerB = s2.querySelector('.s2-tower--b');
            var s2TowerA = s2.querySelector('.s2-tower--a');
            var s2Overview = s2.querySelector('.s2-overview');

            if (s2Headings) s2Headings.classList.remove('js-reveal', 'is-revealed');
            if (s2CtaWrap) s2CtaWrap.classList.remove('js-reveal', 'is-revealed');

            var claimedS2 = claimForGsap([s2Sub, s2Title, s2TowerB, s2TowerA, s2Overview].concat(Array.prototype.slice.call(s2Btns)));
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
                s2Tl.fromTo(s2TowerA, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }, 0.32);
            }
            if (s2Overview) {
                s2Tl.fromTo(s2Overview, { opacity: 0, x: s2SideX, y: s2SideY }, { opacity: 1, x: 0, y: 0, duration: 0.85, ease: 'power3.out' }, 0.3);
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

        // ── SECTION 4: CHỈ 297 CĂN HỘ TINH TUYỂN ──────────────────────────────
        var s4 = document.getElementById('location');
        if (s4) {
            var s4Header = s4.querySelector('.s4-header');
            var s4TitleLines = s4.querySelectorAll('.s4-title__line1, .s4-title__line2');
            var s4Stats = s4.querySelectorAll('.s4-stat');
            var s4StatSep = s4.querySelector('.s4-stats__sep');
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
                    .concat(s4StatSep ? [s4StatSep] : [])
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
                        stagger: 0.14,
                        ease: 'power3.out',
                        onStart: function () {
                            s4CountTargets.forEach(function (el) { animateCounter(el, 1.3); });
                        }
                    },
                    0.16
                );
            }
            if (s4StatSep) {
                s4Tl.fromTo(s4StatSep, { scaleY: 0, opacity: 0, transformOrigin: 'top center' }, { scaleY: 1, opacity: 0.88, duration: 0.65, ease: 'power2.out' }, 0.22);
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

        // ── SECTION 5: 4 LÝ DO NÊN SỞ HỮU PHÚ MỸ HƯNG TRITON CROWN ──────────
        var s5 = document.getElementById('amenities');
        if (s5) {
            var s5Left = s5.querySelector('.s5-left');
            var s5Big4 = s5.querySelector('.s5-headline__big4');
            var s5HeadlineRows = s5.querySelectorAll('.s5-headline__row1, .s5-headline__row2, .s5-headline__row3, .s5-headline__row4');
            var s5CtaBtn = s5.querySelector('.s5-cta-btn');
            var s5Slider = s5.querySelector('.s5-slider');
            var s5Viewport = s5.querySelector('.s5-slider__viewport');
            var s5Caption = s5.querySelector('.s5-slider__caption');
            var s5Nav = s5.querySelector('.s5-slider__nav');
            var s5Cards = s5.querySelectorAll('.s5-card');

            if (s5Left) s5Left.classList.remove('js-reveal', 'is-revealed');
            if (s5Slider) s5Slider.classList.remove('js-reveal', 'is-revealed');
            s5Cards.forEach(function (c) { c.classList.remove('js-reveal', 'is-revealed'); });

            var claimedS5 = claimForGsap(
                [s5Big4, s5CtaBtn, s5Viewport, s5Caption, s5Nav]
                    .concat(Array.prototype.slice.call(s5HeadlineRows))
                    .concat(Array.prototype.slice.call(s5Cards))
            );

            var s5Tl = gsap.timeline({
                scrollTrigger: { trigger: s5, start: 'top 78%', once: true, refreshPriority: priority },
                onComplete: function () {
                    releaseHoverTransitions(claimedS5);
                    if (s5Viewport) gsap.set(s5Viewport, { clearProps: 'clipPath,opacity' });
                }
            });

            if (s5Big4) {
                s5Tl.fromTo(s5Big4, { opacity: 0, scale: 0.88, y: 20 }, { opacity: 1, scale: 1, y: 0, duration: 0.95, ease: 'power3.out' }, 0);
            }
            if (s5HeadlineRows.length) {
                s5Tl.fromTo(s5HeadlineRows, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, stagger: 0.07, ease: 'power3.out' }, 0.08);
            }
            if (s5CtaBtn) {
                s5Tl.fromTo(s5CtaBtn, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, 0.25);
            }
            if (s5Viewport) {
                s5Tl.fromTo(
                    s5Viewport,
                    { opacity: 0, clipPath: 'inset(0 100% 0 0)' },
                    { opacity: 1, clipPath: 'inset(0 0% 0 0)', duration: 0.95, ease: 'power3.out' },
                    0.12
                );
            }
            if (s5Caption) {
                s5Tl.fromTo(s5Caption, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }, 0.34);
            }
            if (s5Nav) {
                s5Tl.fromTo(s5Nav, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.65, ease: 'power3.out' }, 0.42);
            }
            if (s5Cards.length) {
                s5Tl.fromTo(s5Cards, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out' }, 0.3);
            }
        }
    }

    // ── GSAP Choreography Below Section 5 (S9, S11, S10 Master Plan & S14) ──
    function initMotionBelowMap() {
        var gsap = window.gsap;
        var belowPriority = -2;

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
                        opacity: 1,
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

        // ── SECTION 10: MẶT BẰNG TỔNG THỂ & MẶT BẰNG TẦNG (OPTION 2) ──────────
        var s10 = document.getElementById('master-plan');
        if (s10) {
            var s10Stage = s10.querySelector('.s10-floorplan__stage');
            var s10Header = s10.querySelector('.s10-floorplan__header');
            var s10AccItems = s10.querySelectorAll('.s10-acc__item');

            if (s10Stage) s10Stage.classList.remove('js-reveal', 'is-revealed');
            if (s10Header) s10Header.classList.remove('js-reveal', 'is-revealed');

            var claimedS10 = claimForGsap([s10Stage, s10Header].concat(Array.prototype.slice.call(s10AccItems)));

            var s10Tl = gsap.timeline({
                scrollTrigger: { trigger: s10, start: 'top 78%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedS10); }
            });

            if (s10Stage) {
                s10Tl.fromTo(s10Stage, { opacity: 0, scale: 0.97 }, { opacity: 1, scale: 1, duration: 0.95, ease: 'power3.out' }, 0);
            }
            if (s10Header) {
                s10Tl.fromTo(s10Header, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }, 0.12);
            }
            if (s10AccItems.length) {
                s10Tl.fromTo(s10AccItems, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.72, stagger: 0.1, ease: 'power3.out' }, 0.24);
            }
        }

        // ── SECTION LEAD: ĐĂNG KÝ TƯ VẤN ĐẶC QUYỀN (OPTION 2) ────────────────
        var leadSec = document.getElementById('section-lead-form');
        if (leadSec) {
            var leadCard = leadSec.querySelector('.ldp-lead__card');
            var leadPoster = leadSec.querySelector('.ldp-lead__poster');
            var leadPanel = leadSec.querySelector('.ldp-lead__panel');

            if (leadCard) leadCard.classList.remove('js-reveal', 'is-revealed');
            var claimedLead = claimForGsap([leadPoster, leadPanel]);

            var leadTl = gsap.timeline({
                scrollTrigger: { trigger: leadSec, start: 'top 84%', once: true, refreshPriority: belowPriority },
                onComplete: function () { releaseHoverTransitions(claimedLead); }
            });

            if (leadPoster) {
                leadTl.fromTo(leadPoster, { opacity: 0, x: -24 }, { opacity: 1, x: 0, duration: 0.82, ease: 'power3.out' }, 0);
            }
            if (leadPanel) {
                leadTl.fromTo(leadPanel, { opacity: 0, x: 24 }, { opacity: 1, x: 0, duration: 0.82, ease: 'power3.out' }, 0.1);
            }

            createWaveParallax(leadSec.querySelector('.ldp-lead__wave--left'), leadSec.querySelector('.ldp-lead__wave--right'), leadSec, belowPriority);
        }

        // ── SECTION 14: FOOTER & LIÊN HỆ (Always visible — never trap at opacity 0 on #section-footer hash jump) ──
        var s14 = document.getElementById('section-footer');
        if (s14) {
            var s14Left = s14.querySelector('.s14-footer__left');
            var s14Right = s14.querySelector('.s14-footer__right');
            var s14Divider = s14.querySelector('.s14-footer__divider');
            var s14Disclaimer = s14.querySelector('.s14-footer__disclaimer');
            var s14Socials = s14.querySelectorAll('.s14-footer__social-btn');

            [s14Left, s14Right, s14Divider, s14Disclaimer]
                .concat(Array.prototype.slice.call(s14Socials))
                .forEach(function (el) {
                    if (!el) return;
                    el.classList.remove('js-reveal', 'is-gsap-entering');
                    el.classList.add('is-revealed');
                    gsap.set(el, { clearProps: 'transform,opacity,clipPath' });
                });
        }
    }

    // ── Smooth Scroll for in-page anchors ──────────────────────────────────────
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var rawHref = this.getAttribute('href') || '';
                if (rawHref === '#popup-bao-gia' || this.hasAttribute('data-open-quote-popup')) return;
                var targetId = rawHref.slice(1);
                if (!targetId) return;
                var target = document.getElementById(targetId);
                if (!target && targetId === 'location') {
                    target = document.getElementById('vi-tri');
                } else if (!target && targetId === 'vi-tri') {
                    target = document.getElementById('location');
                } else if (!target && targetId === 'gallery') {
                    target = document.getElementById('master-plan');
                } else if (!target && targetId.indexOf('section-lead-form') === 0) {
                    target = document.getElementById('section-lead-form') || document.getElementById('section-footer');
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

    // ── Section 5: 4 Reasons Interactive Featured Showcase + 3 Cards ──────────
    function initReasonsSlider() {
        var root = document.getElementById('s5-reasons-slider');
        var stage = document.getElementById('s5-featured-stage');
        var srcMob = document.getElementById('s5-featured-src-mobile');
        var srcDesk = document.getElementById('s5-featured-src-desktop');
        var featImg = document.getElementById('s5-featured-img');
        var numEl = document.getElementById('s5-slider-num');
        var descEl = document.getElementById('s5-slider-desc');
        var prevBtn = document.getElementById('s5-slider-prev');
        var nextBtn = document.getElementById('s5-slider-next');
        var cardsWrap = document.getElementById('s5-bottom-cards');
        if (!root || !prevBtn || !nextBtn) return;

        var reasons = [];
        try {
            reasons = JSON.parse(root.getAttribute('data-reasons') || '[]');
        } catch (e) {
            reasons = [];
        }
        var total = reasons.length;
        if (!total) return;

        var current = 0;

        function applyPicture(picEl, item) {
            if (!picEl || !item) return;
            var sMob = picEl.querySelector('source[media]');
            var sDesk = picEl.querySelector('source:not([media])');
            var img = picEl.querySelector('img');
            var img1x = item.img_1x || '';
            var img2x = item.img_2x || img1x;
            var imgMob = item.img_mobile || img1x;
            if (sMob) sMob.setAttribute('srcset', imgMob);
            if (sDesk) sDesk.setAttribute('srcset', img1x + ' 1x, ' + img2x + ' 2x');
            if (img) {
                img.src = img1x;
                img.alt = item.alt || item.desc || '';
            }
        }

        function renderState(index) {
            current = (index + total) % total;
            var active = reasons[current];

            if (featImg && active) {
                featImg.style.opacity = '0.35';
                window.setTimeout(function () {
                    if (srcMob) srcMob.setAttribute('srcset', active.img_mobile || active.img_1x || '');
                    if (srcDesk) srcDesk.setAttribute('srcset', (active.img_1x || '') + ' 1x, ' + (active.img_2x || active.img_1x || '') + ' 2x');
                    featImg.src = active.img_1x || '';
                    featImg.alt = active.alt || active.desc || '';
                    featImg.style.opacity = '1';
                }, 120);
            }

            if (numEl && descEl && active) {
                numEl.textContent = active.num || ('0' + (current + 1));
                descEl.textContent = active.desc || '';
                animateCaptionSwap([numEl, descEl]);
            }

            if (cardsWrap) {
                var cardEls = cardsWrap.querySelectorAll('.s5-card');
                cardEls.forEach(function (cardEl, slotIdx) {
                    var rIdx = (current + 1 + slotIdx) % total;
                    var item = reasons[rIdx];
                    if (!item) return;
                    cardEl.setAttribute('data-reason-index', String(rIdx));
                    cardEl.setAttribute('aria-label', 'Xem lý do ' + (item.num || ('0' + (rIdx + 1))));
                    applyPicture(cardEl.querySelector('picture'), item);
                    var cNum = cardEl.querySelector('.s5-card__num');
                    var cDesc = cardEl.querySelector('.s5-card__desc');
                    if (cNum) cNum.textContent = item.num || ('0' + (rIdx + 1));
                    if (cDesc) cDesc.textContent = item.desc || '';
                });
            }
        }

        prevBtn.addEventListener('click', function () {
            renderState(current - 1);
        });

        nextBtn.addEventListener('click', function () {
            renderState(current + 1);
        });

        if (cardsWrap) {
            cardsWrap.addEventListener('click', function (e) {
                var card = e.target.closest('.s5-card');
                if (!card) return;
                var idx = parseInt(card.getAttribute('data-reason-index') || '', 10);
                if (!isNaN(idx)) renderState(idx);
            });
            cardsWrap.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                var card = e.target.closest('.s5-card');
                if (!card) return;
                e.preventDefault();
                var idx = parseInt(card.getAttribute('data-reason-index') || '', 10);
                if (!isNaN(idx)) renderState(idx);
            });
        }

        if (stage) {
            attachSwipeHandler(
                stage,
                function () { renderState(current - 1); },
                function () { renderState(current + 1); }
            );
        }
    }

    // ── Section 9: 3-Card Product Lines Interactive Accordion ──────────────────
    function initProductCardsAccordion() {
        var grid = document.getElementById('s9-products-grid');
        if (!grid) return;

        var cards = Array.prototype.slice.call(grid.querySelectorAll('.s9-card'));
        if (!cards.length) return;

        var enterTimer = null;
        var leaveTimer = null;

        function setActiveCard(activeCard) {
            cards.forEach(function (c) {
                c.classList.toggle('is-active', c === activeCard);
            });
        }

        cards.forEach(function (card) {
            card.addEventListener('mouseenter', function () {
                if (window.innerWidth <= 768) return;
                clearTimeout(leaveTimer);
                clearTimeout(enterTimer);
                enterTimer = setTimeout(function () {
                    setActiveCard(card);
                }, 45);
            });

            card.addEventListener('click', function () {
                if (window.innerWidth > 768) {
                    clearTimeout(leaveTimer);
                    clearTimeout(enterTimer);
                    setActiveCard(card);
                }
            });
        });

        grid.addEventListener('mouseleave', function () {
            if (window.innerWidth > 768 && cards[1]) {
                clearTimeout(enterTimer);
                clearTimeout(leaveTimer);
                leaveTimer = setTimeout(function () {
                    setActiveCard(cards[1]);
                }, 140);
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

        var isRingFour = total === 4;
        track.classList.toggle('s11-resort__thumbs-track--ring', isRingFour);

        var current = 0;

        if (isRingFour) {
            thumbs.forEach(function (th, i) {
                var relOrder = (i - current + total) % total;
                th.style.order = relOrder === 0 ? 99 : relOrder;
            });
            track.style.transform = 'translate3d(0, 0, 0)';
        }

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

            if (isRingFour) {
                thumbs.forEach(function (th, i) {
                    var relOrder = (i - current + total) % total;
                    th.style.order = relOrder === 0 ? 99 : relOrder;
                });
                track.style.transform = 'translate3d(0, 0, 0)';
                return;
            }

            thumbs.forEach(function (th) {
                th.style.order = '';
            });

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

    // ── Section 10: Master Plan & Floor Plans Accordion + Lightbox ─────────────
    function initMasterPlanAccordion() {
        var section = document.getElementById('master-plan');
        var accordion = document.getElementById('s10-accordion');
        var stage = document.getElementById('s10-plan-stage');
        var imgEl = document.getElementById('s10-plan-img');
        var srcDesktop = document.getElementById('s10-plan-source-desktop');
        var srcMobile = document.getElementById('s10-plan-source-mobile');
        if (!section || !accordion || !imgEl) return;

        var items = Array.prototype.slice.call(accordion.querySelectorAll('.s10-acc__item'));
        var swapTimer = null;

        function setStageImage(img1x, img2x, imgMobile, altText) {
            if (!img1x) return;
            var desktopSrcset = img2x ? img1x + ' 925w, ' + img2x + ' 1850w' : img1x;
            var mobileSrcset = imgMobile || img1x;
            var currentSrc = imgEl.getAttribute('src') || '';
            var currentAlt = imgEl.getAttribute('alt') || '';
            if (currentSrc === img1x && currentAlt === altText) return;

            imgEl.classList.add('is-switching');
            clearTimeout(swapTimer);
            swapTimer = setTimeout(function () {
                if (srcMobile) srcMobile.setAttribute('srcset', mobileSrcset);
                if (srcDesktop) srcDesktop.setAttribute('srcset', desktopSrcset);
                imgEl.setAttribute('src', img1x);
                imgEl.setAttribute('alt', altText || '');
                imgEl.setAttribute('data-full-src', img2x || img1x);
                imgEl.classList.remove('is-switching');
            }, 130);
        }

        // Initialize lightbox full-res attribute
        imgEl.setAttribute('data-full-src', section.getAttribute('data-master-img-2x') || section.getAttribute('data-master-img') || imgEl.src);

        items.forEach(function (item) {
            var trigger = item.querySelector('.s10-acc__trigger');
            if (!trigger) return;

            trigger.addEventListener('click', function () {
                var wasOpen = item.classList.contains('is-open');
                items.forEach(function (other) {
                    var open = other === item ? !wasOpen : false;
                    // Keep at least one accordion open for clean UX when clicking active tab
                    if (other === item && wasOpen) open = true;
                    other.classList.toggle('is-open', open);
                    var btn = other.querySelector('.s10-acc__trigger');
                    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                });

                var key = item.getAttribute('data-acc-key');
                if (key === 'master') {
                    setStageImage(
                        section.getAttribute('data-master-img') || '',
                        section.getAttribute('data-master-img-2x') || '',
                        section.getAttribute('data-master-img-mobile') || '',
                        section.getAttribute('data-master-alt') || ''
                    );
                } else {
                    var activeFloor = item.querySelector('.s10-floor-btn.is-active') || item.querySelector('.s10-floor-btn');
                    if (activeFloor) {
                        activeFloor.classList.add('is-active');
                        setStageImage(
                            activeFloor.getAttribute('data-floor-img') || '',
                            activeFloor.getAttribute('data-floor-img-2x') || '',
                            activeFloor.getAttribute('data-floor-img-mobile') || '',
                            activeFloor.getAttribute('data-floor-alt') || ''
                        );
                    }
                }
            });

            var floorBtns = Array.prototype.slice.call(item.querySelectorAll('.s10-floor-btn'));
            floorBtns.forEach(function (floorBtn) {
                floorBtn.addEventListener('click', function () {
                    floorBtns.forEach(function (b) {
                        b.classList.toggle('is-active', b === floorBtn);
                    });
                    setStageImage(
                        floorBtn.getAttribute('data-floor-img') || '',
                        floorBtn.getAttribute('data-floor-img-2x') || '',
                        floorBtn.getAttribute('data-floor-img-mobile') || '',
                        floorBtn.getAttribute('data-floor-alt') || ''
                    );
                });
            });
        });

        // Fullscreen Zoom Lightbox
        var lightbox = document.getElementById('s10-plan-lightbox');
        var lbBackdrop = document.getElementById('s10-lightbox-backdrop');
        var lbClose = document.getElementById('s10-lightbox-close');
        var lbImg = document.getElementById('s10-lightbox-img');
        var lbCaption = document.getElementById('s10-lightbox-caption');
        var zoomBtn = document.getElementById('s10-plan-zoom-btn');

        function openPlanLightbox() {
            if (!lightbox || !lbImg) return;
            var fullSrc = imgEl.getAttribute('data-full-src') || imgEl.currentSrc || imgEl.src;
            lbImg.setAttribute('src', fullSrc);
            lbImg.setAttribute('alt', imgEl.getAttribute('alt') || '');
            if (lbCaption) lbCaption.textContent = imgEl.getAttribute('alt') || '';
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
        }

        function closePlanLightbox() {
            if (!lightbox) return;
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
        }

        if (stage) {
            stage.addEventListener('click', openPlanLightbox);
        }
        if (zoomBtn) {
            zoomBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                openPlanLightbox();
            });
        }
        if (lbClose) lbClose.addEventListener('click', closePlanLightbox);
        if (lbBackdrop) lbBackdrop.addEventListener('click', closePlanLightbox);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
                closePlanLightbox();
            }
        });
    }

    // ── Quote Registration Popup (Popup Đăng Ký Báo Giá) ───────────────────────
    var quotePopupAutoTimer = null;

    function openQuotePopup() {
        var popup = document.getElementById('ldp-quote-popup');
        if (!popup) return false;
        if (quotePopupAutoTimer) {
            clearTimeout(quotePopupAutoTimer);
            quotePopupAutoTimer = null;
        }
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        return true;
    }

    function closeQuotePopup() {
        var popup = document.getElementById('ldp-quote-popup');
        if (!popup) return;
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
    }

    // Register capture-phase delegated click handler IMMEDIATELY so clicking any
    // [data-open-quote-popup] button (including floating contact button or nested SVG)
    // ALWAYS opens the popup and NEVER navigates/jumps to #section-footer.
    document.addEventListener('click', function (e) {
        var target = e.target;
        if (!target || typeof target.closest !== 'function') return;

        var openTrigger = target.closest('[data-open-quote-popup], a[href="#popup-bao-gia"]');
        if (openTrigger) {
            e.preventDefault();
            e.stopPropagation();
            openQuotePopup();
            return;
        }

        var closeTrigger = target.closest('[data-close-quote-popup]');
        if (closeTrigger) {
            e.preventDefault();
            closeQuotePopup();
        }
    }, true);

    function initQuotePopup() {
        var popup = document.getElementById('ldp-quote-popup');
        if (!popup) return;

        var autoOpen = popup.getAttribute('data-auto-open') !== 'false';
        var delayMs = parseInt(popup.getAttribute('data-delay-ms') || '2500', 10);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && popup.classList.contains('is-open')) {
                closeQuotePopup();
            }
        });

        if (window.location.hash === '#popup-bao-gia') {
            openQuotePopup();
        } else if (autoOpen) {
            quotePopupAutoTimer = setTimeout(openQuotePopup, isNaN(delayMs) ? 2500 : delayMs);
        }
    }

    // ── Lead Capture & Anti-Spam AJAX Submit ──────────────────────────────────
    function initLeadForms() {
        var forms = document.querySelectorAll('.ldp-lead__form, .s14-footer__form, .ldp-quote-popup__form');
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

    // ── Failsafe: keep footer & current-viewport elements visible on hash jumps ─
    function ensureViewportContentVisible() {
        var vh = window.innerHeight || document.documentElement.clientHeight || 900;
        document.querySelectorAll('.js-reveal:not(.is-revealed)').forEach(function (el) {
            var rect = el.getBoundingClientRect();
            if (rect.top < vh + 80) {
                el.classList.add('is-revealed');
            }
        });

        if (typeof window.ScrollTrigger !== 'undefined') {
            window.ScrollTrigger.refresh();
        }
    }

    function safeRun(fn) {
        try {
            fn();
        } catch (err) {
            if (typeof console !== 'undefined' && console.error) {
                console.error('[LDP init]', err);
            }
        }
    }

    // ── Init all sections cleanly ────────────────────────────────────────────
    var ldpBooted = false;
    function bootLandingPage() {
        if (ldpBooted) return;
        ldpBooted = true;

        safeRun(initQuotePopup);
        safeRun(initNavbarAndProgress);
        safeRun(initSmoothScroll);
        safeRun(initMobileNav);
        safeRun(initLeadForms);

        var hasGsap = !prefersReducedMotion && typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

        if (hasGsap) {
            safeRun(function () {
                window.gsap.registerPlugin(window.ScrollTrigger);
                document.body.classList.add('is-gsap-ready');
                initMotionAboveMap();
                initMotionBelowMap();
            });
        } else {
            safeRun(initScrollRevealFallback);
        }

        safeRun(initReasonsSlider);
        safeRun(initProductCardsAccordion);
        safeRun(initAmenitiesGallerySlider);
        safeRun(initMasterPlanAccordion);

        setTimeout(ensureViewportContentVisible, 300);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootLandingPage);
    } else {
        bootLandingPage();
    }

    window.addEventListener('hashchange', function () {
        if (window.location.hash === '#popup-bao-gia') {
            openQuotePopup();
            return;
        }
        setTimeout(ensureViewportContentVisible, 60);
    });

    window.addEventListener('load', function () {
        ensureViewportContentVisible();
        setTimeout(ensureViewportContentVisible, 400);
    });

})();
