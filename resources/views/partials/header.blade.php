<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home One || Wallox || Painting & Wallpapering HTML5 Template')</title>
    <meta name="author" content="bracket-web">
    <meta name="description"
        content="Wallox is a very unique and modern painting & wallpapering figma template. We specially designed this awesome template for wallpapering, painting, house painting, interior design, coloring, painting exhibitions, wall design, and all other wallpaper & paint services and business websites.">

    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/images/favicons/site.webmanifest') }}">

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&amp;family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap"
        rel="stylesheet">

    <!-- All CSS Styles -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-select/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/animate/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/jquery-ui/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/jarallax/jarallax.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/nouislider/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/nouislider/nouislider.pips.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/tiny-slider/tiny-slider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/wallox-icons/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/owl-carousel/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/owl-carousel/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick-carousel/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick-carousel/slick-theme.css') }}">

    <!-- template styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/wallox.css') }}">
    @stack('styles')
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!-- preloader -->
    <div class="preloader">
        <div class="preloader__image" style="background-image: url('{{ asset('assets/images/loader.png') }}');"></div>
    </div>


    <div class="page-wrapper">
        <!-- Header Topbar -->
        <div class="topbar-two">
            <div class="container-fluid">
                <div class="topbar-two__inner">
                    <div class="topbar-two__logo logo-wallox">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo-dark.png') }}" alt="wallox HTML" width="202">
                        </a>
                    </div>

                    <div class="topbar-two__list">
                        <ul class="list-unstyled topbar-two__info">
                            <li class="topbar-two__info__item">
                                <div class="topbar-two__info__icon">
                                    <i class="icon-maps-and-flags"></i>
                                </div>
                                <div class="topbar-two__info__content">
                                    <span class="topbar-two__info__subtitle">office address</span>
                                    <p class="topbar-two__info__location">4648 Rocky Road Philadelphia PA ,1920</p>
                                </div>
                            </li>
                            <li class="topbar-two__info__item">
                                <div class="topbar-two__info__icon">
                                    <i class="icon-email"></i>
                                </div>
                                <div class="topbar-two__info__content">
                                    <span class="topbar-two__info__subtitle">send email</span>
                                    <a href="mailto:info@wallox.com"
                                        class="topbar-two__info__content">info@wallox.com</a>
                                </div>
                            </li>
                            <li class="topbar-two__info__item">
                                <div class="topbar-two__info__icon">
                                    <i class="icon-telephone"></i>
                                </div>
                                <div class="topbar-two__info__content">
                                    <span class="topbar-two__info__subtitle">call emergency</span>
                                    <a href="tel:+88-0123-654-99" class="topbar-two__info__content">+88 0123 654 99</a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="topbar-two__right">
                        <div class="topbar-two__social">
                            <a href="https://facebook.com/"><i class="icon-facebook1" aria-hidden="true"></i><span
                                    class="sr-only">Facebook</span></a>
                            <a href="https://twitter.com/"><i class="icon-twitter1" aria-hidden="true"></i> <span
                                    class="sr-only">Twitter</span></a>
                            <a href="https://instagram.com/"><i class="icon-social-media"
                                    aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
                            <a href="https://youtube.com/"><i class="icon-youtube1" aria-hidden="true"></i><span
                                    class="sr-only">Youtube</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <header class="main-header main-header--three sticky-header sticky-header--normal">
            <div class="container-fluid">
                <div class="main-header__inner">
                    <div class="main-header__logo logo-wallox">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo-white.png') }}" alt="wallox HTML" width="202">
                        </a>
                    </div>

                    <nav class="main-header__nav main-menu">
                        <ul class="main-menu__list">
                            <li class="dropdown megamenu">
                                <a href="{{ route('home') }}">Home</a>
                                <ul>
                                    <li>
                                        <section class="home-showcase">
                                            <div class="container">
                                                <div class="home-showcase__inner">
                                                    <div class="row">
                                                        <div class="col-md-6 col-lg-3">
                                                            <div class="demo-one__card">
                                                                <div class="demo-one__image">
                                                                    <img src="{{ asset('assets/images/home-showcase/home-showcase-1.jpg') }}"
                                                                        alt="wallox images">
                                                                    <div class="demo-one__btns">
                                                                        <a href="{{ route('home') }}"
                                                                            class="wallox-btn demo-one__btn">Multi
                                                                            Page</a>
                                                                        <a href="{{ url('/index-one-page') }}"
                                                                            class="wallox-btn demo-one__btn">One
                                                                            Page</a>
                                                                    </div>
                                                                </div>
                                                                <div class="demo-one__content">
                                                                    <h3 class="demo-one__title"><a
                                                                            href="{{ route('home') }}">Home Page
                                                                            01</a>
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-lg-3">
                                                            <div class="demo-one__card">
                                                                <div class="demo-one__image">
                                                                    <img src="{{ asset('assets/images/home-showcase/home-showcase-2.jpg') }}"
                                                                        alt="wallox images">
                                                                    <div class="demo-one__btns">
                                                                        <a href="{{ url('/index-3') }}"
                                                                            class="wallox-btn demo-one__btn">Multi
                                                                            Page</a>
                                                                        <a href="{{ url('/index-2-one-page') }}"
                                                                            class="wallox-btn demo-one__btn">One
                                                                            Page</a>
                                                                    </div>
                                                                </div>
                                                                <div class="demo-one__content">
                                                                    <h3 class="demo-one__title"><a
                                                                            href="{{ url('/index-3') }}">Home Page
                                                                            02</a></h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-lg-3">
                                                            <div class="demo-one__card">
                                                                <div class="demo-one__image">
                                                                    <img src="{{ asset('assets/images/home-showcase/home-showcase-3.jpg') }}"
                                                                        alt="wallox images">
                                                                    <div class="demo-one__btns">
                                                                        <a href="{{ url('/index-4') }}"
                                                                            class="wallox-btn demo-one__btn">Multi
                                                                            Page</a>
                                                                        <a href="{{ url('/index-3-one-page') }}"
                                                                            class="wallox-btn demo-one__btn">One
                                                                            Page</a>
                                                                    </div>
                                                                </div>
                                                                <div class="demo-one__content">
                                                                    <h3 class="demo-one__title"><a
                                                                            href="{{ url('/index-4') }}">Home Page
                                                                            03</a></h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-lg-3">
                                                            <div class="demo-one__card">
                                                                <div class="demo-one__image">
                                                                    <img src="{{ asset('assets/images/home-showcase/home-showcase-4.jpg') }}"
                                                                        alt="wallox images">
                                                                    <div class="demo-one__btns">
                                                                        <a href="{{ url('/index-3-dark') }}"
                                                                            class="wallox-btn demo-one__btn">View
                                                                            Page</a>
                                                                    </div>
                                                                </div>
                                                                <div class="demo-one__content">
                                                                    <h3 class="demo-one__title">
                                                                        <a href="{{ url('/index-dark') }}">Home 03
                                                                            Dark</a>
                                                                    </h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div> <!-- /.row -->
                                                </div>
                                            </div>
                                        </section>
                                    </li>
                                </ul>
                            </li>

                            <li><a href="{{ url('/about') }}">About Us</a></li>

                            <li class="dropdown">
                                <a href="#">Services</a>
                                <ul>
                                    <li><a href="{{ url('/services') }}">Services</a></li>
                                    <li><a href="{{ url('/services-grid') }}">Services Grid</a></li>
                                    <li><a href="{{ url('/services-carousel') }}">Services Carousel</a></li>
                                    <li><a href="{{ url('/service/room-wallpapers') }}">Room Wallpapers</a></li>
                                    <li><a href="{{ url('/service/wall-painting') }}">Wall Painting</a></li>
                                    <li><a href="{{ url('/service/wall-sheets') }}">Wall Sheets</a></li>
                                    <li><a href="{{ url('/service/outdoor-design') }}">Outdoor Design</a></li>
                                    <li><a href="{{ url('/service/pvc-panels') }}">PVC Panels</a></li>
                                    <li><a href="{{ url('/service/interior-designing') }}">Interior Designing</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#">Project</a>
                                <ul>
                                    <li><a href="{{ url('/project') }}">Project</a></li>
                                    <li><a href="{{ url('/project-carousel') }}">Project Carousel</a></li>
                                    <li><a href="{{ url('/project-details') }}">Project Details</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#">Pages</a>
                                <ul>
                                    <li><a href="{{ url('/team') }}">Our Team</a></li>
                                    <li><a href="{{ url('/team-carousel') }}">Team Carousel</a></li>
                                    <li><a href="{{ url('/team-details') }}">Team Details</a></li>
                                    <li><a href="{{ url('/testimonials') }}">Testimonials</a></li>
                                    <li><a href="{{ url('/testimonials-carousel') }}">Testimonials Carousel</a></li>
                                    <li><a href="{{ url('/instagram') }}">Instagram</a></li>
                                    <li><a href="{{ url('/instagram-carousel') }}">Instagram Carousel</a></li>
                                    <li>
                                        <a href="{{ url('/gallery') }}">Gallery</a>
                                        <ul>
                                            <li><a href="{{ url('/gallery') }}">Gallery masonry</a></li>
                                            <li><a href="{{ url('/gallery-filter') }}">Gallery filter</a></li>
                                            <li><a href="{{ url('/gallery-grid') }}">Gallery Grid</a></li>
                                            <li><a href="{{ url('/gallery-carousel') }}">Gallery Carousel</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/faq') }}">FAQs</a></li>
                                    <li><a href="{{ url('/login') }}">Login</a></li>
                                    <li><a href="{{ url('/404') }}">404 Error</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#">Shop</a>
                                <ul class="sub-menu">
                                    <li class="dropdown">
                                        <a href="#">Products</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ url('/products') }}">No sidebar</a></li>
                                            <li><a href="{{ url('/products-left') }}">Left sidebar</a></li>
                                            <li><a href="{{ url('/products-right') }}">Right sidebar</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/products-carousel') }}">Products carousel</a></li>
                                    <li><a href="{{ url('/product-details') }}">Product details</a></li>
                                    <li><a href="{{ url('/cart') }}">Cart</a></li>
                                    <li><a href="{{ url('/checkout') }}">Checkout</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="#">News</a>
                                <ul class="sub-menu">
                                    <li class="dropdown">
                                        <a href="#">News grid</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ url('/blog-grid') }}">No sidebar</a></li>
                                            <li><a href="{{ url('/blog-grid-left') }}">Left sidebar</a></li>
                                            <li><a href="{{ url('/blog-grid-right') }}">Right sidebar</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#">News list</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ url('/blog-list') }}">No sidebar</a></li>
                                            <li><a href="{{ url('/blog-list-left') }}">Left sidebar</a></li>
                                            <li><a href="{{ url('/blog-list-right') }}">Right sidebar</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ url('/blog-carousel') }}">News carousel</a></li>
                                    <li class="dropdown">
                                        <a href="#">News details</a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ url('/blog-details') }}">No sidebar</a></li>
                                            <li><a href="{{ url('/blog-details-left') }}">Left sidebar</a></li>
                                            <li><a href="{{ url('/blog-details-right') }}">Right sidebar</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <li><a href="{{ url('/contact') }}">Contact</a></li>
                        </ul>
                    </nav>

                    <div class="main-header__right">
                        <div class="main-header__right__info">
                            <a href="#" class="search-toggler main-header__right__info__item">
                                <i class="icon-search" aria-hidden="true"></i>
                            </a>
                            <a href="{{ url('/cart') }}" class="main-header__right__info__item">
                                <i class="icon-cart" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="main-header__right__link">
                            <a href="{{ url('/contact') }}"
                                class="main-header__right__btn wallox-btn wallox-btn--base">
                                book appointment<i class="icon-arrow-point-to-right"></i>
                            </a>
                        </div>
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span><span></span><span></span>
                        </div>
                    </div>

                </div>
            </div>
        </header>
