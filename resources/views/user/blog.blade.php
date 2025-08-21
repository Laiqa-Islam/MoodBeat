<!DOCTYPE html>
<html lang="en">

    <head>
        <meta http-equiv="content-type" content="text/html; charset=utf-8" />
        <!-- SYLESHEETS
            ============================================= -->
        <link href="{{ asset('frontend_css/aos.css')}}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('frontend_css/style1.css')}}" type="text/css">
        <link rel="stylesheet" href="{{ asset('frontend_css/swiper.min.css')}}" type="text/css">
        <link rel="stylesheet" href="{{ asset('frontend_css/lightgallery.min.css')}}" type="text/css">
        <link rel="stylesheet" href="{{ asset('frontend_css/plugin.css' )}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontned_css/sm-core-css.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/sm-clean.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/thaw-flex.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/font.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/fontawesome.min.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/style.css')}}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('frontend_css/responsive.css')}}" type="text/css" />
        <link rel="icon" href="{{ asset('img/fav-icon.png')}}">
        <script>
            document.documentElement.className = 'js';


        </script>
        <!-- EXTERNAL STYLES
            ============================================= -->
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

        <!-- DOCUMENT TITLES
            ============================================= -->
        <title>Blog | MoodBeat</title>
        <script src="//unpkg.com/alpinejs" defer></script>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="demo-1">
        <!-- MAIN WRAPPER START
      ============================================= -->
        <div class="main-wrapper clearfix">
            <!-- HEADER START
                ============================================= -->
             @include('layouts.header')
            <!-- SECTION START -->
            <section class="content">
                <!-- BLOG POST -->
                <div class="page-blog blog-post">
                    <div class="container clearfix">
                        <!-- BLOG LOOP START -->
                        <div class="blog-item blog-content grid grid-cols-12 gap-8">
                            <div class="post-thumb-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="post-thumb">
                                    <a href="single-post.html">
                                        <img src="https://html.themesawesome.com/dugemhtml/img/blog-img-1.png" alt="blog-img-1">
                                        <div class="pesta-overlay"></div>
                                    </a>
                                </div>
                            </div>
                            <div class="post-content-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="loop-post-head the-post-head clearfix">
                                    <div class="standard-post-categories span-head">
                                        <a href="single-post.html">Nightlife</a>
                                    </div>
                                    <h2 class="post-title entry-title">
                                        <a href="single-post.html">
                                            Donec condimentum pulvinorem velitursus vitae 
                                        </a>
                                    </h2>
                                </div>
                                <div class="date span-head">
                                    <a href="#">
                                        <span>August, 2021</span>
                                    </a>
                                </div>
                                <div class="post-text">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut suscipit odio ante, id dapibus elit condimentum vitae. Maecenas eget orci…</p>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="blog-item blog-content grid grid-cols-12 gap-8">
                            <div class="post-thumb-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="post-thumb">
                                    <a href="single-post.html">
                                        <img src="img/blog-img-2.png" alt="blog-img-2">
                                        <div class="pesta-overlay"></div>
                                    </a>
                                </div>
                            </div>
                            <div class="post-content-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="loop-post-head the-post-head clearfix">
                                    <div class="standard-post-categories span-head">
                                        <a href="single-post.html">Club News</a>
                                    </div>
                                    <h2 class="post-title entry-title">
                                        <a href="single-post.html">
                                            Vivamus pulvinar urna nec ipsum interdum blandi
                                         </a>
                                    </h2>
                                </div>
                                <div class="date span-head">
                                    <a href="#">
                                        <span>April, 2021</span>
                                    </a>
                                </div>
                                <div class="post-text">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut suscipit odio ante, id dapibus elit condimentum vitae. Maecenas eget orci…</p>
                                </div>
                            </div>
                        </div>
                        <div class="blog-item blog-content grid grid-cols-12 gap-8">
                            <div class="post-thumb-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="post-thumb">
                                    <a href="single-post.html">
                                        <img src="img/blog-img-3.png" alt="blog-img-3">
                                        <div class="pesta-overlay"></div>
                                    </a>
                                </div>
                            </div>
                            <div class="post-content-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="loop-post-head the-post-head clearfix">
                                    <div class="standard-post-categories span-head">
                                        <a href="single-post.html">Contest</a>
                                    </div>
                                    <h2 class="post-title entry-title">
                                        <a href="single-post.html">
                                            Vivamus pulvinar urna nec ipsum interdum blandi </a>
                                    </h2>
                                </div>
                                <div class="date span-head">
                                    <a href="#">
                                        <span>April, 2021</span>
                                    </a>
                                </div>
                                <div class="post-text">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut suscipit odio ante, id dapibus elit condimentum vitae. Maecenas eget orci…</p>
                                </div>
                            </div>
                        </div>
                        <div class="blog-item blog-content grid grid-cols-12 gap-8">
                            <div class="post-thumb-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="post-thumb">
                                    <a href="single-post.html">
                                        <img src="img/blog-img-4.png" alt="blog-img-4">
                                        <div class="pesta-overlay"></div>
                                    </a>
                                </div>
                            </div>
                            <div class="post-content-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="loop-post-head the-post-head clearfix">
                                    <div class="standard-post-categories span-head">
                                        <a href="single-post.html">Nightlife</a>
                                    </div>
                                    <h2 class="post-title entry-title">
                                        <a href="single-post.html">
                                            Maecenas ultrices justo metusoer quis facilisis 
                                        </a>
                                    </h2>
                                </div>
                                <div class="date span-head">
                                    <a href="#">
                                        <span>April, 2021</span>
                                    </a>
                                </div>
                                <div class="post-text">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut suscipit odio ante, id dapibus elit condimentum vitae. Maecenas eget orci…</p>
                                </div>
                            </div>
                        </div>
                        <div class="blog-item blog-content grid grid-cols-12 gap-8">
                            <div class="post-thumb-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="post-thumb">
                                    <a href="single-post.html">
                                        <img src="img/blog-img-5.png" alt="blog-img-5">
                                        <div class="pesta-overlay"></div>
                                    </a>
                                </div>
                            </div>
                            <div class="post-content-wrap col-span-6 sm:col-span-12 res:col-span-12">
                                <div class="loop-post-head the-post-head clearfix">
                                    <div class="standard-post-categories span-head">
                                        <a href="single-post.html">Nightlife</a>
                                    </div>
                                    <h2 class="post-title entry-title">
                                        <a href="single-post.html">
                                            Proin In Orci Quis Elit Blandit Imperdiet Enim </a>
                                    </h2>
                                </div>
                                <div class="date span-head">
                                    <a href="#">
                                        <span>April, 2021</span>
                                    </a>
                                </div>
                                <div class="post-text">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut suscipit odio ante, id dapibus elit condimentum vitae. Maecenas eget orci…</p>
                                </div>
                            </div>
                        </div> -->
                        <div class="blog-standard-pagination clearfix">
                            <nav class="navigation-paging pagination clearfix">
                                <div class="post-navigation nav-previous pull-left">
                                    <a href="#" class="button-basic-1">OLDER POSTS</a>
                                </div>
                                <div class="post-navigation nav-previous pull-right">
                                    <a href="#" class="button-basic-1">NEWST POSTS</a>
                                </div>
                            </nav>
                        </div>

                    </div>
                </div>
                <!-- BLOG POST BLOCK END -->
            </section>
            <!-- SECTION END -->
            <!-- FOOTER START
                ============================================= -->
            <footer id="footer" class="footer clearfix">
                <div class="footer-wrap clearfix">
                    <div class="footer-bottom clearfix">
                        <div class="container">
                            <div class="row">
                                <div class="foot-col column column-1 text-center clearfix">
                                    <div class="logo-footer">
                                        <a href="index.html"><img src="img/dugem-logos.png" alt="Logo-Footer" /></a>
                                    </div>
                                </div>

                                <div class="foot-col column column-1 text-center clearfix">
                                    <div class="social-footer">
                                        <ul>
                                            <li class="soc-icon"><a href="#"><i class="icon icon-themify-13"></i>Twitter</a></li>
                                            <li class="soc-icon"><a href="#"><i class="icon icon-themify-17"></i>Facebook</a></li>
                                            <li class="soc-icon"><a href="#"><i class="icon icon-themify-11"></i>Google+</a></li>
                                            <li class="soc-icon"><a href="#"><i class="icon icon-social-dribbble"></i>Dribbble</a></li>
                                            <li class="soc-icon"><a href="#"><i class="icon icon-behance2"></i>Behance</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="foot-col column column-1 text-center clearfix">
                                    <div id="copyright" class="copyright-text">
                                        © Copyright 2021, Built by ThemesAwesome All rights reserved.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- FOOTER END -->
        </div>
        <!-- MAIN WRAPPER END -->
        <!-- FOOTER SCRIPTS
      ============================================= -->
       <script src="{{ asset('frontend_css/font.css')}}"></script>
        <script src="{{ asset('frontend_js/jquery.3.5.1.min.js')}}"></script>
        <script src="{{ asset('frontend_js/main.js')}}"></script>
        <script src="{{ asset('frontend_js/countdown-dugem.js')}}"></script>
        <script src="{{ asset('frontend_js/dugem-lightbox.js')}}"></script>
        <script src="{{ asset('frontend_js/dugem-carousel.js')}}"></script>
        <script type="{{ asset('frontend_js/aos.js')}}"></script>
        <script src="{{ asset('frontend_js/demo1.js')}}"></script>
        <script src="{{ asset('frontend_js/jquery.smartmenus.min.js')}}"></script>
        <script src="{{ asset('frontend_js/swiper-bundle.min.js')}}"></script>
        <script src="{{ asset('frontend_js/lightgallery.min.js')}}"></script>
        <script src="{{ asset('frontend_js/aos.js')}}"></script>


    </body>

</html>
