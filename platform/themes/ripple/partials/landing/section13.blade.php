<!-- Section 13: Thư Viện Hình Ảnh & Video (design: PDF y 12616.09–13516.09, 1440×900) -->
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

    // 1. Tiêu đề & Nhãn 2 Tab
    $s13Title    = theme_option('ldp_s13_title') ?: 'THƯ VIỆN';
    $s13TabImg   = theme_option('ldp_s13_tab_images') ?: 'HÌNH ẢNH';
    $s13TabVideo = theme_option('ldp_s13_tab_videos') ?: 'VIDEO';

    // 2. Đọc danh sách Hình ảnh động từ Theme Options Repeater (không giới hạn số lượng)
    $s13Images = [];
    $s13ImagesRaw = theme_option('ldp_s13_images');
    if (!empty($s13ImagesRaw)) {
        $decoded = is_array($s13ImagesRaw) ? $s13ImagesRaw : json_decode($s13ImagesRaw, true);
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
                $imgMobileUrl = $cleanLdpImgUrl($item['image_mobile'] ?? '');
                $s13Images[] = [
                    'image'        => $imgUrl,
                    'image_mobile' => $imgMobileUrl,
                    'title'        => $item['title'] ?? '',
                ];
            }
        }
    }

    // Mặc định hiển thị lưới 12 ô (4 cột × 3 hàng) chuẩn thiết kế PDF nếu chưa thêm trong Repeater
    if (empty($s13Images)) {
        for ($i = 1; $i <= 12; $i++) {
            $s13Images[] = [
                'image'        => '',
                'image_mobile' => '',
                'title'        => '',
            ];
        }
    }

    // 3. Đọc danh sách Video động từ Theme Options Repeater (không giới hạn số lượng)
    $s13Videos = [];
    $s13VideosRaw = theme_option('ldp_s13_videos');
    if (!empty($s13VideosRaw)) {
        $decoded = is_array($s13VideosRaw) ? $s13VideosRaw : json_decode($s13VideosRaw, true);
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
                $thumbUrl = $cleanLdpImgUrl($item['thumb'] ?? '');
                $thumbMobileUrl = $cleanLdpImgUrl($item['thumb_mobile'] ?? '');
                $s13Videos[] = [
                    'thumb'        => $thumbUrl,
                    'thumb_mobile' => $thumbMobileUrl,
                    'video_url'    => $item['video_url'] ?? '',
                    'title'        => $item['title'] ?? '',
                ];
            }
        }
    }

    if (empty($s13Videos)) {
        for ($i = 1; $i <= 12; $i++) {
            $s13Videos[] = [
                'thumb'        => '',
                'thumb_mobile' => '',
                'video_url'    => '',
                'title'        => '',
            ];
        }
    }
@endphp

