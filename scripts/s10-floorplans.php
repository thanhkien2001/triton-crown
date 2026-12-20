<?php

declare(strict_types=1);

/**
 * Định nghĩa dùng chung cho Section 10 (Mặt bằng tầng): danh sách tầng THÁP A / THÁP B
 * và ảnh desktop (+ mobile). Ảnh được tạo bởi scripts/optimize-floorplans.py
 * -> storage/app/public/landing-v2/floorplans/*.webp
 */

$dir = 'landing-v2/floorplans/';

// [nhãn hiển thị, slug ảnh]
$towerA = [
    ['HẦM B2', 'basement-b2'],
    ['HẦM B1', 'basement-b1'],
    ['TẦNG TRỆT', 'ta-tret'],
    ['TẦNG 2', 'ta-02'],
    ['TẦNG 3', 'ta-03'],
    ['TẦNG 4', 'ta-04'],
    ['TẦNG 5', 'ta-05'],
    ['TẦNG 6', 'ta-06'],
    ['TẦNG 7', 'ta-07'],
    ['TẦNG 8', 'ta-08'],
    ['TẦNG 9', 'ta-09'],
    ['TẦNG 10', 'ta-10'],
    ['TẦNG 11', 'ta-11'],
    ['TẦNG 12', 'ta-12'],
    ['TẦNG 12A', 'ta-12a'],
    ['TẦNG 14', 'ta-14'],
    ['TẦNG 15', 'ta-15'],
    ['TẦNG 16', 'ta-16'],
    ['ROOFTOP', 'ta-rooftop'],
];

$towerB = [
    ['HẦM B2', 'basement-b2'],
    ['HẦM B1', 'basement-b1'],
    ['TẦNG TRỆT', 'tb-tret'],
    ['TẦNG 2', 'tb-02'],
    ['TẦNG 3', 'tb-03'],
    ['TẦNG 4', 'tb-04'],
    ['TẦNG 5', 'tb-05-09'],
    ['TẦNG 6', 'tb-05-09'],
    ['TẦNG 7', 'tb-05-09'],
    ['TẦNG 8', 'tb-05-09'],
    ['TẦNG 9', 'tb-05-09'],
    ['TẦNG 10', 'tb-10-16'],
    ['TẦNG 11', 'tb-10-16'],
    ['TẦNG 12', 'tb-10-16'],
    ['TẦNG 12A', 'tb-10-16'],
    ['TẦNG 14', 'tb-10-16'],
    ['TẦNG 15', 'tb-10-16'],
    ['TẦNG 16', 'tb-10-16'],
    ['TẦNG 17', 'tb-17'],
    ['TẦNG 18', 'tb-18'],
    ['ROOFTOP', 'tb-rooftop'],
];

$toRepeater = static function (array $floors) use ($dir): string {
    return json_encode(array_map(static function (array $f) use ($dir): array {
        return [
            ['key' => 'label',        'value' => $f[0]],
            ['key' => 'image',        'value' => $dir . $f[1] . '.webp'],
            ['key' => 'image_mobile', 'value' => $dir . $f[1] . '-m.webp'],
        ];
    }, $floors), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
};

// Danh sách media cần đăng ký trong Media Library (slug => alt)
$media = [];
foreach (['A' => $towerA, 'B' => $towerB] as $tower => $floors) {
    foreach ($floors as [$label, $slug]) {
        $media[$slug] = "Mặt bằng {$label} - Tháp {$tower} Triton Crown";
    }
}
$media['basement-b2'] = 'Mặt bằng Hầm B2 Triton Crown (Tháp A & B)';
$media['basement-b1'] = 'Mặt bằng Hầm B1 Triton Crown (Tháp A & B)';
$media['tb-05-09']    = 'Mặt bằng Tầng 5–9 - Tháp B Triton Crown';
$media['tb-10-16']    = 'Mặt bằng Tầng 10–16 - Tháp B Triton Crown';

$files = [];
foreach ($media as $slug => $alt) {
    foreach (['' => '', '-m' => ' (mobile)'] as $suffix => $altSuffix) {
        $files[] = [
            'file' => $dir . $slug . $suffix . '.webp',
            'name' => 's10-' . $slug . $suffix,
            'alt'  => $alt . $altSuffix,
            'mime' => 'image/webp',
        ];
    }
}

return [
    'media'   => $files,
    'options' => [
        'ldp_s10_ta_floors' => $toRepeater($towerA),
        'ldp_s10_tb_floors' => $toRepeater($towerB),
    ],
];
