<!-- ========================
    Proposed Activities Section
=========================== -->
<section class="activities-section pt-130 pb-100">
    <div class="container">
        <div class="row heading heading-center mb-80">
            <div class="col-12">
                <h2 class="heading-subtitle color-secondary">What We're Doing</h2>
            </div><!-- /.col-12 -->
            <div class="col-sm-12 col-md-12 col-lg-8">
                <h3 class="heading-title">Status/Progress of Project Activities</h3>
                <p class="heading-desc mt-30">Transforming landscapes through strategic initiatives designed to Build
                    climate resilience and restore natural ecosystems across Northern Nigeria.</p>
            </div><!-- /.col-lg-8 -->
        </div><!-- /.row -->

        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-6 mb-50">
                <div class="activity-card">
                    <div class="activity-card-inner">
                        <div class="activity-icon-wrapper">
                            <div class="activity-icon">
                                <i class="icon-leaf"></i>
                            </div>
                            <span class="activity-number">01</span>
                        </div>
                        <div class="activity-content">
                            <h4 class="activity-title">Enrichment planting (32ha) and perimeter fencing of 3 surviving
                                plantations.</h4>
                        </div>
                    </div>
                </div>
            </div><!-- /.col-lg-6 -->

            <div class="col-sm-12 col-md-6 col-lg-6 mb-50">
                <div class="activity-card">
                    <div class="activity-card-inner">
                        <div class="activity-icon-wrapper">
                            <div class="activity-icon">
                                <i class="icon-leaf"></i>
                            </div>
                            <span class="activity-number">02</span>
                        </div>
                        <div class="activity-content">
                            <h4 class="activity-title">Enrichment planting of 200 ha with desirable tree species, at
                                Kuje, and
                                Buga forests.</h4>
                        </div>
                    </div>
                </div>
            </div><!-- /.col-lg-6 -->

            <div class="col-sm-12 col-md-6 col-lg-6 mb-50">
                <div class="activity-card">
                    <div class="activity-card-inner">
                        <div class="activity-icon-wrapper">
                            <div class="activity-icon activity-icon-accent">
                                <i class="icon-sprout"></i>
                            </div>
                            <span class="activity-number">03</span>
                        </div>
                        <div class="activity-content">
                            <h4 class="activity-title">Establishment of two (hectares) climate smart agricultural
                                demonstration
                                farm in (2) Area Councils.</h4>
                        </div>
                    </div>
                </div>
            </div><!-- /.col-lg-6 -->

            <div class="col-sm-12 col-md-6 col-lg-6 mb-50">
                <div class="activity-card">
                    <div class="activity-card-inner">
                        <div class="activity-icon-wrapper">
                            <div class="activity-icon activity-icon-accent-2">
                                <i class="icon-users"></i>
                            </div>
                            <span class="activity-number">04</span>
                        </div>
                        <div class="activity-content">
                            <h4 class="activity-title">Identification and formation of Community Interest Groups (CIGs)
                            </h4>
                        </div>
                    </div>
                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->

        <div class="row mt-60">
            <div class="col-12 text-center">
                <a href="<?php echo e(route('proposed-activities')); ?>" class="btn btn-primary btn-lg">
                    <span>View All Activities</span>
                    <i class="icon-arrow-right-up"></i>
                </a>
            </div>
        </div>
    </div><!-- /.container -->
</section><!-- /.activities-section -->

<style>
    .activities-section {
        position: relative;
        background: linear-gradient(135deg, #f8fafb 0%, #f1f5f7 100%);
    }

    .activity-card {
        height: 100%;
        perspective: 1000px;
    }

    .activity-card-inner {
        display: flex;
        flex-direction: column;
        gap: 25px;
        padding: 40px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .activity-card-inner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0d9488 0%, #14b8a6 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .activity-card:hover .activity-card-inner {
        box-shadow: 0 20px 40px rgba(13, 148, 136, 0.15);
        transform: translateY(-8px);
        border-color: rgba(13, 148, 136, 0.1);
    }

    .activity-card:hover .activity-card-inner::before {
        transform: scaleX(1);
    }

    .activity-icon-wrapper {
        position: relative;
        width: 100px;
    }

    .activity-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #fff;
        position: relative;
        box-shadow: 0 8px 24px rgba(13, 148, 136, 0.25);
        transition: all 0.4s ease;
    }

    .activity-icon.activity-icon-accent {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.25);
    }

    .activity-icon.activity-icon-accent-2 {
        background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
        box-shadow: 0 8px 24px rgba(6, 182, 212, 0.25);
    }

    .activity-card:hover .activity-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .activity-card:hover .activity-icon.activity-icon-accent {
        transform: scale(1.1) rotate(-5deg);
    }

    .activity-card:hover .activity-icon.activity-icon-accent-2 {
        transform: scale(1.1) rotate(5deg);
    }

    .activity-number {
        position: absolute;
        bottom: -8px;
        right: -8px;
        font-size: 32px;
        font-weight: 900;
        color: rgba(13, 148, 136, 0.1);
        line-height: 1;
    }

    .activity-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .activity-title {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.6;
        margin: 0;
        letter-spacing: -0.3px;
    }

    .activity-card:hover .activity-title {
        color: #0d9488;
    }

    .heading-center {
        text-align: center;
        justify-content: center;
    }

    .heading-desc {
        font-size: 16px;
        color: #6b7280;
        line-height: 1.8;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .activity-icon {
            width: 80px;
            height: 80px;
            font-size: 36px;
        }

        .activity-number {
            font-size: 24px;
        }

        .activity-title {
            font-size: 16px;
        }

        .activity-card-inner {
            padding: 30px;
            gap: 20px;
        }
    }

    @media (max-width: 480px) {
        .activities-section {
            padding-top: 80px !important;
        }

        .activity-card-inner {
            padding: 25px;
        }

        .activity-title {
            font-size: 15px;
        }
    }
</style>
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/components/home-activities-section.blade.php ENDPATH**/ ?>