/* =============================================================
   Triton Crown Landing Page — JavaScript
   ============================================================= */

(function () {
    'use strict';

    // ── Scroll Reveal (IntersectionObserver) ───────────────────────────────────
    function initScrollReveal() {
        const elements = document.querySelectorAll('.js-reveal');
        if (!elements.length) return;

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        elements.forEach(function (el) {
            observer.observe(el);
        });
    }

    // ── Countdown ─────────────────────────────────────────────────────────────
    function initCountdown() {
        var countdownEl = document.querySelector('[data-countdown]');
        if (!countdownEl) return;

        var targetDate = new Date(countdownEl.getAttribute('data-countdown')).getTime();

        var daysEl    = document.getElementById('cd-days');
        var hoursEl   = document.getElementById('cd-hours');
        var minutesEl = document.getElementById('cd-minutes');
        var secondsEl = document.getElementById('cd-seconds');

        if (!daysEl || !hoursEl || !minutesEl || !secondsEl) return;

        function pad(n) {
            return String(n).padStart(2, '0');
        }

        function tick() {
            var now      = new Date().getTime();
            var distance = targetDate - now;

            if (distance <= 0) {
                daysEl.textContent    = '00';
                hoursEl.textContent   = '00';
                minutesEl.textContent = '00';
                secondsEl.textContent = '00';
                return;
            }

            var days    = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours   = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            daysEl.textContent    = pad(days);
            hoursEl.textContent   = pad(hours);
            minutesEl.textContent = pad(minutes);
            secondsEl.textContent = pad(seconds);
        }

        tick();
        setInterval(tick, 1000);
    }

    // ── Smooth scroll for CTA button ──────────────────────────────────────────
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                var targetId = this.getAttribute('href').slice(1);
                var target   = document.getElementById(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }

    // ── Video Player ──────────────────────────────────────────────────────────
    function initVideoPlayer() {
        var playBtn = document.querySelector('.js-play-btn');
        var video   = document.querySelector('.js-teaser-video');
        var overlay = document.querySelector('.js-video-overlay');

        if (!playBtn || !video || !overlay) return;

        playBtn.addEventListener('click', function () {
            if (video.paused) {
                video.play();
                overlay.classList.add('is-hidden');
            } else {
                video.pause();
            }
        });

        // overlay.classList.remove('is-hidden');
        
        video.addEventListener('ended', function () {
            overlay.classList.remove('is-hidden');
        });
    }

    // ── Init all ──────────────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        initScrollReveal();
        initCountdown();
        initSmoothScroll();
        initVideoPlayer();
    });

})();
