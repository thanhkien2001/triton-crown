<!-- Section 5: 4 Lý Do Nên Sở Hữu Phú Mỹ Hưng Triton Crown (Option 2: LANDING PAGE op2.pdf p1 y 3009.19–4245.8, 1440×1236.6) -->
@php
    // Helper đọc ảnh từ Theme Options / giá trị thô, fallback về ảnh trong assets và làm sạch URL
    $cleanRawImgUrl = function (?string $raw, string $fallbackAsset = ''): string {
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

    $resolveLdpImg = function (string $optionKey, string $fallbackAsset) use ($cleanRawImgUrl): string {
        return $cleanRawImgUrl(theme_option($optionKey), $fallbackAsset);
    };

    // 1. Tiêu đề "4 LÝ DO nên sở hữu PHÚ MỸ HƯNG TRITON CROWN ngay hôm nay" & nút CTA
    $s5BigNum  = theme_option('ldp_s5_big_num') ?: '4';
    $s5Hl1     = theme_option('ldp_s5_hl_1') ?: 'LÝ DO';
    $s5Hl1Sub  = theme_option('ldp_s5_hl_1_sub') ?: 'nên sở hữu';
    $s5Hl2     = theme_option('ldp_s5_hl_2') ?: 'PHÚ MỸ HƯNG';
    $s5Hl3     = theme_option('ldp_s5_hl_3') ?: 'TRITON CROWN';
    $s5Hl4     = theme_option('ldp_s5_hl_4') ?: 'ngay hôm nay';
    $s5CtaText = theme_option('ldp_s5_cta_text') ?: 'NHẬN TƯ VẤN & BÁO GIÁ';
    $s5CtaLink = theme_option('ldp_s5_cta_link') ?: '#popup-bao-gia';
    if ($s5CtaLink === '#section-footer') {
        $s5CtaLink = '#popup-bao-gia';
    }

    // 2. Danh sách 4 Lý Do (hỗ trợ cả Repeater động và 4 trường cố định 1..4)
    $s5Reasons = [];
    $s5RepeaterRaw = theme_option('ldp_s5_slides_repeater');
    if (!empty($s5RepeaterRaw)) {
        $decoded = is_array($s5RepeaterRaw) ? $s5RepeaterRaw : json_decode($s5RepeaterRaw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $idx => $row) {
                if (!is_array($row)) {
                    continue;
                }
                $item = [];
                foreach ($row as $field) {
                    if (is_array($field) && isset($field['key'])) {
                        $item[$field['key']] = $field['value'] ?? '';
                    }
                }
                if (!empty($item['image']) || !empty($item['image_mobile']) || !empty($item['desc'])) {
                    $img1x      = $cleanRawImgUrl($item['image'] ?? '');
                    $imgMobile  = $cleanRawImgUrl($item['image_mobile'] ?? '');
                    $desktopImg = $img1x ?: $imgMobile;
                    $s5Reasons[] = [
                        'num'        => !empty($item['num']) ? $item['num'] : str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                        'img_1x'     => $desktopImg,
                        'img_2x'     => $desktopImg,
                        'img_mobile' => $imgMobile,
                        'alt'        => $item['desc'] ?? 'Triton Crown',
                        'desc'       => $item['desc'] ?? '',
                    ];
                }
            }
        }
    }

    if (empty($s5Reasons)) {
        $s5Reasons = [
            [
                'num'        => theme_option('ldp_s5_slide1_num') ?: '01',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide1_img', 'themes/ripple/images/landing/sec5-reason-1.webp'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide1_img_2x', 'themes/ripple/images/landing/sec5-reason-1-2x.webp'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide1_img_mobile', ''),
                'alt'        => 'Quỹ đất khan hiếm trung tâm Phú Mỹ Hưng',
                'desc'       => theme_option('ldp_s5_slide1_desc') ?: 'Quỹ đất khan hiếm – Quỹ đất trung tâm Phú Mỹ Hưng chỉ còn dưới 10%, 297 căn hộ Phú Mỹ Hưng Triton Crown là bộ sưu tập căn hộ hạng sang phiên bản giới hạn.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide2_num') ?: '02',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide2_img', 'themes/ripple/images/landing/sec5-reason-3.webp'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide2_img_2x', 'themes/ripple/images/landing/sec5-reason-3-2x.webp'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide2_img_mobile', ''),
                'alt'        => 'Tâm điểm Hồ Bán Nguyệt - 4 mặt tiền đường lớn',
                'desc'       => theme_option('ldp_s5_slide2_desc') ?: 'Tâm điểm Hồ Bán Nguyệt – Tọa lạc tại vị trí kim cương với 4 mặt tiền đường lớn ngay trái tim khu đô thị Phú Mỹ Hưng 2.0, kế cận Cầu Ánh Sao và Crescent Mall.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide3_num') ?: '03',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide3_img', 'themes/ripple/images/landing/sec5-reason-2.webp'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide3_img_2x', 'themes/ripple/images/landing/sec5-reason-2-2x.webp'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide3_img_mobile', ''),
                'alt'        => 'Tiện ích nghỉ dưỡng đặc quyền & chỗ đỗ ô tô định danh vượt tỷ lệ 1:1',
                'desc'       => theme_option('ldp_s5_slide3_desc') ?: 'Tiện ích nghỉ dưỡng đặc quyền – Hơn 1.200m² tiện ích chuẩn Luxury châu Âu cùng chỗ đỗ ô tô định danh vượt tỷ lệ 1:1 dành riêng cho cộng đồng chủ nhân tinh hoa.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide4_num') ?: '04',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide4_img', 'themes/ripple/images/landing/sec5-reason-4.webp'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide4_img_2x', 'themes/ripple/images/landing/sec5-reason-4-2x.webp'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide4_img_mobile', ''),
                'alt'        => 'Sảnh đón sang trọng đẳng cấp quốc tế',
                'desc'       => theme_option('ldp_s5_slide4_desc') ?: 'Bảo chứng bởi uy tín Phú Mỹ Hưng – Hơn 30 năm kiến tạo khu đô thị kiểu mẫu đầu tiên tại Việt Nam, hợp tác cùng đội ngũ tư vấn kiến trúc và nội thất danh tiếng quốc tế.',
            ],
        ];
    }

    $featuredReason = $s5Reasons[0] ?? [];
    $s5TotalStr     = str_pad((string) count($s5Reasons), 2, '0', STR_PAD_LEFT);
