@props(['gallery'])
<div class="gallery-item-component">
    <div class="gallery-img-component">
        <a href="{{ route('photo-gallery.show', $gallery) }}" class="gallery-link-component"
            style="display: block; height: 240px; overflow: hidden; border-radius: 8px;">
            @if ($gallery->image_path)
                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="img-fluid"
                    style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center"
                    style="width: 100%; height: 100%;">
                    No Image
                </div>
            @endif
        </a>
    </div>
    <div class="gallery-caption-component mt-2 text-center">
        {{ $gallery->title }}
    </div>
</div>
