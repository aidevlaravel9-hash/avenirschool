@include('frontend.partials.header')


    <!-- =========================================================
        INNER PAGE BREADCRUMB START
    ========================================================= -->

    <section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">

        <!-- Overlay -->
        <div class="avenir-breadcrumb-overlay"></div>


        <div class="avenir-container">

            <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">

                <!-- SMALL LABEL -->
                <div class="avenir-breadcrumb-kicker">

                   

                </div>

                <!-- PAGE TITLE -->
                <h1 class="avenir-breadcrumb-title">
                    Video Gallery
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
                        Video Gallery
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
        INNER PAGE BREADCRUMB END
    ========================================================= -->

    <!-- =========================================================
     VIDEO GALLERY SECTION START
========================================================= -->

    <section class="avenir-video-gallery-section">
        <div class="avenir-container">
            <div class="avenir-video-gallery-grid">
                @if ($videos->isNotEmpty())
                {{-- VIDEOS FROM ADMIN PANEL (Admin > Video Gallery) --}}
                @foreach ($videos as $video)
                <article class="avenir-video-card" data-aos="fade-up" @if ($loop->index % 3) data-aos-delay="{{ ($loop->index % 3) * 80 }}" @endif data-aos-duration="850">
                    <div class="avenir-video-frame">
                        <iframe src="{{ $video->embed_url }}"
                            title="{{ $video->title }}" loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                    <div class="avenir-video-content">
                        <span class="avenir-video-title-line"></span>
                        <h2>
                            {{ $video->title }}
                        </h2>
                    </div>
                </article>
                @endforeach
                @else

                <!-- =================================================
                 VIDEO 1
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/Vs8Uv-2W8-0?si=zkOqCFLTuuzezQZL"
                            title="Avenir Annual Day Celebration" loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Going back to school
                        </h2>

                    </div>

                </article>

                <!-- =================================================
                 VIDEO 2
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-delay="80" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/6TkpxQoNy50?si=oJW2cCasGGcXaawh"
                            title="Avenir Sports Day" loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Kids show that knowledge
                        </h2>

                    </div>

                </article>

                <!-- =================================================
                 VIDEO 3
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_3" title="Avenir Science Exhibition"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Science Exhibition
                        </h2>

                    </div>

                </article>

                <!-- =================================================
                 VIDEO 4
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_4" title="Avenir Cultural Celebration"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Cultural Celebration
                        </h2>

                    </div>

                </article>

                <!-- =================================================
                 VIDEO 5
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-delay="80" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_5" title="Avenir Student Activities"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Student Activities
                        </h2>

                    </div>

                </article>

                <!-- =================================================
                 VIDEO 6
            ================================================== -->
                <article class="avenir-video-card" data-aos="fade-up" data-aos-delay="160" data-aos-duration="850">

                    <div class="avenir-video-frame">

                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_6" title="Avenir Campus Life" loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>

                    </div>


                    <div class="avenir-video-content">

                        <span class="avenir-video-title-line"></span>

                        <h2>
                            Campus Life at Avenir
                        </h2>

                    </div>

                </article>
                @endif
            </div>
        </div>
    </section>

    <!-- =========================================================
     VIDEO GALLERY SECTION END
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