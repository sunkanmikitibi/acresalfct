{{-- ========================
      Newsletter Subscription Section
    =========================== --}}
<section class="newsletter-section"
    style="background: linear-gradient(135deg, #0d4a3a 0%, #1a7a5e 50%, #2ba888 100%);
                padding: 80px 0; position: relative; overflow: hidden;">

    {{-- Decorative background shapes --}}
    <div
        style="position:absolute; top:-60px; right:-60px; width:250px; height:250px;
                border-radius:50%; background:rgba(255,255,255,.05); pointer-events:none;">
    </div>
    <div
        style="position:absolute; bottom:-80px; left:-40px; width:320px; height:320px;
                border-radius:50%; background:rgba(255,255,255,.04); pointer-events:none;">
    </div>

    <div class="container" style="position:relative; z-index:1;">
        <div class="row align-items-center justify-content-center gy-4">

            {{-- Left: Text --}}
            <div class="col-12 col-lg-5 text-white">
                <div class="d-flex align-items-center mb-3" style="gap:12px;">
                    <span
                        style="display:inline-flex; align-items:center; justify-content:center;
                                 width:44px; height:44px; background:rgba(255,255,255,.15);
                                 border-radius:50%;">
                        <i class="fas fa-envelope" style="font-size:1.1rem;"></i>
                    </span>
                    <span
                        style="font-size:.85rem; letter-spacing:2px; text-transform:uppercase;
                                 font-weight:600; opacity:.85;">Stay
                        Informed</span>
                </div>
                <h3 style="font-size:2rem; font-weight:800; line-height:1.25; margin-bottom:.75rem;">
                    Subscribe to Our Newsletter
                </h3>
                <p style="opacity:.8; font-size:.95rem; line-height:1.7; max-width:380px;">
                    Get the latest updates on ACReSAL's projects, community initiatives,
                    and climate resilience efforts delivered straight to your inbox.
                </p>
            </div>

            {{-- Right: Form --}}
            <div class="col-12 col-lg-5">
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form"
                    id="newsletterForm">
                    @csrf

                    {{-- Name field --}}
                    <div class="mb-3">
                        <input type="text" name="name" id="newsletter_name" class="form-control newsletter-input"
                            placeholder="Your Full Name" required>
                    </div>

                    {{-- Email + Submit --}}
                    <div class="d-flex gap-2">
                        <input type="email" name="email" id="newsletter_email"
                            class="form-control newsletter-input flex-grow-1" placeholder="Enter your email address"
                            required>
                        <button type="submit" class="btn newsletter-btn">
                            <span>Subscribe</span>
                            <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </div>

                    {{-- Privacy note --}}
                    <p style="font-size:.78rem; color:rgba(255,255,255,.6); margin-top:.75rem; margin-bottom:0;">
                        <i class="fas fa-lock me-1"></i>
                        We respect your privacy. No spam, ever. Unsubscribe at any time.
                    </p>

                    {{-- Flash messages --}}
                    @if (session('newsletter_success'))
                        <div class="alert alert-success mt-3 py-2 px-3" style="font-size:.88rem;">
                            <i class="fas fa-check-circle me-1"></i> {{ session('newsletter_success') }}
                        </div>
                    @endif
                    @if (session('newsletter_error'))
                        <div class="alert alert-danger mt-3 py-2 px-3" style="font-size:.88rem;">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ session('newsletter_error') }}
                        </div>
                    @endif
                </form>
            </div>

        </div>{{-- /.row --}}

        {{-- Stats strip --}}
        <div class="row justify-content-center mt-5 gy-3">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-center"
                    style="gap:2px; border-top:1px solid rgba(255,255,255,.15); padding-top:30px;">

                    @foreach ([['icon' => 'fa-users', 'value' => '2,000+', 'label' => 'Farmers'], ['icon' => 'fa-newspaper', 'value' => 'Monthly', 'label' => 'Updates'], ['icon' => 'fa-globe-africa', 'value' => '6', 'label' => 'Area Council'], ['icon' => 'fa-leaf', 'value' => '100%', 'label' => 'Free to Join']] as $stat)
                        <div class="text-center text-white px-4 py-2">
                            <i class="fas {{ $stat['icon'] }}"
                                style="font-size:1.3rem; opacity:.7; display:block; margin-bottom:6px;"></i>
                            <strong
                                style="font-size:1.4rem; font-weight:800; display:block; line-height:1;">{{ $stat['value'] }}</strong>
                            <span
                                style="font-size:.78rem; opacity:.65; letter-spacing:.5px; text-transform:uppercase;">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>{{-- /.container --}}
</section>{{-- /.newsletter-section --}}
