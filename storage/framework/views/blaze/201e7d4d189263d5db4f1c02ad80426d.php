<?php
if (!function_exists('__201e7d4d189263d5db4f1c02ad80426d')):
function __201e7d4d189263d5db4f1c02ad80426d($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::sanitized($__data, $__bound);
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP); unset($__data, $__bound);
ob_start();
?>


<?php
$__defaults = [
    'name' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2')
    ;
?>

<?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/d8821dff2161367467745ea373125ecc.php'); ?>
<?php if (isset($__slotsd8821dff2161367467745ea373125ecc)) $__slotsOriginal = $__slotsd8821dff2161367467745ea373125ecc; ?>
<?php if (isset($__attrsd8821dff2161367467745ea373125ecc)) $__attrsOriginal = $__attrsd8821dff2161367467745ea373125ecc; ?>
<?php $__attrsd8821dff2161367467745ea373125ecc = ['attributes' => $attributes]; ?>
<?php $__slotsd8821dff2161367467745ea373125ecc = []; ?>
<?php $__blaze->pushData($__attrsd8821dff2161367467745ea373125ecc); ?>
<?php ob_start(); ?>
    <ui-checkbox <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-control data-flux-checkbox>
        <?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/checkbox/indicator.blade.php', $__blaze->compiledPath.'/f7b2af8c7f3ea138f166fd860a12a7db.php'); ?>
<?php $__blaze->pushData([]); ?>
<?php __f7b2af8c7f3ea138f166fd860a12a7db($__blaze, [], [], [], isset($this) ? $this : null); ?>
<?php $__blaze->popData(); ?>
    </ui-checkbox>
<?php $__slotsd8821dff2161367467745ea373125ecc['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsd8821dff2161367467745ea373125ecc); ?>
<?php __d8821dff2161367467745ea373125ecc($__blaze, $__attrsd8821dff2161367467745ea373125ecc, $__slotsd8821dff2161367467745ea373125ecc, ['attributes'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slotsd8821dff2161367467745ea373125ecc = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrsd8821dff2161367467745ea373125ecc = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/checkbox/variants/default.blade.php ENDPATH**/ ?>