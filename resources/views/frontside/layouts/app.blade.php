    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>@yield('title', '#tebaslahan - Jual Beli Properti Terpercaya di Indonesia')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="description" content="@yield('meta_description', 'Jual beli properti terbaik - rumah, tanah, villa, dan bangunan di Indonesia.')" />
        <meta name="keywords" content="properti, rumah dijual, tanah dijual, villa, apartemen, properti Indonesia, jual beli properti, e-commerce properti, jual tanah di jombang" />
        <meta name="author" content="#tebaslahan" />
        <meta name="robots" content="index, follow" />
        <link rel="canonical" href="{{ url()->current() }}" />
        <!-- Open Graph dan Twitter Card -->
        <meta property="og:title" content="@yield('og_title', 'Jual Beli Properti Terpercaya - #tebaslahan')" />
        <meta property="og:description" content="@yield('og_description', 'Temukan rumah impian, apartemen, dan properti terbaik hanya di #tebaslahan.')" />
        <meta property="og:image" content="@yield('og_image', url('frontside/img/icon/dabelyuland.png'))" />
        <meta property="og:url" content="{{ url()->current() }}" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" content="#tebaslahan" />
        <meta property="og:locale" content="id_ID" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="@yield('twitter_title', 'Jual Beli Properti Terpercaya - tebaslahan')" />
        <meta name="twitter:description" content="@yield('twitter_description', 'Temukan rumah impian, apartemen, dan properti terbaik hanya di #tebaslahan.')" />
        <meta name="twitter:image" content="@yield('twitter_image', asset('frontside/img/icon/dabelyuland.png'))" />
        <link rel="icon" href="{{ asset('frontside/img/icon/dabelyuland.png') }}" type="image/png" />

        <!-- Favicon -->
        <link href="{{ asset('frontside/img/icon/dabelyuland.png') }}" rel="icon" />
        

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet" />

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

        <!-- Libraries Stylesheet -->
        <link href="{{ asset('frontside/lib/animate/animate.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontside/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{ asset('frontside/css/bootstrap.min.css') }}" rel="stylesheet" />

        <!-- Template Stylesheet -->
        <link href="{{ asset('frontside/css/style.css') }}" rel="stylesheet" />

        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

        {{-- Analytics View User --}}
        <script type="text/javascript">
            // Inisialisasi SDK Azure secara global
            var sdkInstance = "appInsightsSDK";
            window[sdkInstance] = "appInsights";
            var aiName = window[sdkInstance];
            
            var aisdk = window[aiName] || function(e) {
                function n(e) { t[e] = function() { var n = arguments; t.queue.push({ name: e, args: n }) } }
                var t = { config: e }; t.initialize = !0;
                var i = document, a = window;
                setTimeout(function() {
                    var n = i.createElement("script");
                    n.src = e.url || "https://js.monitor.azure.com/scripts/b/ai.2.min.js";
                    n.async = !0;
                    i.getElementsByTagName("script")[0].parentNode.appendChild(n);
                });
                try { t.cookie = i.cookie } catch (e) {}
                t.queue = []; t.version = 2;
                var r = ["Event", "PageView", "Exception", "Trace", "DependencyData", "Metric", "PageViewPerformance"];
                while (r.length) n("track" + r.pop());
                n("setAuthenticatedUserContext"); n("clearAuthenticatedUserContext");
                n("startTrackEvent"); n("stopTrackEvent"); n("startTrackPage"); n("stopTrackPage"); n("flush");
                return t;
            }({
                connectionString: "{{ env('AZURE_APP_INSIGHTS_CONNECTION_STRING') }}"
            });

            // Daftarkan secara eksplisit ke window agar tidak "undefined"
            window[aiName] = aisdk;

            // Eksekusi trackPageView dengan pengecekan keamanan
            if (window.appInsights && window.appInsights.trackPageView) {
                window.appInsights.trackPageView();
            }
        </script>
    </head>
    <body>
        @include('frontside.layouts.header')
        @yield('content')
        @include('frontside.layouts.footer')

        <script>
            
            document.addEventListener('DOMContentLoaded', function () {
            // Hover Video Script (for Portfolio Page)
            const videoContainers = document.querySelectorAll('.hover-video');
            videoContainers.forEach(container => {
                const video = container.querySelector('.property-video');
                const thumbnail = container.querySelector('.property-thumbnail');
                if (video && thumbnail) {
                    container.addEventListener('mouseenter', () => {
                        thumbnail.style.display = 'none';
                        video.style.display = 'block';
                        video.play();
                    });
                    container.addEventListener('mouseleave', () => {
                        video.pause();
                        video.currentTime = 0;
                        video.style.display = 'none';
                        thumbnail.style.display = 'block';
                    });
                }
            });
                // Initialize Swiper for Social Media on About Page
                if (document.querySelector('.socialSwiper')) {
                    const swiper = new Swiper('.socialSwiper', {
                        slidesPerView: 4,
                        spaceBetween: 20,
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 1.2,
                            },
                            576: {
                                slidesPerView: 2,
                            },
                            768: {
                                slidesPerView: 3,
                            },
                            992: {
                                slidesPerView: 4,
                            },
                        },
                    });
                }
            });
        </script>
        @stack('scripts')
    </body>
    </html>

