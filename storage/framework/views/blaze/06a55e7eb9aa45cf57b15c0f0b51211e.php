<?php
if (!function_exists('__06a55e7eb9aa45cf57b15c0f0b51211e')):
function __06a55e7eb9aa45cf57b15c0f0b51211e($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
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
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/d651a17eebeacf91ecdda3aa88e908ee.php'); ?>
<?php if (isset($__slotsd651a17eebeacf91ecdda3aa88e908ee)) $__slotsOriginal = $__slotsd651a17eebeacf91ecdda3aa88e908ee; ?>
<?php if (isset($__attrsd651a17eebeacf91ecdda3aa88e908ee)) $__attrsOriginal = $__attrsd651a17eebeacf91ecdda3aa88e908ee; ?>
<?php $__attrsd651a17eebeacf91ecdda3aa88e908ee = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','x-data' => 'fluxInputViewable','x-on:click' => 'toggle()','x-bind:data-viewable-open' => 'open','aria-label' => ''.e(__('Toggle password visibility')).'']; ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee = []; ?>
<?php $__blaze->pushData($__attrsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/75518576bd3d971f76846dc3b332a7de.php'); ?>
<?php $__blaze->pushData(['variant' => 'micro','class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php __75518576bd3d971f76846dc3b332a7de($__blaze, ['variant' => 'micro','class' => 'hidden [[data-viewable-open]>&]:block'], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/73048e0b394e7cc2a91836b6cb6bc124.php'); ?>
<?php $__blaze->pushData(['variant' => 'micro','class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php __73048e0b394e7cc2a91836b6cb6bc124($__blaze, ['variant' => 'micro','class' => 'block [[data-viewable-open]>&]:hidden'], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php __d651a17eebeacf91ecdda3aa88e908ee($__blaze, $__attrsd651a17eebeacf91ecdda3aa88e908ee, $__slotsd651a17eebeacf91ecdda3aa88e908ee, ['attributes', 'size'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsd651a17eebeacf91ecdda3aa88e908ee = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsd651a17eebeacf91ecdda3aa88e908ee = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>