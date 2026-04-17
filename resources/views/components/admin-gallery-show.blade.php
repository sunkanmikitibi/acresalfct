<?php

use App\Models\Gallery;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('View Gallery')] class extends Component {
    public Gallery $gallery;

    public function mount(Gallery $gallery): void
    {
        $this->gallery = $gallery->load('images');
    }

    public function deleteGallery(): void
    {
        $this->gallery->delete();
        $this->redirect(route('admin.gallery.index'), navigate: true);
    }
}; ?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ $gallery->title }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('Manage images and details for this gallery.') }}
            </flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:button variant="subtle" :href="route('admin.gallery.index')" wire:navigate icon="arrow-left">
                {{ __('Back to Gallery') }}</flux:button>
            <flux:button variant="primary" :href="route('admin.gallery.edit', $gallery)" wire:navigate icon="pencil">
                {{ __('Edit Gallery') }}</flux:button>
            <flux:button variant="danger" icon="trash" wire:click="deleteGallery"
                wire:confirm="{{ __('Are you sure you want to delete this gallery?') }}">
                {{ __('Delete') }}</flux:button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">{{ __('Gallery Info') }}</flux:heading>
                
                <div class="space-y-4">
                    <div>
                        <flux:label>{{ __('Status') }}</flux:label>
                        <div class="mt-1">
                            @if ($gallery->status === 'published')
                                <flux:badge color="green">{{ __('Published') }}</flux:badge>
                            @else
                                <flux:badge color="amber">{{ __('Draft') }}</flux:badge>
                            @endif
                        </div>
                    </div>

                    <div>
                        <flux:label>{{ __('Published At') }}</flux:label>
                        <p class="text-zinc-600 dark:text-zinc-400">
                            {{ $gallery->published_at ? $gallery->published_at->format('M d, Y H:i') : '-' }}
                        </p>
                    </div>

                    <div>
                        <flux:label>{{ __('Slug') }}</flux:label>
                        <p class="text-zinc-600 dark:text-zinc-400 font-mono text-xs">
                            {{ $gallery->slug }}
                        </p>
                    </div>

                    @if ($gallery->description)
                        <div>
                            <flux:label>{{ __('Description') }}</flux:label>
                            <p class="text-zinc-600 dark:text-zinc-400 text-sm mt-1">
                                {{ $gallery->description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            @if ($gallery->image_path)
                <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                    <flux:heading size="lg" class="mb-4">{{ __('Cover Image') }}</flux:heading>
                    <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}"
                        class="w-full rounded-lg border border-zinc-200 dark:border-zinc-700 object-cover">
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">{{ __('Gallery Images (:count)', ['count' => $gallery->images->count()]) }}</flux:heading>

                @if ($gallery->images->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach ($gallery->images as $img)
                            <div class="aspect-square rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 shadow-sm">
                                <img src="{{ Storage::url($img->image_path) }}" alt="gallery image"
                                    class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 border-2 border-dashed border-zinc-200 dark:border-zinc-700 rounded-xl">
                        <flux:subheading>{{ __('No images in this gallery.') }}</flux:subheading>
                        <flux:button variant="subtle" class="mt-4" :href="route('admin.gallery.edit', $gallery)" wire:navigate>
                            {{ __('Add Images') }}
                        </flux:button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
