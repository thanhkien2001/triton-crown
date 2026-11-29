<!-- Section 4: Chỉ 297 Căn Hộ Tinh Tuyển — Thông Số Tổng Quan Dự Án (design: PDF y 2700–3909.2) -->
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

    // 1. Đọc hình ảnh tòa nhà tách nền & họa tiết gợn sóng từ Theme Options
    $s4Building1x     = $resolveLdpImg('ldp_s4_building_1x', 'themes/ripple/images/landing/sec4-building.webp');
    $s4Building2x     = $resolveLdpImg('ldp_s4_building_2x', 'themes/ripple/images/landing/sec4-building-2x.webp');
    $s4BuildingMobile = $resolveLdpImg('ldp_s4_building_mobile', '');
    $s4Wave           = $resolveLdpImg('ldp_s4_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');

    // 2. Đọc tiêu đề chính từ Theme Options
    $s4TitleLine1 = theme_option('ldp_s4_title_line1') ?: 'CHỈ 297 CĂN HỘ TINH TUYỂN';
    $s4TitleLine2 = theme_option('ldp_s4_title_line2') ?: 'DÀNH RIÊNG CHO NHỮNG CHỦ NHÂN TINH HOA';

    // 3. Đọc 3 cụm chỉ số nổi bật từ Theme Options
    $s4Stat1Num   = theme_option('ldp_s4_stat1_num') ?: '4';
    $s4Stat1Label = theme_option('ldp_s4_stat1_label') ?: 'MẶT TIỀN ĐƯỜNG LỚN';
    $s4Stat1Desc  = $parseLines(theme_option('ldp_s4_stat1_desc'), ['Trung tâm Hồ Bán Nguyệt']);

    $s4Stat2Prefix = theme_option('ldp_s4_stat2_prefix') ?: 'Hơn';
    $s4Stat2Num    = theme_option('ldp_s4_stat2_num') ?: '1.200m';
    $s4Stat2Sup    = theme_option('ldp_s4_stat2_sup') ?: '2';
    $s4Stat2Label  = theme_option('ldp_s4_stat2_label') ?: 'TIỆN ÍCH NGHỈ DƯỠNG';
    $s4Stat2Desc   = $parseLines(theme_option('ldp_s4_stat2_desc'), [
        'Chỗ đỗ ô tô vượt tỷ lệ 1:1',
        'Hoàn thiện chuẩn Luxury châu Âu',
    ]);

    $s4Stat3Prefix = theme_option('ldp_s4_stat3_prefix') ?: 'Quý';
    $s4Stat3Num    = theme_option('ldp_s4_stat3_num') ?: 'IV/2028';
    $s4Stat3Label  = theme_option('ldp_s4_stat3_label') ?: 'DỰ KIẾN BÀN GIAO';
    $s4Stat3Desc   = $parseLines(theme_option('ldp_s4_stat3_desc'), [
        'Bảo chứng bởi uy tín Phú Mỹ Hưng',
        'hơn 30 năm phát triển',
    ]);

    // 4. Đọc dữ liệu Bảng thông số dự án từ Theme Options
    $s4SpecLocLabel      = theme_option('ldp_s4_spec_loc_label') ?: 'Vị trí';
    $s4SpecLocVal        = theme_option('ldp_s4_spec_loc_val') ?: 'Trung tâm khu Hồ Bán Nguyệt, Phú Mỹ Hưng, TP. Hồ Chí Minh';

    $s4SpecAreaLabel     = theme_option('ldp_s4_spec_area_label') ?: 'Diện tích lô đất';
    $s4SpecAreaVal       = theme_option('ldp_s4_spec_area_val') ?: '12.050 m²';

    $s4SpecDensityLabel  = theme_option('ldp_s4_spec_density_label') ?: 'Mật độ xây dựng';
    $s4SpecDensityVal    = theme_option('ldp_s4_spec_density_val') ?: '58,35%';

    $s4SpecHandoverLabel = theme_option('ldp_s4_spec_handover_label') ?: 'Bàn giao dự kiến';
    $s4SpecHandoverVal   = theme_option('ldp_s4_spec_handover_val') ?: 'Quý IV/2028';

    $s4SpecTaLabel       = theme_option('ldp_s4_spec_ta_label') ?: 'Tháp A';
    $s4SpecTaVal         = theme_option('ldp_s4_spec_ta_val') ?: '16 tầng';

    $s4SpecTbLabel       = theme_option('ldp_s4_spec_tb_label') ?: 'Tháp B';
    $s4SpecTbVal         = theme_option('ldp_s4_spec_tb_val') ?: '18 tầng';

    $s4SpecTypeLabel     = theme_option('ldp_s4_spec_type_label') ?: 'Loại hình căn hộ';
    $s4SpecSigLabel      = theme_option('ldp_s4_spec_sig_label') ?: 'Signature Residences';
    $s4SpecSigVal        = theme_option('ldp_s4_spec_sig_val') ?: '1PN | 2PN | 3PN | 4PN';
    $s4SpecSkyLabel      = theme_option('ldp_s4_spec_sky_label') ?: 'Sky Residences';
    $s4SpecSkyVal        = theme_option('ldp_s4_spec_sky_val') ?: '2PN | 3PN';

    $s4SpecInvLabel      = theme_option('ldp_s4_spec_inv_label') ?: 'Chủ đầu tư';
    $s4SpecInvVal        = theme_option('ldp_s4_spec_inv_val') ?: 'Công ty TNHH Phát triển Phú Mỹ Hưng';
