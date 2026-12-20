<!-- Section 11: Đặc Quyền Tôn Vinh Vị Thế — Hơn 1.200m2 Tiện Ích 5* Chuẩn Resort Living (design: PDF y 10366.00–11266.00, 1440×900) -->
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

    // 1. Tiêu đề chính Section 11
    $s11TitleLine1 = theme_option('ldp_s11_title_line1') ?: 'ĐẶC QUYỀN TÔN VINH VỊ THẾ';
    $s11TitleLine2 = theme_option('ldp_s11_title_line2') ?: 'HƠN 1.200M2 TIỆN ÍCH 5* CHUẨN RESORT LIVING';

    // 2. Đọc danh sách Slide tiện ích động (Repeater — không giới hạn số lượng hình)
    $s11Slides = [];
    $s11RepeaterRaw = theme_option('ldp_s11_slides');
    if (!empty($s11RepeaterRaw)) {
        $decoded = is_array($s11RepeaterRaw) ? $s11RepeaterRaw : json_decode($s11RepeaterRaw, true);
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
                $img2xUrl = $cleanLdpImgUrl($item['image_2x'] ?? '');
                $imgMobileUrl = $cleanLdpImgUrl($item['image_mobile'] ?? '');
                if (!empty($imgUrl) || !empty($imgMobileUrl)) {
                    $primaryImg = $imgUrl ?: $imgMobileUrl;
                    $thumbUrl = !empty($item['thumb']) ? $cleanLdpImgUrl($item['thumb']) : $primaryImg;
                    $s11Slides[] = [
                        'title'        => !empty($item['title']) ? $item['title'] : 'TIỆN ÍCH ĐẶC QUYỀN 5* RESORT LIVING',
                        'image'        => $primaryImg,
                        'image_2x'     => $img2xUrl,
                        'image_mobile' => $imgMobileUrl,
                        'thumb'        => $thumbUrl,
                    ];
                }
            }
        }
    }

    // Mặc định nếu chưa nhập dữ liệu trong Theme Options Repeater
    if (empty($s11Slides)) {
        $s11Slides = [
            [
                'title'        => 'HỒ BƠI SANG TRỌNG',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-1.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-1-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-1-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG TIỆC RIÊNG TƯ SANG TRỌNG',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-2.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-2-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-2-thumb.webp'),
            ],
            [
                'title'        => 'THƯ VIỆN & KHÔNG GIAN ĐỌC SÁCH',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-3.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-3-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-3-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG GYM & YOGA TẦM NHÌN CAO',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-4.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-4-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-4-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG YOGA & PILATES',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-5.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-5-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-5-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG XÔNG HƠI ĐÁ MUỐI',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-6.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-6-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-6-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG THAY ĐỒ CHUẨN SPA',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-7.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-7-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-7-thumb.webp'),
            ],
            [
                'title'        => 'SKY LOUNGE ĐA NĂNG',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-8.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-8-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-8-thumb.webp'),
            ],
            [
                'title'        => 'NHÀ HÀNG & BAR',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-9.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-9-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-9-thumb.webp'),
            ],
            [
                'title'        => 'PHÒNG GOLF',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-10.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-10-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-10-thumb.webp'),
            ],
            [
                'title'        => 'SÂN CHƠI TRẺ EM NGOÀI TRỜI',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-11.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-11-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-11-thumb.webp'),
            ],
            [
                'title'        => 'SẢNH VIP RIÊNG TƯ',
                'image'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-12.webp'),
                'image_2x'     => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-12-2x.webp'),
                'image_mobile' => '',
                'thumb'        => $cleanLdpImgUrl('', 'themes/ripple/images/landing/s11-slide-12-thumb.webp'),
            ],
        ];
    }
    $s11IsRingFour = count($s11Slides) === 4;
@endphp

