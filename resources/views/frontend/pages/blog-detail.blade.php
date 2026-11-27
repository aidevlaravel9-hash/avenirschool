@include('frontend.partials.header', [
    'metaTitle'       => $blog->meta_title ?: $blog->title . ' | Avenir International School',
    'metaDescription' => $blog->meta_description ?: $blog->excerpt(160),
    'metaKeyword'     => $blog->meta_keyword,
    'headCode'        => $blog->head_code,
    'bodyCode'        => $blog->body_code,
])


    <!-- =========================================================
        INNER PAGE BREADCRUMB START
    ========================================================= -->

    <section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">

        <!-- Overlay -->
        <div class="avenir-breadcrumb-overlay"></div>


        <div class="avenir-container">

            <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">

                

                <!-- PAGE TITLE -->
                <h1 class="avenir-breadcrumb-title">
                    Blog
                </h1>

                <!-- BREADCRUMB -->
                <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">

                    <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home">
                        <i class="fa-solid fa-house"></i>
                    </a>

                    <span class="avenir-breadcrumb-separator">
                        <i class="fa-solid fa-angle-right"></i>
                    </span>

                    <a href="{{ route('blog') }}" class="avenir-breadcrumb-link">
                        Blog
                    </a>

                    <span class="avenir-breadcrumb-separator">
                        <i class="fa-solid fa-angle-right"></i>
                    </span>

                    <span class="avenir-breadcrumb-current">
                        {{ $blog->title }}
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
        INNER PAGE BREADCRUMB END
    ========================================================= -->

    <!-- =========================================================
     BLOG DETAIL SECTION START
========================================================= -->

    <section class="avenir-blog-detail-section">

        <div class="avenir-container">

            <div class="avenir-blog-detail-layout">

                <!-- =================================================
                 LEFT : BLOG DETAIL
            ================================================== -->

                <main class="avenir-blog-detail-main" data-aos="fade-up" data-aos-duration="900">

                    <!-- BLOG HEADER -->
                    <header class="avenir-blog-detail-header">

                        <!-- DATE -->
                        <div class="avenir-blog-detail-date">
                            <p>{{ $blog->created_at?->format('d F Y') }}</p>
                        </div>

                        <!-- MAIN TITLE -->
                        <h1 class="avenir-blog-detail-title">
                            {{ $blog->title }}
                        </h1>

                    </header>


                    <!-- =================================================
                     FEATURED IMAGE
                ================================================== -->

                    @if ($blog->image_url)
                    <div class="avenir-blog-detail-featured-image">

                        <img src="{{ $blog->image_url ?: asset('assets/images/blog/blog-1.jpg') }}" alt="{{ $blog->title }}">

                    </div>
                    @endif


                    <!-- =================================================
                     DYNAMIC EDITOR CONTENT
                     
                     Laravel Example Later:
                     @{!! $blog->description !!}
                ================================================== -->

                    <div class="avenir-blog-detail-body">
                        {!! $blog->description !!}
                    </div>

                </main>


                <!-- =================================================
                 RIGHT : RELATED BLOGS
            ================================================== -->

                @if ($recent->isNotEmpty())
                <aside class="avenir-related-blog-sidebar" data-aos="fade-left" data-aos-duration="900"
                    data-aos-delay="100">

                    <!-- SIDEBAR TITLE -->
                    <div class="avenir-related-blog-heading">

                        <span class="avenir-related-blog-heading-line"></span>

                        <div>
                            <small>More to Explore</small>

                            <h2>
                                Related Blogs
                            </h2>
                        </div>

                    </div>

                    @foreach ($recent as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="avenir-related-blog-card">

                        <div class="avenir-related-blog-image">

                            <img src="{{ $post->image_url ?: asset('assets/images/blog/blog-2.jpg') }}" alt="{{ $post->title }}">

                            <span class="avenir-related-blog-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>

                        </div>


                        <div class="avenir-related-blog-content">

                            <span class="avenir-related-blog-date">
                                {{ $post->created_at?->format('d F Y') }}
                            </span>

                            <h3>
                                {{ $post->title }}
                            </h3>

                        </div>

                    </a>
                    @endforeach

                </aside>
                @endif

            </div>

        </div>

    </section>

    <!-- =========================================================
     BLOG DETAIL SECTION END
========================================================= -->

    
@include('frontend.partials.footer')
    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>