    <section class="contact-layout4 section-with-space-start py-0 bg-overlay bg-overlay-primary-200-gradient">
        <div class="bg-img"><img src="{{ asset('images/backgrounds/2.jpg') }}" alt="backgrounds"></div>
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-12 col-lg-7">
                    <div class="contact-panel p-0">
                        <div class="contact-panel-header">
                            <h4 class="contact-panel-title mb-0">Request Pickup</h4>
                        </div><!-- /.contact-panel-header -->
                        <form class="contact-panel-form" method="post" action="php/contact.php" id="contactForm">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="service">Enquiry Type</label>
                                        <select id="service" class="form-control">
                                            <option value="Waste And Recycling Services">Waste And Recycling
                                                Services</option>
                                            <option value="Waste And Industrial Services">Waste And Industrial
                                                Services</option>
                                            <option value="Institutional Collection Services">Institutional
                                                Collection Services</option>
                                            <option value="Commercial Liquid And Special Waste Services">
                                                Commercial Liquid And Special Waste
                                                Services</option>
                                            <option value="Roll Off Dumpster Rental Services">Roll Off Dumpster
                                                Rental Services</option>
                                            <option value="Industrial Cleaning And Sanitizing Services">
                                                Industrial Cleaning And Sanitizing
                                                Services</option>
                                        </select>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="industry">Industry</label>
                                        <select class="form-control" id="industry">
                                            <option value="Manufacturing Facilities">Manufacturing Facilities
                                            </option>
                                            <option value="Educational Facilities">Educational Facilities
                                            </option>
                                            <option value="Medical And Pharmaceutical">Medical And Pharmaceutical
                                            </option>
                                            <option value="Construction And Demolition">Construction And
                                                Demolition</option>
                                            <option value="Hospitality And Events">Hospitality And Events
                                            </option>
                                            <option value="Retail Waste Management">Retail Waste Management
                                            </option>
                                        </select>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="container-size">Container Size</label>
                                        <select class="form-control" id="container-size">
                                            <option value="32 Gallon Container">32 Gallon Container</option>
                                            <option value="64 Gallon Container">64 Gallon Container</option>
                                            <option value="15 Gallon Trash Bin">15 Gallon Trash Bin</option>
                                            <option value="20 Gallon Trash Bin">20 Gallon Trash Bin</option>
                                            <option value="35 Gallon Trash Bin">35 Gallon Trash Bin</option>
                                            <option value="10 Yard Dumpster">10 Yard Dumpster</option>
                                            <option value="15 Yard Dumpster">15 Yard Dumpster</option>
                                        </select>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="container-quantity">Quantity Of Containers</label>
                                        <select class="form-control" id="container-quantity">
                                            <option value="2">2 Containers</option>
                                            <option value="3">3 Containers</option>
                                            <option value="5">5 Containers</option>
                                            <option value="5">5 Containers</option>
                                            <option value="+5">5+ Containers</option>
                                            <option value="+10">10+ Containers</option>
                                        </select>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label class="mb-10">Collection Frequency</label>
                                        <div class="d-flex flex-wrap checkbox-controls">
                                            <div class="custom-control custom-checkbox mb-20">
                                                <input type="radio" class="custom-control-input" name="collection"
                                                    id="collection1">
                                                <label class="custom-control-label" for="collection1">Once Per
                                                    Week</label>
                                            </div>
                                            <div class="custom-control custom-checkbox mb-20">
                                                <input type="radio" class="custom-control-input" name="collection"
                                                    id="collection2" checked>
                                                <label class="custom-control-label" for="collection2">Twice Per
                                                    Week</label>
                                            </div>
                                            <div class="custom-control custom-checkbox mb-20">
                                                <input type="radio" class="custom-control-input" name="collection"
                                                    id="collection3">
                                                <label class="custom-control-label" for="collection3">Thrice
                                                    Per Week</label>
                                            </div>
                                        </div><!-- /.checkbox-controls -->
                                    </div>
                                </div><!-- /.col-lg-12 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="contact-name">First Name</label>
                                        <input type="text" class="form-control" placeholder="Mahmoud"
                                            id="contact-name" name="contact-name" required>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="contact-lastName">Last Name</label>
                                        <input type="text" class="form-control" placeholder="Baghagho"
                                            id="contact-lastName" name="contact-lastName">
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="contact-email">Email Address</label>
                                        <input type="email" class="form-control" placeholder="Wastia@7oroof.com"
                                            id="contact-email" name="contact-email" required>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="contact-Phone">Phone</label>
                                        <input type="text" class="form-control" placeholder="Phone Number"
                                            id="contact-Phone" name="contact-phone" required>
                                    </div>
                                </div><!-- /.col-sm-6 -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-200 btn-block btn-xhight mt-10">
                                        <span>Submit Request</span> <i class="icon-arrow-right-up"></i>
                                    </button>
                                    <div class="contact-result"></div>
                                </div><!-- /.col-12 -->
                            </div><!-- /.row -->
                        </form><!-- /.contact-panel-form -->
                    </div><!-- /.contact-panel -->
                </div><!-- /.col-lg-7 -->
                <div class="col-sm-12 col-md-12 col-lg-5 d-flex flex-column align-items-end">
                    <div
                        class="fancybox-area fancybox-layout1 fancybox-light bg-overlay bg-overlay-secondary-gradient">
                        <div class="bg-img"><img src="{{ asset('images/banners/11.jpg') }}" alt="backgrounds"></div>
                        <div class="heading heading-light mb-150">
                            <h3 class="heading-title">Wastia Provide Safe, Trusted And Reliable Waste Collection!
                            </h3>
                            <p class="heading-desc fw-bold">We offer customers reliable and regular collection of
                                trash and
                                materials, on a
                                scheduled or call basis, with a safe and unique level of service for family.
                            </p>
                            <a href="contact-us.html" class="btn btn-white-style2 btn-xl mt-30">
                                <span> Get Started Now </span>
                                <i class="icon-arrow-right-up rotate-right-45"></i>
                            </a>
                        </div><!-- /heading -->
                        <!-- fancybox item #1 -->
                        <div class="fancybox-item d-flex">
                            <div class="fancybox-icon">
                                <i class="icon-trash-bin-1"></i>
                            </div><!-- /.fancybox-icon -->
                            <div class="fancybox-body">
                                <h4 class="fancybox-title">Great Service & Low Cost </h4>
                                <p class="fancybox-desc">If your business is looking for reliable, cost effective
                                    general waste
                                    collection then you should cgoose us now! </p>
                            </div><!-- /.fancybox-body -->
                        </div><!-- /.fancybox-item -->
                        <!-- fancybox item #2 -->
                        <div class="fancybox-item d-flex">
                            <div class="fancybox-icon">
                                <i class="icon-trash-7"></i>
                            </div><!-- /.fancybox-icon -->
                            <div class="fancybox-body">
                                <h4 class="fancybox-title">Carbon Trust Certified </h4>
                                <p class="fancybox-desc">We will work with you to treat trash in the best
                                    possible way for
                                    environment and to save our beloved planet.
                                </p>
                            </div><!-- /.fancybox-body -->
                        </div><!-- /.fancybox-item -->
                    </div><!-- /.fancybox-area -->
                </div><!-- /.col-lg-5 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.contact-layout 4 -->
