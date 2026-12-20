<!-- Section 14: Footer & Đăng Ký Tư Vấn Đặc Quyền (Option 2: LANDING PAGE op2.pdf Page 2, y 2250–3002, 1440×752) -->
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

    // 1. Logo dọc Triton Crown (hỗ trợ ảnh Mobile tùy chọn)
    $s14Logo       = $cleanLdpImgUrl(theme_option('ldp_s14_logo'), 'themes/ripple/images/landing/s14-footer-logo.png');
    $s14LogoMobile = $cleanLdpImgUrl(theme_option('ldp_s14_logo_mobile'), '');

    // 2. Thông tin liên hệ Văn phòng TP. Hồ Chí Minh
    $s14HcmTitle   = theme_option('ldp_s14_hcm_title') ?: 'TP. HỒ CHÍ MINH';
    $s14HcmAddress = theme_option('ldp_s14_hcm_address') ?: 'Tầng trệt, Tòa nhà Crescent Residence 3, 109 Tôn Dật Tiên, Khu đô thị Phú Mỹ Hưng, Phường Tân Mỹ, Thành Phố Hồ Chí Minh';
    $s14HcmHotline = theme_option('ldp_s14_hcm_hotline') ?: '028 5411 8888';
    $s14HcmEmail   = theme_option('ldp_s14_hcm_email') ?: 'phumyhung@phumyhung.vn';
    $s14HcmHours   = theme_option('ldp_s14_hcm_hours') ?: '8:00~19:00, cả Chủ nhật & Lễ';

    // 3. Thông tin liên hệ Văn phòng TP. Hà Nội
    $s14HnTitle   = theme_option('ldp_s14_hn_title') ?: 'TP. HÀ NỘI';
    $s14HnAddress = theme_option('ldp_s14_hn_address') ?: '677 Lạc Long Quân, Tây Hồ, Hà Nội';
    $s14HnHotline = theme_option('ldp_s14_hn_hotline') ?: '024 3936 2640';
    $s14HnEmail   = theme_option('ldp_s14_hn_email') ?: 'phumyhunghanoi@pmh.com.vn';
    $s14HnHours   = theme_option('ldp_s14_hn_hours') ?: '8:00~19:00, cả Chủ nhật & Lễ';

    // 4. Form Đăng ký tư vấn đặc quyền bên phải (Option 2)
    $s14FormEyebrow = theme_option('ldp_s14_form_eyebrow') ?: 'ĐĂNG KÝ TƯ VẤN';
    $s14FormTitle   = theme_option('ldp_s14_form_title') ?: 'TƯ VẤN ĐẶC QUYỀN';
    $s14PhName      = theme_option('ldp_s14_ph_name') ?: 'Họ và tên';
    $s14PhEmail     = theme_option('ldp_s14_ph_email') ?: 'Email';
    $s14PhPhone     = theme_option('ldp_s14_ph_phone') ?: 'Số điện thoại';
    $s14Consent     = theme_option('ldp_s14_consent') ?: 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân';
    $s14BtnText     = theme_option('ldp_s14_btn_text') ?: 'NHẬN TƯ VẤN & BÁO GIÁ';

    // 5. Đường dẫn 5 Mạng xã hội
    $s14FbUrl       = theme_option('ldp_s14_fb_url') ?: '#';
    $s14YtUrl       = theme_option('ldp_s14_yt_url') ?: '#';
    $s14TiktokUrl   = theme_option('ldp_s14_tiktok_url') ?: '#';
    $s14ZaloRaw     = trim((string) (theme_option('ldp_s14_zalo_url') ?: ''));
    $s14ZaloUrl     = ($s14ZaloRaw !== '' && $s14ZaloRaw !== '#') ? $s14ZaloRaw : 'https://zalo.me/3379329343257863747';
    $s14LinkedinUrl = theme_option('ldp_s14_linkedin_url') ?: '#';

    // 6. Lưu ý pháp lý dưới cùng
    $s14Disclaimer1 = theme_option('ldp_s14_disclaimer_1') ?: 'Lưu ý: Thông tin và hình ảnh trên website dự án mang tính chất tham khảo. Mọi thông tin trên website này có thể thay đổi bất kỳ mà không cần thông báo trước.';
    $s14Disclaimer2 = theme_option('ldp_s14_disclaimer_2') ?: 'Thông tin dự án, sản phẩm chính thức liên quan đến căn hộ sẽ căn cứ vào Hợp đồng mua bán.';
@endphp

