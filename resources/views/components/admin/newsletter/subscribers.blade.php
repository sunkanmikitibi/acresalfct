<?php

use App\Models\NewsletterSubscriber;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Newsletter Subscribers')] class extends Component {
    use WithPagination;

    public function delete($id)
    {
        NewsletterSubscriber::findOrFail($id)->delete();
        session()->flash('info', 'Subscriber removed successfully.');
    }

    public function with()
    {
        return [
            'subscribers' => NewsletterSubscriber::latest()->paginate(20),
        ];
    }
};
?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Newsletter Subscribers') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Manage people who have subscribed to your newsletter.') }}
            </flux:subheading>
        </div>
    </div>

    <div
        class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 font-medium">
                    <tr>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700">{{ __('Name') }}</th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700">{{ __('Email') }}</th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700">{{ __('Subscribed At') }}
                        </th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700 text-right">
                            {{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($subscribers as $subscriber)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-6 py-4 dark:text-zinc-300 font-medium">{{ $subscriber->name }}</td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">{{ $subscriber->email }}</td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y') : $subscriber->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:button variant="danger" size="sm" wire:click="delete({{ $subscriber->id }})"
                                    wire:confirm="Are you sure you want to remove this subscriber?">
                                    {{ __('Delete') }}
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                                {{ __('No subscribers found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($subscribers->hasPages())
            <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>
</section>
