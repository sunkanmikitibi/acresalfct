<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img">
            @if ($gallery->image_path)
                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}">
            @else
                <img src="{{ asset('images/page-titles/6.jpg') }}" alt="background">
            @endif
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">{{ Str::limit($gallery->title, 20) }}</h1>

                    <nav>
                        <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="/">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('photo-gallery') }}">Gallery</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($gallery->title, 20) }}
                            </li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ========================
       Gallery Detail
    =========================== -->
    <section class="gallery-detail pt-100 pb-100">
        <div class="container">
            <div class="row">
                @if ($gallery->description)
                    <div class="col-12">
                        <div class="gallery-body p-4 bg-white d-flex flex-column h-100">
                            <h4 class="gallery-title">
                                <a href="{{ route('photo-gallery.show', $gallery) }}"
                                    style="font-size: 1.1rem; font-weight: 600; color: #1a1a1a; text-decoration: none;">
                                    {{ $gallery->title }}
                                </a>
                            </h4>
                            <p class="gallery-desc text-muted mb-4" style="font-size: 0.9rem;">
                                {{ Str::limit(strip_tags($gallery->description), 100) }}
                            </p>
                            <div
                                class="gallery-meta d-flex justify-content-between align-items-center mt-auto border-top pt-3">
                                <span class="gallery-date text-muted" style="font-size: 0.85rem;">
                                    <i class="fa fa-calendar mr-1"></i>
                                    {{ $gallery->published_at ? $gallery->published_at->format('M d, Y') : '' }}
                                </span>
                            </div>
                        </div><!-- /.gallery-body -->
                    </div>
                @endif
                @php
                    $images = $gallery->images;
                @endphp
                @if ($images->count())
                    <div class="col-12">
                        <div x-data="{
                            images: @js(
    $images->map(
        fn($img) => [
            'src' => Storage::url($img->image_path),
            'caption' => $img->caption,
        ],
    ),
),
                            current: 0,
                            prev() { this.current = (this.current === 0) ? this.images.length - 1 : this.current - 1 },
                            next() { this.current = (this.current === this.images.length - 1) ? 0 : this.current + 1 }
                        }" class="w-100 d-flex flex-column align-items-center">
                            <div class="position-relative" style="width: 100%; max-width: 600px;">
                                <template x-if="images.length">
                                    <div>
                                        <img :src="images[current].src" class="img-fluid w-100 object-cover rounded"
                                            style="height: 400px;" alt="Gallery Image">
                                        <template x-if="images[current].caption">
                                            <div class="gallery-caption p-2 bg-light text-center text-muted small mt-2"
                                                x-text="images[current].caption"></div>
                                        </template>
                                        <button @click="prev" class="btn btn-light position-absolute"
                                            style="top: 50%; left: 0; transform: translateY(-50%);">&#8592;</button>
                                        <button @click="next" class="btn btn-light position-absolute"
                                            style="top: 50%; right: 0; transform: translateY(-50%);">&#8594;</button>
                                    </div>
                                </template>
                                <div class="d-flex justify-content-center mt-2">
                                    <template x-for="(img, idx) in images" :key="idx">
                                        <button @click="current = idx"
                                            :class="{ 'bg-primary': current === idx, 'bg-secondary': current !== idx }"
                                            class="mx-1 rounded-circle border-0"
                                            style="width: 12px; height: 12px;"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-12">
                        <div class="alert alert-info py-4 text-center w-100 text-muted">
                            No images in this gallery yet.
                        </div>
                    </div>
                @endif
            </div><!-- /.row -->

            <div class="row mt-50">
                <div class="col-12 text-center">
                    <a href="{{ route('photo-gallery') }}" class="btn btn-primary">
                        <span>Back to All Galleries</span>
                        <i class="icon-arrow-left ml-2"></i>
                    </a>
                </div>
            </div>
        </div><!-- /.container -->
    </section>
</x-site-layout>
