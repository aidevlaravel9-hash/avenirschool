
@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB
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
                Our Story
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
                    href=""
                    class="avenir-breadcrumb-link"
                >
                    About Us
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <span class="avenir-breadcrumb-current">
                    Our Story
                </span>
            </nav>

        </div>
    </div>
</section>


<!-- =========================================================
     OUR STORY SECTION
========================================================= -->

<section class="avenir-our-story">

    <div class="avenir-container">

        <!-- SECTION HEADING -->

        <div
            class="avenir-our-story-heading"
            data-aos="fade-up"
            data-aos-duration="800"
        >

            <span class="avenir-our-story-subtitle">
                Premier CBSE School in Ahmedabad with
                Cambridge International Education
            </span>

            <h2>
                Experience the 
                <span>Future of Education</span>
            </h2>

            <div class="avenir-our-story-line"></div>

        </div>


        <!-- IMAGE AND CONTENT -->

        <div class="avenir-our-story-layout">

            <!-- left CONTENT -->

            <div
                class="avenir-our-story-content"
                data-aos="fade-left"
                data-aos-duration="850"
            >

                <h3>
                    Avenir means <span>“Future.”</span>
                </h3>

                <p>
                    Every child carries the possibility of becoming
                    someone the world needs tomorrow. At Avenir
                    International School, we believe that possibility
                    is shaped not only by what a child learns, but
                    by how they learn to think, question, choose,
                    care and grow.
                </p>

                <p>
                    Because education is not simply about preparing
                    children for a career. It is about preparing
                    them for life.
                </p>

                <p>
                    To think deeply. To stand with conviction.
                    To embrace failure as part of growth.
                    To understand others with empathy.
                    And to have the courage to create a better tomorrow.
                </p>

            </div>

            
            <!-- OUR STORY IMAGE -->

            <div
                class="avenir-our-story-visual"
                data-aos="fade-right"
                data-aos-duration="850"
            >

                <div class="avenir-our-story-image">
                    <img
                        src="{{ asset('assets/images/our-story.jpg') }}"
                        alt="Avenir International School students"
                        loading="lazy"
                    >
                </div>

                <div class="avenir-our-story-image-label">
                    <span class="avenir-our-story-label-line"></span>
                    <span>Our Story</span>
                </div>

            </div>

        </div>


        <!-- CLOSING STATEMENT -->
        <div
            class="avenir-our-story-closing"
            data-aos="fade-up"
            data-aos-duration="800"
        >
            <div class="avenir-our-story-closing-content">

                <span class="avenir-our-story-closing-accent"></span>

                <p>
                    That is the future we believe in.
                    And that is the future we nurture.
                </p>

                <h3>
                    Avenir is built upon
                    <span>that school of thought.</span>
                </h3>

            </div>

            <div class="avenir-our-story-closing-symbol">
                <i class="fa-solid fa-quote-right"></i>
            </div>

        </div>


    </div>

</section>


<!-- =========================================================
     ABOUT AVENIR INTERNATIONAL SCHOOL START
========================================================= -->

<section
    class="avenir-about-school"
    id="about-avenir-school"
