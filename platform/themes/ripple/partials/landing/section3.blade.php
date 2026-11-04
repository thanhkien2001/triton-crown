<!-- SECTION 3: 3 ĐIỂM NỔI BẬT -->
@php
    $f1Img   = theme_option('ldp_s3_f1_img') ? RvMedia::getImageUrl(theme_option('ldp_s3_f1_img')) : '';
    $f1Title = theme_option('ldp_s3_f1_title') ?: 'Ngôn Ngữ nhận diện Star-map';
    $f1Desc  = theme_option('ldp_s3_f1_desc') ?: 'DNA Thiết Kế Nổi Bật';

    $f2Img   = theme_option('ldp_s3_f2_img') ? RvMedia::getImageUrl(theme_option('ldp_s3_f2_img')) : Theme::asset()->url('images/6919a0a134de4923b37b1ae474820a2e6e8c996c.png');
    $f2Title = theme_option('ldp_s3_f2_title') ?: 'Không gian nội thất';
    $f2Desc  = theme_option('ldp_s3_f2_desc') ?: 'đầy cảm hứng';

    $f3Img   = theme_option('ldp_s3_f3_img') ? RvMedia::getImageUrl(theme_option('ldp_s3_f3_img')) : '';
    $f3Title = theme_option('ldp_s3_f3_title') ?: 'Công nghệ Hybrid cao cấp';
    $f3Desc  = theme_option('ldp_s3_f3_desc') ?: 'vận hành mạnh mẽ, êm ái';

    // Cấu hình ảnh nền chính (Base Background) qua Theme Option
    $bgBase  = theme_option('ldp_s3_bg') ? RvMedia::getImageUrl(theme_option('ldp_s3_bg')) : Theme::asset()->url('images/2012_405.svg');
@endphp

<section id="section-highlights" class="section-highlights">
  <!-- Background Layers -->
  <div class="background-layers">
    <div class="merged-bg-container">
      <img
        src="{{ $bgBase }}"
        class="bg-layer layer-base"
        alt="Background Base"
      />
    </div>
  </div>

  <div class="content-container">
    <!-- Features Top Section -->
    <div class="features-top">
      
      <!-- Cột 1 (Xuất hiện trước) -->
      <div class="feature-col highlight-card-3d js-reveal" style="transition-delay: 0.15s;">
        <!-- Ambient Neon Glow -->
        <div class="ambient-glow"></div>
        
        @if ($f1Img)
          <!-- Thiết kế xếp chồng 2 lớp ảnh tạo ảo ảnh Hologram 3D Parallax Split đột phá -->
          <div class="car-interior-img">
            <div class="parallax-bg">
              <img src="{{ $f1Img }}" alt="" />
            </div>
            <div class="parallax-fg">
              <img src="{{ $f1Img }}" alt="{{ $f1Title }}" />
            </div>
          </div>
        @endif
        <h3 class="feature-title">{{ $f1Title }}</h3>
        <p class="feature-desc">{{ $f1Desc }}</p>
      </div>

      <!-- Cột 2 (Center - Xuất hiện so le tiếp theo) -->
      <div class="feature-col center-col highlight-card-3d js-reveal" style="transition-delay: 0.35s;">
        <!-- Ambient Neon Glow -->
        <div class="ambient-glow"></div>
        
        @if ($f2Img)
          <div class="car-interior-img">
            <div class="parallax-bg">
              <img src="{{ $f2Img }}" alt="" />
            </div>
            <div class="parallax-fg">
              <img src="{{ $f2Img }}" alt="{{ $f2Title }}" />
            </div>
          </div>
        @endif
        <h3 class="feature-title">{{ $f2Title }}</h3>
        <p class="feature-desc">{{ $f2Desc }}</p>
      </div>

      <!-- Cột 3 (Xuất hiện sau cùng) -->
      <div class="feature-col highlight-card-3d js-reveal" style="transition-delay: 0.55s;">
        <!-- Ambient Neon Glow -->
        <div class="ambient-glow"></div>
        
        @if ($f3Img)
          <div class="car-interior-img">
            <div class="parallax-bg">
              <img src="{{ $f3Img }}" alt="" />
            </div>
            <div class="parallax-fg">
              <img src="{{ $f3Img }}" alt="{{ $f3Title }}" />
            </div>
          </div>
        @endif
        <h3 class="feature-title">{{ $f3Title }}</h3>
        <p class="feature-desc">{{ $f3Desc }}</p>
      </div>

    </div>
  </div>
</section>

<!-- Javascript điều phối ảo ảnh Hologram 3D Parallax Split siêu đột phá -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.highlight-card-3d');
    
    cards.forEach(card => {
        const glow = card.querySelector('.ambient-glow');
        const bgLayer = card.querySelector('.parallax-bg');
        const fgLayer = card.querySelector('.parallax-fg');
        
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            
            // Tọa độ chuột tương đối
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            // Khoảng cách từ tâm card (-1 đến 1)
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const percentX = (x - centerX) / centerX;
            const percentY = (y - centerY) / centerY;
            
            // 1. Nghiêng 3D toàn bộ card (10 độ cực kỳ tinh tế)
            const rotateX = -percentY * 10;
            const rotateY = percentX * 10;
            card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
            
            // 2. Dịch chuyển lệch pha tạo ảo ảnh Hologram 3D Parallax Split
            if (bgLayer && fgLayer) {
                // Lớp sau trượt ngược hướng chuột nhẹ nhàng (tạo chiều sâu hút)
                const bgMoveX = -percentX * 8;
                const bgMoveY = -percentY * 8;
                bgLayer.style.transform = `translate3d(${bgMoveX}px, ${bgMoveY}px, 20px)`;
                
                // Lớp trước trượt cùng hướng chuột mạnh mẽ (nhô nổi ra ngoài)
                const fgMoveX = percentX * 16;
                const fgMoveY = percentY * 16;
                fgLayer.style.transform = `translate3d(${fgMoveX}px, ${fgMoveY}px, 95px) scale(1.04)`;
            }
            
            // 3. Đốm sáng Neon phát quang bám đuổi chuột
            if (glow) {
                glow.style.left = `${x - 150}px`;
                glow.style.top = `${y - 150}px`;
                glow.style.opacity = '1';
            }
        });
        
        // Khi rời chuột, phục hồi vị trí cân bằng mượt mà
        card.addEventListener('mouseleave', function() {
            card.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0)';
            
            if (bgLayer && fgLayer) {
                bgLayer.style.transform = 'translate3d(0, 0, 15px)';
                fgLayer.style.transform = 'translate3d(0, 0, 70px)'; // Trả về trạng thái scale(1) trùng khít hoàn hảo
                
                // Thêm transition tạm thời để phục hồi êm ái
                bgLayer.style.transition = 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)';
                fgLayer.style.transition = 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1), filter 0.6s ease';
            }
            
            if (glow) {
                glow.style.opacity = '0';
                glow.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            }
        });

        card.addEventListener('mouseenter', function() {
            if (bgLayer && fgLayer) {
                // Tắt transition khi di chuột để chuyển động bám dính mượt mà không bị delay
                bgLayer.style.transition = 'none';
                fgLayer.style.transition = 'none';
            }
            if (glow) {
                glow.style.transition = 'none';
            }
        });
    });
});
</script>
