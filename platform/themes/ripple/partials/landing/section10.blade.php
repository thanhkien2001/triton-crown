<!-- Section 10: Mặt Bằng Tổng Thể & Mặt Bằng Tầng (Option 2: LANDING PAGE op2.pdf Page 2, 1440×900) -->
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

    // 2. Ảnh Mặt Bằng Tổng Thể & Ảnh Mặt Bằng Tầng mặc định (Desktop 1x/2x + Mobile tùy chọn)
    $s10Map1x       = $cleanLdpImgUrl(theme_option('ldp_s10_map_img'), 'themes/ripple/images/landing/s10-master-plan.webp');
    $s10Map2x       = $cleanLdpImgUrl(theme_option('ldp_s10_map_img_2x'), 'themes/ripple/images/landing/s10-master-plan-2x.webp');
    $s10MapMobile   = $cleanLdpImgUrl(theme_option('ldp_s10_map_img_mobile'), '');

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
    $parseFloorRepeater = function (string $optionKey, array $defaultLabels) use ($cleanLdpImgUrl, $s10FloorDef1x, $s10FloorDef2x, $s10FloorDefMobile): array {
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
                    $items[] = [
                        'label'        => $label,
                        'image'        => $imgDesktop,
                        'image_2x'     => $img2x,
                        'image_mobile' => $imgMobile,
                    ];
                }
            }
        }

        if (empty($items)) {
            foreach ($defaultLabels as $label) {
                $items[] = [
                    'label'        => $label,
                    'image'        => $s10FloorDef1x,
                    'image_2x'     => $s10FloorDef2x,
                    'image_mobile' => $s10FloorDefMobile,
                ];
            }
        }

        return $items;
    };

    $s10TaFloors = $parseFloorRepeater('ldp_s10_ta_floors', [
        'BASEMENT', 'TẦNG 1', 'TẦNG 2', 'TẦNG 3', 'TẦNG 4', 'TẦNG 5', 'TẦNG 6', 'TẦNG 7', 'TẦNG 8',
        'TẦNG 9', 'TẦNG 10', 'TẦNG 11', 'TẦNG 12', 'TẦNG 12A', 'TẦNG 14', 'TẦNG 15', 'TẦNG 16', 'ROOFTOP FLOOR PLAN',
    ]);

    $s10TbFloors = $parseFloorRepeater('ldp_s10_tb_floors', [
        'BASEMENT', 'TẦNG 1', 'TẦNG 2', 'TẦNG 3', 'TẦNG 4', 'TẦNG 5', 'TẦNG 6', 'TẦNG 7', 'TẦNG 8', 'TẦNG 9',
        'TẦNG 10', 'TẦNG 11', 'TẦNG 12', 'TẦNG 12A', 'TẦNG 14', 'TẦNG 15', 'TẦNG 16', 'TẦNG 17', 'TẦNG 18', 'ROOFTOP FLOOR PLAN',
    ]);

    // Mặc định chọn TẦNG TRỆT (nếu không có thì tầng thứ 2 / tầng đầu tiên)
    $findDefaultFloor = function (array $floors): int {
        foreach ($floors as $i => $f) {
            if (preg_match('/TR[ỆE]T|TẦNG 1$/iu', $f['label'])) {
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
@endphp

<section
    class="s10-floorplan"
    id="master-plan"
    data-master-img="{{ $s10Map1x }}"
    data-master-img-2x="{{ $s10Map2x }}"
    data-master-img-mobile="{{ $s10MapMobile }}"
    data-master-alt="{{ $s10Title1 }} — {{ $s10TabMaster }}"
>
    {{-- Nền chia đôi full-bleed chuẩn mọi màn hình (1440px & 1920px) --}}
    <div class="s10-floorplan__bg-left" aria-hidden="true"></div>
    <div class="s10-floorplan__bg-right" aria-hidden="true"></div>

    <div class="s10-floorplan__inner">
        {{-- CỘT TRÁI (925×900): Hiển thị Mặt Bằng Tổng Thể hoặc Mặt Bằng Tầng đang chọn --}}
        <div class="s10-floorplan__stage js-reveal" id="s10-plan-stage">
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
                aria-label="Phóng to mặt bằng"
                title="Phóng to mặt bằng"
            >
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                    <path d="M16.5 16.5L21 21M11 8v6M8 11h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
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

                {{-- TAB 2: THÁP A (Danh sách Mặt bằng tầng 2 cột) --}}
                <div class="s10-acc__item" data-acc-key="tower-a">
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
                            <div class="s10-floors-grid">
                                @foreach ($s10TaCols as $colItems)
                                    <div class="s10-floors-col">
                                        @foreach ($colItems as $idx => $floor)
                                            <button
                                                type="button"
                                                class="s10-floor-btn{{ $idx === $s10TaDefaultIdx ? ' is-active' : '' }}"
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

                {{-- TAB 3: THÁP B (Danh sách Mặt bằng tầng 2 cột) --}}
                <div class="s10-acc__item" data-acc-key="tower-b">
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
                            <div class="s10-floors-grid">
                                @foreach ($s10TbCols as $colItems)
                                    <div class="s10-floors-col">
                                        @foreach ($colItems as $idx => $floor)
                                            <button
                                                type="button"
                                                class="s10-floor-btn{{ $idx === $s10TbDefaultIdx ? ' is-active' : '' }}"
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

    {{-- Lightbox phóng to mặt bằng --}}
    <div class="s10-lightbox" id="s10-plan-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Xem phóng to mặt bằng">
        <div class="s10-lightbox__backdrop" id="s10-lightbox-backdrop"></div>
        <div class="s10-lightbox__dialog">
            <button type="button" class="s10-lightbox__close" id="s10-lightbox-close" aria-label="Đóng">&times;</button>
            <img src="" alt="" class="s10-lightbox__img" id="s10-lightbox-img" />
            <p class="s10-lightbox__caption" id="s10-lightbox-caption"></p>
        </div>
    </div>
</section>