>

    <div class="avenir-container">

        <div class="avenir-about-school-layout">

            <!-- =============================================
                 LEFT IMAGE
            ============================================== -->

            <div
                class="avenir-about-school-visual"
                data-aos="fade-right"
                data-aos-duration="850"
            >

                <div class="avenir-about-school-image">

                    <img
                        src="{{ asset('assets/images/about-avenir-school.jpg') }}"
                        alt="Avenir International School students and learning environment"
                        loading="lazy"
                    >

                </div>

            </div>


            <!-- =============================================
                 RIGHT CONTENT
            ============================================== -->

            <div
                class="avenir-about-school-content"
                data-aos="fade-left"
                data-aos-duration="850"
            >

                <!-- HEADING -->

                <div class="avenir-about-school-heading">

                    <h2>
                        About Avenir
                        <span>International School</span>
                    </h2>

                    <span class="avenir-about-school-heading-line"></span>

                </div>


                <!-- CONTENT -->

                <p>
                    Avenir International School is a premier K-12 school
                    in Ahmedabad, offering the CBSE curriculum aligned
                    with NEP 2020 and enriched by Cambridge International
                    Education. Founded by experienced educationists with
                    a shared vision for transforming learning, Avenir
                    reimagines education, setting a new standard for the
                    top CBSE schools in Ahmedabad, with a vision to become
                    the most respected international school in India.
                </p>

                <p>
                    Learning at Avenir extends far beyond the prescribed
                    curriculum. Our Signature Programs, Space Gurukul,
                    Kiddopreneur and MoneyWise, together with our
                    Enrichment Programs, expose students to the skills,
                    perspectives and experiences that tomorrow's world
                    will demand. Life at Avenir is supported by
                    world-class infrastructure, technology-enabled
                    classrooms, dedicated faculty, sports-integrated
                    learning and value-based education, creating an
                    environment where curiosity flourishes and potential
                    finds direction, and young minds are shaped to lead.
                </p>


                <!-- FINAL STATEMENT -->

                <div class="avenir-about-school-statement">

                    <p>
                        Because the future is created by those
                        who are prepared to lead it.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     ABOUT AVENIR INTERNATIONAL SCHOOL END
========================================================= -->



<!-- =========================================================
     OUR IDEOLOGY SECTION START
========================================================= -->

<section
    class="avenir-ideology-showcase"
    id="our-ideology"
>

    <div class="avenir-container">

        <div class="avenir-ideology-showcase-layout">

            <!-- =========================================
                 LEFT SIDE - ONLY STUDENT IMAGE
            ========================================== -->

            <div
                class="avenir-ideology-showcase-left"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <div class="avenir-ideology-showcase-photo">

                    <img
                        src="{{ asset('assets/images/avenir-ideology-student-left.jpg') }}"
                        alt="Avenir student reflecting on her future"
                        loading="lazy"
                    >

                </div>

            </div>


            <!-- =========================================
                 RIGHT SIDE - ALL CONTENT
            ========================================== -->

            <div
                class="avenir-ideology-showcase-right"
                data-aos="fade-left"
                data-aos-duration="900"
            >

                <!-- HEADING -->

                <div class="avenir-ideology-showcase-heading">

                    <span class="avenir-ideology-showcase-rule"></span>

                    <h2>Our Ideology</h2>

                </div>


                <!-- DECORATIVE BANNER -->

                <div class="avenir-ideology-showcase-final" data-aos="fade-up" data-aos-duration="850">

                    <div class="avenir-ideology-showcase-final-content">
                        <p>
                            <strong>
                                Wisdom of Values… Wings of Tomorrow…
                            </strong>
                        </p>
                    </div>

                </div>


                <!-- NORMAL PARAGRAPH CONTENT -->

                <div class="avenir-ideology-showcase-text">

                    <p>
                        Potential lies dormant without the right
                        catalyst. Avenir is built to awaken it.
                    </p>

                    <p>
                        At Avenir, we anchor students in timeless
                        values and equip them for a world still
                        being invented.
                    </p>

                    <p>
                        We build character with the same rigour
                        with which we build capability.
                    </p>

                    <p>
                        Integrity shapes our culture.
                        Innovation drives our daily lessons.
                    </p>

                    <p>
                        We refuse to simply prepare test-takers.
                        Instead, we nurture young entrepreneurs,
                        athletes and visionaries who will
                        architect tomorrow.
                    </p>

                    <p>
                        Because education should do more than
                        create achievers. It should shape
                        better human beings.
                    </p>

                    <p> <strong>And that journey begins with Wisdom of Values… Wings of Tomorrow…</strong></p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     OUR IDEOLOGY SECTION END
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
