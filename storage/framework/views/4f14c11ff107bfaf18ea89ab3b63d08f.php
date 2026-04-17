
<section class="newsletter-section"
    style="background: linear-gradient(135deg, #0d4a3a 0%, #1a7a5e 50%, #2ba888 100%);
                padding: 80px 0; position: relative; overflow: hidden;">

    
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

            
            <div class="col-12 col-lg-5">
                <form action="<?php echo e(route('newsletter.subscribe')); ?>" method="POST" class="newsletter-form"
                    id="newsletterForm">
                    <?php echo csrf_field(); ?>

                    
                    <div class="mb-3">
                        <input type="text" name="name" id="newsletter_name" class="form-control newsletter-input"
                            placeholder="Your Full Name" required>
                    </div>

                    
                    <div class="d-flex gap-2">
                        <input type="email" name="email" id="newsletter_email"
                            class="form-control newsletter-input flex-grow-1" placeholder="Enter your email address"
                            required>
                        <button type="submit" class="btn newsletter-btn">
                            <span>Subscribe</span>
                            <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </div>

                    
                    <p style="font-size:.78rem; color:rgba(255,255,255,.6); margin-top:.75rem; margin-bottom:0;">
                        <i class="fas fa-lock me-1"></i>
                        We respect your privacy. No spam, ever. Unsubscribe at any time.
                    </p>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('newsletter_success')): ?>
                        <div class="alert alert-success mt-3 py-2 px-3" style="font-size:.88rem;">
                            <i class="fas fa-check-circle me-1"></i> <?php echo e(session('newsletter_success')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('newsletter_error')): ?>
                        <div class="alert alert-danger mt-3 py-2 px-3" style="font-size:.88rem;">
                            <i class="fas fa-exclamation-circle me-1"></i> <?php echo e(session('newsletter_error')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>
            </div>

        </div>

        
        <div class="row justify-content-center mt-5 gy-3">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-center"
                    style="gap:2px; border-top:1px solid rgba(255,255,255,.15); padding-top:30px;">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['icon' => 'fa-users', 'value' => '2,000+', 'label' => 'Farmers'], ['icon' => 'fa-newspaper', 'value' => 'Monthly', 'label' => 'Updates'], ['icon' => 'fa-globe-africa', 'value' => '6', 'label' => 'Area Council'], ['icon' => 'fa-leaf', 'value' => '100%', 'label' => 'Free to Join']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="text-center text-white px-4 py-2">
                            <i class="fas <?php echo e($stat['icon']); ?>"
                                style="font-size:1.3rem; opacity:.7; display:block; margin-bottom:6px;"></i>
                            <strong
                                style="font-size:1.4rem; font-weight:800; display:block; line-height:1;"><?php echo e($stat['value']); ?></strong>
                            <span
                                style="font-size:.78rem; opacity:.65; letter-spacing:.5px; text-transform:uppercase;"><?php echo e($stat['label']); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</section>
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/components/newsletter-section.blade.php ENDPATH**/ ?>