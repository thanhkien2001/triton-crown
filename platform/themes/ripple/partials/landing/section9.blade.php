<!-- Section 9: Đa Dạng Sản Phẩm Cho Mọi Nhu Cầu (design: PDF y 8566.00–9466.00, 1440×900) -->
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

    // 1. Tiêu đề chính Section 9
    $s9Title = theme_option('ldp_s9_title') ?: 'ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU';

    // 2. Danh sách 3 Dòng sản phẩm (Mặc định Card 2 - SKY RESIDENCES mở rộng theo đúng thiết kế PDF)
    $s9Products = [
        [
            'key'        => 'signature',
            'active'     => false,
            'img_1x'     => $resolveLdpImg('ldp_s9_p1_img', 'themes/ripple/images/landing/s9-card-1.webp'),
            'img_2x'     => $resolveLdpImg('ldp_s9_p1_img_2x', 'themes/ripple/images/landing/s9-card-1-2x.webp'),
            'img_mobile' => $resolveLdpImg('ldp_s9_p1_img_mobile', ''),
            'title_1'    => theme_option('ldp_s9_p1_title1') ?: 'SIGNATURE',
            'title_2'    => theme_option('ldp_s9_p1_title2') ?: 'RESIDENCES',
            'desc'       => theme_option('ldp_s9_p1_desc') ?: 'Bộ sưu tập căn hộ hạng sang từ 1 – 4 phòng ngủ với thiết kế không gian mở tinh tế, đón trọn ánh sáng tự nhiên và tầm nhìn khoáng đạt về Hồ Bán Nguyệt.',
        ],
        [
            'key'        => 'sky',
            'active'     => true,
            'img_1x'     => $resolveLdpImg('ldp_s9_p2_img', 'themes/ripple/images/landing/s9-card-2.webp'),
            'img_2x'     => $resolveLdpImg('ldp_s9_p2_img_2x', 'themes/ripple/images/landing/s9-card-2-2x.webp'),
            'img_mobile' => $resolveLdpImg('ldp_s9_p2_img_mobile', ''),
            'title_1'    => theme_option('ldp_s9_p2_title1') ?: 'SKY',
            'title_2'    => theme_option('ldp_s9_p2_title2') ?: 'RESIDENCES',
            'desc'       => theme_option('ldp_s9_p2_desc') ?: 'Giới hạn chỉ 7 căn, diện tích 215 – 385,92 m², không gian sống biệt lập cùng tầm nhìn khoáng đạt bao trọn đô thị cho những chủ nhân danh giá.',
        ],
        [
            'key'        => 'shops',
            'active'     => false,
            'img_1x'     => $resolveLdpImg('ldp_s9_p3_img', 'themes/ripple/images/landing/s9-card-3.webp'),
            'img_2x'     => $resolveLdpImg('ldp_s9_p3_img_2x', 'themes/ripple/images/landing/s9-card-3-2x.webp'),
            'img_mobile' => $resolveLdpImg('ldp_s9_p3_img_mobile', ''),
            'title_1'    => theme_option('ldp_s9_p3_title1') ?: 'CROWN',
            'title_2'    => theme_option('ldp_s9_p3_title2') ?: 'SHOPS',
            'desc'       => theme_option('ldp_s9_p3_desc') ?: '28 sản phẩm thương mại dịch vụ và 04 Shophouses phiên bản giới hạn tọa lạc ngay khối đế 4 mặt tiền đường sầm uất bậc nhất trung tâm Phú Mỹ Hưng 2.0.',
        ],
    ];
@endphp

<section class="s9-products" id="products">
    <div class="s9-products__container">
        <!-- Tiêu đề chính -->
        <header class="s9-products__header js-reveal">
            <h2 class="s9-products__title">{{ $s9Title }}</h2>
        </header>

        <!-- 3 Khối sản phẩm (Accordion tương tác mượt mà, mặc định mở rộng SKY RESIDENCES chuẩn PDF) -->
        <div class="s9-products__grid" id="s9-products-grid">
            @foreach ($s9Products as $index => $item)
                <article
                    class="s9-card s9-card--{{ $item['key'] }}{{ $item['active'] ? ' is-active' : '' }} js-reveal"
                    data-card-index="{{ $index }}"
                >
                    <div class="s9-card__media">
                        <picture>
                            @if (!empty($item['img_mobile']))
                                <source media="(max-width: 768px)" srcset="{{ $item['img_mobile'] }}" />
                            @endif
                            <source
                                srcset="{{ !empty($item['img_2x']) ? $item['img_1x'] . ' 1440w, ' . $item['img_2x'] . ' 2400w' : $item['img_1x'] }}"
                                sizes="(max-width: 768px) 100vw, 55vw"
                                type="image/webp"
                            />
                            <img
                                src="{{ $item['img_1x'] }}"
                                alt="{{ $item['title_1'] }} {{ $item['title_2'] }}"
                                class="s9-card__img"
                                width="1440"
                                height="1000"
                                loading="lazy"
                                decoding="async"
                            />
                        </picture>
                        <div class="s9-card__overlay"></div>
                    </div>

                    <div class="s9-card__content">
                        <h3 class="s9-card__title">
                            <span>{{ $item['title_1'] }}</span>
                            <span>{{ $item['title_2'] }}</span>
                        </h3>

                        @if (!empty($item['desc']))
                            <p class="s9-card__desc">{{ $item['desc'] }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
