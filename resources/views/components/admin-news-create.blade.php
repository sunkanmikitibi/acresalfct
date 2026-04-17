<?php

use App\Models\News;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Create News')] class extends Component {
    use WithFileUploads;

    #[Validate('required|min:3|max:255')]
    public string $title = '';

    #[Validate('required|in:fct,fpmu,state')]
    public string $category = 'fct';

    #[Validate('nullable|string|max:500')]
    public ?string $excerpt = null;

    #[Validate('required|string|min:10')]
    public string $content = '';

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[Validate('required|in:draft,published')]
    public string $status = 'draft';

    #[Validate('nullable|string|url|max:255')]
    public ?string $video_url = null;

    #[
        Validate([
            'gallery_images' => 'nullable|array|max:10',
            'gallery_images.*' => 'image|max:2048',
        ]),
    ]
    public $gallery_images = [];

    public function save()
    {
        $this->validate();

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('news', 'public');
        }

        $galleryPaths = [];
        if ($this->gallery_images) {
            foreach ($this->gallery_images as $img) {
                $galleryPaths[] = $img->store('news/gallery', 'public');
            }
        }

        News::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title) . '-' . time(),
            'category' => $this->category,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'image_path' => $imagePath,
            'status' => $this->status,
            'published_at' => $this->status === 'published' ? now() : null,
            'video_url' => $this->video_url,
            'gallery_images' => count($galleryPaths) > 0 ? $galleryPaths : null,
        ]);

        $this->dispatch('news-created');

        return $this->redirect(route('admin.news.index'), navigate: true);
    }
}; ?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Create News Article') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('Add a new article or press release to the system with optional media.') }}
            </flux:subheading>
        </div>
        <flux:button variant="subtle" :href="route('admin.news.index')" wire:navigate icon="arrow-left">
            {{ __('Back to News') }}</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
        <form wire:submit="save" class="space-y-6">

            <flux:input wire:model="title" :label="__('Title')" placeholder="{{ __('Enter news title') }}" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:select wire:model="category" :label="__('Category')">
                    <flux:select.option value="fct">{{ __('FCT News') }}</flux:select.option>
                    <flux:select.option value="fpmu">{{ __('FPMU News') }}</flux:select.option>
                    <flux:select.option value="state">{{ __('State News') }}</flux:select.option>
                </flux:select>

                <flux:select wire:model="status" :label="__('Status')">
                    <flux:select.option value="draft">{{ __('Draft') }}</flux:select.option>
                    <flux:select.option value="published">{{ __('Published') }}</flux:select.option>
                </flux:select>
            </div>

            <flux:textarea wire:model="excerpt" :label="__('Excerpt (Optional)')"
                placeholder="{{ __('A short summary of the article.') }}" rows="2" />

            <flux:textarea wire:model="content" :label="__('Content')" placeholder="{{ __('Full news content...') }}"
                rows="8" required />

            <flux:input wire:model="video_url" type="url" :label="__('Video URL (Optional)')"
                placeholder="{{ __('e.g., https://www.youtube.com/watch?v=...') }}" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <flux:input type="file" wire:model="image" :label="__('Featured Image')" accept="image/*" />
                    @if ($image)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ __('Image Preview:') }}</p>
                            <img src="{{ $image->temporaryUrl() }}"
                                class="h-32 object-cover rounded-lg border border-zinc-200 dark:border-zinc-700">
                        </div>
                    @endif
                </div>

                <div>
                    <flux:input type="file" wire:model="gallery_images" multiple
                        :label="__('Gallery Images (Optional)')" accept="image/*" />
                    @if ($gallery_images)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ count($gallery_images) }}
                                {{ __('Images Selected:') }}</p>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($gallery_images as $gImage)
                                    <img src="{{ $gImage->temporaryUrl() }}"
                                        class="h-20 w-full object-cover rounded shadow-sm border border-zinc-200 dark:border-zinc-700">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="subtle" :href="route('admin.news.index')" wire:navigate>{{ __('Cancel') }}
                </flux:button>
                <flux:button variant="primary" type="submit">{{ __('Save News') }}</flux:button>
            </div>
        </form>
    </div>
</section>
