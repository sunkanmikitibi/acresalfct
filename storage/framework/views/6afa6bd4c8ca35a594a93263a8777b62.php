<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginalb234f248befe807397337fb86b799150 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb234f248befe807397337fb86b799150 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.slider','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('slider'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb234f248befe807397337fb86b799150)): ?>
<?php $attributes = $__attributesOriginalb234f248befe807397337fb86b799150; ?>
<?php unset($__attributesOriginalb234f248befe807397337fb86b799150); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb234f248befe807397337fb86b799150)): ?>
<?php $component = $__componentOriginalb234f248befe807397337fb86b799150; ?>
<?php unset($__componentOriginalb234f248befe807397337fb86b799150); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal9cd688666cda03bfe91c88f277db8d41 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9cd688666cda03bfe91c88f277db8d41 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home-service-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home-service-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9cd688666cda03bfe91c88f277db8d41)): ?>
<?php $attributes = $__attributesOriginal9cd688666cda03bfe91c88f277db8d41; ?>
<?php unset($__attributesOriginal9cd688666cda03bfe91c88f277db8d41); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9cd688666cda03bfe91c88f277db8d41)): ?>
<?php $component = $__componentOriginal9cd688666cda03bfe91c88f277db8d41; ?>
<?php unset($__componentOriginal9cd688666cda03bfe91c88f277db8d41); ?>
<?php endif; ?>
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('news-carousel', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3638299855-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>



    <?php if (isset($component)) { $__componentOriginal4d0e5583191ee54958b43fd77af445bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4d0e5583191ee54958b43fd77af445bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.about2-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('about2-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4d0e5583191ee54958b43fd77af445bc)): ?>
<?php $attributes = $__attributesOriginal4d0e5583191ee54958b43fd77af445bc; ?>
<?php unset($__attributesOriginal4d0e5583191ee54958b43fd77af445bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4d0e5583191ee54958b43fd77af445bc)): ?>
<?php $component = $__componentOriginal4d0e5583191ee54958b43fd77af445bc; ?>
<?php unset($__componentOriginal4d0e5583191ee54958b43fd77af445bc); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal8cb9764f7ed25259a6793f04ba234212 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8cb9764f7ed25259a6793f04ba234212 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.achievements-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('achievements-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8cb9764f7ed25259a6793f04ba234212)): ?>
<?php $attributes = $__attributesOriginal8cb9764f7ed25259a6793f04ba234212; ?>
<?php unset($__attributesOriginal8cb9764f7ed25259a6793f04ba234212); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8cb9764f7ed25259a6793f04ba234212)): ?>
<?php $component = $__componentOriginal8cb9764f7ed25259a6793f04ba234212; ?>
<?php unset($__componentOriginal8cb9764f7ed25259a6793f04ba234212); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc92a6aadf3d703cf46afceeacca6badd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc92a6aadf3d703cf46afceeacca6badd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.compo-new-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('compo-new-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc92a6aadf3d703cf46afceeacca6badd)): ?>
<?php $attributes = $__attributesOriginalc92a6aadf3d703cf46afceeacca6badd; ?>
<?php unset($__attributesOriginalc92a6aadf3d703cf46afceeacca6badd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc92a6aadf3d703cf46afceeacca6badd)): ?>
<?php $component = $__componentOriginalc92a6aadf3d703cf46afceeacca6badd; ?>
<?php unset($__componentOriginalc92a6aadf3d703cf46afceeacca6badd); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginale836e71cd1fa599a9e29f302528fe135 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale836e71cd1fa599a9e29f302528fe135 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home-activities-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home-activities-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale836e71cd1fa599a9e29f302528fe135)): ?>
<?php $attributes = $__attributesOriginale836e71cd1fa599a9e29f302528fe135; ?>
<?php unset($__attributesOriginale836e71cd1fa599a9e29f302528fe135); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale836e71cd1fa599a9e29f302528fe135)): ?>
<?php $component = $__componentOriginale836e71cd1fa599a9e29f302528fe135; ?>
<?php unset($__componentOriginale836e71cd1fa599a9e29f302528fe135); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal1fdfc1fca1b506c8e3a3da04a8384a41 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1fdfc1fca1b506c8e3a3da04a8384a41 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.home-service5-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('home-service5-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1fdfc1fca1b506c8e3a3da04a8384a41)): ?>
<?php $attributes = $__attributesOriginal1fdfc1fca1b506c8e3a3da04a8384a41; ?>
<?php unset($__attributesOriginal1fdfc1fca1b506c8e3a3da04a8384a41); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1fdfc1fca1b506c8e3a3da04a8384a41)): ?>
<?php $component = $__componentOriginal1fdfc1fca1b506c8e3a3da04a8384a41; ?>
<?php unset($__componentOriginal1fdfc1fca1b506c8e3a3da04a8384a41); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal23d7c06dd088adf362b22a43716778f0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23d7c06dd088adf362b22a43716778f0 = $attributes; } ?>
<?php $component = App\View\Components\BannerLayourSection::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('banner-layour-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\BannerLayourSection::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23d7c06dd088adf362b22a43716778f0)): ?>
<?php $attributes = $__attributesOriginal23d7c06dd088adf362b22a43716778f0; ?>
<?php unset($__attributesOriginal23d7c06dd088adf362b22a43716778f0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23d7c06dd088adf362b22a43716778f0)): ?>
<?php $component = $__componentOriginal23d7c06dd088adf362b22a43716778f0; ?>
<?php unset($__componentOriginal23d7c06dd088adf362b22a43716778f0); ?>
<?php endif; ?>

    <section class="video-forecast-layout py-5">
        <div class="container">
            <div class="row gx-4 gy-4 align-items-start">
                <div class="col-12 col-lg-6">
                    <?php if (isset($component)) { $__componentOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.youtube-video-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('youtube-video-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d)): ?>
<?php $attributes = $__attributesOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d; ?>
<?php unset($__attributesOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d)): ?>
<?php $component = $__componentOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d; ?>
<?php unset($__componentOriginalc63fcc081d9ca6ce2d1d89efc0a63e8d); ?>
<?php endif; ?>
                </div>
                <div class="col-12 col-lg-6">
                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('climate-forecast-section', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3638299855-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginaldd21612c97e5a1cad99bc2141d4f5a35 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd21612c97e5a1cad99bc2141d4f5a35 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.newsletter-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newsletter-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldd21612c97e5a1cad99bc2141d4f5a35)): ?>
<?php $attributes = $__attributesOriginaldd21612c97e5a1cad99bc2141d4f5a35; ?>
<?php unset($__attributesOriginaldd21612c97e5a1cad99bc2141d4f5a35); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldd21612c97e5a1cad99bc2141d4f5a35)): ?>
<?php $component = $__componentOriginaldd21612c97e5a1cad99bc2141d4f5a35; ?>
<?php unset($__componentOriginaldd21612c97e5a1cad99bc2141d4f5a35); ?>
<?php endif; ?>



 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5)): ?>
<?php $attributes = $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5; ?>
<?php unset($__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5)): ?>
<?php $component = $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5; ?>
<?php unset($__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5); ?>
<?php endif; ?>
<?php /**PATH C:\Users\sunk_\Herd\acresal\resources\views/sitepages/index.blade.php ENDPATH**/ ?>