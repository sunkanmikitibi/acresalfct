<?php
if (!function_exists('__66e355d5cdee332edc1e0151cdba7b94')):
function __66e355d5cdee332edc1e0151cdba7b94($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::sanitized($__data, $__bound);
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP); unset($__data, $__bound);
ob_start();
?>


<?php
extract(Flux::forwardedAttributes($attributes, [
    'tooltipPosition',
    'tooltipKbd',
    'tooltip',
]));
?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'top',
    'tooltipKbd' => null,
    'tooltip' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
unset($__defaults);
?>

<?php if ($tooltip): ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/a590df2ac93e94c14a88a8727d3534b2.php'); ?>
<?php if (isset($__slotsa590df2ac93e94c14a88a8727d3534b2)) $__slotsOriginal = $__slotsa590df2ac93e94c14a88a8727d3534b2; ?>
<?php if (isset($__attrsa590df2ac93e94c14a88a8727d3534b2)) $__attrsOriginal = $__attrsa590df2ac93e94c14a88a8727d3534b2; ?>
<?php $__attrsa590df2ac93e94c14a88a8727d3534b2 = ['content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slotsa590df2ac93e94c14a88a8727d3534b2 = []; ?>
<?php $__blaze->pushData($__attrsa590df2ac93e94c14a88a8727d3534b2); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsa590df2ac93e94c14a88a8727d3534b2['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsa590df2ac93e94c14a88a8727d3534b2); ?>
<?php __a590df2ac93e94c14a88a8727d3534b2($__blaze, $__attrsa590df2ac93e94c14a88a8727d3534b2, $__slotsa590df2ac93e94c14a88a8727d3534b2, ['content', 'position', 'kbd'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsa590df2ac93e94c14a88a8727d3534b2 = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsa590df2ac93e94c14a88a8727d3534b2 = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>