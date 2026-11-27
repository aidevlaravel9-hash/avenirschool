
@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB START
========================================================= -->

<section
    class="avenir-breadcrumb"
    style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');"
>

    <div class="avenir-breadcrumb-overlay"></div>

    <div class="avenir-container">

        <div
            class="avenir-breadcrumb-content"
            data-aos="fade-right"
            data-aos-duration="900"
        >

            <h1 class="avenir-breadcrumb-title">
                Campus
            </h1>

            <nav
                class="avenir-breadcrumb-nav"
                aria-label="Breadcrumb"
            >

                <a
                    href="{{ route('home') }}"
                    class="avenir-breadcrumb-home"
                    aria-label="Home"
                >
                    <i class="fa-solid fa-house"></i>
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <a
                    href="#"
                    class="avenir-breadcrumb-link"
                >
                    Education
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <span class="avenir-breadcrumb-current">
                    Campus
                </span>

            </nav>

        </div>

    </div>

</section>

<!-- =========================================================
     INNER PAGE BREADCRUMB END
========================================================= -->




<!-- =========================================================
     CAMPUS MAIN CONTENT START
========================================================= -->

<section class="avenir-campus-page">

    <div class="avenir-container">


        <!-- =====================================================
             CAMPUS INTRODUCTION - UNCHANGED
        ====================================================== -->

        <div class="avenir-campus-intro">


            <!-- LEFT HEADING -->

            <div
                class="avenir-campus-intro-heading"
                data-aos="fade-right"
                data-aos-duration="850"
            >

                <span class="avenir-campus-intro-accent"></span>

                <h2>
                    A Campus Where Young Minds Can
                    <span>Discover, Question,</span>
                    Grow and Thrive
                </h2>

            </div>


            <!-- RIGHT DESCRIPTION -->

            <div
                class="avenir-campus-intro-content"
                data-aos="fade-left"
                data-aos-duration="850"
            >

                <p>
                    Every child learns differently, dreams differently
                    and grows differently. The right environment makes
                    room for all three.
                </p>

                <p>
                    Purpose-built spaces at Avenir for academics,
                    innovation, sport, the arts and everyday care
                    are designed to inspire curiosity and spark potential.
                </p>

            </div>

        </div>



        <!-- =====================================================
             CAMPUS FACILITIES - THREE IMAGE CARDS PER ROW
        ====================================================== -->

        <div class="avenir-campus-photo-grid">
            @if ($campuses->isNotEmpty())
            {{-- PHOTOS FROM ADMIN PANEL (Admin > Campus) --}}
            @foreach ($campuses as $campus)
            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                @if ($loop->index % 3) data-aos-delay="{{ ($loop->index % 3) * 80 }}" @endif
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ $campus->image_url }}"
                        alt="{{ $campus->title }}"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        {{ $campus->title }}
                    </h3>

                </div>

            </article>
            @endforeach
            @else
            {{-- DEFAULT STATIC PHOTOS (shown until campus photos are added in admin) --}}


            <!-- 1. SMART & AI ENABLED CLASSROOMS -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/smart-classrooms.jpg') }}"
                        alt="Smart and AI Enabled Classrooms"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Smart &amp; AI Enabled Classrooms
                    </h3>

                </div>

            </article>



            <!-- 2. SCIENCE AND SKILL LABS -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="80"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/science-labs.jpg') }}"
                        alt="Science and Skill Labs"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Science and Skill Labs
                    </h3>

                </div>

            </article>



            <!-- 3. COMPUTER LAB -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="160"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/computer-lab.jpg') }}"
                        alt="Computer Lab"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Computer Lab
                    </h3>

                </div>

            </article>



            <!-- 4. SPACE OBSERVATORY -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/smart-classrooms.jpg') }}"
                        alt="Space Observatory"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Space Observatory
                    </h3>

                </div>

            </article>



            <!-- 5. ROBOTICS LAB -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="80"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/science-labs.jpg') }}"
                        alt="Robotics Lab"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Robotics Lab
                    </h3>

                </div>

            </article>



            <!-- 6. AUDITORIUM -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="160"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/computer-lab.jpg') }}"
                        alt="Auditorium"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Auditorium
                    </h3>

                </div>

            </article>



            <!-- 7. DIGITAL LIBRARY -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/smart-classrooms.jpg') }}"
                        alt="Digital Library"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Digital Library
                    </h3>

                </div>

            </article>



            <!-- 8. SPORTS FACILITIES -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="80"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/science-labs.jpg') }}"
                        alt="Sports Facilities"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Sports Facilities
                    </h3>

                </div>

            </article>



            <!-- 9. FIRST-AID AND COUNSELLING CENTER -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="160"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/computer-lab.jpg') }}"
                        alt="First-aid and Counselling Center"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        First-aid and Counselling Center
                    </h3>

                </div>

            </article>



            <!-- 10. SCHOOL TRANSPORT -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/science-labs.jpg') }}"
                        alt="School Transport"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        School Transport
                    </h3>

                </div>

            </article>



            <!-- 11. SAFE & SECURE CAMPUS -->

            <article
                class="avenir-campus-photo-card"
                data-aos="fade-up"
                data-aos-delay="80"
                data-aos-duration="850"
            >

                <div class="avenir-campus-photo-media">

                    <img
                        src="{{ asset('assets/images/campus/computer-lab.jpg') }}"
                        alt="Safe and Secure Campus"
                        loading="lazy"
                    >

                </div>

                <div class="avenir-campus-photo-info">

                    <span class="avenir-campus-photo-line"></span>

                    <h3>
                        Safe &amp; Secure Campus
                    </h3>

                </div>

            </article>


            @endif
        </div>



        <!-- =====================================================
             SCHEDULE CAMPUS VISIT - UNCHANGED
        ====================================================== -->

        <div
            class="avenir-campus-visit"
            data-aos="fade-up"
            data-aos-duration="850"
        >

            <!-- <span class="avenir-campus-visit-line"></span>

            <a
                href="{{ route('schedule-visit') }}"
                class="avenir-why-btn"
            >

                <span>
                    Schedule Campus Visit
                </span>

                <span class="avenir-why-btn-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </a>

            <span class="avenir-campus-visit-line"></span> -->

        </div>

    </div>

</section>

<!-- =========================================================
     CAMPUS MAIN CONTENT END
========================================================= -->


@include('frontend.partials.footer')


<!-- =========================================================
     SCRIPTS
========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