@endphp

<section class="s4-overview" id="location">
    {{-- Left & Right Wave Overlays (AI_Image.psd / Fm66 & Fm67) --}}
    <img
        src="{{ $s4Wave }}"
        alt=""
        class="s4-wave s4-wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $s4Wave }}"
        alt=""
        class="s4-wave s4-wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    {{-- Foreground Building & Crescent Lake Layer (separated from golden sky for entrance animation) --}}
    <div class="s4-building" aria-hidden="true">
        <div class="s4-building__reveal js-reveal">
            <picture>
                @if (!empty($s4BuildingMobile))
                    <source media="(max-width: 768px)" srcset="{{ $s4BuildingMobile }}" />
                @endif
                <source
                    srcset="{{ $s4Building1x }} 1x, {{ $s4Building2x }} 2x"
                    type="image/webp"
                />
                <img
                    src="{{ $s4Building1x }}"
                    alt="{{ $s4TitleLine1 }}"
                    class="s4-building__img"
                    loading="lazy"
                    decoding="async"
                />
            </picture>
        </div>
    </div>

    <!-- 1440×1209 Design Container -->
    <div class="s4-container">
        <!-- Top Center Heading -->
        <header class="s4-header js-reveal">
            <h2 class="s4-title">
                <span class="s4-title__line1">{{ $s4TitleLine1 }}</span>
                <span class="s4-title__line2">{{ $s4TitleLine2 }}</span>
            </h2>
        </header>

        <!-- 3 Highlight Stat Columns -->
        <div class="s4-stats">
            <!-- Stat 1 -->
            <div class="s4-stat s4-stat--1 js-reveal" style="transition-delay: 0.1s;">
                <div class="s4-stat__num s4-stat__num--1">{{ $s4Stat1Num }}</div>
                <div class="s4-stat__label">{{ $s4Stat1Label }}</div>
                <div class="s4-stat__desc">
                    @foreach ($s4Stat1Desc as $line)
                        <span>{{ $line }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="s4-stat s4-stat--2 js-reveal" style="transition-delay: 0.2s;">
                <div class="s4-stat__prefix">{{ $s4Stat2Prefix }}</div>
                <div class="s4-stat__num s4-stat__num--2">{{ $s4Stat2Num }}@if (!empty($s4Stat2Sup))<sup class="s4-stat__sup">{{ $s4Stat2Sup }}</sup>@endif</div>
                <div class="s4-stat__label">{{ $s4Stat2Label }}</div>
                <div class="s4-stat__desc">
                    @foreach ($s4Stat2Desc as $line)
                        <span>{{ $line }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="s4-stat s4-stat--3 js-reveal" style="transition-delay: 0.3s;">
                <div class="s4-stat__prefix s4-stat__prefix--3">{{ $s4Stat3Prefix }}</div>
                <div class="s4-stat__num s4-stat__num--3">{{ $s4Stat3Num }}</div>
                <div class="s4-stat__label">{{ $s4Stat3Label }}</div>
                <div class="s4-stat__desc">
                    @foreach ($s4Stat3Desc as $line)
                        <span>{{ $line }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Project Specifications Table (Right Column) -->
        <div class="s4-specs js-reveal" style="transition-delay: 0.25s;">
            <!-- Row 1: Vị trí -->
            <div class="s4-specs__row s4-specs__row--inline s4-specs__row--1">
                <span class="s4-specs__label s4-specs__pos-r1-l">{{ $s4SpecLocLabel }}</span>
                <span class="s4-specs__text s4-specs__pos-r1-v">{{ $s4SpecLocVal }}</span>
            </div>
            <div class="s4-specs__divider s4-specs__divider--1" aria-hidden="true"></div>

            <!-- Row 2: Diện tích lô đất | Mật độ xây dựng | Bàn giao dự kiến -->
            <div class="s4-specs__row s4-specs__row--grid3 s4-specs__row--2">
                <div class="s4-specs__cell s4-specs__pos-r2-c1">
                    <span class="s4-specs__label">{{ $s4SpecAreaLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecAreaVal }}</strong>
                </div>
                <div class="s4-specs__cell s4-specs__pos-r2-c2">
                    <span class="s4-specs__label">{{ $s4SpecDensityLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecDensityVal }}</strong>
                </div>
                <div class="s4-specs__cell s4-specs__pos-r2-c3">
                    <span class="s4-specs__label">{{ $s4SpecHandoverLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecHandoverVal }}</strong>
                </div>
            </div>
            <div class="s4-specs__divider s4-specs__divider--2" aria-hidden="true"></div>

            <!-- Row 3: Tháp A | Tháp B -->
            <div class="s4-specs__row s4-specs__row--grid2 s4-specs__row--3">
                <div class="s4-specs__cell s4-specs__pos-r3-c1">
                    <span class="s4-specs__label">{{ $s4SpecTaLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecTaVal }}</strong>
                </div>
                <div class="s4-specs__cell s4-specs__pos-r3-c2">
                    <span class="s4-specs__label">{{ $s4SpecTbLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecTbVal }}</strong>
                </div>
            </div>
            <div class="s4-specs__divider s4-specs__divider--3" aria-hidden="true"></div>

            <!-- Row 4: Loại hình căn hộ | Signature Residences | Sky Residences -->
            <div class="s4-specs__row s4-specs__row--types s4-specs__row--4">
                <span class="s4-specs__label s4-specs__pos-r4-l">{{ $s4SpecTypeLabel }}</span>
                <div class="s4-specs__cell s4-specs__pos-r4-c1">
                    <span class="s4-specs__label">{{ $s4SpecSigLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecSigVal }}</strong>
                </div>
                <div class="s4-specs__cell s4-specs__pos-r4-c2">
                    <span class="s4-specs__label">{{ $s4SpecSkyLabel }}</span>
                    <strong class="s4-specs__value">{{ $s4SpecSkyVal }}</strong>
                </div>
            </div>
            <div class="s4-specs__divider s4-specs__divider--4" aria-hidden="true"></div>

            <!-- Row 5: Chủ đầu tư -->
            <div class="s4-specs__row s4-specs__row--inline s4-specs__row--5">
                <span class="s4-specs__label s4-specs__pos-r5-l">{{ $s4SpecInvLabel }}</span>
                <span class="s4-specs__text s4-specs__pos-r5-v">{{ $s4SpecInvVal }}</span>
            </div>
        </div>
    </div>
</section>
