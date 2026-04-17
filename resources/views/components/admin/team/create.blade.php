<?php

use App\Models\TeamMember;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Add Team Member')] class extends Component {
    use WithFileUploads;

    #[Validate('required|min:3|max:255')]
    public string $name = '';

    #[Validate('required|min:3|max:255')]
    public string $role = '';

    #[Validate('nullable|string')]
    public ?string $bio = null;

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[Validate('nullable|url|max:255')]
    public ?string $facebook_url = null;

    #[Validate('nullable|url|max:255')]
    public ?string $twitter_url = null;

    #[Validate('nullable|url|max:255')]
    public ?string $linkedin_url = null;

    #[Validate('required|boolean')]
    public bool $is_leadership = false;

    #[Validate('required|integer|min:0')]
    public int $order = 0;

    public function save()
    {
        $this->validate();

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('team', 'public');
        }

        TeamMember::create([
            'name' => $this->name,
            'role' => $this->role,
            'bio' => $this->bio,
            'image_path' => $imagePath,
            'facebook_url' => $this->facebook_url,
            'twitter_url' => $this->twitter_url,
            'linkedin_url' => $this->linkedin_url,
            'is_leadership' => $this->is_leadership,
            'order' => $this->order,
        ]);

        $this->dispatch('member-created');

        return $this->redirect(route('admin.team.index'), navigate: true);
    }
}; ?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Add Team Member') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('Create a new team member profile with roles and social links.') }}
            </flux:subheading>
        </div>
        <flux:button variant="subtle" :href="route('admin.team.index')" wire:navigate icon="arrow-left">
            {{ __('Back to Team') }}</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
        <form wire:submit="save" class="space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input wire:model="name" :label="__('Name')" placeholder="{{ __('Full Name') }}" required />
                <flux:input wire:model="role" :label="__('Role')" placeholder="{{ __('e.g., Project Coordinator') }}"
                    required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:input type="number" wire:model="order" :label="__('Display Order')"
                    placeholder="{{ __('e.g., 1') }}" required />
                <div class="flex items-end pb-2">
                    <flux:checkbox wire:model="is_leadership" :label="__('Mark as Leadership / Spotlight')" />
                </div>
            </div>

            <flux:textarea wire:model="bio" :label="__('Bio (Mainly for Leadership)')"
                placeholder="{{ __('Enter a short bio for the team member...') }}" rows="4" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <flux:input wire:model="facebook_url" type="url" :label="__('Facebook URL')"
                    placeholder="https://..." />
                <flux:input wire:model="twitter_url" type="url" :label="__('Twitter URL')"
                    placeholder="https://..." />
                <flux:input wire:model="linkedin_url" type="url" :label="__('LinkedIn URL')"
                    placeholder="https://..." />
            </div>

            <div>
                <flux:input type="file" wire:model="image" :label="__('Profile Image')" accept="image/*" />
                @if ($image)
                    <div class="mt-4">
                        <p class="text-sm font-medium mb-2">{{ __('Image Preview:') }}</p>
                        <img src="{{ $image->temporaryUrl() }}"
                            class="h-32 object-cover rounded-lg border border-zinc-200 dark:border-zinc-700">
                    </div>
                @endif
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="subtle" :href="route('admin.team.index')" wire:navigate>{{ __('Cancel') }}
                </flux:button>
                <flux:button variant="primary" type="submit">{{ __('Save Member') }}</flux:button>
            </div>
        </form>
    </div>
</section>
