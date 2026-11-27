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

                    <img src="{{ asset('assets/images/announcement-4.jpg') }}"
                        alt="Admissions Open for Academic Year 2027–28">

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
                        05 October 2026
                    </span>

                    <span class="avenir-announcement-detail-dot"></span>

                    <span class="avenir-announcement-detail-type">
                        Announcement
                    </span>

                </div>


                <!-- =================================================
                 TITLE
            ================================================== -->

                <h1 class="avenir-announcement-detail-title" data-aos="fade-up" data-aos-delay="80"
                    data-aos-duration="850">
                    Admissions Open for Academic Year 2027–28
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

                    <p>
                        Avenir International School is pleased to announce that
                        admissions are now open for the Academic Year 2027–28.
                        Parents seeking a nurturing, future-focused and engaging
                        learning environment for their children are invited to
                        begin the admission process.
                    </p>

                    <p>
                        At Avenir, learning extends beyond conventional academics.
                        Our approach encourages students to think independently,
                        communicate confidently, explore their interests and
                        develop the skills required for an evolving world.
                    </p>


                    <h2>
                        Admission Process
                    </h2>

                    <p>
                        Families interested in joining Avenir International School
                        can submit the online admission application through the
                        school website. Once the application is received, our
                        admissions team will connect with parents and guide them
                        through the next stage of the process.
                    </p>


                    <ul>
                        <li>
                            Complete the online admission application form.
                        </li>

                        <li>
                            Submit the required student and parent information.
                        </li>

                        <li>
                            Our admissions team will review the submitted details.
                        </li>

                        <li>
                            Parents will be contacted regarding the next steps.
                        </li>
                    </ul>


                    <h2>
                        Discover the Avenir Experience
                    </h2>

                    <p>
                        Parents are also welcome to schedule a campus visit to
                        explore the school environment, learning spaces and
                        facilities while understanding more about Avenir’s
                        educational approach.
                    </p>


                    <blockquote>
                        Every admission begins with understanding the child,
                        the family and the learning journey ahead.
                    </blockquote>


                    <p>
                        For further information regarding admissions, curriculum
                        or campus visits, parents can contact the school’s
                        admissions team through the enquiry section of the website.
                    </p>

                </div>


                <!-- =================================================
                 BOTTOM ACTION
            ================================================== -->

                <div class="avenir-announcement-detail-action" data-aos="fade-up">

                    <a href="{{ route('announcement') }}" class="avenir-why-btn">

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