<!DOCTYPE html>
<html lang="en-US" prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb#">
   <head>
    @yield('head') {{-- This will load a head file dynamically --}}
</head>
  <body class="wp-singular page-template-default page page-id-9 wp-custom-logo wp-embed-responsive wp-theme-u-design alpha-single-page-layout sticky-header alpha-rounded-skin elementor-default elementor-kit-3 elementor-page elementor-page-9 udesign-demo">
    <div class="page-wrapper">
        @include('partials.header') {{-- This will load a header file dynamically --}}
        <!-- Main content -->
            <div class="alpha-block" data-block-id="1749">
        <div data-elementor-type="wp-post" data-elementor-id="1749" class="elementor elementor-1749">
          <div class=" elementor-element elementor-element-07d7004 p-relative e-flex e-con-boxed e-con e-parent" data-lazy="{{ asset('theme/assets/images/page-header-bg.jpg') }}"  data-id="07d7004" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="e-con-inner">
              <div class=" elementor-element elementor-element-de23ffd e-con-full e-flex e-con e-child" data-id="de23ffd" data-element_type="container">
                <div class="elementor-element elementor-element-2b658f8 elementor-widget elementor-widget-heading" data-id="2b658f8" data-element_type="widget" data-widget_type="heading.default">
                  <h2 class="elementor-heading-title elementor-size-default">Contact us</h2>
                </div>
                <div class="elementor-element elementor-element-ad69b11 elementor-widget elementor-widget-udesign_widget_breadcrumb" data-id="ad69b11" data-element_type="widget" data-widget_type="udesign_widget_breadcrumb.default">
                  <ul class="breadcrumb">
                    <li>
                      <a href="https://d-themes.com/wordpress/udesign/construction" aria-label="Breadcrumb">Home</a>
                    </li>
                    <li class="delimiter">
                      <i class="  a-icon-angle-right"></i>
                    </li>
                    <li>Contact us</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <main id="main" class="main">
           @yield('content')  {{-- This will load a content file dynamically --}}
      </main>
       @include('partials.footer') {{-- This will load a footer file dynamically --}}
    </div>
    <!-- End of Page Wrapper -->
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
    <script data-cfasync="false" src="{{ asset('theme/assets/js/email-decode.min.js') }}" ></script>
    <script type="speculationrules"> {"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/wordpress\/udesign\/construction\/*"},{"not":{"href_matches":["\/wordpress\/udesign\/construction\/wp-*.php","\/wordpress\/udesign\/construction\/wp-admin\/*","\/wordpress\/udesign\/construction\/wp-content\/uploads\/sites\/86\/*","\/wordpress\/udesign\/construction\/wp-content\/*","\/wordpress\/udesign\/construction\/wp-content\/plugins\/*","\/wordpress\/udesign\/construction\/wp-content\/themes\/u-design\/*","\/wordpress\/udesign\/construction\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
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
    <link rel="stylesheet" href="{{ asset('theme/assets/css/post-9.css') }}" media="all"> {{--post-9.css header --}}
   
   
    <style id='alpha-style-inline-css'>
      /* Page CSS */
      .cs68-contact {
        --alpha-gap: 10px
      }

      @media (max-width: 991px) {
        .cs68-contact {
          --alpha-gap: 5px
        }
      }
    </style>
    <link rel='stylesheet' id='alpha-icons-css' href='https://d-themes.com/wordpress/udesign/construction/wp-content/themes/u-design/assets/vendor/icons/css/icons.min.css?ver=4.14.0' media='all' />
     <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700&display=swap">
     <script src="{{ asset('theme/assets/js/lazyload.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--image js--}}
    <script src="{{ asset('theme/assets/js/framework1.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}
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
    </script>
     <script src="{{ asset('theme/assets/js/framework.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}
    <script src="{{ asset('theme/assets/js/framework-async.min.js') }}" id="alpha-framework-async-js" data-rocket-defer defer></script>{{--header js--}}
   <script src="{{ asset('theme/assets/js/webpack.runtime.min.js') }}" id="elementor-webpack-runtime-js" data-rocket-defer defer></script>{{--testimonial image js--}}
  <script src="{{ asset('theme/assets/js/frontend-modules.min.js') }}" id="elementor-frontend-modules-js" data-rocket-defer defer></script>{{--testimonial image js--}}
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
          "id": 9,
          "title": "Contact%20us%20%E2%80%93%20U-Construction",
          "excerpt": "",
          "featuredImage": false
        }
      };
    </script>{{--testimonial image js--}}
    <script src="{{ asset('theme/assets/js/frontend.min.js') }}" id="elementor-frontend-js" data-rocket-defer defer></script>{{--testimonial image js--}}
   <script src="{{ asset('theme/assets/js/jquery.magnific-popup.min.js') }}" id="alpha-magnific-popup-js" data-rocket-defer defer></script>{{--contact js--}}
<script src="{{ asset('theme/assets/js/lazyload-delay.min.js') }}" id="alpha-lazyload-delay-js" data-rocket-defer defer></script>{{--image js--}}
  
   

 
   
   <script src="{{ asset('theme/assets/js/index.js') }}?ver=6.0.5" id="swv-js" defer></script>
    <script id="contact-form-7-js-before">
      var wpcf7 = {
        "api": {
          "root": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-json\/",
          "namespace": "contact-form-7\/v1"
        },
        "cached": 1
      };
    </script>
    <script src="{{ asset('theme/assets/js/index.js') }}?ver=6.0.5" id="swv-js" defer></script>
   <script src="{{ asset('theme/assets/js/demos.min.js') }}?ver=1.0" id="alpha-demos-js" defer></script>
<script src="{{ asset('theme/assets/js/content-loaded.min.js') }}" id="alpha-content-loaded-js" data-rocket-defer defer></script>
    <script>
      var rocket_beacon_data = {
        "ajax_url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-admin\/admin-ajax.php",
        "nonce": "e1bf92d25e",
        "url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/contact-us",
        "is_mobile": false,
        "width_threshold": 1600,
        "height_threshold": 700,
        "delay": 500,
        "debug": null,
        "status": {
          "atf": true,
          "lrc": true,
          "preconnect_external_domain": true
        },
        "elements": "img, video, picture, p, main, div, li, svg, section, header, span",
        "lrc_threshold": 1800,
        "preconnect_external_domain_elements": ["link", "script", "iframe"],
        "preconnect_external_domain_exclusions": ["static.cloudflareinsights.com", "rel=\"profile\"", "rel=\"preconnect\"", "rel=\"dns-prefetch\"", "rel=\"icon\""]
      }
    </script>
  </body>
</html>
