<!-- Section 5: 4 Chỉ Số Quy Mô & 4 Lý Do Nên Sở Hữu (design: PDF y 4359.2–5259.2) -->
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

    // Helper tách dòng textarea thành mảng
    $parseLines = function (?string $raw, array $defaultLines): array {
        $lines = [];
        if (!empty($raw)) {
            foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '') {
                    $lines[] = $trimmed;
                }
            }
        }

        return !empty($lines) ? $lines : $defaultLines;
    };

    // 1. Đọc 4 Chỉ số KPI lớn từ Theme Options (Mỗi dòng: Số|Nhãn dòng 1|Nhãn dòng 2)
    $s5KpisRaw = theme_option('ldp_s5_kpis');
    $s5Kpis = [];
    if (!empty($s5KpisRaw)) {
        foreach (preg_split('/\r\n|\r|\n/', $s5KpisRaw) as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $parts = array_map('trim', explode('|', $trimmed));
                $s5Kpis[] = [
                    'num'   => $parts[0] ?? '',
                    'line1' => $parts[1] ?? '',
                    'line2' => $parts[2] ?? '',
                ];
            }
        }
    }
    if (empty($s5Kpis)) {
        $s5Kpis = [
            ['num' => '02',  'line1' => 'TOÀ THÁP',      'line2' => ''],
            ['num' => '297', 'line1' => 'CĂN HỘ',        'line2' => 'TINH TUYỂN'],
            ['num' => '28',  'line1' => 'SẢN PHẨM',      'line2' => 'THƯƠNG MẠI DỊCH VỤ'],
            ['num' => '04',  'line1' => 'NHÀ Ở KẾT HỢP', 'line2' => 'THƯƠNG MẠI DỊCH VỤ'],
        ];
    }

    // 2. Đọc 3 cụm thông số phụ bên trái
    $s5Mini1 = $parseLines(theme_option('ldp_s5_mini_1'), [
        'Vị Trí / Location',
        'Trung Tâm Khu Hồ Bán Nguyệt',
        'The Crescent Lake',
    ]);
    $s5Mini2 = $parseLines(theme_option('ldp_s5_mini_2'), [
        'Mật Độ Xây Dựng',
        'Coverage Ratio (%)',
        '58.35',
    ]);
    $s5Mini3 = $parseLines(theme_option('ldp_s5_mini_3'), [
        'Diện Tích Lô Đất',
        'Site Area (m²)',
        '12,050.00',
    ]);

    // 3. Đọc cụm tiêu đề "4 LÝ DO nên sở hữu PHÚ MỸ HƯNG TRITON CROWN ngay hôm nay" & nút CTA
    $s5BigNum  = theme_option('ldp_s5_big_num') ?: '4';
    $s5Hl1     = theme_option('ldp_s5_hl_1') ?: 'LÝ DO';
    $s5Hl1Sub  = theme_option('ldp_s5_hl_1_sub') ?: 'nên sở hữu';
    $s5Hl2     = theme_option('ldp_s5_hl_2') ?: 'PHÚ MỸ HƯNG';
    $s5Hl3     = theme_option('ldp_s5_hl_3') ?: 'TRITON CROWN';
    $s5Hl4     = theme_option('ldp_s5_hl_4') ?: 'ngay hôm nay';
    $s5CtaText = theme_option('ldp_s5_cta_text') ?: 'ĐĂNG KÝ TƯ VẤN';
    $s5CtaLink = theme_option('ldp_s5_cta_link') ?: '#section-lead-form';

    // 4. Đọc danh sách Slide Lý Do động từ Theme Options Repeater (không giới hạn số lượng slide)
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
                    $img1x = $cleanRawImgUrl($item['image'] ?? '');
                    $imgMobile = $cleanRawImgUrl($item['image_mobile'] ?? '');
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
                'img_1x'     => $resolveLdpImg('ldp_s5_slide1_img', 'themes/ripple/images/landing/sec5-reason-1.jpg'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide1_img_2x', 'themes/ripple/images/landing/sec5-reason-1-2x.jpg'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide1_img_mobile', ''),
                'alt'        => 'Quỹ đất khan hiếm trung tâm Phú Mỹ Hưng',
                'desc'       => theme_option('ldp_s5_slide1_desc') ?: 'Quỹ đất khan hiếm – Quỹ đất trung tâm Phú Mỹ Hưng chỉ còn dưới 10%, 297 căn hộ Phú Mỹ Hưng Triton Crown là bộ sưu tập căn hộ hạng sang phiên bản giới hạn.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide2_num') ?: '02',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide2_img', 'themes/ripple/images/landing/sec5-reason-2.jpg'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide2_img_2x', 'themes/ripple/images/landing/sec5-reason-2-2x.jpg'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide2_img_mobile', ''),
                'alt'        => 'Vị trí tâm điểm Hồ Bán Nguyệt The Crescent Lake',
                'desc'       => theme_option('ldp_s5_slide2_desc') ?: 'Tâm điểm Hồ Bán Nguyệt – Tọa lạc tại vị trí kim cương với 4 mặt tiền đường lớn ngay trái tim khu đô thị Phú Mỹ Hưng 2.0, kế cận Cầu Ánh Sao và Crescent Mall.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide3_num') ?: '03',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide3_img', 'themes/ripple/images/landing/sec5-reason-3.jpg'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide3_img_2x', 'themes/ripple/images/landing/sec5-reason-3-2x.jpg'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide3_img_mobile', ''),
                'alt'        => 'Hệ tiện ích nghỉ dưỡng chuẩn Luxury châu Âu',
                'desc'       => theme_option('ldp_s5_slide3_desc') ?: 'Tiện ích nghỉ dưỡng đặc quyền – Hơn 1.200m² tiện ích chuẩn Luxury châu Âu cùng chỗ đỗ ô tô định danh vượt tỷ lệ 1:1 dành riêng cho cộng đồng chủ nhân tinh hoa.',
            ],
            [
                'num'        => theme_option('ldp_s5_slide4_num') ?: '04',
                'img_1x'     => $resolveLdpImg('ldp_s5_slide4_img', 'themes/ripple/images/landing/sec5-reason-4.jpg'),
                'img_2x'     => $resolveLdpImg('ldp_s5_slide4_img_2x', 'themes/ripple/images/landing/sec5-reason-4-2x.jpg'),
                'img_mobile' => $resolveLdpImg('ldp_s5_slide4_img_mobile', ''),
                'alt'        => 'Bảo chứng uy tín bởi Phú Mỹ Hưng',
                'desc'       => theme_option('ldp_s5_slide4_desc') ?: 'Bảo chứng bởi uy tín Phú Mỹ Hưng – Hơn 30 năm kiến tạo khu đô thị kiểu mẫu đầu tiên tại Việt Nam, hợp tác cùng đội ngũ tư vấn kiến trúc và nội thất danh tiếng quốc tế.',
            ],
        ];
    }