<footer class="s14-footer" id="section-footer">
    <div class="s14-footer__container">
        <!-- CỘT TRÁI: Logo Triton Crown & Thông tin 2 Văn phòng -->
        <div class="s14-footer__left">
            <div class="s14-footer__logo-wrap">
                <picture>
                    @if (!empty($s14LogoMobile))
                        <source media="(max-width: 768px)" srcset="{{ $s14LogoMobile }}" />
                    @endif
                    <img
                        src="{{ $s14Logo }}"
                        alt="Triton Crown - Phú Mỹ Hưng"
                        class="s14-footer__logo"
                        width="246"
                        height="145"
                        loading="lazy"
                        decoding="async"
                    />
                </picture>
            </div>

            <!-- Văn phòng TP. Hồ Chí Minh -->
            <div class="s14-office s14-office--hcm">
                <h3 class="s14-office__title">{{ $s14HcmTitle }}</h3>
                <p class="s14-office__line">
                    <strong>Địa chỉ:</strong> {{ $s14HcmAddress }}
                </p>
                <p class="s14-office__line">
                    <strong>Hotline:</strong>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $s14HcmHotline) }}">{{ $s14HcmHotline }}</a>
                </p>
                <p class="s14-office__line">
                    <strong>Email:</strong>
                    <a href="mailto:{{ $s14HcmEmail }}">{{ $s14HcmEmail }}</a>
                </p>
                <p class="s14-office__line">
                    <strong>Giờ làm việc:</strong> {{ $s14HcmHours }}
                </p>
            </div>

            <!-- Văn phòng TP. Hà Nội -->
            <div class="s14-office s14-office--hn">
                <h3 class="s14-office__title">{{ $s14HnTitle }}</h3>
                <p class="s14-office__line">
                    <strong>Địa chỉ:</strong> {{ $s14HnAddress }}
                </p>
                <p class="s14-office__line">
                    <strong>Hotline:</strong>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $s14HnHotline) }}">{{ $s14HnHotline }}</a>
                </p>
                <p class="s14-office__line">
                    <strong>Email:</strong>
                    <a href="mailto:{{ $s14HnEmail }}">{{ $s14HnEmail }}</a>
                </p>
                <p class="s14-office__line">
                    <strong>Giờ làm việc:</strong> {{ $s14HnHours }}
                </p>
            </div>
        </div>

        <!-- CỘT PHẢI: Form Đăng Ký Tư Vấn Đặc Quyền & 5 Icon Mạng Xã Hội -->
        <div class="s14-footer__right">
            <p class="s14-footer__eyebrow">{{ $s14FormEyebrow }}</p>
            <h2 class="s14-footer__form-title">{{ $s14FormTitle }}</h2>

            <form
                class="s14-footer__form"
                action="{{ url('/ldp/lead-submit') }}"
                method="POST"
                data-ldp-lead-form="true"
                data-form-source="footer-form"
            >
                @csrf
                <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                    <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off" />
                </div>
                <input type="hidden" name="_form_ts" value="{{ time() }}" />
                <input type="hidden" name="_js_token" value="" />
                <input type="hidden" name="form_source" value="footer-form" />

                <div class="s14-footer__row s14-footer__row--full">
                    <div class="s14-footer__field">
                        <input
                            type="text"
                            name="name"
                            class="s14-footer__input"
                            placeholder="{{ $s14PhName }}"
                            aria-label="{{ $s14PhName }}"
                            required
                        />
                    </div>
                </div>

                <div class="s14-footer__row s14-footer__row--split">
                    <div class="s14-footer__field">
                        <input
                            type="email"
                            name="email"
                            class="s14-footer__input"
                            placeholder="{{ $s14PhEmail }}"
                            aria-label="{{ $s14PhEmail }}"
                            required
                        />
                    </div>
                    <div class="s14-footer__field">
                        <input
                            type="tel"
                            name="phone"
                            class="s14-footer__input"
                            placeholder="{{ $s14PhPhone }}"
                            aria-label="{{ $s14PhPhone }}"
                            required
                        />
                    </div>
                </div>

                <label class="s14-footer__consent">
                    <input type="checkbox" name="consent" class="s14-footer__checkbox" value="1" checked required />
                    <span>{{ $s14Consent }}</span>
                </label>

                <button type="submit" class="s14-footer__submit">
                    <svg class="s14-footer__submit-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <span>{{ $s14BtnText }}</span>
                </button>
            </form>

            <!-- 5 Nút Mạng Xã Hội (Facebook, YouTube, TikTok, Zalo, LinkedIn) -->
            <div class="s14-footer__socials">
                <a
                    href="{{ $s14FbUrl }}"
                    class="s14-footer__social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Facebook Phú Mỹ Hưng"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
                    </svg>
                </a>

                <a
                    href="{{ $s14YtUrl }}"
                    class="s14-footer__social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="YouTube Phú Mỹ Hưng"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.582 6.186a2.6 2.6 0 0 0-1.83-1.842C18.138 3.9 12 3.9 12 3.9s-6.138 0-7.752.444a2.6 2.6 0 0 0-1.83 1.842C2 7.81 2 12 2 12s0 4.19.418 5.814a2.6 2.6 0 0 0 1.83 1.842C5.862 20.1 12 20.1 12 20.1s6.138 0 7.752-.444a2.6 2.6 0 0 0 1.83-1.842C22 16.19 22 12 22 12s0-4.19-.418-5.814zM10 15.464V8.536L16 12l-6 3.464z"/>
                    </svg>
                </a>

                <a
                    href="{{ $s14TiktokUrl }}"
                    class="s14-footer__social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="TikTok Phú Mỹ Hưng"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                    </svg>
                </a>

                <a
                    href="{{ $s14ZaloUrl }}"
                    class="s14-footer__social-btn s14-footer__social-btn--zalo"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Zalo Phú Mỹ Hưng"
                >
                    <span class="s14-footer__zalo-text">Zalo</span>
                </a>

                <a
                    href="{{ $s14LinkedinUrl }}"
                    class="s14-footer__social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="LinkedIn Phú Mỹ Hưng"
                >
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Đường kẻ ngang & Lưu ý pháp lý dưới cùng -->
        <div class="s14-footer__bottom">
            <div class="s14-footer__divider"></div>
            <div class="s14-footer__disclaimer">
                <p>{{ $s14Disclaimer1 }}</p>
                <p>{{ $s14Disclaimer2 }}</p>
            </div>
        </div>
    </div>
</footer>
