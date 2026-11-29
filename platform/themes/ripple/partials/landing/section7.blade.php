<!-- Section 7: Nơi Tinh Hoa Quốc Tế Hội Tụ Cùng Tầm Nhìn Bản Địa (design: PDF y 6609.19–7509.19, 1440×900) -->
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

        if (str_contains($img, '/storage/')) {
            $img = strstr($img, '/storage/');
        } elseif (str_contains($img, '/themes/')) {
            $img = strstr($img, '/themes/');
        }

        return $img;
    };

    // 1. Ảnh gợn sóng 2 bên trái/phải từ Theme Options
    $s7WaveImg = $resolveLdpImg('ldp_s7_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');

    // 2. Tiêu đề chính Section 7
    $s7TitleLine1 = theme_option('ldp_s7_title_line1') ?: 'NƠI TINH HOA QUỐC TẾ';
    $s7TitleLine2 = theme_option('ldp_s7_title_line2') ?: 'HỘI TỤ CÙNG TẦM NHÌN BẢN ĐỊA';

    // 3. Khối Chủ đầu tư Phú Mỹ Hưng (ở giữa phía trên)
    $s7DevLogo  = $resolveLdpImg('ldp_s7_dev_logo', 'themes/ripple/images/landing/partners/s7-phumyhung.png');
    $s7DevLine1 = theme_option('ldp_s7_dev_line1') ?: 'Chủ đầu tư kiến tạo khu đô thị kiểu mẫu';
    $s7DevLine2 = theme_option('ldp_s7_dev_line2') ?: 'đầu tiên tại Việt Nam';

    // 4. Danh sách 4 Đối tác quốc tế
    $s7Partners = [
        [
            'key'   => 'handel',
            'logo'  => $resolveLdpImg('ldp_s7_p1_logo', 'themes/ripple/images/landing/partners/s7-handel.png'),
            'alt'   => 'Handel Architects LLP',
            'line1' => theme_option('ldp_s7_p1_line1') ?: 'The Visionaries of Architecture',
            'line2' => theme_option('ldp_s7_p1_line2') ?: 'Bậc thầy kiến trúc',
        ],
        [
            'key'   => 'matrix',
            'logo'  => $resolveLdpImg('ldp_s7_p2_logo', 'themes/ripple/images/landing/partners/s7-matrix.png'),
            'alt'   => 'Matrix Design',
            'line1' => theme_option('ldp_s7_p2_line1') ?: 'The Visionaries of Interior',
            'line2' => theme_option('ldp_s7_p2_line2') ?: 'Bậc thầy nội thất',
        ],
        [
            'key'   => 'ha',
            'logo'  => $resolveLdpImg('ldp_s7_p3_logo', 'themes/ripple/images/landing/partners/s7-ha.png'),
            'alt'   => 'H&A Horizon & Atmosphere Landscape Co.',
            'line1' => theme_option('ldp_s7_p3_line1') ?: 'The Sculptors of Nature',
            'line2' => theme_option('ldp_s7_p3_line2') ?: 'Nghệ nhân cảnh quan',
        ],
        [
            'key'   => 'bpi',
            'logo'  => $resolveLdpImg('ldp_s7_p4_logo', 'themes/ripple/images/landing/partners/s7-bpi.png'),
            'alt'   => 'BPI Brandston Partnership Inc.',
            'line1' => theme_option('ldp_s7_p4_line1') ?: 'The Maestros of Light',
            'line2' => theme_option('ldp_s7_p4_line2') ?: 'Bậc thầy chiếu sáng nghệ thuật',
        ],
    ];
@endphp

<section class="s7-partners" id="section-international-partners">
    {{-- Left & Right Wave Overlays (AI_Image.psd / Fm11 & Fm12) --}}
    <img
        src="{{ $s7WaveImg }}"
        alt=""
        class="s7-partners__wave s7-partners__wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $s7WaveImg }}"
        alt=""
        class="s7-partners__wave s7-partners__wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    <div class="s7-partners__container">
        <!-- Tiêu đề chính -->
        <header class="s7-partners__header js-reveal">
            <h2 class="s7-partners__title">
                <span class="s7-partners__title-line">{{ $s7TitleLine1 }}</span>
                <span class="s7-partners__title-line">{{ $s7TitleLine2 }}</span>
            </h2>
        </header>

        <!-- Chủ đầu tư Phú Mỹ Hưng -->
        <div class="s7-partners__developer js-reveal" style="transition-delay: 0.12s;">
            <div class="s7-partners__dev-logo-wrap">
                <img
                    src="{{ $s7DevLogo }}"
                    alt="Phú Mỹ Hưng"
                    class="s7-partners__dev-logo"
                    decoding="async"
                />
            </div>
            <p class="s7-partners__dev-caption">
                <span>{{ $s7DevLine1 }}</span>
                <span>{{ $s7DevLine2 }}</span>
            </p>
        </div>

        <!-- 4 Đối tác quốc tế -->
        <div class="s7-partners__grid">
            @foreach ($s7Partners as $index => $partner)
                <div
                    class="s7-partner s7-partner--{{ $partner['key'] }} js-reveal"
                    style="transition-delay: {{ 0.2 + ($index * 0.1) }}s;"
                >
                    <div class="s7-partner__logo-box">
                        @if (!empty($partner['logo']))
                            <img
                                src="{{ $partner['logo'] }}"
                                alt="{{ $partner['alt'] }}"
                                class="s7-partner__logo"
                                decoding="async"
                            />
                        @endif
                    </div>
                    <p class="s7-partner__caption">
                        <span class="s7-partner__line1">{{ $partner['line1'] }}</span>
                        <span class="s7-partner__line2">{{ $partner['line2'] }}</span>
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
