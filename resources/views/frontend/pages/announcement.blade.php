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
     ANNOUNCEMENT PAGE START
========================================================= -->

    <section class="avenir-bulletin-page">

        <div class="avenir-container">

            <div class="avenir-bulletin-layout">


                <!-- =================================================
                 LEFT SIDEBAR
            ================================================== -->

                <aside class="avenir-bulletin-sidebar" data-aos="fade-right" data-aos-duration="900">

                    <div class="avenir-bulletin-sidebar-inner">

                        <!-- KICKER -->

                        <div class="avenir-bulletin-kicker">
                            <p>
                                Bulletin Board
                            </p>
                        </div>

                        <!-- TITLE -->
                        <h1>
                            Stay Connected
                            <span>with Avenir</span>
                        </h1>

                        <!-- DESCRIPTION -->
                        <p class="avenir-bulletin-sidebar-text">
                            Explore the latest announcements, news,
                            events and stories from the Avenir community.
                        </p>

                        <!-- =================================================
                         NAVIGATION
                    ================================================== -->

                        <nav class="avenir-bulletin-tabs" aria-label="Bulletin Navigation">

                            <!-- ANNOUNCEMENT -->

                            <a href="{{ route('announcement') }}" class="avenir-bulletin-tab {{ $type === 'announcement' ? 'active' : '' }}" @if ($type === 'announcement') aria-current="page" @endif>

                                <span class="avenir-bulletin-tab-text">
                                    Announcements
                                </span>

                                <span class="avenir-bulletin-tab-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </a>


                            <!-- NEWS -->

                            <a href="{{ route('announcement', ['type' => 'news']) }}" class="avenir-bulletin-tab {{ $type === 'news' ? 'active' : '' }}" @if ($type === 'news') aria-current="page" @endif>

                                <span class="avenir-bulletin-tab-text">
                                    News
                                </span>

                                <span class="avenir-bulletin-tab-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </a>


                            <!-- EVENTS -->

                            <a href="{{ route('announcement', ['type' => 'event']) }}" class="avenir-bulletin-tab {{ $type === 'event' ? 'active' : '' }}" @if ($type === 'event') aria-current="page" @endif>

                                <span class="avenir-bulletin-tab-text">
                                    Events
                                </span>

                                <span class="avenir-bulletin-tab-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </a>


                            <!-- BLOG -->

                            <!-- <a href="#" class="avenir-bulletin-tab">

                                <span class="avenir-bulletin-tab-text">
                                    Blog
                                </span>

                                <span class="avenir-bulletin-tab-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </a> -->

                        </nav>

                    </div>

                </aside>


                <!-- =================================================
                 RIGHT CONTENT
            ================================================== -->

                <div class="avenir-announcement-content">


                    <!-- =================================================
                     PAGE HEADING
                ================================================== -->

                    <div class="avenir-announcement-heading" data-aos="fade-up" data-aos-duration="850">

                        <div>

                            <span>
                                Latest Updates
                            </span>

                            <h2>
                                {{ $type === 'news' ? 'News' : ($type === 'event' ? 'Events' : 'Announcements') }}
                            </h2>

                        </div>

                    </div>


                    <!-- =================================================
                     ANNOUNCEMENT GRID
                ================================================== -->

                    <div class="avenir-announcement-grid">
                        @if ($hasAny)
                        {{-- NEWS & EVENTS FROM ADMIN PANEL (Admin > News & Events) --}}
                        @forelse ($items as $item)
                        <article class="avenir-announcement-card" data-aos="fade-up" @if ($loop->odd === false) data-aos-delay="80" @endif data-aos-duration="850">
                            <a href="{{ route('announcement.show', $item->slug) }}" class="avenir-announcement-link">
                                <!-- IMAGE -->
                                <div class="avenir-announcement-image">
                                    <img src="{{ $item->image_url ?: asset('assets/images/announcement-1.jpg') }}"
                                        alt="{{ $item->title }}">
                                    <div class="avenir-announcement-image-overlay"></div>
                                    <!-- VIEW ICON -->
                                    <span class="avenir-announcement-view">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </span>
                                </div>
                                <!-- CONTENT -->
                                <div class="avenir-announcement-card-content">
                                    <!-- DATE -->
                                    <div class="avenir-announcement-date-line">
                                        <span>
                                            {{ ($item->event_date ?? $item->created_at)->format('d F Y') }}
                                        </span>
                                    </div>
                                    <!-- TITLE -->
                                    <h3>
                                        {{ $item->title }}
                                    </h3>
                                </div>
                            </a>
                        </article>
                        @empty
                        <p>No {{ $type === 'news' ? 'news' : ($type === 'event' ? 'events' : 'announcements') }} available right now.</p>
                        @endforelse
                        @else


                        <!-- =================================================
                         ANNOUNCEMENT 1
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <!-- IMAGE -->

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-4.jpg') }}"
                                        alt="School Admission Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <!-- VIEW ICON -->

                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <!-- CONTENT -->

                                <div class="avenir-announcement-card-content">


                                    <!-- DATE -->

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            05 October 2026
                                        </span>

                                    </div>

                                    <!-- TITLE -->

                                    <h3>
                                        Admissions Open for Academic Year 2027–28
                                    </h3>

                                </div>

                            </a>

                        </article>


                        <!-- =================================================
                         ANNOUNCEMENT 2
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-delay="80"
                            data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-2.jpg') }}"
                                        alt="Parent Orientation Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <div class="avenir-announcement-card-content">

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            28 September 2026
                                        </span>

                                    </div>

                                    <h3>
                                        Parent Orientation Programme for the New Academic Session
                                    </h3>

                                </div>

                            </a>

                        </article>


                        <!-- =================================================
                         ANNOUNCEMENT 3
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-3.jpg') }}" alt="Holiday Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <div class="avenir-announcement-card-content">

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            20 September 2026
                                        </span>

                                    </div>


                                    <h3>
                                        Important Notice Regarding Upcoming School Holidays
                                    </h3>

                                </div>

                            </a>

                        </article>


                        <!-- =================================================
                         ANNOUNCEMENT 4
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-delay="80"
                            data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-1.jpg') }}"
                                        alt="Examination Schedule Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <div class="avenir-announcement-card-content">

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            14 September 2026
                                        </span>

                                    </div>

                                    <h3>
                                        Term Examination Schedule Released for Students
                                    </h3>

                                </div>

                            </a>

                        </article>


                        <!-- =================================================
                         ANNOUNCEMENT 5
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-4.jpg') }}"
                                        alt="School Timing Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <div class="avenir-announcement-card-content">

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            08 September 2026
                                        </span>

                                    </div>

                                    <h3>
                                        Revised School Timings Effective from Monday
                                    </h3>

                                </div>

                            </a>

                        </article>


                        <!-- =================================================
                         ANNOUNCEMENT 6
                    ================================================== -->

                        <article class="avenir-announcement-card" data-aos="fade-up" data-aos-delay="80"
                            data-aos-duration="850">

                            <a href="{{ route('announcement-detail') }}" class="avenir-announcement-link">

                                <div class="avenir-announcement-image">

                                    <img src="{{ asset('assets/images/announcement-3.jpg') }}"
                                        alt="Student Competition Announcement">

                                    <div class="avenir-announcement-image-overlay"></div>


                                    <span class="avenir-announcement-view">

                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                    </span>

                                </div>


                                <div class="avenir-announcement-card-content">

                                    <div class="avenir-announcement-date-line">

                                        <span>
                                            02 September 2026
                                        </span>

                                    </div>

                                    <h3>
                                        Registrations Open for Inter-School Competitions
                                    </h3>

                                </div>

                            </a>

                        </article>


                        @endif
                    </div>

                </div>

            </div>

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