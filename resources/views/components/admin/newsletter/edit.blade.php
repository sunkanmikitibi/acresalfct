<?php

use App\Models\Newsletter;
use App\Jobs\SendNewsletterJob;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Title('Edit Newsletter')] class extends Component {
    public Newsletter $newsletter;

    #[Validate('required|min:5|max:255')]
    public string $subject = '';

    #[Validate('required|string|min:20')]
    public string $content = '';

    public function mount(Newsletter $newsletter)
    {
        if ($newsletter->status !== 'draft') {
            return $this->redirect(route('admin.newsletter.index'), navigate: true);
        }

        $this->newsletter = $newsletter;
        $this->subject = $newsletter->subject;
        $this->content = $newsletter->content;
    }

    public function saveDraft()
    {
        $this->validate();

        $this->newsletter->update([
            'subject' => $this->subject,
            'content' => $this->content,
        ]);

        session()->flash('success', 'Newsletter draft updated.');
        return $this->redirect(route('admin.newsletter.index'), navigate: true);
    }

    public function sendNow()
    {
        $this->validate();

        $this->newsletter->update([
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => 'sending',
        ]);

        SendNewsletterJob::dispatch($this->newsletter);

        session()->flash('success', 'Newsletter broadcast started!');
        return $this->redirect(route('admin.newsletter.index'), navigate: true);
    }
};
?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Edit Newsletter Draft') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Refine your campaign before broadcasting it.') }}</flux:subheading>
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
                <flux:button variant="subtle" wire:click="saveDraft">{{ __('Update Draft') }}</flux:button>
                <flux:button variant="primary" wire:click="sendNow"
                    wire:confirm="Are you sure you want to send this newsletter to all subscribers NOW?">
                    {{ __('Blast to All Subscribers') }}
                </flux:button>
            </div>
        </form>
    </div>
</section>
