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
                Vision, Mission & Values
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
                    About Us
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <span class="avenir-breadcrumb-current">
                   Vision, Mission & Values
                </span>
            </nav>

        </div>
    </div>
</section>


<!-- =========================================================
     VISION, MISSION & VALUES SECTION START
========================================================= -->

<section class="avenir-vmv-section" id="vision-mission-values">

    <div class="avenir-container">

        <!-- =============================================
             VISION & MISSION CARDS
        ============================================== -->

        <div class="avenir-vmv-top">

            <!-- VISION CARD -->

            <div
                class="avenir-vmv-card avenir-vmv-vision"
                id="vision"
                data-aos="fade-right"
                data-aos-duration="850"
            >

                <div class="avenir-vmv-card-heading">

                    <div class="avenir-vmv-heading-icon">
                        <i class="fa-regular fa-eye"></i>
                    </div>

                    <!-- Creative icon instead of number -->

                    <!-- <div class="avenir-vmv-card-symbol" aria-hidden="true">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div> -->

                </div>

                <h2>Vision</h2>

                <span class="avenir-vmv-heading-line"></span>

                <div class="avenir-vmv-vision-content">

                    <span class="avenir-vmv-quote-mark">
                        <i class="fa-solid fa-quote-left"></i>
                    </span>

                    <p>
                        To become one of India's most respected
                        schools that empowers young minds with
                        knowledge, values, confidence, creativity,
                        and life skills to succeed in the world.
                    </p>

                </div>

                <div class="avenir-vmv-vision-bottom-line"></div>

            </div>


            <!-- MISSION CARD -->

            <div
                class="avenir-vmv-card avenir-vmv-mission"
                id="mission"
                data-aos="fade-left"
                data-aos-duration="850"
            >

                <div class="avenir-vmv-card-heading">

                    <div class="avenir-vmv-heading-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <!-- Creative icon instead of number -->

                    <!-- <div class="avenir-vmv-card-symbol" aria-hidden="true">
                        <i class="fa-regular fa-compass"></i>
                    </div> -->

                </div>

                <h2>Mission</h2>

                <span class="avenir-vmv-heading-line"></span>


                <!-- MISSION CONTENT -->

                <div class="avenir-vmv-mission-list">

                    <!-- EDUCATION -->

                    <div class="avenir-vmv-mission-item">

                        <div class="avenir-vmv-mission-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <p>
                            To impart education that inspires
                            innovation, character building
                            and leadership.
                        </p>

                    </div>


                    <!-- ASTRONOMY & LEARNING -->

                    <div class="avenir-vmv-mission-item">

                        <div class="avenir-vmv-mission-icon">
                            <i class="fa-solid fa-satellite"></i>
                        </div>

                        <p>
                            To integrate astronomy, Indian
                            knowledge system, entrepreneurship
                            and financial literacy into
                            everyday learning.
                        </p>

                    </div>


                    <!-- SPORTS & WELLBEING -->

                    <div class="avenir-vmv-mission-item">

                        <div class="avenir-vmv-mission-icon">
                            <i class="fa-solid fa-person-running"></i>
                        </div>

                        <p>
                            To cultivate a culture where
                            leadership, sports, fitness
                            and wellbeing become a way of life.
                        </p>

                    </div>


                    <!-- NATIONAL & GLOBAL EXPERIENCES -->

                    <div class="avenir-vmv-mission-item">

                        <div class="avenir-vmv-mission-icon">
                            <i class="fa-solid fa-earth-asia"></i>
                        </div>

                        <p>
                            To broaden every learner's perspective
                            through meaningful national and
                            global experiences.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- =============================================
             OUR VALUES SECTION
        ============================================== -->

        <div class="avenir-vmv-values" id="our-values">

            <!-- HEADING -->

            <div
                class="avenir-vmv-values-heading"
                data-aos="fade-up"
                data-aos-duration="850"
            >

                <div class="avenir-vmv-values-title">

                    <span></span>

                    <h2>Our Values</h2>

                    <span></span>

                </div>

                <p>
                    Avenir is driven by wisdom of values.
                    These values shape our character,
                    guide our path and inspire our journey
                    in the quest of future.
                </p>

            </div>


            <!-- VALUES GRID -->

            <div class="avenir-vmv-values-grid">


                <!-- INTEGRITY -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <h3>Integrity</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        We say what we mean, and we do
                        what we say. No exceptions for
                        convenience.
                    </p>

                </div>


                <!-- EXCELLENCE -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="80"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-solid fa-trophy"></i>
                    </div>

                    <h3>Excellence</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        Good enough is not our standard.
                        We chase mastery, in the classroom
                        and beyond it.
                    </p>

                </div>


                <!-- INNOVATION -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="160"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-regular fa-lightbulb"></i>
                    </div>

                    <h3>Innovation</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        We test, question, explore and
                        discover better ways to solve
                        a problem.
                    </p>

                </div>


                <!-- COMPASSION -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="240"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-regular fa-heart"></i>
                    </div>

                    <h3>Compassion</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        Strength without kindness is
                        incomplete. We build leaders
                        who lift others as they rise.
                    </p>

                </div>


                <!-- DISCIPLINE -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-regular fa-calendar-check"></i>
                    </div>

                    <h3>Discipline</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        Freedom without structure is chaos.
                        We cultivate self-mastery to turn
                        potential into power.
                    </p>

                </div>


                <!-- RESPECT -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="80"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>

                    <h3>Respect</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        For teachers, for peers, for ideas
                        that differ from our own.
                        Growth begins where ego ends.
                    </p>

                </div>


                <!-- LEADERSHIP -->

                <div
                    class="avenir-vmv-value-card"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="160"
                >

                    <div class="avenir-vmv-value-icon">
                        <i class="fa-solid fa-flag"></i>
                    </div>

                    <h3>Leadership</h3>

                    <span class="avenir-vmv-value-line"></span>

                    <p>
                        We believe in taking charge and
                        owning the outcome.
                        Leadership follows naturally.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     VISION, MISSION & VALUES SECTION END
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
