<?php

use App\Models\Newsletter;
use App\Jobs\SendNewsletterJob;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Title('Compose Newsletter')] class extends Component {
    #[Validate('required|min:5|max:255')]
    public string $subject = '';

    #[Validate('required|string|min:20')]
    public string $content = '';

    public function saveDraft()
    {
        $this->validate();

        Newsletter::create([
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => 'draft',
        ]);

        session()->flash('success', 'Newsletter draft saved.');
        return $this->redirect(route('admin.newsletter.index'), navigate: true);
    }

    public function sendNow()
    {
        $this->validate();

        $newsletter = Newsletter::create([
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => 'sending',
        ]);

        SendNewsletterJob::dispatch($newsletter);

        session()->flash('success', 'Newsletter broadcast started! It will be sent to all subscribers in the background.');
        return $this->redirect(route('admin.newsletter.index'), navigate: true);
    }
};
?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Compose Newsletter') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Draft and send a new campaign to your subscribers.') }}
            </flux:subheading>
        </div>
        <flux:button variant="subtle" :href="route('admin.newsletter.index')" wire:navigate icon="arrow-left">
            {{ __('Back') }}</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 shadow-sm">
        <form class="space-y-6">
            <flux:input wire:model="subject" :label="__('Email Subject')"
                placeholder="{{ __('e.g., Monthly Project Update - March 2024') }}" required />

            <flux:textarea wire:model="content" :label="__('Newsletter Content')"
                placeholder="{{ __('Write your newsletter content here... (Markdown/HTML supported)') }}" rows="15"
                required />

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="subtle" wire:click="saveDraft">{{ __('Save as Draft') }}</flux:button>
                <flux:button variant="primary" wire:click="sendNow"
                    wire:confirm="Are you sure you want to send this newsletter to all subscribers NOW?">
                    {{ __('Blast to All Subscribers') }}
                </flux:button>
            </div>
        </form>
    </div>
</section>
