    <!-- SECTION 2: VIDEO TEASER -->
    @php
        $s2BgDesktop = theme_option('ldp_s2_bg') ? RvMedia::getImageUrl(theme_option('ldp_s2_bg')) : '';
        $s2BgMobile  = theme_option('ldp_s2_bg_mb') ? RvMedia::getImageUrl(theme_option('ldp_s2_bg_mb')) : $s2BgDesktop;
        $s2Video    = theme_option('ldp_s2_video_url') ?: asset('storage/video.mp4');
        $s2Poster   = theme_option('ldp_s2_video_poster') ? RvMedia::getImageUrl(theme_option('ldp_s2_video_poster')) : '';
        $s2Title    = theme_option('ldp_s2_title', 'ĐIỀU ĐẶC BIỆT');
        $s2Subtitle = theme_option('ldp_s2_subtitle', 'ĐÃ LỘ DIỆN');
    @endphp
    
    <section class="s2-video js-reveal" id="s2-video" style="--bg-desktop: url('{{ $s2BgDesktop }}'); --bg-mobile: url('{{ $s2BgMobile }}');">
        <div class="s2-video__container">
            <div class="s2-video__wrapper js-video-wrapper">
                {{-- Lớp phủ overlay (Glassmorphism) --}}
                <div class="s2-video__overlay js-video-overlay">
                    <div class="overlay-text js-reveal" style="transition-delay: 0.3s">
                        <span class="overlay-title">{{ $s2Title }}</span>
                        <span class="overlay-subtitle">{{ $s2Subtitle }}</span>
                    </div>
                    
                    @if($s2Video)
                        <button class="btn-play-video js-reveal js-play-btn" aria-label="Play video" style="transition-delay: 0.5s">
                            <span class="btn-play-pulse"></span>
                            <span class="btn-play-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </button>
                    @endif
                </div>

                {{-- Thẻ Video trực tiếp --}}
                @if($s2Video)
                    <video id="teaser-video" class="teaser-video js-teaser-video" preload="metadata" playsinline loop controls {{ $s2Poster ? 'poster='.$s2Poster : '' }}>
                        <source src="{{ $s2Video }}" type="video/mp4">
                        Trình duyệt của bạn không hỗ trợ thẻ video.
                    </video>
                @endif
            </div>
        </div>
    </section>
