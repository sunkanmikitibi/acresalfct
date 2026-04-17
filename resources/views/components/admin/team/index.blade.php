<?php

use App\Models\TeamMember;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Team Members')] class extends Component {
    use WithPagination;

    public string $search = '';

    public function deleteMember(TeamMember $member)
    {
        $member->delete();
        $this->dispatch('member-deleted');
    }

    public function render()
    {
        $query = TeamMember::query()->orderBy('order')->orderBy('name');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')->orWhere('role', 'like', '%' . $this->search . '%');
        }

        return view('components.admin.team.index', [
            'teamMembers' => $query->paginate(10),
        ]);
    }
}; ?>

<section class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="flex items-center justify-between mb-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Team Management') }}</flux:heading>
            <flux:subheading size="lg" class="mb-6">{{ __('Manage all ACReSAL FCT team members and officers.') }}
            </flux:subheading>
        </div>
        <flux:button variant="primary" :href="route('admin.team.create')" wire:navigate>{{ __('Add Member') }}
        </flux:button>
    </div>

    <!-- Filters -->
    <div class="mb-6 flex gap-4">
        <div class="w-64">
            <flux:input wire:model.live.debounce.300ms="search" :placeholder="__('Search members...')"
                icon="magnifying-glass" />
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead
                    class="text-xs text-zinc-500 uppercase bg-zinc-50 dark:bg-zinc-800/50 dark:text-zinc-400 border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">{{ __('Name') }}</th>
                        <th scope="col" class="px-6 py-3">{{ __('Role') }}</th>
                        <th scope="col" class="px-6 py-3 text-center">{{ __('Leadership') }}</th>
                        <th scope="col" class="px-6 py-3 text-center">{{ __('Order') }}</th>
                        <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teamMembers as $member)
                        <tr class="bg-white border-b dark:bg-zinc-900 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800/50"
                            wire:key="{{ $member->id }}">
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="h-10 w-10 rounded-full bg-zinc-100 dark:bg-zinc-800 flex-shrink-0 overflow-hidden border border-zinc-200 dark:border-zinc-700">
                                        @if ($member->image_path)
                                            <img src="{{ Storage::url($member->image_path) }}"
                                                alt="{{ $member->name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-zinc-400">
                                                <flux:icon icon="user" variant="mini" />
                                            </div>
                                        @endif
                                    </div>
                                    <span>{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-zinc-500 dark:text-zinc-400">{{ $member->role }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($member->is_leadership)
                                    <flux:badge size="sm" color="primary">{{ __('Yes') }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="zinc">{{ __('No') }}</flux:badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-zinc-500">{{ $member->order }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button size="sm" variant="subtle" icon="pencil"
                                        :href="route('admin.team.edit', $member)" wire:navigate />
                                    <flux:button size="sm" variant="danger" icon="trash"
                                        wire:click="deleteMember({{ $member->id }})"
                                        wire:confirm="{{ __('Are you sure you want to delete this team member?') }}" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
                                {{ __('No team members found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $teamMembers->links() }}
    </div>
</section>
