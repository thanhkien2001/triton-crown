@if ($page->template == 'landing-page')
    {!! Theme::partial('landing.section1') !!}
    {!! Theme::partial('landing.section2') !!}
    {!! Theme::partial('landing.section3') !!}
    {!! Theme::partial('landing.section4') !!}
    {!! Theme::partial('landing.lead-form', ['formId' => 'section-lead-form']) !!}
    {!! Theme::partial('landing.section5') !!}
    {!! Theme::partial('landing.lead-form', ['formId' => 'section-lead-form-2']) !!}
    {!! Theme::partial('landing.section6') !!}
    {!! Theme::partial('landing.section7') !!}
    {!! Theme::partial('landing.section8') !!}
    {!! Theme::partial('landing.lead-form', ['formId' => 'section-lead-form-3']) !!}
    {!! Theme::partial('landing.section9') !!}
    {!! Theme::partial('landing.section10') !!}
    {!! Theme::partial('landing.section11') !!}
    {!! Theme::partial('landing.section12') !!}
    {!! Theme::partial('landing.lead-form', ['formId' => 'section-lead-form-4']) !!}
    {!! Theme::partial('landing.section13') !!}
    {!! Theme::partial('landing.section14') !!}
    {!! Theme::partial('landing.floating-contact') !!}
    {!! Theme::partial('landing.quote-popup') !!}
@elseif (!BaseHelper::isHomepage($page->id))
    @php
        Theme::set('section-name', SeoHelper::getTitle());
        $page->loadMissing('metadata');

        $bannerImage = $page->getMetaData('banner_image', true);

        if ($bannerImage) {
            Theme::set('breadcrumbBannerImage', RvMedia::getImageUrl($bannerImage));
        }

    @endphp
    <article class="post post--single">
        <div class="post__content">
            @if (defined('GALLERY_MODULE_SCREEN_NAME') && !empty($galleries = gallery_meta_data($page)))
                {!! render_object_gallery($galleries) !!}
            @endif
                {!! apply_filters(PAGE_FILTER_FRONT_PAGE_CONTENT, Html::tag('div', BaseHelper::clean($page->content), ['class' => 'ck-content'])->toHtml(), $page) !!}
        </div>
    </article>
@else
    @if (defined('GALLERY_MODULE_SCREEN_NAME') && !empty($galleries = gallery_meta_data($page)))
        {!! render_object_gallery($galleries) !!}
    @endif
    {!! apply_filters(PAGE_FILTER_FRONT_PAGE_CONTENT, Html::tag('div', BaseHelper::clean($page->content), ['class' => 'ck-content'])->toHtml(), $page) !!}
@endif
