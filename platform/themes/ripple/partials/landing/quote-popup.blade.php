<!-- Popup Đăng Ký Báo Giá (Design: Page 2 of LANDING PAGE copy.pdf — 1138.11×746.99) -->
@php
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

    $popupEnabled      = theme_option('ldp_popup_enabled') ?: 'no';
    $popupDelaySec     = is_numeric(theme_option('ldp_popup_delay')) ? (float) theme_option('ldp_popup_delay') : 2.5;
    $popupPoster1x     = $resolveLdpImg('ldp_popup_poster_img', 'themes/ripple/images/landing/popup-poster.webp');
    $popupPoster2x     = $resolveLdpImg('ldp_popup_poster_img_2x', 'themes/ripple/images/landing/popup-poster-2x.webp');
    $popupPosterMobile = $resolveLdpImg('ldp_popup_poster_img_mobile', '');
    $popupPosterAlt  = theme_option('ldp_popup_poster_alt') ?: 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt';

    $popupBadge      = theme_option('ldp_popup_badge') ?: 'SỐ LƯỢNG 297 CĂN HỘ GIỚI HẠN';
    $popupTitle      = theme_option('ldp_popup_title') ?: 'NHẬN ĐẶC QUYỀN & BÁO GIÁ';
    $popupSubtitle   = theme_option('ldp_popup_subtitle') ?: 'Tài liệu & báo giá gửi riêng cho khách đăng ký sớm';
    $popupPhName     = theme_option('ldp_popup_ph_name') ?: 'Họ tên*';
    $popupPhPhone    = theme_option('ldp_popup_ph_phone') ?: 'Số điện thoại*';
    $popupPhInterest = theme_option('ldp_popup_ph_interest') ?: 'Loại hình quan tâm*';
    $popupBtnText    = theme_option('ldp_popup_btn_text') ?: 'ĐĂNG KÝ BÁO GIÁ';
    $popupDisclaimer = theme_option('ldp_popup_disclaimer') ?: '* Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân';
@endphp

<div
    class="ldp-quote-popup"
    id="ldp-quote-popup"
    role="dialog"
    aria-modal="true"
    aria-labelledby="ldp-quote-popup-title"
    aria-hidden="true"
    data-auto-open="{{ $popupEnabled === 'yes' ? 'true' : 'false' }}"
    data-delay-ms="{{ (int) round($popupDelaySec * 1000) }}"
>
    <div class="ldp-quote-popup__backdrop" data-close-quote-popup="true"></div>

    <div class="ldp-quote-popup__dialog" role="document">
        <button
            type="button"
            class="ldp-quote-popup__close"
            data-close-quote-popup="true"
            aria-label="Đóng cửa sổ đăng ký báo giá"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        {{-- 1. CỘT TRÁI: Poster dự án Triton Crown (597.45 × 747 px) --}}
        <div class="ldp-quote-popup__poster">
            <picture>
                @if (!empty($popupPosterMobile))
                    <source media="(max-width: 768px)" srcset="{{ $popupPosterMobile }}" />
                @endif
                <img
                    src="{{ $popupPoster1x }}"
                    srcset="{{ $popupPoster1x }} 1x, {{ $popupPoster2x }} 2x"
                    alt="{{ $popupPosterAlt }}"
                    class="ldp-quote-popup__poster-img"
                    width="598"
                    height="747"
                    decoding="async"
                />
            </picture>
        </div>

        {{-- 2. CỘT PHẢI: Form Nhận Đặc Quyền & Báo Giá (527.11 × 747 px) --}}
        <div class="ldp-quote-popup__panel">
            <div class="ldp-quote-popup__badge">
                <span>{{ $popupBadge }}</span>
            </div>

            <h2 class="ldp-quote-popup__title" id="ldp-quote-popup-title">{{ $popupTitle }}</h2>
            <p class="ldp-quote-popup__subtitle">{{ $popupSubtitle }}</p>

            <form
                class="ldp-quote-popup__form"
                action="{{ url('/ldp/lead-submit') }}"
                method="POST"
                data-ldp-lead-form="true"
                data-form-source="quote-popup"
            >
                @csrf
                <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                    <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" />
                </div>
                <input type="hidden" name="_form_ts" value="{{ time() }}" />
                <input type="hidden" name="_js_token" value="" />
                <input type="hidden" name="form_source" value="quote-popup" />
                <div class="ldp-quote-popup__field ldp-quote-popup__field--1">
                    <input
                        type="text"
                        name="name"
                        class="ldp-quote-popup__input"
                        placeholder="{{ $popupPhName }}"
                        aria-label="{{ $popupPhName }}"
                        required
                    />
                </div>

                <div class="ldp-quote-popup__field ldp-quote-popup__field--2">
                    <input
                        type="tel"
                        name="phone"
                        class="ldp-quote-popup__input"
                        placeholder="{{ $popupPhPhone }}"
                        aria-label="{{ $popupPhPhone }}"
                        required
                    />
                </div>

                <div class="ldp-quote-popup__field ldp-quote-popup__field--3">
                    <input
                        type="text"
                        name="subject"
                        class="ldp-quote-popup__input"
                        placeholder="{{ $popupPhInterest }}"
                        aria-label="{{ $popupPhInterest }}"
                        required
                    />
                </div>

                <button type="submit" class="ldp-quote-popup__submit">
                    <span>{{ $popupBtnText }}</span>
                </button>
            </form>

            <p class="ldp-quote-popup__disclaimer">{{ $popupDisclaimer }}</p>
        </div>
    </div>
</div>
