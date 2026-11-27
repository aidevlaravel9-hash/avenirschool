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
                Curriculum Overview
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
                    Curriculum Overview
                </span>

            </nav>

        </div>

    </div>

</section>

<!-- =========================================================
     INNER PAGE BREADCRUMB END
========================================================= -->



<!-- =========================================================
     CURRICULUM OVERVIEW START
========================================================= -->

<section class="avenir-curriculum-page">

    <div class="avenir-container">


        <!-- =====================================================
             BLENDED CURRICULUM INTRO
        ====================================================== -->

        <div class="avenir-curriculum-intro">


            <!-- LEFT CONTENT -->

            <div
                class="avenir-curriculum-intro-content"
                data-aos="fade-right"
                data-aos-duration="900"
            >

                <h2>
                    Blended
                    <span>Curriculum</span>
                </h2>


                <h3>
                    Built for the World Your Child Will Inherit
                </h3>


                <div class="avenir-curriculum-intro-text">

                    <p>
                        At Avenir, the CBSE curriculum, aligned with NEP 2020,
                        is the core of academic framework. It gives every child
                        a strong learning foundation, a nationally recognized
                        structure and a clear path into higher education.
                    </p>

                    <p>
                        Selected Cambridge practices, international learning
                        resources and competency-based methods are integrated
                        into the CBSE curriculum to create a globally oriented
                        learning environment.
                    </p>

                    <p>
                        The Cambridge approach will be progressively integrated
                        across the school rather than operating as a separate
                        curriculum.
                    </p>

                    <p>
                        The objective is to ensure that our students do not
                        choose between national relevance and a global edge.
                        Instead, they experience a balanced education where
                        rigorous academic discipline fuels active,
                        self-driven discovery.
                    </p>

                </div>


            </div>


            <!-- RIGHT IMAGE -->

            <div
                class="avenir-curriculum-intro-visual"
                data-aos="fade-left"
                data-aos-duration="900"
            >

                <div class="avenir-curriculum-intro-image">

                    <img
                        src="{{ asset('assets/images/blended-curriculum.jpg') }}"
                        alt="Avenir blended curriculum"
                    >

                </div>


                <span class="avenir-curriculum-visual-line"></span>

            </div>

        </div>



        <!-- =====================================================
             CURRICULUM JOURNEY
        ====================================================== -->

        <div class="avenir-curriculum-journey">


            <!-- =================================================
                 TABS
            ================================================== -->

            <div
                class="avenir-curriculum-tabs-wrap"
                data-aos="fade-up"
                data-aos-delay="80"
            >

                <div
                    class="avenir-curriculum-tabs"
                    role="tablist"
                    aria-label="Curriculum Stages"
                >


                    <!-- TAB 1 -->

                    <button
                        type="button"
                        class="avenir-curriculum-tab active"
                        role="tab"
                        aria-selected="true"
                        data-curriculum-tab="pre-primary"
                    >

                        <span class="avenir-curriculum-tab-icon">
                            <i class="fa-solid fa-shapes"></i>
                        </span>

                        <span class="avenir-curriculum-tab-content">

                            <strong>
                                Pre-Primary
                            </strong>

                            <small>
                                Nursery – Senior KG
                            </small>

                        </span>

                    </button>


                    <!-- TAB 2 -->

                    <button
                        type="button"
                        class="avenir-curriculum-tab"
                        role="tab"
                        aria-selected="false"
                        data-curriculum-tab="primary"
                    >

                        <span class="avenir-curriculum-tab-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </span>

                        <span class="avenir-curriculum-tab-content">

                            <strong>
                                Primary / Middle
                            </strong>

                            <small>
                                Grades 1 – 8
                            </small>

                        </span>

                    </button>


                    <!-- TAB 3 -->

                    <button
                        type="button"
                        class="avenir-curriculum-tab"
                        role="tab"
                        aria-selected="false"
                        data-curriculum-tab="secondary"
                    >

                        <span class="avenir-curriculum-tab-icon">
                            <i class="fa-solid fa-flask"></i>
                        </span>

                        <span class="avenir-curriculum-tab-content">

                            <strong>
                                Secondary
                            </strong>

                            <small>
                                Grades 9 – 10
                            </small>

                        </span>

                    </button>


                    <!-- TAB 4 -->

                    <button
                        type="button"
                        class="avenir-curriculum-tab"
                        role="tab"
                        aria-selected="false"
                        data-curriculum-tab="senior"
                    >

                        <span class="avenir-curriculum-tab-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </span>

                        <span class="avenir-curriculum-tab-content">

                            <strong>
                                Senior Secondary
                            </strong>

                            <small>
                                Grades 11 – 12
                            </small>

                        </span>

                    </button>


                </div>

            </div>



            <!-- =================================================
                 TAB PANELS
            ================================================== -->

            <div class="avenir-curriculum-panels">



                <!-- =================================================
                     PRE PRIMARY
                ================================================== -->

                <div
                    class="avenir-curriculum-panel active"
                    data-curriculum-panel="pre-primary"
                >

                    <div class="avenir-curriculum-stage">


                        <!-- IMAGE -->

                        <div
                            class="avenir-curriculum-stage-visual"
                            data-aos="fade-right"
                        >

                            <div class="avenir-curriculum-stage-image">

                                <img
                                    src="{{ asset('assets/images/curriculum/pre-primary.jpg') }}"
                                    alt="Pre-primary learning"
                                >

                            </div>

                            <span class="avenir-curriculum-stage-image-line"></span>

                        </div>


                        <!-- MAIN INFORMATION -->

                        <div class="avenir-curriculum-stage-info">


                            <div class="avenir-curriculum-stage-heading">

                                <h2>
                                    Pre-Primary
                                </h2>

                                <p class="avenir-curriculum-grade">
                                    Nursery, Junior KG, Senior KG
                                </p>


                                <div class="avenir-curriculum-focus">

                                    <span>
                                        Focus
                                    </span>

                                    <p>
                                        Curiosity, Communication and Confidence
                                    </p>

                                </div>

                            </div>


                            <p class="avenir-curriculum-stage-description">
                                Children learn through play, story, rhyme and
                                movement, and step into Grade 1 curious,
                                confident and independent. Guided by the CBSE
                                and NEP 2020 vision for the foundational years,
                                the curriculum covers:
                            </p>

                            <div class="avenir-curriculum-button">

                                <a
                                    href="{{ route('pre-primary') }}"
                                    class="avenir-why-btn"
                                >

                                    <span>
                                        Learn More
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>



                    <!-- DETAILS -->

                    <div class="avenir-curriculum-detail-grid">


                        <!-- KEY AREAS -->

                        <div class="avenir-curriculum-detail-card">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>

                                <h3>
                                    Key Areas
                                </h3>

                            </div>


                            <ul class="avenir-curriculum-list">

                                <li>
                                    Language, communication and vocabulary activities
                                </li>

                                <li>
                                    Early numeracy and fun-based mental mathematics
                                </li>

                                <li>
                                    Environmental and general awareness
                                </li>

                                <li>
                                    Storytelling
                                </li>

                                <li>
                                    Art, music and movement
                                </li>

                                <li>
                                    Fine and gross motor skills
                                </li>

                                <li>
                                    Social and emotional development
                                </li>

                                <li>
                                    Value Education
                                </li>

                            </ul>

                        </div>


                        <!-- CAMBRIDGE -->

                        <div class="avenir-curriculum-detail-card avenir-curriculum-cambridge">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </span>

                                <h3>
                                    Cambridge Enrichment
                                </h3>

                            </div>


                            <p>
                                Cambridge-inspired approaches strengthen
                                play-based, inquiry-driven and experiential
                                learning, so children discover and explore
                                concepts first-hand before they read about
                                them in a book.
                            </p>


                            

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     PRIMARY / MIDDLE
                ================================================== -->

                <div
                    class="avenir-curriculum-panel"
                    data-curriculum-panel="primary"
                    hidden
                >

                    <div class="avenir-curriculum-stage">


                        <div class="avenir-curriculum-stage-visual">

                            <div class="avenir-curriculum-stage-image">

                                <img
                                    src="{{ asset('assets/images/curriculum/primary-middle.jpg') }}"
                                    alt="Primary and middle school learning"
                                >

                            </div>

                            <span class="avenir-curriculum-stage-image-line"></span>

                        </div>


                        <div class="avenir-curriculum-stage-info">

                            <div class="avenir-curriculum-stage-heading">

                                <h2>
                                    Primary / Middle Class
                                </h2>

                                <p class="avenir-curriculum-grade">
                                    Grades 1 to 8
                                </p>


                                <div class="avenir-curriculum-focus">

                                    <span>
                                        Focus
                                    </span>

                                    <p>
                                        Foundation, Exploration and Expression
                                    </p>

                                </div>

                            </div>


                            <p class="avenir-curriculum-stage-description">
                                These are the foundational years where curiosity
                                transforms into critical thinking, and the
                                intellectual blueprints of a lifetime take shape.
                                Along with the CBSE curriculum, students are
                                introduced to:
                            </p>

                            <div class="avenir-curriculum-button">

                                <a
                                    href="{{ route('primary-middle') }}"
                                    class="avenir-why-btn"
                                >

                                    <span>
                                        Learn More
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>



                    <div class="avenir-curriculum-detail-grid">


                        <!-- KEY AREAS -->

                        <div class="avenir-curriculum-detail-card">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>

                                <h3>
                                    Key Areas
                                </h3>

                            </div>


                            <ul class="avenir-curriculum-list">

                                <li>
                                    STEM-based learning, with robotics, coding
                                    and AI awareness in the middle years
                                </li>

                                <li>
                                    Computer and digital literacy
                                </li>

                                <li>
                                    Mental Mathematics
                                </li>

                                <li>
                                    Elocution and public speaking
                                </li>

                                <li>
                                    Vocabulary development
                                </li>

                                <li>
                                    GK and current awareness
                                </li>

                                <li>
                                    Value Education
                                </li>

                                <li>
                                    Art, music and sports
                                </li>

                            </ul>

                        </div>


                        <!-- CAMBRIDGE -->

                        <div class="avenir-curriculum-detail-card avenir-curriculum-cambridge">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </span>

                                <h3>
                                    Cambridge Enrichment
                                </h3>

                            </div>


                            <div class="avenir-curriculum-enrichment-list">

                                <div>

                                    <strong>
                                        Grades 1 and 2
                                    </strong>

                                    <p>
                                        Cambridge-inspired approaches keep
                                        learning playful, inquiry-led and
                                        experiential as children settle into
                                        formal schooling.
                                    </p>

                                </div>


                                <div>

                                    <strong>
                                        Grades 3 to 5
                                    </strong>

                                    <p>
                                        Selected Cambridge Primary resources and
                                        methodologies deepen conceptual understanding
                                        in English, Mathematics, Science and
                                        interdisciplinary learning.
                                    </p>

                                </div>


                                <div>

                                    <strong>
                                        Grades 6 to 8
                                    </strong>

                                    <p>
                                        Cambridge Lower Secondary-inspired approaches
                                        bring greater emphasis on critical thinking,
                                        research, problem-solving, scientific enquiry,
                                        communication, collaboration and global perspectives.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- SIGNATURE PROGRAMS -->

                    <div class="avenir-curriculum-signature">

                        <div class="avenir-curriculum-signature-title">

                            <span>
                                <i class="fa-solid fa-trophy"></i>
                            </span>

                            <div>

                                <!-- <small>
                                    Beyond Academics
                                </small> -->

                                <h3>
                                    Signature Programs
                                </h3>

                            </div>

                        </div>


                        <div class="avenir-curriculum-signature-grid">


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-solid fa-rocket"></i>
                                </span>

                                <div>

                                    <h4>
                                        Space Gurukul
                                    </h4>

                                    <small>
                                        From Grade 1
                                    </small>

                                    <p>
                                        Space, astronomy and scientific thinking
                                    </p>

                                </div>

                            </div>


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-solid fa-coins"></i>
                                </span>

                                <div>

                                    <h4>
                                        MoneyWise
                                    </h4>

                                    <small>
                                        From Grade 1
                                    </small>

                                    <p>
                                        Financial literacy, from needs and wants
                                        to budgeting and banking
                                    </p>

                                </div>

                            </div>


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-regular fa-lightbulb"></i>
                                </span>

                                <div>

                                    <h4>
                                        Kiddopreneur
                                    </h4>

                                    <small>
                                        From Grade 3
                                    </small>

                                    <p>
                                        Entrepreneurship, innovation and the
                                        confidence to pitch an idea
                                    </p>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>



                <!-- =================================================
                     SECONDARY
                ================================================== -->

                <div
                    class="avenir-curriculum-panel"
                    data-curriculum-panel="secondary"
                    hidden
                >

                    <div class="avenir-curriculum-stage">


                        <div class="avenir-curriculum-stage-visual">

                            <div class="avenir-curriculum-stage-image">

                                <img
                                    src="{{ asset('assets/images/curriculum/secondary.jpg') }}"
                                    alt="Secondary school learning"
                                >

                            </div>

                            <span class="avenir-curriculum-stage-image-line"></span>

                        </div>


                        <div class="avenir-curriculum-stage-info">

                            <div class="avenir-curriculum-stage-heading">

                                <h2>
                                    Secondary
                                </h2>

                                <p class="avenir-curriculum-grade">
                                    Grades 9 and 10
                                </p>


                                <div class="avenir-curriculum-focus">

                                    <span>
                                        Focus
                                    </span>

                                    <p>
                                        Concept, Application and Innovation
                                    </p>

                                </div>

                            </div>


                            <p class="avenir-curriculum-stage-description">
                                Students elevate their foundational knowledge
                                through an application-led approach and deeper
                                analytical thinking, while preparing thoroughly
                                for their first board examination. Along with
                                the CBSE curriculum, which remains the principal
                                academic and assessment framework, students engage in:
                            </p>

                            <div class="avenir-curriculum-button">

                                <a
                                    href="{{ route('secondary') }}"
                                    class="avenir-why-btn"
                                >

                                    <span>
                                        Learn More
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>



                    <div class="avenir-curriculum-detail-grid">


                        <div class="avenir-curriculum-detail-card">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>

                                <h3>
                                    Key Areas
                                </h3>

                            </div>


                            <ul class="avenir-curriculum-list">

                                <li>
                                    STEM and innovation lab work
                                </li>

                                <li>
                                    Robotics, coding and AI awareness
                                </li>

                                <li>
                                    Elocution and public speaking
                                </li>

                                <li>
                                    Vocabulary and communication
                                </li>

                                <li>
                                    GK and quiz-based learning
                                </li>

                                <li>
                                    Value Education
                                </li>

                                <li>
                                    Career awareness
                                </li>

                            </ul>

                        </div>


                        <div class="avenir-curriculum-detail-card avenir-curriculum-cambridge">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </span>

                                <h3>
                                    Cambridge Enrichment
                                </h3>

                            </div>


                            <p>
                                Cambridge-inspired international methodologies
                                add a further layer of enrichment through
                                research projects, design thinking, STEM,
                                entrepreneurship and Global Perspectives activities.
                            </p>


                            

                        </div>

                    </div>



                    <!-- SIGNATURE PROGRAMS -->

                    <div class="avenir-curriculum-signature">

                        <div class="avenir-curriculum-signature-title">

                            <span>
                                <i class="fa-solid fa-trophy"></i>
                            </span>

                            <div>

                                <!-- <small>
                                    Beyond Academics
                                </small> -->

                                <h3>
                                    Signature Programs
                                </h3>

                            </div>

                        </div>


                        <div class="avenir-curriculum-signature-grid">


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-solid fa-rocket"></i>
                                </span>

                                <div>

                                    <h4>
                                        Space Gurukul
                                    </h4>

                                    <p>
                                        Advanced concepts, research and space technology
                                    </p>

                                </div>

                            </div>


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-regular fa-lightbulb"></i>
                                </span>

                                <div>

                                    <h4>
                                        Kiddopreneur
                                    </h4>

                                    <p>
                                        Student ventures, product prototypes
                                        and entrepreneurial challenges
                                    </p>

                                </div>

                            </div>


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-solid fa-coins"></i>
                                </span>

                                <div>

                                    <h4>
                                        MoneyWise
                                    </h4>

                                    <p>
                                        Budgeting, banking, interest and
                                        responsible financial choices
                                    </p>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>



                <!-- =================================================
                     SENIOR SECONDARY
                ================================================== -->

                <div
                    class="avenir-curriculum-panel"
                    data-curriculum-panel="senior"
                    hidden
                >

                    <div class="avenir-curriculum-stage">


                        <div class="avenir-curriculum-stage-visual">

                            <div class="avenir-curriculum-stage-image">

                                <img
                                    src="{{ asset('assets/images/curriculum/senior-secondary.jpg') }}"
                                    alt="Senior secondary students"
                                >

                            </div>

                            <span class="avenir-curriculum-stage-image-line"></span>

                        </div>


                        <div class="avenir-curriculum-stage-info">

                            <div class="avenir-curriculum-stage-heading">

                                <h2>
                                    Senior Secondary
                                </h2>

                                <p class="avenir-curriculum-grade">
                                    Grades 11 and 12
                                </p>


                                <div class="avenir-curriculum-focus">

                                    <span>
                                        Focus
                                    </span>

                                    <p>
                                        Specialization, Career Readiness and Future Skills
                                    </p>

                                </div>

                            </div>


                            <p class="avenir-curriculum-stage-description">
                                These final years of school serve as the
                                launchpad for a lifetime of success. Students
                                follow the CBSE Senior Secondary curriculum in
                                their chosen stream, and alongside academics,
                                they gain exposure to:
                            </p>

                            <div class="avenir-curriculum-button">

                                <a
                                    href="{{ route('senior-secondary') }}"
                                    class="avenir-why-btn"
                                >

                                    <span>
                                        Learn More
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>



                    <div class="avenir-curriculum-detail-grid">


                        <div class="avenir-curriculum-detail-card">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>

                                <h3>
                                    Key Areas
                                </h3>

                            </div>


                            <ul class="avenir-curriculum-list">

                                <li>
                                    Advanced STEM and innovation
                                </li>

                                <li>
                                    Communication, presentation and public speaking
                                </li>

                                <li>
                                    Leadership
                                </li>

                                <li>
                                    GK and quiz-based learning
                                </li>

                                <li>
                                    Value Education
                                </li>

                                <li>
                                    Career counselling and university guidance
                                </li>

                                <li>
                                    Competitive examination orientation
                                </li>

                                <li>
                                    Real-world problem solving
                                </li>

                            </ul>

                        </div>


                        <div class="avenir-curriculum-detail-card avenir-curriculum-cambridge">

                            <div class="avenir-curriculum-detail-title">

                                <span>
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </span>

                                <h3>
                                    Cambridge Enrichment
                                </h3>

                            </div>


                            <p>
                                Cambridge-inspired enrichment strengthens
                                university readiness through research,
                                analytical learning, interdisciplinary projects,
                                entrepreneurship, financial literacy, career
                                exploration and international exposure.
                            </p>


                            

                        </div>

                    </div>



                    <!-- SIGNATURE PROGRAM -->

                    <div class="avenir-curriculum-signature">

                        <div class="avenir-curriculum-signature-title">

                            <span>
                                <i class="fa-solid fa-trophy"></i>
                            </span>

                            <div>

                                <!-- <small>
                                    Beyond Academics
                                </small> -->

                                <h3>
                                    Signature Programs
                                </h3>

                            </div>

                        </div>


                        <div class="avenir-curriculum-signature-grid avenir-curriculum-signature-single">


                            <div class="avenir-curriculum-program">

                                <span class="avenir-curriculum-program-icon">
                                    <i class="fa-solid fa-coins"></i>
                                </span>

                                <div>

                                    <h4>
                                        MoneyWise
                                    </h4>

                                    <p>
                                        Personal budgeting, credit, investment
                                        and risk, and financial planning
                                    </p>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     CURRICULUM OVERVIEW END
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