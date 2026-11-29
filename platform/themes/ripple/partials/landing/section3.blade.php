<!-- Section 3: Tài Sản Truyền Đời Bên Hồ Bán Nguyệt (design: PDF y 1800–2700) -->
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

    // 1. Đọc ảnh nền & họa tiết gợn sóng từ Theme Options
    $s3Bg1x        = $resolveLdpImg('ldp_s3_bg_1x', 'themes/ripple/images/landing/sec3-heritage-bg.jpg');
    $s3Bg2x        = $resolveLdpImg('ldp_s3_bg_2x', 'themes/ripple/images/landing/sec3-heritage-bg-2x.jpg');
    $s3BgMobile    = $resolveLdpImg('ldp_s3_bg_mobile', '');
    $s3HasMobileBg = !empty($s3BgMobile);
    $s3Wave        = $resolveLdpImg('ldp_s3_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');

    // 2. Đọc nội dung tiêu đề từ Theme Options
    $s3TitleLine1 = theme_option('ldp_s3_title_line1') ?: 'TÀI SẢN';
    $s3TitleLine2 = theme_option('ldp_s3_title_line2') ?: 'TRUYỀN ĐỜI';
    $s3Subtitle   = theme_option('ldp_s3_subtitle') ?: 'BÊN HỒ BÁN NGUYỆT';
@endphp

<section
    class="heritage-section{{ $s3HasMobileBg ? ' heritage-section--has-mobile-bg' : '' }}"
    id="heritage"
    style="--s3-bg: url('{{ $s3Bg1x }}'); --s3-bg-2x: url('{{ $s3Bg2x }}');@if ($s3HasMobileBg) --s3-bg-mobile: url('{{ $s3BgMobile }}');@endif"
>
    {{-- Left Wave Pattern Overlay (AI_Image.psd / Fm68) --}}
    <img
        src="{{ $s3Wave }}"
        alt=""
        class="heritage-wave"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    <div class="heritage-container">
        <h2 class="heritage-title js-reveal">
            <span class="heritage-title__line">{{ $s3TitleLine1 }}</span>
            <span class="heritage-title__line">{{ $s3TitleLine2 }}</span>
            <span class="heritage-title__line heritage-title__line--sub">{{ $s3Subtitle }}</span>
        </h2>
    </div>
</section>
