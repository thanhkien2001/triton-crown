<!-- Section 6: Vị Trí Tâm Điểm Hồ Bán Nguyệt — Bản Đồ Quy Hoạch 3D & GSAP ScrollTrigger (design: PDF y 5709.2–6609.2) -->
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

    // 1. Đọc lớp ảnh Bản đồ 3D & nhãn đường từ Theme Options (mặc định dùng vector SVG sắc nét cho nhãn đường)
    $hasCustomRoad = function (string $optionKey): bool {
        $raw = theme_option($optionKey);
        return !empty($raw) && $raw != '0' && $raw != 'null';
    };

    $s6MapBase       = $resolveLdpImg('ldp_s6_map_base', 'themes/ripple/images/landing/map/vitri.webp');
    $s6MapBaseMobile = $resolveLdpImg('ldp_s6_map_base_mobile', '');
    $s6MapPin        = $resolveLdpImg('ldp_s6_map_pin', 'themes/ripple/images/landing/map/vitri-icon.png');
    $s6Roads   = [
        [
            'optionKey'    => 'ldp_s6_road_tranvantra',
            'customImg'    => $hasCustomRoad('ldp_s6_road_tranvantra') ? $resolveLdpImg('ldp_s6_road_tranvantra', 'themes/ripple/images/landing/map/duongtranvantra.png') : null,
            'wrapClass'    => 'tc-location__road-wrap--tranvantra',
            'translate'    => 'translate(1565.52 996.29)',
            'animId'       => 'tc-road-tranvantra',
            'imgId'        => 'tranvantra',
            'imgW'         => 298,
            'imgH'         => 143,
            'imgTransform' => null,
            'pill'         => [93, -3, 264, 38],
            'linePath'     => 'M 93 16 H 17 Q 3 16 3 30 V 139',
            'dot'          => [3, 139],
            'textX'        => 225,
            'textY'        => 23.4,
            'label'        => 'ĐƯỜNG TRẦN VĂN TRÀ',
        ],
        [
            'optionKey'    => 'ldp_s6_road_lutherking',
            'customImg'    => $hasCustomRoad('ldp_s6_road_lutherking') ? $resolveLdpImg('ldp_s6_road_lutherking', 'themes/ripple/images/landing/map/duonglutherking.png') : null,
            'wrapClass'    => 'tc-location__road-wrap--lutherking',
            'translate'    => 'translate(1101.19 968.29)',
            'animId'       => 'tc-road-lutherking',
            'imgId'        => 'lutherking',
            'imgW'         => 313,
            'imgH'         => 171,
            'imgTransform' => null,
            'pill'         => [-43, -3, 248, 38],
            'linePath'     => 'M 205 16 H 295 Q 309 16 309 30 V 167',
            'dot'          => [309, 167],
            'textX'        => 81,
            'textY'        => 23.4,
            'label'        => 'ĐƯỜNG LUTHER KING',
        ],
        [
            'optionKey'    => 'ldp_s6_road_nguyenkhacvien',
            'customImg'    => $hasCustomRoad('ldp_s6_road_nguyenkhacvien') ? $resolveLdpImg('ldp_s6_road_nguyenkhacvien', 'themes/ripple/images/landing/map/duongnguyenkhacvien.png') : null,
            'wrapClass'    => 'tc-location__road-wrap--nguyenkhacvien',
            'translate'    => 'translate(1516.12 591.79)',
            'animId'       => 'tc-road-nguyenkhacvien',
            'imgId'        => 'nguyenkhacvien',
            'imgW'         => 250,
            'imgH'         => 462,
            'imgTransform' => null,
            'pill'         => [-37, -3, 314, 38],
            'linePath'     => 'M 120 35 V 458',
            'dot'          => [120, 458],
            'textX'        => 120,
            'textY'        => 23.4,
            'label'        => 'ĐƯỜNG NGUYỄN KHẮC VIỆN',
        ],
        [
            'optionKey'    => 'ldp_s6_road_phamthieu',
            'customImg'    => $hasCustomRoad('ldp_s6_road_phamthieu') ? $resolveLdpImg('ldp_s6_road_phamthieu', 'themes/ripple/images/landing/map/duongphamthieu.png') : null,
            'wrapClass'    => 'tc-location__road-wrap--phamthieu',
            'translate'    => 'translate(1235.48 394.93)',
            'animId'       => 'tc-road-phamthieu',
            'imgId'        => 'phamthieu',
            'imgW'         => 198,
            'imgH'         => 663,
            'imgTransform' => 'scale(1 1.02)',
            'pill'         => [-22, -3, 242, 38],
            'linePath'     => 'M 99 35 V 672',
            'dot'          => [99, 672],
            'textX'        => 99,
            'textY'        => 23.4,
            'label'        => 'ĐƯỜNG PHẠM THIỀU',
        ],
    ];

    // 2. Đọc tiêu đề & 2 nút CTA từ Theme Options
    $s6TitleLine1 = theme_option('ldp_s6_title_line1') ?: 'TÂM ĐIỂM HỒ BÁN NGUYỆT';
    $s6TitleLine2 = theme_option('ldp_s6_title_line2') ?: 'TRÁI TIM PHÚ MỸ HƯNG 2.0';
    $s6Hotline    = theme_option('ldp_s6_hotline') ?: (theme_option('ldp_hotline') ?: '0123456789');
    $s6BtnText    = theme_option('ldp_s6_btn_text') ?: 'ĐĂNG KÝ TƯ VẤN';
    $s6BtnLink    = theme_option('ldp_s6_btn_link') ?: '#section-lead-form-2';