<section class="s13-gallery" id="gallery">
    <div class="s13-gallery__container">
        <!-- Tiêu đề chính: THƯ VIỆN -->
        <header class="s13-gallery__header js-reveal">
            <h2 class="s13-gallery__title">{{ $s13Title }}</h2>

            <!-- 2 Tab điều hướng: HÌNH ẢNH | VIDEO -->
            <div class="s13-gallery__tabs" role="tablist" aria-label="{{ $s13Title }}">
                <button
                    type="button"
                    class="s13-gallery__tab is-active"
                    data-gallery-tab="images"
                    role="tab"
                    aria-selected="true"
                >
                    <span>{{ $s13TabImg }}</span>
                </button>
                <button
                    type="button"
                    class="s13-gallery__tab"
                    data-gallery-tab="videos"
                    role="tab"
                    aria-selected="false"
                >
                    <span>{{ $s13TabVideo }}</span>
                </button>
            </div>
        </header>

        <!-- Panel 1: Lưới HÌNH ẢNH -->
        <div
            class="s13-gallery__panel is-active js-reveal"
            data-gallery-panel="images"
            role="tabpanel"
            style="transition-delay: 0.12s;"
        >
            <div class="s13-gallery__grid">
                @foreach ($s13Images as $idx => $item)
                    @php
                        $primaryImg = !empty($item['image']) ? $item['image'] : ($item['image_mobile'] ?? '');
                        $mobileImg  = $item['image_mobile'] ?? '';
                    @endphp
                    <div
                        class="s13-gallery__item{{ !empty($primaryImg) ? ' has-media' : '' }}"
                        @if (!empty($primaryImg))
                            data-lightbox-src="{{ $primaryImg }}"
                            data-lightbox-title="{{ $item['title'] }}"
                            role="button"
                            tabindex="0"
                        @endif
                    >
                        @if (!empty($primaryImg))
                            <picture>
                                @if (!empty($mobileImg))
                                    <source media="(max-width: 768px)" srcset="{{ $mobileImg }}" />
                                @endif
                                <img
                                    src="{{ $primaryImg }}"
                                    alt="{{ $item['title'] ?: ($s13Title . ' ' . ($idx + 1)) }}"
                                    class="s13-gallery__img"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>
                            @if (!empty($item['title']))
                                <div class="s13-gallery__item-caption">
                                    <span>{{ $item['title'] }}</span>
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Panel 2: Lưới VIDEO -->
        <div
            class="s13-gallery__panel"
            data-gallery-panel="videos"
            role="tabpanel"
            hidden
        >
            <div class="s13-gallery__grid">
                @foreach ($s13Videos as $idx => $video)
                    @php
                        $primaryThumb = !empty($video['thumb']) ? $video['thumb'] : ($video['thumb_mobile'] ?? '');
                        $mobileThumb  = $video['thumb_mobile'] ?? '';
                    @endphp
                    <div
                        class="s13-gallery__item s13-gallery__item--video{{ (!empty($primaryThumb) || !empty($video['video_url'])) ? ' has-media' : '' }}"
                        @if (!empty($video['video_url']))
                            data-video-url="{{ $video['video_url'] }}"
                            data-lightbox-title="{{ $video['title'] }}"
                            role="button"
                            tabindex="0"
                        @elseif (!empty($primaryThumb))
                            data-lightbox-src="{{ $primaryThumb }}"
                            data-lightbox-title="{{ $video['title'] }}"
                            role="button"
                            tabindex="0"
                        @endif
                    >
                        @if (!empty($primaryThumb))
                            <picture>
                                @if (!empty($mobileThumb))
                                    <source media="(max-width: 768px)" srcset="{{ $mobileThumb }}" />
                                @endif
                                <img
                                    src="{{ $primaryThumb }}"
                                    alt="{{ $video['title'] ?: ('Video ' . ($idx + 1)) }}"
                                    class="s13-gallery__img"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </picture>
                        @endif

                        @if (!empty($video['video_url']))
                            <span class="s13-gallery__play-icon" aria-hidden="true">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="24" cy="24" r="23" fill="rgba(164, 35, 34, 0.85)" stroke="#ffedde" stroke-width="1.5"/>
                                    <path d="M20 16.5L32 24L20 31.5V16.5Z" fill="#ffedde"/>
                                </svg>
                            </span>
                        @endif

                        @if (!empty($video['title']))
                            <div class="s13-gallery__item-caption">
                                <span>{{ $video['title'] }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Lightbox Modal xem ảnh / video phóng to -->
    <div class="s13-lightbox" id="s13-lightbox" aria-hidden="true">
        <div class="s13-lightbox__backdrop" id="s13-lightbox-backdrop"></div>
        <div class="s13-lightbox__dialog" role="dialog" aria-modal="true">
            <button
                type="button"
                class="s13-lightbox__close"
                id="s13-lightbox-close"
                aria-label="Đóng"
            >&times;</button>
            <div class="s13-lightbox__body" id="s13-lightbox-body"></div>
            <p class="s13-lightbox__caption" id="s13-lightbox-caption"></p>
        </div>
    </div>
</section>
