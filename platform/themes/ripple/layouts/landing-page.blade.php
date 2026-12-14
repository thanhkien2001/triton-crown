@php
    $resolveMetaAsset = function (?string $raw, string $fallback = ''): string {
        if (!empty($raw) && $raw != '0' && $raw != 'null') {
            if (filter_var($raw, FILTER_VALIDATE_URL) || str_starts_with($raw, '/') || str_contains($raw, 'storage/') || str_contains($raw, 'themes/')) {
                $url = $raw;
            } else {
                $url = RvMedia::getImageUrl($raw);
            }
        } else {
            $url = $fallback;
        }

        if ($url !== '') {
            if (str_contains($url, '/storage/')) {
                $url = strstr($url, '/storage/');
            } elseif (str_contains($url, '/themes/')) {
                $url = strstr($url, '/themes/');
            }
        }

        return $url;
    };

    $seoSiteName    = theme_option('site_title') ?: 'Phú Mỹ Hưng Triton Crown';
    $seoTitle       = theme_option('seo_title') ?: (theme_option('ldp_seo_title') ?: $seoSiteName);
    $seoDescription = theme_option('seo_description') ?: (theme_option('ldp_seo_description') ?: (theme_option('site_description') ?: ''));
    $seoOgImage     = $resolveMetaAsset(theme_option('seo_og_image'), '/storage/landing-v2/og-triton-crown.jpg');
    $seoFavicon     = $resolveMetaAsset(theme_option('favicon'), '/storage/landing-v2/favicon.png');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1"/>
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#a42322">

    @if ($seoFavicon)
        <link rel="icon" type="image/png" href="{{ $seoFavicon }}">
        <link rel="apple-touch-icon" href="{{ $seoFavicon }}">
    @endif
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- Open Graph / Zalo / Facebook Share Preview -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="vi_VN">
    <meta property="og:site_name" content="{{ $seoSiteName }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    @if ($seoOgImage)
        <meta property="og:image" content="{{ $seoOgImage }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ $seoTitle }}">
    @endif

    <!-- Twitter / X Share Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    @if ($seoOgImage)
        <meta name="twitter:image" content="{{ $seoOgImage }}">
    @endif

    <link rel="stylesheet" href="/themes/ripple/css/landing-page.css?v={{ time() }}">
</head>
<body @if (BaseHelper::isRtlEnabled()) dir="rtl" @endif>

<div class="landing-page-wrapper">
    {!! Theme::content() !!}
</div>

    <script src="/themes/ripple/js/gsap.min.js"></script>
    <script src="/themes/ripple/js/ScrollTrigger.min.js"></script>
    <script src="/themes/ripple/js/landing-page.js?v={{ time() }}"></script>
</body>
</html>
