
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
                Pre-Primary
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
                    Pre-Primary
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
                        src="{{ asset('assets/images/curriculum/pre-primary.jpg') }}"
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
                        Pre-Primary
                        <span class="avenir-grade-title-separator">|</span>
                        Nursery, Junior KG, Senior KG
                    </h2>

                    <p class="avenir-grade-intro-subtitle">
                        A pre-primary and nursery school in Ahmedabad,
                        guided by CBSE and the vision of NEP 2020.
                    </p>

                </div>


                <div class="avenir-grade-intro-highlight">

                    <span class="avenir-grade-highlight-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <h3>
                        Building Curiosity, Communication and Confidence
                    </h3>

                </div>


                <p class="avenir-grade-intro-description">
                    The years before formal schooling are among the most
                    consequential in a child's life, for it is here that
                    a child first forms a relationship with learning.
                    Avenir International School is focused on making
                    that relationship a joyful and enduring one.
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
                    Learning in the early years is play-based, activity-led
                    and centred on the child. Teachers work through
                    storytelling, rhymes and music, role play, games and
                    movement, art and craft, sensory activity and nature-based
                    exploration, using learning materials that invite curiosity.
                    Through conversation and careful observation, teachers
                    come to understand each child’s interests, pace and
                    individual way of learning.
                </p>

                <p>
                    Cambridge-inspired approaches strengthen this
                    inquiry-driven character, so that the habit of asking
                    questions forms early. Understanding at this age grows
                    from play and discovery, and the early years are
                    protected from the premature pressure of worksheets
                    and textbooks.
                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div class="avenir-grade-methodology-visual">

                <img
                    src="{{ asset('assets/images/pre-primary/teaching-methodology.jpg') }}"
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
                        src="{{ asset('assets/images/pre-primary/technology-learning.jpg') }}"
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
                        Technology is introduced thoughtfully and in
                        moderation. Used as a visual and interactive aid,
                        it can bring distant places, unfamiliar objects
                        and new ideas closer to a child’s experience.
                        Technology is never allowed to displace the
                        hands-on experiences through which young
                        children learn best.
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
                        At this age, an idea becomes meaningful when a
                        child can experience it. Learning is therefore
                        connected to the immediate world around them
                        through:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            Nature walks that introduce the living world
                        </li>

                        <li>
                            Simple science explorations that reveal how
                            things behave
                        </li>

                        <li>
                            Colour, shape and number activities
                        </li>

                        <li>
                            Theme-based learning that connects each idea
                            to the child's own surroundings
                        </li>

                        <li>
                            Classroom simulations of everyday life
                        </li>

                        <li>
                            Festivals and cultural celebrations that bring
                            children into contact with their heritage
                        </li>

                    </ul>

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
                        Particular attention is given to the foundations
                        on which all later learning rests:
                    </p>


                    <ul class="avenir-grade-feature-list">

                        <li>
                            Early language development
                        </li>

                        <li>
                            Phonics and vocabulary building
                        </li>

                        <li>
                            Number sense and fun-based mental mathematics
                        </li>

                        <li>
                            General awareness
                        </li>

                        <li>
                            Creative expression
                        </li>

                        <li>
                            Early communication and confidence-building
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
                        A child’s development cannot be separated into
                        academic and non-academic parts. At Avenir,
                        physical, cognitive, social, emotional, creative
                        and communication abilities are nurtured together.
                        Value Education begins in Nursery, through stories,
                        shared responsibilities and the daily courtesies
                        of classroom life.
                    </p>

                </div>


                <!-- RIGHT IMAGE -->

                <div class="avenir-grade-holistic-visual">

                    <img
                        src="{{ asset('assets/images/pre-primary/holistic-development.jpg') }}"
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
                        Set your child on a path where early curiosity
                        is celebrated from day one.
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
