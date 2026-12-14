<!-- SECTION 2: 2 TÒA THÁP HỒ BÁN NGUYỆT (Option 2: LANDING PAGE op2.pdf p1, y 900–1800, 1440×900) -->
@php
    // Helper đọc ảnh từ Theme Options, fallback về ảnh trong assets và làm sạch URL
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

    // 1. Hình ảnh 2 tòa tháp (WebP 1x/2x + Mobile tùy chọn) & họa tiết sóng
    $s2Building1x     = $resolveLdpImg('ldp_s2_building_1x', 'themes/ripple/images/landing/sec2-building.webp');
    $s2Building2x     = $resolveLdpImg('ldp_s2_building_2x', 'themes/ripple/images/landing/sec2-building-2x.webp');
    $s2BuildingMobile = $resolveLdpImg('ldp_s2_building_mobile', '');
    $s2WaveImg        = $resolveLdpImg('ldp_s2_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');

    // 2. Tiêu đề & 2 nút CTA
    $s2Subtitle = theme_option('ldp_s2_subtitle') ?: 'Tuyệt tác ngay trung tâm';
    $s2Title    = theme_option('ldp_s2_title') ?: 'Hồ Bán Nguyệt';
    $s2BtnText  = theme_option('ldp_s2_btn_text') ?: 'Nhận đặc quyền & báo giá';
    $s2BtnLink  = theme_option('ldp_s2_btn_link') ?: '#popup-bao-gia';
    if ($s2BtnLink === '#section-footer') {
        $s2BtnLink = '#popup-bao-gia';
    }
    $s2Hotline  = theme_option('ldp_s2_hotline') ?: (theme_option('ldp_hotline') ?: '028 5411 8888');

    // 3. Nhãn ghim Tháp B / Tháp A & nội dung cột Tổng quan bên phải
    $s2PinBLabel = theme_option('ldp_s2_pin_b_label') ?: 'THÁP B';
    $s2PinALabel = theme_option('ldp_s2_pin_a_label') ?: 'THÁP A';

    $s2OverviewEyebrow = theme_option('ldp_s2_overview_eyebrow') ?: 'Tổng quan dự án';
    $s2OverviewTitle1  = theme_option('ldp_s2_overview_title_1') ?: 'TUYỆT TÁC NGAY TRUNG TÂM';
    $s2OverviewTitle2  = theme_option('ldp_s2_overview_title_2') ?: 'HỒ BÁN NGUYỆT';

    $s2TaSubtitle = theme_option('ldp_s2_ta_subtitle') ?: 'Tháp A · 16 tầng';
    $s2TaTitle    = theme_option('ldp_s2_ta_title') ?: 'SKY YACHT - DU THUYỀN GIỮA TẦNG KHÔNG';
    $s2TaDesc     = theme_option('ldp_s2_ta_desc') ?: 'Kiến trúc du thuyền độc bản giữa tầng không, ôm trọn sắc xanh hồ Bán Nguyệt.';

    $s2TbSubtitle = theme_option('ldp_s2_tb_subtitle') ?: 'Tháp B · 18 tầng';
    $s2TbTitle    = theme_option('ldp_s2_tb_title') ?: 'WAVE HORIZON - VŨ ĐIỆU CỦA SÓNG';
    $s2TbDesc     = theme_option('ldp_s2_tb_desc') ?: 'Kính cong chạm trần đẳng cấp, mở rộng tầm nhìn panorama không giới hạn.';

    $s2Disclaimer = theme_option('ldp_s2_disclaimer') ?: 'Hình phối cảnh tham khảo - Perspective for reference';
@endphp

