@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Accreditations & Affiliations</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home"><i class="fa-solid fa-house"></i></a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <a href="#" class="avenir-breadcrumb-link">About Us</a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Accreditations & Affiliations</span>
            </nav>
        </div>
    </div>
</section>


<!-- =========================================================
     ACCREDITATIONS & AFFILIATIONS SECTION START
========================================================= -->

<section
    class="avenir-accreditations"
    id="accreditations-affiliations"
>
    <div class="avenir-container">

        <!-- =============================================
             SECTION HEADING
        ============================================== -->

        <div
            class="avenir-accreditations-heading"
            data-aos="fade-up"
            data-aos-duration="850"
        >
            <!-- <h2>Accreditations & Affiliations</h2> -->
            <h3>
                Anchored in CBSE,
                <span>Enriched by Cambridge</span>
            </h3>
            <div class="avenir-accreditations-heading-line"></div>

            <p>
                Avenir’s academic framework combines the rigorous
                national foundation of the Central Board of Secondary
                Education and the global standards of Cambridge
                International Education.
            </p>
        </div>

        <!-- =============================================
             AFFILIATIONS CONTENT
        ============================================== -->

        <div class="avenir-accreditations-list">

            <!-- =========================================
                 CBSE PANEL
            ========================================== -->
            <article
                class="avenir-accreditations-panel"
                id="cbse"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <!-- LEFT LOGO -->
                <div class="avenir-accreditations-logo-side">
                    <div class="avenir-accreditations-logo">
                        <img
                            src="{{ asset('assets/images/cbse-logo.png') }}"
                            alt="Central Board of Secondary Education logo"
                            loading="lazy"
                        >
                    </div>

                    <span class="avenir-accreditations-logo-title">
                        CBSE
                    </span>

                    <span class="avenir-accreditations-logo-line"></span>
                </div>

                <!-- RIGHT CONTENT -->
                <div class="avenir-accreditations-content">
                    <h3>
                        Central Board of Secondary
                        Education (CBSE)
                    </h3>

                    <span class="avenir-accreditations-content-line"></span>

                    <p>
                        The Central Board of Secondary Education is
                        India's national board of school education,
                        under the Ministry of Education, Government
                        of India. It defines the curriculum and conducts
                        the Grade 10 and Grade 12 board examinations
                        for schools across India and abroad.
                    </p>

                    <p>
                        Avenir follows the CBSE curriculum, aligned
                        with the vision of NEP 2020, as its principal
                        academic and assessment framework from Nursery
                        to Grade 12. This gives students continuity
                        across schools and a recognised path into
                        higher education and competitive examinations.
                    </p>
                </div>
            </article>


            <!-- =========================================
                 CAMBRIDGE PANEL
            ========================================== -->

            <article
                class="avenir-accreditations-panel"
                id="cambridge"
                data-aos="fade-up"
                data-aos-duration="850"
            >
                <!-- LEFT LOGO -->
                <div class="avenir-accreditations-logo-side">
                    <div class="avenir-accreditations-logo">
                        <img
                            src="{{ asset('assets/images/cambridge-logo.png') }}"
                            alt="Cambridge International Education logo"
                            loading="lazy"
                        >
                    </div>

                    <span class="avenir-accreditations-logo-title avenir-accreditations-logo-title-small">
                        Cambridge International Education
                    </span>

                    <span class="avenir-accreditations-logo-line"></span>
                </div>

                <!-- RIGHT CONTENT -->
                <div class="avenir-accreditations-content">
                    <h3>
                        Cambridge International Education
                    </h3>

                    <span class="avenir-accreditations-content-line"></span>

                    <p>
                        Cambridge International Education is part of
                        Cambridge University Press &amp; Assessment,
                        a department of the University of Cambridge.
                        Its programs and teaching approaches are
                        valued by schools around the world for
                        their emphasis on inquiry, critical thinking
                        and global perspectives.
                    </p>

                    <p>
                        At Avenir, Cambridge International Education
                        enriches the CBSE curriculum from within.
                        Selected Cambridge resources and
                        Cambridge-inspired methodologies shape how
                        subjects are taught at every stage, so that
                        students learn to an international standard
                        while CBSE remains their board.
                    </p>

                </div>

            </article>

        </div>

    </div>
</section>

<!-- =========================================================
     ACCREDITATIONS & AFFILIATIONS SECTION END
========================================================= -->


@include('frontend.partials.footer')

<!-- =========================================================
     SCRIPTS (UNCHANGED)
========================================================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>