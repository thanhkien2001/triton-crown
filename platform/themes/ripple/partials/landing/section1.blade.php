<!-- SECTION 1: HEADER & HERO BANNER (Option 2: LANDING PAGE op2.pdf y 0–900, 1440×900) -->
@php
    // Helper đọc ảnh từ Theme Options, fallback về ảnh trong assets và làm sạch URL tương thích ngrok/local IP
    $resolveLdpImg = function (string $optionKey, string $fallbackAsset): string {
        $raw = theme_option($optionKey);
        if (!empty($raw) && $raw != '0' && $raw != 'null') {
            if (filter_var($raw, FILTER_VALIDATE_URL) || str_starts_with($raw, '/') || str_contains($raw, 'storage/')) {
                $img = $raw;
            } else {
                $img = RvMedia::getImageUrl($raw);
            }
        } else {
            $img = $fallbackAsset !== '' ? asset($fallbackAsset) : '';
        }

        if ($img !== '') {
            if (str_contains($img, '/storage/')) {
                $img = strstr($img, '/storage/');
            } elseif (str_contains($img, '/themes/')) {
                $img = strstr($img, '/themes/');
            }
        }

        return $img;
    };

    // 1. Đọc hình ảnh Section 1 (WebP 1x: 1440×900, 2x Retina: 2880×1800, Mobile tùy chọn) từ Theme Options
    $heroBg1x       = $resolveLdpImg('ldp_s1_bg', 'themes/ripple/images/landing/sec1-hero-bg.webp');
    $heroBg2x       = $resolveLdpImg('ldp_s1_bg_2x', 'themes/ripple/images/landing/sec1-hero-bg-2x.webp');
    $heroBgMobile   = $resolveLdpImg('ldp_s1_bg_mobile', '');
    $heroEmblem     = $resolveLdpImg('ldp_s1_emblem', 'themes/ripple/images/landing/logo_hero.webp');
    $heroBrandTitle = $resolveLdpImg('ldp_s1_brand_title', 'themes/ripple/images/landing/brand_title.svg');

    // 2. Đọc danh sách Menu điều hướng từ Theme Options
    $s1NavRaw = theme_option('ldp_s1_nav_items');
    $s1NavItems = [];
    if (!empty($s1NavRaw)) {
        foreach (preg_split('/\r\n|\r|\n/', $s1NavRaw) as $line) {
            $trimmed = trim($line);
            if (!empty($trimmed)) {
                $parts = array_map('trim', explode('|', $trimmed));
                $href = $parts[1] ?? '#';
                if ($href === '#vi-tri') {
                    $href = '#location';
                }
                $s1NavItems[] = [
                    'label' => $parts[0] ?? '',
                    'href'  => $href,
                ];
            }
        }
    }
    if (empty($s1NavItems)) {
        $s1NavItems = [
            ['label' => 'Tổng quan', 'href' => '#overview'],
            ['label' => 'Vị trí',    'href' => '#location'],
            ['label' => 'Sản phẩm',  'href' => '#products'],
            ['label' => 'Tiện ích',  'href' => '#amenities'],
            ['label' => 'Thư viện',  'href' => '#gallery'],
        ];
    }

    // 3. Đọc text tiêu đề, thông tin bàn giao & 2 nút CTA từ Theme Options
    $s1Subtitle1 = theme_option('ldp_s1_subtitle_1') ?: 'KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0';
    $s1Subtitle2 = theme_option('ldp_s1_subtitle_2') ?: 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE';
    $s1Badge     = theme_option('ldp_s1_badge') ?: 'BÀN GIAO 2028';
    $s1CtaText   = theme_option('ldp_s1_cta_text') ?: 'Nhận đặc quyền & báo giá';
    $s1CtaLink   = theme_option('ldp_s1_cta_link') ?: '#popup-bao-gia';
    if ($s1CtaLink === '#section-footer') {
        $s1CtaLink = '#popup-bao-gia';
    }
    $s1Hotline   = theme_option('ldp_s1_hotline') ?: (theme_option('ldp_hotline') ?: '028 5411 8888');
@endphp

<!-- Navigation Bar (PDF y = 0..64) -->
<header class="s1-navbar">
    <div class="s1-navbar__inner">
        <a href="#overview" class="s1-navbar__brand" aria-label="Triton Crown Phú Mỹ Hưng">
            <img
                src="{{ $heroEmblem }}"
                alt=""
                class="s1-navbar__brand-emblem"
                width="22"
                height="36"
                decoding="async"
            />
            <img
                src="{{ $heroBrandTitle }}"
                alt="Triton Crown Phú Mỹ Hưng"
                class="s1-navbar__brand-title"
                width="135"
                height="36"
                decoding="async"
            />
        </a>

        <ul class="s1-navbar__menu" id="s1-nav-menu">
            @foreach ($s1NavItems as $navItem)
                <li><a href="{{ $navItem['href'] }}">{{ $navItem['label'] }}</a></li>
            @endforeach
        </ul>

        <button class="s1-navbar__toggle" id="s1-nav-toggle" type="button" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
    <div class="ldp-scroll-progress" id="ldp-scroll-progress" aria-hidden="true"></div>
