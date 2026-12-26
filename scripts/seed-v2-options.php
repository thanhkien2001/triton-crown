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
    ['file' => 'landing-v2/favicon.png',          'name' => 'triton-crown-favicon', 'alt' => 'Triton Crown Favicon',          'mime' => 'image/png'],
    ['file' => 'landing-v2/og-triton-crown.jpg',  'name' => 'triton-crown-og',      'alt' => 'Phú Mỹ Hưng Triton Crown - Tuyệt Tác Trung Tâm Hồ Bán Nguyệt', 'mime' => 'image/jpeg'],
    ['file' => 'landing-v2/sec1-hero-bg-2x.webp', 'name' => 'sec1-v2-hero-bg-2x', 'alt' => 'Triton Crown Hero Banner 2x',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/logo_hero.webp',       'name' => 'logo-hero',          'alt' => 'Triton Crown Emblem',             'mime' => 'image/webp'],
    ['file' => 'landing-v2/brand_title.svg',      'name' => 'brand-title',        'alt' => 'Triton Crown Brand Title',        'mime' => 'image/svg+xml'],
    ['file' => 'landing-v2/header-logo.png',      'name' => 'header-logo',        'alt' => 'Triton Crown Header Logo',        'mime' => 'image/png'],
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
    ['file' => 'landing-v2/s9-card-1.webp',       'name' => 's9-v2-card-1',       'alt' => 'Signature Residences (1x)',       'mime' => 'image/webp'],
    ['file' => 'landing-v2/s9-card-1-2x.webp',    'name' => 's9-v2-card-1-2x',    'alt' => 'Signature Residences (2x)',       'mime' => 'image/webp'],
    ['file' => 'landing-v2/s9-card-2.webp',       'name' => 's9-v2-card-2',       'alt' => 'Sky Residences (1x)',             'mime' => 'image/webp'],
    ['file' => 'landing-v2/s9-card-2-2x.webp',    'name' => 's9-v2-card-2-2x',    'alt' => 'Sky Residences (2x)',             'mime' => 'image/webp'],
    ['file' => 'landing-v2/s9-card-3.webp',       'name' => 's9-v2-card-3',       'alt' => 'Crown Shops (1x)',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s9-card-3-2x.webp',    'name' => 's9-v2-card-3-2x',    'alt' => 'Crown Shops (2x)',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-1.webp',       'name' => 's11-v2-slide-1',       'alt' => 'Triton Crown Hồ Bơi Sang Trọng (1x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-1-2x.webp',    'name' => 's11-v2-slide-1-2x',    'alt' => 'Triton Crown Hồ Bơi Sang Trọng (2x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-1-thumb.webp', 'name' => 's11-v2-slide-1-thumb', 'alt' => 'Thumb Hồ Bơi Sang Trọng',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-2.webp',       'name' => 's11-v2-slide-2',       'alt' => 'Triton Crown Phòng Tiệc Riêng Tư (1x)',  'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-2-2x.webp',    'name' => 's11-v2-slide-2-2x',    'alt' => 'Triton Crown Phòng Tiệc Riêng Tư (2x)',  'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-2-thumb.webp', 'name' => 's11-v2-slide-2-thumb', 'alt' => 'Thumb Phòng Tiệc Riêng Tư',              'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-3.webp',       'name' => 's11-v2-slide-3',       'alt' => 'Triton Crown Thư Viện Đọc Sách (1x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-3-2x.webp',    'name' => 's11-v2-slide-3-2x',    'alt' => 'Triton Crown Thư Viện Đọc Sách (2x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-3-thumb.webp', 'name' => 's11-v2-slide-3-thumb', 'alt' => 'Thumb Thư Viện Đọc Sách',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-4.webp',       'name' => 's11-v2-slide-4',       'alt' => 'Triton Crown Phòng Gym & Yoga (1x)',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-4-2x.webp',    'name' => 's11-v2-slide-4-2x',    'alt' => 'Triton Crown Phòng Gym & Yoga (2x)',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-4-thumb.webp', 'name' => 's11-v2-slide-4-thumb', 'alt' => 'Thumb Phòng Gym & Yoga',                 'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-5.webp',       'name' => 's11-v2-slide-5',       'alt' => 'PHÒNG YOGA & PILATES (1x)',              'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-5-2x.webp',    'name' => 's11-v2-slide-5-2x',    'alt' => 'PHÒNG YOGA & PILATES (2x)',              'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-5-thumb.webp', 'name' => 's11-v2-slide-5-thumb', 'alt' => 'PHÒNG YOGA & PILATES (Thumb)',           'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-6.webp',       'name' => 's11-v2-slide-6',       'alt' => 'PHÒNG XÔNG HƠI ĐÁ MUỐI (1x)',            'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-6-2x.webp',    'name' => 's11-v2-slide-6-2x',    'alt' => 'PHÒNG XÔNG HƠI ĐÁ MUỐI (2x)',            'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-6-thumb.webp', 'name' => 's11-v2-slide-6-thumb', 'alt' => 'PHÒNG XÔNG HƠI ĐÁ MUỐI (Thumb)',         'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-7.webp',       'name' => 's11-v2-slide-7',       'alt' => 'PHÒNG THAY ĐỒ CHUẨN SPA (1x)',           'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-7-2x.webp',    'name' => 's11-v2-slide-7-2x',    'alt' => 'PHÒNG THAY ĐỒ CHUẨN SPA (2x)',           'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-7-thumb.webp', 'name' => 's11-v2-slide-7-thumb', 'alt' => 'PHÒNG THAY ĐỒ CHUẨN SPA (Thumb)',        'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-8.webp',       'name' => 's11-v2-slide-8',       'alt' => 'SKY LOUNGE ĐA NĂNG (1x)',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-8-2x.webp',    'name' => 's11-v2-slide-8-2x',    'alt' => 'SKY LOUNGE ĐA NĂNG (2x)',                'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-8-thumb.webp', 'name' => 's11-v2-slide-8-thumb', 'alt' => 'SKY LOUNGE ĐA NĂNG (Thumb)',             'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-9.webp',       'name' => 's11-v2-slide-9',       'alt' => 'NHÀ HÀNG & BAR (1x)',                    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-9-2x.webp',    'name' => 's11-v2-slide-9-2x',    'alt' => 'NHÀ HÀNG & BAR (2x)',                    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-9-thumb.webp', 'name' => 's11-v2-slide-9-thumb', 'alt' => 'NHÀ HÀNG & BAR (Thumb)',                 'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-10.webp',      'name' => 's11-v2-slide-10',      'alt' => 'PHÒNG GOLF (1x)',                        'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-10-2x.webp',   'name' => 's11-v2-slide-10-2x',   'alt' => 'PHÒNG GOLF (2x)',                        'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-10-thumb.webp','name' => 's11-v2-slide-10-thumb','alt' => 'PHÒNG GOLF (Thumb)',                     'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-11.webp',      'name' => 's11-v2-slide-11',      'alt' => 'SÂN CHƠI TRẺ EM NGOÀI TRỜI (1x)',        'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-11-2x.webp',   'name' => 's11-v2-slide-11-2x',   'alt' => 'SÂN CHƠI TRẺ EM NGOÀI TRỜI (2x)',        'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-11-thumb.webp','name' => 's11-v2-slide-11-thumb','alt' => 'SÂN CHƠI TRẺ EM NGOÀI TRỜI (Thumb)',     'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-12.webp',      'name' => 's11-v2-slide-12',      'alt' => 'SẢNH VIP RIÊNG TƯ (1x)',                 'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-12-2x.webp',   'name' => 's11-v2-slide-12-2x',   'alt' => 'SẢNH VIP RIÊNG TƯ (2x)',                 'mime' => 'image/webp'],
    ['file' => 'landing-v2/s11-slide-12-thumb.webp','name' => 's11-v2-slide-12-thumb','alt' => 'SẢNH VIP RIÊNG TƯ (Thumb)',              'mime' => 'image/webp'],
    ['file' => 'landing-v2/s10-master-plan.webp',    'name' => 's10-v2-master-plan',    'alt' => 'Mặt Bằng Tổng Thể Triton Crown (1x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/s10-master-plan-2x.webp', 'name' => 's10-v2-master-plan-2x', 'alt' => 'Mặt Bằng Tổng Thể Triton Crown (2x)',    'mime' => 'image/webp'],
    ['file' => 'landing-v2/floorplans/s10-elevation-a.webp',    'name' => 's10-elevation-a',    'alt' => 'Mặt đứng tương tác Tháp A Triton Crown (1x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/floorplans/s10-elevation-a-2x.webp', 'name' => 's10-elevation-a-2x', 'alt' => 'Mặt đứng tương tác Tháp A Triton Crown (2x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/floorplans/s10-elevation-b.webp',    'name' => 's10-elevation-b',    'alt' => 'Mặt đứng tương tác Tháp B Triton Crown (1x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/floorplans/s10-elevation-b-2x.webp', 'name' => 's10-elevation-b-2x', 'alt' => 'Mặt đứng tương tác Tháp B Triton Crown (2x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/s10-ground-floor.webp',   'name' => 's10-v2-ground-floor',   'alt' => 'Mặt Bằng Tầng Trệt Triton Crown (1x)',   'mime' => 'image/webp'],
    ['file' => 'landing-v2/s10-ground-floor-2x.webp','name' => 's10-v2-ground-floor-2x','alt' => 'Mặt Bằng Tầng Trệt Triton Crown (2x)',   'mime' => 'image/webp'],
    ['file' => 'landing-v2/lead-poster.webp',        'name' => 'lead-v2-poster',        'alt' => 'Triton Crown Poster Tư Vấn Đặc Quyền (1x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/lead-poster-2x.webp',     'name' => 'lead-v2-poster-2x',     'alt' => 'Triton Crown Poster Tư Vấn Đặc Quyền (2x)', 'mime' => 'image/webp'],
    ['file' => 'landing-v2/popup-poster.webp',       'name' => 'popup-v2-poster',       'alt' => 'Triton Crown Popup Poster (1x)',            'mime' => 'image/webp'],
    ['file' => 'landing-v2/popup-poster-2x.webp',    'name' => 'popup-v2-poster-2x',    'alt' => 'Triton Crown Popup Poster (2x)',            'mime' => 'image/webp'],
    ['file' => 'landing-v2/s14-footer-logo.png',     'name' => 's14-v2-footer-logo',    'alt' => 'Triton Crown Footer Logo',                  'mime' => 'image/png'],
];

// Section 10: ảnh mặt bằng tầng Tháp A / Tháp B (xem scripts/s10-floorplans.php)
$s10Plans = require __DIR__ . '/s10-floorplans.php';
$mediaCatalog = array_merge($mediaCatalog, $s10Plans['media']);

foreach ($mediaCatalog as $item) {
    $abs = $storageRoot . '/' . $item['file'];
    if (! is_file($abs)) {
        $src = $assetRoot . '/' . (str_starts_with($item['file'], 'landing-v2/floorplans/') ? 'floorplans/' : '') . basename($item['file']);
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

// 3. Upsert General SEO, Branding & All Landing Page Theme Options into settings table
$v2Options = [
    // General & SEO (Admin -> Appearance -> Theme Options -> General & Logo)
    'site_title'         => 'Phú Mỹ Hưng Triton Crown – Tuyệt Tác Trung Tâm Hồ Bán Nguyệt',
    'show_site_name'     => '0',
    'seo_title'          => 'Phú Mỹ Hưng Triton Crown | Chỉ 297 Căn Hộ Hạng Sang Trung Tâm Hồ Bán Nguyệt',
    'seo_description'    => 'Phú Mỹ Hưng Triton Crown – Bộ sưu tập giới hạn 297 căn hộ hạng sang ngay trung tâm Hồ Bán Nguyệt (The Crescent Lake), Phú Mỹ Hưng 2.0. 4 mặt tiền đường lớn, hơn 1.200m² tiện ích nghỉ dưỡng 5* chuẩn Luxury châu Âu, bàn giao dự kiến 2028.',
    'site_description'   => 'Phú Mỹ Hưng Triton Crown – Tuyệt tác căn hộ hạng sang giới hạn 297 căn ngay trung tâm Hồ Bán Nguyệt, Khu đô thị Phú Mỹ Hưng 2.0, TP. Hồ Chí Minh.',
    'seo_og_image'       => 'landing-v2/og-triton-crown.jpg',
    'favicon'            => 'landing-v2/favicon.png',
    'logo'               => 'landing-v2/s14-footer-logo.png',
    'primary_color'      => '#A42322',
    'address'            => 'Tầng trệt, Tòa nhà Crescent Residence 3, 109 Tôn Dật Tiên, Khu đô thị Phú Mỹ Hưng, Phường Tân Mỹ, TP. Hồ Chí Minh',
    'contact_email'      => 'phumyhung@phumyhung.vn',
    'phone'              => '028 5411 8888',
    'website'            => 'https://phumyhung.vn',
    'copyright'          => '© 2026 Công ty TNHH Phát triển Phú Mỹ Hưng. Bảo lưu mọi quyền.',

    // LDP General & SEO
    'ldp_seo_title'       => 'Phú Mỹ Hưng Triton Crown | Chỉ 297 Căn Hộ Hạng Sang Trung Tâm Hồ Bán Nguyệt',
    'ldp_seo_description' => 'Phú Mỹ Hưng Triton Crown – Bộ sưu tập giới hạn 297 căn hộ hạng sang ngay trung tâm Hồ Bán Nguyệt (The Crescent Lake), Phú Mỹ Hưng 2.0. 4 mặt tiền đường lớn, hơn 1.200m² tiện ích nghỉ dưỡng 5* chuẩn Luxury châu Âu, bàn giao dự kiến 2028.',
    'ldp_hotline'         => '028 5411 8888',
    'ldp_float_target'    => 'https://zalo.me/3379329343257863747',
    'ldp_s1_bg'          => 'landing-v2/sec1-hero-bg.webp',
    'ldp_s1_bg_2x'       => 'landing-v2/sec1-hero-bg-2x.webp',
    'ldp_s1_header_logo' => 'landing-v2/header-logo.png',
    'ldp_s1_emblem'      => 'landing-v2/logo_hero.webp',
    'ldp_s1_brand_title' => 'landing-v2/brand_title.svg',
    'ldp_s1_nav_items'   => "Tổng quan|#overview\nVị trí|#section-towers\nSản phẩm|#location\nTiện ích|#section-resort-amenities\nMặt bằng|#master-plan",
    'ldp_s1_subtitle_1'  => 'PHÚ MỸ HƯNG 2.0',
    'ldp_s1_subtitle_2'  => 'TRUNG TÂM HỒ BÁN NGUYỆT THE CRESCENT LAKE',
    'ldp_s1_badge'       => 'BÀN GIAO 2028',
    'ldp_s1_cta_text'    => 'Nhận tư vấn & báo giá',
    'ldp_s1_cta_link'    => '#popup-bao-gia',
    'ldp_s1_hotline'     => '028 5411 8888',

    // Section 2
    'ldp_s2_building_1x'      => 'landing-v2/sec2-building.webp',
    'ldp_s2_building_2x'      => 'landing-v2/sec2-building-2x.webp',
    'ldp_s2_wave_img'         => 'landing-v2/sec3-wave-pattern.png',
    'ldp_s2_subtitle'         => 'Tuyệt tác ngay trung tâm',
    'ldp_s2_title'            => 'Hồ Bán Nguyệt',
    'ldp_s2_btn_text'         => 'Nhận tư vấn & báo giá',
    'ldp_s2_btn_link'         => '#popup-bao-gia',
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
    'ldp_s5_cta_text'          => 'NHẬN TƯ VẤN & BÁO GIÁ',
    'ldp_s5_cta_link'          => '#popup-bao-gia',
    'ldp_s5_slide1_num'        => '01',
    'ldp_s5_slide1_img'        => 'landing-v2/sec5-reason-1.webp',
    'ldp_s5_slide1_img_2x'     => 'landing-v2/sec5-reason-1-2x.webp',
    'ldp_s5_slide1_desc'       => 'Quỹ đất khan hiếm – Quỹ đất trung tâm Phú Mỹ Hưng chỉ còn dưới 10%, 297 căn hộ Phú Mỹ Hưng Triton Crown là bộ sưu tập căn hộ hạng sang phiên bản giới hạn.',
    'ldp_s5_slide2_num'        => '02',
    'ldp_s5_slide2_img'        => 'landing-v2/sec5-reason-3.webp',
    'ldp_s5_slide2_img_2x'     => 'landing-v2/sec5-reason-3-2x.webp',
    'ldp_s5_slide2_desc'       => 'Tâm điểm Hồ Bán Nguyệt – Tọa lạc tại vị trí kim cương với 4 mặt tiền đường lớn ngay trái tim khu đô thị Phú Mỹ Hưng 2.0, kế cận Cầu Ánh Sao và Crescent Mall.',
    'ldp_s5_slide3_num'        => '03',
    'ldp_s5_slide3_img'        => 'landing-v2/sec5-reason-2.webp',
    'ldp_s5_slide3_img_2x'     => 'landing-v2/sec5-reason-2-2x.webp',
    'ldp_s5_slide3_desc'       => 'Tiện ích nghỉ dưỡng đặc quyền – Hơn 1.200m² tiện ích chuẩn Luxury châu Âu cùng chỗ đỗ ô tô định danh vượt tỷ lệ 1:1 dành riêng cho cộng đồng chủ nhân tinh hoa.',
    'ldp_s5_slide4_num'        => '04',
    'ldp_s5_slide4_img'        => 'landing-v2/sec5-reason-4.webp',
    'ldp_s5_slide4_img_2x'     => 'landing-v2/sec5-reason-4-2x.webp',
    'ldp_s5_slide4_desc'       => 'Bảo chứng bởi uy tín Phú Mỹ Hưng – Hơn 30 năm kiến tạo khu đô thị kiểu mẫu đầu tiên tại Việt Nam, hợp tác cùng đội ngũ tư vấn kiến trúc và nội thất danh tiếng quốc tế.',

    // Section 9 (3 Dòng Sản Phẩm — ảnh 5K gốc xuất 1440×1000 1x & 2400×1666 2x sắc nét)
    'ldp_s9_title'             => 'ĐA DẠNG SẢN PHẨM CHO MỌI NHU CẦU',
    'ldp_s9_p1_img'            => 'landing-v2/s9-card-1.webp',
    'ldp_s9_p1_img_2x'         => 'landing-v2/s9-card-1-2x.webp',
    'ldp_s9_p1_title1'         => 'SIGNATURE',
    'ldp_s9_p1_title2'         => 'RESIDENCES',
    'ldp_s9_p1_desc'           => 'Bộ sưu tập căn hộ hạng sang từ 1 – 4 phòng ngủ với thiết kế không gian mở tinh tế, đón trọn ánh sáng tự nhiên và tầm nhìn khoáng đạt về Hồ Bán Nguyệt.',
    'ldp_s9_p2_img'            => 'landing-v2/s9-card-2.webp',
    'ldp_s9_p2_img_2x'         => 'landing-v2/s9-card-2-2x.webp',
    'ldp_s9_p2_title1'         => 'SKY',
    'ldp_s9_p2_title2'         => 'RESIDENCES',
    'ldp_s9_p2_desc'           => 'Giới hạn chỉ 7 căn, diện tích 215 – 385,92 m², không gian sống biệt lập cùng tầm nhìn khoáng đạt bao trọn đô thị cho những chủ nhân danh giá.',
    'ldp_s9_p3_img'            => 'landing-v2/s9-card-3.webp',
    'ldp_s9_p3_img_2x'         => 'landing-v2/s9-card-3-2x.webp',
    'ldp_s9_p3_title1'         => 'CROWN',
    'ldp_s9_p3_title2'         => 'SHOPS',
    'ldp_s9_p3_desc'           => '28 sản phẩm thương mại dịch vụ và 04 Shophouses phiên bản giới hạn tọa lạc ngay khối đế 4 mặt tiền đường sầm uất bậc nhất trung tâm Phú Mỹ Hưng 2.0.',

    // Section 11 (Tiện ích 5* Resort Living — đặt ngay bên dưới Section 9, cập nhật bộ ảnh Option 2)
    'ldp_s11_title_line1'      => 'ĐẶC QUYỀN TÔN VINH VỊ THẾ',
    'ldp_s11_title_line2'      => 'HƠN 1.200M2 TIỆN ÍCH 5* CHUẨN RESORT LIVING',
    'ldp_s11_slides'           => json_encode([
        [
            ['key' => 'title',        'value' => 'HỒ BƠI SANG TRỌNG'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-1.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-1-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-1-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG TIỆC RIÊNG TƯ SANG TRỌNG'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-2.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-2-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-2-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'THƯ VIỆN & KHÔNG GIAN ĐỌC SÁCH'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-3.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-3-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-3-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG GYM & YOGA TẦM NHÌN CAO'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-4.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-4-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-4-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG YOGA & PILATES'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-5.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-5-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-5-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG XÔNG HƠI ĐÁ MUỐI'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-6.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-6-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-6-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG THAY ĐỒ CHUẨN SPA'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-7.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-7-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-7-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'SKY LOUNGE ĐA NĂNG'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-8.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-8-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-8-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'NHÀ HÀNG & BAR'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-9.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-9-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-9-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'PHÒNG GOLF'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-10.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-10-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-10-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'SÂN CHƠI TRẺ EM NGOÀI TRỜI'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-11.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-11-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-11-thumb.webp'],
        ],
        [
            ['key' => 'title',        'value' => 'SẢNH VIP RIÊNG TƯ'],
            ['key' => 'image',        'value' => 'landing-v2/s11-slide-12.webp'],
            ['key' => 'image_2x',     'value' => 'landing-v2/s11-slide-12-2x.webp'],
            ['key' => 'image_mobile', 'value' => ''],
            ['key' => 'thumb',        'value' => 'landing-v2/s11-slide-12-thumb.webp'],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),

    // Section 10 (Mặt Bằng Tổng Thể & Mặt Bằng Tầng — Option 2: đặt dưới Section 11, trên Footer)
    'ldp_s10_title_line1'            => 'MẶT BẰNG TỔNG THỂ',
    'ldp_s10_title_line2'            => '& MẶT BẰNG TẦNG',
    'ldp_s10_tab_master'             => 'TỔNG THỂ',
    'ldp_s10_tab_ta'                 => 'THÁP A',
    'ldp_s10_tab_tb'                 => 'THÁP B',
    'ldp_s10_map_img'                => 'landing-v2/s10-master-plan.webp',
    'ldp_s10_map_img_2x'             => 'landing-v2/s10-master-plan-2x.webp',
    'ldp_s10_elevation_a'            => 'landing-v2/floorplans/s10-elevation-a.webp',
    'ldp_s10_elevation_a_2x'         => 'landing-v2/floorplans/s10-elevation-a-2x.webp',
    'ldp_s10_elevation_b'            => 'landing-v2/floorplans/s10-elevation-b.webp',
    'ldp_s10_elevation_b_2x'         => 'landing-v2/floorplans/s10-elevation-b-2x.webp',
    'ldp_s10_floor_default_img'      => 'landing-v2/s10-ground-floor.webp',
    'ldp_s10_floor_default_img_2x'   => 'landing-v2/s10-ground-floor-2x.webp',
    'ldp_s10_ta_heading_vi'          => 'THÁP A',
    'ldp_s10_ta_heading_en'          => '/ TOWER A',
    'ldp_s10_ta_floors_vi'           => 'CAO 16 TẦNG',
    'ldp_s10_ta_floors_en'           => '/ 16 floors',
    'ldp_s10_ta_sig_title'           => 'Dòng sản phẩm chủ đạo / Signature Collection:',
    'ldp_s10_ta_sig_count'           => '148 căn / Units',
    'ldp_s10_ta_sig_rows'            => "1 PN / Bedroom|16 căn / Units|59.15 - 67.63 m²\n2 PN / Bedrooms|82 căn / Units|86.63 - 121.01 m²\n3 PN / Bedrooms|46 căn / Units|120.96 - 168.51 m²\n4 PN / Bedrooms|4 căn / Units|168.55 - 190.41 m²",
    'ldp_s10_ta_tophouse'            => 'Tophouses|2 căn / Units|249.57 - 361.17 m²',
    'ldp_s10_ta_lim_title'           => 'Bộ sưu tập giới hạn / Limited Edition Collection:',
    'ldp_s10_ta_shophouse'           => 'Shophouses|4 căn / Units|678.93 - 772.63 m²',
    'ldp_s10_ta_shops_label'         => 'Sản phẩm TMDV / Shops:',
    'ldp_s10_ta_shops_val'           => '17 Cửa Hàng / Units',
    'ldp_s10_tb_heading_vi'          => 'THÁP B',
    'ldp_s10_tb_heading_en'          => '/ TOWER B',
    'ldp_s10_tb_floors_vi'           => 'CAO 18 TẦNG',
    'ldp_s10_tb_floors_en'           => '/ 18 floors',
    'ldp_s10_tb_sig_title'           => 'Dòng sản phẩm chủ đạo / Signature Collection:',
    'ldp_s10_tb_sig_count'           => '142 căn / Units',
    'ldp_s10_tb_sig_rows'            => "1 PN / Bedroom|13 căn / Units|64.46 - 66.36 m²\n2 PN / Bedrooms|45 căn / Units|83.39 - 89.99 m²\n3 PN / Bedrooms|76 căn / Units|134.49 - 221.92 m²\n4 PN / Bedrooms|8 căn / Units|225.66 m²",
    'ldp_s10_tb_tophouse'            => 'Tophouses|5 căn / Units|215.70 - 385.92 m²',
    'ldp_s10_tb_shops_label'         => 'Sản phẩm TMDV / Shops:',
    'ldp_s10_tb_shops_val'           => '11 Cửa Hàng / Units',
    // Mặt bằng tầng + mini map: dữ liệu thật từ scripts/s10-floorplans.php
    ...$s10Plans['options'],

    // Section Lead (Đăng Ký Tư Vấn Đặc Quyền — Option 2, đặt ngay trên Footer)
    'ldp_lead_wave_img'              => 'landing-v2/sec3-wave-pattern.png',
    'ldp_lead_poster_img'            => 'landing-v2/lead-poster.webp',
    'ldp_lead_poster_img_2x'         => 'landing-v2/lead-poster-2x.webp',
    'ldp_lead_poster_alt'            => 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt',
    'ldp_lead_eyebrow'               => 'ĐĂNG KÝ TƯ VẤN',
    'ldp_lead_title'                 => 'TƯ VẤN ĐẶC QUYỀN',
    'ldp_lead_ph_name'               => 'Họ và tên',
    'ldp_lead_ph_email'              => 'Email',
    'ldp_lead_ph_phone'              => 'Số điện thoại',
    'ldp_lead_consent'               => 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân',
    'ldp_lead_btn_text'              => 'NHẬN TƯ VẤN & BÁO GIÁ',

    // Section 14 (Footer — Option 2)
    'ldp_s14_logo'                   => 'landing-v2/s14-footer-logo.png',
    'ldp_s14_hcm_title'              => 'TP. HỒ CHÍ MINH',
    'ldp_s14_hcm_address'            => 'Tầng trệt, Tòa nhà Crescent Residence 3, 109 Tôn Dật Tiên, Khu đô thị Phú Mỹ Hưng, Phường Tân Mỹ, Thành Phố Hồ Chí Minh',
    'ldp_s14_hcm_hotline'            => '028 5411 8888',
    'ldp_s14_hcm_email'              => 'phumyhung@phumyhung.vn',
    'ldp_s14_hcm_hours'              => '8:00~19:00, cả Chủ nhật & Lễ',
    'ldp_s14_hn_title'               => 'TP. HÀ NỘI',
    'ldp_s14_hn_address'             => '677 Lạc Long Quân, Tây Hồ, Hà Nội',
    'ldp_s14_hn_hotline'             => '024 3936 2640',
    'ldp_s14_hn_email'               => 'phumyhunghanoi@pmh.com.vn',
    'ldp_s14_hn_hours'               => '8:00~19:00, cả Chủ nhật & Lễ',
    'ldp_s14_form_eyebrow'           => 'ĐĂNG KÝ TƯ VẤN',
    'ldp_s14_form_title'             => 'TƯ VẤN ĐẶC QUYỀN',
    'ldp_s14_ph_name'                => 'Họ và tên',
    'ldp_s14_ph_email'               => 'Email',
    'ldp_s14_ph_phone'               => 'Số điện thoại',
    'ldp_s14_consent'                => 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân',
    'ldp_s14_btn_text'               => 'NHẬN TƯ VẤN & BÁO GIÁ',
    'ldp_s14_disclaimer_1'           => 'Lưu ý: Thông tin và hình ảnh trên website dự án mang tính chất tham khảo. Mọi thông tin trên website này có thể thay đổi bất kỳ mà không cần thông báo trước.',
    'ldp_s14_disclaimer_2'           => 'Thông tin dự án, sản phẩm chính thức liên quan đến căn hộ sẽ căn cứ vào Hợp đồng mua bán.',

    // Popup Đăng Ký Tư Vấn Đặc Quyền (Option 2: Page 3 PDF, giữ tắt auto-open mặc định)
    'ldp_popup_enabled'              => 'no',
    'ldp_popup_delay'                => '2.5',
    'ldp_popup_poster_img'           => 'landing-v2/popup-poster.webp',
    'ldp_popup_poster_img_2x'        => 'landing-v2/popup-poster-2x.webp',
    'ldp_popup_poster_alt'           => 'Triton Crown Phú Mỹ Hưng - Tâm điểm tương lai ngay trái tim Hồ Bán Nguyệt',
    'ldp_popup_eyebrow'              => 'ĐĂNG KÝ TƯ VẤN',
    'ldp_popup_title'                => 'TƯ VẤN ĐẶC QUYỀN',
    'ldp_popup_ph_name'              => 'Họ và tên',
    'ldp_popup_ph_email'             => 'Email',
    'ldp_popup_ph_phone'             => 'Số điện thoại',
    'ldp_popup_disclaimer'           => 'Khi đăng ký, Tôi đồng ý với các điều khoản trong chính sách bảo vệ dữ liệu cá nhân',
    'ldp_popup_btn_text'             => 'NHẬN TƯ VẤN & BÁO GIÁ',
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
    'theme-ripple-ldp_s5_wave_img',
    'theme-ripple-ldp_s10_map_title',
    'theme-ripple-ldp_s10_info_title',
    'theme-ripple-ldp_s10_info_subtitle',
    'theme-ripple-ldp_s10_kpis',
    'theme-ripple-ldp_s10_loc_val',
    'theme-ripple-ldp_s10_area_val',
    'theme-ripple-ldp_s10_cov_val',
    'theme-ripple-ldp_s10_note_title',
    'theme-ripple-ldp_s10_note_text',
    'theme-ripple-ldp_s14_wave_img',
    'theme-ripple-ldp_popup_badge',
    'theme-ripple-ldp_popup_subtitle',
    'theme-ripple-ldp_popup_ph_interest',
];
DB::table('settings')->whereIn('key', $deprecatedKeys)->delete();
DB::table('settings')
    ->where(function ($q) {
        $q->where('key', 'like', 'theme-ripple-ldp_s5_lead_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s6_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s7_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s8_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s12_%')
          ->orWhere('key', 'like', 'theme-ripple-ldp_s13_%');
    })
    ->delete();

echo "Seeded Section 1, 2, 4, 5, 10, 11, Lead, 14 & Popup media & settings cleanly (" . count($v2Options) . " theme options).\n";
