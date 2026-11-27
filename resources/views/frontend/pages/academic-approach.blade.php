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
                Academic Approach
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
                    Academic Approach
                </span>

            </nav>

        </div>

    </div>

</section>

<!-- =========================================================
     INNER PAGE BREADCRUMB END
========================================================= -->


<!-- =========================================================
     ACADEMIC APPROACH - MAIN SECTION START
========================================================= -->

<section class="avenir-approach">

    <div class="avenir-container">


        <!-- =====================================================
             1. FUTURE-READY, LIFE-READY LEARNING
        ====================================================== -->

        <div class="avenir-approach-intro">

            <!-- LEFT CONTENT -->

            <div
                class="avenir-approach-intro-content"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <span class="avenir-approach-intro-accent"></span>

                <h2>
                    Future-Ready,
                    <span>Life-Ready Learning</span>
                </h2>

                <p>
                    Avenir's academic approach blends a rigorous teaching
                    methodology with holistic development grounded in the
                    Indian Knowledge System for a lifetime of purposeful learning.
                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div
                class="avenir-approach-intro-visual"
                data-aos="fade-left"
                data-aos-duration="900"
            >

                <div class="avenir-approach-intro-image">

                    <img
                        src="{{ asset('assets/images/academic-approach/future-ready-learning.jpg') }}"
                        alt="Avenir students learning together"
                    >

                </div>

                <span class="avenir-approach-intro-shape"></span>

                

            </div>

        </div>



        <!-- =====================================================
             2. TEACHING METHODOLOGY
        ====================================================== -->

        <div class="avenir-approach-methodology">


            <!-- ===============================================
                 LEFT PLUM PANEL
            ================================================ -->

            <div
                class="avenir-approach-method-panel"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <div class="avenir-approach-method-heading">

                    <span class="avenir-approach-method-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <div>

                        <h2>
                            Teaching
                            <span>Methodology</span>
                        </h2>

                        <span class="avenir-approach-gold-rule"></span>

                    </div>

                </div>


                <div class="avenir-approach-method-copy">

                    <p>
                        Knowledge that is only memorised rarely outlasts
                        the examination that tests it, whereas knowledge
                        that is understood becomes the foundation for
                        everything that follows.
                    </p>

                    <p>
                        To build this lasting foundation, our methodology
                        rests on the CBSE curriculum, aligned with
                        NEP 2020, and draws on Cambridge-inspired
                        practices of inquiry, research and critical thinking.
                    </p>

                </div>


            </div>



            <!-- ===============================================
                 RIGHT CONNECTED LEARNING PATHWAY
            ================================================ -->

            <div
                class="avenir-approach-method-flow"
                data-aos="fade-left"
                data-aos-duration="900"
            >


                <!-- CENTRAL CIRCULAR BOOK -->

                <div
                    class="avenir-approach-method-hub-ring"
                    aria-hidden="true"
                >

                    <div class="avenir-approach-method-hub">

                        <i class="fa-solid fa-book-open"></i>

                    </div>

                </div>



                <!-- CONNECTING CURVED LINES -->

                <svg
                    class="avenir-approach-method-connectors"
                    viewBox="0 0 150 430"
                    preserveAspectRatio="none"
                    aria-hidden="true"
                >

                    <path d="M 3 215 C 100 215, 64 43, 147 43" />
                    <path d="M 3 215 C 90 215, 77 129, 147 129" />
                    <path d="M 3 215 C 91 215, 95 215, 147 215" />
                    <path d="M 3 215 C 90 215, 77 301, 147 301" />
                    <path d="M 3 215 C 100 215, 64 387, 147 387" />

                   

                </svg>



                <!-- ===========================================
                     FIVE METHODOLOGY STEPS
                ============================================ -->

                <div class="avenir-approach-method-steps">


                    <!-- KNOW -->

                    <div class="avenir-approach-method-step">

                        <span class="avenir-approach-step-icon">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </span>

                        <div class="avenir-approach-step-text">

                            <strong>Know:</strong>

                            <span>
                                Build strong conceptual foundations
                                and subject knowledge.
                            </span>

                        </div>

                    </div>



                    <!-- THINK -->

                    <div class="avenir-approach-method-step">

                        <span class="avenir-approach-step-icon">
                            <i class="fa-regular fa-lightbulb"></i>
                        </span>

                        <div class="avenir-approach-step-text">

                            <strong>Think:</strong>

                            <span>
                                Question, reason, analyse and consider
                                different perspectives.
                            </span>

                        </div>

                    </div>



                    <!-- DO -->

                    <div class="avenir-approach-method-step">

                        <span class="avenir-approach-step-icon">
                            <i class="fa-solid fa-flask"></i>
                        </span>

                        <div class="avenir-approach-step-text">

                            <strong>Do:</strong>

                            <span>
                                Apply ideas through experiments, projects
                                and practical experiences.
                            </span>

                        </div>

                    </div>



                    <!-- CREATE -->

                    <div class="avenir-approach-method-step">

                        <span class="avenir-approach-step-icon">
                            <i class="fa-solid fa-palette"></i>
                        </span>

                        <div class="avenir-approach-step-text">

                            <strong>Create:</strong>

                            <span>
                                Develop solutions, express ideas
                                and turn imagination into action.
                            </span>

                        </div>

                    </div>



                    <!-- LEAD -->

                    <div class="avenir-approach-method-step">

                        <span class="avenir-approach-step-icon">
                            <i class="fa-solid fa-people-group"></i>
                        </span>

                        <div class="avenir-approach-step-text">

                            <strong>Lead:</strong>

                            <span>
                                Communicate with confidence, collaborate
                                with others and lead with integrity.
                            </span>

                        </div>

                    </div>


                </div>

            </div>

        </div>



        <!-- =====================================================
             3. TECHNOLOGY WITH PURPOSE
        ====================================================== -->

        <div
            class="avenir-approach-technology"
            data-aos="fade-up"
            data-aos-duration="900"
        >


            <!-- IMAGE LEFT -->

            <div class="avenir-approach-tech-visual">

                <div class="avenir-approach-tech-image">

                    <img
                        src="{{ asset('assets/images/academic-approach/technology-with-purpose.jpg') }}"
                        alt="Student using technology for learning"
                    >

                </div>


                

            </div>



            <!-- CONTENT RIGHT -->

            <div class="avenir-approach-tech-content">

                <div class="avenir-approach-heading">

                    <span class="avenir-approach-heading-icon">
                        <i class="fa-solid fa-desktop"></i>
                    </span>

                    <div>

                        <h2>
                            Technology with purpose
                        </h2>

                        <span class="avenir-approach-heading-line"></span>

                    </div>

                </div>


                <p>
                    Technology at Avenir is used where it can deepen
                    understanding, strengthen engagement or help students
                    create and solve. Smart classrooms, digital resources,
                    simulations, coding, robotics, STEM tools and
                    age-appropriate AI awareness can extend the
                    learning experience.
                </p>

                <p>
                    They complement the teacher and the value of
                    hands-on discovery; they do not replace thoughtful
                    teaching, human connection or active participation.
                </p>

            </div>

        </div>



        <!-- =====================================================
             4. HOLISTIC DEVELOPMENT WITH INDIAN KNOWLEDGE SYSTEM
        ====================================================== -->

        <div class="avenir-approach-holistic">


            <!-- LEFT CONTENT -->

            <div
                class="avenir-approach-holistic-content"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <div class="avenir-approach-heading">

                    <span class="avenir-approach-heading-icon avenir-approach-heading-icon-light">

                        <i class="fa-solid fa-spa"></i>

                    </span>

                    <div>

                        <h2>
                            Holistic Development with
                            <span>Indian Knowledge System</span>
                        </h2>

                        <span class="avenir-approach-heading-line"></span>

                    </div>

                </div>


                <p>
                    Indian thought has long held that the purpose of education
                    is to shape better human beings. This demands growth of
                    a child in every dimension. In intellect, body, conscience
                    and spirit. That’s why, at Avenir, holistic development
                    is part of the everyday learning experience.
                </p>

                <p>
                    Alongside academics, students get structured opportunities
                    in STEM, space exploration, entrepreneurship, financial
                    literacy, sports, performing arts, communication, quizzes,
                    mental mathematics, GK and value education.
                </p>

                <p>
                    Our aim is to cultivate knowledge, health, creativity
                    and character in equal measure, giving students the
                    grounding to pursue ambition with empathy and responsibility.
                </p>

            </div>



            <!-- RIGHT CIRCULAR IMAGE -->

            <div
                class="avenir-approach-holistic-visual"
                data-aos="fade-left"
                data-aos-duration="900"
            >

                <div class="avenir-approach-holistic-ring">

                    <div class="avenir-approach-holistic-image">

                        <img
                            src="{{ asset('assets/images/academic-approach/holistic-development.jpg') }}"
                            alt="Holistic development at Avenir International School"
                        >

                    </div>

                </div>



                <!-- ICONS AROUND CIRCLE -->

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-one">
                    <i class="fa-solid fa-person-running"></i>
                </span>

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-two">
                    <i class="fa-solid fa-masks-theater"></i>
                </span>

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-three">
                    <i class="fa-solid fa-rocket"></i>
                </span>

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-four">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </span>

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-five">
                    <i class="fa-solid fa-brain"></i>
                </span>

                <span class="avenir-approach-orbit-icon avenir-approach-orbit-six">
                    <i class="fa-solid fa-atom"></i>
                </span>

            </div>

        </div>



        <!-- =====================================================
             5. GROWING WELL + INDIAN KNOWLEDGE SYSTEM
        ====================================================== -->

        <div class="avenir-approach-bottom-grid">


            <!-- ===============================================
                 LEFT - SIX DIMENSIONS
            ================================================ -->

            <div
                class="avenir-approach-dimensions"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-approach-bottom-heading">

                    <span class="avenir-approach-bottom-heading-icon">
                        <i class="fa-solid fa-chart-simple"></i>
                    </span>

                    <div>

                        <h2>
                            Growing Well Means Growing
                            in Every Dimension
                        </h2>

                        <span class="avenir-approach-heading-line"></span>

                    </div>

                </div>



                <!-- TABLE -->

                <div class="avenir-approach-table-wrap">

                    <table class="avenir-approach-table">

                        <thead>

                            <tr>

                                <th>Dimension</th>

                                <th>What We Develop</th>

                            </tr>

                        </thead>


                        <tbody>


                            <!-- ACADEMIC -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </span>

                                    <strong>Academic</strong>

                                </td>

                                <td>
                                    Depth of knowledge, conceptual clarity
                                    and intellectual discipline
                                </td>

                            </tr>



                            <!-- PHYSICAL -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-solid fa-dumbbell"></i>
                                    </span>

                                    <strong>Physical</strong>

                                </td>

                                <td>
                                    Sport, fitness and lifelong habits of health
                                </td>

                            </tr>



                            <!-- CREATIVE -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-solid fa-palette"></i>
                                    </span>

                                    <strong>Creative</strong>

                                </td>

                                <td>
                                    Art, music, design and the cultivation
                                    of imagination
                                </td>

                            </tr>



                            <!-- SOCIAL -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-solid fa-people-group"></i>
                                    </span>

                                    <strong>Social</strong>

                                </td>

                                <td>
                                    Collaboration, empathy and the capacity
                                    to work with others
                                </td>

                            </tr>



                            <!-- EMOTIONAL -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-regular fa-heart"></i>
                                    </span>

                                    <strong>Emotional</strong>

                                </td>

                                <td>
                                    Confidence, resilience and self-awareness
                                </td>

                            </tr>



                            <!-- CHARACTER -->

                            <tr>

                                <td>

                                    <span class="avenir-approach-table-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </span>

                                    <strong>Character</strong>

                                </td>

                                <td>
                                    Integrity, responsibility, respect
                                    and leadership
                                </td>

                            </tr>


                        </tbody>

                    </table>

                </div>

            </div>



            <!-- ===============================================
                 RIGHT - INDIAN KNOWLEDGE SYSTEM
            ================================================ -->

            <div
                class="avenir-approach-iks"
                data-aos="fade-up"
                data-aos-delay="100"
                data-aos-duration="850"
            >

                <div class="avenir-approach-bottom-heading">

                    <span class="avenir-approach-bottom-heading-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>

                    <div>

                        <h2>
                            Indian Knowledge System
                        </h2>

                        <span class="avenir-approach-heading-line"></span>

                    </div>

                </div>



                <!-- CONTENT -->

                <div class="avenir-approach-iks-content">

                    <p>
                        Avenir’s approach to the Indian Knowledge System
                        brings students into thoughtful contact with India’s
                        intellectual, cultural and philosophical heritage,
                        while encouraging them to engage with the world
                        with openness.
                    </p>

                    <p>
                        Through age-appropriate learning experiences,
                        students explore ideas and traditions that have
                        shaped Indian thought, from the observation of
                        nature and the cosmos to language, literature,
                        mathematics, wellbeing, ethical reflection and
                        community life.
                    </p>

                    <p>
                        The emphasis is not on learning heritage by rote,
                        but on asking what it can help us understand today.
                        This approach helps students develop a perspective
                        on how values guide choices and how different ways
                        of thinking can enrich our view of the world.
                    </p>

                </div>


            </div>


        </div>

    </div>

</section>

<!-- =========================================================
     ACADEMIC APPROACH - MAIN SECTION END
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