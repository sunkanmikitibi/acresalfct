    <nav class="navbar navbar-expand-lg bg-white shadow-sm" style="z-index: 1100; position: relative;">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <img src="<?php echo e(asset('images/logo/logo.png')); ?>" width="160" height="50" alt="FCT ACReSAL Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center show" id="mainNavigation"
                style="display: flex !important; visibility: visible !important; height: auto !important; opacity: 1 !important;">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="<?php echo e(route('home')); ?>"
                            class="nav-item-link <?php echo e(request()->is('/') ? 'active' : ''); ?>">Home</a>
                    </li><!-- /.nav-item -->
                    <li class="nav-item"><a href="<?php echo e(route('fct-overview')); ?>"
                            class="nav-item-link <?php echo e(request()->routeIs('fct-overview') ? 'active' : ''); ?>">
                            About FCT</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="#" data-bs-toggle="dropdown"
                            class="dropdown-toggle nav-item-link <?php echo e(request()->routeIs(['acresal-overview', 'acresal-team', 'fct-overview']) ? 'active' : ''); ?>">
                            About us</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item">
                                <a href="<?php echo e(route('acresal-overview')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('acresal-overview') ? 'active' : ''); ?>">
                                    Overview</a>
                            </li><!-- /.nav-item -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('project-development')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('project-development') ? 'active' : ''); ?>">
                                    Project Development Objective</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('project-components')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('proposed-activities') ? 'active' : ''); ?>">
                                    Components</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('acresal-team')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('acresal-team') ? 'active' : ''); ?>">ACReSAL
                                    Team</a>
                            </li><!-- /.nav-item -->

                        </ul><!-- /.dropdown-menu -->
                    </li><!-- /.nav-item -->
                    <!-- /.nav-item -->
                    <li class="nav-item has-dropdown dropdown">
                        <a href="#"
                            class="nav-item-link dropdown-toggle <?php echo e(request()->routeIs(['fct-news', 'fpmu-news', 'state-news', 'news.show']) ? 'active' : ''); ?>"
                            data-bs-toggle="dropdown">News</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item">
                                <a href="<?php echo e(route('fct-news')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('fct-news') ? 'active' : ''); ?>">FCT
                                    News</a>
                            </li><!-- /.nav-item -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('fpmu-news')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('fpmu-news') ? 'active' : ''); ?>">FPMU
                                    News</a>
                            </li><!-- /.nav-item -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('state-news')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('state-news') ? 'active' : ''); ?>">
                                    State
                                    News</a>
                            </li><!-- /.nav-item -->

                        </ul><!-- /.dropdown-menu -->
                    </li><!-- /.nav-item -->


                    <!-- /.nav-item -->
                    <li class="nav-item has-dropdown">
                        <a href="#" data-bs-toggle="dropdown"
                            class="dropdown-toggle nav-item-link <?php echo e(request()->routeIs(['photo-gallery', 'video-gallery']) ? 'active' : ''); ?>">Media
                            Center</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item">
                                <a href="<?php echo e(route('proposed-activities')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('proposed-activities') ? 'active' : ''); ?>">
                                    Adverts</a>
                            </li>

                            <li class="nav-item">
                                <a href="<?php echo e(route('photo-gallery')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('photo-gallery') ? 'active' : ''); ?>">Photo
                                    Gallery</a>
                            </li><!-- /.nav-item -->
                            <li class="nav-item">
                                <a href="<?php echo e(route('video-gallery')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('video-gallery') ? 'active' : ''); ?>">Video
                                    Gallery</a>
                            </li><!-- /.nav-item -->
                        </ul><!-- /.dropdown-menu -->
                    </li>
                    <li class="nav-item has-dropdown dropdown">
                        <a href="#"
                            class="nav-item-link dropdown-toggle <?php echo e(request()->routeIs(['fct-news', 'fpmu-news', 'state-news', 'news.show']) ? 'active' : ''); ?>"
                            data-bs-toggle="dropdown">Components</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item">
                                <a href="<?php echo e(route('component-a')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('component-a') ? 'active' : ''); ?>">Component
                                    A</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('component-b')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('component-b') ? 'active' : ''); ?>">Component
                                    B</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('component-c')); ?>"
                                    class="nav-item-link <?php echo e(request()->routeIs('component-c') ? 'active' : ''); ?>">Component
                                    C</a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo e(route('contact')); ?>"
                            class="nav-item-link <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a>
                    </li><!-- /.nav-item -->



                </ul><!-- /.navbar-nav -->
                <ul class="header-actions d-flex align-items-center position-relative list-unstyled mb-0">
                    <li>
                        <button class="action-btn-search"><i class="icon-search"></i></button>
                    </li>

                </ul>
                <button class="close-mobile-menu d-block d-lg-none"><i class="fas fa-times"></i></button>
            </div><!-- /.navbar-collapse -->
            <div class="contact-area d-none d-xl-flex align-items-center h-100 ml-30">

                <a class="contact-phone d-flex align-items-center" href="tel:00201061245741">
                    <div class="contact-icon"><i class="icon-phone"></i></div>
                    <div>
                        <span class="d-block color-gray">Need assistance?</span>
                        <span class="phone-number d-block">+2349072682998</span>
                    </div>
                </a>
            </div>
        </div><!-- /.container -->
    </nav><!-- /.navabr -->
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/components/navigation.blade.php ENDPATH**/ ?>