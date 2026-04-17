<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/560.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">The Federal Capital Territory (FCT)</h1>
                    <p class="pagetitle-desc">Abuja, Nigeria’s capital city was created in 1976 from parts of the North
                        Central states. The Federal Capital Territory (FCT) is administered by the Federal Capital
                        Territory Administration (FCTA).
                    </p>
                    <nav>
                        <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">FCT Overview</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ========================
      History Section
    =========================== -->
    <section class="about-layout1 pb-130 pt-130">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="about-img position-relative mb-40">
                        <img src="{{ asset('images/abuja.jpg') }}" alt="FCT History"
                            class="w-100 rounded-xl shadow-lg border border-zinc-100">
                        <div class="about-banner experience-badge d-flex flex-column justify-content-center px-4 py-3"
                            style="position: absolute; bottom: -20px; left: -20px; background: white; border-bottom: 4px solid var(--color-primary); box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 8px;">
                            <span class="experience-years text-primary font-weight-bold"
                                style="font-size: 2.5rem; line-height: 1;">1976</span>
                            <span class="experience-text text-sm font-weight-bold uppercase tracking-wider"
                                style="color: var(--color-primary-200);">Year of Creation</span>
                        </div>
                    </div>
                </div><!-- /.col-lg-6 -->
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="about-text pl-lg-50">
                        <div class="heading-layout2 mb-30">
                            <h2 class="heading-subtitle text-primary">Our Journey</h2>
                            <h3 class="heading-title mb-20 text-4xl font-bold">History of the Federal Capital Territory
                            </h3>
                        </div>
                        <p class="mb-30 leading-relaxed text-zinc-600 text-lg">
                            The Federal Capital Territory was created upon the promulgation of decree number 6 of 1976.
                            It came into existence due to a need to find a replacement for the capital city of Lagos,
                            which had become congested and had little space for expansion.
                        </p>
                        <p class="mb-30 leading-relaxed text-zinc-600">
                            The area chosen for the new capital was principally home to the indigenous tribes of
                            <strong>Gbagyi, Ganagana, Igbiras, Gede, Bassa, Gwandara and Nupe</strong> tribes with a
                            high concentration of Muslims and Christians and high degree of neutrality from other ethnic
                            groups from other parts of the country.
                        </p>
                        <div class="stats-box d-flex align-items-center mt-40 p-20 bg-gray rounded-lg">
                            <div class="stats-icon mr-20 bg-primary-transparent rounded-circle d-flex align-v-h"
                                style="width: 60px; height: 60px;">
                                <i class="fas fa-users text-primary text-xl"></i>
                            </div>
                            <div>
                                <h4 class="text-2xl font-bold mb-0 text-primary">2 Million+</h4>
                                <p class="mb-0 text-sm text-zinc-500 font-bold uppercase">Estimated Population</p>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>

    <!-- ========================
      Geography & Administration
    =========================== -->
    <section class="geography-section pt-130 pb-100 bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="heading-layout2 mb-40">
                        <h2 class="heading-subtitle text-primary">Location & Layout</h2>
                        <h3 class="heading-title text-4xl font-bold">Geography of the FCT</h3>
                        <p class="heading-desc mt-20 text-zinc-500">
                            Geographically located at the center of Nigeria, the FCT occupies a landmass of
                            approximately 7,315 km². The weather is relatively mild, characterized by the tropical wet
                            and dry climate.
                        </p>
                    </div>
                    <div class="features-list-layout1 mb-40">
                        <ul class="list-unstyled mb-0">
                            <li class="feature-item d-flex align-items-center mb-20">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <h4 class="feature-title mb-0">6 Area Councils</h4>
                            </li>
                            <li class="feature-item d-flex align-items-center mb-20">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <h4 class="feature-title mb-0">62 Wards</h4>
                            </li>
                            <li class="feature-item d-flex align-items-center mb-20">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-check text-primary"></i>
                                </div>
                                <h4 class="feature-title mb-0">17 Graded Chiefdoms</h4>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="row">
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Abaji</h5>
                            </div>
                        </div>
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Abuja Municipal</h5>
                            </div>
                        </div>
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Bwari</h5>
                            </div>
                        </div>
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Gwagwalada</h5>
                            </div>
                        </div>
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Kuje</h5>
                            </div>
                        </div>
                        <div class="col-6 mb-30">
                            <div
                                class="card p-30 text-center border-0 shadow-sm rounded-lg hover:shadow-lg transition-all">
                                <h5 class="font-bold text-primary mb-0">Kwali</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================
      Land Administration
    =========================== -->
    <section class="land-admin-section pt-130 pb-130 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="about-text pr-lg-50">
                        <div class="heading-layout2 mb-30">
                            <h2 class="heading-subtitle text-primary">Governance & Policy</h2>
                            <h3 class="heading-title mb-20 text-4xl font-bold">Land Administration</h3>
                        </div>
                        <p class="mb-30 leading-relaxed text-zinc-600 text-lg">
                            Decree 6 of 1976 gave the federal government rights over land within the Territory and
                            produced a detailed plan referred to as the <strong>Abuja Master Plan</strong> in February
                            1979 to provide the guide for implementation of all developmental activities.
                        </p>
                        <div class="video-banner-layout2 position-relative">
                            <img src="{{ asset('images/zuma.jpg') }}" alt="Land Admin"
                                class="w-100 rounded-xl shadow-lg">
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6">
                    <div class="about-img position-relative">
                        <div class="p-50 bg-gray rounded-xl border border-zinc-100 shadow-sm">
                            <h4 class="text-2xl font-bold mb-20 text-dark">Abuja Master Plan (1979)</h4>
                            <p class="text-zinc-600 mb-0 leading-relaxed">
                                The masterplan remains the foundational blueprint for the city's growth, ensuring a
                                structured approach to urban development, environmental conservation, and social
                                infrastructure.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================
      Agriculture Section
    =========================== -->
    <section class="agriculture-layout pt-130 pb-130 bg-gray">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-6 order-lg-2">
                    <div class="about-text pl-lg-50">
                        <div class="heading-layout2 mb-30">
                            <h2 class="heading-subtitle text-primary">Natural Resources</h2>
                            <h3 class="heading-title mb-20 text-4xl font-bold">Agriculture & Economic Potential</h3>
                        </div>
                        <p class="mb-30 leading-relaxed text-zinc-600">
                            The masterplan made provisions for extensive farming both under rain fed and irrigation in
                            consonance with the agro-ecological situation of the Territory. The abundant farmland is
                            fertile and sustains production of major crops and livestock in which the FCT has
                            comparative advantage.
                        </p>
                        <ul class="features-list-layout1 list-unstyled mb-40">
                            <li class="feature-item d-flex align-items-center mb-15">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-seedling text-primary"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-dark">274,000 ha:</span> Earmarked for Agricultural
                                    development.
                                </div>
                            </li>
                            <li class="feature-item d-flex align-items-center mb-15">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-tree text-primary"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-dark">270,000 ha:</span> Set aside for Forest Reserves.
                                </div>
                            </li>
                            <li class="feature-item d-flex align-items-center mb-15">
                                <div class="feature-icon bg-primary-transparent rounded-circle mr-15">
                                    <i class="fas fa-water text-primary"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-dark">60,000 ha:</span> Dedicated to Natural Resources
                                    (Rivers and Hills).
                                </div>
                            </li>
                        </ul>
                        <p class="mb-30 leading-relaxed text-zinc-600 font-italic border-left border-primary pl-20">
                            "The abundant farmland is fertile and sustains production of major crops and livestock,
                            providing a comparative advantage for the FCT."
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-6 order-lg-1">
                    <div class="about-img position-relative">
                        <img src="{{ asset('images/abuja.jpg') }}" alt="FCT Agriculture"
                            class="w-100 rounded-xl shadow-lg">
                        <div class="about-banner experience-badge px-30 py-20 bg-white shadow-lg rounded-lg"
                            style="position: absolute; bottom: -30px; left: -30px;">
                            <h2 class="counter-number text-primary mb-0"><span class="counter">274</span>K</h2>
                            <h3 class="statistics-title text-sm uppercase font-bold tracking-wider">Hectares for
                                Agriculture</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-newsletter-section />

</x-site-layout>
