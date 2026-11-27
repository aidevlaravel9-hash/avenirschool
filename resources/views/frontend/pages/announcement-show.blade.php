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
                    Announcements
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
                        Announcements
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
     ANNOUNCEMENT DETAIL PAGE
========================================================= -->

    <section class="avenir-announcement-detail">

        <div class="avenir-container">


            <!-- =====================================================
             FEATURED IMAGE
        ====================================================== -->

            <div class="avenir-announcement-detail-visual" data-aos="fade-up" data-aos-duration="900">

                <div class="avenir-announcement-detail-image">

                    <img src="{{ $item->image_url ?: asset('assets/images/announcement-4.jpg') }}"
                        alt="{{ $item->title }}">

                </div>

                <!-- DECORATIVE GOLD EDGE -->
                <span class="avenir-announcement-detail-image-accent"></span>

            </div>


            <!-- =====================================================
             ARTICLE
        ====================================================== -->

            <article class="avenir-announcement-detail-article">


                <!-- =================================================
                 META
            ================================================== -->

                <div class="avenir-announcement-detail-meta" data-aos="fade-up" data-aos-duration="850">

                    <span class="avenir-announcement-detail-meta-line"></span>

                    <span class="avenir-announcement-detail-date">
                        {{ ($item->event_date ?? $item->created_at)->format('d F Y') }}
                    </span>

                    <span class="avenir-announcement-detail-dot"></span>

                    <span class="avenir-announcement-detail-type">
                        {{ \App\Models\NewsEvent::TYPES[$item->type] ?? 'News' }}
                    </span>

                </div>


                <!-- =================================================
                 TITLE
            ================================================== -->

                <h1 class="avenir-announcement-detail-title" data-aos="fade-up" data-aos-delay="80"
                    data-aos-duration="850">
                    {{ $item->title }}
                </h1>


                <!-- =================================================
                 TITLE DECORATION
            ================================================== -->

                <div class="avenir-announcement-detail-divider" data-aos="fade-up" data-aos-delay="120">

                    <span></span>
                    <span></span>

                </div>


                <!-- =================================================
                 DETAIL CONTENT
            ================================================== -->

                <div class="avenir-announcement-detail-body" data-aos="fade-up" data-aos-delay="150"
                    data-aos-duration="900">

                    @if ($item->type === 'event' && $item->location)
                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $item->location }}
                    </p>
                    @endif

                    @if ($item->description !== strip_tags($item->description))
                    {{-- description written with the editor (HTML) --}}
                    {!! $item->description !!}
                    @else
                    <p>
                        {!! nl2br(e($item->description)) !!}
                    </p>
                    @endif

                </div>


                <!-- =================================================
                 BOTTOM ACTION
            ================================================== -->

                <div class="avenir-announcement-detail-action" data-aos="fade-up">

                    <a href="{{ $item->type === 'announcement' ? route('announcement') : route('announcement', ['type' => $item->type]) }}" class="avenir-why-btn">

                        <span>
                            Back to Announcements
                        </span>

                        <span class="avenir-why-btn-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </a>

                </div>

            </article>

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