<?php

use App\Models\News;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Edit News')] class extends Component {
    use WithFileUploads;

    public News $news;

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
            'new_gallery_images' => 'nullable|array|max:10',
            'new_gallery_images.*' => 'image|max:2048',
        ]),
    ]
    public $new_gallery_images = [];

    public function mount(News $news)
    {
        $this->news = $news;
        $this->title = $news->title;
        $this->category = $news->category;
        $this->excerpt = $news->excerpt;
        $this->content = $news->content;
        $this->status = $news->status;
        $this->video_url = $news->video_url;
    }

    public function removeGalleryImage($index)
    {
        $currentGallery = $this->news->gallery_images ?? [];
        if (isset($currentGallery[$index])) {
            if (Storage::disk('public')->exists($currentGallery[$index])) {
                Storage::disk('public')->delete($currentGallery[$index]);
            }
            unset($currentGallery[$index]);
            // Re-index array so it stays a valid JSON array and not an object
            $this->news->update(['gallery_images' => array_values($currentGallery)]);
            $this->news->refresh();
        }
    }

    public function save()
    {
        $this->validate();

        $imagePath = $this->news->image_path;

        if ($this->image) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $this->image->store('news', 'public');
        }

        $galleryPaths = $this->news->gallery_images ?? [];
        if ($this->new_gallery_images) {
            foreach ($this->new_gallery_images as $img) {
                $galleryPaths[] = $img->store('news/gallery', 'public');
            }
        }

        // If status changed to published, set published_at. If changed to draft, unset it.
        $publishedAt = $this->news->published_at;
        if ($this->status === 'published' && $this->news->status !== 'published') {
            $publishedAt = now();
        } elseif ($this->status === 'draft') {
            $publishedAt = null;
        }

        $this->news->update([
            'title' => $this->title,
            'slug' => Str::slug($this->title) . '-' . $this->news->id,
            'category' => $this->category,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'image_path' => $imagePath,
            'status' => $this->status,
            'published_at' => $publishedAt,
            'video_url' => $this->video_url,
            'gallery_images' => count($galleryPaths) > 0 ? $galleryPaths : null,
        ]);

        $this->dispatch('news-updated');

        return $this->redirect(route('admin.news.index'), navigate: true);
    }
}; ?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Edit News Article') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Update the existing article and manage its media.') }}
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
                    <flux:input type="file" wire:model="image" :label="__('Update Featured Image')"
                        accept="image/*" />

                    @if ($image)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ __('New Image Preview:') }}</p>
                            <img src="{{ $image->temporaryUrl() }}"
                                class="h-32 object-cover rounded-lg border border-zinc-200 dark:border-zinc-700">
                        </div>
                    @elseif ($news->image_path)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ __('Current Image:') }}</p>
                            <img src="{{ Storage::url($news->image_path) }}"
                                class="h-32 object-cover rounded-lg border border-zinc-200 dark:border-zinc-700">
                        </div>
                    @endif
                </div>

                <div>
                    <flux:input type="file" wire:model="new_gallery_images" multiple
                        :label="__('Add Gallery Images (Optional)')" accept="image/*" />

                    @if ($new_gallery_images)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ count($new_gallery_images) }}
                                {{ __('New Selected:') }}</p>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($new_gallery_images as $gImage)
                                    <img src="{{ $gImage->temporaryUrl() }}"
                                        class="h-20 w-full object-cover rounded shadow-sm border border-zinc-200 dark:border-zinc-700">
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($news->gallery_images && count($news->gallery_images) > 0)
                        <div class="mt-4">
                            <p class="text-sm font-medium mb-2">{{ __('Current Gallery:') }}</p>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($news->gallery_images as $index => $savedImage)
                                    <div class="relative group">
                                        <img src="{{ Storage::url($savedImage) }}"
                                            class="h-20 w-full object-cover rounded border border-zinc-200 dark:border-zinc-700">
                                        <button type="button" wire:click="removeGalleryImage({{ $index }})"
                                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 shadow hover:bg-red-600 transition opacity-0 group-hover:opacity-100"
                                            title="Remove Image">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="subtle" :href="route('admin.news.index')" wire:navigate>{{ __('Cancel') }}
                </flux:button>
                <flux:button variant="primary" type="submit">{{ __('Update News') }}</flux:button>
            </div>
        </form>
    </div>
</section>
