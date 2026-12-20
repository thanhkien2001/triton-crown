<!-- Popup Đăng Ký Tư Vấn Đặc Quyền (Option 2: Page 3 of LANDING PAGE op2.pdf — 1138.11×547.06) -->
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
    $popupPosterAlt    = theme_option('ldp_popup_poster_alt') ?: 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt';

    $popupEyebrow      = theme_option('ldp_popup_eyebrow') ?: 'ĐĂNG KÝ TƯ VẤN';
    $popupTitle        = theme_option('ldp_popup_title') ?: 'TƯ VẤN ĐẶC QUYỀN';
    $popupPhName       = theme_option('ldp_popup_ph_name') ?: 'Họ và tên';
    $popupPhEmail      = theme_option('ldp_popup_ph_email') ?: 'Email';
    $popupPhPhone      = theme_option('ldp_popup_ph_phone') ?: 'Số điện thoại';
    $popupConsent      = theme_option('ldp_popup_disclaimer') ?: 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân';
    $popupBtnText      = theme_option('ldp_popup_btn_text') ?: 'NHẬN TƯ VẤN & BÁO GIÁ';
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
            aria-label="Đóng cửa sổ đăng ký tư vấn"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        {{-- 1. CỘT TRÁI: Poster dự án Triton Crown (557 × 547 px) --}}
        <div class="ldp-quote-popup__poster">
            <picture>
                @if (!empty($popupPosterMobile))
                    <source media="(max-width: 768px)" srcset="{{ $popupPosterMobile }}" />
                @endif
                <source
                    srcset="{{ !empty($popupPoster2x) ? $popupPoster1x . ' 557w, ' . $popupPoster2x . ' 1114w' : $popupPoster1x }}"
                    sizes="(max-width: 768px) 100vw, 560px"
                />
                <img
                    src="{{ $popupPoster1x }}"
                    alt="{{ $popupPosterAlt }}"
                    class="ldp-quote-popup__poster-img"
                    width="557"
                    height="547"
                    decoding="async"
                />
            </picture>
        </div>

        {{-- 2. CỘT PHẢI: Form Đăng Ký Tư Vấn Đặc Quyền (581.11 × 547.06 px) --}}
        <div class="ldp-quote-popup__panel">
            <p class="ldp-quote-popup__eyebrow">{{ $popupEyebrow }}</p>
            <h2 class="ldp-quote-popup__title" id="ldp-quote-popup-title">{{ $popupTitle }}</h2>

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

                <div class="ldp-quote-popup__row ldp-quote-popup__row--full">
                    <div class="ldp-quote-popup__field">
                        <input
                            type="text"
                            name="name"
                            class="ldp-quote-popup__input"
                            placeholder="{{ $popupPhName }}"
                            aria-label="{{ $popupPhName }}"
                            required
                        />
                    </div>
                </div>

                <div class="ldp-quote-popup__row ldp-quote-popup__row--split">
                    <div class="ldp-quote-popup__field">
                        <input
                            type="email"
                            name="email"
                            class="ldp-quote-popup__input"
                            placeholder="{{ $popupPhEmail }}"
                            aria-label="{{ $popupPhEmail }}"
                            required
                        />
                    </div>
                    <div class="ldp-quote-popup__field">
                        <input
                            type="tel"
                            name="phone"
                            class="ldp-quote-popup__input"
                            placeholder="{{ $popupPhPhone }}"
                            aria-label="{{ $popupPhPhone }}"
                            required
                        />
                    </div>
                </div>

                <label class="ldp-quote-popup__consent">
                    <input type="checkbox" name="consent" class="ldp-quote-popup__checkbox" value="1" checked required />
                    <span>{{ $popupConsent }}</span>
                </label>

                <button type="submit" class="ldp-quote-popup__submit">
                    <svg class="ldp-quote-popup__submit-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <span>{{ $popupBtnText }}</span>
                </button>
            </form>
        </div>
    </div>
</div>