</header>

<!-- Hero Banner (PDF Option 2: y = 0..900, 1440×900) -->
<section class="s1-hero" id="overview">
    {{-- Optimized WebP Hero Background (1x & 2x Retina + Optional Mobile) --}}
    <div class="s1-hero__bg">
        <picture>
            @if (!empty($heroBgMobile))
                <source media="(max-width: 768px)" srcset="{{ $heroBgMobile }}" />
            @endif
            <source srcset="{{ $heroBg1x }} 1440w, {{ $heroBg2x }} 2880w" sizes="100vw" type="image/webp" />
            <img
                src="{{ $heroBg1x }}"
                alt="{{ $s1Subtitle2 }}"
                width="1440"
                height="900"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            />
        </picture>
    </div>

    {{-- Subtle Bottom Edge Legibility Shading (PDF y = 626..900) --}}
    <div class="s1-hero__overlay" aria-hidden="true"></div>

    {{-- 1440×900 Artboard Container --}}
    <div class="s1-hero__container">
        {{-- Center Brand, Headlines & Dual CTA Pills --}}
        <div class="s1-hero__content">
            {{-- Brand Emblem (67.62×111.12 at y=97.76) & Brand Title SVG (244×65 at y=200) --}}
            <div class="s1-hero__brand js-reveal" style="transition-delay: 0.1s;">
                <img
                    src="{{ $heroEmblem }}"
                    alt="Triton Crown Emblem"
                    class="s1-hero__emblem"
                    width="68"
                    height="111"
                    decoding="async"
                />
                <img
                    src="{{ $heroBrandTitle }}"
                    alt="Triton Crown Phú Mỹ Hưng"
                    class="s1-hero__title-svg"
                    width="244"
                    height="65"
                    decoding="async"
                />
            </div>

            {{-- Line 1: KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0 (41.26px Medium, y=259.49) --}}
            <h1 class="s1-hero__subtitle-1 js-reveal" style="transition-delay: 0.22s;">
                <span>{{ $s1Subtitle1 }}</span>
            </h1>

            {{-- Line 2: TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE (25.68px Regular, y=317.50) --}}
            <p class="s1-hero__subtitle-2 js-reveal" style="transition-delay: 0.34s;">
                {{ $s1Subtitle2 }}
            </p>

            {{-- Line 3: BÀN GIAO 2028 (25.55px SemiBold plain text, y=356.79) --}}
            <p class="s1-hero__badge js-reveal" style="transition-delay: 0.44s;">
                <span>{{ $s1Badge }}</span>
            </p>

            {{-- Dual Horizontal CTA Pills (y=418.45, h=39.13) --}}
            <div class="s1-hero__cta js-reveal" style="transition-delay: 0.54s;">
                <a
                    href="{{ $s1CtaLink }}"
                    class="s1-hero__btn s1-hero__btn--register"
                    data-open-quote-popup="true"
                    aria-label="{{ $s1CtaText }}"
                >
                    <span>{{ $s1CtaText }}</span>
                </a>

                <a
                    href="tel:{{ preg_replace('/[^0-9+]/', '', $s1Hotline) }}"
                    class="s1-hero__btn s1-hero__btn--hotline"
                    aria-label="Hotline tư vấn: {{ $s1Hotline }}"
                >
                    <svg class="s1-hero__btn-icon" viewBox="0 0 19.4 19.4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="9.7" cy="9.7" r="9.7" fill="#a4231e"/>
                        <path d="M13.5 12.15c-.48-.4-1.08-.85-1.62-.54-.38.22-.62.66-.96.62-.72-.1-1.56-.72-2.22-1.38-.66-.66-1.28-1.5-1.38-2.22-.04-.34.4-.58.62-.96.31-.54-.14-1.14-.54-1.62-.42-.5-.94-.92-1.52-.54-.68.44-1.14 1.24-1.02 2.1.18 1.34 1.16 2.86 2.38 4.08 1.22 1.22 2.74 2.2 4.08 2.38.86.12 1.66-.34 2.1-1.02.38-.58-.04-1.1-.54-1.52z" fill="#ffffff"/>
                    </svg>
                    <span>{{ $s1Hotline }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
