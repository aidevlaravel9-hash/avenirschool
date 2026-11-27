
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
                Primary / Middle Class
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
                    Primary / Middle Class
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
                        src="{{ asset('assets/images/curriculum/primary-middle.jpg') }}"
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
                        Primary / Middle Class
                        <span class="avenir-grade-title-separator">|</span>
                        Grades 1 to 8 
                    </h2>

                    <p class="avenir-grade-intro-subtitle">
                        A CBSE primary school in Ahmedabad for Grades 1 to 8, enriched by Cambridge International Education.
                    </p>

                </div>


                <div class="avenir-grade-intro-highlight">

                    <span class="avenir-grade-highlight-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <h3>
                        Nurturing Foundation, Exploration and Expression
                    </h3>

                </div>


                <p class="avenir-grade-intro-description">
                    The years from Grade 1 to Grade 8 shape the habits of mind. These eight years establish the disciplines of reading, reasoning and inquiry on which all later learning depends, and Avenir approaches primary education with care and purpose, giving students the confidence to explore and express.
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
                    Teaching in the primary years combines concept-based instruction with activity, discussion, experiment and collaboration. Children are encouraged to ask "Why?", "How?" and "What if?", and to treat a fact as the opening of an inquiry.
                </p>

                <p>
                    From Grade 6, the learning grows more inquiry-driven and analytical. Students question, research, analyse, discuss and solve problems, and the emphasis moves steadily from the teacher explaining to the student discovering. Cambridge-inspired approaches deepen this work throughout, with selected Cambridge Primary resources from Grade 3 and Cambridge Lower Secondary-inspired methods from Grade 6.
                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div class="avenir-grade-methodology-visual">

                <img
                    src="{{ asset('assets/images/primary-middle/teaching-methodology.jpg') }}"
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
                        src="{{ asset('assets/images/primary-middle/technology-learning.jpg') }}"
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
                        Technology supports the teacher and enriches understanding, without ever taking the teacher's place. Students progressively work with:
                    </p>
                    <ul class="avenir-grade-feature-list">
                        <li>Smart classrooms, digital content and multimedia resources</li>
                        <li>Interactive simulations and educational applications</li>
                        <li>Age-appropriate coding and digital presentation</li>
                        <li>Robotics, AI awareness, digital research and collaboration in the middle years</li>
                    </ul>
                    <p class="mt-4">The aim is to progressively develop computational thinking and responsible digital citizenship, </p>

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
                            Experiential and Project-Based Learning
                        </h2>

                    </div>


                    <p>
                        Projects and practical activities connect classroom learning with the world beyond it through:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            Subject-integrated projects
                        </li>

                        <li>
                            Science experiments and mathematics activities
                        </li>

                        <li>
                            Environmental projects and observations in the local community
                        </li>

                        <li>
                            Model-making and group presentations
                        </li>

                        <li>
                            Problem-solving activities
                        </li>

                    </ul>

                    <p class="mt-3">
                        In the middle years, projects become interdisciplinary and are drawn from the real world. Students research a problem, develop a solution, test their ideas and present what they have learnt. Even financial concepts are introduced through practical classroom activities such as budgeting, helping students understand their relevance before they encounter them as formal topics.</p>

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
                        These years introduce Avenir's three Signature Programs:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                           <strong>Space Gurukul, from Grade 1:</strong> space, astronomy and scientific thinking
                        </li>

                        <li>
                            <strong>MoneyWise, from Grade 1:</strong> financial literacy and responsible decision-making
                        </li>

                        <li>
                           <strong>Kiddopreneur, from Grade 3:</strong> entrepreneurship, innovation and initiative
                        </li>

                        

                    </ul>

                    <p class="mt-4">
                        Alongside them our other enrichment programs build a broad foundation of essential life skills:</p>

                    <ul class="avenir-grade-feature-list">
                        <li>
                            Mental Mathematics, with regular practice and weekly challenges
                        </li>

                        <li>
                            Elocution and public speaking
                        </li>

                        <li>
                            Vocabulary development
                        </li>

                        <li>
                            GK and quiz activities
                        </li>

                        <li>
                            STEM and innovation from Grade 3, with design thinking and research projects in the middle years
                        </li>

                        <li>
                            Career awareness from Grade 6
                        </li>

                        <li>
                            Value Education
                        </li>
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
                        Knowledge, skills, creativity, confidence and values are cultivated together, so that academic progress and personal growth advance together. Sport, art and music remain and important part of school life.
                    </p>

                    <p>
                        By the end of Grade 8, students have grown into independent learners, critical thinkers, confident communicators and capable members of a team. They carry into the Secondary years a secure command of the fundamentals and a disciplined habit of inquiry.
                    </p>


                </div>


                <!-- RIGHT IMAGE -->

                <div class="avenir-grade-holistic-visual">

                    <img
                        src="{{ asset('assets/images/primary-middle/holistic-development.jpg') }}"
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
                        Build the deep habits of mind that form the foundation for a lifetime of success.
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
