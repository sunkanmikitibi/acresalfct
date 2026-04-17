<?php
if (!function_exists('__d8821dff2161367467745ea373125ecc')):
function __d8821dff2161367467745ea373125ecc($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::sanitized($__data, $__bound);
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP); unset($__data, $__bound);
ob_start();
?>


<?php
extract(flux::forwardedattributes($attributes, [
    'name',
    'description',
    'label',
]));
?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'description' => null,
    'label' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description)): ?>
    <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/a360186a5d4ee43d0333e1a16371b62f.php'); ?>
<?php if (isset($__slotsa360186a5d4ee43d0333e1a16371b62f)) $__slotsOriginal = $__slotsa360186a5d4ee43d0333e1a16371b62f; ?>
<?php if (isset($__attrsa360186a5d4ee43d0333e1a16371b62f)) $__attrsOriginal = $__attrsa360186a5d4ee43d0333e1a16371b62f; ?>
<?php $__attrsa360186a5d4ee43d0333e1a16371b62f = ['variant' => 'inline']; ?>
<?php $__slotsa360186a5d4ee43d0333e1a16371b62f = []; ?>
<?php $__blaze->pushData($__attrsa360186a5d4ee43d0333e1a16371b62f); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>


        <?php if (isset($label)): ?>
            <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/b46e24d3774f62a714a302a0d9489a42.php'); ?>
<?php if (isset($__slotsb46e24d3774f62a714a302a0d9489a42)) $__slotsOriginal = $__slotsb46e24d3774f62a714a302a0d9489a42; ?>
<?php if (isset($__attrsb46e24d3774f62a714a302a0d9489a42)) $__attrsOriginal = $__attrsb46e24d3774f62a714a302a0d9489a42; ?>
<?php $__attrsb46e24d3774f62a714a302a0d9489a42 = []; ?>
<?php $__slotsb46e24d3774f62a714a302a0d9489a42 = []; ?>
<?php $__blaze->pushData($__attrsb46e24d3774f62a714a302a0d9489a42); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsb46e24d3774f62a714a302a0d9489a42['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsb46e24d3774f62a714a302a0d9489a42); ?>
<?php __b46e24d3774f62a714a302a0d9489a42($__blaze, $__attrsb46e24d3774f62a714a302a0d9489a42, $__slotsb46e24d3774f62a714a302a0d9489a42, [], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsb46e24d3774f62a714a302a0d9489a42 = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsb46e24d3774f62a714a302a0d9489a42 = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/cd620da4defda6fd445519f3b6119a61.php'); ?>
<?php if (isset($__slotscd620da4defda6fd445519f3b6119a61)) $__slotsOriginal = $__slotscd620da4defda6fd445519f3b6119a61; ?>
<?php if (isset($__attrscd620da4defda6fd445519f3b6119a61)) $__attrsOriginal = $__attrscd620da4defda6fd445519f3b6119a61; ?>
<?php $__attrscd620da4defda6fd445519f3b6119a61 = []; ?>
<?php $__slotscd620da4defda6fd445519f3b6119a61 = []; ?>
<?php $__blaze->pushData($__attrscd620da4defda6fd445519f3b6119a61); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotscd620da4defda6fd445519f3b6119a61['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotscd620da4defda6fd445519f3b6119a61); ?>
<?php __cd620da4defda6fd445519f3b6119a61($__blaze, $__attrscd620da4defda6fd445519f3b6119a61, $__slotscd620da4defda6fd445519f3b6119a61, [], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotscd620da4defda6fd445519f3b6119a61 = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrscd620da4defda6fd445519f3b6119a61 = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/1dc99578bcfb52af227254769a014bb4.php'); ?>
<?php $__blaze->pushData(['name' => $name]); ?>
<?php __1dc99578bcfb52af227254769a014bb4($__blaze, ['name' => $name], [], ['name'], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
    <?php $__slotsa360186a5d4ee43d0333e1a16371b62f['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsa360186a5d4ee43d0333e1a16371b62f); ?>
<?php __a360186a5d4ee43d0333e1a16371b62f($__blaze, $__attrsa360186a5d4ee43d0333e1a16371b62f, $__slotsa360186a5d4ee43d0333e1a16371b62f, [], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsa360186a5d4ee43d0333e1a16371b62f = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsa360186a5d4ee43d0333e1a16371b62f = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>

<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/with-inline-field.blade.php ENDPATH**/ ?>