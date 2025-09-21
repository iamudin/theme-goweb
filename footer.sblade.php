
            <!-- Contact Section Start -->
            <section id="contact">
                <div class="container">
                    <div class="section-header">
                        <h3> <i class="fa fa-phone"></i> Hubungi Kami</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="contact-col-1">
                                <div class="contact-detail">
                                    <div class="contact-hours">
                                        <h4>Jam Pelayanan</h4>
                                        <p>Senin - Jum'at : 08:00 - 16:00 WIB</p>
                                    </div>

                                    <div class="contact-info">
                                        <h4>Kontak</h4>
                                        <p>Jl. Utama Desa Tameran, Kec. Bengkalis, Kab. Bengkalis</p>
                                        <p><a href="tel:+1-234-567-8900">0766-098787</a></p>
                                        <p><a href="mailto:info@example.com">admin@tameran.desa.id</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="contact-col-2">
                                <div class="contact-form">
                                    <form>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <input type="text" class="form-control" placeholder="Your Name" required="required" />
                                            </div>
                                            <div class="form-group col-md-6">
                                                <input type="email" class="form-control" placeholder="Your Email" required="required" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Subject" required="required" />
                                        </div>
                                        <div class="form-group">
                                            <textarea class="form-control" rows="5" placeholder="Message" required="required" ></textarea>
                                        </div>
                                        <div><button type="submit">Send Message</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            {{ polling_form('menurut') }}
                        </div>
                    </div>
                </div>
            </section>
            <!-- Contact end -->

            <!-- Support Section Start -->
            <section id="support">
                <div class="container">
                    <h1>
                        Need Reservations? Call Us 24/7 at +1-234-567-8900
                    </h1>
                </div>
            </section>

            <!-- Footer Start -->
            <footer id="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="copyright">
                                <center><img src="{{ get_option('icon') }}" height="70" alt=""></center>
                                <br>
                                <p>&copy; Copyright <a href="">{{ get_option('nama') }}</a></p>

                            </div>
                        </div>
                        <div class="col-sm-6">
                            <form class="form-inline">
                                <label>Get Latest Food Information</label>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Enter Your Email">
                                </div>
                                <button type="submit" class="btn">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- Footer end -->

            <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

        </main>

        <!-- JavaScript Libraries -->
        <script src="{{ template_asset() }}/vendor/jquery/jquery.min.js"></script>
        <script src="{{ template_asset() }}/vendor/jquery/jquery-migrate.min.js"></script>
        <script src="{{ template_asset() }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="{{ template_asset() }}/vendor/easing/easing.min.js"></script>
        <script src="{{ template_asset() }}/vendor/stickyjs/sticky.js"></script>
        <script src="{{ template_asset() }}/vendor/superfish/hoverIntent.js"></script>
        <script src="{{ template_asset() }}/vendor/superfish/superfish.min.js"></script>
        <script src="{{ template_asset() }}/vendor/owlcarousel/owl.carousel.min.js"></script>
        <script src="{{ template_asset() }}/vendor/tempusdominus/js/moment.min.js"></script>
        <script src="{{ template_asset() }}/vendor/tempusdominus/js/moment-timezone.min.js"></script>
        <script src="{{ template_asset() }}/vendor/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

        <!-- Main Javascript File -->
        <script src="{{ template_asset() }}/js/main.js"></script>

    </body>
</html>
