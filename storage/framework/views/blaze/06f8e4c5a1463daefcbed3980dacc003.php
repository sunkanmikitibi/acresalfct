<?php
if (!function_exists('__06f8e4c5a1463daefcbed3980dacc003')):
function __06f8e4c5a1463daefcbed3980dacc003($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::sanitized($__data, $__bound);
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP); unset($__data, $__bound);
ob_start();
?>


<?php
$__defaults = [
    'length' => null,
    'private' => false,
];
$length ??= $attributes['length'] ?? $__defaults['length']; unset($attributes['length']);
$private ??= $attributes['private'] ?? $__defaults['private']; unset($attributes['private']);
unset($__defaults);
?>

<?php
    $classes = Flux::classes()
        ->add('flex items-center gap-2 isolate w-fit')
        ->add('[&_[data-flux-input-group]]:w-auto')
?>

<?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/8125cf58a9fa0544e75d11bfa045d3bf.php'); ?>
<?php if (isset($__slots8125cf58a9fa0544e75d11bfa045d3bf)) $__slotsOriginal = $__slots8125cf58a9fa0544e75d11bfa045d3bf; ?>
<?php if (isset($__attrs8125cf58a9fa0544e75d11bfa045d3bf)) $__attrsOriginal = $__attrs8125cf58a9fa0544e75d11bfa045d3bf; ?>
<?php $__attrs8125cf58a9fa0544e75d11bfa045d3bf = ['attributes' => $attributes]; ?>
<?php $__slots8125cf58a9fa0544e75d11bfa045d3bf = []; ?>
<?php $__blaze->pushData($__attrs8125cf58a9fa0544e75d11bfa045d3bf); ?>
<?php ob_start(); ?>
    <ui-otp
        <?php echo e($attributes->class($classes)); ?>

        data-flux-otp
        data-flux-control
        role="group"
        data-flux-input-aria-label="<?php echo e(__('Character {current} of {total}')); ?>"
    >
        <?php if($slot->isEmpty() && $length): ?>
            <?php for($i = 0; $i < $length; $i++): ?>
                <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/otp/input.blade.php', $__blaze->compiledPath.'/d662483f14ee08b6d717fb72416a53bd.php'); ?>
<?php $__blaze->pushData([]); ?>
<?php __d662483f14ee08b6d717fb72416a53bd($__blaze, [], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
            <?php endfor; ?>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?>
    </ui-otp>
<?php $__slots8125cf58a9fa0544e75d11bfa045d3bf['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8125cf58a9fa0544e75d11bfa045d3bf); ?>
<?php __8125cf58a9fa0544e75d11bfa045d3bf($__blaze, $__attrs8125cf58a9fa0544e75d11bfa045d3bf, $__slots8125cf58a9fa0544e75d11bfa045d3bf, ['attributes'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slots8125cf58a9fa0544e75d11bfa045d3bf = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrs8125cf58a9fa0544e75d11bfa045d3bf = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?><?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/otp/index.blade.php ENDPATH**/ ?>