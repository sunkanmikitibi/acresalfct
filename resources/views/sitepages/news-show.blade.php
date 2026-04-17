<x-site-layout>
    <section class="page-title page-title-layout1 bg-overlay bg-overlay-2 bg-parallax text-center"
        style="padding: 100px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="pagetitle-heading text-white">{{ strtoupper($news->category) }} News</h1>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>

    <section class="blog blog-single pt-100 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2">
                    <div class="post-item mb-0 shadow-sm rounded bg-white p-4 p-md-5">
                        <div class="mb-4">
                            <span class="badge mb-3"
                                style="background-color: #0d4a3a; color: white;">{{ strtoupper($news->category) }}</span>
                            <h1 class="post-title" style="font-size: 2.25rem; font-weight: 700; color: #1a1a1a;">
                                {{ $news->title }}</h1>
                            <div class="post-meta d-flex align-items-center mt-3 text-muted">
                                <span class="post-meta-date mr-4"><i class="fa fa-clock mr-2"></i>
                                    {{ $news->published_at ? $news->published_at->format('F d, Y') : '' }}</span>
                                <span class="post-meta-cat">
                                    <i class="fa fa-folder-open mr-2"></i>
                                    @if ($news->category == 'fct')
                                        <a class="text-muted" href="{{ route('fct-news') }}">FCT News</a>
                                    @elseif($news->category == 'fpmu')
                                        <a class="text-muted" href="{{ route('fpmu-news') }}">FPMU News</a>
                                    @else
                                        <a class="text-muted" href="{{ route('state-news') }}">State News</a>
                                    @endif
                                </span>
                            </div><!-- /.post-meta -->
                        </div>

                        @if ($news->image_path)
                            <div class="post-img mb-5 text-center bg-light rounded">
                                <img src="{{ Storage::url($news->image_path) }}" alt="{{ $news->title }}"
                                    class="img-fluid rounded shadow-sm" style="max-height: 500px; object-fit: cover;">
                            </div><!-- /.post-img -->
                        @endif

                        <div class="post-desc" style="font-size: 1.1rem; line-height: 1.8; color: #4a4a4a;">
                            {!! nl2br(e($news->content)) !!}
                        </div><!-- /.post-desc -->

                        @if ($news->video_url)
                            @php
                                $embedUrl = $news->video_url;
                                if (str_contains($embedUrl, 'youtube.com/watch?v=')) {
                                    $embedUrl = str_replace('youtube.com/watch?v=', 'youtube.com/embed/', $embedUrl);
                                    $embedUrl = explode('&', $embedUrl)[0];
                                } elseif (str_contains($embedUrl, 'youtu.be/')) {
                                    $embedUrl = str_replace('youtu.be/', 'youtube.com/embed/', $embedUrl);
                                    $embedUrl = explode('?', $embedUrl)[0];
                                }
                            @endphp
                            <div class="mt-5 video-container">
                                <h3 class="mb-4" style="font-size: 1.5rem; font-weight: 600;">Related Video</h3>
                                <div class="embed-responsive embed-responsive-16by9 rounded shadow-sm"
                                    style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%;">
                                    <iframe src="{{ $embedUrl }}"
                                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
                                        allowfullscreen
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                                </div>
                            </div>
                        @endif

                        @if ($news->gallery_images && count($news->gallery_images) > 0)
                            <div class="mt-5 pt-4 border-top">
                                <h3 class="mb-4" style="font-size: 1.5rem; font-weight: 600;">Photo Gallery</h3>
                                <div class="row">
                                    @foreach ($news->gallery_images as $galleryImage)
                                        <div class="col-6 col-md-4 col-lg-3 mb-4">
                                            <a href="{{ Storage::url($galleryImage) }}" target="_blank"
                                                class="d-block overflow-hidden rounded shadow-sm h-100">
                                                <img src="{{ Storage::url($galleryImage) }}" alt="Gallery image"
                                                    class="img-fluid w-100 h-100 object-cover"
                                                    style="object-fit: cover; min-height: 150px; max-height: 150px;">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-5 pt-4 border-top text-center">
                            <a href="{{ url()->previous() }}" class="btn"
                                style="background-color: #2ba888; color: white; padding: 10px 25px; border-radius: 4px;">
                                <i class="fa fa-arrow-left mr-2"></i> Back to News
                            </a>
                        </div>
                    </div><!-- /.post-item -->
                </div><!-- /.col-lg-8 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog Single -->
</x-site-layout>
