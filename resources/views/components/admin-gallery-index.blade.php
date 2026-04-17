<?php

use App\Models\Gallery;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Gallery Management')] class extends Component {
    use WithPagination;

    public function deleteGallery(Gallery $gallery): void
    {
        $gallery->delete();
        $this->dispatch('gallery-deleted');
    }

    public function render()
    {
        return view('components.admin-gallery-index', [
            'galleries' => Gallery::latest()->paginate(10),
        ]);
    }
}; ?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="flex items-center justify-between mb-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Gallery Management') }}</flux:heading>
            <flux:subheading size="lg" class="mb-6">{{ __('Manage photo galleries and collections.') }}
            </flux:subheading>
        </div>
        <flux:button variant="primary" :href="route('admin.gallery.create')" wire:navigate>{{ __('Add Gallery') }}
        </flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead
                    class="text-xs text-zinc-500 uppercase bg-zinc-50 dark:bg-zinc-800/50 dark:text-zinc-400 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('Image') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Title') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Published At') }}</th>
                        <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $gallery)
                        <tr class="bg-white border-b dark:bg-zinc-900 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800/50"
                            wire:key="{{ $gallery->id }}">
                            <td class="px-6 py-4">
                                @if ($gallery->image_path)
                                    <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}"
                                        class="h-12 w-12 rounded object-cover">
                                @else
                                    <div
                                        class="h-12 w-12 rounded bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-zinc-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white whitespace-nowrap">
                                <span class="truncate max-w-[300px] block">{{ $gallery->title }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($gallery->status === 'published')
                                    <flux:badge size="sm" color="green">{{ __('Published') }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="amber">{{ __('Draft') }}</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $gallery->published_at ? $gallery->published_at->format('M d, Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button size="sm" variant="subtle" icon="eye"
                                        :href="route('admin.gallery.show', $gallery)" wire:navigate />
                                    <flux:button size="sm" variant="subtle" icon="pencil"
                                        :href="route('admin.gallery.edit', $gallery)" wire:navigate />
                                    <flux:button size="sm" variant="danger" icon="trash"
                                        wire:click="deleteGallery({{ $gallery->id }})"
                                        wire:confirm="{{ __('Are you sure you want to delete this gallery?') }}" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
                                {{ __('No galleries found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $galleries->links() }}
    </div>
</section>
