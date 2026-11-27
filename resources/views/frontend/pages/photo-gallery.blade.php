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
                    Photo Gallery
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
                        Photo Gallery
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
        INNER PAGE BREADCRUMB END
    ========================================================= -->
    <!-- =========================================================
        PHOTO GALLERY START
    ========================================================= -->
    <section class="avenir-gallery-section">
        <div class="avenir-container">
            <!-- =================================================
             ALBUM GRID
        ================================================== -->
            <div class="avenir-gallery-grid" id="avenirGalleryGrid">
                @if ($galleries->isNotEmpty())
                {{-- ALBUMS FROM ADMIN PANEL (Admin > Photo Gallery) --}}
                @foreach ($galleries as $gallery)
                <article class="avenir-gallery-album" data-aos="fade-up" data-aos-duration="850">
                    <!-- FULL CLICKABLE CARD -->
                    <button type="button" class="avenir-gallery-album-trigger"
                        aria-label="Open {{ $gallery->title }} gallery">
                        <!-- COVER IMAGE -->
                        <div class="avenir-gallery-cover">
                            <img src="{{ $gallery->cover_url }}" alt="{{ $gallery->title }}">
                            <!-- HOVER OVERLAY -->
                            <span class="avenir-gallery-cover-overlay"></span>
                            <!-- VIEW BUTTON -->
                            <span class="avenir-gallery-view">
                                <span class="avenir-gallery-view-circle">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                                <span>
                                    View Album
                                </span>
                            </span>
                        </div>
                        <!-- TITLE -->
                        <div class="avenir-gallery-album-content">
                            <span class="avenir-gallery-title-line"></span>
                            <h2>
                                {{ $gallery->title }}
                            </h2>
                        </div>
                    </button>
                    <!-- ALBUM IMAGES -->
                    <div class="avenir-gallery-album-images" hidden>
                        @forelse ($gallery->images as $image)
                        <span data-src="{{ $image->image_url }}" data-alt="{{ $gallery->title }}">
                        </span>
                        @empty
                        <span data-src="{{ $gallery->cover_url }}" data-alt="{{ $gallery->title }}">
                        </span>
                        @endforelse
                    </div>
                </article>
                @endforeach
                @else
                <!-- =================================================
                 ALBUM 1
            ================================================== -->
                <article class="avenir-gallery-album" data-aos="fade-up" data-aos-duration="850">

                    <!-- FULL CLICKABLE CARD -->

                    <button type="button" class="avenir-gallery-album-trigger"
                        aria-label="Open Annual Day Celebration gallery">

                        <!-- COVER IMAGE -->

                        <div class="avenir-gallery-cover">
                            <img src="{{ asset('assets/images/annual-day.jpg') }}" alt="Annual Day Celebration">

                            <!-- HOVER OVERLAY -->
                            <span class="avenir-gallery-cover-overlay"></span>

                            <!-- VIEW BUTTON -->
                            <span class="avenir-gallery-view">
                                <span class="avenir-gallery-view-circle">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                                <span>
                                    View Album
                                </span>
                            </span>
                        </div>


                        <!-- TITLE -->
                        <div class="avenir-gallery-album-content">
                            <span class="avenir-gallery-title-line"></span>
                            <h2>
                                Annual Day Celebration
                            </h2>
                        </div>
                    </button>


                    <!-- =================================================
                     HIDDEN ALBUM IMAGES
                     Add unlimited images here
                ================================================== -->

                    <div class="avenir-gallery-album-images" hidden>
                        <span data-src="{{ asset('assets/images/annual-1.jpg') }}" data-alt="Annual Day Celebration">
                        </span>
                        <span data-src="{{ asset('assets/images/annual-2.jpg') }}" data-alt="Annual Day Celebration">
                        </span>
                        <span data-src="{{ asset('assets/images/annual-3.jpg') }}" data-alt="Annual Day Celebration">
                        </span>
                    </div>
                </article>

                <!-- =================================================
                 ALBUM 2
            ================================================== -->

                <article class="avenir-gallery-album" data-aos="fade-up" data-aos-delay="70">
                    <button type="button" class="avenir-gallery-album-trigger">
                        <div class="avenir-gallery-cover">
                            <img src="{{ asset('assets/images/Sport-day.jpg') }}" alt="Sports Day">
                            <span class="avenir-gallery-cover-overlay"></span>

                            <span class="avenir-gallery-view">
                                <span class="avenir-gallery-view-circle">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                                <span>
                                    View Album
                                </span>
                            </span>
                        </div>

                        <div class="avenir-gallery-album-content">
                            <span class="avenir-gallery-title-line"></span>
                            <h2>
                                Sports Day
                            </h2>
                        </div>
                    </button>

                    <div class="avenir-gallery-album-images" hidden>
                        <span data-src="{{ asset('assets/images/sport-1.jpg') }}"></span>
                        <span data-src="{{ asset('assets/images/sport-2.jpg') }}"></span>
                        <span data-src="{{ asset('assets/images/sport-3.jpg') }}"></span>

                    </div>

                </article>
                @endif
            </div>

            <!-- =================================================
             DYNAMIC PAGINATION
        ================================================== -->
            <nav class="avenir-gallery-pagination" id="avenirGalleryPagination" aria-label="Photo gallery pagination">
            </nav>
        </div>
    </section>

    <!-- =========================================================
        GALLERY LIGHTBOX
    ========================================================= -->

    <div class="avenir-gallery-lightbox" id="avenirGalleryLightbox" aria-hidden="true">

        <!-- DARK OVERLAY -->
        <div class="avenir-gallery-lightbox-backdrop"></div>


        <!-- POPUP -->

        <div class="avenir-gallery-lightbox-dialog" role="dialog" aria-modal="true"
            aria-labelledby="avenirGalleryLightboxTitle">


            <!-- =================================================
             TOP
        ================================================== -->

            <div class="avenir-gallery-lightbox-header">

                <div>

                    <span class="avenir-gallery-lightbox-label">
                        Photo Gallery
                    </span>

                    <h2 id="avenirGalleryLightboxTitle">
                        Event
                    </h2>

                </div>


                <!-- CLOSE -->

                <button type="button" class="avenir-gallery-lightbox-close" id="avenirGalleryLightboxClose"
                    aria-label="Close gallery">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>


            <!-- =================================================
             MAIN IMAGE
        ================================================== -->

            <div class="avenir-gallery-lightbox-stage">


                <!-- PREVIOUS -->

                <button type="button" class="avenir-gallery-lightbox-arrow avenir-gallery-lightbox-prev"
                    id="avenirGalleryPrev" aria-label="Previous image">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>


                <!-- IMAGE -->

                <div class="avenir-gallery-lightbox-image">

                    <img src="" alt="" id="avenirGalleryMainImage">

                </div>


                <!-- NEXT -->

                <button type="button" class="avenir-gallery-lightbox-arrow avenir-gallery-lightbox-next"
                    id="avenirGalleryNext" aria-label="Next image">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>


            <!-- =================================================
             META
        ================================================== -->

            <div class="avenir-gallery-lightbox-meta">

                <span id="avenirGalleryCounter">
                    1 / 1
                </span>

            </div>


            <!-- =================================================
             THUMBNAILS
        ================================================== -->

            <div class="avenir-gallery-lightbox-thumbs" id="avenirGalleryThumbs"></div>

        </div>

    </div>

    
@include('frontend.partials.footer')
    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>