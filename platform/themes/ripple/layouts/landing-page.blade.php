<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1"/>
    <title>{{ theme_option('ldp_seo_title') ?: theme_option('site_title', 'Triton Crown') }}</title>
    <meta name="description" content="{{ theme_option('ldp_seo_description') ?: '' }}">
    <link rel="stylesheet" href="{{ asset('themes/ripple/css/landing-page.css') }}">
</head>
<body @if (BaseHelper::isRtlEnabled()) dir="rtl" @endif>

<div class="landing-page-wrapper">
    {!! Theme::content() !!}
</div>

    <script src="{{ asset('themes/ripple/js/landing-page.js') }}"></script>
</body>
</html>
