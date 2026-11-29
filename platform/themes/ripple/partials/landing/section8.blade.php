<!-- Section 8: Đối Tác Tư Vấn Uy Tín & Bảo Chứng Phát Triển Bền Vững EDGE (design: PDF y 7509.19–8116.00, 1440×607) -->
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

    // 1. Tiêu đề khối Đối tác tư vấn uy tín
    $s8TitleLine1 = theme_option('ldp_s8_title_line1') ?: 'DỰ ÁN CÒN ĐƯỢC BẢO CHỨNG CHẤT LƯỢNG';
    $s8TitleLine2 = theme_option('ldp_s8_title_line2') ?: 'BỞI CÁC ĐỐI TÁC TƯ VẤN UY TÍN';

    // 2. Danh sách 5 Đối tác tư vấn chuyên môn
    $s8Consultants = [
        [
            'key'   => 'icic',
            'logo'  => $resolveLdpImg('ldp_s8_c1_logo', 'themes/ripple/images/landing/partners/s8-icic.png'),
            'alt'   => 'ICIC',
            'line1' => theme_option('ldp_s8_c1_line1') ?: 'Tư vấn kiến trúc',
            'line2' => theme_option('ldp_s8_c1_line2') ?: 'địa phương ICIC',
        ],
        [
            'key'   => 'ardor',
            'logo'  => $resolveLdpImg('ldp_s8_c2_logo', 'themes/ripple/images/landing/partners/s8-ardor.png'),
            'alt'   => 'Ardor Green',
            'line1' => theme_option('ldp_s8_c2_line1') ?: 'Tư vấn công trình xanh',
            'line2' => theme_option('ldp_s8_c2_line2') ?: 'Ardor Green',
        ],
        [
            'key'   => 'delhom',
            'logo'  => $resolveLdpImg('ldp_s8_c3_logo', 'themes/ripple/images/landing/partners/s8-delhom.png'),
            'alt'   => 'Delhom Acoustique',
            'line1' => theme_option('ldp_s8_c3_line1') ?: 'Tư vấn âm học',
            'line2' => theme_option('ldp_s8_c3_line2') ?: 'Delhom Acoustique',
        ],
        [
            'key'   => 'pioneer',
            'logo'  => $resolveLdpImg('ldp_s8_c4_logo', ''),
            'alt'   => 'Pioneer Façade',
            'line1' => theme_option('ldp_s8_c4_line1') ?: 'Tư vấn mặt đứng',
            'line2' => theme_option('ldp_s8_c4_line2') ?: 'Pioneer Façade',
        ],
        [
            'key'   => 'boxi',
            'logo'  => $resolveLdpImg('ldp_s8_c5_logo', ''),
            'alt'   => 'BOXi',
            'line1' => theme_option('ldp_s8_c5_line1') ?: 'Tư vấn biển hiệu',
            'line2' => theme_option('ldp_s8_c5_line2') ?: 'BOXi',
        ],
    ];

    // 3. Khối Bảo chứng phát triển bền vững EDGE
    $s8EdgeTitle = theme_option('ldp_s8_edge_title') ?: 'BẢO CHỨNG PHÁT TRIỂN BỀN VỮNG';
    $s8EdgeDesc  = theme_option('ldp_s8_edge_desc') ?: 'Công trình đạt chứng nhận EDGE, chứng nhận công trình xanh do IFC, thành viên Nhóm Ngân hàng Thế giới phát triển';
@endphp

<section class="s8-consultants" id="section-consulting-partners">
    <div class="s8-consultants__container">
        <!-- Tiêu đề trên: Đối tác tư vấn uy tín -->
        <header class="s8-consultants__header js-reveal">
            <h2 class="s8-consultants__title">
                <span class="s8-consultants__title-line">{{ $s8TitleLine1 }}</span>
                <span class="s8-consultants__title-line">{{ $s8TitleLine2 }}</span>
            </h2>
        </header>

        <!-- Hàng 5 Đối tác tư vấn + 4 dấu chấm thoi ngăn cách -->
        <div class="s8-consultants__list">
            @foreach ($s8Consultants as $index => $item)
                <div
                    class="s8-consultant s8-consultant--{{ $item['key'] }} js-reveal"
                    style="transition-delay: {{ 0.1 + ($index * 0.08) }}s;"
                >
                    <div class="s8-consultant__logo-box">
                        @if (!empty($item['logo']))
                            <img
                                src="{{ $item['logo'] }}"
                                alt="{{ $item['alt'] }}"
                                class="s8-consultant__logo"
                                loading="lazy"
                                decoding="async"
                            />
                        @endif
                    </div>
                    <p class="s8-consultant__caption">
                        <span>{{ $item['line1'] }}</span>
                        <span>{{ $item['line2'] }}</span>
                    </p>
                </div>

                @if ($index < count($s8Consultants) - 1)
                    <span
                        class="s8-consultants__diamond s8-consultants__diamond--{{ $index + 1 }}"
                        aria-hidden="true"
                    ></span>
                @endif
            @endforeach
        </div>

        <!-- Khối dưới: Bảo chứng phát triển bền vững EDGE -->
        <div class="s8-consultants__edge js-reveal" style="transition-delay: 0.35s;">
            <h3 class="s8-consultants__edge-title">{{ $s8EdgeTitle }}</h3>
            <p class="s8-consultants__edge-desc">{{ $s8EdgeDesc }}</p>
        </div>
    </div>
</section>
