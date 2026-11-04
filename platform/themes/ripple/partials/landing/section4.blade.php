<!-- SECTION 4: FORM THU LEAD -->
@php
    // Đọc ảnh nền duy nhất cho Section 4 từ Theme Option, mặc định là ảnh dải thiên hà kèm 3 chiếc xe
    $bgImage = theme_option('ldp_s4_bg') ? RvMedia::getImageUrl(theme_option('ldp_s4_bg')) : Theme::asset()->url('images/58ccb2e902e84249abf9f017170b1b87b5a2560c.png');
@endphp

<section id="section-lead-form" class="section-lead-form">
  <!-- Background Layer -->
  <div class="background-layers">
    <div class="merged-bg-container">
      <img
        src="{{ $bgImage }}"
        class="bg-layer"
        alt="Background Section 4"
      />
    </div>
  </div>

  <div class="content-container">
    <!-- Registration Form Section -->
    <div class="registration-area">
      <p class="reg-subtitle js-reveal" style="transition-delay: 0.15s;">
        Đăng ký ngay hôm nay để bắt đầu hành trình khám phá
      </p>
      
      <!-- Chuyển tiêu đề sang dạng văn bản CSS thuần chất lượng cao thay vì hình ảnh SVG dễ vỡ -->
      <h2 class="reg-title js-reveal" style="transition-delay: 0.35s;">Kỷ nguyên mới - Công nghệ mới</h2>

      <div class="form-container js-reveal" style="transition-delay: 0.55s;">
        <div class="form-row">
          <div class="form-label desktop-only">Họ/Tên*</div>
          <div class="form-inputs split">
            <div class="input-group">
              <div class="form-label mobile-only">Họ*</div>
              <div class="input-wrapper">
                <input type="text" placeholder="Họ" required />
              </div>
            </div>
            <div class="input-group">
              <div class="form-label mobile-only">Tên*</div>
              <div class="input-wrapper">
                <input type="text" placeholder="Tên" required />
              </div>
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-label desktop-only">
            Email*<br />
            Số Điện Thoại*
          </div>
          <div class="form-inputs split">
            <div class="input-group">
              <div class="form-label mobile-only">Email*</div>
              <div class="input-wrapper">
                <input type="email" placeholder="Email" required />
              </div>
            </div>
            <div class="input-group">
              <div class="form-label mobile-only">Số Điện Thoại*</div>
              <div class="input-wrapper">
                <input type="tel" placeholder="Số điện thoại" required />
              </div>
            </div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-label desktop-only">Tỉnh/Thành*</div>
          <div class="form-inputs full">
            <div class="input-group">
              <div class="form-label mobile-only">Tỉnh/Thành*</div>
              <div class="input-wrapper">
                <input type="text" placeholder="Vui lòng chọn tỉnh thành" required />
              </div>
            </div>
          </div>
        </div>

        <div class="submit-btn-wrapper">
          <button type="submit" class="submit-btn">
            <span class="btn-text">Đăng ký ngay</span>
            <span class="btn-icon">›</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Footer Links Section (Tối giản 100% bằng CSS, sạch bóng các thẻ hình ảnh bị vỡ đường dẫn) -->
    <div class="footer-links js-reveal" style="transition-delay: 0.75s;">
      <a href="#dealer" class="footer-link">
        <span>Đại lý gần nhất</span>
      </a>
      <a href="#products" class="footer-link center-link">
        <span>Sản phẩm</span>
      </a>
      <a href="#contact" class="footer-link">
        <span>Liên hệ</span>
      </a>
    </div>
  </div>
</section>
