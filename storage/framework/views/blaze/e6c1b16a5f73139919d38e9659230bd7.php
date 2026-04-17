<?php
if (!function_exists('__e6c1b16a5f73139919d38e9659230bd7')):
function __e6c1b16a5f73139919d38e9659230bd7($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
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
<?php $__attrsd651a17eebeacf91ecdda3aa88e908ee = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','x-data' => 'fluxInputCopyable','x-on:click' => 'copy()','x-bind:data-copyable-copied' => 'copied','aria-label' => ''.e(__('Copy to clipboard')).'']; ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee = []; ?>
<?php $__blaze->pushData($__attrsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php ob_start(); ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/clipboard-document-check.blade.php', $__blaze->compiledPath.'/c6a6e7436d5192a25f18d339590e8392.php'); ?>
<?php $__blaze->pushData(['variant' => 'mini','class' => 'hidden [[data-copyable-copied]>&]:block']); ?>
<?php __c6a6e7436d5192a25f18d339590e8392($__blaze, ['variant' => 'mini','class' => 'hidden [[data-copyable-copied]>&]:block'], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/clipboard-document.blade.php', $__blaze->compiledPath.'/62255b9894d33c1169d57dbb0ea73a50.php'); ?>
<?php $__blaze->pushData(['variant' => 'mini','class' => 'block [[data-copyable-copied]>&]:hidden']); ?>
<?php __62255b9894d33c1169d57dbb0ea73a50($__blaze, ['variant' => 'mini','class' => 'block [[data-copyable-copied]>&]:hidden'], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsd651a17eebeacf91ecdda3aa88e908ee['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsd651a17eebeacf91ecdda3aa88e908ee); ?>
<?php __d651a17eebeacf91ecdda3aa88e908ee($__blaze, $__attrsd651a17eebeacf91ecdda3aa88e908ee, $__slotsd651a17eebeacf91ecdda3aa88e908ee, ['attributes', 'size'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsd651a17eebeacf91ecdda3aa88e908ee = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsd651a17eebeacf91ecdda3aa88e908ee = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/input/copyable.blade.php ENDPATH**/ ?>