<?php

app()->booted(function () {
    $textField = function (string $id, string $sectionId, string $label, ?string $default = null, string $type = 'text', int $rows = 3): array {
        $options = [
            'class' => 'form-control',
        ];
        if ($type === 'textarea') {
            $options['rows'] = $rows;
        } else {
            $options['data-counter'] = 255;
        }

        return [
            'id' => $id,
            'section_id' => $sectionId,
            'type' => $type,
            'label' => $label,
            'attributes' => [
                'name' => $id,
                'value' => $default,
                'options' => $options,
            ],
        ];
    };

    $imageField = function (string $id, string $sectionId, string $label, ?string $default = null): array {
        return [
            'id' => $id,
            'section_id' => $sectionId,
            'type' => 'mediaImage',
            'label' => $label,
            'attributes' => [
                'name' => $id,
                'value' => $default,
            ],
        ];
    };

    theme_option()
        ->setField([
            'id' => 'primary_font',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'googleFonts',
            'label' => __('Primary font'),
            'attributes' => [
                'name' => 'primary_font',
                'value' => 'Roboto',
            ],
        ])
        ->setField([
            'id' => 'primary_color',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'customColor',
            'label' => __('Primary color'),
            'attributes' => [
                'name' => 'primary_color',
                'value' => '#AF0F26',
            ],
        ])
        ->setField([
            'id' => 'default_breadcrumb_banner_image',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'mediaImage',
            'label' => __('Default banner image (1920x170px)'),
            'attributes' => [
                'name' => 'default_breadcrumb_banner_image',
                'value' => null,
            ],
        ])
        ->setField([
            'id' => 'site_description',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'textarea',
            'label' => __('Site description'),
            'attributes' => [
                'name' => 'site_description',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'address',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Address'),
            'attributes' => [
                'name' => 'address',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'website',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'url',
            'label' => __('Website'),
            'attributes' => [
                'name' => 'website',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 255,
                ],
            ],
        ])
        ->setField([
            'id' => 'contact_email',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'email',
            'label' => __('Email'),
            'attributes' => [
                'name' => 'contact_email',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'data-counter' => 120,
                ],
            ],
        ])
        ->setSection([
            'title' => __('Social links'),
            'desc' => __('Social links'),
            'id' => 'opt-text-subsection-social-links',
            'subsection' => true,
            'icon' => 'fa fa-share-alt',
        ])
        ->setField([
            'id' => 'social_links',
            'section_id' => 'opt-text-subsection-social-links',
            'type' => 'repeater',
            'label' => __('Social links'),
            'attributes' => [
                'name' => 'social_links',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => __('Name'),
                        'attributes' => [
                            'name' => 'social-name',
                            'value' => null,
                            'options' => [
                                'class' => 'form-control',
                            ],
                        ],
                    ],
                    [
                        'type' => 'themeIcon',
                        'label' => __('Icon'),
                        'attributes' => [
                            'name' => 'social-icon',
                            'value' => null,
                            'options' => [
                                'class' => 'form-control',
                            ],
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => __('URL'),
                        'attributes' => [
                            'name' => 'social-url',
                            'value' => null,
                            'options' => [
                                'class' => 'form-control',
                            ],
                        ],
                    ],
                ],
            ],
        ])
        ->setField([
            'id' => 'copyright',
            'section_id' => 'opt-text-subsection-general',
            'type' => 'text',
            'label' => __('Copyright'),
            'attributes' => [
                'name' => 'copyright',
                'value' => null,
                'options' => [
                    'class' => 'form-control',
                    'placeholder' => __('Change copyright'),
                    'data-counter' => 255,
                ],
            ],
            'helper' => __('Copyright on footer of site'),
        ])
        ->setField([
            'id' => 'facebook_comment_enabled_in_gallery',
            'section_id' => 'opt-text-subsection-facebook-integration',
            'type' => 'customSelect',
            'label' => __('Enable Facebook comment in the gallery detail?'),
            'attributes' => [
                'name' => 'facebook_comment_enabled_in_gallery',
                'list' => [
                    'no' => trans('core/base::base.no'),
                    'yes' => trans('core/base::base.yes'),
                ],
                'value' => 'no',
            ],
        ])

        // =====================================================================
        // LANDING PAGE — CÀI ĐẶT CHUNG & NÚT LIÊN HỆ NỔI
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Cài đặt chung',
            'desc' => 'Cài đặt SEO, Hotline & Nút liên hệ nổi cho Landing Page',
            'id' => 'opt-text-subsection-ldp-general',
            'subsection' => true,
            'icon' => 'fa fa-cog',
        ])
        ->setField($textField('ldp_seo_title', 'opt-text-subsection-ldp-general', 'SEO Title', 'Triton Crown - Phú Mỹ Hưng'))
        ->setField($textField('ldp_seo_description', 'opt-text-subsection-ldp-general', 'SEO Description', 'Tuyệt tác ngay trung tâm Hồ Bán Nguyệt - Phú Mỹ Hưng 2.0', 'textarea', 2))
        ->setField($textField('ldp_hotline', 'opt-text-subsection-ldp-general', 'Số Hotline chung', '0123456789'))
        ->setField($textField('ldp_float_target', 'opt-text-subsection-ldp-general', 'Link nút gửi yêu cầu nổi', '#section-lead-form'))

        // =====================================================================
        // LANDING PAGE — SECTION 1: HEADER & HERO BANNER
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 1 (Hero)',
            'desc' => 'Quản lý hình ảnh và nội dung Section 1 (Menu & Hero Banner)',
            'id' => 'opt-text-subsection-ldp-s1',
            'subsection' => true,
            'icon' => 'fa fa-image',
        ])
        ->setField($imageField('ldp_s1_bg', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner (1x - 1440×900 WebP)'))
        ->setField($imageField('ldp_s1_bg_2x', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner Retina (2x - 2880×1800 WebP)'))
        ->setField($imageField('ldp_s1_bg_mobile', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s1_emblem', 'opt-text-subsection-ldp-s1', 'Logo biểu tượng (Emblem)'))
        ->setField($imageField('ldp_s1_brand_title', 'opt-text-subsection-ldp-s1', 'Ảnh chữ thương hiệu (TRITON CROWN SVG/PNG)'))
        ->setField($textField('ldp_s1_nav_items', 'opt-text-subsection-ldp-s1', 'Menu điều hướng (Mỗi dòng: Tên|Anchor)', "Tổng quan|#overview\nVị trí|#vi-tri\nSản phẩm|#products\nTiện ích|#amenities\nThư viện|#gallery", 'textarea', 5))
        ->setField($textField('ldp_s1_subtitle_1', 'opt-text-subsection-ldp-s1', 'Tiêu đề phụ 1', 'KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0'))
        ->setField($textField('ldp_s1_subtitle_2', 'opt-text-subsection-ldp-s1', 'Tiêu đề chính', 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE'))
        ->setField($textField('ldp_s1_badge', 'opt-text-subsection-ldp-s1', 'Text nút/nhãn bàn giao', 'BÀN GIAO 2028'))
        ->setField($textField('ldp_s1_cards', 'opt-text-subsection-ldp-s1', '5 Thẻ thông số (Mỗi dòng: Tiền tố|Số|Hậu tố|Nhãn dưới)', "|2|Tháp|(16 tầng - 18 tầng)\n|297||Căn Hộ Tinh Tuyển\nHơn|1,2|Hecta|(Tổng Diện Tích)\n|28||Sản Phẩm TMDV\n|04||Nhà ở Kết hợp TMDV", 'textarea', 5))

        // =====================================================================
        // LANDING PAGE — SECTION 2: 2 TÒA THÁP HỒ BÁN NGUYỆT
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 2 (2 Tòa Tháp)',
            'desc' => 'Quản lý hình nền và thông số 2 tòa tháp A & B ở Section 2',
            'id' => 'opt-text-subsection-ldp-s2',
            'subsection' => true,
            'icon' => 'fa fa-building',
        ])
        ->setField($imageField('ldp_s2_building_1x', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền trong suốt (1x - 1504×785 WebP)'))
        ->setField($imageField('ldp_s2_building_2x', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền Retina (2x - 2288×1194 WebP)'))
        ->setField($imageField('ldp_s2_building_mobile', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s2_wave_img', 'opt-text-subsection-ldp-s2', 'Ảnh họa tiết gợn sóng 2 bên (PNG)'))
        ->setField($textField('ldp_s2_subtitle', 'opt-text-subsection-ldp-s2', 'Tiêu đề phụ', 'Tuyệt tác ngay trung tâm'))
        ->setField($textField('ldp_s2_title', 'opt-text-subsection-ldp-s2', 'Tiêu đề chính', 'Hồ Bán Nguyệt'))
        ->setField($textField('ldp_s2_hotline', 'opt-text-subsection-ldp-s2', 'Số Hotline trên nút', '0123456789'))
        ->setField($textField('ldp_s2_btn_text', 'opt-text-subsection-ldp-s2', 'Text nút Đăng ký', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_s2_btn_link', 'opt-text-subsection-ldp-s2', 'Link nút Đăng ký', '#section-lead-form'))
        ->setField($textField('ldp_s2_tb_header', 'opt-text-subsection-ldp-s2', 'Header Tháp B (Đậm 1|Nhạt 1|Ngăn|Đậm 2|Nhạt 2)', 'THÁP B|/ TOWER B|-|CAO 18 TẦNG|/ 18 floors'))
        ->setField($textField('ldp_s2_tb_sig_title', 'opt-text-subsection-ldp-s2', 'Tháp B - Tiêu đề dòng sản phẩm', 'Dòng sản phẩm chủ đạo / Signature Collection:'))
        ->setField($textField('ldp_s2_tb_sig_count', 'opt-text-subsection-ldp-s2', 'Tháp B - Tổng số căn', '142 căn / Units'))
        ->setField($textField('ldp_s2_tb_sig_items', 'opt-text-subsection-ldp-s2', 'Tháp B - Danh sách căn hộ (Mỗi dòng: Loại|Số căn|Diện tích)', "1 PN / Bedroom|13 căn / Units|64.46 - 66.36 m²\n2 PN / Bedrooms|45 căn / Units|83.39 - 89.99 m²\n3 PN / Bedrooms|76 căn / Units|134.49 - 222.92 m²\n4 PN / Bedrooms|8 căn / Units|225.66 m²", 'textarea', 4))
        ->setField($textField('ldp_s2_tb_tophouse', 'opt-text-subsection-ldp-s2', 'Tháp B - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|5 căn / Units|215.70 - 385.92 m²'))
        ->setField($textField('ldp_s2_tb_shops', 'opt-text-subsection-ldp-s2', 'Tháp B - TMDV / Shops (Nhãn|Giá trị)', 'Sản phẩm TMDV / Shops:|8 Cửa hàng / Units'))
        ->setField($textField('ldp_s2_ta_header', 'opt-text-subsection-ldp-s2', 'Header Tháp A (Đậm 1|Nhạt 1|Ngăn|Đậm 2|Nhạt 2)', 'THÁP A|/ TOWER A|-|CAO 16 TẦNG|/ 16 floors'))
        ->setField($textField('ldp_s2_ta_sig_title', 'opt-text-subsection-ldp-s2', 'Tháp A - Tiêu đề dòng sản phẩm', 'Dòng sản phẩm chủ đạo / Signature Collection:'))
        ->setField($textField('ldp_s2_ta_sig_count', 'opt-text-subsection-ldp-s2', 'Tháp A - Tổng số căn', '148 căn / Units'))
        ->setField($textField('ldp_s2_ta_sig_items', 'opt-text-subsection-ldp-s2', 'Tháp A - Danh sách căn hộ (Mỗi dòng: Loại|Số căn|Diện tích)', "1 PN / Bedroom|16 căn / Units|59.15 - 67.65 m²\n2 PN / Bedrooms|82 căn / Units|86.63 - 121.01 m²\n3 PN / Bedrooms|46 căn / Units|120.96 - 168.51 m²\n4 PN / Bedrooms|4 căn / Units|168.55 - 290.41 m²", 'textarea', 4))
        ->setField($textField('ldp_s2_ta_tophouse', 'opt-text-subsection-ldp-s2', 'Tháp A - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|2 căn / Units|249.57 - 361.17 m²'))
        ->setField($textField('ldp_s2_ta_limited_title', 'opt-text-subsection-ldp-s2', 'Tháp A - Tiêu đề Bộ sưu tập giới hạn', 'Bộ sưu tập giới hạn / Limited Edition Collection'))
        ->setField($textField('ldp_s2_ta_limited_row', 'opt-text-subsection-ldp-s2', 'Tháp A - Shophouses (Loại|Số căn|Diện tích)', 'Shophouses|4 căn / Units|678.93 - 772.63 m²'))
        ->setField($textField('ldp_s2_ta_shops', 'opt-text-subsection-ldp-s2', 'Tháp A - TMDV / Shops (Nhãn|Giá trị)', 'Sản phẩm TMDV / Shops:|17 Cửa hàng / Units'))
        ->setField($textField('ldp_s2_disclaimer', 'opt-text-subsection-ldp-s2', 'Ghi chú góc dưới phải', 'Hình phối cảnh tham khảo - Perspective for reference'))

        // =====================================================================
        // LANDING PAGE — SECTION 3: TÀI SẢN TRUYỀN ĐỜI BÊN HỒ BÁN NGUYỆT
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 3 (Tài Sản)',
            'desc' => 'Quản lý hình nền và tiêu đề Section 3 (Tài Sản Truyền Đời Bên Hồ Bán Nguyệt)',
            'id' => 'opt-text-subsection-ldp-s3',
            'subsection' => true,
            'icon' => 'fa fa-star',
        ])
        ->setField($imageField('ldp_s3_bg_1x', 'opt-text-subsection-ldp-s3', 'Ảnh nền Section 3 (1x)'))
        ->setField($imageField('ldp_s3_bg_2x', 'opt-text-subsection-ldp-s3', 'Ảnh nền Section 3 (2x Retina)'))
        ->setField($imageField('ldp_s3_bg_mobile', 'opt-text-subsection-ldp-s3', 'Ảnh nền Section 3 Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s3_wave_img', 'opt-text-subsection-ldp-s3', 'Ảnh họa tiết gợn sóng góc trái (AI_Image)'))
        ->setField($textField('ldp_s3_title_line1', 'opt-text-subsection-ldp-s3', 'Tiêu đề lớn - Dòng 1', 'TÀI SẢN'))
        ->setField($textField('ldp_s3_title_line2', 'opt-text-subsection-ldp-s3', 'Tiêu đề lớn - Dòng 2', 'TRUYỀN ĐỜI'))
        ->setField($textField('ldp_s3_subtitle', 'opt-text-subsection-ldp-s3', 'Tiêu đề phụ - Dòng 3', 'BÊN HỒ BÁN NGUYỆT'))

        // =====================================================================
        // LANDING PAGE — SECTION 4: CHỈ 297 CĂN HỘ TINH TUYỂN & BẢNG THÔNG SỐ
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 4 (Thông Số)',
            'desc' => 'Quản lý ảnh tòa nhà và bảng thông số dự án ở Section 4',
            'id' => 'opt-text-subsection-ldp-s4',
            'subsection' => true,
            'icon' => 'fa fa-list-alt',
        ])
        ->setField($imageField('ldp_s4_building_1x', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền (1x WebP/PNG)'))
        ->setField($imageField('ldp_s4_building_2x', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền (2x Retina WebP/PNG)'))
        ->setField($imageField('ldp_s4_building_mobile', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s4_wave_img', 'opt-text-subsection-ldp-s4', 'Ảnh họa tiết gợn sóng 2 bên (AI_Image)'))
        ->setField($textField('ldp_s4_title_line1', 'opt-text-subsection-ldp-s4', 'Tiêu đề chính - Dòng 1', 'CHỈ 297 CĂN HỘ TINH TUYỂN'))
        ->setField($textField('ldp_s4_title_line2', 'opt-text-subsection-ldp-s4', 'Tiêu đề chính - Dòng 2', 'DÀNH RIÊNG CHO NHỮNG CHỦ NHÂN TINH HOA'))
        ->setField($textField('ldp_s4_stat1_num', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Số lớn', '4'))
        ->setField($textField('ldp_s4_stat1_label', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Tiêu đề', 'MẶT TIỀN ĐƯỜNG LỚN'))
        ->setField($textField('ldp_s4_stat1_desc', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Mô tả (Mỗi dòng 1 ý)', 'Trung tâm Hồ Bán Nguyệt', 'textarea', 2))
        ->setField($textField('ldp_s4_stat2_prefix', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Tiền tố trên', 'Hơn'))
        ->setField($textField('ldp_s4_stat2_num', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Số lớn', '1.200m'))
        ->setField($textField('ldp_s4_stat2_sup', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Số mũ (Superscript)', '2'))
        ->setField($textField('ldp_s4_stat2_label', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Tiêu đề', 'TIỆN ÍCH NGHỈ DƯỠNG'))
        ->setField($textField('ldp_s4_stat2_desc', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Mô tả (Mỗi dòng 1 ý)', "Chỗ đỗ ô tô vượt tỷ lệ 1:1\nHoàn thiện chuẩn Luxury châu Âu", 'textarea', 2))
        ->setField($textField('ldp_s4_stat3_prefix', 'opt-text-subsection-ldp-s4', 'Chỉ số 3 - Tiền tố trên', 'Quý'))
        ->setField($textField('ldp_s4_stat3_num', 'opt-text-subsection-ldp-s4', 'Chỉ số 3 - Số lớn', 'IV/2028'))
        ->setField($textField('ldp_s4_stat3_label', 'opt-text-subsection-ldp-s4', 'Chỉ số 3 - Tiêu đề', 'DỰ KIẾN BÀN GIAO'))
        ->setField($textField('ldp_s4_stat3_desc', 'opt-text-subsection-ldp-s4', 'Chỉ số 3 - Mô tả (Mỗi dòng 1 ý)', "Bảo chứng bởi uy tín Phú Mỹ Hưng\nhơn 30 năm phát triển", 'textarea', 2))
        ->setField($textField('ldp_s4_spec_loc_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Vị trí', 'Vị trí'))
        ->setField($textField('ldp_s4_spec_loc_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Vị trí', 'Trung tâm khu Hồ Bán Nguyệt, Phú Mỹ Hưng, TP. Hồ Chí Minh'))
        ->setField($textField('ldp_s4_spec_area_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Diện tích lô đất', 'Diện tích lô đất'))
        ->setField($textField('ldp_s4_spec_area_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Diện tích lô đất', '12.050 m²'))
        ->setField($textField('ldp_s4_spec_density_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Mật độ xây dựng', 'Mật độ xây dựng'))
        ->setField($textField('ldp_s4_spec_density_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Mật độ xây dựng', '58,35%'))
        ->setField($textField('ldp_s4_spec_handover_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Bàn giao dự kiến', 'Bàn giao dự kiến'))
        ->setField($textField('ldp_s4_spec_handover_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Bàn giao dự kiến', 'Quý IV/2028'))
        ->setField($textField('ldp_s4_spec_ta_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Tháp A', 'Tháp A'))
        ->setField($textField('ldp_s4_spec_ta_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Tháp A', '16 tầng'))
        ->setField($textField('ldp_s4_spec_tb_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Tháp B', 'Tháp B'))
        ->setField($textField('ldp_s4_spec_tb_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Tháp B', '18 tầng'))
        ->setField($textField('ldp_s4_spec_type_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Loại hình căn hộ', 'Loại hình căn hộ'))
        ->setField($textField('ldp_s4_spec_sig_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Signature Residences', 'Signature Residences'))
        ->setField($textField('ldp_s4_spec_sig_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Signature Residences', '1PN | 2PN | 3PN | 4PN'))
        ->setField($textField('ldp_s4_spec_sky_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Sky Residences', 'Sky Residences'))
        ->setField($textField('ldp_s4_spec_sky_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Sky Residences', '2PN | 3PN'))
        ->setField($textField('ldp_s4_spec_inv_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Chủ đầu tư', 'Chủ đầu tư'))
        ->setField($textField('ldp_s4_spec_inv_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Chủ đầu tư', 'Công ty TNHH Phát triển Phú Mỹ Hưng'))

        // =====================================================================
        // LANDING PAGE — SECTION 5: FORM BÁO GIÁ & 4 LÝ DO NÊN SỞ HỮU
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 5 (Form & 4 Lý Do)',
            'desc' => 'Quản lý Form Nhận Đặc Quyền & Báo Giá và Slider 4 Lý Do Nên Sở Hữu',
            'id' => 'opt-text-subsection-ldp-s5',
            'subsection' => true,
            'icon' => 'fa fa-Sliders',
        ])
        ->setField($imageField('ldp_s5_wave_img', 'opt-text-subsection-ldp-s5', 'Ảnh họa tiết gợn sóng 2 bên Form (AI_Image)'))
        ->setField($textField('ldp_s5_lead_badge', 'opt-text-subsection-ldp-s5', 'Form - Text nhãn đỏ trên cùng', 'SỐ LƯỢNG 297 CĂN HỘ GIỚI HẠN'))
        ->setField($textField('ldp_s5_lead_title', 'opt-text-subsection-ldp-s5', 'Form - Tiêu đề chính', 'NHẬN ĐẶC QUYỀN & BÁO GIÁ'))
        ->setField($textField('ldp_s5_lead_subtitle', 'opt-text-subsection-ldp-s5', 'Form - Tiêu đề phụ', 'Tài liệu & báo giá gửi riêng cho khách đăng ký sớm'))
        ->setField($textField('ldp_s5_lead_ph_name', 'opt-text-subsection-ldp-s5', 'Form - Placeholder Họ tên', 'Họ tên*'))
        ->setField($textField('ldp_s5_lead_ph_phone', 'opt-text-subsection-ldp-s5', 'Form - Placeholder Số điện thoại', 'Số điện thoại*'))
        ->setField($textField('ldp_s5_lead_ph_email', 'opt-text-subsection-ldp-s5', 'Form - Placeholder Email', 'Email*'))
        ->setField($textField('ldp_s5_lead_btn_text', 'opt-text-subsection-ldp-s5', 'Form - Text nút gửi', 'ĐĂNG KÝ BÁO GIÁ'))
        ->setField($textField('ldp_s5_lead_disclaimer', 'opt-text-subsection-ldp-s5', 'Form - Dòng điều khoản bảo mật', '* Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân'))
        ->setField($textField('ldp_s5_kpis', 'opt-text-subsection-ldp-s5', '4 Chỉ số lớn (Mỗi dòng: Số|Nhãn dòng 1|Nhãn dòng 2)', "02|TOÀ THÁP|\n297|CĂN HỘ|TINH TUYỂN\n28|SẢN PHẨM|THƯƠNG MẠI DỊCH VỤ\n04|NHÀ Ở KẾT HỢP|THƯƠNG MẠI DỊCH VỤ", 'textarea', 4))
        ->setField($textField('ldp_s5_mini_1', 'opt-text-subsection-ldp-s5', 'Thông số phụ 1 (Dòng 1 nhạt, dòng 2-3 đậm)', "Vị Trí / Location\nTrung Tâm Khu Hồ Bán Nguyệt\nThe Crescent Lake", 'textarea', 3))
        ->setField($textField('ldp_s5_mini_2', 'opt-text-subsection-ldp-s5', 'Thông số phụ 2 (Dòng 1-2 nhạt, dòng 3 đậm)', "Mật Độ Xây Dựng\nCoverage Ratio (%)\n58.35", 'textarea', 3))
        ->setField($textField('ldp_s5_mini_3', 'opt-text-subsection-ldp-s5', 'Thông số phụ 3 (Dòng 1-2 nhạt, dòng 3 đậm)', "Diện Tích Lô Đất\nSite Area (m²)\n12,050.00", 'textarea', 3))
        ->setField($textField('ldp_s5_big_num', 'opt-text-subsection-ldp-s5', 'Số lớn bên trái tiêu đề', '4'))
        ->setField($textField('ldp_s5_hl_1', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Cụm chữ lớn dòng 1', 'LÝ DO'))
        ->setField($textField('ldp_s5_hl_1_sub', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Cụm chữ nhỏ dòng 1', 'nên sở hữu'))
        ->setField($textField('ldp_s5_hl_2', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 2', 'PHÚ MỸ HƯNG'))
        ->setField($textField('ldp_s5_hl_3', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 3', 'TRITON CROWN'))
        ->setField($textField('ldp_s5_hl_4', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 4', 'ngay hôm nay'))
        ->setField($textField('ldp_s5_cta_text', 'opt-text-subsection-ldp-s5', 'Text nút Đăng ký tư vấn', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_s5_cta_link', 'opt-text-subsection-ldp-s5', 'Link nút Đăng ký tư vấn', '#section-lead-form'))
        ->setField([
            'id' => 'ldp_s5_slides_repeater',
            'section_id' => 'opt-text-subsection-ldp-s5',
            'type' => 'repeater',
            'label' => 'Danh sách Slide Lý do (Không giới hạn số lượng slide)',
            'attributes' => [
                'name' => 'ldp_s5_slides_repeater',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => 'Số thứ tự (VD: 01, 02...)',
                        'attributes' => [
                            'name' => 'num',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh Slide',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh Slide Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'textarea',
                        'label' => 'Nội dung mô tả',
                        'attributes' => [
                            'name' => 'desc',
                            'value' => null,
                            'options' => ['class' => 'form-control', 'rows' => 2],
                        ],
                    ],
                ],
            ],
        ])
        ->setField($textField('ldp_s5_slide1_num', 'opt-text-subsection-ldp-s5', 'Slide 1 - Số thứ tự (Mặc định)', '01'))
        ->setField($imageField('ldp_s5_slide1_img', 'opt-text-subsection-ldp-s5', 'Slide 1 - Ảnh (1x)'))
        ->setField($imageField('ldp_s5_slide1_img_2x', 'opt-text-subsection-ldp-s5', 'Slide 1 - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s5_slide1_img_mobile', 'opt-text-subsection-ldp-s5', 'Slide 1 - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s5_slide1_desc', 'opt-text-subsection-ldp-s5', 'Slide 1 - Nội dung mô tả', 'Quỹ đất khan hiếm – Quỹ đất trung tâm Phú Mỹ Hưng chỉ còn dưới 10%, 297 căn hộ Phú Mỹ Hưng Triton Crown là bộ sưu tập căn hộ hạng sang phiên bản giới hạn.', 'textarea', 3))
        ->setField($textField('ldp_s5_slide2_num', 'opt-text-subsection-ldp-s5', 'Slide 2 - Số thứ tự', '02'))
        ->setField($imageField('ldp_s5_slide2_img', 'opt-text-subsection-ldp-s5', 'Slide 2 - Ảnh (1x)'))
        ->setField($imageField('ldp_s5_slide2_img_2x', 'opt-text-subsection-ldp-s5', 'Slide 2 - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s5_slide2_img_mobile', 'opt-text-subsection-ldp-s5', 'Slide 2 - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s5_slide2_desc', 'opt-text-subsection-ldp-s5', 'Slide 2 - Nội dung mô tả', 'Tâm điểm Hồ Bán Nguyệt – Tọa lạc tại vị trí kim cương với 4 mặt tiền đường lớn ngay trái tim khu đô thị Phú Mỹ Hưng 2.0, kế cận Cầu Ánh Sao và Crescent Mall.', 'textarea', 3))
        ->setField($textField('ldp_s5_slide3_num', 'opt-text-subsection-ldp-s5', 'Slide 3 - Số thứ tự', '03'))
        ->setField($imageField('ldp_s5_slide3_img', 'opt-text-subsection-ldp-s5', 'Slide 3 - Ảnh (1x)'))
        ->setField($imageField('ldp_s5_slide3_img_2x', 'opt-text-subsection-ldp-s5', 'Slide 3 - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s5_slide3_img_mobile', 'opt-text-subsection-ldp-s5', 'Slide 3 - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s5_slide3_desc', 'opt-text-subsection-ldp-s5', 'Slide 3 - Nội dung mô tả', 'Tiện ích nghỉ dưỡng đặc quyền – Hơn 1.200m² tiện ích chuẩn Luxury châu Âu cùng chỗ đỗ ô tô định danh vượt tỷ lệ 1:1 dành riêng cho cộng đồng chủ nhân tinh hoa.', 'textarea', 3))
        ->setField($textField('ldp_s5_slide4_num', 'opt-text-subsection-ldp-s5', 'Slide 4 - Số thứ tự', '04'))
        ->setField($imageField('ldp_s5_slide4_img', 'opt-text-subsection-ldp-s5', 'Slide 4 - Ảnh (1x)'))
        ->setField($imageField('ldp_s5_slide4_img_2x', 'opt-text-subsection-ldp-s5', 'Slide 4 - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s5_slide4_img_mobile', 'opt-text-subsection-ldp-s5', 'Slide 4 - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s5_slide4_desc', 'opt-text-subsection-ldp-s5', 'Slide 4 - Nội dung mô tả', 'Bảo chứng bởi uy tín Phú Mỹ Hưng – Hơn 30 năm kiến tạo khu đô thị kiểu mẫu đầu tiên tại Việt Nam, hợp tác cùng đội ngũ tư vấn kiến trúc và nội thất danh tiếng quốc tế.', 'textarea', 3))

        // =====================================================================
        // LANDING PAGE — SECTION 6: BẢN ĐỒ VỊ TRÍ 3D TÂM ĐIỂM HỒ BÁN NGUYỆT
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 6 (Bản Đồ 3D)',
            'desc' => 'Quản lý tiêu đề, CTA và 6 lớp ảnh Bản đồ quy hoạch 3D ở Section 6',
            'id' => 'opt-text-subsection-ldp-s6',
            'subsection' => true,
            'icon' => 'fa fa-map-marker',
        ])
        ->setField($textField('ldp_s6_title_line1', 'opt-text-subsection-ldp-s6', 'Tiêu đề chính - Dòng 1', 'TÂM ĐIỂM HỒ BÁN NGUYỆT'))
        ->setField($textField('ldp_s6_title_line2', 'opt-text-subsection-ldp-s6', 'Tiêu đề chính - Dòng 2', 'TRÁI TIM PHÚ MỸ HƯNG 2.0'))
        ->setField($textField('ldp_s6_hotline', 'opt-text-subsection-ldp-s6', 'Số Hotline trên nút', '0123456789'))
        ->setField($textField('ldp_s6_btn_text', 'opt-text-subsection-ldp-s6', 'Text nút Đăng ký', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_s6_btn_link', 'opt-text-subsection-ldp-s6', 'Link nút Đăng ký', '#section-lead-form-2'))
        ->setField($imageField('ldp_s6_map_base', 'opt-text-subsection-ldp-s6', 'Lớp 1: Ảnh bản đồ 3D toàn khu (2560x1440 WebP/JPG)'))
        ->setField($imageField('ldp_s6_map_base_mobile', 'opt-text-subsection-ldp-s6', 'Lớp 1: Ảnh bản đồ 3D toàn khu Mobile (≤991px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s6_map_pin', 'opt-text-subsection-ldp-s6', 'Lớp 2: Mô hình 3D Triton Crown + Biển ghim (PNG/WebP)'))
        ->setField($imageField('ldp_s6_road_tranvantra', 'opt-text-subsection-ldp-s6', 'Lớp 3: Nhãn Đường Trần Văn Trà (PNG/WebP)'))
        ->setField($imageField('ldp_s6_road_lutherking', 'opt-text-subsection-ldp-s6', 'Lớp 4: Nhãn Đường Luther King (PNG/WebP)'))
        ->setField($imageField('ldp_s6_road_nguyenkhacvien', 'opt-text-subsection-ldp-s6', 'Lớp 5: Nhãn Đường Nguyễn Khắc Viện (PNG/WebP)'))
        ->setField($imageField('ldp_s6_road_phamthieu', 'opt-text-subsection-ldp-s6', 'Lớp 6: Nhãn Đường Phạm Thiều (PNG/WebP)'))

        // =====================================================================
        // LANDING PAGE — SECTION 7: NƠI TINH HOA QUỐC TẾ HỘI TỤ (ĐỐI TÁC QUỐC TẾ)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 7 (Đối Tác Quốc Tế)',
            'desc' => 'Quản lý tiêu đề, logo Chủ đầu tư Phú Mỹ Hưng và 4 đối tác quốc tế ở Section 7',
            'id' => 'opt-text-subsection-ldp-s7',
            'subsection' => true,
            'icon' => 'fa fa-globe',
        ])
        ->setField($imageField('ldp_s7_wave_img', 'opt-text-subsection-ldp-s7', 'Ảnh họa tiết sóng 2 bên trái/phải (PNG)'))
        ->setField($textField('ldp_s7_title_line1', 'opt-text-subsection-ldp-s7', 'Tiêu đề chính - Dòng 1', 'NƠI TINH HOA QUỐC TẾ'))
        ->setField($textField('ldp_s7_title_line2', 'opt-text-subsection-ldp-s7', 'Tiêu đề chính - Dòng 2', 'HỘI TỤ CÙNG TẦM NHÌN BẢN ĐỊA'))
        ->setField($imageField('ldp_s7_dev_logo', 'opt-text-subsection-ldp-s7', 'Logo Chủ đầu tư Phú Mỹ Hưng (PNG/WebP)'))
        ->setField($textField('ldp_s7_dev_line1', 'opt-text-subsection-ldp-s7', 'Mô tả Chủ đầu tư - Dòng 1', 'Chủ đầu tư kiến tạo khu đô thị kiểu mẫu'))
        ->setField($textField('ldp_s7_dev_line2', 'opt-text-subsection-ldp-s7', 'Mô tả Chủ đầu tư - Dòng 2', 'đầu tiên tại Việt Nam'))
        ->setField($imageField('ldp_s7_p1_logo', 'opt-text-subsection-ldp-s7', 'Đối tác 1 (Handel Architects) - Logo'))
        ->setField($textField('ldp_s7_p1_line1', 'opt-text-subsection-ldp-s7', 'Đối tác 1 - Mô tả tiếng Anh', 'The Visionaries of Architecture'))
        ->setField($textField('ldp_s7_p1_line2', 'opt-text-subsection-ldp-s7', 'Đối tác 1 - Mô tả tiếng Việt', 'Bậc thầy kiến trúc'))
        ->setField($imageField('ldp_s7_p2_logo', 'opt-text-subsection-ldp-s7', 'Đối tác 2 (Matrix) - Logo'))
        ->setField($textField('ldp_s7_p2_line1', 'opt-text-subsection-ldp-s7', 'Đối tác 2 - Mô tả tiếng Anh', 'The Visionaries of Interior'))
        ->setField($textField('ldp_s7_p2_line2', 'opt-text-subsection-ldp-s7', 'Đối tác 2 - Mô tả tiếng Việt', 'Bậc thầy nội thất'))
        ->setField($imageField('ldp_s7_p3_logo', 'opt-text-subsection-ldp-s7', 'Đối tác 3 (H&A) - Logo'))
        ->setField($textField('ldp_s7_p3_line1', 'opt-text-subsection-ldp-s7', 'Đối tác 3 - Mô tả tiếng Anh', 'The Sculptors of Nature'))
        ->setField($textField('ldp_s7_p3_line2', 'opt-text-subsection-ldp-s7', 'Đối tác 3 - Mô tả tiếng Việt', 'Nghệ nhân cảnh quan'))
        ->setField($imageField('ldp_s7_p4_logo', 'opt-text-subsection-ldp-s7', 'Đối tác 4 (BPI) - Logo'))
        ->setField($textField('ldp_s7_p4_line1', 'opt-text-subsection-ldp-s7', 'Đối tác 4 - Mô tả tiếng Anh', 'The Maestros of Light'))
        ->setField($textField('ldp_s7_p4_line2', 'opt-text-subsection-ldp-s7', 'Đối tác 4 - Mô tả tiếng Việt', 'Bậc thầy chiếu sáng nghệ thuật'))

        // =====================================================================
        // LANDING PAGE — SECTION 8: ĐỐI TÁC TƯ VẤN UY TÍN & BẢO CHỨNG EDGE
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 8 (Tư Vấn & EDGE)',
            'desc' => 'Quản lý tiêu đề, 5 đối tác tư vấn chuyên môn và chứng nhận công trình xanh EDGE ở Section 8',
            'id' => 'opt-text-subsection-ldp-s8',
            'subsection' => true,
            'icon' => 'fa fa-certificate',
        ])
        ->setField($textField('ldp_s8_title_line1', 'opt-text-subsection-ldp-s8', 'Tiêu đề trên - Dòng 1', 'DỰ ÁN CÒN ĐƯỢC BẢO CHỨNG CHẤT LƯỢNG'))
        ->setField($textField('ldp_s8_title_line2', 'opt-text-subsection-ldp-s8', 'Tiêu đề trên - Dòng 2', 'BỞI CÁC ĐỐI TÁC TƯ VẤN UY TÍN'))
        ->setField($imageField('ldp_s8_c1_logo', 'opt-text-subsection-ldp-s8', 'Đơn vị 1 (ICIC) - Logo'))
        ->setField($textField('ldp_s8_c1_line1', 'opt-text-subsection-ldp-s8', 'Đơn vị 1 - Dòng 1', 'Tư vấn kiến trúc'))
        ->setField($textField('ldp_s8_c1_line2', 'opt-text-subsection-ldp-s8', 'Đơn vị 1 - Dòng 2', 'địa phương ICIC'))
        ->setField($imageField('ldp_s8_c2_logo', 'opt-text-subsection-ldp-s8', 'Đơn vị 2 (Ardor Green) - Logo'))
        ->setField($textField('ldp_s8_c2_line1', 'opt-text-subsection-ldp-s8', 'Đơn vị 2 - Dòng 1', 'Tư vấn công trình xanh'))
        ->setField($textField('ldp_s8_c2_line2', 'opt-text-subsection-ldp-s8', 'Đơn vị 2 - Dòng 2', 'Ardor Green'))
        ->setField($imageField('ldp_s8_c3_logo', 'opt-text-subsection-ldp-s8', 'Đơn vị 3 (Delhom Acoustique) - Logo'))
        ->setField($textField('ldp_s8_c3_line1', 'opt-text-subsection-ldp-s8', 'Đơn vị 3 - Dòng 1', 'Tư vấn âm học'))
        ->setField($textField('ldp_s8_c3_line2', 'opt-text-subsection-ldp-s8', 'Đơn vị 3 - Dòng 2', 'Delhom Acoustique'))
        ->setField($imageField('ldp_s8_c4_logo', 'opt-text-subsection-ldp-s8', 'Đơn vị 4 (Pioneer Façade) - Logo (Tùy chọn)'))
        ->setField($textField('ldp_s8_c4_line1', 'opt-text-subsection-ldp-s8', 'Đơn vị 4 - Dòng 1', 'Tư vấn mặt đứng'))
        ->setField($textField('ldp_s8_c4_line2', 'opt-text-subsection-ldp-s8', 'Đơn vị 4 - Dòng 2', 'Pioneer Façade'))
        ->setField($imageField('ldp_s8_c5_logo', 'opt-text-subsection-ldp-s8', 'Đơn vị 5 (BOXi) - Logo (Tùy chọn)'))
        ->setField($textField('ldp_s8_c5_line1', 'opt-text-subsection-ldp-s8', 'Đơn vị 5 - Dòng 1', 'Tư vấn biển hiệu'))
        ->setField($textField('ldp_s8_c5_line2', 'opt-text-subsection-ldp-s8', 'Đơn vị 5 - Dòng 2', 'BOXi'))
        ->setField($textField('ldp_s8_edge_title', 'opt-text-subsection-ldp-s8', 'Tiêu đề khối EDGE phía dưới', 'BẢO CHỨNG PHÁT TRIỂN BỀN VỮNG'))
        ->setField($textField('ldp_s8_edge_desc', 'opt-text-subsection-ldp-s8', 'Mô tả chứng nhận EDGE', 'Công trình đạt chứng nhận EDGE, chứng nhận công trình xanh do IFC, thành viên Nhóm Ngân hàng Thế giới phát triển', 'textarea', 2))

        // =====================================================================
        // LANDING PAGE — SECTION 9: ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 9 (3 Dòng Sản Phẩm)',
            'desc' => 'Quản lý tiêu đề, hình ảnh và mô tả của 3 dòng sản phẩm (Signature Residences, Sky Residences, Crown Shops)',
            'id' => 'opt-text-subsection-ldp-s9',
            'subsection' => true,
            'icon' => 'fa fa-th-large',
        ])
        ->setField($textField('ldp_s9_title', 'opt-text-subsection-ldp-s9', 'Tiêu đề chính Section 9', 'ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU'))
        ->setField($imageField('ldp_s9_p1_img', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 (Signature Residences) - Ảnh (1x)'))
        ->setField($imageField('ldp_s9_p1_img_2x', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 (Signature Residences) - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s9_p1_img_mobile', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 (Signature Residences) - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s9_p1_title1', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 - Tiêu đề dòng 1', 'SIGNATURE'))
        ->setField($textField('ldp_s9_p1_title2', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 - Tiêu đề dòng 2', 'RESIDENCES'))
        ->setField($textField('ldp_s9_p1_desc', 'opt-text-subsection-ldp-s9', 'Sản phẩm 1 - Mô tả khi mở rộng', 'Bộ sưu tập căn hộ hạng sang từ 1 – 4 phòng ngủ với thiết kế không gian mở tinh tế, đón trọn ánh sáng tự nhiên và tầm nhìn khoáng đạt về Hồ Bán Nguyệt.', 'textarea', 3))
        ->setField($imageField('ldp_s9_p2_img', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 (Sky Residences) - Ảnh (1x)'))
        ->setField($imageField('ldp_s9_p2_img_2x', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 (Sky Residences) - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s9_p2_img_mobile', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 (Sky Residences) - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s9_p2_title1', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 - Tiêu đề dòng 1', 'SKY'))
        ->setField($textField('ldp_s9_p2_title2', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 - Tiêu đề dòng 2', 'RESIDENCES'))
        ->setField($textField('ldp_s9_p2_desc', 'opt-text-subsection-ldp-s9', 'Sản phẩm 2 - Mô tả', 'Giới hạn chỉ 7 căn, diện tích 215 – 385,92 m², không gian sống biệt lập cùng tầm nhìn khoáng đạt bao trọn đô thị cho những chủ nhân danh giá.', 'textarea', 3))
        ->setField($imageField('ldp_s9_p3_img', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 (Crown Shops) - Ảnh (1x)'))
        ->setField($imageField('ldp_s9_p3_img_2x', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 (Crown Shops) - Ảnh (2x Retina)'))
        ->setField($imageField('ldp_s9_p3_img_mobile', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 (Crown Shops) - Ảnh Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s9_p3_title1', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 - Tiêu đề dòng 1', 'CROWN'))
        ->setField($textField('ldp_s9_p3_title2', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 - Tiêu đề dòng 2', 'SHOPS'))
        ->setField($textField('ldp_s9_p3_desc', 'opt-text-subsection-ldp-s9', 'Sản phẩm 3 - Mô tả khi mở rộng', '28 sản phẩm thương mại dịch vụ và 04 Shophouses phiên bản giới hạn tọa lạc ngay khối đế 4 mặt tiền đường sầm uất bậc nhất trung tâm Phú Mỹ Hưng 2.0.', 'textarea', 3))

        // =====================================================================
        // LANDING PAGE — SECTION 10: MẶT BẰNG TỔNG THỂ & QUY MÔ MỘT BIỂU TƯỢNG
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 10 (Mặt Bằng Tổng Thể)',
            'desc' => 'Quản lý ảnh Mặt bằng tổng thể bên trái và toàn bộ thông số Quy mô Tháp A & Tháp B bên phải',
            'id' => 'opt-text-subsection-ldp-s10',
            'subsection' => true,
            'icon' => 'fa fa-map-o',
        ])
        ->setField($textField('ldp_s10_map_title', 'opt-text-subsection-ldp-s10', 'Tiêu đề trên ảnh Mặt bằng', 'MẶT BẰNG TỔNG THỂ'))
        ->setField($imageField('ldp_s10_map_img', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể bên trái (1x - 969x900)'))
        ->setField($imageField('ldp_s10_map_img_2x', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể bên trái (2x Retina - 1938x1800)'))
        ->setField($imageField('ldp_s10_map_img_mobile', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($textField('ldp_s10_info_title', 'opt-text-subsection-ldp-s10', 'Cột phải - Tiêu đề chính', 'QUY MÔ MỘT BIỂU TƯỢNG'))
        ->setField($textField('ldp_s10_info_subtitle', 'opt-text-subsection-ldp-s10', 'Cột phải - Tiêu đề phụ tiếng Anh', 'The Scale Of An Icon'))
        ->setField($textField('ldp_s10_kpis', 'opt-text-subsection-ldp-s10', '4 Chỉ số KPI (Mỗi dòng: Số|Nhãn dòng 1|Nhãn dòng 2)', "02|TOÀ THÁP / TOWERS|\n297|CĂN HỘ / CONDOS|\n28|SẢN PHẨM TMDV / SHOPS|\n04|NHÀ Ở KẾT HỢP TMDV|/ SHOPHOUSES", 'textarea', 4))
        ->setField($textField('ldp_s10_loc_val', 'opt-text-subsection-ldp-s10', 'Giá trị Vị trí / Location', 'Trung Tâm Khu Hồ Bán Nguyệt / The Crescent Lake'))
        ->setField($textField('ldp_s10_area_val', 'opt-text-subsection-ldp-s10', 'Giá trị Diện tích lô đất (m²)', '12,050.00'))
        ->setField($textField('ldp_s10_cov_val', 'opt-text-subsection-ldp-s10', 'Giá trị Mật độ xây dựng (%)', '58.35'))
        ->setField($textField('ldp_s10_ta_sig_title', 'opt-text-subsection-ldp-s10', 'Tháp A - Tiêu đề Signature Collection', 'Dòng sản phẩm chủ đạo / Signature Collection: 148 căn / Units'))
        ->setField($textField('ldp_s10_ta_sig_rows', 'opt-text-subsection-ldp-s10', 'Tháp A - Bảng Signature (Loại|Số căn|Diện tích)', "1 PN / Bedroom|16 căn / Units|59.15 - 67.63 m²\n2 PN / Bedrooms|82 căn / Units|86.63 - 121.01 m²\n3 PN / Bedrooms|46 căn / Units|120.96 - 168.51 m²\n4 PN / Bedrooms|4 căn / Units|168.55 - 190.41 m²", 'textarea', 4))
        ->setField($textField('ldp_s10_ta_tophouse', 'opt-text-subsection-ldp-s10', 'Tháp A - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|2 căn / Units|249.57 - 361.17 m²'))
        ->setField($textField('ldp_s10_ta_lim_title', 'opt-text-subsection-ldp-s10', 'Tháp A - Tiêu đề Limited Edition', 'Bộ sưu tập giới hạn / Limited Edition Collection:'))
        ->setField($textField('ldp_s10_ta_shophouse', 'opt-text-subsection-ldp-s10', 'Tháp A - Shophouses (Loại|Số căn|Diện tích)', 'Shophouses|4 căn / Units|678.93 - 772.63 m²'))
        ->setField($textField('ldp_s10_ta_shops_label', 'opt-text-subsection-ldp-s10', 'Tháp A - Nhãn Sản phẩm TMDV', 'Sản phẩm TMDV / Shops:'))
        ->setField($textField('ldp_s10_ta_shops_val', 'opt-text-subsection-ldp-s10', 'Tháp A - Số lượng Sản phẩm TMDV', '17 Cửa Hàng / Units'))
        ->setField($textField('ldp_s10_tb_sig_title', 'opt-text-subsection-ldp-s10', 'Tháp B - Tiêu đề Signature Collection', 'Dòng sản phẩm chủ đạo / Signature Collection: 142 căn / Units'))
        ->setField($textField('ldp_s10_tb_sig_rows', 'opt-text-subsection-ldp-s10', 'Tháp B - Bảng Signature (Loại|Số căn|Diện tích)', "1 PN / Bedroom|13 căn / Units|64.46 - 66.36 m²\n2 PN / Bedrooms|45 căn / Units|83.39 - 89.99 m²\n3 PN / Bedrooms|76 căn / Units|134.49 - 221.92 m²\n4 PN / Bedrooms|8 căn / Units|225.66 m²", 'textarea', 4))
        ->setField($textField('ldp_s10_tb_tophouse', 'opt-text-subsection-ldp-s10', 'Tháp B - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|5 căn / Units|215.70 - 385.92 m²'))
        ->setField($textField('ldp_s10_tb_shops_label', 'opt-text-subsection-ldp-s10', 'Tháp B - Nhãn Sản phẩm TMDV', 'Sản phẩm TMDV / Shops:'))
        ->setField($textField('ldp_s10_tb_shops_val', 'opt-text-subsection-ldp-s10', 'Tháp B - Số lượng Sản phẩm TMDV', '11 Cửa Hàng / Units'))
        ->setField($textField('ldp_s10_note_title', 'opt-text-subsection-ldp-s10', 'Ghi chú cuối - Tiêu đề', '* Lưu ý / Note :'))
        ->setField($textField('ldp_s10_note_text', 'opt-text-subsection-ldp-s10', 'Ghi chú cuối - Nội dung', 'Mặt bằng chỉ để tham khảo ý tưởng và thông tin dự án. Thông tin chính thức sẽ căn cứ trên Hợp đồng Quý khách ký với Công ty TNHH Phát triển Phú Mỹ Hưng. The layout is for reference purposes only. The official information must be based on the Contract signed with Phu My Hung Development Corporation.', 'textarea', 3))

        // =====================================================================
        // LANDING PAGE — SECTION 11: TIỆN ÍCH 5* CHUẨN RESORT LIVING (SLIDER ĐỘNG)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 11 (Tiện Ích 5*)',
            'desc' => 'Quản lý tiêu đề và danh sách Slide hình ảnh tiện ích 5* Resort Living (thêm/xóa không giới hạn số lượng hình)',
            'id' => 'opt-text-subsection-ldp-s11',
            'subsection' => true,
            'icon' => 'fa fa-picture-o',
        ])
        ->setField($textField('ldp_s11_title_line1', 'opt-text-subsection-ldp-s11', 'Tiêu đề chính - Dòng 1', 'ĐẶC QUYỀN TÔN VINH VỊ THẾ'))
        ->setField($textField('ldp_s11_title_line2', 'opt-text-subsection-ldp-s11', 'Tiêu đề chính - Dòng 2', 'HƠN 1.200M2 TIỆN ÍCH 5* CHUẨN RESORT LIVING'))
        ->setField([
            'id' => 'ldp_s11_slides',
            'section_id' => 'opt-text-subsection-ldp-s11',
            'type' => 'repeater',
            'label' => 'Danh sách Slide Tiện Ích (Thêm không giới hạn số lượng hình)',
            'attributes' => [
                'name' => 'ldp_s11_slides',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => 'Tên tiện ích (Hiển thị góc dưới bên trái)',
                        'attributes' => [
                            'name' => 'title',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh lớn Full-screen (1920x1200)',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh lớn Mobile (≤768px — Tùy chọn, để trống dùng ảnh Desktop)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh Thumbnail (Tùy chọn - Để trống sẽ tự dùng ảnh lớn)',
                        'attributes' => [
                            'name' => 'thumb',
                            'value' => null,
                        ],
                    ],
                ],
            ],
        ])

        // =====================================================================
        // LANDING PAGE — SECTION 12: BÀN GIAO TIÊU CHUẨN LUXURY CHÂU ÂU (SLIDER ĐỘNG)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 12 (Bàn Giao Luxury)',
            'desc' => 'Quản lý tiêu đề và danh sách Slide vật liệu/nội thất bàn giao chuẩn châu Âu (thêm/xóa không giới hạn số lượng hình)',
            'id' => 'opt-text-subsection-ldp-s12',
            'subsection' => true,
            'icon' => 'fa fa-diamond',
        ])
        ->setField($textField('ldp_s12_title', 'opt-text-subsection-ldp-s12', 'Tiêu đề chính Section 12', 'BÀN GIAO TIÊU CHUẨN LUXURY CHÂU ÂU'))
        ->setField([
            'id' => 'ldp_s12_slides',
            'section_id' => 'opt-text-subsection-ldp-s12',
            'type' => 'repeater',
            'label' => 'Danh sách Slide Bàn Giao (Thêm không giới hạn số lượng hình)',
            'attributes' => [
                'name' => 'ldp_s12_slides',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => 'Tên thương hiệu / Hạng mục (VD: GIANT)',
                        'attributes' => [
                            'name' => 'brand',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'textarea',
                        'label' => 'Mô tả chi tiết vật liệu bàn giao',
                        'attributes' => [
                            'name' => 'desc',
                            'value' => null,
                            'options' => ['class' => 'form-control', 'rows' => 2],
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh bàn giao (1x / 2x)',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh bàn giao Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                ],
            ],
        ])

        // =====================================================================
        // LANDING PAGE — SECTION 13: THƯ VIỆN HÌNH ẢNH & VIDEO (REPEATER ĐỘNG)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 13 (Thư Viện)',
            'desc' => 'Quản lý tiêu đề và danh sách Hình ảnh / Video trong mục Thư Viện (thêm/xóa không giới hạn số lượng)',
            'id' => 'opt-text-subsection-ldp-s13',
            'subsection' => true,
            'icon' => 'fa fa-camera',
        ])
        ->setField($textField('ldp_s13_title', 'opt-text-subsection-ldp-s13', 'Tiêu đề chính Section 13', 'THƯ VIỆN'))
        ->setField($textField('ldp_s13_tab_images', 'opt-text-subsection-ldp-s13', 'Nhãn Tab Hình Ảnh', 'HÌNH ẢNH'))
        ->setField($textField('ldp_s13_tab_videos', 'opt-text-subsection-ldp-s13', 'Nhãn Tab Video', 'VIDEO'))
        ->setField([
            'id' => 'ldp_s13_images',
            'section_id' => 'opt-text-subsection-ldp-s13',
            'type' => 'repeater',
            'label' => 'Danh sách Hình Ảnh Thư Viện (Thêm không giới hạn số lượng hình)',
            'attributes' => [
                'name' => 'ldp_s13_images',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Hình ảnh Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => 'Chú thích ảnh (Tùy chọn)',
                        'attributes' => [
                            'name' => 'title',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                ],
            ],
        ])
        ->setField([
            'id' => 'ldp_s13_videos',
            'section_id' => 'opt-text-subsection-ldp-s13',
            'type' => 'repeater',
            'label' => 'Danh sách Video Thư Viện (Thêm không giới hạn số lượng video)',
            'attributes' => [
                'name' => 'ldp_s13_videos',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh bìa Video (Thumbnail)',
                        'attributes' => [
                            'name' => 'thumb',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh bìa Video Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'thumb_mobile',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => 'Link Video (YouTube URL hoặc file MP4)',
                        'attributes' => [
                            'name' => 'video_url',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => 'Tiêu đề Video (Tùy chọn)',
                        'attributes' => [
                            'name' => 'title',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                ],
            ],
        ])

        // =====================================================================
        // LANDING PAGE — SECTION 14: FOOTER & LIÊN HỆ
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 14 (Footer)',
            'desc' => 'Quản lý logo, địa chỉ 2 văn phòng TP.HCM & Hà Nội, form đăng ký cuối trang, mạng xã hội và lưu ý pháp lý',
            'id' => 'opt-text-subsection-ldp-s14',
            'subsection' => true,
            'icon' => 'fa fa-building',
        ])
        ->setField($imageField('ldp_s14_logo', 'opt-text-subsection-ldp-s14', 'Logo dọc Triton Crown - Phú Mỹ Hưng (PNG)'))
        ->setField($imageField('ldp_s14_wave_img', 'opt-text-subsection-ldp-s14', 'Ảnh họa tiết sóng 2 bên Footer (PNG)'))
        ->setField($textField('ldp_s14_hcm_title', 'opt-text-subsection-ldp-s14', 'Văn phòng 1 - Tiêu đề', 'TP. HỒ CHÍ MINH'))
        ->setField($textField('ldp_s14_hcm_address', 'opt-text-subsection-ldp-s14', 'Văn phòng 1 - Địa chỉ', 'Tầng trệt, Tòa nhà Crescent Residence 3, 109 Tôn Dật Tiên, Khu đô thị Phú Mỹ Hưng, Phường Tân Mỹ, Thành Phố Hồ Chí Minh', 'textarea', 2))
        ->setField($textField('ldp_s14_hcm_hotline', 'opt-text-subsection-ldp-s14', 'Văn phòng 1 - Hotline', '028 5411 8888'))
        ->setField($textField('ldp_s14_hcm_email', 'opt-text-subsection-ldp-s14', 'Văn phòng 1 - Email', 'phumyhung@phumyhung.vn'))
        ->setField($textField('ldp_s14_hcm_hours', 'opt-text-subsection-ldp-s14', 'Văn phòng 1 - Giờ làm việc', '8:00~19:00, cả Chủ nhật & Lễ'))
        ->setField($textField('ldp_s14_hn_title', 'opt-text-subsection-ldp-s14', 'Văn phòng 2 - Tiêu đề', 'TP. HÀ NỘI'))
        ->setField($textField('ldp_s14_hn_address', 'opt-text-subsection-ldp-s14', 'Văn phòng 2 - Địa chỉ', '677 Lạc Long Quân, Tây Hồ, Hà Nội'))
        ->setField($textField('ldp_s14_hn_hotline', 'opt-text-subsection-ldp-s14', 'Văn phòng 2 - Hotline', '024 3936 2640'))
        ->setField($textField('ldp_s14_hn_email', 'opt-text-subsection-ldp-s14', 'Văn phòng 2 - Email', 'phumyhunghanoi@pmh.com.vn'))
        ->setField($textField('ldp_s14_hn_hours', 'opt-text-subsection-ldp-s14', 'Văn phòng 2 - Giờ làm việc', '8:00~19:00, cả Chủ nhật & Lễ'))
        ->setField($textField('ldp_s14_form_title', 'opt-text-subsection-ldp-s14', 'Tiêu đề Form bên phải', 'ĐĂNG KÝ TƯ VẤN NHẬN ĐẶC QUYỀN'))
        ->setField($textField('ldp_s14_ph_name', 'opt-text-subsection-ldp-s14', 'Placeholder ô Họ tên', 'Họ tên*'))
        ->setField($textField('ldp_s14_ph_phone', 'opt-text-subsection-ldp-s14', 'Placeholder ô Số điện thoại', 'Số điện thoại*'))
        ->setField($textField('ldp_s14_ph_email', 'opt-text-subsection-ldp-s14', 'Placeholder ô Email', 'Email*'))
        ->setField($textField('ldp_s14_btn_text', 'opt-text-subsection-ldp-s14', 'Text nút Gửi form', 'ĐĂNG KÝ NGAY'))
        ->setField($textField('ldp_s14_fb_url', 'opt-text-subsection-ldp-s14', 'Link Facebook', '#'))
        ->setField($textField('ldp_s14_yt_url', 'opt-text-subsection-ldp-s14', 'Link YouTube', '#'))
        ->setField($textField('ldp_s14_tiktok_url', 'opt-text-subsection-ldp-s14', 'Link TikTok', '#'))
        ->setField($textField('ldp_s14_zalo_url', 'opt-text-subsection-ldp-s14', 'Link Zalo', '#'))
        ->setField($textField('ldp_s14_linkedin_url', 'opt-text-subsection-ldp-s14', 'Link LinkedIn', '#'))
        ->setField($textField('ldp_s14_disclaimer_1', 'opt-text-subsection-ldp-s14', 'Lưu ý cuối trang - Dòng 1', 'Lưu ý: Thông tin và hình ảnh trên website dự án mang tính chất tham khảo. Mọi thông tin trên website này có thể thay đổi bất kỳ mà không cần thông báo trước.', 'textarea', 2))
        ->setField($textField('ldp_s14_disclaimer_2', 'opt-text-subsection-ldp-s14', 'Lưu ý cuối trang - Dòng 2', 'Thông tin dự án, sản phẩm chính thức liên quan đến căn hộ sẽ căn cứ vào Hợp đồng mua bán.', 'textarea', 2))

        // =====================================================================
        // LANDING PAGE — POPUP ĐĂNG KÝ BÁO GIÁ
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Popup Báo Giá',
            'desc' => 'Quản lý ảnh Poster bên trái, nội dung form bên phải và thời gian tự động bật Popup Đăng Ký Báo Giá',
            'id' => 'opt-text-subsection-ldp-popup',
            'subsection' => true,
            'icon' => 'fa fa-window-restore',
        ])
        ->setField($textField('ldp_popup_enabled', 'opt-text-subsection-ldp-popup', 'Tự động hiển thị Popup khi vào trang (yes / no)', 'no'))
        ->setField($textField('ldp_popup_delay', 'opt-text-subsection-ldp-popup', 'Thời gian chờ tự động bật Popup (giây)', '2.5'))
        ->setField($imageField('ldp_popup_poster_img', 'opt-text-subsection-ldp-popup', 'Ảnh Poster bên trái (1x - 598×747 WebP)'))
        ->setField($imageField('ldp_popup_poster_img_2x', 'opt-text-subsection-ldp-popup', 'Ảnh Poster bên trái Retina (2x - 1196×1494 WebP)'))
        ->setField($imageField('ldp_popup_poster_img_mobile', 'opt-text-subsection-ldp-popup', 'Ảnh Poster Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_popup_poster_alt', 'opt-text-subsection-ldp-popup', 'Mô tả Alt ảnh Poster', 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt'))
        ->setField($textField('ldp_popup_badge', 'opt-text-subsection-ldp-popup', 'Text Badge đỏ phía trên', 'SỐ LƯỢNG 297 CĂN HỘ GIỚI HẠN'))
        ->setField($textField('ldp_popup_title', 'opt-text-subsection-ldp-popup', 'Tiêu đề Popup', 'NHẬN ĐẶC QUYỀN & BÁO GIÁ'))
        ->setField($textField('ldp_popup_subtitle', 'opt-text-subsection-ldp-popup', 'Mô tả ngắn dưới tiêu đề', 'Tài liệu & báo giá gửi riêng cho khách đăng ký sớm'))
        ->setField($textField('ldp_popup_ph_name', 'opt-text-subsection-ldp-popup', 'Placeholder ô 1 (Họ tên)', 'Họ tên*'))
        ->setField($textField('ldp_popup_ph_phone', 'opt-text-subsection-ldp-popup', 'Placeholder ô 2 (Số điện thoại)', 'Số điện thoại*'))
        ->setField($textField('ldp_popup_ph_interest', 'opt-text-subsection-ldp-popup', 'Placeholder ô 3 (Loại hình quan tâm)', 'Loại hình quan tâm*'))
        ->setField($textField('ldp_popup_btn_text', 'opt-text-subsection-ldp-popup', 'Text nút Gửi form', 'ĐĂNG KÝ BÁO GIÁ'))
        ->setField($textField('ldp_popup_disclaimer', 'opt-text-subsection-ldp-popup', 'Dòng lưu ý điều khoản bảo mật', '* Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân', 'textarea', 2));
});
