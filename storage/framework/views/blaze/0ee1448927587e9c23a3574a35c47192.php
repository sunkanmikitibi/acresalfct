<?php
if (!function_exists('__0ee1448927587e9c23a3574a35c47192')):
function __0ee1448927587e9c23a3574a35c47192($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::sanitized($__data, $__bound);
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP); unset($__data, $__bound);
ob_start();
?>


<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1 [[data-flux-input]:has(input:placeholder-shown)_&]:hidden [[data-flux-input]:has(input[disabled])_&]:hidden',
    'square' => true,
    'size' => null,
]);
?>

<?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/d651a17eebeacf91ecdda3aa88e908ee.php'); ?>
<?php if (isset($__slotsd651a17eebeacf91ecdda3aa88e908ee)) $__slotsOriginal = $__slotsd651a17eebeacf91ecdda3aa88e908ee; ?>
<?php if (isset($__attrsd651a17eebeacf91ecdda3aa88e908ee)) $__attrsOriginal = $__attrsd651a17eebeacf91ecdda3aa88e908ee; ?>
<?php $__attrsd651a17eebeacf91ecdda3aa88e908ee = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','x-data' => 'fluxInputClearable','x-on:click' => 'clear()','tabindex' => '-1','aria-label' => 'Clear input','data-flux-clear-button' => true]; ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee = []; ?>
<?php $__blaze->pushData($__attrsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/x-mark.blade.php', $__blaze->compiledPath.'/92f4c22d61f0fb27fecba530909ef7fc.php'); ?>
<?php $__blaze->pushData(['variant' => 'micro']); ?>
<?php __92f4c22d61f0fb27fecba530909ef7fc($__blaze, ['variant' => 'micro'], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php __d651a17eebeacf91ecdda3aa88e908ee($__blaze, $__attrsd651a17eebeacf91ecdda3aa88e908ee, $__slotsd651a17eebeacf91ecdda3aa88e908ee, ['attributes', 'size', 'data-flux-clear-button'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsd651a17eebeacf91ecdda3aa88e908ee = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsd651a17eebeacf91ecdda3aa88e908ee = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/input/clearable.blade.php ENDPATH**/ ?>