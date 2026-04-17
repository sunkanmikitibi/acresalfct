<?php

use App\Models\News;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('News Items')] class extends Component {
    use WithPagination;

    public string $category = '';

    public function deleteNews(News $news)
    {
        $news->delete();
        $this->dispatch('news-deleted');
    }

    public function render()
    {
        $query = News::query()->latest();

        if ($this->category) {
            $query->where('category', $this->category);
        }

        return view('components.admin-news-index', [
            'newsItems' => $query->paginate(10),
        ]);
    }
}; ?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="flex items-center justify-between mb-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('News Management') }}</flux:heading>
            <flux:subheading size="lg" class="mb-6">{{ __('Manage all news articles and press releases.') }}
            </flux:subheading>
        </div>
        <flux:button variant="primary" :href="route('admin.news.create')" wire:navigate>{{ __('Create News') }}
        </flux:button>
    </div>

    <!-- Filters -->
    <div class="mb-6 flex gap-4">
        <div class="w-64">
            <flux:select wire:model.live="category" :label="__('Filter by Category')">
                <flux:select.option value="">{{ __('All Categories') }}</flux:select.option>
                <flux:select.option value="fct">{{ __('FCT News') }}</flux:select.option>
                <flux:select.option value="fpmu">{{ __('FPMU News') }}</flux:select.option>
                <flux:select.option value="state">{{ __('State News') }}</flux:select.option>
            </flux:select>
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead
                    class="text-xs text-zinc-500 uppercase bg-zinc-50 dark:bg-zinc-800/50 dark:text-zinc-400 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('Title') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Category') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Published At') }}</th>
                        <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($newsItems as $news)
                        <tr class="bg-white border-b dark:bg-zinc-900 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800/50"
                            wire:key="{{ $news->id }}">
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white whitespace-nowrap">
                                <span class="truncate max-w-[300px] block">{{ $news->title }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <flux:badge size="sm" color="zinc">{{ strtoupper($news->category) }}
                                </flux:badge>
                            </td>
                            <td class="px-6 py-4">
                                @if ($news->status === 'published')
                                    <flux:badge size="sm" color="green">{{ __('Published') }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="amber">{{ __('Draft') }}</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $news->published_at ? $news->published_at->format('M d, Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button size="sm" variant="subtle" icon="pencil"
                                        :href="route('admin.news.edit', $news)" wire:navigate />
                                    <flux:button size="sm" variant="danger" icon="trash"
                                        wire:click="deleteNews({{ $news->id }})"
                                        wire:confirm="{{ __('Are you sure you want to delete this news item?') }}" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
                                {{ __('No news items found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $newsItems->links() }}
    </div>
</section>
