<footer class="footer-area">
    <div class="footer-widget-area">
        <div class="container-fluid">
            <div class="row">
                <!-- ABOUT -->
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 mb-4">
                    <div class="single-widget about-widget">
                        <a href="{{ url('/') }}" class="footer-brand-logo mb-25">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="footer-logo">
                        </a>

                        <p class="address-text">
                            House 24, Road 17 <br>
                            Banani, Dhaka
                        </p>

                        <div class="block-content mb-30">
                            <p class="contact">📞 +123 2587 4521</p>
                            <p class="contact">✉ support@fashionwave.com</p>
                        </div>

                        <ul class="social-media">
                            <li><a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                            <li><a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>

                <!-- LINKS -->
                <div class="col-xl-6 col-lg-8 col-md-8 col-sm-6 mb-4">
                    <div class="row">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <h3 class="widget-title">Categories</h3>
                            <ul class="widget-menu">
                                <li><a href="#">Health</a></li>
                                <li><a href="#">Women Fashion</a></li>
                                <li><a href="#">Men Fashion</a></li>
                                <li><a href="#">Electronics</a></li>
                            </ul>
                        </div>

                        <div class="col-md-4 col-sm-6 mb-3">
                            <h3 class="widget-title">Brands</h3>
                            <ul class="widget-menu">
                                <li><a href="#">Circle</a></li>
                                <li><a href="#">CodeLab</a></li>
                                <li><a href="#">HEXLAB</a></li>
                                <li><a href="#">Kanba</a></li>
                            </ul>
                        </div>

                        <div class="col-md-4 col-sm-6 mb-3">
                            <h3 class="widget-title">Quick Links</h3>
                            <ul class="widget-menu">
                                <li><a href="#">FAQ</a></li>
                                <li><a href="#">Terms</a></li>
                                <li><a href="#">Privacy</a></li>
                                <li><a href="#">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- NEWSLETTER -->
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <h3 class="widget-title">Newsletter</h3>
                    <p class="newsletter-text">
                        Get product updates & offers.
                    </p>

                    <form method="POST">
                        @csrf
                        <div class="newsletter-form">
                            <input type="email" placeholder="Your email" required>
                            <button type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM -->
    <div class="footer-bottom">
        <div class="container text-center">
            © {{ date('Y') }} . All rights reserved.
        </div>
    </div>
</footer>
