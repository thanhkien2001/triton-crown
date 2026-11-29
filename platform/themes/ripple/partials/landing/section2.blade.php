<!-- Section 2: Tuyệt Tác Ngay Trung Tâm Hồ Bán Nguyệt — 2 Tòa Tháp A & B (design: PDF y 900–1800, 1440×900) -->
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

    // Helper tách danh sách dòng theo ký tự '|'
    $parsePipeLines = function (?string $raw, array $defaultRows): array {
        $rows = [];
        if (!empty($raw)) {
            foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '') {
                    $rows[] = array_map('trim', explode('|', $trimmed));
                }
            }
        }

        return !empty($rows) ? $rows : $defaultRows;
    };

    // 1. Đọc hình ảnh 2 Tòa Tháp tách nền trong suốt (anh 1.psd -> WebP 1x & 2x) + họa tiết sóng từ Theme Options
    $s2Building1x     = $resolveLdpImg('ldp_s2_building_1x', 'themes/ripple/images/landing/sec2-building.webp');
    $s2Building2x     = $resolveLdpImg('ldp_s2_building_2x', 'themes/ripple/images/landing/sec2-building-2x.webp');
    $s2BuildingMobile = $resolveLdpImg('ldp_s2_building_mobile', '');
    $s2Wave           = $resolveLdpImg('ldp_s2_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');

    // 2. Đọc tiêu đề & CTA từ Theme Options
    $s2Subtitle = theme_option('ldp_s2_subtitle') ?: 'Tuyệt tác ngay trung tâm';
    $s2Title    = theme_option('ldp_s2_title') ?: 'Hồ Bán Nguyệt';
    $s2Hotline  = theme_option('ldp_s2_hotline') ?: (theme_option('ldp_hotline') ?: '0123456789');
    $s2BtnText  = theme_option('ldp_s2_btn_text') ?: 'ĐĂNG KÝ TƯ VẤN';
    $s2BtnLink  = theme_option('ldp_s2_btn_link') ?: '#section-lead-form';

    // 3. Đọc dữ liệu Tháp B (Cột trái)
    $tbHeaderParts = array_map('trim', explode('|', theme_option('ldp_s2_tb_header') ?: 'THÁP B|/ TOWER B|-|CAO 18 TẦNG|/ 18 floors'));
    $tbSigTitle    = theme_option('ldp_s2_tb_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection:';
    $tbSigCount    = theme_option('ldp_s2_tb_sig_count') ?: '142 căn / Units';
    $tbSigItems    = $parsePipeLines(theme_option('ldp_s2_tb_sig_items'), [
        ['1 PN / Bedroom',  '13 căn / Units', '64.46 - 66.36 m²'],
        ['2 PN / Bedrooms', '45 căn / Units', '83.39 - 89.99 m²'],
        ['3 PN / Bedrooms', '76 căn / Units', '134.49 - 222.92 m²'],
        ['4 PN / Bedrooms', '8 căn / Units',  '225.66 m²'],
    ]);
    $tbTophouse = array_map('trim', explode('|', theme_option('ldp_s2_tb_tophouse') ?: 'Tophouses|5 căn / Units|215.70 - 385.92 m²'));
    $tbShops    = array_map('trim', explode('|', theme_option('ldp_s2_tb_shops') ?: 'Sản phẩm TMDV / Shops:|8 Cửa hàng / Units'));

    // 4. Đọc dữ liệu Tháp A (Cột phải)
    $taHeaderParts = array_map('trim', explode('|', theme_option('ldp_s2_ta_header') ?: 'THÁP A|/ TOWER A|-|CAO 16 TẦNG|/ 16 floors'));
    $taSigTitle    = theme_option('ldp_s2_ta_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection:';
    $taSigCount    = theme_option('ldp_s2_ta_sig_count') ?: '148 căn / Units';
    $taSigItems    = $parsePipeLines(theme_option('ldp_s2_ta_sig_items'), [
        ['1 PN / Bedroom',  '16 căn / Units', '59.15 - 67.65 m²'],
        ['2 PN / Bedrooms', '82 căn / Units', '86.63 - 121.01 m²'],
        ['3 PN / Bedrooms', '46 căn / Units', '120.96 - 168.51 m²'],
        ['4 PN / Bedrooms', '4 căn / Units',  '168.55 - 290.41 m²'],
    ]);
    $taTophouse     = array_map('trim', explode('|', theme_option('ldp_s2_ta_tophouse') ?: 'Tophouses|2 căn / Units|249.57 - 361.17 m²'));
    $taLimitedTitle = theme_option('ldp_s2_ta_limited_title') ?: 'Bộ sưu tập giới hạn / Limited Edition Collection';
    $taLimitedRow   = array_map('trim', explode('|', theme_option('ldp_s2_ta_limited_row') ?: 'Shophouses|4 căn / Units|678.93 - 772.63 m²'));
    $taShops        = array_map('trim', explode('|', theme_option('ldp_s2_ta_shops') ?: 'Sản phẩm TMDV / Shops:|17 Cửa hàng / Units'));

    $s2Disclaimer   = theme_option('ldp_s2_disclaimer') ?: 'Hình phối cảnh tham khảo - Perspective for reference';
@endphp

<section class="s2-towers" id="section-towers">
    {{-- Left & Right Wave Overlays (AI_Image.psd / xref=195) --}}
    <img
        src="{{ $s2Wave }}"
        alt=""
        class="s2-wave s2-wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $s2Wave }}"
        alt=""
        class="s2-wave s2-wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    {{-- Lớp Tòa Nhà Đôi & Đại Lộ Tách Nền (anh 1.psd — hiệu ứng trồi lên độc lập như Section 4) --}}
    <div class="s2-building" aria-hidden="true">
        <div class="s2-building__reveal js-reveal">
            <picture>
                @if (!empty($s2BuildingMobile))
                    <source media="(max-width: 768px)" srcset="{{ $s2BuildingMobile }}" />
                @endif
                <source
                    srcset="{{ $s2Building1x }} 1x, {{ $s2Building2x }} 2x"
                    type="image/webp"
                />
                <img
                    src="{{ $s2Building1x }}"
                    alt="{{ $s2Subtitle }} {{ $s2Title }}"
                    class="s2-building__img"
                    width="1504"
                    height="785"
                    loading="lazy"
                    decoding="async"
                />
            </picture>
        </div>
    </div>

    {{-- 1440×900 Artboard Container --}}
    <div class="s2-container">
        {{-- Center Headings (rel_y = 124.38 & 176.55) --}}
        <header class="s2-headings js-reveal">
            <h2 class="s2-subtitle">{{ $s2Subtitle }}</h2>
            <h3 class="s2-title">{{ $s2Title }}</h3>
        </header>

        {{-- Center Action CTA: 2 Luxury Pills (rel_y = 310.48, gap = 36px) --}}
        <div class="s2-cta js-reveal" style="transition-delay: 0.12s;">
            <a
                href="tel:{{ preg_replace('/[^0-9+]/', '', $s2Hotline) }}"
                class="s2-btn s2-btn--hotline"
                aria-label="Hotline tư vấn: {{ $s2Hotline }}"
            >
                <svg class="s2-btn__icon" viewBox="0 0 19.4 19.4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="9.7" cy="9.7" r="9.7" fill="#ffffff"/>
                    <path d="M13.5 12.15c-.48-.4-1.08-.85-1.62-.54-.38.22-.62.66-.96.62-.72-.1-1.56-.72-2.22-1.38-.66-.66-1.28-1.5-1.38-2.22-.04-.34.4-.58.62-.96.31-.54-.14-1.14-.54-1.62-.42-.5-.94-.92-1.52-.54-.68.44-1.14 1.24-1.02 2.1.18 1.34 1.16 2.86 2.38 4.08 1.22 1.22 2.74 2.2 4.08 2.38.86.12 1.66-.34 2.1-1.02.38-.58-.04-1.1-.54-1.52z" fill="#c84c1d"/>
                </svg>
                <span>{{ $s2Hotline }}</span>
            </a>

            <a
                href="{{ $s2BtnLink }}"
                class="s2-btn s2-btn--register"
                data-open-quote-popup="true"
                aria-label="{{ $s2BtnText }}"
            >
                <span>{{ $s2BtnText }}</span>
            </a>
        </div>

        {{-- Left Column: Tháp B (left = 70.53px, top = 398.61px) --}}
        <div class="s2-tower s2-tower--b js-reveal" style="transition-delay: 0.22s;">
            <div class="s2-tower__header">
                <strong class="s2-tower__bold">{{ $tbHeaderParts[0] ?? 'THÁP B' }}</strong>
                <span class="s2-tower__light">{{ $tbHeaderParts[1] ?? '/ TOWER B' }}</span>
                <span class="s2-tower__sep">{{ $tbHeaderParts[2] ?? '-' }}</span>
                <strong class="s2-tower__bold">{{ $tbHeaderParts[3] ?? 'CAO 18 TẦNG' }}</strong>
                <span class="s2-tower__light">{{ $tbHeaderParts[4] ?? '/ 18 floors' }}</span>
            </div>

            <div class="s2-tower__group">
                <div class="s2-tower__bullet-title">
                    <span class="s2-tower__dot">•</span>
                    <span>{{ $tbSigTitle }}</span>
                </div>
                <div class="s2-tower__count">{{ $tbSigCount }}</div>
                <ul class="s2-tower__table">
                    @foreach ($tbSigItems as $row)
                        <li class="s2-tower__row">
                            <span class="s2-tower__col-type">{{ $row[0] ?? '' }}</span>
                            <span class="s2-tower__pipe">|</span>
                            <span class="s2-tower__col-unit">{{ $row[1] ?? '' }}</span>
                            <span class="s2-tower__pipe">|</span>
                            <span class="s2-tower__col-area">{{ $row[2] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="s2-tower__inline-bullet s2-tower__inline-bullet--tophouse">
                <span class="s2-tower__dot">•</span>
                <div class="s2-tower__row s2-tower__row--inline">
                    <span class="s2-tower__col-type">{{ $tbTophouse[0] ?? 'Tophouses' }}</span>
                    <span class="s2-tower__pipe">|</span>
                    <span class="s2-tower__col-unit">{{ $tbTophouse[1] ?? '' }}</span>
                    <span class="s2-tower__pipe">|</span>
                    <span class="s2-tower__col-area">{{ $tbTophouse[2] ?? '' }}</span>
                </div>
            </div>

            <div class="s2-tower__inline-bullet s2-tower__inline-bullet--shops">
                <span class="s2-tower__dot">•</span>
                <span class="s2-tower__shops-text">{{ $tbShops[0] ?? 'Sản phẩm TMDV / Shops:' }} {{ $tbShops[1] ?? '' }}</span>
            </div>
        </div>

        {{-- Right Column: Tháp A (left = 1106.72px, top = 398.61px) --}}
        <div class="s2-tower s2-tower--a js-reveal" style="transition-delay: 0.3s;">
            <div class="s2-tower__header">
                <strong class="s2-tower__bold">{{ $taHeaderParts[0] ?? 'THÁP A' }}</strong>
                <span class="s2-tower__light">{{ $taHeaderParts[1] ?? '/ TOWER A' }}</span>
                <span class="s2-tower__sep">{{ $taHeaderParts[2] ?? '-' }}</span>
                <strong class="s2-tower__bold">{{ $taHeaderParts[3] ?? 'CAO 16 TẦNG' }}</strong>
                <span class="s2-tower__light">{{ $taHeaderParts[4] ?? '/ 16 floors' }}</span>
            </div>

            <div class="s2-tower__group">
                <div class="s2-tower__bullet-title">
                    <span class="s2-tower__dot">•</span>
                    <span>{{ $taSigTitle }}</span>
                </div>
                <div class="s2-tower__count">{{ $taSigCount }}</div>
                <ul class="s2-tower__table">
                    @foreach ($taSigItems as $row)
                        <li class="s2-tower__row">
                            <span class="s2-tower__col-type">{{ $row[0] ?? '' }}</span>
                            <span class="s2-tower__pipe">|</span>
                            <span class="s2-tower__col-unit">{{ $row[1] ?? '' }}</span>
                            <span class="s2-tower__pipe">|</span>
                            <span class="s2-tower__col-area">{{ $row[2] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="s2-tower__inline-bullet s2-tower__inline-bullet--tophouse">
                <span class="s2-tower__dot">•</span>
                <div class="s2-tower__row s2-tower__row--inline">
                    <span class="s2-tower__col-type">{{ $taTophouse[0] ?? 'Tophouses' }}</span>
                    <span class="s2-tower__pipe">|</span>
                    <span class="s2-tower__col-unit">{{ $taTophouse[1] ?? '' }}</span>
                    <span class="s2-tower__pipe">|</span>
                    <span class="s2-tower__col-area">{{ $taTophouse[2] ?? '' }}</span>
                </div>
            </div>

            <div class="s2-tower__group s2-tower__group--limited">
                <div class="s2-tower__bullet-title">
                    <span class="s2-tower__dot">•</span>
                    <span>{{ $taLimitedTitle }}</span>
                </div>
                <ul class="s2-tower__table">
                    <li class="s2-tower__row">
                        <span class="s2-tower__col-type">{{ $taLimitedRow[0] ?? 'Shophouses' }}</span>
                        <span class="s2-tower__pipe">|</span>
                        <span class="s2-tower__col-unit">{{ $taLimitedRow[1] ?? '' }}</span>
                        <span class="s2-tower__pipe">|</span>
                        <span class="s2-tower__col-area">{{ $taLimitedRow[2] ?? '' }}</span>
                    </li>
                </ul>
            </div>

            <div class="s2-tower__inline-bullet s2-tower__inline-bullet--shops">
                <span class="s2-tower__dot">•</span>
                <span class="s2-tower__shops-text">{{ $taShops[0] ?? 'Sản phẩm TMDV / Shops:' }} {{ $taShops[1] ?? '' }}</span>
            </div>
        </div>

        {{-- Bottom Disclaimer (rel_y = 871.39, left = 1084.59px) --}}
        <p class="s2-disclaimer">{{ $s2Disclaimer }}</p>
    </div>
</section>
