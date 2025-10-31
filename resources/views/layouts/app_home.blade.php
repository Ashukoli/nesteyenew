<!DOCTYPE html>
<html lang="en-US" prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb#">
 <head>
    @yield('head') {{-- This will load a head file dynamically --}}
</head>
  <body class="home wp-singular page-template-default page page-id-2 wp-custom-logo wp-embed-responsive wp-theme-u-design alpha-single-page-layout sticky-header alpha-rounded-skin elementor-default elementor-kit-3 elementor-page elementor-page-2 udesign-demo">
    <div class="page-wrapper">
       
        @include('partials.header')
   
        <main class="site-main" id="main">
            @yield('content')   
        </main>
        @include('partials.footer')
    </div>
    
    <div class="alpha-popup-overlay"></div>
    <div class="alpha-popup alpha-demos-popup">
      <a class="popup-close" href="#">
        <i class="close-icon"></i>
      </a>
      <div class="popup-content scrollable scrollable-light"></div>
    </div>
    <div class="cookies-popup">
      <div class="cookies-popup-inner d-flex align-items-center">
        <div class="cookies-info"> By browsing this website, you agree to our <a href="#">privacy policy</a>. </div>
        <a href="#" rel="nofollow noopener" class="btn btn-sm accept-cookie-btn">I Agree</a>
        <a href="#" class="btn close-cookie-btn decline-cookie-btn btn-close" aria-label="Close Cookie Consent" role="button">
          <i class="a-icon-times-solid"></i>
        </a>
      </div>
    </div>
    <a id="scroll-top" class="scroll-top" href="#top" title="Top" aria-label="Top" role="button">
      <i class="a-icon-long-arrow-up"></i>
      <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 70 70" enable-background="new 0 0 70 70" xml:space="preserve">
        <circle id="progress-indicator" fill="transparent" stroke="#000000" stroke-miterlimit="10" cx="35" cy="35" r="34" />
      </svg>
    </a>
   
    <script type="speculationrules"> {"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/wordpress\/udesign\/construction\/*"},{"not":{"href_matches":["\/wordpress\/udesign\/construction\/wp-*.php","\/wordpress\/udesign\/construction\/wp-admin\/*","\/wordpress\/udesign\/construction\/wp-content\/uploads\/sites\/86\/*","\/wordpress\/udesign\/construction\/wp-content\/*","\/wordpress\/udesign\/construction\/wp-content\/plugins\/*","\/wordpress\/udesign\/construction\/wp-content\/themes\/u-design\/*","\/wordpress\/udesign\/construction\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch,
        .no-prefetch a"}}]},"eagerness":"conservative"}]}
    </script>
    <style>
      @media (max-width: 991px) {
        div.title-lg-center .title {
          margin-left: auto;
          margin-right: auto;
          text-align: center;
        }

        div.title-lg-left .title {
          margin-right: auto;
          margin-left: 0;
          text-align: left;
        }

        div.title-lg-right .title {
          margin-left: auto;
          margin-right: 0;
          text-align: right;
        }
      }

      @media (max-width: 767px) {
        div.title-md-center .title {
          margin-left: auto;
          margin-right: auto;
          text-align: center;
        }

        div.title-md-left .title {
          margin-right: auto;
          text-align: left;
          margin-left: 0;
        }

        div.title-md-right .title {
          margin-left: auto;
          margin-right: 0;
          text-align: right;
        }
      }
    </style>
    <script>
      const lazyloadRunObserver = () => {
        const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
        const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              let lazyloadBackground = entry.target;
              if (lazyloadBackground) {
                lazyloadBackground.classList.add('e-lazyloaded');
              }
              lazyloadBackgroundObserver.unobserve(entry.target);
            }
          });
        }, {
          rootMargin: '200px 0px 200px 0px'
        });
        lazyloadBackgrounds.forEach((lazyloadBackground) => {
          lazyloadBackgroundObserver.observe(lazyloadBackground);
        });
      };
      const events = ['DOMContentLoaded', 'elementor/lazyload/observe', ];
      events.forEach((event) => {
        document.addEventListener(event, lazyloadRunObserver);
      });
    </script>
  
     <link rel="stylesheet" href="{{ asset('theme/assets/css/duplex.min.css') }}" media="all"> {{-- counting css --}}
     <link rel="stylesheet" href="{{ asset('theme/assets/css/theme.min.css') }}" media="all"> {{-- theme css --}}
    <link rel='stylesheet' id='alpha-framework-icons-css' href='https://d-themes.com/wordpress/udesign/construction/wp-content/themes/u-design/assets/vendor/wpalpha-icons/css/icons.min.css?ver=4.14.0' media='all' />
