<?php

use Botble\Base\Facades\Form;
use Botble\Base\Facades\MetaBox;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Forms\FormHelper;
use Botble\Blog\Models\Post;
use Botble\Media\Facades\RvMedia;
use Botble\Page\Models\Page;
use Botble\Theme\Facades\Theme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request as IlluminateRequest;
use Theme\Ripple\Fields\ThemeIconField;

register_page_template([
    'no-sidebar' => __('No sidebar'),
    'landing-page' => __('Landing Page'),
]);

register_sidebar([
    'id' => 'top_sidebar',
    'name' => __('Top sidebar'),
    'description' => __('Area for widgets on the top sidebar'),
]);

register_sidebar([
    'id' => 'footer_sidebar',
    'name' => __('Footer sidebar'),
    'description' => __('Area for footer widgets'),
]);

RvMedia::setUploadPathAndURLToPublic();
RvMedia::addSize('featured', 565, 375)->addSize('medium', 540, 360);

add_filter(BASE_FILTER_BEFORE_RENDER_FORM, function (FormAbstract $form, Model $data): FormAbstract {
    switch (get_class($data)) {
        case Post::class:
        case Page::class:
            $bannerImage = MetaBox::getMetaData($data, 'banner_image', true);

            $form
                ->addAfter('image', 'banner_image', is_in_admin(true) ? 'mediaImage' : 'customImage', [
                    'label' => __('Banner image (1920x170px)'),
                    'label_attr' => ['class' => 'control-label'],
                    'value' => $bannerImage,
                ]);

            break;
    }

    return $form;
}, 124, 3);

add_action(
    [BASE_ACTION_AFTER_CREATE_CONTENT, BASE_ACTION_AFTER_UPDATE_CONTENT],
    function (string $type, IlluminateRequest $request, Model $object): void {
        switch (get_class($object)) {
            case Post::class:
            case Page::class:
                if ($request->has('banner_image')) {
                    MetaBox::saveMetaBoxData($object, 'banner_image', $request->input('banner_image'));
                }

                break;
        }
    },
    175,
    3
);

Form::component('themeIcon', Theme::getThemeNamespace() . '::partials.icons-field', [
    'name',
    'value' => null,
    'attributes' => [],
]);

add_filter('form_custom_fields', function (FormAbstract $form, FormHelper $formHelper): FormAbstract {
    if (! $formHelper->hasCustomField('themeIcon')) {
        $form->addCustomField('themeIcon', ThemeIconField::class);
    }

    return $form;
}, 29, 2);

app()->booted(function () {
    \Botble\Base\Facades\DashboardMenu::removeItem('cms-plugins-block')
        ->removeItem('cms-core-member')
        ->removeItem('cms-core-plugins');
});

// ─── Landing Page Theme Options ───────────────────────────────────────────────

