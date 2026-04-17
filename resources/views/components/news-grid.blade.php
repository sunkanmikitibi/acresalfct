 <section class="blog-layout1">
     <div class="container">
         <div class="row">
             <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
                 <div class="heading-layout2 text-center mb-50">
                     <h2 class="heading-subtitle">Our media Room</h2>
                     <h3 class="heading-title">Recent News & Activities</h3>
                 </div><!-- /heading -->
             </div><!-- /.col-xl-6 -->
         </div><!-- /.row -->
         <div class="row">
             <!-- Post Item #1 -->
             @foreach ($otherNews as $news)
                 <!-- Post Item #1 -->
                 <div class="col-sm-12 col-md-6 col-lg-4">
                     <div class="post-item">
                         <div class="post-img">
                             <div class="post-meta-cat">
                                 <a href="{{ route($news->category . '-news') }}">
                                     {{ strtoupper($news->category) }}
                                     News</a>
                             </div><!-- /.blog-meta-cat -->
                             <a href="{{ route('news.show', ['category' => $news->category, 'slug' => $news->slug]) }}">
                                 @if ($news->image_path)
                                     <img src="{{ Storage::url($news->image_path) }}" alt="{{ $news->title }}"
                                         loading="lazy" class="w-100" style="height:220px;object-fit:cover;">
                                 @else
                                     <img src="{{ asset('images/blog/grid/1.jpg') }}" alt="post image" loading="lazy"
                                         class="w-100" style="height:220px;object-fit:cover;">
                                 @endif
                             </a>
                             <a href="{{ route('news.show', ['category' => $news->category, 'slug' => $news->slug]) }}"
                                 class="btn btn-primary btn-more">
                                 <span>Read More</span>
                                 <i class="icon-arrow-right-up"> </i>
                             </a>
                         </div><!-- /.post-img -->
                         <div class="post-body">
                             <h4 class="post-title">
                                 <a
                                     href="{{ route('news.show', ['category' => $news->category, 'slug' => $news->slug]) }}">
                                     {{ Str::limit($news->title, 50, '...') }}
                                 </a>
                             </h4>
                             <p class="post-desc">
                                 {{ $news->except }}
                             </p>
                             <div class="post-meta d-flex align-items-center">
                                 <span class="post-meta-date">{{ $news->published_at->format('M d, Y') }}</span>

                             </div>
                         </div><!-- /.post-body -->
                     </div><!-- /.post-item -->
                 </div><!-- /.col-lg-4 -->
             @endforeach

             <div class="text-center mt-4">
                 <a href="{{ route('fct-news') }}" class="achievements-btn">
                     <span>View All</span>
                     <i class="fas fa-arrow-right"></i>
                 </a>
             </div>


         </div><!-- /.row -->
     </div><!-- /.container -->
 </section><!-- /.blog Grid -->
