<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$now = date('Y-m-d H:i:s');

// 1. Ensure 'landing-v2' folder exists in Botble Media Library
$folder = DB::table('media_folders')
    ->where('slug', 'landing-v2')
    ->whereNull('deleted_at')
    ->first();

if (! $folder) {
    $folderId = DB::table('media_folders')->insertGetId([
        'user_id'    => 0,
        'name'       => 'landing-v2',
        'slug'       => 'landing-v2',
        'parent_id'  => 0,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
} else {
    $folderId = (int) $folder->id;
}

// 2. Register landing-v2 files in media_files so Botble Admin Media previews/pickers work seamlessly
$storageRoot = __DIR__ . '/../storage/app/public';
$assetRoot = __DIR__ . '/../platform/themes/ripple/assets/images/landing';
$v2Dir = $storageRoot . '/landing-v2';
if (! is_dir($v2Dir)) {
    @mkdir($v2Dir, 0775, true);
}

$mediaCatalog = [
    ['file' => 'landing-v2/sec1-hero-bg.webp',    'name' => 'sec1-v2-hero-bg',    'alt' => 'Triton Crown Hero Banner 1x',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec1-hero-bg-2x.webp', 'name' => 'sec1-v2-hero-bg-2x', 'alt' => 'Triton Crown Hero Banner 2x',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/logo_hero.webp',       'name' => 'logo-hero',          'alt' => 'Triton Crown Emblem',             'mime' => 'image/webp'],
    ['file' => 'landing-v2/brand_title.svg',      'name' => 'brand-title',        'alt' => 'Triton Crown Brand Title',        'mime' => 'image/svg+xml'],
    ['file' => 'landing-v2/sec2-building.webp',   'name' => 'sec2-v2-building',   'alt' => 'Triton Crown Twin Towers 1x',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec2-building-2x.webp','name' => 'sec2-v2-building-2x','alt' => 'Triton Crown Twin Towers 2x',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec3-wave-pattern.png','name' => 'sec2-v2-wave',       'alt' => 'Triton Crown Wave Pattern',       'mime' => 'image/png'],
    ['file' => 'landing-v2/sec4-building.webp',   'name' => 'sec4-v2-building',   'alt' => 'Triton Crown Building Lake 1x',   'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec4-building-2x.webp','name' => 'sec4-v2-building-2x','alt' => 'Triton Crown Building Lake 2x',   'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-1.webp',   'name' => 'sec5-v2-reason-1',   'alt' => 'Triton Crown Lý Do 01 (1x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-1-2x.webp','name' => 'sec5-v2-reason-1-2x','alt' => 'Triton Crown Lý Do 01 (2x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-2.webp',   'name' => 'sec5-v2-reason-2',   'alt' => 'Triton Crown Lý Do 02 (1x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-2-2x.webp','name' => 'sec5-v2-reason-2-2x','alt' => 'Triton Crown Lý Do 02 (2x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-3.webp',   'name' => 'sec5-v2-reason-3',   'alt' => 'Triton Crown Lý Do 03 (1x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-3-2x.webp','name' => 'sec5-v2-reason-3-2x','alt' => 'Triton Crown Lý Do 03 (2x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-4.webp',   'name' => 'sec5-v2-reason-4',   'alt' => 'Triton Crown Lý Do 04 (1x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/sec5-reason-4-2x.webp','name' => 'sec5-v2-reason-4-2x','alt' => 'Triton Crown Lý Do 04 (2x)',      'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-1.webp',       'name' => 's11-v2-slide-1',       'alt' => 'Triton Crown Hồ Bơi Sang Trọng',  'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-1-thumb.webp', 'name' => 's11-v2-slide-1-thumb', 'alt' => 'Thumb Hồ Bơi Sang Trọng',         'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-2.webp',       'name' => 's11-v2-slide-2',       'alt' => 'Triton Crown Phòng Tiệc Riêng Tư','mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-2-thumb.webp', 'name' => 's11-v2-slide-2-thumb', 'alt' => 'Thumb Phòng Tiệc Riêng Tư',       'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-3.webp',       'name' => 's11-v2-slide-3',       'alt' => 'Triton Crown Thư Viện Đọc Sách',  'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-3-thumb.webp', 'name' => 's11-v2-slide-3-thumb', 'alt' => 'Thumb Thư Viện Đọc Sách',         'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-4.webp',       'name' => 's11-v2-slide-4',       'alt' => 'Triton Crown Phòng Gym & Yoga',   'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-4-thumb.webp', 'name' => 's11-v2-slide-4-thumb', 'alt' => 'Thumb Phòng Gym & Yoga',          'mime' => 'image/webp'],
];

foreach ($mediaCatalog as $item) {
    $abs = $storageRoot . '/' . $item['file'];
    if (! is_file($abs)) {
        $src = $assetRoot . '/' . basename($item['file']);
        if (is_file($src)) {
            @copy($src, $abs);
        }
    }
    if (! is_file($abs)) {
        continue;
    }
    $size = filesize($abs) ?: 0;
    $existing = DB::table('media_files')->where('url', $item['file'])->whereNull('deleted_at')->first();
    if ($existing) {
        DB::table('media_files')->where('id', $existing->id)->update([
            'folder_id'  => $folderId,
            'mime_type'  => $item['mime'],
            'size'       => $size,
            'updated_at' => $now,
        ]);
    } else {
        DB::table('media_files')->insert([
            'user_id'    => 0,
            'name'       => $item['name'],
            'alt'        => $item['alt'],
            'folder_id'  => $folderId,
            'mime_type'  => $item['mime'],
            'size'       => $size,
            'url'        => $item['file'],
            'options'    => '[]',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}

// 3. Upsert Section 1 & Section 2 Theme Options into settings table
$v2Options = [
    // Section 1
    'ldp_hotline'        => '028 5411 8888',
    'ldp_float_target'   => '#section-lead-form-4',
    'ldp_s1_bg'          => 'landing-v2/sec1-hero-bg.webp',
    'ldp_s1_bg_2x'       => 'landing-v2/sec1-hero-bg-2x.webp',
    'ldp_s1_emblem'      => 'landing-v2/logo_hero.webp',
    'ldp_s1_brand_title' => 'landing-v2/brand_title.svg',
    'ldp_s1_nav_items'   => "Tổng quan|#overview\nVị trí|#location\nSản phẩm|#products\nTiện ích|#amenities\nThư viện|#gallery",
    'ldp_s1_subtitle_1'  => 'KHU ĐÔ THỊ PHÚ MỸ HƯNG 2.0',
    'ldp_s1_subtitle_2'  => 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE',
    'ldp_s1_badge'       => 'BÀN GIAO 2028',
    'ldp_s1_cta_text'    => 'Nhận đặc quyền & báo giá',
    'ldp_s1_cta_link'    => '#section-lead-form-4',
    'ldp_s1_hotline'     => '028 5411 8888',

    // Section 2
    'ldp_s2_building_1x'      => 'landing-v2/sec2-building.webp',
    'ldp_s2_building_2x'      => 'landing-v2/sec2-building-2x.webp',
    'ldp_s2_wave_img'         => 'landing-v2/sec3-wave-pattern.png',
    'ldp_s2_subtitle'         => 'Tuyệt tác ngay trung tâm',
    'ldp_s2_title'            => 'Hồ Bán Nguyệt',
    'ldp_s2_btn_text'         => 'Nhận đặc quyền & báo giá',
    'ldp_s2_btn_link'         => '#section-lead-form-4',
    'ldp_s2_hotline'          => '028 5411 8888',
    'ldp_s2_pin_b_label'      => 'THÁP B',
    'ldp_s2_pin_a_label'      => 'THÁP A',
    'ldp_s2_overview_eyebrow' => 'Tổng quan dự án',
    'ldp_s2_overview_title_1' => 'TUYỆT TÁC NGAY TRUNG TÂM',
    'ldp_s2_overview_title_2' => 'HỒ BÁN NGUYỆT',
    'ldp_s2_ta_subtitle'      => 'Tháp A · 16 tầng',
    'ldp_s2_ta_title'         => 'SKY YACHT - DU THUYỀN GIỮA TẦNG KHÔNG',
    'ldp_s2_ta_desc'          => 'Kiến trúc du thuyền độc bản giữa tầng không, ôm trọn sắc xanh hồ Bán Nguyệt.',
    'ldp_s2_tb_subtitle'      => 'Tháp B · 18 tầng',
    'ldp_s2_tb_title'         => 'WAVE HORIZON - VŨ ĐIỆU CỦA SÓNG',
    'ldp_s2_tb_desc'          => 'Kính cong chạm trần đẳng cấp, mở rộng tầm nhìn panorama không giới hạn.',
    'ldp_s2_disclaimer'       => 'Hình phối cảnh tham khảo - Perspective for reference',

    // Section 4 (sau Section 2 sau khi đã xóa Section 3)
    'ldp_s4_building_1x'       => 'landing-v2/sec4-building.webp',
    'ldp_s4_building_2x'       => 'landing-v2/sec4-building-2x.webp',
    'ldp_s4_wave_img'          => 'landing-v2/sec3-wave-pattern.png',
    'ldp_s4_title_line1'       => 'CHỈ 297 CĂN HỘ TINH TUYỂN',
    'ldp_s4_title_line2'       => 'DÀNH RIÊNG CHO NHỮNG CHỦ NHÂN TINH HOA',
    'ldp_s4_stat1_num'         => '4',
    'ldp_s4_stat1_label'       => 'MẶT TIỀN ĐƯỜNG LỚN',
    'ldp_s4_stat1_desc'        => 'Trung tâm Hồ Bán Nguyệt',
    'ldp_s4_stat2_prefix'      => 'Hơn',
    'ldp_s4_stat2_num'         => '1.200m',
    'ldp_s4_stat2_sup'         => '2',
    'ldp_s4_stat2_label'       => 'TIỆN ÍCH NGHỈ DƯỠNG',
    'ldp_s4_stat2_desc'        => "Chỗ đỗ ô tô vượt tỷ lệ 1:1\nHoàn thiện chuẩn Luxury châu Âu",
    'ldp_s4_spec_loc_label'    => 'Vị trí',
    'ldp_s4_spec_loc_val'      => 'Trung tâm khu Hồ Bán Nguyệt, Phú Mỹ Hưng, TP. Hồ Chí Minh',
    'ldp_s4_spec_area_label'   => 'Diện tích lô đất',
    'ldp_s4_spec_area_val'     => '12.050 m²',
    'ldp_s4_spec_density_label'=> 'Mật độ xây dựng',
    'ldp_s4_spec_density_val'  => '58,35%',
    'ldp_s4_spec_ta_label'     => 'Tháp A',
    'ldp_s4_spec_ta_val'       => '16 tầng',
    'ldp_s4_spec_tb_label'     => 'Tháp B',
    'ldp_s4_spec_tb_val'       => '18 tầng',
    'ldp_s4_spec_type_label'   => 'Loại hình căn hộ',
    'ldp_s4_spec_sig_label'    => 'Signature Residences',
    'ldp_s4_spec_sig_val'      => '1PN | 2PN | 3PN | 4PN',
    'ldp_s4_spec_sky_label'    => 'Sky Residences',
    'ldp_s4_spec_sky_val'      => '2PN | 3PN',
    'ldp_s4_spec_inv_label'    => 'Chủ đầu tư',
    'ldp_s4_spec_inv_val'      => 'Công ty TNHH Phát triển Phú Mỹ Hưng',

    // Section 5 (4 Lý do nên sở hữu — đã xóa form lead ngay trên Section 5 & bỏ 4 KPI / 3 mini spec)
    'ldp_s5_big_num'           => '4',
    'ldp_s5_hl_1'              => 'LÝ DO',
    'ldp_s5_hl_1_sub'          => 'nên sở hữu',
    'ldp_s5_hl_2'              => 'PHÚ MỸ HƯNG',
    'ldp_s5_hl_3'              => 'TRITON CROWN',
    'ldp_s5_hl_4'              => 'ngay hôm nay',
    'ldp_s5_cta_text'          => 'ĐĂNG KÝ TƯ VẤN',
    'ldp_s5_cta_link'          => '#section-lead-form-4',
    'ldp_s5_slide1_num'        => '01',
    'ldp_s5_slide1_img'        => 'landing-v2/sec5-reason-1.webp',
    'ldp_s5_slide1_img_2x'     => 'landing-v2/sec5-reason-1-2x.webp',
    'ldp_s5_slide1_desc'       => 'Quỹ đất khan hiếm – Quỹ đất trung tâm Phú Mỹ Hưng chỉ còn dưới 10%, 297 căn hộ Phú Mỹ Hưng Triton Crown là bộ sưu tập căn hộ hạng sang phiên bản giới hạn.',
    'ldp_s5_slide2_num'        => '02',
    'ldp_s5_slide2_img'        => 'landing-v2/sec5-reason-2.webp',
    'ldp_s5_slide2_img_2x'     => 'landing-v2/sec5-reason-2-2x.webp',
    'ldp_s5_slide2_desc'       => 'Tâm điểm Hồ Bán Nguyệt – Tọa lạc tại vị trí kim cương với 4 mặt tiền đường lớn ngay trái tim khu đô thị Phú Mỹ Hưng 2.0, kế cận Cầu Ánh Sao và Crescent Mall.',
    'ldp_s5_slide3_num'        => '03',
    'ldp_s5_slide3_img'        => 'landing-v2/sec5-reason-3.webp',
    'ldp_s5_slide3_img_2x'     => 'landing-v2/sec5-reason-3-2x.webp',
    'ldp_s5_slide3_desc'       => 'Tiện ích nghỉ dưỡng đặc quyền – Hơn 1.200m² tiện ích chuẩn Luxury châu Âu cùng chỗ đỗ ô tô định danh vượt tỷ lệ 1:1 dành riêng cho cộng đồng chủ nhân tinh hoa.',
    'ldp_s5_slide4_num'        => '04',
    'ldp_s5_slide4_img'        => 'landing-v2/sec5-reason-4.webp',
    'ldp_s5_slide4_img_2x'     => 'landing-v2/sec5-reason-4-2x.webp',
    'ldp_s5_slide4_desc'       => 'Bảo chứng bởi uy tín Phú Mỹ Hưng – Hơn 30 năm kiến tạo khu đô thị kiểu mẫu đầu tiên tại Việt Nam, hợp tác cùng đội ngũ tư vấn kiến trúc và nội thất danh tiếng quốc tế.',

    // Section 11 (Tiện ích 5* Resort Living — đặt ngay bên dưới Section 9, cập nhật bộ ảnh Option 2)
    'ldp_s11_title_line1'      => 'ĐẶC QUYỀN TÔN VINH VỊ THẾ',
    'ldp_s11_title_line2'      => 'HƠN 1.200M2 TIỆN ÍCH 5* CHUẨN RESORT LIVING',
    'ldp_s11_slides'           => json_encode([
        [
            ['key' => 'title',        'value' => 'HỒ BƠI SANG TRỌNG'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-1.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-1-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG TIỆC RIÊNG TƯ SANG TRỌNG'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-2.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-2-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'THƯ VIỆN & KHÔNG GIAN ĐỌC SÁCH'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-3.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-3-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG GYM & YOGA TẦM NHÌN CAO'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-4.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-4-thumb.webp'],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
];

foreach ($v2Options as $key => $val) {
    DB::table('settings')->updateOrInsert(
        ['key' => 'theme-ripple-' . $key],
        ['value' => $val]
    );
}

$deprecatedKeys = [
    'theme-ripple-ldp_s1_cards',
    'theme-ripple-ldp_s2_tb_header',
    'theme-ripple-ldp_s2_tb_sig_title',
    'theme-ripple-ldp_s2_tb_sig_count',
    'theme-ripple-ldp_s2_tb_sig_items',
    'theme-ripple-ldp_s2_tb_tophouse',
    'theme-ripple-ldp_s2_tb_shops',
    'theme-ripple-ldp_s2_ta_header',
    'theme-ripple-ldp_s2_ta_sig_title',
    'theme-ripple-ldp_s2_ta_sig_count',
    'theme-ripple-ldp_s2_ta_sig_items',
    'theme-ripple-ldp_s2_ta_tophouse',
    'theme-ripple-ldp_s2_ta_limited_title',
    'theme-ripple-ldp_s2_ta_limited_row',
    'theme-ripple-ldp_s2_ta_shops',
    'theme-ripple-ldp_s3_bg_1x',
    'theme-ripple-ldp_s3_bg_2x',
    'theme-ripple-ldp_s3_bg_mobile',
    'theme-ripple-ldp_s3_wave_img',
    'theme-ripple-ldp_s3_title_line1',
    'theme-ripple-ldp_s3_title_line2',
    'theme-ripple-ldp_s3_subtitle',
    'theme-ripple-ldp_s4_stat3_prefix',
    'theme-ripple-ldp_s4_stat3_num',
    'theme-ripple-ldp_s4_stat3_label',
    'theme-ripple-ldp_s4_stat3_desc',
    'theme-ripple-ldp_s4_spec_handover_label',
    'theme-ripple-ldp_s4_spec_handover_val',
    'theme-ripple-ldp_s5_kpis',
    'theme-ripple-ldp_s5_mini_1',
    'theme-ripple-ldp_s5_mini_2',
    'theme-ripple-ldp_s5_mini_3',
];
DB::table('settings')->whereIn('key', $deprecatedKeys)->delete();
DB::table('settings')
    ->where(function ($q) {
        $q->where('key', 'like', 'theme-ripple-ldp_s6_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s7_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s8_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s10_%');
    })
    ->delete();

echo "Seeded Section 1, 2, 4, 5 & 11 media & settings cleanly (" . count($v2Options) . " theme options).\n";
