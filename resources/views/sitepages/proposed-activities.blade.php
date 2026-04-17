<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/560.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading"> Expression of Interest</h1>
                    <p class="pagetitle-desc">Our strategic initiatives are designed to foster environmental resilience
                        and sustainable community development across the Federal Capital Territory.
                    </p>
                    <nav>
                        <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Proposed Activities</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    {{-- ========================
       Coming Soon Section
    =========================== --}}
    <section class="coming-soon-section" style="padding: 120px 0; background:#f8f9fa;">
        <div class="container">
            <div class="row align-items-center justify-content-center gy-5">
                <div class="col-12 col-lg-8 text-center">
                    <div style="margin-bottom:2rem;">
                        <div
                            style="display:inline-block; padding:12px 24px; background:rgba(13, 74, 58, 0.1); 
                                    border-radius:50px; margin-bottom:1.5rem;">
                            <span
                                style="color:#0d4a3a; font-size:0.85rem; font-weight:600; letter-spacing:1px; 
                                         text-transform:uppercase;">Coming
                                Soon</span>
                        </div>
                        <h2
                            style="font-size:2.5rem; font-weight:800; color:#1a3636; line-height:1.2; 
                                   margin-bottom:1rem; margin-top:1rem;">
                            Expression of Interest Portal
                        </h2>
                        <p
                            style="font-size:1.1rem; color:#555555; line-height:1.8; max-width:600px; 
                                  margin:0 auto 2rem; opacity:0.85;">
                            We are currently developing our Expression of Interest portal where you can submit your
                            proposals
                            and participate in our strategic initiatives for environmental resilience and sustainable
                            community development.
                        </p>
                    </div>

                    {{-- Countdown or notification section --}}
                    <div
                        style="background:white; padding:2.5rem; border-radius:12px; 
                                box-shadow:0 4px 15px rgba(0,0,0,0.08); margin-bottom:2rem;">
                        <div class="row g-4">
                            <div class="col-sm-6 col-md-4">
                                <div>
                                    <i class="fas fa-hourglass-end"
                                        style="font-size:2rem; color:#0d4a3a; margin-bottom:0.75rem;"></i>
                                    <h4 style="font-weight:700; color:#1a3636; margin-bottom:0.5rem;">Launching Soon
                                    </h4>
                                    <p style="color:#888; font-size:0.9rem;">Check back regularly for updates</p>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div>
                                    <i class="fas fa-bell"
                                        style="font-size:2rem; color:#0d4a3a; margin-bottom:0.75rem;"></i>
                                    <h4 style="font-weight:700; color:#1a3636; margin-bottom:0.5rem;">Stay Notified</h4>
                                    <p style="color:#888; font-size:0.9rem;">Subscribe to get instant updates</p>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div>
                                    <i class="fas fa-envelope"
                                        style="font-size:2rem; color:#0d4a3a; margin-bottom:0.75rem;"></i>
                                    <h4 style="font-weight:700; color:#1a3636; margin-bottom:0.5rem;">Get In Touch</h4>
                                    <p style="color:#888; font-size:0.9rem;">Contact us for more information</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CTA Buttons --}}
                    <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                        <a href="{{ route('newsletter.subscribe') }}"
                            style="display:inline-block; padding:12px 32px; background:#0d4a3a; 
                                  color:white; border-radius:6px; text-decoration:none; 
                                  font-weight:600; transition:all 0.3s ease;
                                  border:2px solid #0d4a3a; cursor:pointer;"
                            onmouseover="this.style.background='#1a7a5e'" onmouseout="this.style.background='#0d4a3a'">
                            Subscribe to Newsletter
                        </a>
                        <a href="{{ route('home') }}"
                            style="display:inline-block; padding:12px 32px; background:white; 
                                  color:#0d4a3a; border-radius:6px; text-decoration:none; 
                                  font-weight:600; transition:all 0.3s ease;
                                  border:2px solid #0d4a3a; cursor:pointer;"
                            onmouseover="this.style.background:'#f0f0f0'" onmouseout="this.style.background='white'">
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /.coming-soon-section -->

    <x-newsletter-section />

</x-site-layout>
