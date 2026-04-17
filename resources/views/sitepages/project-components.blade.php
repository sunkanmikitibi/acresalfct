<x-site-layout>
    <!-- ══ SECTION: SUMMARY CAROUSEL ══ -->
    <section class="services-layout7 services-carousel bg-overlay bg-overlay-gray" id="overview">
        <div class="bg-img"><img src="{{ asset('images/backgrounds/7.jpg') }}" alt="backgrounds">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
                    <div class="heading text-center px-xl-5 mb-60">
                        <h2 class="heading-subtitle color-secondary">Project Interventions</h2>
                        <h3 class="heading-title">ACReSAL Project Components</h3>
                        <p class="mt-3">A multisectoral approach to landscape restoration, climate resilience, and
                            institutional strengthening across Northern Nigeria.</p>
                    </div>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
            <div class="row">
                <div class="col-12">
                    <div class="slick-carousel carousel-container"
                        data-slick='{"slidesToShow": 3, "slidesToScroll": 3, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}},{"breakpoint": 575, "settings": {"slidesToShow": 1}}]}'>
                        <!-- service item #1 -->
                        <div class="service-item">
                            <div class="service-body">
                                <h4 class="service-title">
                                    <a href="{{ route('component-a') }}">Component A: Dryland Management</a>
                                </h4>
                                <p class="service-desc">
                                    Restoring and Enriching the FCT Forest Plantations Through Agro-Climatic Resilience.
                                <ul>
                                    <li>Strategic watershed planning</li>
                                    <li>Landscape investments</li>
                                    <li>Special ecosystems</li>
                                </ul>
                                </p>
                            </div><!-- /.service-body -->
                            <div class="service-img">
                                <div class="bg-img"><img src="{{ asset('images/services/26.jpg') }}" alt="img">
                                </div>
                                <div class="service-overlay"></div>
                                <a href="{{ route('component-a') }}"
                                    class="btn btn-secondary btn-block justify-content-between scroll-trigger">
                                    <span>Explore Details</span> <i class="icon-arrow-right-up"></i>
                                </a>
                            </div><!-- /.service-img -->
                        </div><!-- /.service-item -->
                        <!-- service item #2 -->
                        <div class="service-item">
                            <div class="service-body">
                                <h4 class="service-title">
                                    <a href="{{ route('component-b') }}">Component B: Resilience</a>
                                </h4>
                                <p class="service-desc">
                                    Building sustainable futures through agro-climatic resilience, mechanization, and
                                    community-led restoration projects across the FCT
                                <ul>
                                    <li>Community strengthening</li>
                                    <li>Community investments</li>
                                    <li>Knowledge & innovation</li>
                                </ul>
                                </p>
                            </div><!-- /.service-body -->
                            <div class="service-img">
                                <div class="bg-img"><img src="{{ asset('images/services/28.jpg') }}" alt="img">
                                </div>
                                <div class="service-overlay"></div>
                                <a href="{{ route('component-b') }}"
                                    class="btn btn-secondary btn-block justify-content-between scroll-trigger">
                                    <span>Explore Details</span> <i class="icon-arrow-right-up"></i>
                                </a>
                            </div><!-- /.service-img -->
                        </div><!-- /.service-item -->
                        <!-- service item #3 -->
                        <div class="service-item">
                            <div class="service-body">
                                <h4 class="service-title">
                                    <a href="{{ route('component-c') }}">Component C: Institutional Capacity &
                                        Coordination</a>
                                </h4>
                                <p class="service-desc">
                                    Improving the enabling institutional and policy foundation for integrated landscape
                                    management.
                                <ul>
                                    <li>Policy strengthening</li>
                                    <li>Project management</li>
                                    <li>Tech & Innovation</li>
                                </ul>
                                </p>
                            </div><!-- /.service-body -->
                            <div class="service-img">
                                <div class="bg-img"><img src="{{ asset('images/newpix.jpeg') }}" alt="img">
                                </div>
                                <div class="service-overlay"></div>
                                <a href="{{ route('component-c') }}"
                                    class="btn btn-secondary btn-block justify-content-between scroll-trigger">
                                    <span>Explore Details</span> <i class="icon-arrow-right-up"></i>
                                </a>
                            </div><!-- /.service-img -->
                        </div><!-- /.service-item -->
                    </div><!-- /.carousel -->
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
        <div class="section-bg bg-white"></div>
    </section>


</x-site-layout>
