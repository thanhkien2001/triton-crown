<!-- SECTION 1: HEADER & HERO BANNER (design: PDF y 0–900, 1440×900) -->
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

    // 1. Đọc hình ảnh Section 1 đã nén tối ưu WebP (1x: 142 KiB, 2x: 393 KiB) từ Theme Options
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
                if ($href === '#location') {
                    $href = '#vi-tri';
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
            ['label' => 'Vị trí',    'href' => '#vi-tri'],
            ['label' => 'Sản phẩm',  'href' => '#products'],
            ['label' => 'Tiện ích',  'href' => '#amenities'],
            ['label' => 'Thư viện',  'href' => '#gallery'],
        ];
    }

    // 3. Đọc text tiêu đề & badge từ Theme Options
    $s1Subtitle1 = theme_option('ldp_s1_subtitle_1') ?: 'KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0';
    $s1Subtitle2 = theme_option('ldp_s1_subtitle_2') ?: 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE';
    $s1Badge     = theme_option('ldp_s1_badge') ?: 'BÀN GIAO 2028';

    // 4. Đọc 5 thẻ thông số từ Theme Options (Định dạng: Tiền tố|Số|Hậu tố|Nhãn dưới)
    $s1CardsRaw = theme_option('ldp_s1_cards');
    $s1Cards = [];
    $cardClasses = ['card-tower', 'card-units', 'card-area', 'card-shophouse', 'card-hybrid'];
    if (!empty($s1CardsRaw)) {
        foreach (preg_split('/\r\n|\r|\n/', $s1CardsRaw) as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $parts = array_map('trim', explode('|', $trimmed));
                $s1Cards[] = [
                    'prefix' => $parts[0] ?? '',
                    'number' => $parts[1] ?? '',
                    'suffix' => $parts[2] ?? '',
                    'label'  => $parts[3] ?? '',
                ];
            }
        }
    }
    if (empty($s1Cards)) {
        $s1Cards = [
            ['prefix' => '',    'number' => '2',   'suffix' => 'Tháp',  'label' => '(16 tầng - 18 tầng)'],
            ['prefix' => '',    'number' => '297', 'suffix' => '',      'label' => 'Căn Hộ Tinh Tuyển'],
            ['prefix' => 'Hơn', 'number' => '1,2', 'suffix' => 'Hecta', 'label' => '(Tổng Diện Tích)'],
            ['prefix' => '',    'number' => '28',  'suffix' => '',      'label' => 'Sản Phẩm TMDV'],
            ['prefix' => '',    'number' => '04',  'suffix' => '',      'label' => 'Nhà ở Kết hợp TMDV'],
        ];
    }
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

<!-- Hero Banner (PDF y = 0..900, 1440×900) -->
<section class="s1-hero" id="overview">
    {{-- Optimized WebP Hero Background (1x & 2x Retina) --}}
    <div class="s1-hero__bg">
        <picture>
            @if (!empty($heroBgMobile))
                <source media="(max-width: 768px)" srcset="{{ $heroBgMobile }}" />
            @endif
            <source srcset="{{ $heroBg1x }} 1x, {{ $heroBg2x }} 2x" type="image/webp" />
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

    {{-- Subtle Bottom Legibility Overlay matching PDF artboard --}}
    <div class="s1-hero__overlay" aria-hidden="true"></div>

    {{-- 1440×900 Artboard Container --}}
    <div class="s1-hero__container">
        {{-- Center Brand & Headlines --}}
        <div class="s1-hero__content">
            {{-- Brand Emblem (67.62×111.12 at y=97.75) & Brand Title SVG (262×70 at y=200) --}}
            <div class="s1-hero__brand js-reveal" style="transition-delay: 0.12s;">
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
                    width="262"
                    height="70"
                    decoding="async"
                />
            </div>

            {{-- Subtitle 1: KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0 (28.5px CDA Independence Deck Medium, y=268.16) --}}
            <h2 class="s1-hero__subtitle-1 js-reveal" style="transition-delay: 0.24s;">
                {{ $s1Subtitle1 }}
            </h2>

            {{-- Subtitle 2: TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE (28.5px CDA Independence Deck Medium, y=310.06) --}}
            <h1 class="s1-hero__subtitle-2 js-reveal" style="transition-delay: 0.36s;">
                {{ $s1Subtitle2 }}
            </h1>

            {{-- Handover Badge: BÀN GIAO 2028 (227×40 pill at y=363, text 23.59px Medium) --}}
            <div class="s1-hero__badge js-reveal" style="transition-delay: 0.48s;">
                <span>{{ $s1Badge }}</span>
            </div>
        </div>

        {{-- 5 Glass Statistic Cards (y = 744.63..851.76, x = 140.11..1303.34) --}}
        <div class="hero-cards-wrapper js-reveal" style="transition-delay: 0.6s;">
            @foreach ($s1Cards as $index => $card)
                <div class="stat-card {{ $cardClasses[$index] ?? 'card-units' }}">
                    <div class="card-metric">
                        @if (!empty($card['prefix']))
                            <span class="metric-text">{{ $card['prefix'] }}</span>
                        @endif
                        @if (!empty($card['number']))
                            <span class="metric-number">{{ $card['number'] }}</span>
                        @endif
                        @if (!empty($card['suffix']))
                            <span class="metric-text">{{ $card['suffix'] }}</span>
                        @endif
                    </div>
                    <div class="card-label">{{ $card['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