theme_option()
    // Section 1
    ->setSection([
        'title'      => 'Landing Page: S1 Hero',
        'desc'       => 'Cấu hình Section 1 (Banner Hero)',
        'priority'   => 10,
        'id'         => 'opt-section-landing-s1',
        'subsection' => true,
        'icon'       => 'fa fa-home',
        'fields'     => [
            [
                'id'         => 'ldp_hero_tagline',
                'type'       => 'textarea',
                'label'      => 'Tagline (dùng || để xuống dòng)',
                'attributes' => [
                    'name'    => 'ldp_hero_tagline',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'rows'        => 3,
                        'placeholder' => 'Kỷ nguyên mới - Công nghệ mới||Điều đặc biệt đang dần lộ diện',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_countdown_date',
                'type'       => 'text',
                'label'      => 'Ngày đếm ngược (YYYY-MM-DD HH:MM:SS)',
                'attributes' => [
                    'name'    => 'ldp_countdown_date',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '2026-06-06 00:00:00',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_countdown_label',
                'type'       => 'text',
                'label'      => 'Nhãn đếm ngược (VD: 06.06.2026)',
                'attributes' => [
                    'name'    => 'ldp_countdown_label',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '06.06.2026',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s1_bg',
                'type'       => 'mediaImage',
                'label'      => 'Background Desktop (Section 1)',
                'attributes' => [
                    'name'  => 'ldp_s1_bg',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s1_bg_mb',
                'type'       => 'mediaImage',
                'label'      => 'Background Mobile (Section 1)',
                'attributes' => [
                    'name'  => 'ldp_s1_bg_mb',
                    'value' => null,
                ],
            ],
        ],
    ])
    
    // Section 2
    ->setSection([
        'title'      => 'Landing Page: S2 Video',
        'desc'       => 'Cấu hình Section 2 (Video Teaser)',
        'priority'   => 11,
        'id'         => 'opt-section-landing-s2',
        'subsection' => true,
        'icon'       => 'fa fa-play-circle',
        'fields'     => [
            [
                'id'         => 'ldp_s2_video_url',
                'type'       => 'text',
                'label'      => 'Video URL (MP4, YouTube, Vimeo, etc)',
                'attributes' => [
                    'name'    => 'ldp_s2_video_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '/storage/video.mp4',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s2_video_poster',
                'type'       => 'mediaImage',
                'label'      => 'Ảnh Thumbnail (Preview cho Video)',
                'attributes' => [
                    'name'  => 'ldp_s2_video_poster',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s2_title',
                'type'       => 'text',
                'label'      => 'Tiêu đề Overlay',
                'attributes' => [
                    'name'    => 'ldp_s2_title',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'ĐIỀU ĐẶC BIỆT',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s2_subtitle',
                'type'       => 'text',
                'label'      => 'Phụ đề Overlay',
                'attributes' => [
                    'name'    => 'ldp_s2_subtitle',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'ĐÃ LỘ DIỆN',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s2_bg',
                'type'       => 'mediaImage',
                'label'      => 'Background Desktop (Section 2)',
                'attributes' => [
                    'name'  => 'ldp_s2_bg',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s2_bg_mb',
                'type'       => 'mediaImage',
                'label'      => 'Background Mobile (Section 2)',
                'attributes' => [
                    'name'  => 'ldp_s2_bg_mb',
                    'value' => null,
                ],
            ],
        ],
    ])

    // Section 3
    ->setSection([
        'title'      => 'Landing Page: S3 Highlights',
        'desc'       => 'Cấu hình Section 3',
        'priority'   => 12,
        'id'         => 'opt-section-landing-s3',
        'subsection' => true,
        'icon'       => 'fa fa-star',
        'fields'     => [
            [
                'id'         => 'ldp_s3_bg',
                'type'       => 'mediaImage',
                'label'      => 'Background Desktop (Section 3)',
                'attributes' => [
                    'name'  => 'ldp_s3_bg',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s3_bg_mb',
                'type'       => 'mediaImage',
                'label'      => 'Background Mobile (Section 3)',
                'attributes' => [
                    'name'  => 'ldp_s3_bg_mb',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s3_f1_img',
                'type'       => 'mediaImage',
                'label'      => 'Feature 1: Hình ảnh',
                'attributes' => [
                    'name'  => 'ldp_s3_f1_img',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s3_f1_title',
                'type'       => 'text',
                'label'      => 'Feature 1: Tiêu đề',
                'attributes' => [
                    'name'    => 'ldp_s3_f1_title',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Ngôn Ngữ nhận diện Star-map',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s3_f1_desc',
                'type'       => 'text',
                'label'      => 'Feature 1: Mô tả',
                'attributes' => [
                    'name'    => 'ldp_s3_f1_desc',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'DNA Thiết Kế Nổi Bật',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s3_f2_img',
                'type'       => 'mediaImage',
                'label'      => 'Feature 2 (Center): Hình ảnh',
                'attributes' => [
                    'name'  => 'ldp_s3_f2_img',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s3_f2_title',
                'type'       => 'text',
                'label'      => 'Feature 2 (Center): Tiêu đề',
                'attributes' => [
                    'name'    => 'ldp_s3_f2_title',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Không gian nội thất',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s3_f2_desc',
                'type'       => 'text',
                'label'      => 'Feature 2 (Center): Mô tả',
                'attributes' => [
                    'name'    => 'ldp_s3_f2_desc',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'đầy cảm hứng',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s3_f3_img',
                'type'       => 'mediaImage',
                'label'      => 'Feature 3: Hình ảnh',
                'attributes' => [
                    'name'  => 'ldp_s3_f3_img',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s3_f3_title',
                'type'       => 'text',
                'label'      => 'Feature 3: Tiêu đề',
                'attributes' => [
                    'name'    => 'ldp_s3_f3_title',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Công nghệ Hybrid cao cấp',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s3_f3_desc',
                'type'       => 'text',
                'label'      => 'Feature 3: Mô tả',
                'attributes' => [
                    'name'    => 'ldp_s3_f3_desc',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'vận hành mạnh mẽ, êm ái',
                    ],
                ],
            ],
        ],
    ])

    // Section 4
    ->setSection([
        'title'      => 'Landing Page: S4 Form',
        'desc'       => 'Cấu hình Section 4 (Form)',
        'priority'   => 13,
        'id'         => 'opt-section-landing-s4',
        'subsection' => true,
        'icon'       => 'fa fa-wpforms',
        'fields'     => [
            [
                'id'         => 'ldp_s4_bg',
                'type'       => 'mediaImage',
                'label'      => 'Background Desktop (Section 4)',
                'attributes' => [
                    'name'  => 'ldp_s4_bg',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s4_bg_mb',
                'type'       => 'mediaImage',
                'label'      => 'Background Mobile (Section 4)',
                'attributes' => [
                    'name'  => 'ldp_s4_bg_mb',
                    'value' => null,
                ],
            ],
        ],
    ])

    // Section 5
    ->setSection([
        'title'      => 'Landing Page: S5 Footer',
        'desc'       => 'Cấu hình Section 5 (Footer)',
        'priority'   => 14,
        'id'         => 'opt-section-landing-s5',
        'subsection' => true,
        'icon'       => 'fa fa-arrow-down',
        'fields'     => [
            [
                'id'         => 'ldp_s5_logo',
                'type'       => 'mediaImage',
                'label'      => 'Logo Footer',
                'attributes' => [
                    'name'  => 'ldp_s5_logo',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s5_hotline',
                'type'       => 'text',
                'label'      => 'Hotline CSKH',
                'attributes' => [
                    'name'    => 'ldp_s5_hotline',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '1900 545 591',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_fb_url',
                'type'       => 'url',
                'label'      => 'Link Facebook',
                'attributes' => [
                    'name'    => 'ldp_s5_fb_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'https://facebook.com/...',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_ig_url',
                'type'       => 'url',
                'label'      => 'Link Instagram',
                'attributes' => [
                    'name'    => 'ldp_s5_ig_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'https://instagram.com/...',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_yt_url',
                'type'       => 'url',
                'label'      => 'Link YouTube',
                'attributes' => [
                    'name'    => 'ldp_s5_yt_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'https://youtube.com/...',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_terms_text',
                'type'       => 'text',
                'label'      => 'Text Link Điều khoản',
                'attributes' => [
                    'name'    => 'ldp_s5_terms_text',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Các điều khoản và điều kiện chung',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_terms_url',
                'type'       => 'url',
                'label'      => 'URL Điều khoản',
                'attributes' => [
                    'name'    => 'ldp_s5_terms_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '#',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_privacy_text',
                'type'       => 'text',
                'label'      => 'Text Link Bảo mật',
                'attributes' => [
                    'name'    => 'ldp_s5_privacy_text',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => 'Chính sách bảo mật thông tin cá nhân',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_privacy_url',
                'type'       => 'url',
                'label'      => 'URL Bảo mật',
                'attributes' => [
                    'name'    => 'ldp_s5_privacy_url',
                    'value'   => null,
                    'options' => [
                        'class'       => 'form-control',
                        'placeholder' => '#',
                    ],
                ],
            ],
            [
                'id'         => 'ldp_s5_bg',
                'type'       => 'mediaImage',
                'label'      => 'Background Desktop (Section 5)',
                'attributes' => [
                    'name'  => 'ldp_s5_bg',
                    'value' => null,
                ],
            ],
            [
                'id'         => 'ldp_s5_bg_mb',
                'type'       => 'mediaImage',
                'label'      => 'Background Mobile (Section 5)',
                'attributes' => [
                    'name'  => 'ldp_s5_bg_mb',
                    'value' => null,
                ],
            ],
        ],
    ]);

