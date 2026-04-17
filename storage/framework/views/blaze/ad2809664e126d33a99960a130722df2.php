<?php
if (!function_exists('__ad2809664e126d33a99960a130722df2')):
function __ad2809664e126d33a99960a130722df2($__blaze, $__data = [], $__slots = [], $__bound = [], $__this = null) {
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
    'name' => null,
    'variant' => null,
    'size' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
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
    ->add('block flex p-1')
    ->add('rounded-lg bg-zinc-800/5 dark:bg-white/10')
    ->add($size === 'sm' ? 'h-8 py-[3px] px-[3px]' : 'h-10 p-1')
    ->add($size === 'sm' ? '-my-px h-[calc(2rem+2px)]' : '')
    ;
?>

<?php $__blaze->ensureRequired('C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/8125cf58a9fa0544e75d11bfa045d3bf.php'); ?>
<?php if (isset($__slots8125cf58a9fa0544e75d11bfa045d3bf)) $__slotsOriginal = $__slots8125cf58a9fa0544e75d11bfa045d3bf; ?>
<?php if (isset($__attrs8125cf58a9fa0544e75d11bfa045d3bf)) $__attrsOriginal = $__attrs8125cf58a9fa0544e75d11bfa045d3bf; ?>
<?php $__attrs8125cf58a9fa0544e75d11bfa045d3bf = ['attributes' => $attributes]; ?>
<?php $__slots8125cf58a9fa0544e75d11bfa045d3bf = []; ?>
<?php $__blaze->pushData($__attrs8125cf58a9fa0544e75d11bfa045d3bf); ?>
<?php ob_start(); ?>
    <ui-radio-group <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-radio-group-segmented>
        <?php echo e($slot); ?>

    </ui-radio-group>
<?php $__slots8125cf58a9fa0544e75d11bfa045d3bf['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8125cf58a9fa0544e75d11bfa045d3bf); ?>
<?php __8125cf58a9fa0544e75d11bfa045d3bf($__blaze, $__attrs8125cf58a9fa0544e75d11bfa045d3bf, $__slots8125cf58a9fa0544e75d11bfa045d3bf, ['attributes'], isset($this) ? $this : null); ?>
<?php if (isset($__slotsOriginal)) { $__slots8125cf58a9fa0544e75d11bfa045d3bf = $__slotsOriginal; unset($__slotsOriginal); } ?>
<?php if (isset($__attrsOriginal)) { $__attrs8125cf58a9fa0544e75d11bfa045d3bf = $__attrsOriginal; unset($__attrsOriginal); } ?>
<?php $__blaze->popData(); ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\sunk_\Herd\acresal\vendor\livewire\flux\src/../stubs/resources/views/flux/radio/group/variants/segmented.blade.php ENDPATH**/ ?>