<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/page-titles/3.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">Contact Us</h1>
                    <p class="pagetitle-desc">
                        We’d love to hear from you! Whether you have questions about our project, want to get involved,
                        or just want to say hello, feel free to reach out.
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center">
                        <a href="{{ route('home') }}" class="btn btn-white-style2 mb-10 mx-3">
                            <i class="icon-arrow-right"></i>
                            <span>Home</span>
                        </a>
                    </div>
                    <nav>
                        <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->
    <!-- ========================
       Contact Section
    =========================== -->
    <section class="contact-layout1 pt-60 pb-60">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="contact-info mb-40">
                        <h3 class="contact-title">Get in Touch</h3>
                        <p class="contact-desc mb-30">Have questions or want to learn more about our project? Reach out
                            to us using the contact information below or send us a message through the form.</p>
                        <ul class="contact-list list-unstyled mb-0">
                            <li>
                                <p>
                                    FCT ACReSAL Project Office
                                </p>

                                <i class="icon-map-pin"></i>No 5 Aliyu Mustapha Street <br />Off 2nd Avenue Gwarinpa FHA
                                Abuja
                            </li>
                            <li><i class="icon-phone"></i> <strong>+234 9072682998 </strong> <br />
                                <i class="icon-phone"></i> <strong>+234 8101439858</strong>
                            </li>
                            <li><i class="icon-envelope"></i>
                                <a href="mailto:info@acresalfcta.org.ng">info@acresalfcta.org.ng</a>
                            </li>
                        </ul>
                    </div>
                </div><!-- /.col-lg-6 -->
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="contact-form mb-40">
                        <h3 class="contact-title">Send Us a Message</h3>
                        <form action="{{ route('contact.submit') }}" method="POST" class="contactForm">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="name" class="form-control" placeholder="Your Name"
                                    required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="Your Email"
                                    required>
                            </div>
                            <div class="form-group">
                                <textarea name="message" class="form-control" placeholder="Your Message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.contact-layout1 -->
</x-site-layout>
