<?php

use App\Models\Gallery;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Edit Gallery')] class extends Component {
    use WithFileUploads;

    public Gallery $gallery;

    #[Validate('required|min:3|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:1000')]
    public ?string $description = null;

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[
        Validate([
            'new_images' => 'nullable|array|max:20',
            'new_images.*' => 'image|max:2048',
        ]),
    ]
    public array $new_images = [];

    #[Validate('required|in:draft,published')]
    public string $status = 'draft';

    #[Validate('nullable|in:a,b,c')]
    public ?string $component = null;

    public function mount(Gallery $gallery): void
    {
        $this->gallery = $gallery->load('images');
        $this->title = $this->gallery->title;
        $this->description = $this->gallery->description;
        $this->status = $this->gallery->status;
        $this->component = $this->gallery->component;
    }

    public function deleteImage(int $imageId): void
    {
        $image = $this->gallery->images()->findOrFail($imageId);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        $image->delete();

        $this->gallery->load('images');
        $this->dispatch('image-deleted');
    }

    public function save(): mixed
    {
        $this->validate();

        $imagePath = $this->gallery->image_path;
        if ($this->image) {
            if ($imagePath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $this->image->store('galleries', 'public');
        }

        $this->gallery->update([
            'title' => $this->title,
            'description' => $this->description,
            'image_path' => $imagePath,
            'status' => $this->status,
            'component' => $this->component,
            'published_at' => $this->status === 'published' ? $this->gallery->published_at ?? now() : null,
        ]);

        if ($this->new_images) {
            $lastOrder = $this->gallery->images()->max('sort_order') ?? -1;
            foreach ($this->new_images as $index => $imageFile) {
                $path = $imageFile->store('galleries', 'public');

                $this->gallery->images()->create([
                    'image_path' => $path,
                    'sort_order' => $lastOrder + $index + 1,
                ]);
            }
            $this->new_images = [];
        }

        $this->dispatch('gallery-updated');

        return $this->redirect(route('admin.gallery.index'), navigate: true);
    }
}; ?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Edit Gallery') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('Update gallery information and details.') }}
            </flux:subheading>
        </div>
        <flux:button variant="subtle" :href="route('admin.gallery.index')" wire:navigate icon="arrow-left">
            {{ __('Back to Gallery') }}</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
        <form wire:submit="save" class="space-y-6">

            <flux:input wire:model="title" :label="__('Title')" placeholder="{{ __('Enter gallery title') }}"
                required />

            <flux:textarea wire:model="description" :label="__('Description')"
                placeholder="{{ __('Enter gallery description') }}" rows="4" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <flux:select wire:model="component" :label="__('Component')">
                    <flux:select.option value="">{{ __('Select Component...') }}</flux:select.option>
                    <flux:select.option value="a">{{ __('Component A - Watershed & Ecosystems') }}
                    </flux:select.option>
                    <flux:select.option value="b">{{ __('Component B - Community Landscape Restoration') }}
                    </flux:select.option>
                    <flux:select.option value="c">{{ __('Component C - Institutional Capacity') }}
                    </flux:select.option>
                </flux:select>
                <flux:select wire:model="status" :label="__('Status')">
                    <flux:select.option value="draft">{{ __('Draft') }}</flux:select.option>
                    <flux:select.option value="published">{{ __('Published') }}</flux:select.option>
                </flux:select>
            </div>

            <div>
                <flux:field>
                    <flux:label>{{ __('Cover Image') }}</flux:label>
                    <flux:input wire:model="image" type="file" accept="image/*" />
                    <flux:error name="image" />
                </flux:field>
            </div>

            @if ($image)
                <div class="mt-4">
                    <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">{{ __('New Image') }}</p>
                    <img src="{{ $image->temporaryUrl() }}" alt="preview"
                        class="max-w-xs rounded-lg border border-zinc-200 dark:border-zinc-700">
                </div>
            @elseif ($gallery->image_path)
                <div class="mt-4">
                    <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">{{ __('Current Image') }}</p>
                    <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}"
                        class="max-w-xs rounded-lg border border-zinc-200 dark:border-zinc-700">
                </div>
            @endif

            <flux:separator variant="subtle" />

            <div>
                <flux:heading size="lg" class="mb-4">{{ __('Gallery Images') }}</flux:heading>

                @if ($gallery->images->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-6">
                        @foreach ($gallery->images as $img)
                            <div class="relative group aspect-square rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700"
                                wire:key="img-{{ $img->id }}">
                                <img src="{{ Storage::url($img->image_path) }}" alt="gallery image"
                                    class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <flux:button size="sm" variant="danger" icon="trash"
                                        wire:click="deleteImage({{ $img->id }})"
                                        wire:confirm="{{ __('Are you sure you want to delete this image?') }}" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <flux:field>
                    <flux:label>{{ __('Upload More Images') }}</flux:label>
                    <flux:input wire:model="new_images" type="file" accept="image/*" multiple />
                    <flux:error name="new_images" />
                    <flux:error name="new_images.*" />
                </flux:field>

                @if ($new_images)
                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach ($new_images as $img)
                            <div
                                class="relative group aspect-square rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                                <img src="{{ $img->temporaryUrl() }}" alt="preview"
                                    class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex gap-2">
                <flux:button type="submit" variant="primary">{{ __('Update Gallery') }}</flux:button>
                <flux:button type="button" variant="subtle" :href="route('admin.gallery.index')" wire:navigate>
                    {{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</section>
