@include('frontend.partials.header')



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

                    <span class="avenir-breadcrumb-current">
                        Blog
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
            INNER PAGE BREADCRUMB END
        ========================================================= -->

    <!-- =========================================================
     BLOG LISTING SECTION
========================================================= -->

    <section class="avenir-blog-listing">

        <div class="avenir-container">

            <div class="avenir-blog-grid" id="avenirBlogGrid">
                @if ($blogs->isNotEmpty())
                {{-- BLOGS FROM ADMIN PANEL (Admin > Blogs) --}}
                @foreach ($blogs as $blog)
                <article class="avenir-blog-card" data-aos="fade-up" @if ($loop->index % 3) data-aos-delay="{{ ($loop->index % 3) * 80 }}" @endif data-aos-duration="850">

                    <!-- IMAGE -->
                    <a href="{{ route('blog.show', $blog->slug) }}" class="avenir-blog-image" aria-label="Read blog">

                        <img src="{{ $blog->image_url ?: asset('assets/images/blog/blog-1.jpg') }}" alt="{{ $blog->title }}">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <!-- CONTENT -->
                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">
                            <span>{{ $blog->created_at?->format('d F Y') }}</span>
                        </div>


                        <!-- TITLE -->
                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog.show', $blog->slug) }}">
                                {{ $blog->title }}
                            </a>

                        </h2>


                        <!-- DESCRIPTION -->
                        <p class="avenir-blog-description">
                            {{ $blog->excerpt(150) }}
                        </p>


                        <!-- READ MORE -->
                        <a href="{{ route('blog.show', $blog->slug) }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>
                @endforeach
                @else
                {{-- DEFAULT STATIC BLOGS (shown until blogs are added in admin) --}}

                <!-- =================================================
                 BLOG 1
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-duration="850">

                    <!-- IMAGE -->
                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image" aria-label="Read blog">

                        <img src="{{ asset('assets/images/blog/blog-1.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <!-- CONTENT -->
                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">
                            <span>05 October 2026</span>
                        </div>


                        <!-- TITLE -->
                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Building Curiosity Beyond the Classroom
                            </a>

                        </h2>


                        <!-- DESCRIPTION -->
                        <p class="avenir-blog-description">
                            Discover how meaningful learning experiences encourage
                            students to explore ideas, ask questions and develop
                            confidence beyond textbooks.
                        </p>


                        <!-- READ MORE -->
                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>


                <!-- =================================================
                 BLOG 2
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-delay="80" data-aos-duration="850">

                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image">

                        <img src="{{ asset('assets/images/blog/blog-2.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">
                            <span>01 October 2026</span>
                        </div>


                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Learning Through Exploration and Experience
                            </a>

                        </h2>


                        <p class="avenir-blog-description">
                            Experiential learning helps children connect classroom
                            concepts with real-world situations through observation,
                            projects and active participation.
                        </p>


                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>
                    </div>

                </article>


                <!-- =================================================
                 BLOG 3
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="850">

                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image">

                        <img src="{{ asset('assets/images/blog/blog-3.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">
                            <span>25 September 2026</span>
                        </div>


                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Preparing Students for a Changing World
                            </a>

                        </h2>


                        <p class="avenir-blog-description">
                            Modern education develops communication, creativity,
                            problem-solving and independent thinking alongside a
                            strong academic foundation.
                        </p>


                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>


                <!-- =================================================
                 BLOG 4
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-duration="850">

                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image">

                        <img src="{{ asset('assets/images/blog/blog-4.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">

                            <span>22 September 2026</span>

                        </div>


                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Why Communication Skills Matter in School
                            </a>

                        </h2>


                        <p class="avenir-blog-description">
                            Strong communication helps students express ideas,
                            participate confidently and collaborate effectively
                            inside and outside the classroom.
                        </p>


                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>


                <!-- =================================================
                 BLOG 5
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-delay="80" data-aos-duration="850">

                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image">

                        <img src="{{ asset('assets/images/blog/blog-5.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">

                            <span>17 September 2026</span>

                        </div>


                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Developing Confidence Through Student Activities
                            </a>

                        </h2>


                        <p class="avenir-blog-description">
                            Activities beyond academics provide students with
                            opportunities to discover strengths, build teamwork and
                            grow into confident individuals.
                        </p>


                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>


                <!-- =================================================
                 BLOG 6
            ================================================== -->

                <article class="avenir-blog-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="850">

                    <a href="{{ route('blog-detail') }}" class="avenir-blog-image">

                        <img src="{{ asset('assets/images/blog/blog-6.jpg') }}" alt="Avenir International School Blog">

                        <span class="avenir-blog-image-overlay"></span>

                        <span class="avenir-blog-image-arrow">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                    </a>


                    <div class="avenir-blog-card-content">

                        <div class="avenir-blog-date">

                            <span>15 September 2026</span>

                        </div>


                        <h2 class="avenir-blog-title">

                            <a href="{{ route('blog-detail') }}">
                                Creating Independent and Responsible Learners
                            </a>

                        </h2>


                        <p class="avenir-blog-description">
                            Giving students responsibility for their learning helps
                            build independence, decision-making ability and a
                            stronger sense of purpose.
                        </p>


                        <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Read More
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </a>

                    </div>

                </article>

                

                @endif
            </div>


            <!-- =================================================
     DYNAMIC BLOG PAGINATION
================================================= -->

            <nav class="avenir-blog-pagination" id="avenirBlogPagination" aria-label="Blog pagination"></nav>

        </div>

    </section>

    
@include('frontend.partials.footer')
    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>