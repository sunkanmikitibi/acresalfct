<x-site-layout>
    <section class="page-title page-title-layout1 bg-overlay bg-overlay-2 bg-parallax text-center"
        style="padding: 100px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="pagetitle-heading text-white">{{ $pageTitle }}</h1>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section>

    <section class="blog-grid pt-100 pb-50">
        <div class="container">
            <div class="row">
                @forelse($newsItems as $news)
                    <div class="col-sm-12 col-md-6 col-lg-4 mb-30">
                        <div class="post-item h-100 shadow-sm border-0 rounded overflow-hidden">
                            <div class="post-img bg-light">
                                <a href="{{ route('news.show', ['category' => $category, 'slug' => $news->slug]) }}">
                                    @if ($news->image_path)
                                        <img src="{{ Storage::url($news->image_path) }}" alt="{{ $news->title }}"
                                            class="img-fluid" style="height: 250px; object-fit: cover; width: 100%;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center"
                                            style="height: 250px; background-color: #f8f9fa;">
                                            <i class="icon-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    @endif
                                </a>
                            </div><!-- /.post-img -->
                            <div class="post-body p-4 bg-white d-flex flex-column h-100">
                                <div class="post-meta-cat mb-2">
                                    <span class="badge"
                                        style="background-color: #0d4a3a; color: white;">{{ strtoupper($news->category) }}</span>
                                </div><!-- /.blog-meta-cat -->
                                <h4 class="post-title"><a
                                        href="{{ route('news.show', ['category' => $category, 'slug' => $news->slug]) }}"
                                        style="font-size: 1.25rem; font-weight: 600; color: #1a1a1a;">{{ $news->title }}</a>
                                </h4>
                                <p class="post-desc text-muted mb-4">
                                    {{ $news->excerpt ?? Str::limit(strip_tags($news->content), 100) }}</p>
                                <div
                                    class="post-meta d-flex justify-content-between align-items-center mt-auto border-top pt-3">
                                    <span class="post-meta-date text-muted" style="font-size: 0.85rem;"><i
                                            class="fa fa-clock mr-1"></i>
                                        {{ $news->published_at ? $news->published_at->format('M d, Y') : '' }}</span>
                                    <a class="post-meta-author font-weight-bold"
                                        style="color: #2ba888; font-size: 0.85rem;"
                                        href="{{ route('news.show', ['category' => $category, 'slug' => $news->slug]) }}">READ
                                        MORE <i class="fa fa-arrow-right ml-1"></i></a>
                                </div>
                            </div><!-- /.post-body -->
                        </div><!-- /.post-item -->
                    </div><!-- /.col-lg-4 -->
                @empty
                    <div class="col-12">
                        <div class="alert alert-info py-4 text-center w-100 text-muted">
                            <i class="fa fa-info-circle mb-2 d-block mx-auto" style="font-size: 2rem;"></i>
                            No news items found for this category at the moment.
                        </div>
                    </div>
                @endforelse
            </div><!-- /.row -->
            <div class="row">
                <div class="col-12 text-center mt-4">
                    {{ $newsItems->links() }}
                </div>
            </div>
        </div><!-- /.container -->
    </section><!-- /.blog Grid -->
</x-site-layout>