<link rel="stylesheet" href="{{ asset('theme/assets/css/dynamic_vars.min.css') }}" media="all"> {{-- font css --}}
    <link rel="stylesheet" href="{{ asset('theme/assets/css/post-18.css') }}" media="all"> {{-- post-18 css --}}
    <style id='elementor-post-18-inline-css'>
      @media (max-width:479px) {

        #header .sticky-content.fix-top,
        #header .sticky-content.fix-top.fixed {
          padding-left: 20px;
          padding-right: 20px
        }
      }
    </style>
    <link rel="stylesheet" href="{{ asset('theme/assets/css/post-1165.css') }}" media="all"> {{-- post-1165 css footer --}}
    <style id='elementor-post-1165-inline-css'>
      @media (max-width:479px) {
        .custom-gap.elementor-element.e-con {
          padding-left: 20px;
          padding-right: 20px
        }
      }
    </style>
   <link rel="stylesheet" href="{{ asset('theme/assets/css/post-1749.css') }}" media="all"> {{-- post-1749 css header --}}
     <link rel="stylesheet" href="{{ asset('theme/assets/css/post-2.css') }}" media="all"> {{-- post-2 css header --}}
    <style id='alpha-style-inline-css'>
      /* Post Type Builder CSS */
      html .alpha-gb-a79b47913f6568c2f5b7b65ce448f0d8 {
        position: relative;
      }

      html .alpha-gb-b42da3ef7def3fa0f967d068e763606f {
        padding-right: 11.3%;
        padding-bottom: 9.8%;
        padding-left: 11.3%;
        position: absolute;
        right: 0px;
        bottom: 0px;
        left: 0px;
      }

      html .alpha-gb-0ccd97fdc604ad054c13884cf9ad7f2f {
        position: relative;
      }

      html .alpha-gb-a2f4f4ba67a57102633acc67907a4c08 {
        padding-bottom: 0.3rem;
        position: absolute;
        right: 0%;
        bottom: 100%;
        left: 0%;
      }

      .alpha-gb-c1edb4069a74e0dea0b8d042af295c61 {
        font-size: 1.4rem;
        --alpha-title-size: 1.4rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #fff
      }

      html .alpha-gb-c1edb4069a74e0dea0b8d042af295c61 {
        margin-bottom: 0.9rem;
      }

      .alpha-gb-bc6a1eb14372edbae7a41c18d3fd678c.title-wrapper .title {
        font-size: 2rem;
        --alpha-title-size: 2rem;
        font-weight: 600;
        color: #fff
      }

      .alpha-gb-bc6a1eb14372edbae7a41c18d3fd678c.title-wrapper .title:hover,
      .alpha-gb-bc6a1eb14372edbae7a41c18d3fd678c.title-wrapper .title a:hover {
        color: #fff
      }

      html .alpha-gb-bc6a1eb14372edbae7a41c18d3fd678c.title-wrapper .title {
        top: 0px;
        right: 0px;
        bottom: 0px;
        left: 0px;
      }

      .alpha-gb-13de85fcfdaa84124c06f94e774d3430 {
        font-size: 1.4rem;
        --alpha-title-size: 1.4rem;
        color: #fff
      }

      html .alpha-gb-13de85fcfdaa84124c06f94e774d3430 {
        margin-bottom: -2rem;
        padding-top: 1.6rem;
        opacity: 0.7;
      }

      .cs86-project-title .title {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
      }

      .cs86-hover-content {
        transition: transform .3s;
        transform: translateY(100%);
      }

      .cs86-hover-content .tb-content {
        transition: opacity .3s, visibility .3s;
        opacity: 0;
        visibility: hidden;
      }

      .cs86-project .alpha-tb-featured-image a::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: linear-gradient(0, rgba(245, 90, 31, 0.9) 10%, transparent 100%);
        transition: top .3s;
      }

      .cs86-project:hover .cs86-hover-content {
        transform: translateY(0);
      }

      .cs86-project:hover .cs86-hover-content .tb-content {
        opacity: 0.7;
        visibility: visible;
      }

      .cs86-project:hover .alpha-tb-featured-image a::after {
        top: 0;
      }

      /* Post Type Builder CSS */
      html .alpha-gb-62300119d7e0e63dfb3a2dace308e636 {
        margin-bottom: 3.5rem;
        position: relative;
      }

      html .alpha-gb-d08451370b6b34523d63ff900023b415 {
        position: absolute;
        right: 0px;
        bottom: 0px;
      }

      .alpha-gb-9ee417c0585cfac65e3148460e627473 {
        font-size: 19px;
        color: #ffffff;
      }

      html .alpha-gb-9ee417c0585cfac65e3148460e627473 {
        background-color: #f55a1f;
        padding: 1.5rem 1.5rem 1.3rem 1.5rem;
        position: relative;
        z-index: 1;
      }

      html .alpha-gb-9ee417c0585cfac65e3148460e627473:hover {}

      html .alpha-gb-d3e4e6df3d6cbb47c5f7eab4d40bb63d {
        background-color: #f55a1f;
        position: absolute;
        top: 0px;
        right: 0%;
        bottom: 0px;
        width: 0rem;
      }

      .alpha-gb-25f9606a4889eabbe86ae1c4706c69e6 {
        color: #ffffff;
      }

      .alpha-gb-25f9606a4889eabbe86ae1c4706c69e6:hover,
      .alpha-gb-25f9606a4889eabbe86ae1c4706c69e6:focus {
        color: #eeeeee;
      }

      html .alpha-gb-25f9606a4889eabbe86ae1c4706c69e6 {
        padding: 1.3rem 1rem 0.8rem 1rem;
        width: 4.9rem;
      }

      .alpha-gb-72534ac8b509f703b3deae7ffb0e5429 {
        font-size: 1.2rem;
        --alpha-title-size: 1.2rem;
        font-weight: 500;
        text-transform: uppercase;
        line-height: 1.2;
        letter-spacing: 0.05em;
        color: #aaaaaa
      }

      html .alpha-gb-72534ac8b509f703b3deae7ffb0e5429 {
        margin-bottom: 1.3rem;
      }

      .alpha-gb-11caa1378dd38f56d0ac4dd42ea163fa.title-wrapper .title {
        font-size: 2rem;
        --alpha-title-size: 2rem;
        text-transform: capitalize;
        color: #fff
      }

      .cs86-member-share-toggle {
        transition: background-color .3s;
        cursor: pointer;
        font-size: 1.9rem;
        line-height: 1;
      }

      .cs86-member-shares {
        transition: width .3s, right .3s;
      }

      .cs86-member:hover .cs86-member-shares {
        right: 100%;
        width: 14.7rem;
      }

      /* Post Type Builder CSS */
      html .alpha-gb-4839a16c0b78046f299468ffb7a44690 {
        margin-bottom: 2rem;
        position: relative;
      }

      html .alpha-gb-96451a0d723905c890dbf52001b4d388 {
        position: absolute;
        z-index: 2;
        top: 0px;
        left: 0px;
        width: 7rem;
        transform: translateY(-101%);
      }

      .alpha-gb-50d9ee91c5b6594a94557814809826de {
        font-size: 1.2rem;
        --alpha-title-size: 1.2rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-align: center;
        color: #fff
      }

      html .alpha-gb-50d9ee91c5b6594a94557814809826de {
        background-color: #000000;
        padding: 2px 2px 2px 2px;
      }

      .alpha-gb-3bfc485c5f5477b7b9c5eff3486508ff {
        font-size: 3rem;
        --alpha-title-size: 3rem;
        font-weight: 600;
        letter-spacing: 0.025em;
        text-align: center;
        color: #fff
      }

      html .alpha-gb-3bfc485c5f5477b7b9c5eff3486508ff {
        background-color: #414951;
      }

      .alpha-gb-f063993b5a10461c2080b14afd1a8908 {
        font-size: 1.2rem;
        --alpha-title-size: 1.2rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #666666
      }

      .alpha-gb-f063993b5a10461c2080b14afd1a8908:hover,
      .alpha-gb-f063993b5a10461c2080b14afd1a8908 a:hover {
        color: #f55a1f
      }

      html .alpha-gb-f063993b5a10461c2080b14afd1a8908 {
        margin-bottom: 0.9rem;
      }

      .alpha-gb-808ac37b77d6c25a6ac415d2736a1d1d.title-wrapper .title {
        font-size: 2rem;
        --alpha-title-size: 2rem;
        line-height: 1.3em;
      }

      html .alpha-gb-808ac37b77d6c25a6ac415d2736a1d1d.title-wrapper .title {
        margin-bottom: 1.2rem;
      }

      .alpha-gb-a154f61d6cee3f89f0b3fcdc226ae57c {
        font-size: 1.4rem;
        --alpha-title-size: 1.4rem;
        line-height: 1.714em;
        color: #444444
      }

      html .alpha-gb-a154f61d6cee3f89f0b3fcdc226ae57c {
        margin-bottom: -0.7rem;
      }

      html .alpha-gb-d7d355052dc0b1bdb9fcfd54334dc397 .btn {
        border-style: solid;
        border-bottom-width: 1px;
        padding-bottom: 3px;
      }

      html .alpha-gb-d7d355052dc0b1bdb9fcfd54334dc397 .btn:hover {
        border-color: rgba(245, 90, 31, 1);
      }

      .alpha-gb-d7d355052dc0b1bdb9fcfd54334dc397 .btn {
        font-size: 1.4rem;
        --alpha-title-size: 1.4rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
      }

      .alpha-gb-d7d355052dc0b1bdb9fcfd54334dc397 .btn:hover,
      .alpha-gb-d7d355052dc0b1bdb9fcfd54334dc397 .btn a:hover {
        color: #f55a1f
      }

      .cs68-post-title .title {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
      }

      .cs68-post-date {
        transition: transform .3s;
      }

      .cs68-post:hover .cs68-post-date {
        transform: translateY(0);
      }

      /* Page CSS */
      body.home main {
        overflow: hidden;
      }

      /* Intro Slider */
      .cs86-slider .swiper .elementor-swiper-button {
        z-index: 2;
      }

      .cs86-slider .swiper .elementor-swiper-button.elementor-swiper-button-next {
        right: auto;
        left: 9.5rem;
      }

      /* Testimonial */
      .cs86-testimonial .slider-button {
        border-radius: 0;
        border-width: 1px;
      }

      @media (max-width: 1439px) {
        .cs86-slider .swiper .elementor-swiper-button.elementor-swiper-button-next {
          left: 6.8rem;
        }
      }

      @media (max-width: 991px) {
        .cs86-slider .swiper .elementor-swiper-button.elementor-swiper-button-next {
          left: 8.2rem;
        }
      }

      @media (max-width: 479px) {
        .custom-gap.elementor-element.elementor-widget .elementor-widget-container {
          padding-left: 20px;
          padding-right: 20px;
        }
      }
    </style>
    <link rel='stylesheet' id='alpha-icons-css' href='https://d-themes.com/wordpress/udesign/construction/wp-content/themes/u-design/assets/vendor/icons/css/icons.min.css?ver=4.14.0' media='all' />

       <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700&display=swap">

    <script src="{{ asset('theme/assets/js/lazyload.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--image js--}}
 
     <script src="{{ asset('theme/assets/js/framework1.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}
     <script src="{{ asset('theme/assets/js/jquery.autocomplete.min.js') }}" id="jquery-autocomplete-js" data-rocket-defer defer></script>{{--header js--}}
   
    <script id="alpha-framework-js-extra">
      var alpha_vars = {
        "theme": "udesign",
        "theme_icon_prefix": "a",
        "alpha_gap": "15px",
        "home_url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/",
        "ajax_url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-admin\/admin-ajax.php",
        "nonce": "e3597d0909",
        "lazyload": "1",
        "container": "1290",
        "assets_url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-content\/themes\/u-design\/assets",
        "texts": {
          "loading": "Loading...",
          "loadmore_error": "Loading failed",
          "popup_error": "The content could not be loaded.",
          "quick_access": "Click to edit this element."
        },
        "resource_split_tasks": "1",
        "resource_after_load": "1",
        "alpha_cache_key": "alpha_cache_4cf113a24c3ae0e7fa401e0130f59d78",
        "lazyload_menu": "",
        "countdown": {
          "labels": ["Years", "Months", "Weeks", "Days", "Hours", "Minutes", "Seconds"],
          "labels_short": ["Years", "Months", "Weeks", "Days", "Hrs", "Mins", "Secs"],
          "label1": ["Year", "Month", "Week", "Day", "Hour", "Minute", "Second"],
          "label1_short": ["Year", "Month", "Week", "Day", "Hour", "Min", "Sec"]
        },
        "popup_last_time": "1731078596",
        "placeholder_img": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-content\/themes\/u-design\/assets\/images\/placeholders\/post-placeholder.jpg",
        "placeholder_alt": "UDesign Placeholder",
        "placeholder_width": "730",
        "placeholder_height": "570",
        "search_result": "There are no results.",
        "cookie_version": "1"
      };
    </script>{{--image js--}}
    <script src="{{ asset('theme/assets/js/framework.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}
    <script src="{{ asset('theme/assets/js/framework-async.min.js') }}" id="alpha-framework-async-js" data-rocket-defer defer></script>{{--header js--}}
    <script src="{{ asset('theme/assets/js/theme.min.js') }}" id="alpha-framework-async-js" data-rocket-defer defer></script>{{--theme js--}}
   <script src="{{ asset('theme/assets/js/gdpr.min.js') }}" id="alpha-gdpr-jss" data-rocket-defer defer></script>{{--pop up js--}}
    <script src="{{ asset('theme/assets/js/webpack.runtime.min.js') }}" id="elementor-webpack-runtime-js" data-rocket-defer defer></script>{{--testimonial image js--}}
     <script src="{{ asset('theme/assets/js/frontend-modules.min.js') }}" id="elementor-frontend-modules-js" data-rocket-defer defer></script>{{--testimonial image js--}}
    <script src="{{ asset('theme/assets/js/core.min.js') }}" id="jquery-ui-core-js" data-rocket-defer defer></script>{{--testimonial image js--}}
    <script id="elementor-frontend-js-before">
      var elementorFrontendConfig = {
        "environmentMode": {
          "edit": false,
          "wpPreview": false,
          "isScriptDebug": false
        },
        "i18n": {
          "shareOnFacebook": "Share on Facebook",
          "shareOnTwitter": "Share on Twitter",
          "pinIt": "Pin it",
          "download": "Download",
          "downloadImage": "Download image",
          "fullscreen": "Fullscreen",
          "zoom": "Zoom",
          "share": "Share",
          "playVideo": "Play Video",
          "previous": "Previous",
          "next": "Next",
          "close": "Close",
          "a11yCarouselPrevSlideMessage": "Previous slide",
          "a11yCarouselNextSlideMessage": "Next slide",
          "a11yCarouselFirstSlideMessage": "This is the first slide",
          "a11yCarouselLastSlideMessage": "This is the last slide",
          "a11yCarouselPaginationBulletMessage": "Go to slide"
        },
        "is_rtl": false,
        "breakpoints": {
          "xs": 0,
          "sm": 480,
          "md": 768,
          "lg": 992,
          "xl": 1440,
          "xxl": 1600
        },
        "responsive": {
          "breakpoints": {
            "mobile": {
              "label": "Mobile Portrait",
              "value": 767,
              "default_value": 767,
              "direction": "max",
              "is_enabled": true
            },
            "mobile_extra": {
              "label": "Mobile Landscape",
              "value": 880,
              "default_value": 880,
              "direction": "max",
              "is_enabled": false
            },
            "tablet": {
              "label": "Tablet Portrait",
              "value": 991,
              "default_value": 1024,
              "direction": "max",
              "is_enabled": true
            },
            "tablet_extra": {
              "label": "Tablet Landscape",
              "value": 1199,
              "default_value": 1200,
              "direction": "max",
              "is_enabled": true
            },
            "laptop": {
              "label": "Laptop",
              "value": 1439,
              "default_value": 1366,
              "direction": "max",
              "is_enabled": true
            },
            "widescreen": {
              "label": "Widescreen",
              "value": 2400,
              "default_value": 2400,
              "direction": "min",
              "is_enabled": false
            }
          },
          "hasCustomBreakpoints": true
        },
        "version": "3.29.0-latest-1744287149",
        "is_static": false,
        "experimentalFeatures": {
          "e_font_icon_svg": true,
          "additional_custom_breakpoints": true,
          "container": true,
          "e_optimized_markup": true,
          "e_local_google_fonts": true,
          "nested-elements": true,
          "editor_v2": true,
          "e_element_cache": true,
          "home_screen": true,
          "cloud-library": true,
          "e_opt_in_v4_page": true
        },
        "urls": {
          "assets": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-content\/plugins\/elementor\/assets\/",
          "ajaxurl": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-admin\/admin-ajax.php",
          "uploadUrl": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-content\/uploads\/sites\/86"
        },
        "nonces": {
          "floatingButtonsClickTracking": "d6e35a0560"
        },
        "swiperClass": "swiper",
        "settings": {
          "page": [],
          "editorPreferences": []
        },
        "kit": {
          "viewport_tablet": 991,
          "active_breakpoints": ["viewport_mobile", "viewport_tablet", "viewport_tablet_extra", "viewport_laptop"],
          "viewport_tablet_extra": 1199,
          "viewport_laptop": 1439,
          "space_between_widgets": {
            "column": "30",
            "row": "0",
            "isLinked": false,
            "unit": "px",
            "size": 30
          },
          "space_between_widgets_tablet": {
            "column": "15",
            "row": "0",
            "isLinked": false,
            "unit": "px",
            "size": 15
          },
          "space_between_widgets_tablet_extra": {
            "column": "20",
            "row": "0",
            "isLinked": false,
            "unit": "px",
            "size": 20
          },
          "space_between_widgets_laptop": {
            "column": "25",
            "row": "0",
            "isLinked": false,
            "unit": "px",
            "size": 25
          },
          "space_between_widgets_mobile": {
            "column": "",
            "row": "",
            "isLinked": true,
            "unit": "px"
          },
          "global_image_lightbox": "yes",
          "lightbox_enable_counter": "yes",
          "lightbox_enable_fullscreen": "yes",
          "lightbox_enable_zoom": "yes",
          "lightbox_enable_share": "yes",
          "lightbox_title_src": "title",
          "lightbox_description_src": "description"
        },
        "post": {
          "id": 2,
          "title": "U-Construction%20%E2%80%93%20UDesign%20WordPress%20Demo%20Site",
          "excerpt": "",
          "featuredImage": false
        }
      };
    </script>

      <script src="{{ asset('theme/assets/js/frontend.min.js') }}" id="elementor-frontend-js" data-rocket-defer defer></script>{{--testimonial image js--}}
 <script src="{{ asset('theme/assets/js/swiper.min.js') }}"  id="swiper-js" data-rocket-defer defer></script>{{--swipe js--}}
 <script src="{{ asset('theme/assets/js/imagesloaded.min.js') }}"  id="imagesloaded-js" data-rocket-defer defer></script>{{--imagesloaded-js--}}
 <script src="{{ asset('theme/assets/js/jquery.magnific-popup.min.js') }}" id="alpha-magnific-popup-js" data-rocket-defer defer></script>{{--contact js--}}
 <script src="{{ asset('theme/assets/js/jquery.count-to.min.js') }}" id="jquery-count-to-js" data-rocket-defer defer></script>{{--count js--}}
