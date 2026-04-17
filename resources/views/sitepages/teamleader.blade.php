<x-site-layout>

    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="{{ asset('images/page-titles/3.jpg') }}" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">{{ $teamMember->name }}</h1>
                    <p class="pagetitle-desc">
                        {{ $teamMember->role }}
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center">
                        <a href="{{ route('acresal-team') }}" class="btn btn-white-style2 mb-10 mx-3">
                            <i class="icon-arrow-right"></i>
                            <span>Back to Team</span>
                        </a>
                    </div>
                    <nav>
                        <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('acresal-team') }}">Team</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ Str::limit($teamMember->name, 20) }}</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ========================
       Team Member Detail
    =========================== -->
    <section class="about-layout1 pb-60">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-5">
                    <div class="about-img member_image mb-40">
                        @if ($teamMember->image_path)
                            <img src="{{ Storage::url($teamMember->image_path) }}" alt="{{ $teamMember->name }}"
                                class="w-100 rounded-xl shadow-lg border border-zinc-100">
                        @else
                            <img src="{{ asset('images/team/1.jpg') }}" alt="{{ $teamMember->name }}"
                                class="w-100 rounded-xl shadow-lg border border-zinc-100">
                        @endif
                    </div>
                </div><!-- /.col-lg-5 -->
                <div class="col-sm-12 col-md-12 col-lg-7">
                    <div class="about-text pl-lg-50">
                        <div class="heading-layout2">
                            <h2 class="heading-subtitle text-primary">Team Member Profile</h2>
                            <h3 class="heading-title mb-20">{{ $teamMember->name }}</h3>
                        </div>
                        <h4 class="text-zinc-500 font-weight-bold mb-30">{{ $teamMember->role }}</h4>
                        <p class="color-primary-200 mb-30 leading-relaxed font-italic">
                            {!! nl2br(e($teamMember->bio)) !!}
                        </p>

                        <div class="mt-30">
                            <a href="{{ route('acresal-team') }}" class="btn btn-primary btn-link">
                                <span>Back to Team</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                        </div>

                        <div class="d-flex align-items-center mt-40">
                            @if ($teamMember->facebook_url || $teamMember->twitter_url || $teamMember->linkedin_url)
                                <ul class="social-icons list-unstyled mb-0 d-flex gap-3">
                                    @if ($teamMember->facebook_url)
                                        <li><a href="{{ $teamMember->facebook_url }}"
                                                class="text-primary hover:text-primary-dark"><i
                                                    class="fab fa-facebook-f"></i></a></li>
                                    @endif
                                    @if ($teamMember->twitter_url)
                                        <li><a href="{{ $teamMember->twitter_url }}"
                                                class="text-primary hover:text-primary-dark"><i
                                                    class="fab fa-twitter"></i></a></li>
                                    @endif
                                    @if ($teamMember->linkedin_url)
                                        <li><a href="{{ $teamMember->linkedin_url }}"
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




</x-site-layout>