@endphp

<section class="s5-reasons" id="amenities">
    <div
        class="s5-reasons__container"
        id="s5-reasons-slider"
        data-reasons="{{ json_encode($s5Reasons, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
    >
        {{-- Cột trái trên: Số 4 lớn + Tiêu đề 4 dòng + Nút Đăng ký rộng 483px --}}
        <div class="s5-left js-reveal">
            <div class="s5-headline">
                <span class="s5-headline__big4" aria-hidden="true">{{ $s5BigNum }}</span>
                <h2 class="s5-headline__title">
                    <span class="s5-headline__row1">
                        <span class="s5-headline__grad">{{ $s5Hl1 }}</span>
                        <span class="s5-headline__small">{{ $s5Hl1Sub }}</span>
                    </span>
                    <span class="s5-headline__grad s5-headline__grad--deep s5-headline__row2">{{ $s5Hl2 }}</span>
                    <span class="s5-headline__grad s5-headline__grad--deep s5-headline__row3">{{ $s5Hl3 }}</span>
                    <span class="s5-headline__small s5-headline__row4">{{ $s5Hl4 }}</span>
                </h2>
            </div>

            <a
                href="{{ $s5CtaLink }}"
                class="s5-cta-btn"
                data-open-quote-popup="true"
                aria-label="{{ $s5CtaText }}"
            >
                <span>{{ $s5CtaText }}</span>
            </a>
        </div>

        {{-- Cột phải trên: Ảnh nổi bật 01 + mô tả + nút điều hướng < > --}}
        @if (!empty($featuredReason))
            <div class="s5-slider js-reveal" style="transition-delay: 0.15s;">
                <div class="s5-slider__viewport" id="s5-featured-stage">
                    <picture id="s5-featured-picture">
                        <source
                            id="s5-featured-src-mobile"
                            media="(max-width: 768px)"
                            srcset="{{ $featuredReason['img_mobile'] ?: $featuredReason['img_1x'] }}"
                        />
                        <source
                            id="s5-featured-src-desktop"
                            srcset="{{ $featuredReason['img_1x'] }} 1x, {{ $featuredReason['img_2x'] }} 2x"
                        />
                        <img
                            id="s5-featured-img"
                            src="{{ $featuredReason['img_1x'] }}"
                            alt="{{ $featuredReason['alt'] }}"
                            class="s5-slider__img"
                            width="675"
                            height="380"
                            loading="lazy"
                            decoding="async"
                        />
                    </picture>
                </div>

                <div class="s5-slider__caption">
                    <span class="s5-slider__num" id="s5-slider-num">{{ $featuredReason['num'] }}</span>
                    <p class="s5-slider__desc" id="s5-slider-desc">{{ $featuredReason['desc'] }}</p>
                </div>

                <div class="s5-slider__nav">
                    <div class="s5-slider__arrows">
                        <button
                            type="button"
                            class="s5-slider__btn s5-slider__btn--prev"
                            id="s5-slider-prev"
                            aria-label="Lý do trước"
                        >
                            <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <circle cx="18" cy="18" r="17" stroke="#751111" stroke-width="1"/>
                                <path d="M21.9 26.5L12.4 17.55L21.9 8.55" stroke="#751111" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button
                            type="button"
                            class="s5-slider__btn s5-slider__btn--next"
                            id="s5-slider-next"
                            aria-label="Lý do tiếp theo"
                        >
                            <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <circle cx="18" cy="18" r="17" stroke="#751111" stroke-width="1"/>
                                <path d="M14.1 9.45L23.6 18.45L14.1 27.45" stroke="#751111" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    <span class="s5-slider__counter" id="s5-slider-counter" aria-live="polite">{{ $featuredReason['num'] ?? '01' }} / {{ $s5TotalStr }}</span>
                </div>
            </div>
        @endif

        {{-- Hàng 4 thumbnail lý do 01 -> 04 (chỉ hiển thị ảnh con + số, click để đổi hình & nội dung lớn phía trên) --}}
        @if (!empty($s5Reasons))
            <div class="s5-cards" id="s5-bottom-cards">
                @foreach ($s5Reasons as $cardIdx => $card)
                    <article
                        class="s5-card js-reveal{{ $cardIdx === 0 ? ' is-active' : '' }}"
                        data-reason-index="{{ $cardIdx }}"
                        style="transition-delay: {{ 0.18 + ($cardIdx * 0.08) }}s;"
                        tabindex="0"
                        role="button"
                        aria-current="{{ $cardIdx === 0 ? 'true' : 'false' }}"
                        aria-label="Xem lý do {{ $card['num'] }}"
                    >
                        <div class="s5-card__media">
                            <picture>
                                <source
                                    media="(max-width: 768px)"
                                    srcset="{{ $card['img_mobile'] ?: $card['img_1x'] }}"
                                />
                                <source
                                    srcset="{{ $card['img_1x'] }} 1x, {{ $card['img_2x'] }} 2x"
                                />
                                <img
                                    src="{{ $card['img_1x'] }}"
                                    alt="{{ $card['alt'] }}"
                                    class="s5-card__img"
                                    width="386"
                                    height="220"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>
                        </div>
                        <div class="s5-card__body">
                            <span class="s5-card__num">{{ $card['num'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
