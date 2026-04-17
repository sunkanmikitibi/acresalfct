<?php

use App\Models\Gallery;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Create Gallery')] class extends Component {
    use WithFileUploads;

    #[Validate('required|min:3|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:1000')]
    public ?string $description = null;

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[
        Validate([
            'images' => 'nullable|array|max:20',
            'images.*' => 'image|max:2048',
        ]),
    ]
    public array $images = [];

    #[Validate('required|in:draft,published')]
    public string $status = 'draft';

    #[Validate('nullable|in:a,b,c')]
    public ?string $component = null;

    public function save(): mixed
    {
        $this->validate();

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('galleries', 'public');
        }

        $gallery = Gallery::create([
            'title' => $this->title,
            'slug' => Str::slug($this->title) . '-' . time(),
            'description' => $this->description,
            'image_path' => $imagePath,
            'status' => $this->status,
            'component' => $this->component,
            'published_at' => $this->status === 'published' ? now() : null,
        ]);

        if ($this->images) {
            foreach ($this->images as $index => $imageFile) {
                $path = $imageFile->store('galleries', 'public');

                $gallery->images()->create([
                    'image_path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        $this->dispatch('gallery-created');

        return $this->redirect(route('admin.gallery.index'), navigate: true);
    }
}; ?>

<section class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8 w-full">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">{{ __('Create Gallery') }}</flux:heading>
            <flux:subheading size="lg">
                {{ __('Add a new photo gallery collection to the system.') }}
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
                    <img src="{{ $image->temporaryUrl() }}" alt="preview"
                        class="max-w-xs rounded-lg border border-zinc-200 dark:border-zinc-700">
                </div>
            @endif

            <flux:separator variant="subtle" />

            <div>
                <flux:field>
                    <flux:label>{{ __('Gallery Images') }}</flux:label>
                    <flux:input wire:model="images" type="file" accept="image/*" multiple />
                    <flux:error name="images" />
                    <flux:error name="images.*" />
                </flux:field>
            </div>

            @if ($images)
                <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach ($images as $img)
                        <div
                            class="relative group aspect-square rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700">
                            <img src="{{ $img->temporaryUrl() }}" alt="preview" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="flex gap-2">
                <flux:button type="submit" variant="primary">{{ __('Create Gallery') }}</flux:button>
                <flux:button type="button" variant="subtle" :href="route('admin.gallery.index')" wire:navigate>
                    {{ __('Cancel') }}</flux:button>
            </div>
        </form>
    </div>
</section>
