<!-- Section 12: Bàn Giao Tiêu Chuẩn Luxury Châu Âu (design: PDF y 11266.00–12166.00, 1440×900) -->
@php
    // Helper chuẩn hóa URL ảnh (hỗ trợ Media URL, đường dẫn tương đối, ngrok/local IP)
    $cleanLdpImgUrl = function (?string $raw, string $fallbackAsset = ''): string {
        if (!empty($raw) && $raw != '0' && $raw != 'null') {
            if (filter_var($raw, FILTER_VALIDATE_URL) || str_starts_with($raw, '/') || str_contains($raw, 'storage/') || str_contains($raw, 'themes/')) {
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

    // 1. Tiêu đề chính Section 12
    $s12Title = theme_option('ldp_s12_title') ?: 'BÀN GIAO TIÊU CHUẨN LUXURY CHÂU ÂU';

    // 2. Đọc danh sách Slide nội thất bàn giao động (Repeater — không giới hạn số lượng hình)
    $s12Slides = [];
    $s12RepeaterRaw = theme_option('ldp_s12_slides');
    if (!empty($s12RepeaterRaw)) {
        $decoded = is_array($s12RepeaterRaw) ? $s12RepeaterRaw : json_decode($s12RepeaterRaw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $item = [];
                foreach ($row as $field) {
                    if (is_array($field) && isset($field['key'])) {
                        $item[$field['key']] = $field['value'] ?? '';
                    }
                }
                $imgUrl = $cleanLdpImgUrl($item['image'] ?? '');
                $imgMobileUrl = $cleanLdpImgUrl($item['image_mobile'] ?? '');
                if (!empty($imgUrl) || !empty($imgMobileUrl)) {
                    $primaryImg = $imgUrl ?: $imgMobileUrl;
                    $img2xUrl = !empty($item['image_2x']) ? $cleanLdpImgUrl($item['image_2x']) : $primaryImg;
                    $s12Slides[] = [
                        'brand'        => !empty($item['brand']) ? $item['brand'] : 'LUXURY EUROPEAN STANDARD',
                        'desc'         => $item['desc'] ?? '',
                        'image'        => $primaryImg,
                        'image_2x'     => $img2xUrl,
                        'image_mobile' => $imgMobileUrl,
                    ];
                }
            }
        }
    }

    // Mặc định nếu chưa nhập dữ liệu trong Theme Options Repeater
    if (empty($s12Slides)) {
        $s12Slides = [
            [
                'brand'        => 'GIANT',
                'desc'         => 'Sàn gỗ sồi nhập khẩu Ý, lát xương cá ở phòng ngủ',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-1.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-1-2x.webp'),
                'image_mobile' => '',
            ],
            [
                'brand'        => 'FLORIM / MARAZZI',
                'desc'         => 'Đá Porcelain khổ lớn nhập khẩu châu Âu tại phòng khách và khu vực bếp',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-2.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-2-2x.webp'),
                'image_mobile' => '',
            ],
            [
                'brand'        => 'GESSI / VILLEROY & BOCH',
                'desc'         => 'Thiết bị vệ sinh và phụ kiện phòng tắm mạ PVD cao cấp nhập khẩu từ Ý & Đức',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-3.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s12-slide-3-2x.webp'),
                'image_mobile' => '',
            ],
        ];
    }

    $s12Total = count($s12Slides);
    $s12NextIdx = $s12Total > 1 ? 1 : 0;
@endphp

<section
    class="s12-handover"
    id="section-luxury-handover"
    data-slides="{{ json_encode($s12Slides, JSON_UNESCAPED_UNICODE) }}"
>
    <div class="s12-handover__container">
        <!-- Tiêu đề chính căn giữa phía trên -->
        <header class="s12-handover__header js-reveal">
            <h2 class="s12-handover__title">{{ $s12Title }}</h2>
        </header>

        <!-- Khung ảnh chính bên trái (818×481 trong PDF) -->
        <div class="s12-handover__main-frame js-reveal" style="transition-delay: 0.1s;">
            <div class="s12-handover__main-stage" id="s12-main-stage">
                @foreach ($s12Slides as $idx => $slide)
                    <div
                        class="s12-handover__main-slide{{ $idx === 0 ? ' is-active' : '' }}"
                        data-slide-index="{{ $idx }}"
                    >
                        <picture>
                            @if (!empty($slide['image_mobile']))
                                <source media="(max-width: 768px)" srcset="{{ $slide['image_mobile'] }}" />
                            @endif
                            <source
                                srcset="{{ $slide['image'] }} 1x, {{ $slide['image_2x'] }} 2x"
                                type="image/webp"
                            />
                            <img
                                src="{{ $slide['image'] }}"
                                alt="{{ $slide['brand'] }} - {{ $slide['desc'] }}"
                                class="s12-handover__main-img"
                                loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                            />
                        </picture>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Khung ảnh preview kế tiếp bên phải (361×221 trong PDF) -->
        <div
            class="s12-handover__preview-frame js-reveal"
            id="s12-preview-frame"
            style="transition-delay: 0.18s;"
            role="button"
            tabindex="0"
            aria-label="Xem hình bàn giao kế tiếp"
        >
            <div class="s12-handover__preview-stage" id="s12-preview-stage">
                @foreach ($s12Slides as $idx => $slide)
                    <div
                        class="s12-handover__preview-slide{{ $idx === $s12NextIdx ? ' is-active' : '' }}"
                        data-slide-index="{{ $idx }}"
                    >
                        <picture>
                            @if (!empty($slide['image_mobile']))
                                <source media="(max-width: 768px)" srcset="{{ $slide['image_mobile'] }}" />
                            @endif
                            <source
                                srcset="{{ $slide['image'] }} 1x, {{ $slide['image_2x'] }} 2x"
                                type="image/webp"
                            />
                            <img
                                src="{{ $slide['image'] }}"
                                alt="{{ $slide['brand'] }}"
                                class="s12-handover__preview-img"
                                loading="lazy"
                                decoding="async"
                            />
                        </picture>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cụm nút điều hướng Prev / Next (vòng tròn trắng 36×36) -->
        <div class="s12-handover__nav js-reveal" style="transition-delay: 0.24s;">
            <button
                type="button"
                class="s12-handover__nav-btn s12-handover__nav-btn--prev"
                id="s12-prev-btn"
                aria-label="Hình trước"
            >
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="18" cy="18" r="17" stroke="#ffffff" stroke-width="1.2"/>
                    <path d="M21.9 26.5L12.4 17.55L21.9 8.55" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <button
                type="button"
                class="s12-handover__nav-btn s12-handover__nav-btn--next"
                id="s12-next-btn"
                aria-label="Hình tiếp theo"
            >
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="18" cy="18" r="17" stroke="#ffffff" stroke-width="1.2"/>
                    <path d="M14.1 9.45L23.6 18.45L14.1 27.45" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <!-- Thương hiệu & Mô tả vật liệu bàn giao đang chọn -->
        <div class="s12-handover__caption js-reveal" style="transition-delay: 0.3s;">
            <h3 class="s12-handover__brand" id="s12-active-brand">
                {{ $s12Slides[0]['brand'] ?? '' }}
            </h3>
            <p class="s12-handover__desc" id="s12-active-desc">
                {{ $s12Slides[0]['desc'] ?? '' }}
            </p>
        </div>
    </div>
</section>
