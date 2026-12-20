<!-- Section Lead: Đăng Ký Tư Vấn Đặc Quyền (Option 2: LANDING PAGE op2.pdf Page 2, y 1800–2250, 1440×450) -->
@php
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

    $leadFormId     = $formId ?? 'section-lead-form';
    $leadWaveImg    = $cleanLdpImgUrl(theme_option('ldp_lead_wave_img'), 'themes/ripple/images/landing/sec3-wave-pattern.png');
    $leadPoster1x   = $cleanLdpImgUrl(theme_option('ldp_lead_poster_img'), 'themes/ripple/images/landing/lead-poster.webp');
    $leadPoster2x   = $cleanLdpImgUrl(theme_option('ldp_lead_poster_img_2x'), 'themes/ripple/images/landing/lead-poster-2x.webp');
    $leadPosterMob  = $cleanLdpImgUrl(theme_option('ldp_lead_poster_img_mobile'), '');
    $leadPosterAlt  = theme_option('ldp_lead_poster_alt') ?: 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt';

    $leadEyebrow    = theme_option('ldp_lead_eyebrow') ?: 'ĐĂNG KÝ TƯ VẤN';
    $leadTitle      = theme_option('ldp_lead_title') ?: 'TƯ VẤN ĐẶC QUYỀN';
    $leadPhName     = theme_option('ldp_lead_ph_name') ?: 'Họ và tên';
    $leadPhEmail    = theme_option('ldp_lead_ph_email') ?: 'Email';
    $leadPhPhone    = theme_option('ldp_lead_ph_phone') ?: 'Số điện thoại';
    $leadConsent    = theme_option('ldp_lead_consent') ?: 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân';
    $leadBtnText    = theme_option('ldp_lead_btn_text') ?: 'NHẬN TƯ VẤN & BÁO GIÁ';
@endphp

<section class="ldp-lead" id="{{ $leadFormId }}">
    {{-- Họa tiết sóng dọc 2 bên trái/phải --}}
    <img
        src="{{ $leadWaveImg }}"
        alt=""
        class="ldp-lead__wave ldp-lead__wave--left"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />
    <img
        src="{{ $leadWaveImg }}"
        alt=""
        class="ldp-lead__wave ldp-lead__wave--right"
        aria-hidden="true"
        loading="lazy"
        decoding="async"
    />

    <div class="ldp-lead__container">
        <div class="ldp-lead__card js-reveal">
            {{-- Cột trái: Poster Triton Crown (459×450) --}}
            <div class="ldp-lead__poster">
                <picture>
                    @if (!empty($leadPosterMob))
                        <source media="(max-width: 768px)" srcset="{{ $leadPosterMob }}" />
                    @endif
                    <source
                        srcset="{{ !empty($leadPoster2x) ? $leadPoster1x . ' 459w, ' . $leadPoster2x . ' 918w' : $leadPoster1x }}"
                        sizes="(max-width: 768px) 100vw, 34vw"
                    />
                    <img
                        src="{{ $leadPoster1x }}"
                        alt="{{ $leadPosterAlt }}"
                        class="ldp-lead__poster-img"
                        width="459"
                        height="450"
                        loading="lazy"
                        decoding="async"
                    />
                </picture>
            </div>

            {{-- Cột phải: Form Đăng Ký Tư Vấn Đặc Quyền (479×450) --}}
            <div class="ldp-lead__panel">
                <p class="ldp-lead__eyebrow">{{ $leadEyebrow }}</p>
                <h2 class="ldp-lead__title">{{ $leadTitle }}</h2>

                <form
                    class="ldp-lead__form"
                    action="{{ url('/ldp/lead-submit') }}"
                    method="POST"
                    data-ldp-lead-form="true"
                    data-form-source="{{ $leadFormId }}"
                >
                    @csrf
                    <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" />
                    </div>
                    <input type="hidden" name="_form_ts" value="{{ time() }}" />
                    <input type="hidden" name="_js_token" value="" />
                    <input type="hidden" name="form_source" value="{{ $leadFormId }}" />

                    <div class="ldp-lead__row ldp-lead__row--full">
                        <div class="ldp-lead__field">
                            <input
                                type="text"
                                name="name"
                                class="ldp-lead__input"
                                placeholder="{{ $leadPhName }}"
                                aria-label="{{ $leadPhName }}"
                                required
                            />
                        </div>
                    </div>

                    <div class="ldp-lead__row ldp-lead__row--split">
                        <div class="ldp-lead__field">
                            <input
                                type="email"
                                name="email"
                                class="ldp-lead__input"
                                placeholder="{{ $leadPhEmail }}"
                                aria-label="{{ $leadPhEmail }}"
                                required
                            />
                        </div>
                        <div class="ldp-lead__field">
                            <input
                                type="tel"
                                name="phone"
                                class="ldp-lead__input"
                                placeholder="{{ $leadPhPhone }}"
                                aria-label="{{ $leadPhPhone }}"
                                required
                            />
                        </div>
                    </div>

                    <label class="ldp-lead__consent">
                        <input type="checkbox" name="consent" class="ldp-lead__checkbox" value="1" checked required />
                        <span>{{ $leadConsent }}</span>
                    </label>

                    <button type="submit" class="ldp-lead__submit">
                        <svg class="ldp-lead__submit-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/>
                        </svg>
                        <span>{{ $leadBtnText }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
