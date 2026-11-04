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

          // ── Smooth Scroll for in-page anchors ──────────────────────────────────────
          function initSmoothScroll() {
            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
              anchor.addEventListener('click', function (e) {
                var targetId = this.getAttribute('href').slice(1);
                var target = document.getElementById(targetId);
                if (target) {
                  e.preventDefault();
                  target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
              });
            });
          }

            // ── Init all ──────────────────────────────────────────────────────────────
            document.addEventListener('DOMContentLoaded', function () {
              initScrollReveal();
              initSmoothScroll();
            });

        }) ();