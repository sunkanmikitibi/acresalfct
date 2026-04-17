<x-site-layout>
    <!-- ========================
       page title
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
        <div class="bg-img"><img src="assets/images/page-titles/6.jpg" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6 offset-xl-3">
                    <h1 class="pagetitle-heading">Our Gallery</h1>
                    <p class="pagetitle-desc">
                    </p>
                    <div class="d-flex flex-wrap align-items-center justify-content-center">

                    </div>
                    <nav>
                        <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                            <li class="breadcrumb-item">
                                <a href="/">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                        </ol>
                    </nav>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.page-title -->

    <!-- ========================
       Photo Gallery Grid
    =========================== -->
    <section class="gallery-grid pt-100 pb-50">
        <div class="container">
            <div class="row">
                @forelse($galleries as $gallery)
                    <div class="col-sm-12 col-md-6 col-lg-4 mb-30">
                        <div class="gallery-item h-100 shadow-sm border-0 rounded overflow-hidden position-relative">
                            <div class="gallery-img bg-light position-relative">
                                <a href="{{ route('photo-gallery.show', $gallery) }}"
                                    class="d-block position-relative overflow-hidden" style="height: 280px;">
                                    @if ($gallery->image_path)
                                        <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}"
                                            class="img-fluid w-100"
                                            style="height: 280px; object-fit: cover; transition: transform 0.3s ease;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center w-100"
                                            style="height: 280px; background-color: #f8f9fa;">
                                            <i class="icon-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    @endif
                                </a>
                                <div class="gallery-overlay position-absolute top-0 start-0 w-100 h-100"
                                    style="background: rgba(0,0,0,0.3); opacity: 0; transition: opacity 0.3s ease;">
                                </div>
                            </div><!-- /.gallery-img -->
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
                        </div><!-- /.gallery-item -->
                    </div><!-- /.col-lg-4 -->
                @empty
                    <div class="col-12">
                        <div class="alert alert-info py-4 text-center w-100 text-muted">
                            <i class="fa fa-info-circle mb-2 d-block mx-auto" style="font-size: 2rem;"></i>
                            No photo galleries available at the moment.
                        </div>
                    </div>
                @endforelse
            </div><!-- /.row -->
            @if ($galleries->hasPages())
                <div class="row">
                    <div class="col-12 text-center mt-4">
                        {{ $galleries->links() }}
                    </div>
                </div>
            @endif
        </div><!-- /.container -->
    </section><!-- /.gallery-grid -->
</x-site-layout>
