    <!-- SECTION 5: Footer -->
    @php
        $s5BgDesktop = theme_option('ldp_s5_bg') ? RvMedia::getImageUrl(theme_option('ldp_s5_bg')) : '';
        $s5BgMobile  = theme_option('ldp_s5_bg_mb') ? RvMedia::getImageUrl(theme_option('ldp_s5_bg_mb')) : $s5BgDesktop;
        
        $s5Logo      = theme_option('ldp_s5_logo') ? RvMedia::getImageUrl(theme_option('ldp_s5_logo')) : (theme_option('logo') ? RvMedia::getImageUrl(theme_option('logo')) : Theme::asset()->url('images/logo.png'));
        $s5Hotline   = theme_option('ldp_s5_hotline') ?: '1900 545 591';
        
        $s5FbUrl     = theme_option('ldp_s5_fb_url') ?: '#';
        $s5IgUrl     = theme_option('ldp_s5_ig_url') ?: '#';
        $s5YtUrl     = theme_option('ldp_s5_yt_url') ?: '#';
        
        $s5TermsText = theme_option('ldp_s5_terms_text') ?: 'Các điều khoản và điều kiện chung';
        $s5TermsUrl  = theme_option('ldp_s5_terms_url') ?: '#';
        $s5PrivacyText= theme_option('ldp_s5_privacy_text') ?: 'Chính sách bảo mật thông tin cá nhân';
        $s5PrivacyUrl= theme_option('ldp_s5_privacy_url') ?: '#';
    @endphp
    
    <footer class="s5-footer" id="s5-footer" style="--bg-desktop: url('{{ $s5BgDesktop }}'); --bg-mobile: url('{{ $s5BgMobile }}');">
        <div class="s5-footer__inner">
            {{-- Logo --}}
            <div class="s5-footer__logo js-reveal">
                <img src="{{ $s5Logo }}" alt="Footer Logo">
            </div>

            {{-- Hotline --}}
            <div class="s5-footer__hotline js-reveal" style="transition-delay: 0.2s">
                <p>Hotline CSKH: <strong>{{ $s5Hotline }}</strong></p>
            </div>

            {{-- Social Links --}}
            <div class="s5-footer__socials js-reveal" style="transition-delay: 0.4s">
                <a href="{{ $s5FbUrl }}" target="_blank" aria-label="Facebook" class="social-icon">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7.5v4H10v9h4v-9z"/>
                    </svg>
                </a>
                <a href="{{ $s5IgUrl }}" target="_blank" aria-label="Instagram" class="social-icon">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
                <a href="{{ $s5YtUrl }}" target="_blank" aria-label="YouTube" class="social-icon">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21.582 6.186c-.23-.86-.908-1.538-1.768-1.768C18.254 4 12 4 12 4s-6.254 0-7.814.418c-.86.23-1.538.908-1.768 1.768C2 7.746 2 12 2 12s0 4.254.418 5.814c.23.86.908 1.538 1.768 1.768C5.746 20 12 20 12 20s6.254 0 7.814-.418c.86-.23 1.538-.908 1.768-1.768C22 16.254 22 12 22 12s0-4.254-.418-5.814zM9.998 15.428v-6.856L15.95 12l-5.952 3.428z"/>
                    </svg>
                </a>
            </div>

            {{-- Policy Links --}}
            <div class="s5-footer__policies js-reveal" style="transition-delay: 0.6s">
                <a href="{{ $s5TermsUrl }}" class="policy-link">{{ $s5TermsText }}</a>
                <span class="separator">|</span>
                <a href="{{ $s5PrivacyUrl }}" class="policy-link">{{ $s5PrivacyText }}</a>
            </div>
        </div>
    </footer>
