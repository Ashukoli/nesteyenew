<!DOCTYPE html>
<html lang="en-US" prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb#">
 <head>
    @yield('head') {{-- This will load a head file dynamically --}}
</head>
  <body class="wp-singular page-template-default page page-id-62 page-child parent-pageid-60 wp-custom-logo wp-embed-responsive wp-theme-u-design alpha-single-page-layout sticky-header alpha-rounded-skin elementor-default elementor-kit-3 elementor-page elementor-page-62 udesign-demo">
    <div class="page-wrapper">
        @include('partials.header') {{-- This will include the header file --}}
        <div class="alpha-block" data-block-id="1749">
        <div data-elementor-type="wp-post" data-elementor-id="1749" class="elementor elementor-1749">
          <div class=" elementor-element elementor-element-07d7004 p-relative e-flex e-con-boxed e-con e-parent" data-lazy="https://d-themes.com/wordpress/udesign/construction/wp-content/uploads/sites/86/2024/09/page-header-bg.jpg" data-id="07d7004" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="e-con-inner">
              <div class=" elementor-element elementor-element-de23ffd e-con-full e-flex e-con e-child" data-id="de23ffd" data-element_type="container">
                <div class="elementor-element elementor-element-2b658f8 elementor-widget elementor-widget-heading" data-id="2b658f8" data-element_type="widget" data-widget_type="heading.default">
                  <h2 class="elementor-heading-title elementor-size-default">Service</h2>
                </div>
                <div class="elementor-element elementor-element-ad69b11 elementor-widget elementor-widget-udesign_widget_breadcrumb" data-id="ad69b11" data-element_type="widget" data-widget_type="udesign_widget_breadcrumb.default">
                  <ul class="breadcrumb">
                    <li>
                      <a href="https://d-themes.com/wordpress/udesign/construction" aria-label="Breadcrumb">Home</a>
                    </li>
                    <li class="delimiter">
                      <i class="  a-icon-angle-right"></i>
                    </li>
                    <li>
                      <a href="https://d-themes.com/wordpress/udesign/construction/services/" aria-label="Breadcrumb">Services</a>
                    </li>
                    <li class="delimiter">
                      <i class="  a-icon-angle-right"></i>
                    </li>
                    <li>@yield('service_name')</li>
                  </ul>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
      
      <main id="main" class="main">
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
    <script data-cfasync="false" src="{{ asset('theme/assets/js/email-decode.min.js') }}"></script>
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
   <link rel="stylesheet" href="{{ asset('theme/assets/css/share.min.css') }}" media="all"> {{--share css--}}
   <link rel='stylesheet' id='e-animation-revealInDown-css' href= "{{ asset('theme/assets/css/revealInDown.min.css') }}" media='all' /> {{--animation css--}}
  <link rel='stylesheet' id='elementor-icons-css' href= "{{ asset('theme/assets/css/elementor-icons.min.css') }}" media='all' /> {{----}}
    <link rel='stylesheet' id='alpha-alpus-flexbox-slider-css' href= "{{ asset('theme/assets/css/flexbox-slider.min.css') }}" media='all' />
 <link rel="stylesheet" href="{{ asset('theme/assets/css/theme.min.css') }}" media="all"> {{-- theme css --}}
    <style id='alpha-theme-inline-css'>
      html {
        --alpha-left-sidebar-width: 42rem;
      }
    </style>
    <link rel='stylesheet' id='alpha-sidebar-css' href="{{ asset('theme/assets/css/sidebar.min.css') }}" media='all' />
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
    <link rel='stylesheet' id='elementor-post-2626-css' href="{{ asset('theme/assets/css/post-2626.css') }}" media='all' />{{-- sidebar  css --}}
    <style id='elementor-post-2626-inline-css'>
      .sidebar-contact a,
      .sidebar-contact .icon-box-content .icon-box-desc {
        color: #fff !important
      }

      .sidebar-contact a:hover {
        color: var(--alpha-primary-color) !important
      }
    </style>
    <link rel='stylesheet' id='elementor-post-62-css' href="{{ asset('theme/assets/css/post-62.css') }}" media='all' />{{-- service detail css --}}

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
    </style>

  <link rel='stylesheet' id='alpha-icons-css' href='https://d-themes.com/wordpress/udesign/construction/wp-content/themes/u-design/assets/vendor/icons/css/icons.min.css?ver=4.14.0' media='all' />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700&display=swap">
 <script src="{{ asset('theme/assets/js/lazyload.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--image js--}}
 <script src="{{ asset('theme/assets/js/framework1.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}

   <script id="rocket-browser-checker-js-after">
      "use strict";
      var _createClass = function() {
        function defineProperties(target, props) {
          for (var i = 0; i < props.length; i++) {
            var descriptor = props[i];
            descriptor.enumerable = descriptor.enumerable || !1, descriptor.configurable = !0, "value" in descriptor && (descriptor.writable = !0), Object.defineProperty(target, descriptor.key, descriptor)
          }
        }
        return function(Constructor, protoProps, staticProps) {
          return protoProps && defineProperties(Constructor.prototype, protoProps), staticProps && defineProperties(Constructor, staticProps), Constructor
        }
      }();

      function _classCallCheck(instance, Constructor) {
        if (!(instance instanceof Constructor)) throw new TypeError("Cannot call a class as a function")
      }
      var RocketBrowserCompatibilityChecker = function() {
        function RocketBrowserCompatibilityChecker(options) {
          _classCallCheck(this, RocketBrowserCompatibilityChecker), this.passiveSupported = !1, this._checkPassiveOption(this), this.options = !!this.passiveSupported && options
        }
        return _createClass(RocketBrowserCompatibilityChecker, [{
          key: "_checkPassiveOption",
          value: function(self) {
            try {
              var options = {
                get passive() {
                  return !(self.passiveSupported = !0)
                }
              };
              window.addEventListener("test", null, options), window.removeEventListener("test", null, options)
            } catch (err) {
              self.passiveSupported = !1
            }
          }
        }, {
          key: "initRequestIdleCallback",
          value: function() {
            !1 in window && (window.requestIdleCallback = function(cb) {
              var start = Date.now();
              return setTimeout(function() {
                cb({
                  didTimeout: !1,
                  timeRemaining: function() {
                    return Math.max(0, 50 - (Date.now() - start))
                  }
                })
              }, 1)
            }), !1 in window && (window.cancelIdleCallback = function(id) {
              return clearTimeout(id)
            })
          }
        }, {
          key: "isDataSaverModeOn",
          value: function() {
            return "connection" in navigator && !0 === navigator.connection.saveData
          }
        }, {
          key: "supportsLinkPrefetch",
          value: function() {
            var elem = document.createElement("link");
            return elem.relList && elem.relList.supports && elem.relList.supports("prefetch") && window.IntersectionObserver && "isIntersecting" in IntersectionObserverEntry.prototype
          }
        }, {
          key: "isSlowConnection",
          value: function() {
            return "connection" in navigator && "effectiveType" in navigator.connection && ("2g" === navigator.connection.effectiveType || "slow-2g" === navigator.connection.effectiveType)
          }
        }]), RocketBrowserCompatibilityChecker
      }();
    </script>
    <script id="rocket-preload-links-js-extra">
      var RocketPreloadLinksConfig = {
        "excludeUris": "\/wordpress\/udesign(\/(?:.+\/)?feed(?:\/(?:.+\/?)?)?$|\/(?:.+\/)?embed\/|http:\/\/(\/%5B\/%5D+)?\/(index.php\/)?(.*)wp-json(\/.*|$))|\/refer\/|\/go\/|\/recommend\/|\/recommends\/",
        "usesTrailingSlash": "1",
        "imageExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php",
        "fileExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php|html|htm",
        "siteUrl": "https:\/\/d-themes.com\/wordpress\/udesign\/construction",
        "onHoverDelay": "100",
        "rateThrottle": "3"
      };
    </script>
    <script id="rocket-preload-links-js-after">
      (function() {
        "use strict";
        var r = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
            return typeof e
          } : function(e) {
            return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
          },
          e = function() {
            function i(e, t) {
              for (var n = 0; n < t.length; n++) {
                var i = t[n];
                i.enumerable = i.enumerable || !1, i.configurable = !0, "value" in i && (i.writable = !0), Object.defineProperty(e, i.key, i)
              }
            }
            return function(e, t, n) {
              return t && i(e.prototype, t), n && i(e, n), e
            }
          }();

        function i(e, t) {
          if (!(e instanceof t)) throw new TypeError("Cannot call a class as a function")
        }
        var t = function() {
          function n(e, t) {
            i(this, n), this.browser = e, this.config = t, this.options = this.browser.options, this.prefetched = new Set, this.eventTime = null, this.threshold = 1111, this.numOnHover = 0
          }
          return e(n, [{
            key: "init",
            value: function() {
              !this.browser.supportsLinkPrefetch() || this.browser.isDataSaverModeOn() || this.browser.isSlowConnection() || (this.regex = {
                excludeUris: RegExp(this.config.excludeUris, "i"),
                images: RegExp(".(" + this.config.imageExt + ")$", "i"),
                fileExt: RegExp(".(" + this.config.fileExt + ")$", "i")
              }, this._initListeners(this))
            }
          }, {
            key: "_initListeners",
            value: function(e) {
              -1 < this.config.onHoverDelay && document.addEventListener("mouseover", e.listener.bind(e), e.listenerOptions), document.addEventListener("mousedown", e.listener.bind(e), e.listenerOptions), document.addEventListener("touchstart", e.listener.bind(e), e.listenerOptions)
            }
          }, {
            key: "listener",
            value: function(e) {
              var t = e.target.closest("a"),
                n = this._prepareUrl(t);
              if (null !== n) switch (e.type) {
                case "mousedown":
                case "touchstart":
                  this._addPrefetchLink(n);
                  break;
                case "mouseover":
                  this._earlyPrefetch(t, n, "mouseout")
              }
            }
          }, {
            key: "_earlyPrefetch",
            value: function(t, e, n) {
              var i = this,
                r = setTimeout(function() {
                  if (r = null, 0 === i.numOnHover) setTimeout(function() {
                    return i.numOnHover = 0
                  }, 1e3);
                  else if (i.numOnHover > i.config.rateThrottle) return;
                  i.numOnHover++, i._addPrefetchLink(e)
                }, this.config.onHoverDelay);
              t.addEventListener(n, function e() {
                t.removeEventListener(n, e, {
                  passive: !0
                }), null !== r && (clearTimeout(r), r = null)
              }, {
                passive: !0
              })
            }
          }, {
            key: "_addPrefetchLink",
            value: function(i) {
              return this.prefetched.add(i.href), new Promise(function(e, t) {
                var n = document.createElement("link");
                n.rel = "prefetch", n.href = i.href, n.onload = e, n.onerror = t, document.head.appendChild(n)
              }).catch(function() {})
            }
          }, {
            key: "_prepareUrl",
            value: function(e) {
              if (null === e || "object" !== (void 0 === e ? "undefined" : r(e)) || !1 in e || -1 === ["http:", "https:"].indexOf(e.protocol)) return null;
              var t = e.href.substring(0, this.config.siteUrl.length),
                n = this._getPathname(e.href, t),
                i = {
                  original: e.href,
                  protocol: e.protocol,
                  origin: t,
                  pathname: n,
                  href: t + n
                };
              return this._isLinkOk(i) ? i : null
            }
          }, {
            key: "_getPathname",
            value: function(e, t) {
              var n = t ? e.substring(this.config.siteUrl.length) : e;
              return n.startsWith("/") || (n = "/" + n), this._shouldAddTrailingSlash(n) ? n + "/" : n
            }
          }, {
            key: "_shouldAddTrailingSlash",
            value: function(e) {
              return this.config.usesTrailingSlash && !e.endsWith("/") && !this.regex.fileExt.test(e)
            }
          }, {
            key: "_isLinkOk",
            value: function(e) {
              return null !== e && "object" === (void 0 === e ? "undefined" : r(e)) && (!this.prefetched.has(e.href) && e.origin === this.config.siteUrl && -1 === e.href.indexOf("?") && -1 === e.href.indexOf("#") && !this.regex.excludeUris.test(e.href) && !this.regex.images.test(e.href))
            }
          }], [{
            key: "run",
            value: function() {
              "undefined" != typeof RocketPreloadLinksConfig && new n(new RocketBrowserCompatibilityChecker({
                capture: !0,
                passive: !0
              }), RocketPreloadLinksConfig).init()
            }
          }]), n
        }();
        t.run();
      }());
    </script>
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
    </script>
