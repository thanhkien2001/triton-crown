<!-- Section 10: Mặt Bằng Tổng Thể & Mặt Bằng Tầng Tương Tác (Phương án 1A) -->
@php
    // Helper chuẩn hóa URL ảnh từ Botble Theme Options / Media Library (hỗ trợ local, ngrok, tunnel)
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

    // Helper chuẩn hóa khóa tầng (khớp 2 chiều giữa SVG mặt đứng và danh sách tầng)
    $normalizeFloorKey = function (string $label): string {
        $u = mb_strtoupper(trim($label), 'UTF-8');
        $u = preg_replace('/\s+/u', ' ', $u);
        if (str_contains($u, 'ROOFTOP') || str_contains($u, 'TUM')) {
            return 'ROOFTOP';
        }
        if (str_contains($u, 'TRỆT') || str_contains($u, 'TRET') || $u === 'GF' || $u === 'TẦNG 1') {
            return 'TẦNG TRỆT';
        }
        if (str_contains($u, 'B2')) {
            return 'HẦM B2';
        }
        if (str_contains($u, 'B1')) {
            return 'HẦM B1';
        }
        if (preg_match('/10\s*[-–]\s*16/u', $u)) {
            return 'TẦNG 10 - 16';
        }
        if (preg_match('/5\s*[-–]\s*9/u', $u)) {
            return 'TẦNG 5 - 9';
        }
        return $u;
    };

    // Helper tách dòng dữ liệu dạng "Cột 1|Cột 2|Cột 3"
    $parseSpecRows = function (string $raw): array {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($raw)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $cols = array_map('trim', explode('|', $line));
            $rows[] = [
                'type'  => $cols[0] ?? '',
                'count' => $cols[1] ?? '',
                'area'  => $cols[2] ?? '',
            ];
        }
        return $rows;
    };

    $parseSingleRow = function (string $raw): array {
        $cols = array_map('trim', explode('|', trim($raw)));
        return [
            'type'  => $cols[0] ?? '',
            'count' => $cols[1] ?? '',
            'area'  => $cols[2] ?? '',
        ];
    };

    // 1. Tiêu đề chính & nhãn 3 Tab Accordion
    $s10Title1    = theme_option('ldp_s10_title_line1') ?: 'MẶT BẰNG TỔNG THỂ';
    $s10Title2    = theme_option('ldp_s10_title_line2') ?: '& MẶT BẰNG TẦNG';
    $s10TabMaster = theme_option('ldp_s10_tab_master') ?: 'TỔNG THỂ';
    $s10TabTa     = theme_option('ldp_s10_tab_ta') ?: 'THÁP A';
    $s10TabTb     = theme_option('ldp_s10_tab_tb') ?: 'THÁP B';

    // 2. Ảnh Mặt Bằng Tổng Thể, Ảnh Mặt Đứng Tương Tác (Tháp A / Tháp B) & Ảnh Tầng mặc định
    $s10Map1x       = $cleanLdpImgUrl(theme_option('ldp_s10_map_img'), 'themes/ripple/images/landing/s10-master-plan.webp');
    $s10Map2x       = $cleanLdpImgUrl(theme_option('ldp_s10_map_img_2x'), 'themes/ripple/images/landing/s10-master-plan-2x.webp');
    $s10MapMobile   = $cleanLdpImgUrl(theme_option('ldp_s10_map_img_mobile'), '');

    $s10ElA1x       = $cleanLdpImgUrl(theme_option('ldp_s10_elevation_a'), 'themes/ripple/images/landing/floorplans/s10-elevation-a.webp');
    $s10ElA2x       = $cleanLdpImgUrl(theme_option('ldp_s10_elevation_a_2x'), 'themes/ripple/images/landing/floorplans/s10-elevation-a-2x.webp');
    $s10ElB1x       = $cleanLdpImgUrl(theme_option('ldp_s10_elevation_b'), 'themes/ripple/images/landing/floorplans/s10-elevation-b.webp');
    $s10ElB2x       = $cleanLdpImgUrl(theme_option('ldp_s10_elevation_b_2x'), 'themes/ripple/images/landing/floorplans/s10-elevation-b-2x.webp');

    $s10FloorDef1x     = $cleanLdpImgUrl(theme_option('ldp_s10_floor_default_img'), 'themes/ripple/images/landing/s10-ground-floor.webp');
    $s10FloorDef2x     = $cleanLdpImgUrl(theme_option('ldp_s10_floor_default_img_2x'), 'themes/ripple/images/landing/s10-ground-floor-2x.webp');
    $s10FloorDefMobile = $cleanLdpImgUrl(theme_option('ldp_s10_floor_default_img_mobile'), '');

    // 3. Thông số Tab TỔNG THỂ — THÁP A
    $s10TaHeadVi    = theme_option('ldp_s10_ta_heading_vi') ?: 'THÁP A';
    $s10TaHeadEn    = theme_option('ldp_s10_ta_heading_en') ?: '/ TOWER A';
    $s10TaFloorsVi  = theme_option('ldp_s10_ta_floors_vi') ?: 'CAO 16 TẦNG';
    $s10TaFloorsEn  = theme_option('ldp_s10_ta_floors_en') ?: '/ 16 floors';
    $s10TaSigTitle  = theme_option('ldp_s10_ta_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection:';
    $s10TaSigCount  = theme_option('ldp_s10_ta_sig_count') ?: '148 căn / Units';
    $s10TaSigRows   = $parseSpecRows(
        theme_option('ldp_s10_ta_sig_rows')
        ?: "1 PN / Bedroom|16 căn / Units|59.15 - 67.63 m²\n2 PN / Bedrooms|82 căn / Units|86.63 - 121.01 m²\n3 PN / Bedrooms|46 căn / Units|120.96 - 168.51 m²\n4 PN / Bedrooms|4 căn / Units|168.55 - 190.41 m²"
    );
    $s10TaTophouse  = $parseSingleRow(theme_option('ldp_s10_ta_tophouse') ?: 'Tophouses|2 căn / Units|249.57 - 361.17 m²');
    $s10TaLimTitle  = theme_option('ldp_s10_ta_lim_title') ?: 'Bộ sưu tập giới hạn / Limited Edition Collection:';
    $s10TaShophouse = $parseSingleRow(theme_option('ldp_s10_ta_shophouse') ?: 'Shophouses|4 căn / Units|678.93 - 772.63 m²');
    $s10TaShopsLbl  = theme_option('ldp_s10_ta_shops_label') ?: 'Sản phẩm TMDV / Shops:';
    $s10TaShopsVal  = theme_option('ldp_s10_ta_shops_val') ?: '17 Cửa Hàng / Units';

    // 4. Thông số Tab TỔNG THỂ — THÁP B
    $s10TbHeadVi    = theme_option('ldp_s10_tb_heading_vi') ?: 'THÁP B';
    $s10TbHeadEn    = theme_option('ldp_s10_tb_heading_en') ?: '/ TOWER B';
    $s10TbFloorsVi  = theme_option('ldp_s10_tb_floors_vi') ?: 'CAO 18 TẦNG';
    $s10TbFloorsEn  = theme_option('ldp_s10_tb_floors_en') ?: '/ 18 floors';
    $s10TbSigTitle  = theme_option('ldp_s10_tb_sig_title') ?: 'Dòng sản phẩm chủ đạo / Signature Collection:';
    $s10TbSigCount  = theme_option('ldp_s10_tb_sig_count') ?: '142 căn / Units';
    $s10TbSigRows   = $parseSpecRows(
        theme_option('ldp_s10_tb_sig_rows')
        ?: "1 PN / Bedroom|13 căn / Units|64.46 - 66.36 m²\n2 PN / Bedrooms|45 căn / Units|83.39 - 89.99 m²\n3 PN / Bedrooms|76 căn / Units|134.49 - 221.92 m²\n4 PN / Bedrooms|8 căn / Units|225.66 m²"
    );
    $s10TbTophouse  = $parseSingleRow(theme_option('ldp_s10_tb_tophouse') ?: 'Tophouses|5 căn / Units|215.70 - 385.92 m²');
    $s10TbShopsLbl  = theme_option('ldp_s10_tb_shops_label') ?: 'Sản phẩm TMDV / Shops:';
    $s10TbShopsVal  = theme_option('ldp_s10_tb_shops_val') ?: '11 Cửa Hàng / Units';

    // 5. Đọc Repeater danh sách Mặt Bằng Tầng cho THÁP A và THÁP B
    $parseFloorRepeater = function (string $optionKey, array $defaultLabels, string $towerKey) use ($cleanLdpImgUrl, $normalizeFloorKey, $s10FloorDef1x, $s10FloorDef2x, $s10FloorDefMobile): array {
        $items = [];
        $raw = theme_option($optionKey);
        if (!empty($raw)) {
            $decoded = is_array($raw) ? $raw : json_decode((string) $raw, true);
            if (is_array($decoded)) {
                foreach ($decoded as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $f = [];
                    foreach ($row as $field) {
                        if (is_array($field) && isset($field['key'])) {
                            $f[$field['key']] = $field['value'] ?? '';
                        }
                    }
                    $label = trim((string) ($f['label'] ?? ''));
                    if ($label === '') {
                        continue;
                    }
                    $hasCustomImg = !empty($f['image']) && $f['image'] != '0' && $f['image'] != 'null';
                    $imgDesktop = $hasCustomImg ? $cleanLdpImgUrl($f['image']) : $s10FloorDef1x;
                    $img2x = $hasCustomImg ? '' : $s10FloorDef2x;
                    $imgMobile = !empty($f['image_mobile']) && $f['image_mobile'] != '0' && $f['image_mobile'] != 'null'
                        ? $cleanLdpImgUrl($f['image_mobile'])
                        : ($hasCustomImg ? '' : $s10FloorDefMobile);
                    $key = $normalizeFloorKey($label);
                    $sub = '';
                    if ($towerKey === 'tower-b') {
                        if ($key === 'TẦNG 10 - 16') {
                            $sub = 'Mặt bằng điển hình (7 tầng: 10F–16F)';
                        } elseif ($key === 'TẦNG 5 - 9') {
                            $sub = 'Mặt bằng điển hình (5 tầng: 5F–9F)';
                        }
                    }
                    $items[] = [
                        'key'          => $key,
                        'label'        => $label,
                        'sub'          => $sub,
                        'image'        => $imgDesktop,
                        'image_2x'     => $img2x,
                        'image_mobile' => $imgMobile,
                    ];
                }
            }
        }

        if (empty($items)) {
            foreach ($defaultLabels as $label) {
                $key = $normalizeFloorKey($label);
                $items[] = [
                    'key'          => $key,
                    'label'        => $label,
                    'sub'          => '',
                    'image'        => $s10FloorDef1x,
                    'image_2x'     => $s10FloorDef2x,
                    'image_mobile' => $s10FloorDefMobile,
                ];
            }
        }

        return $items;
    };

    $s10TaFloors = $parseFloorRepeater('ldp_s10_ta_floors', [
        'HẦM B2', 'HẦM B1', 'TẦNG TRỆT', 'TẦNG 2', 'TẦNG 3', 'TẦNG 4', 'TẦNG 5', 'TẦNG 6', 'TẦNG 7', 'TẦNG 8',
        'TẦNG 9', 'TẦNG 10', 'TẦNG 11', 'TẦNG 12', 'TẦNG 12A', 'TẦNG 14', 'TẦNG 15', 'TẦNG 16', 'ROOFTOP',
    ], 'tower-a');

    $s10TbFloors = $parseFloorRepeater('ldp_s10_tb_floors', [
        'HẦM B2', 'HẦM B1', 'TẦNG TRỆT', 'TẦNG 2', 'TẦNG 3', 'TẦNG 4', 'TẦNG 5 - 9', 'TẦNG 10 - 16',
        'TẦNG 17', 'TẦNG 18', 'ROOFTOP',
    ], 'tower-b');

    // Mặc định đánh dấu TẦNG TRỆT
    $findDefaultFloor = function (array $floors): int {
        foreach ($floors as $i => $f) {
            if (($f['key'] ?? '') === 'TẦNG TRỆT') {
                return (int) $i;
            }
        }
        return count($floors) > 1 ? 1 : 0;
    };
    $s10TaDefaultIdx = $findDefaultFloor($s10TaFloors);
    $s10TbDefaultIdx = $findDefaultFloor($s10TbFloors);

    $s10TaColSize = max(1, (int) ceil(count($s10TaFloors) / 2));
    $s10TaCols    = array_chunk($s10TaFloors, $s10TaColSize, true);

    $s10TbColSize = max(1, (int) ceil(count($s10TbFloors) / 2));
    $s10TbCols    = array_chunk($s10TbFloors, $s10TbColSize, true);

    // 6. Tọa độ SVG Polygon chuẩn CAD 1:1 cho Mặt Đứng Tương Tác THÁP A (2254×1457) & THÁP B (2254×1447)
    // Mỗi phần tử: [floorKey, codeLabel, points, tagRect[x,y,w,h], subNote]
    $s10TaPolys = [
        ['ROOFTOP',   'TUM T2', '1330,262 1792,262 1792,308 1864,308 1864,335 1330,335', [2012, 294, 162, 34], ''],
        ['TẦNG 16',   '16F',    '1344,335 1864,335 1864,407 1344,407',                   [2012, 365, 162, 35], ''],
        ['TẦNG 15',   '15F',    '1240,407 1864,407 1864,468 1240,468',                   [2012, 426, 162, 35], ''],
        ['TẦNG 14',   '14F',    '1160,468 1864,468 1864,526 1160,526',                   [2012, 484, 162, 34], ''],
        ['TẦNG 12A',  '12AF',   '1072,526 1864,526 1864,583 1072,583',                   [2012, 542, 162, 34], ''],
        ['TẦNG 12',   '12F',    '988,583 1864,583 1864,641 988,641',                     [2012, 599, 162, 34], ''],
        ['TẦNG 11',   '11F',    '916,641 1864,641 1864,699 916,699',                     [2012, 657, 162, 34], ''],
        ['TẦNG 10',   '10F',    '828,699 1864,699 1864,757 828,757',                     [2012, 714, 162, 34], ''],
        ['TẦNG 9',    '9F',     '728,757 1864,757 1864,815 728,815',                     [2012, 772, 162, 34], ''],
        ['TẦNG 8',    '8F',     '640,815 1864,815 1864,872 640,872',                     [2012, 829, 162, 34], ''],
        ['TẦNG 7',    '7F',     '570,872 1864,872 1864,930 570,930',                     [2012, 887, 162, 34], ''],
        ['TẦNG 6',    '6F',     '462,930 1864,930 1864,988 462,988',                     [2012, 944, 162, 34], ''],
        ['TẦNG 5',    '5F',     '252,988 1864,988 1864,1046 252,1046',                   [2012, 1001, 162, 34], ''],
        ['TẦNG 4',    '4F',     '222,1046 1864,1046 1864,1107 222,1107',                 [2012, 1062, 162, 34], ''],
        ['TẦNG 3',    '3F',     '146,1107 1894,1107 1894,1173 146,1173',                 [2012, 1126, 162, 36], ''],
        ['TẦNG 2',    '2F',     '146,1216 1896,1216 1896,1272 146,1272',                 [2012, 1226, 162, 34], ''],
        ['TẦNG TRỆT', 'GF',     '152,1272 1892,1272 1892,1354 152,1354',                 [2012, 1296, 162, 40], ''],
    ];

    $s10TbPolys = [
        ['ROOFTOP',      'TUM T1',  '1412,157 1882,157 1882,260 1052,260 1052,224 1412,224', [1992, 224, 162, 34],  ''],
        ['TẦNG 18',      '18F',     '1052,260 1882,260 1882,329 1052,329',                   [1992, 294, 162, 34],  ''],
        ['TẦNG 17',      '17F',     '1052,329 1882,329 1882,390 1052,390',                   [1992, 355, 162, 34],  ''],
        ['TẦNG 10 - 16', '10F–16F', '1052,390 1882,390 1882,780 1052,780',                   [1992, 410, 162, 374], 'Mặt bằng điển hình (7 tầng: 10F–16F)'],
        ['TẦNG 5 - 9',   '5F–9F',   '1052,780 1882,780 1882,1060 1052,1060',                 [1992, 807, 162, 260], 'Mặt bằng điển hình (5 tầng: 5F–9F)'],
        ['TẦNG 4',       '4F',      '1052,1060 1882,1060 1882,1120 1052,1120',               [1992, 1093, 162, 34], ''],
        ['TẦNG 3',       '3F',      '1006,1120 1922,1120 1922,1184 1006,1184',               [1992, 1156, 162, 36], ''],
        ['TẦNG 2',       '2F',      '1006,1225 1922,1225 1922,1280 1006,1280',               [1992, 1254, 162, 35], ''],
        ['TẦNG TRỆT',    'GF',      '1006,1280 1916,1280 1916,1360 1006,1360',               [1992, 1324, 162, 40], ''],
    ];
@endphp

<section
    class="s10-floorplan"
    id="master-plan"
    data-stage-mode="master"
    data-master-img="{{ $s10Map1x }}"
    data-master-img-2x="{{ $s10Map2x }}"
    data-master-img-mobile="{{ $s10MapMobile }}"
    data-master-alt="{{ $s10Title1 }} — {{ $s10TabMaster }}"
>
    {{-- Nền chia đôi full-bleed chuẩn mọi màn hình (1440px & 1920px) --}}
    <div class="s10-floorplan__bg-left" aria-hidden="true"></div>
    <div class="s10-floorplan__bg-right" aria-hidden="true"></div>

    <div class="s10-floorplan__inner">
        {{-- CỘT TRÁI (925×900): Mặt Bằng Tổng Thể (Tab Tổng Thể) / Mô Hình Mặt Đứng Tương Tác (Tab Tháp A & Tháp B) --}}
        <div class="s10-floorplan__stage js-reveal" id="s10-plan-stage" data-stage-mode="master">
            {{-- 1. Chế độ Mặt Bằng Tổng Thể --}}
            <div class="s10-stage-master" id="s10-stage-master">
                <picture class="s10-floorplan__picture" id="s10-plan-picture">
                    @if (!empty($s10MapMobile))
                        <source id="s10-plan-source-mobile" media="(max-width: 768px)" srcset="{{ $s10MapMobile }}" />
                    @else
                        <source id="s10-plan-source-mobile" media="(max-width: 768px)" srcset="{{ $s10Map1x }}" />
                    @endif
                    <source
                        id="s10-plan-source-desktop"
                        srcset="{{ !empty($s10Map2x) ? $s10Map1x . ' 925w, ' . $s10Map2x . ' 1850w' : $s10Map1x }}"
                        sizes="(max-width: 991px) 100vw, 65vw"
                    />
                    <img
                        id="s10-plan-img"
                        src="{{ $s10Map1x }}"
                        alt="{{ $s10Title1 }} — {{ $s10TabMaster }}"
                        class="s10-floorplan__img"
                        width="925"
                        height="900"
                        loading="lazy"
                        decoding="async"
                    />
                </picture>

                <button
                    type="button"
                    class="s10-floorplan__zoom-btn"
                    id="s10-plan-zoom-btn"
                    aria-label="Phóng to mặt bằng tổng thể"
                    title="Phóng to mặt bằng tổng thể"
                >
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                        <path d="M16.5 16.5L21 21M11 8v6M8 11h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            {{-- 2. Chế độ Mặt Đứng Tương Tác (THÁP A & THÁP B) --}}
            <div class="s10-elevation" id="s10-elevation-stage" aria-hidden="true">
                <div class="s10-elevation__topbar">
                    <div class="s10-elevation__hint">
                        <span class="s10-elevation__hint-dot" aria-hidden="true"></span>
                        <span class="s10-elevation__hint-desktop">Rê chuột &amp; nhấn chọn tầng trên mô hình để xem mặt bằng chi tiết</span>
                        <span class="s10-elevation__hint-mobile">Chạm tầng trên mô hình hoặc chọn tầng bên dưới</span>
                    </div>
                    <div class="s10-elevation__switcher" role="tablist" aria-label="Chọn tòa tháp">
                        <button type="button" class="s10-elevation__switch-btn is-active" data-switch-tower="tower-a" role="tab" aria-selected="true">
                            {{ $s10TabTa }}
                        </button>
                        <button type="button" class="s10-elevation__switch-btn" data-switch-tower="tower-b" role="tab" aria-selected="false">
                            {{ $s10TabTb }}
                        </button>
                    </div>
                </div>

                <div class="s10-elevation__board" id="s10-elevation-board">
                    {{-- Mô hình THÁP A (2254×1457) --}}
                    <div class="s10-elevation__view is-active" id="s10-elevation-tower-a" data-elevation-tower="tower-a">
                        <div class="s10-elevation__media s10-elevation__media--a">
                            <picture>
                                <source
                                    srcset="{{ $s10ElA1x }} 1500w, {{ $s10ElA2x }} 2254w"
                                    sizes="(max-width: 991px) 100vw, 62vw"
                                    type="image/webp"
                                />
                                <img
                                    src="{{ $s10ElA1x }}"
                                    alt="Mặt đứng tương tác {{ $s10TabTa }} — Triton Crown"
                                    class="s10-elevation__img"
                                    width="1500"
                                    height="970"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>

                            <svg
                                class="s10-elevation__svg"
                                viewBox="0 0 2254 1457"
                                preserveAspectRatio="xMidYMid meet"
                                role="img"
                                aria-label="Sơ đồ chọn tầng tương tác {{ $s10TabTa }}"
                            >
                                {{-- Vùng chuyển nhanh sang THÁP B (tòa mờ bên trái) --}}
                                <polygon
                                    class="s10-el-switch"
                                    data-switch-tower="tower-b"
                                    data-switch-label="Chuyển sang xem {{ $s10TabTb }} (18 tầng)"
                                    points="185,108 1046,108 1046,568 985,568 985,638 912,638 912,695 824,695 824,754 724,754 724,812 636,812 636,870 566,870 566,928 458,928 458,986 248,986 248,1044 185,1044"
                                />

                                {{-- Tầng kỹ thuật (chỉ hiển thị thông tin, không có mặt bằng căn hộ) --}}
                                <g class="s10-el-tech" data-tech-label="Tầng kỹ thuật (không bố trí căn hộ)">
                                    <polygon class="s10-el-tech__slab" points="138,1173 1916,1173 1916,1216 138,1216" />
                                    <rect class="s10-el-tech__tag" x="2012" y="1168" width="168" height="34" rx="4" />
                                </g>

                                {{-- 17 tầng tương tác THÁP A (ROOFTOP, 16F..3F, 2F, GF) --}}
                                @foreach ($s10TaPolys as $poly)
                                    <g
                                        class="s10-el-floor"
                                        data-tower="tower-a"
                                        data-floor-key="{{ $poly[0] }}"
                                        data-floor-code="{{ $poly[1] }}"
                                        data-floor-sub="{{ $poly[4] }}"
                                        tabindex="0"
                                        role="button"
                                        aria-label="Xem mặt bằng {{ $poly[0] }} — {{ $s10TabTa }}"
                                    >
                                        <polygon class="s10-el-floor__slab" points="{{ $poly[2] }}" />
                                        <rect class="s10-el-floor__tag" x="{{ $poly[3][0] }}" y="{{ $poly[3][1] }}" width="{{ $poly[3][2] }}" height="{{ $poly[3][3] }}" rx="5" />
                                    </g>
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    {{-- Mô hình THÁP B (2254×1447) --}}
                    <div class="s10-elevation__view" id="s10-elevation-tower-b" data-elevation-tower="tower-b">
                        <div class="s10-elevation__media s10-elevation__media--b">
                            <picture>
                                <source
                                    srcset="{{ $s10ElB1x }} 1500w, {{ $s10ElB2x }} 2254w"
                                    sizes="(max-width: 991px) 100vw, 62vw"
                                    type="image/webp"
                                />
                                <img
                                    src="{{ $s10ElB1x }}"
                                    alt="Mặt đứng tương tác {{ $s10TabTb }} — Triton Crown"
                                    class="s10-elevation__img"
                                    width="1500"
                                    height="963"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>

                            <svg
                                class="s10-elevation__svg"
                                viewBox="0 0 2254 1447"
                                preserveAspectRatio="xMidYMid meet"
                                role="img"
                                aria-label="Sơ đồ chọn tầng tương tác {{ $s10TabTb }}"
                            >
                                {{-- Vùng chuyển nhanh sang THÁP A (tòa mờ bên trái) --}}
                                <polygon
                                    class="s10-el-switch"
                                    data-switch-tower="tower-a"
                                    data-switch-label="Chuyển sang xem {{ $s10TabTa }} (16 tầng)"
                                    points="240,280 995,280 995,1356 240,1356"
                                />

                                {{-- Tầng kỹ thuật --}}
                                <g class="s10-el-tech" data-tech-label="Tầng kỹ thuật (không bố trí căn hộ)">
                                    <polygon class="s10-el-tech__slab" points="1004,1184 1938,1184 1938,1225 1004,1225" />
                                    <rect class="s10-el-tech__tag" x="1992" y="1196" width="168" height="34" rx="4" />
                                </g>

                                {{-- 19 tầng tương tác THÁP B (ROOFTOP, 18F..3F, 2F, GF) --}}
                                @foreach ($s10TbPolys as $poly)
                                    <g
                                        class="s10-el-floor"
                                        data-tower="tower-b"
                                        data-floor-key="{{ $poly[0] }}"
                                        data-floor-code="{{ $poly[1] }}"
                                        data-floor-sub="{{ $poly[4] }}"
                                        tabindex="0"
                                        role="button"
                                        aria-label="Xem mặt bằng {{ $poly[0] }} — {{ $s10TabTb }}"
                                    >
                                        <polygon class="s10-el-floor__slab" points="{{ $poly[2] }}" />
                                        <rect class="s10-el-floor__tag" x="{{ $poly[3][0] }}" y="{{ $poly[3][1] }}" width="{{ $poly[3][2] }}" height="{{ $poly[3][3] }}" rx="5" />
                                    </g>
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    {{-- Tooltip nổi động theo tầng đang rê chuột --}}
                    <div class="s10-el-tooltip" id="s10-el-tooltip" aria-hidden="true">
                        <div class="s10-el-tooltip__title" id="s10-el-tooltip-title"></div>
                        <div class="s10-el-tooltip__sub" id="s10-el-tooltip-sub"></div>
                        <div class="s10-el-tooltip__cta" id="s10-el-tooltip-cta">Nhấn để xem mặt bằng →</div>
                    </div>
                </div>

                {{-- Thanh chọn nhanh Tầng Hầm ngay dưới cốt vỉa hè --}}
                <div class="s10-elevation__bottombar">
                    <span class="s10-elevation__basement-label">Tầng hầm (dưới vỉa hè):</span>
                    <div class="s10-elevation__basement-btns">
                        <button type="button" class="s10-elevation__basement-btn" data-basement-key="HẦM B1">HẦM B1</button>
                        <button type="button" class="s10-elevation__basement-btn" data-basement-key="HẦM B2">HẦM B2</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI (515×900): Tiêu đề & 3 Tab Accordion (TỔNG THỂ / THÁP A / THÁP B) --}}
        <div class="s10-floorplan__panel">
            <header class="s10-floorplan__header js-reveal">
                <h2 class="s10-floorplan__title">
                    <span class="s10-floorplan__title-line">{{ $s10Title1 }}</span>
                    <span class="s10-floorplan__title-line">{{ $s10Title2 }}</span>
                </h2>
            </header>

            <div class="s10-acc" id="s10-accordion">
                {{-- TAB 1: TỔNG THỂ (Mở mặc định) --}}
                <div class="s10-acc__item is-open" data-acc-key="master">
                    <button
                        type="button"
                        class="s10-acc__trigger"
                        aria-expanded="true"
                        aria-controls="s10-panel-master"
                    >
                        <span>{{ $s10TabMaster }}</span>
                        <span class="s10-acc__caret" aria-hidden="true"></span>
                    </button>

                    <div class="s10-acc__panel" id="s10-panel-master">
                        <div class="s10-acc__panel-inner">
                            <div class="s10-master-specs">
                                {{-- Khối THÁP A --}}
                                <div class="s10-tower">
                                    <h3 class="s10-tower__heading">
                                        <strong>{{ $s10TaHeadVi }}</strong>
                                        <span>{{ $s10TaHeadEn }}</span>
                                        <span class="s10-tower__dash">-</span>
                                        <strong>{{ $s10TaFloorsVi }}</strong>
                                        <span>{{ $s10TaFloorsEn }}</span>
                                    </h3>

                                    <p class="s10-tower__bullet s10-tower__bullet--sig">
                                        <span>{{ $s10TaSigTitle }}</span>
                                        <span class="s10-tower__sig-count">{{ $s10TaSigCount }}</span>
                                    </p>

                                    <div class="s10-tower__table">
                                        @foreach ($s10TaSigRows as $row)
                                            <div class="s10-tower__row">
                                                <span class="s10-tower__col s10-tower__col--type">{{ $row['type'] }}</span>
                                                <span class="s10-tower__col s10-tower__col--count">{{ $row['count'] }}</span>
                                                <span class="s10-tower__col s10-tower__col--area">{{ $row['area'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="s10-tower__row s10-tower__row--bullet">
                                        <span class="s10-tower__col s10-tower__col--type">{{ $s10TaTophouse['type'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--count">{{ $s10TaTophouse['count'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--area">{{ $s10TaTophouse['area'] }}</span>
                                    </div>

                                    <p class="s10-tower__bullet">{{ $s10TaLimTitle }}</p>

                                    <div class="s10-tower__row">
                                        <span class="s10-tower__col s10-tower__col--type">{{ $s10TaShophouse['type'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--count">{{ $s10TaShophouse['count'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--area">{{ $s10TaShophouse['area'] }}</span>
                                    </div>

                                    <div class="s10-tower__shops">
                                        <span class="s10-tower__shops-label">{{ $s10TaShopsLbl }}</span>
                                        <span class="s10-tower__shops-val">{{ $s10TaShopsVal }}</span>
                                    </div>
                                </div>

                                <div class="s10-master-specs__divider" aria-hidden="true"></div>

                                {{-- Khối THÁP B --}}
                                <div class="s10-tower">
                                    <h3 class="s10-tower__heading">
                                        <strong>{{ $s10TbHeadVi }}</strong>
                                        <span>{{ $s10TbHeadEn }}</span>
                                        <span class="s10-tower__dash">-</span>
                                        <strong>{{ $s10TbFloorsVi }}</strong>
                                        <span>{{ $s10TbFloorsEn }}</span>
                                    </h3>

                                    <p class="s10-tower__bullet s10-tower__bullet--sig">
                                        <span>{{ $s10TbSigTitle }}</span>
                                        <span class="s10-tower__sig-count">{{ $s10TbSigCount }}</span>
                                    </p>

                                    <div class="s10-tower__table">
                                        @foreach ($s10TbSigRows as $row)
                                            <div class="s10-tower__row">
                                                <span class="s10-tower__col s10-tower__col--type">{{ $row['type'] }}</span>
                                                <span class="s10-tower__col s10-tower__col--count">{{ $row['count'] }}</span>
                                                <span class="s10-tower__col s10-tower__col--area">{{ $row['area'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="s10-tower__row s10-tower__row--bullet">
                                        <span class="s10-tower__col s10-tower__col--type">{{ $s10TbTophouse['type'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--count">{{ $s10TbTophouse['count'] }}</span>
                                        <span class="s10-tower__col s10-tower__col--area">{{ $s10TbTophouse['area'] }}</span>
                                    </div>

                                    <div class="s10-tower__shops">
                                        <span class="s10-tower__shops-label">{{ $s10TbShopsLbl }}</span>
                                        <span class="s10-tower__shops-val">{{ $s10TbShopsVal }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 2: THÁP A (Danh sách Mặt bằng tầng đồng bộ 2 chiều với Mô hình mặt đứng) --}}
                <div class="s10-acc__item" data-acc-key="tower-a" data-tower-label="{{ $s10TabTa }}">
                    <button
                        type="button"
                        class="s10-acc__trigger"
                        aria-expanded="false"
                        aria-controls="s10-panel-tower-a"
                    >
                        <span>{{ $s10TabTa }}</span>
                        <span class="s10-acc__caret" aria-hidden="true"></span>
                    </button>

                    <div class="s10-acc__panel" id="s10-panel-tower-a">
                        <div class="s10-acc__panel-inner">
                            <p class="s10-floors-note">Rê chuột hoặc nhấn chọn tầng trên mô hình bên trái hoặc danh sách dưới đây:</p>
                            <div class="s10-floors-grid">
                                @foreach ($s10TaCols as $colItems)
                                    <div class="s10-floors-col">
                                        @foreach ($colItems as $idx => $floor)
                                            <button
                                                type="button"
                                                class="s10-floor-btn{{ $idx === $s10TaDefaultIdx ? ' is-active' : '' }}"
                                                data-tower="tower-a"
                                                data-floor-idx="{{ $idx }}"
                                                data-floor-key="{{ $floor['key'] }}"
                                                data-floor-label="{{ $floor['label'] }}"
                                                data-floor-sub="{{ $floor['sub'] }}"
                                                data-floor-img="{{ $floor['image'] }}"
                                                data-floor-img-2x="{{ $floor['image_2x'] }}"
                                                data-floor-img-mobile="{{ $floor['image_mobile'] }}"
                                                data-floor-alt="{{ $s10TabTa }} — {{ $floor['label'] }}"
                                            >
                                                {{ $floor['label'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 3: THÁP B (Danh sách Mặt bằng tầng đồng bộ 2 chiều với Mô hình mặt đứng) --}}
                <div class="s10-acc__item" data-acc-key="tower-b" data-tower-label="{{ $s10TabTb }}">
                    <button
                        type="button"
                        class="s10-acc__trigger"
                        aria-expanded="false"
                        aria-controls="s10-panel-tower-b"
                    >
                        <span>{{ $s10TabTb }}</span>
                        <span class="s10-acc__caret" aria-hidden="true"></span>
                    </button>

                    <div class="s10-acc__panel" id="s10-panel-tower-b">
                        <div class="s10-acc__panel-inner">
                            <p class="s10-floors-note">Rê chuột hoặc nhấn chọn tầng trên mô hình bên trái hoặc danh sách dưới đây:</p>
                            <div class="s10-floors-grid">
                                @foreach ($s10TbCols as $colItems)
                                    <div class="s10-floors-col">
                                        @foreach ($colItems as $idx => $floor)
                                            <button
                                                type="button"
                                                class="s10-floor-btn{{ $idx === $s10TbDefaultIdx ? ' is-active' : '' }}"
                                                data-tower="tower-b"
                                                data-floor-idx="{{ $idx }}"
                                                data-floor-key="{{ $floor['key'] }}"
                                                data-floor-label="{{ $floor['label'] }}"
                                                data-floor-sub="{{ $floor['sub'] }}"
                                                data-floor-img="{{ $floor['image'] }}"
                                                data-floor-img-2x="{{ $floor['image_2x'] }}"
                                                data-floor-img-mobile="{{ $floor['image_mobile'] }}"
                                                data-floor-alt="{{ $s10TabTb }} — {{ $floor['label'] }}"
                                            >
                                                {{ $floor['label'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal / Lightbox Xem Mặt Bằng Chi Tiết Full-Size (có điều hướng tầng ◀ ▶, dải chọn tầng nhanh & phóng to) --}}
    <div class="s10-lightbox" id="s10-plan-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Xem mặt bằng chi tiết">
        <div class="s10-lightbox__backdrop" id="s10-lightbox-backdrop"></div>
        <div class="s10-lightbox__dialog">
            <div class="s10-lightbox__header">
                <div class="s10-lightbox__title-group">
                    <h3 class="s10-lightbox__caption" id="s10-lightbox-caption"></h3>
                    <span class="s10-lightbox__sub" id="s10-lightbox-sub"></span>
                </div>
                <div class="s10-lightbox__tools">
                    <span class="s10-lightbox__counter" id="s10-lightbox-counter"></span>
                    <button type="button" class="s10-lightbox__zoom" id="s10-lightbox-zoom" aria-label="Phóng to / thu nhỏ" title="Phóng to / thu nhỏ">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                            <path d="M16.5 16.5L21 21M11 8v6M8 11h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                    </button>
                    <button type="button" class="s10-lightbox__close" id="s10-lightbox-close" aria-label="Đóng">&times;</button>
                </div>
            </div>

            <div class="s10-lightbox__body" id="s10-lightbox-body">
                <button type="button" class="s10-lightbox__nav s10-lightbox__nav--prev" id="s10-lightbox-prev" aria-label="Tầng trước">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M15 5L8 12L15 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <div class="s10-lightbox__canvas" id="s10-lightbox-canvas">
                    <img src="" alt="" class="s10-lightbox__img" id="s10-lightbox-img" decoding="async" />
                </div>

                <button type="button" class="s10-lightbox__nav s10-lightbox__nav--next" id="s10-lightbox-next" aria-label="Tầng tiếp theo">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 5L16 12L9 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

            <div class="s10-lightbox__strip" id="s10-lightbox-strip" role="tablist" aria-label="Chọn nhanh tầng khác"></div>
        </div>
    </div>
</section>
