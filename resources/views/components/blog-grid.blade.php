 

@if ($recentNews->isNotEmpty())
    <section class="blog-layout2">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="heading-layout2">
                        <h2 class="heading-title mb-50">Recent News And Articles</h2>
                    </div>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
            <div class="row">
                @if ($featuredNews)
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                        <!-- Post Item featured -->
                        <div class="post-item featured-post h-100">
                            <div class="bg-img">
                                @if ($featuredNews->image_path)
                                    <img src="{{ Storage::url($featuredNews->image_path) }}"
                                        alt="{{ $featuredNews->title }}">
                                @else
                                    <img src="{{ asset('images/blog/single/4.jpg') }}" alt="post image">
                                @endif
                            </div>
                            <div class="post-body">
                                <div class="post-meta-cat">
                                    <a href="{{ route($featuredNews->category . '-news') }}">
                                        {{ strtoupper($featuredNews->category) }}
                                        News</a>
                                </div><!-- /.blog-meta-cat -->
                                <h4 class="post-title">
                                    <a
                                        href="{{ route('news.show', ['category' => $featuredNews->category, 'slug' => $featuredNews->slug]) }}">
                                        {{ $featuredNews->title }}
                                    </a>
                                </h4>
                                <p class="post-desc">
                                    {{ $featuredNews->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($featuredNews->content), 150) }}
                                </p>
                                <div class="post-meta d-flex align-items-center mt-0">
                                    <span
                                        class="post-meta-date">{{ $featuredNews->published_at ? $featuredNews->published_at->format('M d, Y') : '' }}</span>
                                </div>
                            </div><!-- /.post-body -->
                        </div><!-- /.post-item -->
                    </div><!-- /.col-xl-7 -->
                @endif

                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-5">
                    <div class="posts-wrap">
                        @foreach ($otherNews as $news)
                            <!-- Post Item -->
                            <div class="post-item">
                                <div class="post-body">
                                    <div class="post-meta-cat">
                                        <a href="{{ route($news->category . '-news') }}">
                                            {{ strtoupper($news->category) }}
                                            News</a>
                                    </div><!-- /.blog-meta-cat -->
                                    <h4 class="post-title">
                                        <a
                                            href="{{ route('news.show', ['category' => $news->category, 'slug' => $news->slug]) }}">
                                            {{ $news->title }}
                                        </a>
                                    </h4>
                                    <div class="post-meta d-flex align-items-center border-top-0 pt-0 mt-0">
                                        <span
                                            class="post-meta-date">
                                            {{ $news->published_at ? $news->published_at->format('d M Y') : '' }}
                                        </span>
                                    </div>
                                </div><!-- /.post-body -->
                            </div><!-- /.post-item -->
                        @endforeach

                        <a href="{{ route('fct-news') }}" class="btn btn-primary btn-wide mt-4">
                            <span> Check All Blog Posts </span>
                            <i class="icon-arrow-right-up rotate-right-45"></i>
                        </a>
                    </div><!-- /.posts-wrap -->
                </div><!-- /.col-xl-5 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-Grid -->
@endif
