<x-site-layout>

    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/page-titles/3.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">Our Team</h1>
                    <p class="pagetitle-desc">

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
                            <li class="breadcrumb-item active" aria-current="page">Team</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ========================
      Leadership Section (Project Coordinator)
    =========================== -->
    @foreach ($leadership as $leader)
        <section class="about-layout1 pb-60">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-12 col-lg-5">
                        <div class="about-img member_image leadership-image mb-40">
                            @if ($leader->image_path)
                                <img src="{{ Storage::url($leader->image_path) }}" alt="{{ $leader->name }}"
                                    class="w-100 rounded-xl shadow-lg border border-zinc-100">
                            @else
                                <img src="{{ asset('images/team/1.jpg') }}" alt="{{ $leader->name }}"
                                    class="w-100 rounded-xl shadow-lg border border-zinc-100">
                            @endif
                        </div>
                    </div><!-- /.col-lg-5 -->
                    <div class="col-sm-12 col-md-12 col-lg-7">
                        <div class="about-text pl-lg-50">
                            <div class="heading-layout2">
                                <h2 class="heading-subtitle text-primary">Leadership Spotlight</h2>
                                <h3 class="heading-title mb-20">{{ Str::limit($leader->name, 15, '...') }}</h3>
                            </div>
                            <h4 class="text-zinc-500 font-weight-bold mb-30">{{ $leader->role }}</h4>
                            <p class="color-primary-200 mb-30 leading-relaxed font-italic">
                                {{ Str::limit($leader->bio, 200, '...') }}

                            </p>

                            <div class="mt-30">
                                <a href="{{ route('team.show', $leader->id) }}" class="btn btn-primary btn-link">
                                    <span>View Profile</span>
                                    <i class="icon-arrow-right"></i>
                                </a>
                            </div>

                            <div class="d-flex align-items-center mt-40">
                                @if ($leader->facebook_url || $leader->twitter_url || $leader->linkedin_url)
                                    <ul class="social-icons list-unstyled mb-0 d-flex gap-3">
                                        @if ($leader->facebook_url)
                                            <li><a href="{{ $leader->facebook_url }}"
                                                    class="text-primary hover:text-primary-dark"><i
                                                        class="fab fa-facebook-f"></i></a></li>
                                        @endif
                                        @if ($leader->twitter_url)
                                            <li><a href="{{ $leader->twitter_url }}"
                                                    class="text-primary hover:text-primary-dark"><i
                                                        class="fab fa-twitter"></i></a></li>
                                        @endif
                                        @if ($leader->linkedin_url)
                                            <li><a href="{{ $leader->linkedin_url }}"
                                                    class="text-primary hover:text-primary-dark"><i
                                                        class="fab fa-linkedin-in"></i></a></li>
                                        @endif
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div><!-- /.col-lg-7 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>
    @endforeach

    <!-- ======================
     Team Grid
    ========================= -->


    <section class="team-layout2 text-center pt-0 pb-30">
        <div class="container">
            <div class="row">
                <!-- Member #1 -->
                @foreach ($members as $member)
                    <div class="col-sm-6 col-md-6 col-lg-3">
                        <div class="member">
                            <div class="member-img">
                                @if ($member->image_path)
                                    <img src="{{ Storage::url($member->image_path) }}"
                                        style="height: 300px; width: 100%;" alt="member img">
                                @else
                                    <img src="{{ asset('images/team/1.jpg') }}" alt="member img">
                                @endif
                                <ul class="social-icons justify-content-center list-unstyled">
                                    <li><a href="#"><i class="social-icon icon-facebook"></i></a></li>
                                    <li><a href="#"><i class="social-icon icon-twitter"></i></a></li>
                                    <li><a href="#"><i class="social-icon icon-linkedin"></i></a></li>
                                </ul>
                            </div><!-- /.member-img -->
                            <div class="member-info">
                                <h5 class="member-name">
                                    <h4 class="mb-3 text-lg font-bold">{{ Str::limit($member->name, 15, '...') }}</h4>
                                </h5>
                                <p class="member-title">{{ $member->role }}</p>
                            </div><!-- /.member-info -->
                        </div><!-- /.member -->
                    </div><!-- /.col-lg-3 -->
                    <!-- Member #2 -->
                @endforeach


            </div> <!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.Team layout 2  -->




</x-site-layout>
