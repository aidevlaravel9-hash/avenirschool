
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
                Senior Secondary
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

                <a href="#" class="avenir-breadcrumb-link">
                    Education
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <span class="avenir-breadcrumb-current">
                    Senior Secondary
                </span>

            </nav>

        </div>

    </div>

</section>

<!-- =========================================================
     INNER PAGE BREADCRUMB END
========================================================= -->


<!-- =========================================================
     PRE-PRIMARY PAGE START
========================================================= -->

<section class="avenir-grade-page">

    <div class="avenir-container">

        <!-- =====================================================
             SECTION 1 : INTRODUCTION
        ====================================================== -->

        <div class="avenir-grade-intro">

            <!-- IMAGE LEFT -->

            <div
                class="avenir-grade-intro-visual"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <div class="avenir-grade-intro-image">

                    <img
                        src="{{ asset('assets/images/curriculum/senior-secondary.jpg') }}"
                        alt="Pre-primary children enjoying activity-based learning"
                    >

                </div>

                <span class="avenir-grade-intro-image-border"></span>

            </div>


            <!-- CONTENT RIGHT -->

            <div
                class="avenir-grade-intro-content"
                data-aos="fade-left"
                data-aos-duration="900"
            >

                <div class="avenir-grade-intro-top">

                    <h2>
                        Senior Secondary
                        <span class="avenir-grade-title-separator">|</span>
                        Grades 11 and 12 
                    </h2>

                    <p class="avenir-grade-intro-subtitle">
                        A CBSE high school in Ahmedabad for Grades 11 and 12, preparing students for higher education and beyond.
                    </p>

                </div>


                <div class="avenir-grade-intro-highlight">

                    <span class="avenir-grade-highlight-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <h3>
                        Developing Specialization, Career Readiness and Future Skills
                    </h3>

                </div>


                <p class="avenir-grade-intro-description">
                    The final two years of high school education carry a particular weight, as students commit to a field of study and prepare for the Grade 12 board examination and the choices of higher education. Students follow the prescribed CBSE Senior Secondary curriculum with appropriate subject combinations and streams, in an environment devoted to academic depth and independence of thought.
                </p>

            </div>

        </div>


        <!-- =====================================================
             SECTION 2 : TEACHING METHODOLOGY
        ====================================================== -->

        <div
            class="avenir-grade-methodology"
            data-aos="fade-up"
            data-aos-duration="900"
        >

            <!-- LEFT HEADING -->

            <div class="avenir-grade-methodology-heading">

                <span class="avenir-grade-methodology-icon">
                    <i class="fa-solid fa-cubes"></i>
                </span>

                <h2>
                    Teaching
                    <span>Methodology</span>
                </h2>

            </div>


            <!-- CENTER CONTENT -->

            <div class="avenir-grade-methodology-content">

                <p>
                    Teaching at this stage centres on academic depth, independent learning and career readiness. Students take increasing ownership of their education through research, case studies, discussion, presentations, practical work, subject-specific projects, problem-solving and independent study.
                </p>

                <p>
                    Cambridge-inspired enrichment strengthens university readiness through research, analytical learning and interdisciplinary projects, building the habits of independent scholarship that higher education will ask of them.
                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div class="avenir-grade-methodology-visual">

                <img
                    src="{{ asset('assets/images/senior-secondary/teaching-methodology.jpg') }}"
                    alt="Young student learning through play"
                >

            </div>

        </div>


        <!-- =====================================================
             SECTION 3 : LEARNING CARDS
        ====================================================== -->

        <div class="avenir-grade-features">


            <!-- =================================================
                 TECHNOLOGY ENABLED LEARNING

                 IMAGE LEFT / CONTENT RIGHT
            ================================================== -->

            <article
                class="avenir-grade-feature-card avenir-grade-feature-technology"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <!-- IMAGE LEFT -->

                <div class="avenir-grade-technology-visual">

                    <img
                        src="{{ asset('assets/images/senior-secondary/technology-learning.jpg') }}"
                        alt="Pre-primary child using an interactive learning device"
                    >

                </div>


                <!-- CONTENT RIGHT -->

                <div class="avenir-grade-feature-content">

                    <div class="avenir-grade-feature-heading">

                        <span class="avenir-grade-feature-icon">
                            <i class="fa-solid fa-laptop"></i>
                        </span>

                        <h2>
                            Technology-Enabled Learning
                        </h2>

                    </div>

                    <p>Technology serves as an instrument for:</p>
                    
                    <ul class="avenir-grade-feature-list">

                        <li>
                            Research and data analysis
                        </li>

                        <li>
                            Digital presentation and collaborative learning
                        </li>

                        <li>
                            Simulations and subject-specific applications
                        </li>

                        <li>
                            AI awareness and the responsible use of artificial intelligence
                        </li>

                        
                    </ul>

                    <p class="mt-2">
                        Students are taught to use these tools to create and to solve, and to approach digital content with a critical mind.
                    </p>

                </div>

            </article>



            <!-- =================================================
                 EXPERIENTIAL LEARNING
            ================================================== -->

            <article
                class="avenir-grade-feature-card avenir-grade-feature-experiential"
                data-aos="fade-up"
                data-aos-delay="100"
                data-aos-duration="850"
            >

                <div class="avenir-grade-feature-content">

                    <div class="avenir-grade-feature-heading">

                        <span class="avenir-grade-feature-icon">
                            <i class="fa-solid fa-seedling"></i>
                        </span>

                        <h2>
                            Experiential Learning
                        </h2>

                    </div>


                    <p>
                        Academic concepts are tested against the realities of the world beyond school through:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            Research projects and practical investigations
                        </li>

                        <li>
                            Case studies
                        </li>

                        <li>
                            Entrepreneurship projects and financial planning exercises
                        </li>

                        <li>
                            STEM innovation
                        </li>

                        <li>
                            Career-linked projects
                        </li>

                        <li>
                            Community engagement
                        </li>

                    </ul>

                    <p class="mt-2">
                        In each, students learn to apply knowledge with rigour and responsibility.
                    </p>

                </div>

            </article>



            <!-- =================================================
                 DISTINCTIVE ACADEMIC PRACTICES
            ================================================== -->

            <article
                class="avenir-grade-feature-card avenir-grade-feature-academic"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-grade-feature-content">

                    <div class="avenir-grade-feature-heading">

                        <span class="avenir-grade-feature-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>

                        <h2>
                            Distinctive Academic Practices
                        </h2>

                    </div>


                    <h6>
                        Signature Program
                    </h6>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            <strong>MoneyWise:</strong> continuing to Grade 12 at its most advanced level, with personal budgeting, banking and credit, investment and risk, and long-term financial planning
                        </li>

                        
                    </ul>

                <h6 class="mt-4">Enrichment Programs</h6>

                <p>Senior students receive structured opportunities for:</p>

                <ul class="avenir-grade-feature-list">
                        <li>
                            Career counselling and university awareness
                        </li>

                        <li>
                            Competitive examination orientation
                        </li>

                        <li>
                            Research and innovation
                        </li>

                        <li>
                            Entrepreneurship
                        </li>

                        <li>
                            Public speaking, communication and interview skills
                        </li>
                        <li>
                            Leadership</li>

                </ul>

                </div>

            </article>



            <!-- =================================================
                 HOLISTIC DEVELOPMENT
            ================================================== -->

            <article
                class="avenir-grade-feature-card avenir-grade-feature-holistic"
                data-aos="fade-up"
                data-aos-delay="100"
                data-aos-duration="850"
            >

                <div class="avenir-grade-feature-content">

                    <div class="avenir-grade-feature-heading">

                        <span class="avenir-grade-feature-icon">
                            <i class="fa-solid fa-people-group"></i>
                        </span>

                        <h2>
                            Holistic Development
                        </h2>

                    </div>


                    <p>
                       Senior Secondary years introduce students for a series of transitions. From school to higher education, from higher education to a career, and from there to a life of purposeful contribution. Avenir seeks to prepare students for these transitions alongside academic competence. Self-awareness, resilience, leadership, communication and a sense of responsibility help students approach the transitions ahead with maturity and confidence.
                    </p>

                </div>


                <!-- RIGHT IMAGE -->

                <div class="avenir-grade-holistic-visual">

                    <img
                        src="{{ asset('assets/images/senior-secondary/holistic-development.jpg') }}"
                        alt="Young child exploring creativity and holistic learning"
                    >

                </div>

            </article>

        </div>


        <!-- =====================================================
             SECTION 4 : ADMISSION CTA
        ====================================================== -->

        <div
            class="avenir-grade-cta"
            data-aos="fade-up"
            data-aos-duration="850"
        >

            <div class="avenir-grade-cta-main">

                <span class="avenir-grade-cta-icon">
                    <i class="fa-solid fa-pencil"></i>
                </span>


                <div class="avenir-grade-cta-content">

                    <h2>
                        Begin preparing for higher education, and for the life that follows it.
                    </h2>

                </div>

            </div>


            <div class="avenir-grade-cta-action">

                <a
                    href="{{ route('apply-admission') }}"
                    class="avenir-why-btn avenir-why-btn-white"
                >

                    <span>
                        Enroll Now
                    </span>

                    <span class="avenir-why-btn-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     PRE-PRIMARY PAGE END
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