<section class="s2-section" id="section-towers" aria-label="{{ $s2Subtitle }} {{ $s2Title }}">
    {{-- Gợn sóng trang trí hai bên (đồng bộ mix-blend-mode: overlay & opacity: 0.15 như các section khác) --}}
    <img
        src="{{ $s2WaveImg }}"
        alt=""
        class="s2-wave s2-wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $s2WaveImg }}"
        alt=""
        class="s2-wave s2-wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    <div class="s2-container">
        {{-- Center Headings (rel_y = 44.17..180.42) --}}
        <div class="s2-headings js-reveal">
            <p class="s2-subtitle"><span>{{ $s2Subtitle }}</span></p>
            <h2 class="s2-title">
                <span class="s2-title__glow" aria-hidden="true"></span>
                <span class="s2-title__text">{{ $s2Title }}</span>
            </h2>
        </div>

        {{-- Dual CTA Pills: Trái = Nhận đặc quyền & báo giá | Phải = 028 5411 8888 (rel_y = 203.39) --}}
        <div class="s2-cta js-reveal" style="transition-delay: 0.1s;">
            <a
                href="{{ $s2BtnLink }}"
                class="s2-btn s2-btn--register"
                data-open-quote-popup="true"
                aria-label="{{ $s2BtnText }}"
            >
                <span>{{ $s2BtnText }}</span>
            </a>

            <a
                href="tel:{{ preg_replace('/[^0-9+]/', '', $s2Hotline) }}"
                class="s2-btn s2-btn--hotline"
                aria-label="Hotline: {{ $s2Hotline }}"
            >
                <svg class="s2-btn__icon" viewBox="0 0 19.4 19.4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="9.7" cy="9.7" r="9.7" fill="#a4231e"/>
                    <path d="M13.5 12.15c-.48-.4-1.08-.85-1.62-.54-.38.22-.62.66-.96.62-.72-.1-1.56-.72-2.22-1.38-.66-.66-1.28-1.5-1.38-2.22-.04-.34.4-.58.62-.96.31-.54-.14-1.14-.54-1.62-.42-.5-.94-.92-1.52-.54-.68.44-1.14 1.24-1.02 2.1.18 1.34 1.16 2.86 2.38 4.08 1.22 1.22 2.74 2.2 4.08 2.38.86.12 1.66-.34 2.1-1.02.38-.58-.04-1.1-.54-1.52z" fill="#ffffff"/>
                </svg>
                <span>{{ $s2Hotline }}</span>
            </a>
        </div>

        {{-- Right Overview Column (PDF x = 916.07..1299.05, rel_y = 322.73..582.41) --}}
        <div class="s2-overview">
            <p class="s2-overview__eyebrow">{{ $s2OverviewEyebrow }}</p>
            <h3 class="s2-overview__heading">
                <span>{{ $s2OverviewTitle1 }}</span>
                <span>{{ $s2OverviewTitle2 }}</span>
            </h3>

            <div class="s2-overview__blocks">
                <article class="s2-overview__block s2-overview__block--a">
                    <p class="s2-overview__tower-meta">{{ $s2TaSubtitle }}</p>
                    <h4 class="s2-overview__tower-title">{{ $s2TaTitle }}</h4>
                    <p class="s2-overview__tower-desc">{{ $s2TaDesc }}</p>
                </article>

                <article class="s2-overview__block s2-overview__block--b">
                    <p class="s2-overview__tower-meta">{{ $s2TbSubtitle }}</p>
                    <h4 class="s2-overview__tower-title">{{ $s2TbTitle }}</h4>
                    <p class="s2-overview__tower-desc">{{ $s2TbDesc }}</p>
                </article>
            </div>
        </div>

        {{-- Twin Towers Cutout (PDF rect x=-272.43..1303.58, rel_y=230.36..900) + Tower Pin Badges --}}
        <div class="s2-building">
            <div class="s2-pin s2-pin--b s2-tower--b" aria-label="{{ $s2PinBLabel }}">
                <span class="s2-pin__label">{{ $s2PinBLabel }}</span>
                <span class="s2-pin__chevron" aria-hidden="true">
                    <svg viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="s2ChevGradB" x1="18" y1="2" x2="18" y2="28" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.28"/>
                                <stop offset="55%" stop-color="#fffce8" stop-opacity="0.82"/>
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.98"/>
                            </linearGradient>
                        </defs>
                        <path d="M2 2L18 19L34 2V11L18 28L2 11V2Z" fill="url(#s2ChevGradB)"/>
                    </svg>
                </span>
            </div>

            <div class="s2-pin s2-pin--a s2-tower--a" aria-label="{{ $s2PinALabel }}">
                <span class="s2-pin__label">{{ $s2PinALabel }}</span>
                <span class="s2-pin__chevron" aria-hidden="true">
                    <svg viewBox="0 0 36 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="s2ChevGradA" x1="18" y1="2" x2="18" y2="28" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.28"/>
                                <stop offset="55%" stop-color="#fffce8" stop-opacity="0.82"/>
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.98"/>
                            </linearGradient>
                        </defs>
                        <path d="M2 2L18 19L34 2V11L18 28L2 11V2Z" fill="url(#s2ChevGradA)"/>
                    </svg>
                </span>
            </div>

            <div class="s2-building__reveal">
                <picture>
                    @if (!empty($s2BuildingMobile))
                        <source media="(max-width: 768px)" srcset="{{ $s2BuildingMobile }}" />
                    @endif
                    <source srcset="{{ $s2Building1x }} 1576w, {{ $s2Building2x }} 3152w" sizes="(max-width: 768px) 100vw, 80vw" type="image/webp" />
                    <img
                        src="{{ $s2Building1x }}"
                        alt="{{ $s2OverviewTitle1 }} {{ $s2OverviewTitle2 }}"
                        class="s2-building__img"
                        width="1576"
                        height="670"
                        loading="lazy"
                        decoding="async"
                    />
                </picture>
            </div>
        </div>

        {{-- Disclaimer góc dưới trái (PDF x = 28.51, rel_y = 875.82) --}}
        <p class="s2-disclaimer">{{ $s2Disclaimer }}</p>
    </div>
</section>