<script src="{{ asset('theme/assets/js/framework.min.js') }}" id="alpha-lazyload-js" data-rocket-defer defer></script>{{--header js--}}
    <script src="{{ asset('theme/assets/js/framework-async.min.js') }}" id="alpha-framework-async-js" data-rocket-defer defer></script>{{--header js--}}
    <script src="{{ asset('theme/assets/js/theme.min.js') }}" id="alpha-framework-async-js" data-rocket-defer defer></script>{{--theme js--}}
   <script src="{{ asset('theme/assets/js/gdpr.min.js') }}" id="alpha-gdpr-jss" data-rocket-defer defer></script>{{--pop up js--}}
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
          "id": 62,
          "title": "Building%20construction%20%E2%80%93%20U-Construction",
          "excerpt": "",
          "featuredImage": false
        }
      };
    </script>
 <script src="{{ asset('theme/assets/js/frontend.min.js') }}" id="elementor-frontend-js" data-rocket-defer defer></script>{{--testimonial image js--}}
 <script src="{{ asset('theme/assets/js/swiper.min.js') }}"  id="swiper-js" data-rocket-defer defer></script>{{--swipe js--}}
 <script src="{{ asset('theme/assets/js/imagesloaded.min.js') }}"  id="imagesloaded-js" data-rocket-defer defer></script>{{--imagesloaded-js--}}
 <script src="{{ asset('theme/assets/js/jquery.magnific-popup.min.js') }}" id="alpha-magnific-popup-js" data-rocket-defer defer></script>{{--contact js--}}
 <script src="{{ asset('theme/assets/js/browser-config.min.js') }}" id="jquery-count-to-js" data-rocket-defer defer></script>{{--count js--}}
 <script src="{{ asset('theme/assets/js/lazyload-delay.min.js') }}" id="alpha-lazyload-delay-js" data-rocket-defer defer></script>{{--image js--}}  
 <script src="{{ asset('theme/assets/js/post-like.min.js') }}" id="alpha-post-like-js" data-rocket-defer defer></script>{{--alpha-post-like-js--}}  
 <script src="{{ asset('theme/assets/js/slider.min.js') }}" id="alpus-el-slider-js" data-rocket-defer defer></script>{{--alpus-el-slider-js--}}  
 <script src="{{ asset('theme/assets/js/sticky.min.js') }}" id="alpus-el-slider-js" data-rocket-defer defer></script>{{--alpus-el-slider-js--}}  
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
    <script src="{{ asset('theme/assets/js/content-loaded.min.js') }}" id="alpha-content-loaded-js" data-rocket-defer defer></script>{{--content loaded js--}}
    <script>
      var rocket_beacon_data = {
        "ajax_url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/wp-admin\/admin-ajax.php",
        "nonce": "e1bf92d25e",
        "url": "https:\/\/d-themes.com\/wordpress\/udesign\/construction\/services\/building-construction",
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