<script src="{{ asset('theme/assets/js/browser-config.min.js') }}" id="jquery-count-to-js" data-rocket-defer defer></script>{{--count js--}}
   <script src="{{ asset('theme/assets/js/lazyload-delay.min.js') }}" id="alpha-lazyload-delay-js" data-rocket-defer defer></script>{{--image js--}}  
   <script src="{{ asset('theme/assets/js/post-like.min.js') }}" id="alpha-post-like-js" data-rocket-defer defer></script>{{--alpha-post-like-js--}}  

   <script src="{{ asset('theme/assets/js/slider.min.js') }}" id="alpus-el-slider-js" data-rocket-defer defer></script>{{--alpus-el-slider-js--}}  
   
   <script src="{{ asset('theme/assets/js/hooks.min.js') }}" id="wp-hooks-js" data-rocket-defer defer></script>{{--hooks.min.js--}}  
    <script src="{{ asset('theme/assets/js/i18n.min.js') }}" id="wp-i18n-js" data-rocket-defer defer></script>{{--wp-i18n-js--}}  
    <script id="wp-i18n-js-after">
      wp.i18n.setLocaleData({
        'text direction\u0004ltr': ['ltr']
      });
    </script>
    <script src="{{ asset('theme/assets/js/index.js') }}" id="swv-js" data-rocket-defer defer></script>
    <script id="contact-form-7-js-before">
      var wpcf7 = {
        "api": {
          "root": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-json\/",
          "namespace": "contact-form-7\/v1"
        },
        "cached": 1
      };
    </script>
    <script src="{{ asset('theme/assets/js/index.js') }}" id="contact-form-7-js" data-rocket-defer defer></script>
     <script src="{{ asset('theme/assets/js/alpus-flexbox.min.js') }}" id="alpha-alpus-flexbox-js" data-rocket-defer defer></script>
    <script src="{{ asset('theme/assets/js/content-loaded.min.js') }}" id="alpha-content-loaded-js" data-rocket-defer defer></script>
  </body>
</html>
