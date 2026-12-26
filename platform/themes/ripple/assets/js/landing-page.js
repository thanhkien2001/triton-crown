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

    // ── Section 2 Light Choreography: Arrow Flare + Tower Contour Pulse & Running Line ──
    function triggerSection2Lights(s2Building) {
        if (!s2Building) return;
        s2Building.classList.remove('is-lit');
        // Force reflow so re-entering on scroll replays the 1-beat pulse & arrow flare cleanly
        void s2Building.offsetWidth;
        s2Building.classList.add('is-lit');
    }

    function initSection2LightFallback() {
        var s2Building = document.querySelector('#section-towers .s2-building');
        if (!s2Building) return;
        s2Building.classList.add('has-light-fx');

        if (prefersReducedMotion || typeof window.IntersectionObserver === 'undefined') {
            s2Building.classList.add('is-lit');
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    triggerSection2Lights(s2Building);
                } else if (entry.boundingClientRect.top > window.innerHeight * 0.9) {
                    s2Building.classList.remove('is-lit');
                }
            });
        }, { threshold: 0.12 });

        observer.observe(s2Building);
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
            list = Array.prototype.slice.call(nodeOrList).filter(Boolean);
        }
        list.forEach(function (el) {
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

    // ── Element-level Scroll Reveal Registry (scroll tới đâu hiện đúng tới đó) ─
    var pendingScrollReveals = [];
    var bottomFlushBound = false;

    function flushBottomScrollReveals() {
        if (!pendingScrollReveals.length) return;
        var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
        var vh = window.innerHeight || document.documentElement.clientHeight || 900;
        var docH = document.documentElement.scrollHeight || 0;
        if (scrollY + vh < docH - 28) return;

        pendingScrollReveals.slice().forEach(function (entry) {
            if (!entry.trigger) return;
            var rect = entry.trigger.getBoundingClientRect();
            if (rect.top <= vh + 40) {
                entry.play();
            }
        });
    }

    function bindBottomFlushOnce() {
        if (bottomFlushBound) return;
        bottomFlushBound = true;
        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () {
                ticking = false;
                flushBottomScrollReveals();
            });
        }, { passive: true });
    }

    function bindScrollReveal(triggerEl, targets, config) {
        if (!triggerEl || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return null;
        var cfg = config || {};
        var claimed = claimForGsap(targets);
        if (!claimed.length) return null;

        bindBottomFlushOnce();

        if (typeof cfg.prepare === 'function') {
            cfg.prepare(claimed);
        } else if (cfg.from !== null) {
            var fromVars = typeof cfg.from === 'function' ? cfg.from() : (cfg.from !== undefined ? cfg.from : { opacity: 0, y: 26 });
            if (fromVars) {
                window.gsap.set(claimed, fromVars);
            }
        }

        var played = false;
        var st = null;
        var entry = {
            trigger: triggerEl,
            play: function () {
                if (played) return;
                played = true;
                var idx = pendingScrollReveals.indexOf(entry);
                if (idx !== -1) pendingScrollReveals.splice(idx, 1);
                if (st) {
                    st.kill();
                    st = null;
                }
                if (typeof cfg.play === 'function') {
                    cfg.play(claimed, function () {
                        releaseHoverTransitions(claimed);
                    });
                    return;
                }
                var srcTo = typeof cfg.to === 'function' ? cfg.to() : (cfg.to || { opacity: 1, y: 0, duration: 0.78, ease: 'power3.out' });
                var toVars = {};
                Object.keys(srcTo).forEach(function (k) { toVars[k] = srcTo[k]; });
                if (typeof cfg.delayFn === 'function') {
                    toVars.delay = cfg.delayFn();
                }
                var userComplete = toVars.onComplete;
                toVars.overwrite = 'auto';
                toVars.onComplete = function () {
                    releaseHoverTransitions(claimed);
                    if (typeof userComplete === 'function') userComplete();
                };
                window.gsap.to(claimed, toVars);
            }
        };

        pendingScrollReveals.push(entry);

        st = window.ScrollTrigger.create({
            trigger: triggerEl,
            start: cfg.start || function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
            end: cfg.end || 'bottom top',
            invalidateOnRefresh: true,
            refreshPriority: typeof cfg.priority === 'number' ? cfg.priority : 0,
            onEnter: function () { entry.play(); },
            onEnterBack: function () { entry.play(); }
        });

        return entry;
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

        // ── SECTION 2: 2 TÒA THÁP HỒ BÁN NGUYỆT (Scroll tới đâu hiện tới đó) ─
        var s2 = document.getElementById('section-towers');
        if (s2) {
            var s2Headings = s2.querySelector('.s2-headings');
            var s2Sub = s2.querySelector('.s2-subtitle');
            var s2Title = s2.querySelector('.s2-title');
            var s2CtaWrap = s2.querySelector('.s2-cta');
            var s2Btns = s2.querySelectorAll('.s2-btn');
            var s2Building = s2.querySelector('.s2-building');
            var s2BldgReveal = s2.querySelector('.s2-building__reveal');
            var s2Overview = s2.querySelector('.s2-overview');
            var s2OverviewParts = s2Overview
                ? [
                    s2Overview.querySelector('.s2-overview__eyebrow'),
                    s2Overview.querySelector('.s2-overview__heading'),
                    s2Overview.querySelector('.s2-overview__block--a'),
                    s2Overview.querySelector('.s2-overview__block--b')
                ].filter(Boolean)
                : [];

            if (s2Headings) s2Headings.classList.remove('js-reveal', 'is-revealed');
            if (s2CtaWrap) s2CtaWrap.classList.remove('js-reveal', 'is-revealed');

            // 1. Tiêu đề Section 2
            bindScrollReveal(s2Headings || s2Title || s2, [s2Sub, s2Title], {
                priority: priority,
                start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                from: { opacity: 0, y: 28 },
                to: { opacity: 1, y: 0, duration: 0.8, stagger: 0.11, ease: 'power3.out' }
            });

            // 2. Cụm nút CTA (chỉ chạy khi cuộn tới đúng nút)
            if (s2CtaWrap && s2Btns.length) {
                bindScrollReveal(s2CtaWrap, s2Btns, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                    from: { opacity: 0, y: 22, scale: 0.96 },
                    to: { opacity: 1, y: 0, scale: 1, duration: 0.72, stagger: 0.1, ease: 'power3.out' }
                });
            }

            // 3. Khối Tổng quan dự án (cột phải trên desktop / card giữa trên mobile)
            if (s2Overview) {
                var s2SideDesktop = window.innerWidth > 768;
                bindScrollReveal(s2Overview, s2OverviewParts.length ? s2OverviewParts : s2Overview, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, x: s2SideDesktop ? 24 : 0, y: s2SideDesktop ? 0 : 22 },
                    to: { opacity: 1, x: 0, y: 0, duration: 0.78, stagger: 0.1, ease: 'power3.out' }
                });
            }

            // 4. Tòa nhà Section 2 đi dần từ dưới lên theo đúng vị trí của chính cụm .s2-building
            if (s2BldgReveal && s2Building) {
                claimForGsap(s2BldgReveal);
                var s2BldgTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: s2Building,
                        start: 'top 96%',
                        end: function () { return window.innerWidth <= 768 ? 'top 42%' : 'top 26%'; },
                        scrub: 0.65,
                        invalidateOnRefresh: true,
                        refreshPriority: priority
                    }
                });
                s2BldgTl
                    .fromTo(s2BldgReveal, { yPercent: 38, scale: 0.96, opacity: 0.18 }, { yPercent: 22, scale: 0.978, opacity: 1, duration: 0.35, ease: 'none' })
                    .to(s2BldgReveal, { yPercent: 0, scale: 1, opacity: 1, duration: 0.65, ease: 'power1.out' });
            }

            // 5. Hiệu ứng xuất hiện lần lượt THÁP A + mũi tên -> THÁP B + mũi tên khi lướt tới cụm tòa tháp
            if (s2Building) s2Building.classList.add('has-light-fx');
            if (s2Building && window.ScrollTrigger) {
                window.ScrollTrigger.create({
                    trigger: s2Building,
                    start: function () { return window.innerWidth <= 768 ? 'top 82%' : 'top 76%'; },
                    end: 'bottom top',
                    invalidateOnRefresh: true,
                    refreshPriority: priority,
                    onEnter: function () {
                        triggerSection2Lights(s2Building);
                    },
                    onEnterBack: function () {
                        if (!s2Building.classList.contains('is-lit')) {
                            triggerSection2Lights(s2Building);
                        }
                    },
                    onLeaveBack: function () {
                        s2Building.classList.remove('is-lit');
                    }
                });
            }

            createWaveParallax(s2.querySelector('.s2-wave--left'), s2.querySelector('.s2-wave--right'), s2, priority);
        }

        // ── SECTION 4: CHỈ 297 CĂN HỘ TINH TUYỂN (Tách từng khối & từng hàng bảng thông số) ──
        var s4 = document.getElementById('location');
        if (s4) {
            var s4Header = s4.querySelector('.s4-header');
            var s4TitleLines = s4.querySelectorAll('.s4-title__line1, .s4-title__line2');
            var s4Stat1 = s4.querySelector('.s4-stat--1');
            var s4Stat2 = s4.querySelector('.s4-stat--2');
            var s4StatSep = s4.querySelector('.s4-stats__sep');
            var s4SpecsWrap = s4.querySelector('.s4-specs');
            var s4SpecRows = Array.prototype.slice.call(s4.querySelectorAll('.s4-specs__row'));
            var s4BldgWrap = s4.querySelector('.s4-building');
            var s4BldgReveal = s4.querySelector('.s4-building__reveal');

            if (s4Header) s4Header.classList.remove('js-reveal', 'is-revealed');
            if (s4SpecsWrap) s4SpecsWrap.classList.remove('js-reveal', 'is-revealed');

            // 1. Tiêu đề đầu Section 4
            bindScrollReveal(s4Header || s4, s4TitleLines, {
                priority: priority,
                start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                from: { opacity: 0, y: 28 },
                to: { opacity: 1, y: 0, duration: 0.82, stagger: 0.12, ease: 'power3.out' }
            });

            // 2. Hai cụm KPI nổi bật — tách riêng từng stat (trên mobile xếp dọc, cuộn tới số nào đếm số đó)
            if (s4Stat1) {
                var s4Count1 = s4Stat1.querySelector('.s4-stat__num--1');
                bindScrollReveal(s4Stat1, s4Stat1, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, y: 26 },
                    to: {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power3.out',
                        onStart: function () {
                            if (s4Count1) animateCounter(s4Count1, 1.3);
                        }
                    }
                });
            }

            if (s4StatSep) {
                bindScrollReveal(s4StatSep, s4StatSep, {
                    priority: priority,
                    start: 'top 84%',
                    from: { scaleY: 0, opacity: 0, transformOrigin: 'top center' },
                    to: { scaleY: 1, opacity: 0.88, duration: 0.65, delay: 0.08, ease: 'power2.out' }
                });
            }

            if (s4Stat2) {
                var s4Count2 = s4Stat2.querySelector('.s4-stat__num--2');
                bindScrollReveal(s4Stat2, s4Stat2, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, y: 26 },
                    delayFn: function () { return window.innerWidth > 768 ? 0.14 : 0; },
                    to: {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power3.out',
                        onStart: function () {
                            if (s4Count2) animateCounter(s4Count2, 1.3);
                        }
                    }
                });
            }

            // 3. Bảng thông số 5 hàng — neo trigger vào đúng phần tử con có tọa độ thực trên cả Desktop & Mobile
            s4SpecRows.forEach(function (row) {
                var nextEl = row.nextElementSibling;
                var rowDivider = (nextEl && nextEl.classList.contains('s4-specs__divider')) ? nextEl : null;
                var rowTrigger = row.firstElementChild || row;
                var targets = rowDivider ? [row, rowDivider] : [row];

                bindScrollReveal(rowTrigger, targets, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 90%' : 'top 86%'; },
                    prepare: function () {
                        gsap.set(row, { opacity: 0, y: 18 });
                        if (rowDivider) {
                            gsap.set(rowDivider, { scaleX: 0, transformOrigin: 'left center' });
                        }
                    },
                    play: function (claimedList, done) {
                        var rowTl = gsap.timeline({ onComplete: done });
                        rowTl.to(row, { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out', overwrite: 'auto' }, 0);
                        if (rowDivider) {
                            rowTl.to(rowDivider, { scaleX: 1, duration: 0.72, ease: 'power2.out', overwrite: 'auto' }, 0.08);
                        }
                    }
                });
            });

            // 4. Tòa nhà Section 4 đi dần từ dưới lên theo đúng nhịp scroll của người dùng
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

            if (s5Left) s5Left.classList.remove('js-reveal', 'is-revealed');
            if (s5Slider) s5Slider.classList.remove('js-reveal', 'is-revealed');

            // 1. Cụm tiêu đề "4 LÝ DO..." (neo đúng vào số 4 lớn — tọa độ thực top: 88px)
            var s5HeadlineTargets = [s5Big4].concat(Array.prototype.slice.call(s5HeadlineRows)).filter(Boolean);
            if (s5HeadlineTargets.length) {
                bindScrollReveal(s5Big4 || s5Left || s5, s5HeadlineTargets, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
                    prepare: function () {
                        if (s5Big4) gsap.set(s5Big4, { opacity: 0, scale: 0.88, y: 20 });
                        if (s5HeadlineRows.length) gsap.set(s5HeadlineRows, { opacity: 0, y: 18 });
                    },
                    play: function (claimedList, done) {
                        var tl = gsap.timeline({ onComplete: done });
                        if (s5Big4) {
                            tl.to(s5Big4, { opacity: 1, scale: 1, y: 0, duration: 0.9, ease: 'power3.out', overwrite: 'auto' }, 0);
                        }
                        if (s5HeadlineRows.length) {
                            tl.to(s5HeadlineRows, { opacity: 1, y: 0, duration: 0.72, stagger: 0.07, ease: 'power3.out', overwrite: 'auto' }, 0.08);
                        }
                    }
                });
            }

            // 2. Nút CTA rộng (top: 402px trên desktop / dưới tiêu đề trên mobile)
            if (s5CtaBtn) {
                bindScrollReveal(s5CtaBtn, s5CtaBtn, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 86%'; },
                    from: { opacity: 0, y: 20, scale: 0.97 },
                    to: { opacity: 1, y: 0, scale: 1, duration: 0.72, ease: 'power3.out' }
                });
            }

            // 3. Ảnh nổi bật Lý do 01 (top: 110px trên desktop / dưới CTA trên mobile)
            if (s5Viewport) {
                bindScrollReveal(s5Viewport, s5Viewport, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, clipPath: 'inset(0 100% 0 0)' },
                    to: { opacity: 1, clipPath: 'inset(0 0% 0 0)', duration: 0.92, ease: 'power3.out' }
                });
            }

            // 4. Số 01 + Mô tả Lý do 01 (top: 505px trên desktop / dưới ảnh trên mobile)
            if (s5Caption) {
                bindScrollReveal(s5Caption, s5Caption, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 86%'; },
                    from: { opacity: 0, y: 20 },
                    to: { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }
                });
            }

            // 5. Cụm nút điều hướng < > (top: 628px trên desktop / dưới mô tả trên mobile)
            if (s5Nav) {
                bindScrollReveal(s5Nav, s5Nav, {
                    priority: priority,
                    start: function () { return window.innerWidth <= 768 ? 'top 90%' : 'top 88%'; },
                    from: { opacity: 0, y: 16 },
                    to: { opacity: 1, y: 0, duration: 0.65, ease: 'power3.out' }
                });
            }
        }
    }

    // ── GSAP Choreography Below Section 5 (S9, S11, S10 Master Plan, Lead & S14) ──
    function initMotionBelowMap() {
        var gsap = window.gsap;
        var belowPriority = -2;

        // ── SECTION 9: ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU ──────────────────────
        var s9 = document.getElementById('products');
        if (s9) {
            var s9Header = s9.querySelector('.s9-products__header');
            var s9Cards = Array.prototype.slice.call(s9.querySelectorAll('.s9-card'));

            // 1. Tiêu đề Section 9
            if (s9Header) {
                bindScrollReveal(s9Header, s9Header, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                    from: { opacity: 0, y: 26 },
                    to: { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }
                });
            }

            // 2. Từng thẻ sản phẩm có trigger riêng:
            // Desktop (3 cột ngang): cùng hàng nên tự động chạy cascade 0 -> 0.14s -> 0.28s khi tới lưới thẻ
            // Mobile (xếp dọc 360px/thẻ): cuộn tới thẻ nào mới hiện thẻ đó
            s9Cards.forEach(function (card, idx) {
                bindScrollReveal(card, card, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 86%' : 'top 84%'; },
                    from: { opacity: 0, y: 42 },
                    delayFn: function () { return window.innerWidth > 768 ? idx * 0.14 : 0; },
                    to: { opacity: 1, y: 0, duration: 0.85, ease: 'power3.out' }
                });
            });
        }

        // ── SECTION 11: ĐẶC QUYỀN TÔN VINH VỊ THẾ — RESORT LIVING ─────────────
        var s11 = document.getElementById('section-resort-amenities');
        if (s11) {
            var s11Header = s11.querySelector('.s11-resort__header');
            var s11TitleLines = s11.querySelectorAll('.s11-resort__title-line');
            var s11Caption = s11.querySelector('.s11-resort__caption-wrap');
            var s11Controls = s11.querySelector('.s11-resort__controls');
            var s11Track = s11.querySelector('#s11-thumbs-track');
            var s11Thumbs = s11.querySelectorAll('.s11-resort__thumb');
            var s11ActiveBg = s11.querySelector('.s11-resort__bg-item.is-active');

            if (s11Header) s11Header.classList.remove('js-reveal', 'is-revealed');
            if (s11Controls) s11Controls.classList.remove('js-reveal', 'is-revealed');

            // 1. Ảnh nền full-bleed zoom dịu khi bước vào Section 11 (không ẩn opacity nền)
            if (s11ActiveBg) {
                bindScrollReveal(s11, s11ActiveBg, {
                    priority: belowPriority,
                    start: 'top 86%',
                    from: { scale: 1.07 },
                    to: { scale: 1, duration: 1.2, ease: 'power2.out' }
                });
            }

            // 2. Tiêu đề góc trên trái (top: 66px)
            if (s11Header && s11TitleLines.length) {
                bindScrollReveal(s11Header, s11TitleLines, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                    from: { opacity: 0, y: 28 },
                    to: { opacity: 1, y: 0, duration: 0.82, stagger: 0.12, ease: 'power3.out' }
                });
            }

            // 3. Tên tiện ích góc dưới trái (top: 793px — chờ cuộn tới đáy section mới hiện)
            if (s11Caption) {
                bindScrollReveal(s11Caption, s11Caption, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 90%' : 'top 88%'; },
                    from: { opacity: 0, y: 22 },
                    to: { opacity: 1, y: 0, duration: 0.75, ease: 'power3.out' }
                });
            }

            // 4. Thanh thumbnail góc dưới phải (top: 737px — chờ cuộn tới thanh thumbnail mới bung lần lượt)
            if (s11Controls && s11Thumbs.length) {
                s11Controls.setAttribute('data-thumbs-pending', '1');
                bindScrollReveal(s11Controls, s11Thumbs, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 90%' : 'top 88%'; },
                    from: { opacity: 0, y: 24, scale: 0.94 },
                    play: function (claimedThumbs, done) {
                        s11Controls.removeAttribute('data-thumbs-pending');
                        var isRing = s11Track && s11Track.classList.contains('s11-resort__thumbs-track--ring');
                        var visibleThumbs = claimedThumbs.filter(function (th) {
                            return !isRing || !th.classList.contains('is-active');
                        });
                        var hiddenThumbs = claimedThumbs.filter(function (th) {
                            return isRing && th.classList.contains('is-active');
                        });
                        if (hiddenThumbs.length) {
                            releaseHoverTransitions(hiddenThumbs);
                        }
                        if (!visibleThumbs.length) {
                            done();
                            return;
                        }
                        var firstBatch = visibleThumbs.slice(0, 4);
                        var restBatch = visibleThumbs.slice(4);
                        if (restBatch.length) {
                            releaseHoverTransitions(restBatch);
                        }
                        gsap.to(firstBatch, {
                            opacity: function (i, el) {
                                return (isRing || el.classList.contains('is-active')) ? 1 : 0.72;
                            },
                            y: 0,
                            scale: 1,
                            duration: 0.72,
                            stagger: 0.09,
                            ease: 'power3.out',
                            overwrite: 'auto',
                            onComplete: done
                        });
                    }
                });
            }
        }

        // ── SECTION 10: MẶT BẰNG TỔNG THỂ & MẶT BẰNG TẦNG (OPTION 2) ──────────
        var s10 = document.getElementById('master-plan');
        if (s10) {
            var s10Stage = s10.querySelector('.s10-floorplan__stage');
            var s10Header = s10.querySelector('.s10-floorplan__header');
            var s10AccItems = Array.prototype.slice.call(s10.querySelectorAll('.s10-acc__item'));

            if (s10Stage) s10Stage.classList.remove('js-reveal', 'is-revealed');
            if (s10Header) s10Header.classList.remove('js-reveal', 'is-revealed');

            // 1. Khung ảnh Mặt bằng (trái trên desktop / trên cùng trên mobile)
            if (s10Stage) {
                bindScrollReveal(s10Stage, s10Stage, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 991 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, scale: 0.96, y: 20 },
                    to: { opacity: 1, scale: 1, y: 0, duration: 0.88, ease: 'power3.out' }
                });
            }

            // 2. Tiêu đề "MẶT BẰNG TỔNG THỂ & MẶT BẰNG TẦNG" (chờ cuộn tới cột phải / bên dưới ảnh trên mobile)
            if (s10Header) {
                bindScrollReveal(s10Header, s10Header, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 991 ? 'top 88%' : 'top 84%'; },
                    from: { opacity: 0, y: 26 },
                    to: { opacity: 1, y: 0, duration: 0.78, ease: 'power3.out' }
                });
            }

            // 3. Từng mục Accordion (TỔNG THỂ / THÁP A / THÁP B) tách trigger riêng theo vị trí thực
            s10AccItems.forEach(function (item) {
                bindScrollReveal(item, item, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 991 ? 'top 90%' : 'top 88%'; },
                    from: { opacity: 0, y: 20 },
                    to: { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }
                });
            });
        }

        // ── SECTION LEAD: ĐĂNG KÝ TƯ VẤN ĐẶC QUYỀN (Tách Poster & Form) ───────
        var leadSec = document.getElementById('section-lead-form');
        if (leadSec) {
            var leadCard = leadSec.querySelector('.ldp-lead__card');
            var leadPoster = leadSec.querySelector('.ldp-lead__poster');
            var leadPanel = leadSec.querySelector('.ldp-lead__panel');

            if (leadCard) leadCard.classList.remove('js-reveal', 'is-revealed');

            var leadDesktop = window.innerWidth > 768;
            if (leadPoster) {
                bindScrollReveal(leadPoster, leadPoster, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                    from: { opacity: 0, x: leadDesktop ? -24 : 0, y: leadDesktop ? 0 : 28 },
                    to: { opacity: 1, x: 0, y: 0, duration: 0.8, ease: 'power3.out' }
                });
            }
            if (leadPanel) {
                bindScrollReveal(leadPanel, leadPanel, {
                    priority: belowPriority,
                    start: function () { return window.innerWidth <= 768 ? 'top 88%' : 'top 85%'; },
                    from: { opacity: 0, x: leadDesktop ? 24 : 0, y: leadDesktop ? 0 : 28 },
                    delayFn: function () { return window.innerWidth > 768 ? 0.1 : 0; },
                    to: { opacity: 1, x: 0, y: 0, duration: 0.8, ease: 'power3.out' }
                });
            }

            createWaveParallax(leadSec.querySelector('.ldp-lead__wave--left'), leadSec.querySelector('.ldp-lead__wave--right'), leadSec, belowPriority);
        }

        // ── SECTION 14: FOOTER & LIÊN HỆ (Tách từng khối thực + failsafe cuối trang) ──
        var s14 = document.getElementById('section-footer');
        if (s14) {
            var s14Logo = s14.querySelector('.s14-footer__logo-wrap');
            var s14Offices = Array.prototype.slice.call(s14.querySelectorAll('.s14-office'));
            var s14SocialsWrap = s14.querySelector('.s14-footer__socials');
            var s14Socials = s14.querySelectorAll('.s14-footer__social-btn');
            var s14Divider = s14.querySelector('.s14-footer__divider');
            var s14Disclaimer = s14.querySelector('.s14-footer__disclaimer');

            if (s14Logo) {
                bindScrollReveal(s14Logo, s14Logo, {
                    priority: belowPriority,
                    start: 'top 92%',
                    from: { opacity: 0, y: 20 },
                    to: { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }
                });
            }

            s14Offices.forEach(function (office) {
                bindScrollReveal(office, office, {
                    priority: belowPriority,
                    start: 'top 92%',
                    from: { opacity: 0, y: 20 },
                    to: { opacity: 1, y: 0, duration: 0.72, ease: 'power3.out' }
                });
            });

            if (s14SocialsWrap && s14Socials.length) {
                bindScrollReveal(s14SocialsWrap, s14Socials, {
                    priority: belowPriority,
                    start: 'top 94%',
                    from: { opacity: 0, y: 16, scale: 0.92 },
                    to: { opacity: 1, y: 0, scale: 1, duration: 0.62, stagger: 0.07, ease: 'power3.out' }
                });
            }

            if (s14Divider || s14Disclaimer) {
                bindScrollReveal(s14Divider || s14Disclaimer, [s14Divider, s14Disclaimer], {
                    priority: belowPriority,
                    start: 'top 96%',
                    prepare: function () {
                        if (s14Divider) gsap.set(s14Divider, { scaleX: 0, opacity: 0, transformOrigin: 'left center' });
                        if (s14Disclaimer) gsap.set(s14Disclaimer, { opacity: 0, y: 14 });
                    },
                    play: function (claimedList, done) {
                        var ftl = gsap.timeline({ onComplete: done });
                        if (s14Divider) {
                            ftl.to(s14Divider, { scaleX: 1, opacity: 0.85, duration: 0.72, ease: 'power2.out', overwrite: 'auto' }, 0);
                        }
                        if (s14Disclaimer) {
                            ftl.to(s14Disclaimer, { opacity: 1, y: 0, duration: 0.68, ease: 'power3.out', overwrite: 'auto' }, 0.08);
                        }
                    }
                });
            }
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
                    var navbar = document.querySelector('.s1-navbar');
                    var navOffset = targetId === 'overview'
                        ? 0
                        : (navbar ? Math.ceil(navbar.getBoundingClientRect().height) : (window.innerWidth <= 768 ? 56 : 64));
                    var targetTop = Math.max(0, (window.pageYOffset || document.documentElement.scrollTop || 0) + target.getBoundingClientRect().top - navOffset);
                    window.scrollTo({ top: targetTop, behavior: 'smooth' });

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

    // ── Section 5: 4 Reasons Interactive Featured Showcase + Fixed 01..04 Selector ──
    function initReasonsSlider() {
        var root = document.getElementById('s5-reasons-slider');
        var stage = document.getElementById('s5-featured-stage');
        var srcMob = document.getElementById('s5-featured-src-mobile');
        var srcDesk = document.getElementById('s5-featured-src-desktop');
        var featImg = document.getElementById('s5-featured-img');
        var numEl = document.getElementById('s5-slider-num');
        var descEl = document.getElementById('s5-slider-desc');
        var counterEl = document.getElementById('s5-slider-counter');
        var prevBtn = document.getElementById('s5-slider-prev');
        var nextBtn = document.getElementById('s5-slider-next');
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
        var totalLabel = (total < 10 ? '0' : '') + String(total);
        var preloadedReasons = {};

        function preloadReason(index) {
            var idx = (index + total) % total;
            if (preloadedReasons[idx]) return;
            var item = reasons[idx];
            if (!item) return;
            var isMob = window.innerWidth <= 768;
            var url = isMob ? (item.img_mobile || item.img_1x) : (window.devicePixelRatio > 1.25 ? (item.img_2x || item.img_1x) : item.img_1x);
            if (!url) return;
            preloadedReasons[idx] = true;
            var img = new Image();
            img.decoding = 'async';
            img.src = url;
        }

        function renderState(index) {
            current = (index + total) % total;
            var active = reasons[current];
            var activeNum = (active && active.num) ? active.num : ((current + 1 < 10 ? '0' : '') + String(current + 1));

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
                numEl.textContent = activeNum;
                descEl.textContent = active.desc || '';
                animateCaptionSwap([numEl, descEl]);
            }

            if (counterEl) {
                counterEl.textContent = activeNum + ' / ' + totalLabel;
            }

            preloadReason(current + 1);
            preloadReason(current - 1);
        }

        prevBtn.addEventListener('click', function () {
            renderState(current - 1);
        });

        nextBtn.addEventListener('click', function () {
            renderState(current + 1);
        });

        if (stage) {
            attachSwipeHandler(
                stage,
                function () { renderState(current - 1); },
                function () { renderState(current + 1); }
            );
        }

        preloadReason(1);
        preloadReason(total - 1);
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

        function warmNeighborSlides(idx) {
            [idx, (idx + 1) % total, (idx - 1 + total) % total].forEach(function (i) {
                var bg = bgItems[i];
                if (!bg) return;
                var img = bg.querySelector('img');
                if (img && img.getAttribute('loading') === 'lazy') {
                    img.setAttribute('loading', 'eager');
                }
            });
        }

        function goToSlide(index) {
            current = (index + total) % total;
            warmNeighborSlides(current);

            bgItems.forEach(function (bg, i) {
                if (window.gsap && bg.classList.contains('is-gsap-entering')) {
                    window.gsap.killTweensOf(bg);
                    bg.classList.remove('is-gsap-entering');
                    window.gsap.set(bg, { clearProps: 'transform,opacity' });
                }
                bg.classList.toggle('is-active', i === current);
            });

            var controlsWrap = section ? section.querySelector('.s11-resort__controls') : null;
            var thumbsPending = controlsWrap && controlsWrap.getAttribute('data-thumbs-pending') === '1';

            thumbs.forEach(function (th, i) {
                th.classList.toggle('is-active', i === current);
                if (window.gsap && !thumbsPending) {
                    window.gsap.killTweensOf(th);
                    th.classList.remove('is-gsap-entering');
                    window.gsap.set(th, { clearProps: 'opacity,transform' });
                }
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

    // ── Section 10: Master Plan + Interactive Building Elevation (Phương án 1A) ──
    function initMasterPlanAccordion() {
        var section = document.getElementById('master-plan');
        var accordion = document.getElementById('s10-accordion');
        var stage = document.getElementById('s10-plan-stage');
        var masterWrap = document.getElementById('s10-stage-master');
        var elevationStage = document.getElementById('s10-elevation-stage');
        var elevationBoard = document.getElementById('s10-elevation-board');
        var tooltip = document.getElementById('s10-el-tooltip');
        var tooltipTitle = document.getElementById('s10-el-tooltip-title');
        var tooltipSub = document.getElementById('s10-el-tooltip-sub');
        var tooltipCta = document.getElementById('s10-el-tooltip-cta');
        var imgEl = document.getElementById('s10-plan-img');
        if (!section || !accordion || !stage) return;

        var items = Array.prototype.slice.call(accordion.querySelectorAll('.s10-acc__item'));
        var elevationViews = elevationStage ? Array.prototype.slice.call(elevationStage.querySelectorAll('.s10-elevation__view')) : [];
        var switchBtns = elevationStage ? Array.prototype.slice.call(elevationStage.querySelectorAll('.s10-elevation__switch-btn')) : [];
        var basementBtns = elevationStage ? Array.prototype.slice.call(elevationStage.querySelectorAll('.s10-elevation__basement-btn')) : [];

        // Lightbox / Floorplan Modal elements
        var lightbox = document.getElementById('s10-plan-lightbox');
        var lbBackdrop = document.getElementById('s10-lightbox-backdrop');
        var lbClose = document.getElementById('s10-lightbox-close');
        var lbZoom = document.getElementById('s10-lightbox-zoom');
        var lbCanvas = document.getElementById('s10-lightbox-canvas');
        var lbImg = document.getElementById('s10-lightbox-img');
        var lbCaption = document.getElementById('s10-lightbox-caption');
        var lbSub = document.getElementById('s10-lightbox-sub');
        var lbCounter = document.getElementById('s10-lightbox-counter');
        var lbPrev = document.getElementById('s10-lightbox-prev');
        var lbNext = document.getElementById('s10-lightbox-next');
        var lbStrip = document.getElementById('s10-lightbox-strip');
        var zoomBtn = document.getElementById('s10-plan-zoom-btn');

        // Thu thập danh sách tầng cho từng tháp từ DOM (nguồn chân lý từ Theme Options)
        var towersData = {};
        var towerLabels = {};
        items.forEach(function (item) {
            var key = item.getAttribute('data-acc-key');
            if (!key || key === 'master') return;
            towerLabels[key] = item.getAttribute('data-tower-label') || key.toUpperCase();
            var btns = Array.prototype.slice.call(item.querySelectorAll('.s10-floor-btn'));
            towersData[key] = btns.map(function (btn, idx) {
                return {
                    idx: idx,
                    tower: key,
                    key: btn.getAttribute('data-floor-key') || btn.textContent.trim(),
                    label: btn.getAttribute('data-floor-label') || btn.textContent.trim(),
                    sub: btn.getAttribute('data-floor-sub') || '',
                    img1x: btn.getAttribute('data-floor-img') || '',
                    img2x: btn.getAttribute('data-floor-img-2x') || '',
                    imgMobile: btn.getAttribute('data-floor-img-mobile') || '',
                    alt: btn.getAttribute('data-floor-alt') || '',
                    btnEl: btn
                };
            });
        });

        var currentMode = 'master';
        var currentModalTower = null;
        var currentModalIdx = 0;
        var modalToken = 0;

        // Bộ nhớ đệm ảnh đã tải & giải mã sẵn (decode) để mở modal mặt bằng tức thì
        var preloadMap = {};
        var decodedImages = [];
        var preloadQueue = [];
        var activePreloads = 0;
        var MAX_CONCURRENT_PRELOADS = 3;

        function pickBestUrl(img1x, img2x, imgMobile) {
            if (!img1x) return '';
            if (window.innerWidth <= 768 && imgMobile) {
                return imgMobile;
            }
            if ((window.devicePixelRatio || 1) > 1.25 && img2x) {
                return img2x;
            }
            return img1x;
        }

        function loadAndDecode(url) {
            if (!url) return Promise.resolve();
            if (preloadMap[url]) return preloadMap[url];

            var promise = new Promise(function (resolve) {
                var pre = new Image();
                pre.decoding = 'async';
                var settled = false;
                function finish() {
                    if (settled) return;
                    settled = true;
                    decodedImages.push(pre);
                    resolve();
                }
                pre.onload = function () {
                    if (typeof pre.decode === 'function') {
                        pre.decode().then(finish, finish);
                    } else {
                        finish();
                    }
                };
                pre.onerror = finish;
                pre.src = url;
                if (pre.complete && pre.naturalWidth > 0) {
                    if (typeof pre.decode === 'function') {
                        pre.decode().then(finish, finish);
                    } else {
                        finish();
                    }
                }
            });

            preloadMap[url] = promise;
            return promise;
        }

        function pumpPreloadQueue() {
            while (activePreloads < MAX_CONCURRENT_PRELOADS && preloadQueue.length > 0) {
                var nextUrl = preloadQueue.shift();
                if (!nextUrl || preloadMap[nextUrl]) continue;
                activePreloads++;
                loadAndDecode(nextUrl).then(function () {
                    activePreloads--;
                    pumpPreloadQueue();
                });
            }
        }

        function enqueueUrls(urls, highPriority) {
            urls.forEach(function (u) {
                if (!u || preloadMap[u] || preloadQueue.indexOf(u) !== -1) return;
                if (highPriority) {
                    preloadQueue.unshift(u);
                } else {
                    preloadQueue.push(u);
                }
            });
            pumpPreloadQueue();
        }

        function getTowerUrls(towerKey) {
            var list = towersData[towerKey] || [];
            var seen = {};
            var urls = [];
            list.forEach(function (f) {
                var u = pickBestUrl(f.img1x, f.img2x, f.imgMobile);
                if (u && !seen[u]) {
                    seen[u] = true;
                    urls.push(u);
                }
            });
            return urls;
        }

        function findFloorByKey(towerKey, floorKey) {
            var list = towersData[towerKey] || [];
            for (var i = 0; i < list.length; i++) {
                if (list[i].key === floorKey) return list[i];
            }
            return null;
        }

        function getElevationFloorGroup(towerKey, floorKey) {
            if (!elevationStage) return null;
            var view = elevationStage.querySelector('.s10-elevation__view[data-elevation-tower="' + towerKey + '"]');
            if (!view) return null;
            var groups = view.querySelectorAll('.s10-el-floor');
            for (var i = 0; i < groups.length; i++) {
                if (groups[i].getAttribute('data-floor-key') === floorKey) return groups[i];
            }
            return null;
        }

        // ── Tooltip nổi động theo phần tử SVG ─────────────────────────────────
        function hideTooltip() {
            if (!tooltip) return;
            tooltip.classList.remove('is-visible', 'is-below');
            tooltip.setAttribute('aria-hidden', 'true');
        }

        function showTooltipAtElement(targetEl, title, sub, cta) {
            if (!tooltip || !elevationBoard || !targetEl || window.innerWidth <= 991) return;
            var boardRect = elevationBoard.getBoundingClientRect();
            var rect = targetEl.getBoundingClientRect();
            if (!boardRect.width || !rect.width) return;

            var cx = (rect.left + rect.width * 0.5) - boardRect.left;
            var topY = rect.top - boardRect.top;
            var botY = rect.bottom - boardRect.top;

            // Giữ tooltip gọn trong khung board
            var pad = 115;
            cx = Math.max(pad, Math.min(boardRect.width - pad, cx));
            var placeBelow = topY < 76;

            if (tooltipTitle) tooltipTitle.textContent = title || '';
            if (tooltipSub) tooltipSub.textContent = sub || '';
            if (tooltipCta) tooltipCta.textContent = cta || '';

            tooltip.style.left = Math.round(cx) + 'px';
            tooltip.style.top = Math.round(placeBelow ? botY : topY) + 'px';
            tooltip.classList.toggle('is-below', placeBelow);
            tooltip.classList.add('is-visible');
            tooltip.setAttribute('aria-hidden', 'false');
        }

        // ── Đồng bộ trạng thái hover / selected giữa Mô hình & Danh sách tầng ──
        function setHoveredFloor(towerKey, floorKey, showTip) {
            if (!elevationStage) return;
            elevationStage.querySelectorAll('.s10-el-floor.is-hovered').forEach(function (g) {
                g.classList.remove('is-hovered');
            });
            accordion.querySelectorAll('.s10-floor-btn.is-hovered').forEach(function (b) {
                b.classList.remove('is-hovered');
            });
            basementBtns.forEach(function (b) {
                b.classList.remove('is-hovered');
            });

            if (!towerKey || !floorKey) {
                hideTooltip();
                return;
            }

            var floor = findFloorByKey(towerKey, floorKey);
            if (floor && floor.btnEl) {
                floor.btnEl.classList.add('is-hovered');
                var u = pickBestUrl(floor.img1x, floor.img2x, floor.imgMobile);
                if (u) loadAndDecode(u);
            }

            basementBtns.forEach(function (b) {
                if (b.getAttribute('data-basement-key') === floorKey) {
                    b.classList.add('is-hovered');
                }
            });

            var group = getElevationFloorGroup(towerKey, floorKey);
            if (group) {
                group.classList.add('is-hovered');
                if (showTip) {
                    var slab = group.querySelector('.s10-el-floor__slab') || group;
                    var tLabel = towerLabels[towerKey] || towerKey.toUpperCase();
                    var fLabel = floor ? floor.label : floorKey;
                    var fSub = (floor && floor.sub) || group.getAttribute('data-floor-sub') || '';
                    showTooltipAtElement(slab, tLabel + ' · ' + fLabel, fSub, 'Nhấn để xem mặt bằng →');
                }
            } else {
                hideTooltip();
            }
        }

        function markSelectedFloor(towerKey, floorKey) {
            var list = towersData[towerKey] || [];
            list.forEach(function (f) {
                if (f.btnEl) f.btnEl.classList.toggle('is-active', f.key === floorKey);
            });
            if (elevationStage) {
                var view = elevationStage.querySelector('.s10-elevation__view[data-elevation-tower="' + towerKey + '"]');
                if (view) {
                    view.querySelectorAll('.s10-el-floor').forEach(function (g) {
                        g.classList.toggle('is-selected', g.getAttribute('data-floor-key') === floorKey);
                    });
                }
            }
            basementBtns.forEach(function (b) {
                b.classList.toggle('is-active', currentMode === towerKey && b.getAttribute('data-basement-key') === floorKey);
            });
        }

        // ── Chuyển chế độ Stage (master / tower-a / tower-b) ──────────────────
        function activateTab(modeKey) {
            currentMode = modeKey || 'master';
            section.setAttribute('data-stage-mode', currentMode);
            stage.setAttribute('data-stage-mode', currentMode);
            hideTooltip();

            items.forEach(function (item) {
                var isTarget = item.getAttribute('data-acc-key') === currentMode;
                item.classList.toggle('is-open', isTarget);
                var btn = item.querySelector('.s10-acc__trigger');
                if (btn) btn.setAttribute('aria-expanded', isTarget ? 'true' : 'false');
            });

            if (elevationStage) {
                var isElevation = currentMode === 'tower-a' || currentMode === 'tower-b';
                elevationStage.setAttribute('aria-hidden', isElevation ? 'false' : 'true');
                if (isElevation) {
                    elevationViews.forEach(function (view) {
                        view.classList.toggle('is-active', view.getAttribute('data-elevation-tower') === currentMode);
                    });
                    switchBtns.forEach(function (btn) {
                        var active = btn.getAttribute('data-switch-tower') === currentMode;
                        btn.classList.toggle('is-active', active);
                        btn.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    // Đồng bộ tầng active hiện tại lên mô hình
                    var list = towersData[currentMode] || [];
                    var activeFloor = list.find(function (f) { return f.btnEl && f.btnEl.classList.contains('is-active'); }) || list[0];
                    if (activeFloor) {
                        markSelectedFloor(currentMode, activeFloor.key);
                    }
                    // Tải ngầm toàn bộ ảnh mặt bằng của tháp đang mở
                    enqueueUrls(getTowerUrls(currentMode), false);
                }
            }

            if (typeof window.ScrollTrigger !== 'undefined') {
                window.setTimeout(function () {
                    window.ScrollTrigger.refresh();
                }, 460);
            }
        }

        // ── Modal Xem Mặt Bằng Chi Tiết Full-Size ─────────────────────────────
        function resetModalZoom() {
            if (lbCanvas) lbCanvas.classList.remove('is-zoomed');
            if (lbZoom) lbZoom.classList.remove('is-active');
        }

        function setModalImage(url, altText) {
            if (!lbImg || !url) return;
            var token = ++modalToken;
            lbImg.classList.add('is-loading');
            lbImg.setAttribute('alt', altText || '');
            loadAndDecode(url).then(function () {
                if (token !== modalToken) return;
                lbImg.setAttribute('src', url);
                lbImg.classList.remove('is-loading');
            });
        }

        function buildModalStrip(towerKey) {
            if (!lbStrip) return;
            lbStrip.innerHTML = '';
            var list = towersData[towerKey] || [];
            list.forEach(function (f, idx) {
                var pill = document.createElement('button');
                pill.type = 'button';
                pill.className = 's10-lightbox__pill';
                pill.setAttribute('role', 'tab');
                pill.setAttribute('data-modal-idx', String(idx));
                pill.textContent = f.label;
                pill.addEventListener('click', function () {
                    renderModalFloor(towerKey, idx);
                });
                lbStrip.appendChild(pill);
            });
        }

        function renderModalFloor(towerKey, idx) {
            var list = towersData[towerKey] || [];
            if (!list.length) return;
            var safeIdx = (idx + list.length) % list.length;
            var floor = list[safeIdx];
            currentModalTower = towerKey;
            currentModalIdx = safeIdx;

            resetModalZoom();
            markSelectedFloor(towerKey, floor.key);

            var tLabel = towerLabels[towerKey] || towerKey.toUpperCase();
            if (lbCaption) lbCaption.textContent = tLabel + ' — ' + floor.label;
            if (lbSub) lbSub.textContent = floor.sub || '';
            if (lbCounter) lbCounter.textContent = (safeIdx + 1) + ' / ' + list.length;

            var url = pickBestUrl(floor.img1x, floor.img2x, floor.imgMobile);
            setModalImage(url, floor.alt || (tLabel + ' — ' + floor.label));

            if (lbStrip) {
                var pills = lbStrip.querySelectorAll('.s10-lightbox__pill');
                pills.forEach(function (p, i) {
                    var active = i === safeIdx;
                    p.classList.toggle('is-active', active);
                    p.setAttribute('aria-selected', active ? 'true' : 'false');
                    if (active && typeof p.scrollIntoView === 'function') {
                        p.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                    }
                });
            }

            // Preload 2 tầng kế cận để bấm ◀ ▶ mượt 0ms
            var nextF = list[(safeIdx + 1) % list.length];
            var prevF = list[(safeIdx - 1 + list.length) % list.length];
            enqueueUrls([
                nextF ? pickBestUrl(nextF.img1x, nextF.img2x, nextF.imgMobile) : '',
                prevF ? pickBestUrl(prevF.img1x, prevF.img2x, prevF.imgMobile) : ''
            ], true);
        }

        function openMasterLightbox() {
            if (!lightbox || !lbImg) return;
            currentModalTower = null;
            resetModalZoom();
            lightbox.classList.remove('is-floor-explorer');
            var fullSrc = section.getAttribute('data-master-img-2x') || section.getAttribute('data-master-img') || (imgEl ? imgEl.src : '');
            var altText = section.getAttribute('data-master-alt') || 'Mặt bằng tổng thể';
            if (lbCaption) lbCaption.textContent = altText;
            if (lbSub) lbSub.textContent = '';
            if (lbCounter) lbCounter.textContent = '';
            setModalImage(fullSrc, altText);
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
        }

        function openFloorModal(towerKey, floorKey) {
            if (!lightbox || !lbImg) return;
            var list = towersData[towerKey] || [];
            if (!list.length) return;
            var idx = list.findIndex(function (f) { return f.key === floorKey; });
            if (idx < 0) idx = 0;

            lightbox.classList.add('is-floor-explorer');
            buildModalStrip(towerKey);
            renderModalFloor(towerKey, idx);
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
        }

        function closePlanLightbox() {
            if (!lightbox) return;
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            resetModalZoom();
        }

        // ── Preload ảnh mặt đứng khi người dùng cuộn gần Section 10 ──────────
        var s10Preloaded = false;
        function preloadElevationAssets() {
            if (s10Preloaded) return;
            s10Preloaded = true;
            var imgs = elevationStage ? Array.prototype.slice.call(elevationStage.querySelectorAll('.s10-elevation__img')) : [];
            var urls = imgs.map(function (im) { return im.getAttribute('src') || ''; }).filter(Boolean);
            enqueueUrls(urls, true);
        }

        if (typeof window.IntersectionObserver !== 'undefined') {
            var s10Observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        preloadElevationAssets();
                        s10Observer.disconnect();
                    }
                });
            }, { rootMargin: '420px 0px' });
            s10Observer.observe(section);
        } else {
            preloadElevationAssets();
        }

        // ── Event Listeners: Accordion Tabs & Right Floor Buttons ─────────────
        items.forEach(function (item) {
            var trigger = item.querySelector('.s10-acc__trigger');
            var key = item.getAttribute('data-acc-key');
            if (!trigger || !key) return;

            function warmTower() {
                if (key !== 'master') {
                    preloadElevationAssets();
                    enqueueUrls(getTowerUrls(key), false);
                }
            }
            trigger.addEventListener('pointerenter', warmTower, { passive: true });
            trigger.addEventListener('focus', warmTower, { passive: true });

            trigger.addEventListener('click', function () {
                activateTab(key);
            });

            var floorBtns = Array.prototype.slice.call(item.querySelectorAll('.s10-floor-btn'));
            floorBtns.forEach(function (floorBtn) {
                var fKey = floorBtn.getAttribute('data-floor-key') || '';
                floorBtn.addEventListener('pointerenter', function () {
                    setHoveredFloor(key, fKey, true);
                });
                floorBtn.addEventListener('pointerleave', function () {
                    setHoveredFloor(null, null, false);
                });
                floorBtn.addEventListener('focus', function () {
                    setHoveredFloor(key, fKey, true);
                });
                floorBtn.addEventListener('blur', function () {
                    setHoveredFloor(null, null, false);
                });
                floorBtn.addEventListener('click', function () {
                    if (currentMode !== key) activateTab(key);
                    openFloorModal(key, fKey);
                });
            });
        });

        // ── Event Listeners: Stage Switcher, Basement Bar & SVG Elevation ─────
        switchBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetTower = btn.getAttribute('data-switch-tower');
                if (targetTower) activateTab(targetTower);
            });
        });

        basementBtns.forEach(function (btn) {
            var bKey = btn.getAttribute('data-basement-key') || '';
            btn.addEventListener('pointerenter', function () {
                if (currentMode === 'tower-a' || currentMode === 'tower-b') {
                    setHoveredFloor(currentMode, bKey, false);
                }
            });
            btn.addEventListener('pointerleave', function () {
                setHoveredFloor(null, null, false);
            });
            btn.addEventListener('click', function () {
                if (currentMode === 'tower-a' || currentMode === 'tower-b') {
                    openFloorModal(currentMode, bKey);
                }
            });
        });

        if (elevationStage) {
            // Từng tầng trên SVG mặt đứng
            elevationStage.querySelectorAll('.s10-el-floor').forEach(function (g) {
                var towerKey = g.getAttribute('data-tower') || '';
                var floorKey = g.getAttribute('data-floor-key') || '';

                g.addEventListener('pointerenter', function () {
                    setHoveredFloor(towerKey, floorKey, true);
                });
                g.addEventListener('pointerleave', function () {
                    setHoveredFloor(null, null, false);
                });
                g.addEventListener('focus', function () {
                    setHoveredFloor(towerKey, floorKey, true);
                });
                g.addEventListener('blur', function () {
                    setHoveredFloor(null, null, false);
                });
                g.addEventListener('click', function () {
                    openFloorModal(towerKey, floorKey);
                });
                g.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openFloorModal(towerKey, floorKey);
                    }
                });
            });

            // Tầng kỹ thuật (tooltip thông tin, không mở modal)
            elevationStage.querySelectorAll('.s10-el-tech').forEach(function (g) {
                var label = g.getAttribute('data-tech-label') || 'Tầng kỹ thuật';
                g.addEventListener('pointerenter', function () {
                    var slab = g.querySelector('.s10-el-tech__slab') || g;
                    showTooltipAtElement(slab, 'TẦNG KỸ THUẬT', label, '');
                });
                g.addEventListener('pointerleave', hideTooltip);
            });

            // Click vào tòa tháp mờ ở phía sau để chuyển nhanh Tháp A <-> Tháp B
            elevationStage.querySelectorAll('.s10-el-switch').forEach(function (poly) {
                var targetTower = poly.getAttribute('data-switch-tower') || '';
                var switchLabel = poly.getAttribute('data-switch-label') || '';
                poly.addEventListener('pointerenter', function () {
                    showTooltipAtElement(poly, switchLabel, '', 'Nhấn để chuyển tháp →');
                });
                poly.addEventListener('pointerleave', hideTooltip);
                poly.addEventListener('click', function () {
                    if (targetTower) activateTab(targetTower);
                });
            });
        }

        // ── Event Listeners: Master Zoom & Modal Controls ─────────────────────
        if (masterWrap) {
            masterWrap.addEventListener('click', openMasterLightbox);
        }
        if (zoomBtn) {
            zoomBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                openMasterLightbox();
            });
        }
        if (lbClose) lbClose.addEventListener('click', closePlanLightbox);
        if (lbBackdrop) lbBackdrop.addEventListener('click', closePlanLightbox);
        if (lbZoom && lbCanvas) {
            lbZoom.addEventListener('click', function () {
                var next = !lbCanvas.classList.contains('is-zoomed');
                lbCanvas.classList.toggle('is-zoomed', next);
                lbZoom.classList.toggle('is-active', next);
            });
            lbCanvas.addEventListener('click', function (e) {
                if (e.target === lbImg) {
                    var next = !lbCanvas.classList.contains('is-zoomed');
                    lbCanvas.classList.toggle('is-zoomed', next);
                    lbZoom.classList.toggle('is-active', next);
                }
            });
        }
        if (lbPrev) {
            lbPrev.addEventListener('click', function () {
                if (currentModalTower) renderModalFloor(currentModalTower, currentModalIdx - 1);
            });
        }
        if (lbNext) {
            lbNext.addEventListener('click', function () {
                if (currentModalTower) renderModalFloor(currentModalTower, currentModalIdx + 1);
            });
        }
        if (lbCanvas) {
            attachSwipeHandler(
                lbCanvas,
                function () {
                    if (currentModalTower && !lbCanvas.classList.contains('is-zoomed')) {
                        renderModalFloor(currentModalTower, currentModalIdx - 1);
                    }
                },
                function () {
                    if (currentModalTower && !lbCanvas.classList.contains('is-zoomed')) {
                        renderModalFloor(currentModalTower, currentModalIdx + 1);
                    }
                }
            );
        }
        document.addEventListener('keydown', function (e) {
            if (!lightbox || !lightbox.classList.contains('is-open')) return;
            if (e.key === 'Escape') {
                closePlanLightbox();
            } else if (currentModalTower && e.key === 'ArrowLeft') {
                e.preventDefault();
                renderModalFloor(currentModalTower, currentModalIdx - 1);
            } else if (currentModalTower && e.key === 'ArrowRight') {
                e.preventDefault();
                renderModalFloor(currentModalTower, currentModalIdx + 1);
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
            var consentInput = form.querySelector('input[name="consent"]');
            if (tsInput && !tsInput.value) {
                tsInput.value = String(Math.floor(Date.now() / 1000));
            }
            if (consentInput) {
                consentInput.addEventListener('invalid', function () {
                    consentInput.setCustomValidity('Vui lòng tích chọn đồng ý với chính sách bảo vệ dữ liệu cá nhân.');
                });
                consentInput.addEventListener('change', function () {
                    consentInput.setCustomValidity('');
                });
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (consentInput) consentInput.setCustomValidity('');
                if (typeof form.checkValidity === 'function' && !form.reportValidity()) {
                    return;
                }
                if (consentInput && !consentInput.checked) {
                    showLeadToast('Vui lòng tích chọn đồng ý với chính sách bảo vệ dữ liệu cá nhân.', true);
                    consentInput.focus();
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
        flushBottomScrollReveals();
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
            safeRun(initSection2LightFallback);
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
