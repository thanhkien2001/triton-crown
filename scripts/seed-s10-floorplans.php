<?php

declare(strict_types=1);

/**
 * Chỉ cập nhật Section 10 (Mặt bằng tầng Tháp A/B): đăng ký ảnh vào Media Library
 * và ghi Theme Options danh sách tầng + mini map. KHÔNG đụng tới các option khác.
 *
 * Chạy: python3 scripts/optimize-floorplans.py (tạo ảnh) -> php scripts/seed-s10-floorplans.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$now = date('Y-m-d H:i:s');
$plans = require __DIR__ . '/s10-floorplans.php';
$storageRoot = __DIR__ . '/../storage/app/public';
$assetRoot = __DIR__ . '/../platform/themes/ripple/assets/images/landing/floorplans';

$folder = DB::table('media_folders')->where('slug', 'landing-v2')->whereNull('deleted_at')->first();
$folderId = $folder
    ? (int) $folder->id
    : DB::table('media_folders')->insertGetId([
        'user_id' => 0, 'name' => 'landing-v2', 'slug' => 'landing-v2', 'parent_id' => 0,
        'created_at' => $now, 'updated_at' => $now,
    ]);

@mkdir($storageRoot . '/landing-v2/floorplans', 0775, true);

$count = 0;
foreach ($plans['media'] as $item) {
    $abs = $storageRoot . '/' . $item['file'];
    if (! is_file($abs) && is_file($assetRoot . '/' . basename($item['file']))) {
        copy($assetRoot . '/' . basename($item['file']), $abs);
    }
    if (! is_file($abs)) {
        fwrite(STDERR, "Thiếu file: {$item['file']}\n");
        continue;
    }

    $row = [
        'name' => $item['name'], 'alt' => $item['alt'], 'folder_id' => $folderId,
        'mime_type' => $item['mime'], 'size' => filesize($abs) ?: 0, 'updated_at' => $now,
    ];
    $existing = DB::table('media_files')->where('url', $item['file'])->whereNull('deleted_at')->first();
    if ($existing) {
        DB::table('media_files')->where('id', $existing->id)->update($row);
    } else {
        DB::table('media_files')->insert($row + [
            'user_id' => 0, 'url' => $item['file'], 'options' => '[]', 'created_at' => $now,
        ]);
    }
    $count++;
}

foreach ($plans['options'] as $key => $value) {
    DB::table('settings')->updateOrInsert(['key' => 'theme-ripple-' . $key], ['value' => $value]);
}

// Xóa option mini-map không còn dùng
DB::table('settings')->whereIn('key', [
    'theme-ripple-ldp_s10_ta_minimap',
    'theme-ripple-ldp_s10_tb_minimap',
])->delete();

echo "Section 10: đăng ký {$count} ảnh, cập nhật " . count($plans['options']) . " theme options.\n";