@endphp

<section class="tc-section tc-location" id="vi-tri">
    <div class="tc-location__stage">
        <!-- CỤM TIÊU ĐỀ & 2 NÚT CTA CĂN GIỮA PHÍA TRÊN BẢN ĐỒ (Chuẩn thiết kế Frame 6) -->
        <div class="tc-location__content">
            <h2 class="tc-section-title tc-location__title">
                <span class="tc-location__title-line">{{ $s6TitleLine1 }}</span>
                <span class="tc-location__title-line">{{ $s6TitleLine2 }}</span>
            </h2>

            <div class="tc-location__cta">
                <a
                    href="tel:{{ preg_replace('/[^0-9+]/', '', $s6Hotline) }}"
                    class="tc-location__btn tc-location__btn--hotline"
                    aria-label="Gọi hotline tư vấn: {{ $s6Hotline }}"
                >
                    <svg class="tc-location__btn-icon" viewBox="0 0 19.4 19.4" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="9.7" cy="9.7" r="9.7" fill="#ffffff"/>
                        <path d="M13.5 12.15c-.48-.4-1.08-.85-1.62-.54-.38.22-.62.66-.96.62-.72-.1-1.56-.72-2.22-1.38-.66-.66-1.28-1.5-1.38-2.22-.04-.34.4-.58.62-.96.31-.54-.14-1.14-.54-1.62-.42-.5-.94-.92-1.52-.54-.68.44-1.14 1.24-1.02 2.1.18 1.34 1.16 2.86 2.38 4.08 1.22 1.22 2.74 2.2 4.08 2.38.86.12 1.66-.34 2.1-1.02.38-.58-.04-1.1-.54-1.52z" fill="#c84c1d"/>
                    </svg>
                    <span>{{ $s6Hotline }}</span>
                </a>

                <a
                    href="{{ $s6BtnLink }}"
                    class="tc-location__btn tc-location__btn--register"
                    data-open-quote-popup="true"
                    aria-label="{{ $s6BtnText }}"
                >
                    <span>{{ $s6BtnText }}</span>
                </a>
            </div>
        </div>

        <!-- BẢN ĐỒ QUY HOẠCH MASTER VỊ TRÍ 3D -->
        <div class="tc-location__map-box">
            <div class="tc-location__map-wrap">
                <div class="tc-location__map-canvas">
                    <svg
                        class="tc-location__svg"
                        id="tc-location-svg"
                        viewBox="0 374 2560 1066"
                        preserveAspectRatio="none"
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                    >
                        <defs>
                            <linearGradient id="tc-circle-gold-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#FFD700" stop-opacity="1" />
                                <stop offset="50%" stop-color="#D4AF37" stop-opacity="0.9" />
                                <stop offset="100%" stop-color="#B38615" stop-opacity="0.6" />
                            </linearGradient>
                            <linearGradient id="tc-road-pill-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#d69d57" />
                                <stop offset="25%" stop-color="#e1b379" />
                                <stop offset="50%" stop-color="#f0d2ac" />
                                <stop offset="75%" stop-color="#e1b379" />
                                <stop offset="100%" stop-color="#d69d57" />
                            </linearGradient>
                            <clipPath id="tc-location-circle-clip">
                                <circle id="tc-location-circle" cx="1280" cy="907" r="0" />
                            </clipPath>
                        </defs>

                        <!-- Lớp 1: Bức tranh phối cảnh toàn khu 3D (Được hé lộ qua vòng tròn mở rộng) -->
                        <image
                            id="tc-location-map"
                            class="tc-location__map-img"
                            width="2560"
                            height="1440"
                            data-desktop-href="{{ $s6MapBase }}"
                            @if (!empty($s6MapBaseMobile)) data-mobile-href="{{ $s6MapBaseMobile }}" @endif
                            href="{{ $s6MapBase }}"
                            xlink:href="{{ $s6MapBase }}"
                            clip-path="url(#tc-location-circle-clip)"
                        />

                        <!-- Vòng tròn viền hào quang vàng nở bung cùng clipPath -->
                        <circle
                            id="tc-location-circle-ring"
                            cx="1280"
                            cy="907"
                            r="0"
                            fill="none"
                            stroke="url(#tc-circle-gold-grad)"
                            stroke-width="6"
                            opacity="0.9"
                            pointer-events="none"
                        />

                        <!-- Lớp 2: Biểu tượng mô hình 3D Triton Crown kèm biển tên nhận diện -->
                        <g class="tc-location__pin-wrap" transform="translate(1320.96 877.17)">
                            <g id="tc-location-pin" class="tc-location__pin-anim">
                                <image
                                    id="icon-map"
                                    class="tc-location__icon-img"
                                    width="768"
                                    height="763"
                                    transform="scale(.43 .37)"
                                    href="{{ $s6MapPin }}"
                                    xlink:href="{{ $s6MapPin }}"
                                />
                            </g>
                        </g>

                        <!-- Lớp 4-7: 4 Tuyến đường (Vector SVG sắc nét mặc định, fallback ảnh nếu cài trong Theme Options) -->
                        @foreach ($s6Roads as $road)
                            <g class="tc-location__road-wrap {{ $road['wrapClass'] }}" transform="{{ $road['translate'] }}">
                                <g id="{{ $road['animId'] }}" class="tc-location__road-anim">
                                    @if ($road['customImg'])
                                        <image
                                            id="{{ $road['imgId'] }}"
                                            width="{{ $road['imgW'] }}"
                                            height="{{ $road['imgH'] }}"
                                            @if ($road['imgTransform']) transform="{{ $road['imgTransform'] }}" @endif
                                            href="{{ $road['customImg'] }}"
                                            xlink:href="{{ $road['customImg'] }}"
                                        />
                                    @else
                                        <g class="tc-location__road-shape">
                                            <path class="tc-location__road-line" d="{{ $road['linePath'] }}" />
                                            <circle class="tc-location__road-dot" cx="{{ $road['dot'][0] }}" cy="{{ $road['dot'][1] }}" r="4.5" />
                                            <rect
                                                class="tc-location__road-pill"
                                                x="{{ $road['pill'][0] }}"
                                                y="{{ $road['pill'][1] }}"
                                                width="{{ $road['pill'][2] }}"
                                                height="{{ $road['pill'][3] }}"
                                                rx="{{ $road['pill'][3] / 2 }}"
                                                ry="{{ $road['pill'][3] / 2 }}"
                                                fill="url(#tc-road-pill-grad)"
                                            />
                                        </g>
                                        <text
                                            class="tc-location__road-text"
                                            x="{{ $road['textX'] }}"
                                            y="{{ $road['textY'] }}"
                                            font-family="CDA Independence Deck, sans-serif"
                                            font-weight="600"
                                            font-size="20.5"
                                        >{{ $road['label'] }}</text>
                                    @endif
                                </g>
                            </g>
                        @endforeach
                    </svg>
                </div>
            </div>

            <!-- Nút zoom in / zoom out tiện lợi trên mobile -->
            <div class="tc-location__map-controls" aria-label="Map zoom controls">
                <button type="button" class="tc-location__zoom-btn tc-location__zoom-btn--in" aria-label="Zoom in" title="Phóng to">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <button type="button" class="tc-location__zoom-btn tc-location__zoom-btn--out" aria-label="Zoom out" title="Thu nhỏ">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <button type="button" class="tc-location__zoom-btn tc-location__zoom-btn--reset" aria-label="Reset view" title="Vị trí tâm">
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                    </svg>
                </button>
            </div>

            <!-- Toast thông báo khi chạm 1 ngón tay -->
            <div class="tc-location__map-two-finger-toast" aria-hidden="true">
                <span>Dùng 2 ngón tay để di chuyển &amp; zoom</span>
            </div>

            <!-- Huy hiệu hướng dẫn vuốt khám phá trên Mobile -->
            <div class="tc-location__map-hint" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="5 9 2 12 5 15"></polyline>
                    <polyline points="9 5 12 2 15 5"></polyline>
                    <polyline points="15 19 12 22 9 19"></polyline>
                    <polyline points="19 9 22 12 19 15"></polyline>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <line x1="12" y1="2" x2="12" y2="22"></line>
                </svg>
                <span>Dùng 2 ngón tay để di chuyển &amp; zoom</span>
            </div>
        </div>
    </div>
</section>
