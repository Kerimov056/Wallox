<footer class="main-footer">
    <div class="main-footer__bg" style="background-image: url('{{ asset('assets/images/shapes/footer-bg-1-1.png') }}');"></div>
    <div class="main-footer__top wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
        <div class="container">
            <div class="main-footer__top__inner">
                <div class="main-footer__logo">
                    <a href="{{ route('home') }}" class="footer-logo">
                        <img src="{{ asset('assets/images/logo-footer.png') }}" width="202" alt="Wallox HTML Template">
                    </a>
                </div>
                <div class="main-footer__form">
                    <div class="main-footer__form__item">
                        <form action="#" data-url="MAILCHIMP_FORM_URL" class="main-footer__form__newsletter mc-form">
                            <span class="icon-email main-footer__form__newsletter__icon"></span>
                            <input type="text" name="EMAIL" placeholder="your email">
                            <button type="submit" class="wallox-btn">Subscribe Now</button>
                        </form>
                        <div class="mc-form__response"></div>
                    </div>
                </div>
                <div class="main-footer__social">
                    <a href="https://facebook.com/"><i class="icon-facebook1" aria-hidden="true"></i><span class="sr-only">Facebook</span></a>
                    <a href="https://twitter.com/"><i class="icon-twitter1" aria-hidden="true"></i><span class="sr-only">Twitter</span></a>
                    <a href="https://instagram.com/"><i class="icon-social-media" aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
                    <a href="https://youtube.com/"><i class="icon-youtube1" aria-hidden="true"></i><span class="sr-only">Youtube</span></a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-footer__middle">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-xl-4">
                    <div class="footer-widget footer-widget--about wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <h2 class="footer-widget__title bw-split-in-right">About Us</h2>
                        <p class="footer-widget__text">Morem Ipsum Dolor Sit Amet, Consectetur Adipiscing Elita Florai Psum Dolor Sit Amet, Consecteture.Borem Ipsum Dolor</p>
                        <a href="{{ url('/team') }}" class="wallox-btn footer-widget__btn">get consultant <i class="icon-up-right-arrow1"></i></a>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="footer-widget footer-widget--links wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <h2 class="footer-widget__title bw-split-in-right">Explore Links</h2>
                        <ul class="footer-widget__links list-unstyled">
                            <li><i class="fas fa-circle"></i><a href="{{ url('/about') }}"> About us</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/contact') }}"> Contact us</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/team') }}"> Our Team</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/services') }}"> Our Services</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/project') }}"> Latest Projects</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/blog') }}"> Latest news</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-xl-2">
                    <div class="footer-widget footer-widget--service wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
                        <h2 class="footer-widget__title bw-split-in-right">Our Services</h2>
                        <ul class="footer-widget__links list-unstyled">
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/room-wallpapers') }}">Room Wallpapers</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/wall-painting') }}">Wall Painting</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/wall-sheets') }}">Wall Sheets</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/outdoor-design') }}">Outdoor Design</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/pvc-panels') }}">PVC Panels</a></li>
                            <li><i class="fas fa-circle"></i><a href="{{ url('/service/interior-designing') }}">Interior Designing</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="footer-widget footer-widget--contact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="700ms">
                        <h2 class="footer-widget__title bw-split-in-right">Contact Us</h2>
                        <ul class="list-unstyled footer-widget__info">
                            <li>
                                <i class="icon-maps-and-flags"></i>
                                <p class="footer-widget__contact__text">901 N Pitt Str., Suite 170 <br> Alexandria, USA</p>
                            </li>
                            <li>
                                <i class="icon-telephone"></i>
                                <a href="tel:406-555-0120" class="footer-widget__contact__link">(406) 555-0120</a>
                            </li>
                            <li>
                                <i class="icon-message"></i>
                                <a href="mailto:info@wallox.com" class="footer-widget__contact__link">info@wallox.com</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="main-footer__bottom">
        <div class="container">
            <div class="main-footer__bottom__inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                <p class="main-footer__copyright"> &copy; Copyright <span class="dynamic-year"></span> by Wallox HTML Template. </p>
            </div>
        </div>
    </div>
</footer>

</div><!-- /.page-wrapper -->

<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="{{ route('home') }}" aria-label="logo image"><img src="{{ asset('assets/images/logo-light.png') }}" width="155" alt="wallox image"></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="mailto:needhelp@wallox.com">needhelp@wallox.com</a>
            </li>
            <li>
                <i class="fa fa-phone-alt"></i>
                <a href="tel:666-888-0000">666 888 0000</a>
            </li>
        </ul><!-- /.mobile-nav__contact -->

        <div class="mobile-nav__social">
            <a href="https://facebook.com/"><i class="icon-facebook1" aria-hidden="true"></i><span class="sr-only">Facebook</span></a>
            <a href="https://twitter.com/"><i class="icon-twitter1" aria-hidden="true"></i> <span class="sr-only">Twitter</span></a>
            <a href="https://instagram.com/"><i class="icon-social-media" aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
            <a href="https://youtube.com/"><i class="icon-youtube1" aria-hidden="true"></i><span class="sr-only">Youtube</span></a>
        </div><!-- /.mobile-nav__social -->
    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper -->

<div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>
    <!-- /.search-popup__overlay -->
    <div class="search-popup__content">
        <form role="search" method="get" class="search-popup__form" action="#">
            <input type="text" id="search" placeholder="Search Here...">
            <button type="submit" aria-label="search submit" class="wallox-btn wallox-btn--base">
                <span><i class="icon-search"></i></span>
            </button>
        </form>
    </div>
    <!-- /.search-popup__content -->
</div>

<a href="#" data-target="html" class="scroll-to-target scroll-to-top">
    <span class="scroll-to-top__text">back top</span>
    <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
</a>

<!--  ALl JS Plugins =====================
====================================== -->
<script src="{{ asset('assets/vendors/jquery/jquery-3.7.0.min.js') }}"></script>
<script src="{{ asset('assets/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendors/bootstrap-select/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jarallax/jarallax.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-ui/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-appear/jquery.appear.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-validate/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/vendors/nouislider/nouislider.min.js') }}"></script>
<script src="{{ asset('assets/vendors/tiny-slider/tiny-slider.js') }}"></script>
<script src="{{ asset('assets/vendors/wnumb/wNumb.min.js') }}"></script>
<script src="{{ asset('assets/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/vendors/slick-carousel/slick.min.js') }}"></script>
<script src="{{ asset('assets/vendors/wow/wow.js') }}"></script>
<script src="{{ asset('assets/vendors/imagesloaded/imagesloaded.min.js') }}"></script>
<script src="{{ asset('assets/vendors/isotope/isotope.js') }}"></script>
<script src="{{ asset('assets/vendors/countdown/countdown.min.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-circleType/jquery.circleType.js') }}"></script>
<script src="{{ asset('assets/vendors/jquery-lettering/jquery.lettering.min.js') }}"></script>

<!-- Gsap js -->
<script src="{{ asset('assets/vendors/gsap/splittext.min.js') }}"></script>
<script src="{{ asset('assets/vendors/gsap/ScrollTrigger.min.js') }}"></script>
<script src="{{ asset('assets/vendors/gsap/gsap.js') }}"></script>
<script src="{{ asset('assets/js/wallox-gsap.js') }}"></script>

<!-- template js -->
<script src="{{ asset('assets/js/wallox.js') }}"></script>
