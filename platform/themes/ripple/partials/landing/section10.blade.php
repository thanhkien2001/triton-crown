<!-- Section 10: Mặt Bằng Tổng Thể & Quy Mô Một Biểu Tượng (design: PDF y 9466.00–10366.00, 1440×900) -->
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

    // Helper đọc bảng 3 cột (Loại căn | Số căn | Diện tích) từ textarea
    $parseSpecRows = function (?string $raw, array $defaultRows): array {
        $rows = [];
        if (!empty($raw)) {
            foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '') {
                    $parts = array_map('trim', explode('|', $trimmed));
                    $rows[] = [
                        'type' => $parts[0] ?? '',
                        'qty'  => $parts[1] ?? '',
                        'area' => $parts[2] ?? '',
                    ];
                }
            }
        }

        return !empty($rows) ? $rows : $defaultRows;
    };

    // 1. Cột trái: Bản vẽ Mặt Bằng Tổng Thể & Tiêu đề
    $s10MapTitle     = theme_option('ldp_s10_map_title') ?: 'MẶT BẰNG TỔNG THỂ';
    $s10MapImg1x     = $resolveLdpImg('ldp_s10_map_img', 'themes/ripple/images/landing/s10-masterplan.webp');
    $s10MapImg2x     = $resolveLdpImg('ldp_s10_map_img_2x', 'themes/ripple/images/landing/s10-masterplan-2x.webp');
    $s10MapImgMobile = $resolveLdpImg('ldp_s10_map_img_mobile', '');

    // 2. Cột phải: Tiêu đề Quy Mô & 4 Chỉ số KPI
    $s10InfoTitle    = theme_option('ldp_s10_info_title') ?: 'QUY MÔ MỘT BIỂU TƯỢNG';
    $s10InfoSubtitle = theme_option('ldp_s10_info_subtitle') ?: 'The Scale Of An Icon';

    $s10KpisRaw = theme_option('ldp_s10_kpis');
    $s10Kpis = [];
    if (!empty($s10KpisRaw)) {
        foreach (preg_split('/\r\n|\r|\n/', $s10KpisRaw) as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $parts = array_map('trim', explode('|', $trimmed));
                $s10Kpis[] = [
                    'num'   => $parts[0] ?? '',
                    'line1' => $parts[1] ?? '',
                    'line2' => $parts[2] ?? '',
                ];
            }
        }
    }
    if (empty($s10Kpis)) {
        $s10Kpis = [
            ['num' => '02',  'line1' => 'TOÀ THÁP / TOWERS',      'line2' => ''],
            ['num' => '297', 'line1' => 'CĂN HỘ / CONDOS',        'line2' => ''],
            ['num' => '28',  'line1' => 'SẢN PHẨM TMDV / SHOPS',  'line2' => ''],
            ['num' => '04',  'line1' => 'NHÀ Ở KẾT HỢP TMDV',     'line2' => '/ SHOPHOUSES'],
        ];
    }

    // 3. Thông số chung (Vị trí, Diện tích lô đất, Mật độ xây dựng)
    $s10LocValue  = theme_option('ldp_s10_loc_val') ?: 'Trung Tâm Khu Hồ Bán Nguyệt / The Crescent Lake';
    $s10AreaValue = theme_option('ldp_s10_area_val') ?: '12,050.00';
    $s10CovValue  = theme_option('ldp_s10_cov_val') ?: '58.35';

    // 4. Thông số Tháp A (16 tầng)
    $s10TaSignatureTitle = theme_option('ldp_s10_ta_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection: 148 căn / Units';
    $s10TaSignatureRows = $parseSpecRows(theme_option('ldp_s10_ta_sig_rows'), [
        ['type' => '1 PN / Bedroom',  'qty' => '16 căn / Units', 'area' => '59.15 - 67.63 m²'],
        ['type' => '2 PN / Bedrooms', 'qty' => '82 căn / Units', 'area' => '86.63 - 121.01 m²'],
        ['type' => '3 PN / Bedrooms', 'qty' => '46 căn / Units', 'area' => '120.96 - 168.51 m²'],
        ['type' => '4 PN / Bedrooms', 'qty' => '4 căn / Units',  'area' => '168.55 - 190.41 m²'],
    ]);
    $s10TaTophouseRow = $parseSpecRows(theme_option('ldp_s10_ta_tophouse'), [
        ['type' => 'Tophouses', 'qty' => '2 căn / Units', 'area' => '249.57 - 361.17 m²'],
    ])[0];
    $s10TaLimitedTitle = theme_option('ldp_s10_ta_lim_title') ?: 'Bộ sưu tập giới hạn / Limited Edition Collection:';
    $s10TaShophouseRow = $parseSpecRows(theme_option('ldp_s10_ta_shophouse'), [
        ['type' => 'Shophouses', 'qty' => '4 căn / Units', 'area' => '678.93 - 772.63 m²'],
    ])[0];
    $s10TaShopsLabel = theme_option('ldp_s10_ta_shops_label') ?: 'Sản phẩm TMDV / Shops:';
    $s10TaShopsVal   = theme_option('ldp_s10_ta_shops_val') ?: '17 Cửa Hàng / Units';

    // 5. Thông số Tháp B (18 tầng)
    $s10TbSignatureTitle = theme_option('ldp_s10_tb_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection: 142 căn / Units';
    $s10TbSignatureRows = $parseSpecRows(theme_option('ldp_s10_tb_sig_rows'), [
        ['type' => '1 PN / Bedroom',  'qty' => '13 căn / Units', 'area' => '64.46 - 66.36 m²'],
        ['type' => '2 PN / Bedrooms', 'qty' => '45 căn / Units', 'area' => '83.39 - 89.99 m²'],
        ['type' => '3 PN / Bedrooms', 'qty' => '76 căn / Units', 'area' => '134.49 - 221.92 m²'],
        ['type' => '4 PN / Bedrooms', 'qty' => '8 căn / Units',  'area' => '225.66 m²'],
    ]);
    $s10TbTophouseRow = $parseSpecRows(theme_option('ldp_s10_tb_tophouse'), [
        ['type' => 'Tophouses', 'qty' => '5 căn / Units', 'area' => '215.70 - 385.92 m²'],
    ])[0];
    $s10TbShopsLabel = theme_option('ldp_s10_tb_shops_label') ?: 'Sản phẩm TMDV / Shops:';
    $s10TbShopsVal   = theme_option('ldp_s10_tb_shops_val') ?: '11 Cửa Hàng / Units';

    // 6. Ghi chú cuối cột phải
    $s10NoteTitle = theme_option('ldp_s10_note_title') ?: '* Lưu ý / Note :';
    $s10NoteText  = theme_option('ldp_s10_note_text') ?: 'Mặt bằng chỉ để tham khảo ý tưởng và thông tin dự án. Thông tin chính thức sẽ căn cứ trên Hợp đồng Quý khách ký với Công ty TNHH Phát triển Phú Mỹ Hưng. The layout is for reference purposes only. The official information must be based on the Contract signed with Phu My Hung Development Corporation.';
@endphp

<section class="s10-masterplan" id="section-master-plan">
    <div class="s10-masterplan__container">
        <!-- 1. BÊN TRÁI: Bản vẽ Mặt Bằng Tổng Thể (969×900) -->
        <div class="s10-masterplan__map-panel js-reveal">
            <picture>
                @if (!empty($s10MapImgMobile))
                    <source media="(max-width: 768px)" srcset="{{ $s10MapImgMobile }}" />
                @endif
                <source
                    srcset="{{ $s10MapImg1x }} 1x, {{ $s10MapImg2x }} 2x"
                    type="image/webp"
                />
                <img
                    src="{{ $s10MapImg1x }}"
                    alt="{{ $s10MapTitle }} Triton Crown"
                    class="s10-masterplan__map-img"
                    loading="lazy"
                    decoding="async"
                />
            </picture>
            <h2 class="s10-masterplan__map-title">{{ $s10MapTitle }}</h2>
        </div>

        <!-- 2. BÊN PHẢI: Khối thông tin Quy Mô Một Biểu Tượng (471×900) -->
        <div class="s10-masterplan__info-panel">
            <div class="s10-info js-reveal" style="transition-delay: 0.15s;">
                <!-- Header: QUY MÔ MỘT BIỂU TƯỢNG / The Scale Of An Icon -->
                <header class="s10-info__header">
                    <h3 class="s10-info__title">{{ $s10InfoTitle }}</h3>
                    <p class="s10-info__subtitle">{{ $s10InfoSubtitle }}</p>
                </header>

                <!-- 2×2 KPI Grid -->
                <div class="s10-info__kpis">
                    @foreach ($s10Kpis as $idx => $kpi)
                        <div class="s10-kpi s10-kpi--{{ $idx + 1 }}">
                            <div class="s10-kpi__num">{{ $kpi['num'] }}</div>
                            <div class="s10-kpi__label">
                                <span>{{ $kpi['line1'] }}</span>
                                @if (!empty($kpi['line2']))
                                    <span>{{ $kpi['line2'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="s10-info__divider s10-info__divider--1"></div>

                <!-- 3 Dòng thông số chung -->
                <div class="s10-info__general">
                    <div class="s10-general-row s10-general-row--loc">
                        <span class="s10-general-row__label">
                            <strong>Vị Trí</strong> <small>/ Location:</small>
                        </span>
                        <span class="s10-general-row__text">{{ $s10LocValue }}</span>
                    </div>

                    <div class="s10-general-row s10-general-row--area">
                        <span class="s10-general-row__label">
                            <strong>Diện Tích Lô Đất</strong> <small>/ Site Area ( m<sup>2</sup> ):</small>
                        </span>
                        <strong class="s10-general-row__val">{{ $s10AreaValue }}</strong>
                    </div>

                    <div class="s10-general-row s10-general-row--cov">
                        <span class="s10-general-row__label">
                            <strong>Mật Độ Xây Dựng</strong> <small>/ Coverage Ratio ( % ):</small>
                        </span>
                        <strong class="s10-general-row__val">{{ $s10CovValue }}</strong>
                    </div>
                </div>

                <div class="s10-info__divider s10-info__divider--2"></div>

                <!-- Khối Tháp A (16 tầng) -->
                <div class="s10-tower s10-tower--a">
                    <h4 class="s10-tower__heading">
                        <strong>THÁP A</strong>
                        <small>/ TOWER A</small>
                        <span class="s10-tower__dash">-</span>
                        <strong>CAO 16 TẦNG</strong>
                        <small>/ 16 floors</small>
                    </h4>

                    <div class="s10-tower__bullet-line">
                        <span class="s10-tower__dot"></span>
                        <span>{{ $s10TaSignatureTitle }}</span>
                    </div>

                    <ul class="s10-tower__table">
                        @foreach ($s10TaSignatureRows as $row)
                            <li class="s10-tower__row">
                                <span class="s10-tower__col-type">{{ $row['type'] }}</span>
                                <span class="s10-tower__pipe"></span>
                                <span class="s10-tower__col-qty">{{ $row['qty'] }}</span>
                                <span class="s10-tower__pipe"></span>
                                <span class="s10-tower__col-area">{{ $row['area'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tophouses Tháp A -->
                    <div class="s10-tower__row s10-tower__row--bullet">
                        <span class="s10-tower__col-type">
                            <span class="s10-tower__dot"></span>
                            {{ $s10TaTophouseRow['type'] }}
                        </span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-qty">{{ $s10TaTophouseRow['qty'] }}</span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-area">{{ $s10TaTophouseRow['area'] }}</span>
                    </div>

                    <!-- Bộ sưu tập giới hạn Tháp A -->
                    <div class="s10-tower__bullet-line">
                        <span class="s10-tower__dot"></span>
                        <span>{{ $s10TaLimitedTitle }}</span>
                    </div>

                    <div class="s10-tower__row">
                        <span class="s10-tower__col-type">{{ $s10TaShophouseRow['type'] }}</span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-qty">{{ $s10TaShophouseRow['qty'] }}</span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-area">{{ $s10TaShophouseRow['area'] }}</span>
                    </div>

                    <!-- Sản phẩm TMDV Tháp A -->
                    <div class="s10-tower__shops-line">
                        <span class="s10-tower__shops-label">
                            <span class="s10-tower__dot"></span>
                            {{ $s10TaShopsLabel }}
                        </span>
                        <span class="s10-tower__shops-val">{{ $s10TaShopsVal }}</span>
                    </div>
                </div>

                <div class="s10-info__divider s10-info__divider--3"></div>

                <!-- Khối Tháp B (18 tầng) -->
                <div class="s10-tower s10-tower--b">
                    <h4 class="s10-tower__heading">
                        <strong>THÁP B</strong>
                        <small>/ TOWER B</small>
                        <span class="s10-tower__dash">-</span>
                        <strong>CAO 18 TẦNG</strong>
                        <small>/ 18 floors</small>
                    </h4>

                    <div class="s10-tower__bullet-line">
                        <span class="s10-tower__dot"></span>
                        <span>{{ $s10TbSignatureTitle }}</span>
                    </div>

                    <ul class="s10-tower__table">
                        @foreach ($s10TbSignatureRows as $row)
                            <li class="s10-tower__row">
                                <span class="s10-tower__col-type">{{ $row['type'] }}</span>
                                <span class="s10-tower__pipe"></span>
                                <span class="s10-tower__col-qty">{{ $row['qty'] }}</span>
                                <span class="s10-tower__pipe"></span>
                                <span class="s10-tower__col-area">{{ $row['area'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tophouses Tháp B -->
                    <div class="s10-tower__row s10-tower__row--bullet">
                        <span class="s10-tower__col-type">
                            <span class="s10-tower__dot"></span>
                            {{ $s10TbTophouseRow['type'] }}
                        </span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-qty">{{ $s10TbTophouseRow['qty'] }}</span>
                        <span class="s10-tower__pipe"></span>
                        <span class="s10-tower__col-area">{{ $s10TbTophouseRow['area'] }}</span>
                    </div>

                    <!-- Sản phẩm TMDV Tháp B -->
                    <div class="s10-tower__shops-line">
                        <span class="s10-tower__shops-label">
                            <span class="s10-tower__dot"></span>
                            {{ $s10TbShopsLabel }}
                        </span>
                        <span class="s10-tower__shops-val">{{ $s10TbShopsVal }}</span>
                    </div>
                </div>

                <!-- Ghi chú cuối trang -->
                <div class="s10-info__note">
                    <p class="s10-info__note-title">{{ $s10NoteTitle }}</p>
                    <p class="s10-info__note-text">{{ $s10NoteText }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
