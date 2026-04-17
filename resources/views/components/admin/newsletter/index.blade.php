<?php

use App\Models\Newsletter;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Newsletter Campaigns')] class extends Component {
    use WithPagination;

    public function delete($id)
    {
        $newsletter = Newsletter::findOrFail($id);
        if ($newsletter->status === 'draft') {
            $newsletter->delete();
            session()->flash('info', 'Newsletter draft deleted.');
        } else {
            session()->flash('error', 'Sent newsletters cannot be deleted.');
        }
    }

    public function with()
    {
        return [
            'newsletters' => Newsletter::latest()->paginate(20),
        ];
    }
};
?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Newsletter Campaigns') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Manage and broadcast your email newsletters.') }}</flux:subheading>
        </div>
        <flux:button variant="primary" :href="route('admin.newsletter.create')" wire:navigate icon="plus">
            {{ __('New Campaign') }}</flux:button>
    </div>

    <div
        class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 font-medium">
                    <tr>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700">{{ __('Subject') }}</th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700">{{ __('Status') }}</th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700 text-right">
                            {{ __('Date') }}</th>
                        <th class="px-6 py-3 border-b border-zinc-200 dark:border-zinc-700 text-right">
                            {{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($newsletters as $newsletter)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-6 py-4 dark:text-zinc-300 font-medium">{{ $newsletter->subject }}</td>
                            <td class="px-6 py-4">
                                <flux:badge :variant="$newsletter->status === 'sent' ? 'success' : 'subtle'">
                                    {{ ucfirst($newsletter->status) }}
                                </flux:badge>
                            </td>
                            <td class="px-6 py-4 text-right text-zinc-600 dark:text-zinc-400">
                                {{ $newsletter->status === 'sent' ? $newsletter->sent_at?->format('F d, Y H:i') : $newsletter->updated_at->format('F d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if ($newsletter->status === 'draft')
                                        <flux:button variant="subtle" size="sm"
                                            :href="route('admin.newsletter.edit', $newsletter)" wire:navigate
                                            icon="pencil">
                                            {{ __('Edit') }}
                                        </flux:button>
                                        <flux:button variant="danger" size="sm"
                                            wire:click="delete({{ $newsletter->id }})"
                                            wire:confirm="Are you sure you want to delete this draft?">
                                            {{ __('Delete') }}
                                        </flux:button>
                                    @else
                                        <flux:button variant="subtle" size="sm" icon="eye">
                                            {{ __('View Content') }}
                                        </flux:button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                                {{ __('No newsletter campaigns found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($newsletters->hasPages())
            <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                {{ $newsletters->links() }}
            </div>
        @endif
    </div>
</section>
