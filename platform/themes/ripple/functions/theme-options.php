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
        ->setField($textField('ldp_seo_title', 'opt-text-subsection-ldp-general', 'SEO Title', 'Phú Mỹ Hưng Triton Crown | Chỉ 297 Căn Hộ Hạng Sang Trung Tâm Hồ Bán Nguyệt'))
        ->setField($textField('ldp_seo_description', 'opt-text-subsection-ldp-general', 'SEO Description', 'Phú Mỹ Hưng Triton Crown – Bộ sưu tập giới hạn 297 căn hộ hạng sang ngay trung tâm Hồ Bán Nguyệt (The Crescent Lake), Phú Mỹ Hưng 2.0. 4 mặt tiền đường lớn, hơn 1.200m² tiện ích nghỉ dưỡng 5* chuẩn Luxury châu Âu, bàn giao dự kiến 2028.', 'textarea', 3))
        ->setField($textField('ldp_hotline', 'opt-text-subsection-ldp-general', 'Số Hotline chung', '028 5411 8888'))
        ->setField($textField('ldp_float_target', 'opt-text-subsection-ldp-general', 'Link Zalo OA nút nổi (Floating Contact)', 'https://zalo.me/3379329343257863747'))

        // =====================================================================
        // LANDING PAGE — SECTION 1: HEADER & HERO BANNER
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 1 (Hero)',
            'desc' => 'Quản lý hình ảnh và nội dung Section 1 (Menu & Hero Banner Option 2)',
            'id' => 'opt-text-subsection-ldp-s1',
            'subsection' => true,
            'icon' => 'fa fa-image',
        ])
        ->setField($imageField('ldp_s1_bg', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner (1x - 1440×900 WebP)'))
        ->setField($imageField('ldp_s1_bg_2x', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner Retina (2x - 2880×1800 WebP)'))
        ->setField($imageField('ldp_s1_bg_mobile', 'opt-text-subsection-ldp-s1', 'Ảnh nền Hero Banner Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s1_header_logo', 'opt-text-subsection-ldp-s1', 'Logo thanh Header góc trái (PNG/WebP)'))
        ->setField($imageField('ldp_s1_emblem', 'opt-text-subsection-ldp-s1', 'Logo biểu tượng (Emblem)'))
        ->setField($imageField('ldp_s1_brand_title', 'opt-text-subsection-ldp-s1', 'Ảnh chữ thương hiệu (TRITON CROWN SVG/PNG)'))
        ->setField($textField('ldp_s1_nav_items', 'opt-text-subsection-ldp-s1', 'Menu điều hướng (Mỗi dòng: Tên|Anchor)', "Tổng quan|#overview\nVị trí|#section-towers\nSản phẩm|#location\nTiện ích|#section-resort-amenities\nMặt bằng|#master-plan", 'textarea', 5))
        ->setField($textField('ldp_s1_subtitle_1', 'opt-text-subsection-ldp-s1', 'Tiêu đề chính (Dòng 1)', 'PHÚ MỸ HƯNG 2.0'))
        ->setField($textField('ldp_s1_subtitle_2', 'opt-text-subsection-ldp-s1', 'Tiêu đề phụ (Dòng 2)', 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE'))
        ->setField($textField('ldp_s1_badge', 'opt-text-subsection-ldp-s1', 'Dòng thông tin bàn giao', 'BÀN GIAO 2028'))
        ->setField($textField('ldp_s1_cta_text', 'opt-text-subsection-ldp-s1', 'Text nút Đăng ký báo giá', 'Nhận đặc quyền & báo giá'))
        ->setField($textField('ldp_s1_cta_link', 'opt-text-subsection-ldp-s1', 'Link nút Đăng ký báo giá', '#popup-bao-gia'))
        ->setField($textField('ldp_s1_hotline', 'opt-text-subsection-ldp-s1', 'Số Hotline trên nút Hero', '028 5411 8888'))

        // =====================================================================
        // LANDING PAGE — SECTION 2: 2 TÒA THÁP HỒ BÁN NGUYỆT (Option 2)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 2 (2 Tòa Tháp)',
            'desc' => 'Quản lý hình ảnh, nút CTA và thông tin tổng quan 2 tòa tháp A & B ở Section 2',
            'id' => 'opt-text-subsection-ldp-s2',
            'subsection' => true,
            'icon' => 'fa fa-building',
        ])
        ->setField($imageField('ldp_s2_building_1x', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền trong suốt (1x - 1576×670 WebP)'))
        ->setField($imageField('ldp_s2_building_2x', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền Retina (2x - 3152×1340 WebP)'))
        ->setField($imageField('ldp_s2_building_mobile', 'opt-text-subsection-ldp-s2', 'Ảnh 2 Tòa Tháp tách nền Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s2_wave_img', 'opt-text-subsection-ldp-s2', 'Ảnh họa tiết gợn sóng 2 bên (PNG)'))
        ->setField($textField('ldp_s2_subtitle', 'opt-text-subsection-ldp-s2', 'Tiêu đề phụ', 'Tuyệt tác ngay trung tâm'))
        ->setField($textField('ldp_s2_title', 'opt-text-subsection-ldp-s2', 'Tiêu đề chính', 'Hồ Bán Nguyệt'))
        ->setField($textField('ldp_s2_btn_text', 'opt-text-subsection-ldp-s2', 'Text nút Đăng ký', 'Nhận tư vấn & báo giá'))
        ->setField($textField('ldp_s2_btn_link', 'opt-text-subsection-ldp-s2', 'Link nút Đăng ký', '#popup-bao-gia'))
        ->setField($textField('ldp_s2_hotline', 'opt-text-subsection-ldp-s2', 'Số Hotline trên nút', '028 5411 8888'))
        ->setField($textField('ldp_s2_pin_b_label', 'opt-text-subsection-ldp-s2', 'Nhãn ghim Tháp B', 'THÁP B'))
        ->setField($textField('ldp_s2_pin_a_label', 'opt-text-subsection-ldp-s2', 'Nhãn ghim Tháp A', 'THÁP A'))
        ->setField($textField('ldp_s2_overview_eyebrow', 'opt-text-subsection-ldp-s2', 'Nhãn Tổng quan dự án (cột phải)', 'Tổng quan dự án'))
        ->setField($textField('ldp_s2_overview_title_1', 'opt-text-subsection-ldp-s2', 'Tiêu đề Tổng quan - Dòng 1', 'TUYỆT TÁC NGAY TRUNG TÂM'))
        ->setField($textField('ldp_s2_overview_title_2', 'opt-text-subsection-ldp-s2', 'Tiêu đề Tổng quan - Dòng 2', 'HỒ BÁN NGUYỆT'))
        ->setField($textField('ldp_s2_ta_subtitle', 'opt-text-subsection-ldp-s2', 'Tháp A - Tiêu đề phụ & số tầng', 'Tháp A · 16 tầng'))
        ->setField($textField('ldp_s2_ta_title', 'opt-text-subsection-ldp-s2', 'Tháp A - Tên chủ đề', 'SKY YACHT - DU THUYỀN GIỮA TẦNG KHÔNG'))
        ->setField($textField('ldp_s2_ta_desc', 'opt-text-subsection-ldp-s2', 'Tháp A - Mô tả ngắn', 'Kiến trúc du thuyền độc bản giữa tầng không, ôm trọn sắc xanh hồ Bán Nguyệt.', 'textarea', 2))
        ->setField($textField('ldp_s2_tb_subtitle', 'opt-text-subsection-ldp-s2', 'Tháp B - Tiêu đề phụ & số tầng', 'Tháp B · 18 tầng'))
        ->setField($textField('ldp_s2_tb_title', 'opt-text-subsection-ldp-s2', 'Tháp B - Tên chủ đề', 'WAVE HORIZON - VŨ ĐIỆU CỦA SÓNG'))
        ->setField($textField('ldp_s2_tb_desc', 'opt-text-subsection-ldp-s2', 'Tháp B - Mô tả ngắn', 'Kính cong chạm trần đẳng cấp, mở rộng tầm nhìn panorama không giới hạn.', 'textarea', 2))
        ->setField($textField('ldp_s2_disclaimer', 'opt-text-subsection-ldp-s2', 'Ghi chú góc dưới trái', 'Hình phối cảnh tham khảo - Perspective for reference'))

        // =====================================================================
        // LANDING PAGE — SECTION 4: CHỈ 297 CĂN HỘ TINH TUYỂN & BẢNG THÔNG SỐ
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 4 (Thông Số)',
            'desc' => 'Quản lý ảnh tòa nhà và bảng thông số dự án ở Section 4 (2 chỉ số nổi bật & bảng thông số)',
            'id' => 'opt-text-subsection-ldp-s4',
            'subsection' => true,
            'icon' => 'fa fa-list-alt',
        ])
        ->setField($imageField('ldp_s4_building_1x', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền (1x - 2008×764 WebP)'))
        ->setField($imageField('ldp_s4_building_2x', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền Retina (2x - 4016×1528 WebP)'))
        ->setField($imageField('ldp_s4_building_mobile', 'opt-text-subsection-ldp-s4', 'Ảnh tòa nhà & hồ nước tách nền Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s4_wave_img', 'opt-text-subsection-ldp-s4', 'Ảnh họa tiết gợn sóng 2 bên (PNG)'))
        ->setField($textField('ldp_s4_title_line1', 'opt-text-subsection-ldp-s4', 'Tiêu đề chính - Dòng 1 (Số tự động phóng to)', 'CHỈ 297 CĂN HỘ TINH TUYỂN'))
        ->setField($textField('ldp_s4_title_line2', 'opt-text-subsection-ldp-s4', 'Tiêu đề chính - Dòng 2', 'DÀNH RIÊNG CHO NHỮNG CHỦ NHÂN TINH HOA'))
        ->setField($textField('ldp_s4_stat1_num', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Số lớn', '4'))
        ->setField($textField('ldp_s4_stat1_label', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Tiêu đề', 'MẶT TIỀN ĐƯỜNG LỚN'))
        ->setField($textField('ldp_s4_stat1_desc', 'opt-text-subsection-ldp-s4', 'Chỉ số 1 - Mô tả (Mỗi dòng 1 ý)', 'Trung tâm Hồ Bán Nguyệt', 'textarea', 2))
        ->setField($textField('ldp_s4_stat2_prefix', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Tiền tố', 'Hơn'))
        ->setField($textField('ldp_s4_stat2_num', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Số lớn', '1.200m'))
        ->setField($textField('ldp_s4_stat2_sup', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Số mũ (Superscript)', '2'))
        ->setField($textField('ldp_s4_stat2_label', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Tiêu đề', 'TIỆN ÍCH NGHỈ DƯỠNG'))
        ->setField($textField('ldp_s4_stat2_desc', 'opt-text-subsection-ldp-s4', 'Chỉ số 2 - Mô tả (Mỗi dòng 1 ý)', "Chỗ đỗ ô tô vượt tỷ lệ 1:1\nHoàn thiện chuẩn Luxury châu Âu", 'textarea', 2))
        ->setField($textField('ldp_s4_spec_loc_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Vị trí', 'Vị trí'))
        ->setField($textField('ldp_s4_spec_loc_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Vị trí', 'Trung tâm khu Hồ Bán Nguyệt, Phú Mỹ Hưng, TP. Hồ Chí Minh'))
        ->setField($textField('ldp_s4_spec_area_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Diện tích lô đất', 'Diện tích lô đất'))
        ->setField($textField('ldp_s4_spec_area_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Diện tích lô đất', '12.050 m²'))
        ->setField($textField('ldp_s4_spec_density_label', 'opt-text-subsection-ldp-s4', 'Bảng - Nhãn Mật độ xây dựng', 'Mật độ xây dựng'))
        ->setField($textField('ldp_s4_spec_density_val', 'opt-text-subsection-ldp-s4', 'Bảng - Giá trị Mật độ xây dựng', '58,35%'))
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
        // LANDING PAGE — SECTION 5: 4 LÝ DO NÊN SỞ HỮU
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section 5 (4 Lý Do)',
            'desc' => 'Quản lý tiêu đề, nút CTA và Slider 4 Lý Do Nên Sở Hữu',
            'id' => 'opt-text-subsection-ldp-s5',
            'subsection' => true,
            'icon' => 'fa fa-sliders',
        ])
        ->setField($textField('ldp_s5_big_num', 'opt-text-subsection-ldp-s5', 'Số lớn bên trái tiêu đề', '4'))
        ->setField($textField('ldp_s5_hl_1', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Cụm chữ lớn dòng 1', 'LÝ DO'))
        ->setField($textField('ldp_s5_hl_1_sub', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Cụm chữ nhỏ dòng 1', 'nên sở hữu'))
        ->setField($textField('ldp_s5_hl_2', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 2', 'PHÚ MỸ HƯNG'))
        ->setField($textField('ldp_s5_hl_3', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 3', 'TRITON CROWN'))
        ->setField($textField('ldp_s5_hl_4', 'opt-text-subsection-ldp-s5', 'Tiêu đề - Dòng 4', 'ngay hôm nay'))
        ->setField($textField('ldp_s5_cta_text', 'opt-text-subsection-ldp-s5', 'Text nút Đăng ký tư vấn', 'NHẬN TƯ VẤN & BÁO GIÁ'))
        ->setField($textField('ldp_s5_cta_link', 'opt-text-subsection-ldp-s5', 'Link nút Đăng ký tư vấn', '#popup-bao-gia'))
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
                        'label' => 'Ảnh lớn Full-screen (1x — 1920×1080 WebP)',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh lớn Retina (2x — 2400×1350 WebP, tùy chọn)',
                        'attributes' => [
                            'name' => 'image_2x',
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
        // LANDING PAGE — SECTION 10: MẶT BẰNG TỔNG THỂ & MẶT BẰNG TẦNG (OPTION 2)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Mặt Bằng Tổng Thể & Tầng',
            'desc' => 'Quản lý ảnh Mặt bằng tổng thể, thông số Tháp A & Tháp B và danh sách ảnh Mặt bằng từng tầng (Desktop & Mobile)',
            'id' => 'opt-text-subsection-ldp-s10',
            'subsection' => true,
            'icon' => 'fa fa-map-o',
        ])
        ->setField($textField('ldp_s10_title_line1', 'opt-text-subsection-ldp-s10', 'Tiêu đề chính - Dòng 1', 'MẶT BẰNG TỔNG THỂ'))
        ->setField($textField('ldp_s10_title_line2', 'opt-text-subsection-ldp-s10', 'Tiêu đề chính - Dòng 2', '& MẶT BẰNG TẦNG'))
        ->setField($textField('ldp_s10_tab_master', 'opt-text-subsection-ldp-s10', 'Nhãn Tab 1 (Tổng thể)', 'TỔNG THỂ'))
        ->setField($textField('ldp_s10_tab_ta', 'opt-text-subsection-ldp-s10', 'Nhãn Tab 2 (Tháp A)', 'THÁP A'))
        ->setField($textField('ldp_s10_tab_tb', 'opt-text-subsection-ldp-s10', 'Nhãn Tab 3 (Tháp B)', 'THÁP B'))
        ->setField($imageField('ldp_s10_map_img', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể (1x - 925×900 WebP)'))
        ->setField($imageField('ldp_s10_map_img_2x', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể Retina (2x - 1850×1800 WebP)'))
        ->setField($imageField('ldp_s10_map_img_mobile', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tổng thể Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($imageField('ldp_s10_elevation_a', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt đứng tương tác Tháp A (1x - 1500w WebP)'))
        ->setField($imageField('ldp_s10_elevation_a_2x', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt đứng tương tác Tháp A Retina (2x - 2254w WebP)'))
        ->setField($imageField('ldp_s10_elevation_b', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt đứng tương tác Tháp B (1x - 1500w WebP)'))
        ->setField($imageField('ldp_s10_elevation_b_2x', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt đứng tương tác Tháp B Retina (2x - 2254w WebP)'))
        ->setField($imageField('ldp_s10_floor_default_img', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tầng mặc định (1x — Dùng khi tầng chưa có ảnh riêng)'))
        ->setField($imageField('ldp_s10_floor_default_img_2x', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tầng mặc định Retina (2x)'))
        ->setField($imageField('ldp_s10_floor_default_img_mobile', 'opt-text-subsection-ldp-s10', 'Ảnh Mặt bằng tầng mặc định Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_s10_ta_heading_vi', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp A (Tên tiếng Việt)', 'THÁP A'))
        ->setField($textField('ldp_s10_ta_heading_en', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp A (Tên tiếng Anh)', '/ TOWER A'))
        ->setField($textField('ldp_s10_ta_floors_vi', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp A (Số tầng VN)', 'CAO 16 TẦNG'))
        ->setField($textField('ldp_s10_ta_floors_en', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp A (Số tầng EN)', '/ 16 floors'))
        ->setField($textField('ldp_s10_ta_sig_title', 'opt-text-subsection-ldp-s10', 'Tháp A - Tiêu đề Signature Collection', 'Dòng sản phẩm chủ đạo / Signature Collection:'))
        ->setField($textField('ldp_s10_ta_sig_count', 'opt-text-subsection-ldp-s10', 'Tháp A - Tổng số căn Signature', '148 căn / Units'))
        ->setField($textField('ldp_s10_ta_sig_rows', 'opt-text-subsection-ldp-s10', 'Tháp A - Bảng Signature (Loại|Số căn|Diện tích)', "1 PN / Bedroom|16 căn / Units|59.15 - 67.63 m²\n2 PN / Bedrooms|82 căn / Units|86.63 - 121.01 m²\n3 PN / Bedrooms|46 căn / Units|120.96 - 168.51 m²\n4 PN / Bedrooms|4 căn / Units|168.55 - 190.41 m²", 'textarea', 4))
        ->setField($textField('ldp_s10_ta_tophouse', 'opt-text-subsection-ldp-s10', 'Tháp A - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|2 căn / Units|249.57 - 361.17 m²'))
        ->setField($textField('ldp_s10_ta_lim_title', 'opt-text-subsection-ldp-s10', 'Tháp A - Tiêu đề Limited Edition', 'Bộ sưu tập giới hạn / Limited Edition Collection:'))
        ->setField($textField('ldp_s10_ta_shophouse', 'opt-text-subsection-ldp-s10', 'Tháp A - Shophouses (Loại|Số căn|Diện tích)', 'Shophouses|4 căn / Units|678.93 - 772.63 m²'))
        ->setField($textField('ldp_s10_ta_shops_label', 'opt-text-subsection-ldp-s10', 'Tháp A - Nhãn Sản phẩm TMDV', 'Sản phẩm TMDV / Shops:'))
        ->setField($textField('ldp_s10_ta_shops_val', 'opt-text-subsection-ldp-s10', 'Tháp A - Số lượng Sản phẩm TMDV', '17 Cửa Hàng / Units'))
        ->setField($textField('ldp_s10_tb_heading_vi', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp B (Tên tiếng Việt)', 'THÁP B'))
        ->setField($textField('ldp_s10_tb_heading_en', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp B (Tên tiếng Anh)', '/ TOWER B'))
        ->setField($textField('ldp_s10_tb_floors_vi', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp B (Số tầng VN)', 'CAO 18 TẦNG'))
        ->setField($textField('ldp_s10_tb_floors_en', 'opt-text-subsection-ldp-s10', 'Tab Tổng thể - Tháp B (Số tầng EN)', '/ 18 floors'))
        ->setField($textField('ldp_s10_tb_sig_title', 'opt-text-subsection-ldp-s10', 'Tháp B - Tiêu đề Signature Collection', 'Dòng sản phẩm chủ đạo / Signature Collection:'))
        ->setField($textField('ldp_s10_tb_sig_count', 'opt-text-subsection-ldp-s10', 'Tháp B - Tổng số căn Signature', '142 căn / Units'))
        ->setField($textField('ldp_s10_tb_sig_rows', 'opt-text-subsection-ldp-s10', 'Tháp B - Bảng Signature (Loại|Số căn|Diện tích)', "1 PN / Bedroom|13 căn / Units|64.46 - 66.36 m²\n2 PN / Bedrooms|45 căn / Units|83.39 - 89.99 m²\n3 PN / Bedrooms|76 căn / Units|134.49 - 221.92 m²\n4 PN / Bedrooms|8 căn / Units|225.66 m²", 'textarea', 4))
        ->setField($textField('ldp_s10_tb_tophouse', 'opt-text-subsection-ldp-s10', 'Tháp B - Tophouses (Loại|Số căn|Diện tích)', 'Tophouses|5 căn / Units|215.70 - 385.92 m²'))
        ->setField($textField('ldp_s10_tb_shops_label', 'opt-text-subsection-ldp-s10', 'Tháp B - Nhãn Sản phẩm TMDV', 'Sản phẩm TMDV / Shops:'))
        ->setField($textField('ldp_s10_tb_shops_val', 'opt-text-subsection-ldp-s10', 'Tháp B - Số lượng Sản phẩm TMDV', '11 Cửa Hàng / Units'))
        ->setField([
            'id' => 'ldp_s10_ta_floors',
            'section_id' => 'opt-text-subsection-ldp-s10',
            'type' => 'repeater',
            'label' => 'Danh sách Mặt bằng tầng THÁP A (Click từng tầng để đổi hình)',
            'attributes' => [
                'name' => 'ldp_s10_ta_floors',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => 'Tên tầng (VD: BASEMENT, TẦNG 1, ...)',
                        'attributes' => [
                            'name' => 'label',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh Mặt bằng tầng Desktop (Để trống sẽ dùng ảnh tầng mặc định)',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh Mặt bằng tầng Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                ],
            ],
        ])
        ->setField([
            'id' => 'ldp_s10_tb_floors',
            'section_id' => 'opt-text-subsection-ldp-s10',
            'type' => 'repeater',
            'label' => 'Danh sách Mặt bằng tầng THÁP B (Click từng tầng để đổi hình)',
            'attributes' => [
                'name' => 'ldp_s10_tb_floors',
                'value' => null,
                'fields' => [
                    [
                        'type' => 'text',
                        'label' => 'Tên tầng (VD: BASEMENT, TẦNG 1, ...)',
                        'attributes' => [
                            'name' => 'label',
                            'value' => null,
                            'options' => ['class' => 'form-control'],
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh Mặt bằng tầng Desktop (Để trống sẽ dùng ảnh tầng mặc định)',
                        'attributes' => [
                            'name' => 'image',
                            'value' => null,
                        ],
                    ],
                    [
                        'type' => 'mediaImage',
                        'label' => 'Ảnh Mặt bằng tầng Mobile (≤768px — Tùy chọn)',
                        'attributes' => [
                            'name' => 'image_mobile',
                            'value' => null,
                        ],
                    ],
                ],
            ],
        ])

        // =====================================================================
        // LANDING PAGE — SECTION LEAD: FORM TƯ VẤN ĐẶC QUYỀN (TRƯỚC FOOTER)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Section Lead (Tư Vấn)',
            'desc' => 'Quản lý ảnh Poster bên trái và Form Đăng Ký Tư Vấn Đặc Quyền ngay phía trên Footer',
            'id' => 'opt-text-subsection-ldp-lead',
            'subsection' => true,
            'icon' => 'fa fa-envelope-o',
        ])
        ->setField($imageField('ldp_lead_wave_img', 'opt-text-subsection-ldp-lead', 'Ảnh họa tiết sóng 2 bên trái/phải (PNG)'))
        ->setField($imageField('ldp_lead_poster_img', 'opt-text-subsection-ldp-lead', 'Ảnh Poster bên trái (1x - 459×450 WebP)'))
        ->setField($imageField('ldp_lead_poster_img_2x', 'opt-text-subsection-ldp-lead', 'Ảnh Poster bên trái Retina (2x - 918×900 WebP)'))
        ->setField($imageField('ldp_lead_poster_img_mobile', 'opt-text-subsection-ldp-lead', 'Ảnh Poster Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
        ->setField($textField('ldp_lead_poster_alt', 'opt-text-subsection-ldp-lead', 'Mô tả Alt ảnh Poster', 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt'))
        ->setField($textField('ldp_lead_eyebrow', 'opt-text-subsection-ldp-lead', 'Dòng tiêu đề phụ trên cùng', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_lead_title', 'opt-text-subsection-ldp-lead', 'Tiêu đề chính Form', 'TƯ VẤN ĐẶC QUYỀN'))
        ->setField($textField('ldp_lead_ph_name', 'opt-text-subsection-ldp-lead', 'Placeholder ô Họ và tên', 'Họ và tên'))
        ->setField($textField('ldp_lead_ph_email', 'opt-text-subsection-ldp-lead', 'Placeholder ô Email', 'Email'))
        ->setField($textField('ldp_lead_ph_phone', 'opt-text-subsection-ldp-lead', 'Placeholder ô Số điện thoại', 'Số điện thoại'))
        ->setField($textField('ldp_lead_consent', 'opt-text-subsection-ldp-lead', 'Nội dung checkbox điều khoản bảo mật', 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân', 'textarea', 2))
        ->setField($textField('ldp_lead_btn_text', 'opt-text-subsection-ldp-lead', 'Text nút Gửi form', 'NHẬN TƯ VẤN & BÁO GIÁ'))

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
        ->setField($imageField('ldp_s14_logo_mobile', 'opt-text-subsection-ldp-s14', 'Logo Footer Mobile (≤768px — Để trống sẽ tự dùng ảnh Desktop)'))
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
        ->setField($textField('ldp_s14_form_eyebrow', 'opt-text-subsection-ldp-s14', 'Dòng tiêu đề phụ Form bên phải', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_s14_form_title', 'opt-text-subsection-ldp-s14', 'Tiêu đề chính Form bên phải', 'TƯ VẤN ĐẶC QUYỀN'))
        ->setField($textField('ldp_s14_ph_name', 'opt-text-subsection-ldp-s14', 'Placeholder ô Họ và tên', 'Họ và tên'))
        ->setField($textField('ldp_s14_ph_email', 'opt-text-subsection-ldp-s14', 'Placeholder ô Email', 'Email'))
        ->setField($textField('ldp_s14_ph_phone', 'opt-text-subsection-ldp-s14', 'Placeholder ô Số điện thoại', 'Số điện thoại'))
        ->setField($textField('ldp_s14_consent', 'opt-text-subsection-ldp-s14', 'Nội dung checkbox điều khoản bảo mật', 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân', 'textarea', 2))
        ->setField($textField('ldp_s14_btn_text', 'opt-text-subsection-ldp-s14', 'Text nút Gửi form', 'NHẬN TƯ VẤN & BÁO GIÁ'))
        ->setField($textField('ldp_s14_fb_url', 'opt-text-subsection-ldp-s14', 'Link Facebook', '#'))
        ->setField($textField('ldp_s14_yt_url', 'opt-text-subsection-ldp-s14', 'Link YouTube', '#'))
        ->setField($textField('ldp_s14_tiktok_url', 'opt-text-subsection-ldp-s14', 'Link TikTok', '#'))
        ->setField($textField('ldp_s14_zalo_url', 'opt-text-subsection-ldp-s14', 'Link Zalo OA', 'https://zalo.me/3379329343257863747'))
        ->setField($textField('ldp_s14_linkedin_url', 'opt-text-subsection-ldp-s14', 'Link LinkedIn', '#'))
        ->setField($textField('ldp_s14_disclaimer_1', 'opt-text-subsection-ldp-s14', 'Lưu ý cuối trang - Dòng 1', 'Lưu ý: Thông tin và hình ảnh trên website dự án mang tính chất tham khảo. Mọi thông tin trên website này có thể thay đổi bất kỳ mà không cần thông báo trước.', 'textarea', 2))
        ->setField($textField('ldp_s14_disclaimer_2', 'opt-text-subsection-ldp-s14', 'Lưu ý cuối trang - Dòng 2', 'Thông tin dự án, sản phẩm chính thức liên quan đến căn hộ sẽ căn cứ vào Hợp đồng mua bán.', 'textarea', 2))

        // =====================================================================
        // LANDING PAGE — POPUP ĐĂNG KÝ TƯ VẤN ĐẶC QUYỀN (OPTION 2)
        // =====================================================================
        ->setSection([
            'title' => 'LDP - Popup Tư Vấn',
            'desc' => 'Quản lý ảnh Poster bên trái, nội dung form bên phải và thời gian tự động bật Popup Đăng Ký Tư Vấn Đặc Quyền',
            'id' => 'opt-text-subsection-ldp-popup',
            'subsection' => true,
            'icon' => 'fa fa-window-restore',
        ])
        ->setField($textField('ldp_popup_enabled', 'opt-text-subsection-ldp-popup', 'Tự động hiển thị Popup khi vào trang (yes / no)', 'no'))
        ->setField($textField('ldp_popup_delay', 'opt-text-subsection-ldp-popup', 'Thời gian chờ tự động bật Popup (giây)', '2.5'))
        ->setField($imageField('ldp_popup_poster_img', 'opt-text-subsection-ldp-popup', 'Ảnh Poster bên trái (1x - 557×547 WebP)'))
        ->setField($imageField('ldp_popup_poster_img_2x', 'opt-text-subsection-ldp-popup', 'Ảnh Poster bên trái Retina (2x - 1114×1094 WebP)'))
        ->setField($imageField('ldp_popup_poster_img_mobile', 'opt-text-subsection-ldp-popup', 'Ảnh Poster Mobile (≤768px — Tùy chọn)'))
        ->setField($textField('ldp_popup_poster_alt', 'opt-text-subsection-ldp-popup', 'Mô tả Alt ảnh Poster', 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt'))
        ->setField($textField('ldp_popup_eyebrow', 'opt-text-subsection-ldp-popup', 'Dòng tiêu đề phụ trên cùng', 'ĐĂNG KÝ TƯ VẤN'))
        ->setField($textField('ldp_popup_title', 'opt-text-subsection-ldp-popup', 'Tiêu đề chính Popup', 'TƯ VẤN ĐẶC QUYỀN'))
        ->setField($textField('ldp_popup_ph_name', 'opt-text-subsection-ldp-popup', 'Placeholder ô Họ và tên', 'Họ và tên'))
        ->setField($textField('ldp_popup_ph_email', 'opt-text-subsection-ldp-popup', 'Placeholder ô Email', 'Email'))
        ->setField($textField('ldp_popup_ph_phone', 'opt-text-subsection-ldp-popup', 'Placeholder ô Số điện thoại', 'Số điện thoại'))
        ->setField($textField('ldp_popup_disclaimer', 'opt-text-subsection-ldp-popup', 'Nội dung checkbox điều khoản bảo mật', 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân', 'textarea', 2))
        ->setField($textField('ldp_popup_btn_text', 'opt-text-subsection-ldp-popup', 'Text nút Gửi form', 'NHẬN TƯ VẤN & BÁO GIÁ'));
});