@endphp

<section class="s5-reasons" id="amenities">
    <div class="s5-reasons__container">
        <!-- Top Row: 4 KPI Counters -->
        <div class="s5-kpis">
            @foreach ($s5Kpis as $index => $kpi)
                <div class="s5-kpi s5-kpi--{{ $index + 1 }} js-reveal" style="transition-delay: {{ $index * 0.1 }}s;">
                    <div class="s5-kpi__num">{{ $kpi['num'] }}</div>
                    <div class="s5-kpi__label">
                        @if (!empty($kpi['line1']))
                            <span>{{ $kpi['line1'] }}</span>
                        @endif
                        @if (!empty($kpi['line2']))
                            <span>{{ $kpi['line2'] }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Left Column: Mini Specs + 4 Lý Do Heading + CTA -->
        <div class="s5-left js-reveal" style="transition-delay: 0.15s;">
            <!-- 3 Mini Spec Blocks -->
            <div class="s5-minispecs">
                <div class="s5-minispec s5-minispec--1">
                    <span class="s5-minispec__light">{{ $s5Mini1[0] ?? '' }}</span>
                    @foreach (array_slice($s5Mini1, 1) as $boldLine)
                        <strong class="s5-minispec__bold">{{ $boldLine }}</strong>
                    @endforeach
                </div>

                <div class="s5-minispec s5-minispec--2">
                    @foreach (array_slice($s5Mini2, 0, -1) as $lightLine)
                        <span class="s5-minispec__light">{{ $lightLine }}</span>
                    @endforeach
                    <strong class="s5-minispec__bold">{{ end($s5Mini2) ?: '' }}</strong>
                </div>

                <div class="s5-minispec s5-minispec--3">
                    @foreach (array_slice($s5Mini3, 0, -1) as $lightLine)
                        <span class="s5-minispec__light">{{ $lightLine }}</span>
                    @endforeach
                    <strong class="s5-minispec__bold">{{ end($s5Mini3) ?: '' }}</strong>
                </div>
            </div>

            <!-- Giant "4" + "LÝ DO nên sở hữu PHÚ MỸ HƯNG TRITON CROWN ngay hôm nay" -->
            <div class="s5-headline">
                <span class="s5-headline__big4" aria-hidden="true">{{ $s5BigNum }}</span>
                <h2 class="s5-headline__title">
                    <span class="s5-headline__row1">
                        <span class="s5-headline__grad">{{ $s5Hl1 }}</span>
                        <span class="s5-headline__small">{{ $s5Hl1Sub }}</span>
                    </span>
                    <span class="s5-headline__grad s5-headline__row2">{{ $s5Hl2 }}</span>
                    <span class="s5-headline__grad s5-headline__row3">{{ $s5Hl3 }}</span>
                    <span class="s5-headline__small s5-headline__row4">{{ $s5Hl4 }}</span>
                </h2>
            </div>

            <a href="{{ $s5CtaLink }}" class="s5-cta-btn">
                <span>{{ $s5CtaText }}</span>
            </a>
        </div>

        <!-- Right Column: 4-Reasons Slider / Carousel -->
        <div class="s5-slider js-reveal" id="s5-reasons-slider" style="transition-delay: 0.25s;">
            <!-- Visual Track (Active Slide + Next Peeking Slide) -->
            <div class="s5-slider__viewport">
                <div class="s5-slider__track" id="s5-slider-track">
                    @foreach ($s5Reasons as $idx => $item)
                        <div
                            class="s5-slider__slide{{ $idx === 0 ? ' is-active' : '' }}"
                            data-index="{{ $idx }}"
                            data-num="{{ $item['num'] }}"
                            data-desc="{{ $item['desc'] }}"
                        >
                            <picture>
                                @if (!empty($item['img_mobile']))
                                    <source media="(max-width: 768px)" srcset="{{ $item['img_mobile'] }}" />
                                @endif
                                <source
                                    srcset="{{ $item['img_1x'] }} 1x, {{ $item['img_2x'] }} 2x"
                                    type="image/jpeg"
                                />
                                <img
                                    src="{{ $item['img_1x'] }}"
                                    alt="{{ $item['alt'] }}"
                                    class="s5-slider__img"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Active Slide Caption (01 + Description) -->
            <div class="s5-slider__caption">
                <span class="s5-slider__num" id="s5-slider-num">{{ $s5Reasons[0]['num'] }}</span>
                <p class="s5-slider__desc" id="s5-slider-desc">{{ $s5Reasons[0]['desc'] }}</p>
            </div>

            <!-- Prev / Next Circular Navigation Arrows -->
            <div class="s5-slider__nav">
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
        </div>
    </div>
</section>
