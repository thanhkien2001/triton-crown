<!-- Reusable Partial: Form Nhận Đặc Quyền & Báo Giá (1440×450 in PDF) -->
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
            $img = asset($fallbackAsset);
        }

        if (str_contains($img, '/storage/')) {
            $img = strstr($img, '/storage/');
        } elseif (str_contains($img, '/themes/')) {
            $img = strstr($img, '/themes/');
        }

        return $img;
    };

    $leadFormId     = $formId ?? 'section-lead-form';
    $leadWave       = $resolveLdpImg('ldp_s5_wave_img', 'themes/ripple/images/landing/sec3-wave-pattern.png');
    $leadBadge      = theme_option('ldp_s5_lead_badge') ?: 'SỐ LƯỢNG 297 CĂN HỘ GIỚI HẠN';
    $leadTitle      = theme_option('ldp_s5_lead_title') ?: 'NHẬN ĐẶC QUYỀN & BÁO GIÁ';
    $leadSubtitle   = theme_option('ldp_s5_lead_subtitle') ?: 'Tài liệu & báo giá gửi riêng cho khách đăng ký sớm';
    $leadPhName     = theme_option('ldp_s5_lead_ph_name') ?: 'Họ tên*';
    $leadPhPhone    = theme_option('ldp_s5_lead_ph_phone') ?: 'Số điện thoại*';
    $leadPhEmail    = theme_option('ldp_s5_lead_ph_email') ?: 'Email*';
    $leadBtnText    = theme_option('ldp_s5_lead_btn_text') ?: 'ĐĂNG KÝ BÁO GIÁ';
    $leadDisclaimer = theme_option('ldp_s5_lead_disclaimer') ?: '* Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân';
@endphp

<section class="s5-lead" id="{{ $leadFormId }}">
    {{-- Left & Right Wave Overlays (AI_Image.psd / Fm6 & Fm7) --}}
    <img
        src="{{ $leadWave }}"
        alt=""
        class="s5-lead__wave s5-lead__wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $leadWave }}"
        alt=""
        class="s5-lead__wave s5-lead__wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    <div class="s5-lead__container js-reveal">
        <div class="s5-lead__badge">
            <span>{{ $leadBadge }}</span>
        </div>

        <h2 class="s5-lead__title">{{ $leadTitle }}</h2>
        <p class="s5-lead__subtitle">{{ $leadSubtitle }}</p>

        <form class="s5-lead__form" action="{{ url('/ldp/lead-submit') }}" method="POST" data-ldp-lead-form="true" data-form-source="{{ $leadFormId }}">
            @csrf
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" />
            </div>
            <input type="hidden" name="_form_ts" value="{{ time() }}" />
            <input type="hidden" name="_js_token" value="" />
            <input type="hidden" name="form_source" value="{{ $leadFormId }}" />
            <div class="s5-lead__field s5-lead__field--1">
                <input
                    type="text"
                    name="name"
                    class="s5-lead__input"
                    placeholder="{{ $leadPhName }}"
                    aria-label="{{ $leadPhName }}"
                    required
                />
            </div>

            <div class="s5-lead__field s5-lead__field--2">
                <input
                    type="tel"
                    name="phone"
                    class="s5-lead__input"
                    placeholder="{{ $leadPhPhone }}"
                    aria-label="{{ $leadPhPhone }}"
                    required
                />
            </div>

            <div class="s5-lead__field s5-lead__field--3">
                <input
                    type="email"
                    name="email"
                    class="s5-lead__input"
                    placeholder="{{ $leadPhEmail }}"
                    aria-label="{{ $leadPhEmail }}"
                    required
                />
            </div>

            <button type="submit" class="s5-lead__submit">
                <span>{{ $leadBtnText }}</span>
            </button>
        </form>

        <p class="s5-lead__disclaimer">
            {{ $leadDisclaimer }}
        </p>
    </div>
</section>
