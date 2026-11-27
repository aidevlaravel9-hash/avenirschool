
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
                Secondary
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
                    Secondary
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
                        src="{{ asset('assets/images/curriculum/secondary.jpg') }}"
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
                        Secondary
                        <span class="avenir-grade-title-separator">|</span>
                       Grades 9 and 10 
                    </h2>

                    <p class="avenir-grade-intro-subtitle">
                        A CBSE secondary school in Ahmedabad for Grades 9 and 10, enriched by Cambridge International Education.
                    </p>

                </div>


                <div class="avenir-grade-intro-highlight">

                    <span class="avenir-grade-highlight-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <h3>
                        Mastering Concept, Application and Innovation
                    </h3>

                </div>


                <p class="avenir-grade-intro-description">
                    Grades 9 and 10 mark a decisive passage in a student's education journey. Concepts become more demanding and independent study assumes greater importance. Avenir prepares students for the Grade 10 board examination with thoroughness, while extending their learning well beyond what just an examination can measure.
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
                    Teaching at this stage is inquiry-driven, analytical and oriented towards application. Students are expected to question, research, analyse, discuss, experiment, solve problems and present their findings. The teacher continues to provide direction and expertise, while students take a more active role in examining ideas, making connections and demonstrating their understanding.
                </p>

                <p>
                    Learning follows an arc that takes students from knowledge and experimentation to active application and continuous innovation.
                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div class="avenir-grade-methodology-visual">

                <img
                    src="{{ asset('assets/images/secondary/teaching-methodology.jpg') }}"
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
                        src="{{ asset('assets/images/secondary/technology-learning.jpg') }}"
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

                    <p>
                        Students gain substantial exposure to:
                    </p>
                    <ul class="avenir-grade-feature-list">
                        <li>Coding and robotics</li>
                        <li>Artificial intelligence awareness</li>
                        <li>Digital research and simulations</li>
                        <li>Presentation tools and digital collaboration</li>
                        <li>Technology-based projects</li>
                    </ul>
                    <p class="mt-3">
                        The aim is develop digital fluency by strengthening computational thinking and responsible digital citizenship, so that students use technology with both competence and judgement.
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
                        Students undertake interdisciplinary, real-world projects across STEM, science, mathematics, social science, environment, technology, entrepreneurship and financial literacy. Each project asks the same discipline of them:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            To research a problem
                        </li>

                        <li>
                            To develop a solution
                        </li>

                        <li>
                            To test their ideas
                        </li>

                        <li>
                            To present their learning
                        </li>

                    </ul>
                    <p class="mt-2">
                        Research projects, design thinking and Cambridge Global Perspectives activities extend this process further, teaching students to approach a question through several disciplines at once.</p>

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


                    <p>
                        Avenir's academic emphasis at this stage rests on Concept, Application and Innovation, pursued through:
                    </p>

                    <h6>Signature Programs</h6>

                    <ul class="avenir-grade-feature-list">

                        <li>
                            <strong>Space Gurukul:</strong> Advanced concepts in astronomy, research and space technology
                        </li>

                        <li>
                            <strong>Kiddopreneur:</strong> Student ventures, product prototypes and the annual Kiddopreneur Challenge
                        </li>

                        <li>
                            <strong>MoneyWise:</strong> Banking, interest and responsible financial decision-making
                        </li>

                        

                    </ul>

                    <h6 class="mt-4">Enrichment Programs</h6>
                    <ul class="avenir-grade-feature-list">
                        <li>
                            STEM and innovation activities
                        </li>

                        <li>
                            Research projects and design thinking
                        </li>

                        <li>
                            Quiz and GK competitions
                        </li>
                        <li>Elocution and communication</li>
                        <li>Career awareness</li>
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
                        Students complete Grade 10 as independent learners and critical thinkers, confident communicators and responsible digital citizens. They work well in teams, solve problems with discipline and approach ideas with the imagination of young innovators. Value Education, sport and the arts continue alongside academic study, so that growth of character keeps pace with growth of mind.
                    </p>

                </div>


                <!-- RIGHT IMAGE -->

                <div class="avenir-grade-holistic-visual">

                    <img
                        src="{{ asset('assets/images/secondary/holistic-development.jpg') }}"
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
                        Take the next step towards an education that builds independence of mind.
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