<section class="s11-resort" id="section-resort-amenities">
    <!-- Lớp ảnh nền Full-Bleed chuyển cảnh mượt theo từng slide -->
    <div class="s11-resort__backgrounds" id="s11-bg-stage">
        @foreach ($s11Slides as $idx => $slide)
            <div
                class="s11-resort__bg-item{{ $idx === 0 ? ' is-active' : '' }}"
                data-slide-index="{{ $idx }}"
            >
                <picture>
                    @if (!empty($slide['image_mobile']))
                        <source media="(max-width: 768px)" srcset="{{ $slide['image_mobile'] }}" />
                    @endif
                    @if (!empty($slide['image_2x']))
                        <source
                            srcset="{{ $slide['image'] }} 1920w, {{ $slide['image_2x'] }} 2400w"
                            sizes="100vw"
                            type="image/webp"
                        />
                    @endif
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['title'] }}"
                        class="s11-resort__bg-img"
                        width="1920"
                        height="1080"
                        loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                        decoding="async"
                    />
                </picture>
            </div>
        @endforeach
    </div>

    <!-- Lớp phủ tối trên & dưới đúng chuẩn PDF (y 10363–10776 & y 11010–11273) -->
    <div class="s11-resort__overlay-top" aria-hidden="true"></div>
    <div class="s11-resort__overlay-bottom" aria-hidden="true"></div>

    <!-- Khung nội dung chuẩn 1440×900 -->
    <div class="s11-resort__container">
        <!-- Tiêu đề góc trên bên trái -->
        <header class="s11-resort__header js-reveal">
            <h2 class="s11-resort__title">
                <span class="s11-resort__title-line">{{ $s11TitleLine1 }}</span>
                <span class="s11-resort__title-line">{{ $s11TitleLine2 }}</span>
            </h2>
        </header>

        <!-- Tên tiện ích đang chọn ở góc dưới bên trái -->
        <div class="s11-resort__caption-wrap js-reveal" style="transition-delay: 0.12s;">
            <p class="s11-resort__caption" id="s11-active-caption">
                {{ $s11Slides[0]['title'] ?? '' }}
            </p>
        </div>

        <!-- Cụm Thumbnail Slider góc dưới bên phải (hỗ trợ không giới hạn số lượng slide) -->
        <div class="s11-resort__controls js-reveal" style="transition-delay: 0.2s;">
            <button
                type="button"
                class="s11-resort__nav-btn s11-resort__nav-btn--prev"
                id="s11-prev-btn"
                aria-label="Tiện ích trước"
            >
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="18" cy="18" r="17" stroke="#ffffff" stroke-width="1.2"/>
                    <path d="M21.9 26.5L12.4 17.55L21.9 8.55" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div class="s11-resort__thumbs-viewport" id="s11-thumbs-viewport">
                <div class="s11-resort__thumbs-track{{ $s11IsRingFour ? ' s11-resort__thumbs-track--ring' : '' }}" id="s11-thumbs-track">
                    @foreach ($s11Slides as $idx => $slide)
                        <button
                            type="button"
                            class="s11-resort__thumb{{ $idx === 0 ? ' is-active' : '' }}"
                            data-slide-index="{{ $idx }}"
                            data-title="{{ $slide['title'] }}"
                            aria-label="Xem tiện ích: {{ $slide['title'] }}"
                        >
                            <img
                                src="{{ $slide['thumb'] }}"
                                alt="{{ $slide['title'] }}"
                                width="480"
                                height="272"
                                loading="lazy"
                                decoding="async"
                            />
                        </button>
                    @endforeach
                </div>
            </div>

            <button
                type="button"
                class="s11-resort__nav-btn s11-resort__nav-btn--next"
                id="s11-next-btn"
                aria-label="Tiện ích tiếp theo"
            >
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="18" cy="18" r="17" stroke="#ffffff" stroke-width="1.2"/>
                    <path d="M14.1 9.45L23.6 18.45L14.1 27.45" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
</section>
